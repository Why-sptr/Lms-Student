<?php

use Illuminate\Foundation\Application;
use App\Http\Middleware\AuditAssignmentApi;
use App\Http\Middleware\EnsureApiContentType;
use App\Http\Middleware\ValidateApiKey;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Support\ApiResponse;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'validate_api_key' => ValidateApiKey::class,
            'audit_assignment_api' => AuditAssignmentApi::class,
        ]);
        $middleware->appendToGroup('api', [EnsureApiContentType::class]);
        // contoh jika mau auto-apply ke grup API:
        // $middleware->appendToGroup('api', [ValidateApiKey::class]);
    })
    ->withSchedule(function (Schedule $schedule) {
        // Lebih aman pisahkan argumen
        $schedule->command('fetch:phri-news', ['1w'])->dailyAt('01:00');
        $schedule->command('phri:sync-provinces')->dailyAt('02:00');
        $schedule->command('phri:sync-regencies')->dailyAt('02:15');
        $schedule->command('phri:sync-meetingrooms')->dailyAt('02:30');
        $schedule->command('media:sync-phri --pages=2')->everySixHours()
            ->withoutOverlapping()
            ->onOneServer();
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request): bool => $request->is('api')
                || $request->is('api/*')
                || $request->expectsJson()
        );

        $exceptions->render(function (\Throwable $exception, Request $request) {
            if (!$request->is('api') && !$request->is('api/*')) {
                return null;
            }

            if ($exception instanceof ValidationException) {
                return ApiResponse::error(
                    'Data yang dikirim tidak valid.',
                    400,
                    $exception->errors()
                );
            }

            if ($exception instanceof AuthenticationException) {
                return ApiResponse::error('Token autentikasi tidak ada atau tidak valid.', 401);
            }

            if ($exception instanceof MethodNotAllowedHttpException) {
                return ApiResponse::error('HTTP method tidak diizinkan untuk endpoint ini.', 405);
            }

            if ($exception instanceof NotFoundHttpException) {
                return ApiResponse::error('Endpoint atau data tidak ditemukan.', 404);
            }

            if ($exception instanceof HttpExceptionInterface) {
                $status = $exception->getStatusCode();

                if ($status >= 500) {
                    return ApiResponse::error('Terjadi kesalahan internal.', 500);
                }

                $message = match ($status) {
                    400 => 'Request tidak valid.',
                    401 => 'Token autentikasi tidak ada atau tidak valid.',
                    403 => 'Akses ditolak.',
                    404 => 'Endpoint atau data tidak ditemukan.',
                    405 => 'HTTP method tidak diizinkan untuk endpoint ini.',
                    415 => 'Content-Type tidak didukung.',
                    default => 'Request tidak dapat diproses.',
                };

                return ApiResponse::error($message, $status);
            }

            return ApiResponse::error('Terjadi kesalahan internal.', 500);
        });
    })
    ->create();
