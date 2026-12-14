<?php

namespace App\Http\Middleware;

use App\Support\ApiResponse;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ValidateApiKey
{
    /**
     * Handle an incoming request.
     *
     * @param  Request  $request
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!$this->isValidApiKey($request)) {
            return ApiResponse::error('API key salah atau tidak ada.', 401);
        }

        $this->autoLogoutBlockedUser($request);

        return $next($request);
    }

    private function isValidApiKey(Request $request): bool
    {
        $apiKey = env('API_KEY');
        return !empty($apiKey) && $request->header('x-api-key') === $apiKey;
    }

    private function autoLogoutBlockedUser(Request $request): void
    {
        $user = $request->user();

        if ($user && !$user->is_active) {
            $user->token()->revoke();
        }
    }
}
