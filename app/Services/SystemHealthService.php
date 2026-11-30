<?php

namespace App\Services;

use App\Models\SystemAlert;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Throwable;

class SystemHealthService
{
    /**
     * Run live checks on critical application dependencies and collect active alerts.
     *
     * @return array{
     *     healthy: bool,
     *     checks: array<string, array{ok: bool, label: string, detail: string}>,
     *     active_alerts: \Illuminate\Support\Collection<int, object>,
     *     has_critical: bool
     * }
     */
    public function evaluate(): array
    {
        $checks = [];
        $activeAlerts = collect();
        $hasCritical = false;

        // 1. Check Database Connectivity
        $dbConnected = false;
        try {
            DB::connection()->getPdo();
            DB::select('SELECT 1');
            $dbConnected = true;
            $checks['database'] = [
                'ok' => true,
                'label' => 'Koneksi Database (' . config('database.default') . ')',
                'detail' => 'Terhubung normal ke database ' . config('database.connections.' . config('database.default') . '.database'),
            ];
        } catch (Throwable $e) {
            $hasCritical = true;
            $checks['database'] = [
                'ok' => false,
                'label' => 'Koneksi Database (' . config('database.default') . ')',
                'detail' => 'Gagal terhubung ke database: ' . $e->getMessage(),
            ];
            $activeAlerts->push((object) [
                'id' => null,
                'level' => 'critical',
                'title' => 'Gangguan Koneksi Database',
                'message' => 'Aplikasi tidak dapat terhubung ke server database (' . config('database.default') . '). Periksa layanan MySQL / konfigurasi .env.',
                'source' => 'database',
                'created_at' => now(),
            ]);
        }

        // 2. Check Storage Writability
        $storageWritable = is_writable(storage_path('logs')) && is_writable(storage_path('app'));
        $checks['storage'] = [
            'ok' => $storageWritable,
            'label' => 'Direktori Storage & Logs',
            'detail' => $storageWritable ? 'Dapat ditulis (Writable)' : 'Direktori storage tidak memiliki izin tulis!',
        ];
        if (!$storageWritable) {
            $hasCritical = true;
            $activeAlerts->push((object) [
                'id' => null,
                'level' => 'critical',
                'title' => 'Masalah Izin Direktori Storage',
                'message' => 'Folder storage/logs atau storage/app tidak dapat ditulis oleh aplikasi.',
                'source' => 'health_check',
                'created_at' => now(),
            ]);
        }

        // 3. Check Public Storage Link
        $publicStorageReady = file_exists(public_path('storage')) || is_dir(public_path('media'));
        $checks['media_storage'] = [
            'ok' => $publicStorageReady,
            'label' => 'Aset Multimedia & Upload',
            'detail' => file_exists(public_path('storage'))
                ? 'Symlink public/storage tersedia'
                : 'Symlink public/storage belum dibuat (jalankan php artisan storage:link)',
        ];

        // 4. Fetch unresolved alerts from database if DB is up
        if ($dbConnected) {
            try {
                if (DB::getSchemaBuilder()->hasTable('system_alerts')) {
                    $dbAlerts = SystemAlert::where('is_resolved', false)
                        ->latest()
                        ->take(5)
                        ->get();
                    foreach ($dbAlerts as $alert) {
                        if ($alert->level === 'critical') {
                            $hasCritical = true;
                        }
                        $activeAlerts->push($alert);
                    }
                }
            } catch (Throwable) {
                // Ignore schema probe failures
            }
        }

        // 5. Fallback file-based alert (in case exception happened while DB was unreachable)
        $fallbackFile = storage_path('logs/system_alert.json');
        if (File::exists($fallbackFile)) {
            $decoded = json_decode(File::get($fallbackFile), true);
            if (is_array($decoded) && !empty($decoded['active'])) {
                $hasCritical = true;
                $activeAlerts->push((object) [
                    'id' => null,
                    'level' => $decoded['level'] ?? 'critical',
                    'title' => $decoded['title'] ?? 'Peringatan Sistem',
                    'message' => $decoded['message'] ?? 'Terjadi gangguan pada aplikasi.',
                    'source' => $decoded['source'] ?? 'exception',
                    'created_at' => $decoded['created_at'] ?? now(),
                ]);
            }
        }

        return [
            'healthy' => $activeAlerts->isEmpty() && $dbConnected && $storageWritable,
            'checks' => $checks,
            'active_alerts' => $activeAlerts,
            'has_critical' => $hasCritical,
        ];
    }

    /**
     * Record an application problem alert to the database (or file fallback if DB is down).
     */
    public static function recordAlert(string $level, string $title, string $message, string $source = 'exception'): void
    {
        try {
            if (DB::getSchemaBuilder()->hasTable('system_alerts')) {
                SystemAlert::create([
                    'level' => $level,
                    'title' => mb_substr($title, 0, 200),
                    'message' => $message,
                    'source' => $source,
                    'is_resolved' => false,
                ]);
                return;
            }
        } catch (Throwable) {
            // Fall back to JSON log alert if database is unavailable
        }

        try {
            File::put(storage_path('logs/system_alert.json'), json_encode([
                'active' => true,
                'level' => $level,
                'title' => $title,
                'message' => $message,
                'source' => $source,
                'created_at' => now()->toIso8601String(),
            ], JSON_PRETTY_PRINT));
        } catch (Throwable) {
            // Avoid infinite recursion in exception reporting
        }
    }
}
