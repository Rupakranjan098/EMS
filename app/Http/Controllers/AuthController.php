<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $loginField = filter_var($credentials['login'], FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        $remember = $request->boolean('remember');

        if (Auth::attempt([$loginField => $credentials['login'], 'password' => $credentials['password']], $remember)) {
            $user = Auth::user();
            if (! $user->is_active) {
                Auth::logout();
                return back()->withErrors(['login' => 'Your account is deactivated. Contact administrator.'])->onlyInput('login');
            }

            if ($user->tenant && ($user->tenant->status === 'suspended' || ($user->tenant->expires_at && $user->tenant->expires_at->isPast()))) {
                Auth::logout();
                return back()->withErrors(['login' => 'Your company plan has expired or is suspended. Please contact Super Admin.'])->onlyInput('login');
            }

            // Enforce single active session: block login if admin is already logged in elsewhere
            if (config('session.driver') === 'database') {
                $activeCutoff = now()->subMinutes((int) config('session.lifetime', 5))->timestamp;
                $hasActiveSession = DB::table('sessions')
                    ->where('user_id', $user->id)
                    ->where('id', '!=', $request->session()->getId())
                    ->where('last_activity', '>=', $activeCutoff)
                    ->exists();

                if ($hasActiveSession) {
                    Auth::logout();
                    return back()->withErrors([
                        'login' => 'Admin is already logged in on another device or browser. Please wait 5 minutes or log out from the other session first.',
                    ])->onlyInput('login');
                }
            }

            $request->session()->regenerate();
            if (Auth::user()->isSuperAdmin()) {
                return redirect()->route('super-admin.index');
            }
            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors([
            'login' => 'The provided credentials do not match our records.',
        ])->onlyInput('login');
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $userRole = Role::where('name', 'user')->first();

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'password' => Hash::make($validated['password']),
            'role_id' => $userRole?->id,
            'is_active' => true,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard')->with('success', 'Registration successful! Welcome to the Employee Management System.');
    }

    public function showForgotPassword(): View
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request): RedirectResponse
    {
        $request->validate(['email' => ['required', 'email']]);

        return back()->with('status', 'If an account exists for that email, password reset instructions have been sent.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
