<?php

namespace App\Providers;

use App\Services\SystemHealthService;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Throwable;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('*', function ($view): void {
            static $cachedHealth = null;

            if ($cachedHealth === null) {
                try {
                    $cachedHealth = app(SystemHealthService::class)->evaluate();
                } catch (Throwable $e) {
                    $cachedHealth = [
                        'healthy' => false,
                        'checks' => [],
                        'active_alerts' => collect([(object) [
                            'id' => null,
                            'level' => 'critical',
                            'title' => 'Gangguan Evaluasi Sistem',
                            'message' => $e->getMessage(),
                            'source' => 'health_check',
                            'created_at' => now(),
                        ]]),
                        'has_critical' => true,
                    ];
                }
            }

            $view->with('systemHealth', $cachedHealth);
        });
    }
}
