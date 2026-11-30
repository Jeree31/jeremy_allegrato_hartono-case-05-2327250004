<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SystemAlert;
use App\Services\SystemHealthService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class SystemAlertController extends Controller
{
    public function index(SystemHealthService $healthService)
    {
        $health = $healthService->evaluate();
        $alerts = SystemAlert::with('resolver')->latest()->paginate(12);

        return view('admin.alerts.index', compact('health', 'alerts'));
    }

    public function triggerTest(Request $request)
    {
        $validated = $request->validate([
            'level' => ['required', 'in:info,warning,critical'],
            'title' => ['required', 'string', 'max:200'],
            'message' => ['required', 'string', 'max:1000'],
        ]);

        SystemHealthService::recordAlert(
            level: $validated['level'],
            title: $validated['title'],
            message: $validated['message'],
            source: 'manual'
        );

        return back()->with('warning', 'Simulasi alert gangguan sistem berhasil dipicu dan ditampilkan pada aplikasi.');
    }

    public function resolve(SystemAlert $alert)
    {
        $alert->update([
            'is_resolved' => true,
            'resolved_at' => now(),
            'resolved_by' => Auth::id(),
        ]);

        return back()->with('success', 'Alert sistem telah ditandai selesai (resolved).');
    }

    public function resolveAll()
    {
        SystemAlert::where('is_resolved', false)->update([
            'is_resolved' => true,
            'resolved_at' => now(),
            'resolved_by' => Auth::id(),
        ]);

        $fallbackFile = storage_path('logs/system_alert.json');
        if (File::exists($fallbackFile)) {
            File::delete($fallbackFile);
        }

        return back()->with('success', 'Seluruh alert aktif berhasil diselesaikan.');
    }
}
