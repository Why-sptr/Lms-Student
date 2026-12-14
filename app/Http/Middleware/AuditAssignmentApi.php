<?php

namespace App\Http\Middleware;

use App\Models\AuditLog;
use Closure;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Throwable;

class AuditAssignmentApi
{
    public function handle(Request $request, Closure $next): Response
    {
        try {
            $response = $next($request);
        } catch (Throwable $exception) {
            $this->record($request, $this->statusFor($exception));

            throw $exception;
        }

        $this->record($request, $response->getStatusCode());

        return $response;
    }

    private function record(Request $request, int $status): void
    {
        $actor = $request->user();
        $route = $request->route();
        $resourceId = $route?->parameter('assignmentId');
        $resourceId = \is_scalar($resourceId) ? \substr((string) $resourceId, 0, 64) : null;

        AuditLog::create([
            'user_id' => $actor ? (string) $actor->getAuthIdentifier() : null,
            'action' => $route?->getName() ?? $route?->uri() ?? 'unknown',
            'description' => json_encode([
                'actor_type' => $actor ? \get_class($actor) : null,
                'resource_type' => 'assignment',
                'resource_id' => $resourceId,
                'http_method' => $request->method(),
                'http_status' => $status,
                'user_agent' => substr((string) $request->userAgent(), 0, 1000),
            ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE),
            'ip_address' => $request->ip(),
        ]);
    }

    private function statusFor(Throwable $exception): int
    {
        return match (true) {
            $exception instanceof ValidationException => 400,
            $exception instanceof AuthenticationException => 401,
            $exception instanceof AuthorizationException => 403,
            $exception instanceof ModelNotFoundException => 404,
            $exception instanceof HttpExceptionInterface => $exception->getStatusCode(),
            default => 500,
        };
    }
}
