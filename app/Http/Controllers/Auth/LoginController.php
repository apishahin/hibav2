<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Support\AuthPolicy;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function show(): View
    {
        return view('pages.auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        // v2 screen 47 — login attempt cap, enforced with the lockout window the
        // steward configured. Keyed on email+IP so one bad actor cannot lock out
        // an entire ward, and a locked account cannot be brute-forced further.
        $key = 'login:'.strtolower($credentials['email']).'|'.$request->ip();
        $maxAttempts = max(3, (int) AuthPolicy::get('max_login_attempts', 5));
        $lockoutMinutes = max(1, (int) AuthPolicy::get('lockout_minutes', 15));

        if (RateLimiter::tooManyAttempts($key, $maxAttempts)) {
            $minutes = max(1, (int) ceil(RateLimiter::availableIn($key) / 60));

            throw ValidationException::withMessages([
                'email' => "অনেকবার ভুল চেষ্টা হয়েছে। {$minutes} মিনিট পরে আবার চেষ্টা করুন। / "
                    ."Too many failed attempts. Try again in {$minutes} minute(s), or ask a steward to reset access.",
            ]);
        }

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            RateLimiter::hit($key, $lockoutMinutes * 60);

            $left = max(0, $maxAttempts - RateLimiter::attempts($key));
            $suffix = $left > 0
                ? " ({$left} attempt(s) left before a {$lockoutMinutes}-minute lockout)"
                : " (locked for {$lockoutMinutes} minutes)";

            throw ValidationException::withMessages([
                'email' => 'এই ইমেইল ও পাসওয়ার্ড মিলছে না। / These credentials do not match our records.'.$suffix,
            ]);
        }

        RateLimiter::clear($key);
        $request->session()->regenerate();

        // Mandatory 2FA for privileged roles: the gate in EnforceAuthPolicy sends
        // them to the challenge screen because the session flag is not set yet.
        return redirect()->intended(route('dashboard'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
