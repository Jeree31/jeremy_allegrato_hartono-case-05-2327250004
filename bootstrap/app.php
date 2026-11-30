<?php

use App\Http\Middleware\ApprovedPenyewaMiddleware;
use App\Http\Middleware\RoleMiddleware;
use App\Services\SystemHealthService;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => RoleMiddleware::class,
            'approved.penyewa' => ApprovedPenyewaMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        $exceptions->reportable(function (Throwable $e): void {
            if ($e instanceof ValidationException || $e instanceof NotFoundHttpException) {
                return;
            }

            SystemHealthService::recordAlert(
                level: 'critical',
                title: 'Kesalahan Aplikasi: ' . class_basename($e),
                message: $e->getMessage() ?: 'Terjadi pengecualian sistem yang tidak tertangani.',
                source: 'exception'
            );
        });
    })->create();
