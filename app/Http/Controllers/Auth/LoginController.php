<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class LoginController extends Controller
{
    /**
     * Show the login form.
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Handle login request.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $email = $credentials['email'];
        $password = $credentials['password'];
        $remember = $request->filled('remember');

        Log::info('Login attempt', ['email' => $email]);

        // Coba cari user di semua tabel
        $authenticatable = null;
        $userType = null;

        // Check Admin
        $admin = Admin::where('email', $email)->where('is_active', true)->first();
        if ($admin && Hash::check($password, $admin->password)) {
            if (method_exists($admin, 'isBlocked') && $admin->isBlocked()) {
                Log::warning('Admin blocked', ['email' => $email]);
                return back()->withErrors([
                    'email' => 'Akun Anda diblokir hingga ' . $admin->blocked_until->format('d/m/Y H:i'),
                ])->onlyInput('email');
            }
            $authenticatable = $admin;
            $userType = 'admin';
            if (method_exists($admin, 'clearLoginAttempts')) {
                $admin->clearLoginAttempts();
            }
        } elseif ($admin) {
            if (method_exists($admin, 'recordFailedLoginAttempt')) {
                $admin->recordFailedLoginAttempt();
            }
        }

        // Check Teacher
        if (!$authenticatable) {
            $teacher = Teacher::where('email', $email)->where('is_active', true)->first();
            if ($teacher && Hash::check($password, $teacher->password)) {
                $authenticatable = $teacher;
                $userType = 'teacher';
            }
        }

        // Check User (Student)
        if (!$authenticatable) {
            $user = User::where('email', $email)->where('is_active', true)->first();
            if ($user && Hash::check($password, $user->password)) {
                $authenticatable = $user;
                $userType = 'student';
            }
        }

        // If authentication successful
        if ($authenticatable) {
            Log::info('Login successful', ['email' => $email, 'type' => $userType]);

            $guard = match ($userType) {
                'teacher' => 'teacher',
                'admin' => 'admin',
                default => 'web',
            };

            // Pastikan pengguna tidak terautentikasi di guard lain
            foreach (['web', 'teacher', 'admin'] as $availableGuard) {
                if ($availableGuard !== $guard && Auth::guard($availableGuard)->check()) {
                    Auth::guard($availableGuard)->logout();
                }
            }

            Auth::guard($guard)->login($authenticatable, $remember);
            $request->session()->regenerate();

            // Redirect berdasarkan tipe user
            return match ($userType) {
                'teacher' => redirect()->route('teacher.dashboard'),
                'admin' => redirect()->route('admin.dashboard'),
                default => redirect()->route('dashboard'),
            };
        }

        Log::error('Login failed - no matching user or wrong password', ['email' => $email]);
        return back()->withErrors([
            'email' => 'Email atau password salah, atau akun tidak aktif.',
        ])->onlyInput('email');
    }

    /**
     * Handle logout request.
     */
    public function logout(Request $request)
    {
        foreach (['web', 'teacher', 'admin'] as $guard) {
            if (Auth::guard($guard)->check()) {
                Auth::guard($guard)->logout();
            }
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
