<?php

namespace App\Http\Controllers\Api;

use App\Models\Admin;
use App\Models\Teacher;
use App\Models\User;
use App\Http\Controllers\Controller;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;

class AuthController extends Controller
{
    private const MAX_LOGIN_ATTEMPTS = 3;
    private const LOGIN_LOCK_SECONDS = 60;

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $email = $credentials['email'];
        $password = $credentials['password'];
        [$attemptsKey, $blockedKey] = $this->loginRateLimitKeys($email, $request->ip());

        if (RateLimiter::tooManyAttempts($blockedKey, 1)) {
            return $this->loginBlockedResponse($blockedKey);
        }

        if (RateLimiter::tooManyAttempts($attemptsKey, self::MAX_LOGIN_ATTEMPTS)) {
            RateLimiter::clear($attemptsKey);
        }

        $authenticatable = null;
        $userType = null;

        $admin = Admin::where('email', $email)->where('is_active', true)->first();
        if ($admin && Hash::check($password, $admin->getAuthPassword())) {
            if ($admin->isBlocked()) {
                return ApiResponse::error(
                    'Akun Anda diblokir hingga ' . $admin->blocked_until->format('d/m/Y H:i'),
                    403
                );
            }

            $authenticatable = $admin;
            $userType = 'admin';
        }

        if (!$authenticatable) {
            $teacher = Teacher::where('email', $email)->where('is_active', true)->first();
            if ($teacher && Hash::check($password, $teacher->getAuthPassword())) {
                $authenticatable = $teacher;
                $userType = 'teacher';
            }
        }

        if (!$authenticatable) {
            $user = User::where('email', $email)->where('is_active', true)->first();
            if ($user && Hash::check($password, $user->getAuthPassword())) {
                $authenticatable = $user;
                $userType = 'student';
            }
        }

        if (!$authenticatable) {
            RateLimiter::hit($attemptsKey, self::LOGIN_LOCK_SECONDS);

            if (RateLimiter::tooManyAttempts($attemptsKey, self::MAX_LOGIN_ATTEMPTS)) {
                RateLimiter::clear($attemptsKey);
                RateLimiter::hit($blockedKey, self::LOGIN_LOCK_SECONDS);

                return $this->loginBlockedResponse($blockedKey);
            }

            return ApiResponse::error('Email atau password salah, atau akun tidak aktif.', 401);
        }

        $token = $authenticatable->createToken('lms-api');
        RateLimiter::clear($attemptsKey);
        RateLimiter::clear($blockedKey);

        return ApiResponse::success('Login berhasil.', [
            'access_token' => $token->accessToken,
            'token_type' => 'Bearer',
            'user' => $this->userPayload($authenticatable, $userType),
        ]);
    }

    private function loginRateLimitKeys(string $email, ?string $ip): array
    {
        $identity = hash('sha256', strtolower($email) . '|' . ($ip ?? 'unknown'));

        return [
            'api-login:attempts:' . $identity,
            'api-login:blocked:' . $identity,
        ];
    }

    private function loginBlockedResponse(string $blockedKey): JsonResponse
    {
        $retryAfter = RateLimiter::availableIn($blockedKey);
        $response = ApiResponse::error(
            'Terlalu banyak percobaan login. Coba lagi dalam ' . $retryAfter . ' detik.',
            429
        );
        $response->headers->set('Retry-After', (string) $retryAfter);

        return $response;
    }

    public function user(Request $request)
    {
        $user = $request->user();
        if ($user instanceof Admin) {
            $userType = 'admin';
        } elseif ($user instanceof Teacher) {
            $userType = 'teacher';
        } elseif ($user instanceof User) {
            $userType = 'student';
        } else {
            return ApiResponse::error('Token autentikasi tidak ada atau tidak valid.', 401);
        }

        return ApiResponse::success('Data user berhasil diambil.', [
            'user' => $this->userPayload($user, $userType),
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->token()->revoke();

        return ApiResponse::success('Logout berhasil.');
    }

    private function userPayload(Admin|Teacher|User $user, string $userType): array
    {
        return [
            'id' => $user->getAuthIdentifier(),
            'name' => $user->getAttribute('name'),
            'email' => $user->getAttribute('email'),
            'type' => $userType,
        ];
    }
}
