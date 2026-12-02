<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Support\AuthPolicy;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * v2 screen 47 — the 2FA challenge a privileged role meets when a steward turns
 * "mandatory 2FA" on.
 *
 * Honesty note: this app has no SMS transport wired, so no code is generated or
 * sent here. The screen says exactly that and explains how to get back in, rather
 * than showing a fake "code sent" toast. Wiring a real transport (screen 47's OTP
 * fields are already stored) is a separate job.
 */
class TwoFactorController extends Controller
{
    public function challenge(Request $request): View|RedirectResponse
    {
        if (! AuthPolicy::get('require_2fa')) {
            $request->session()->put('policy.two_factor_passed', true);

            return redirect()->route('dashboard');
        }

        if ($request->session()->get('policy.two_factor_passed')) {
            return redirect()->route('dashboard');
        }

        return view('pages.auth.two-factor', [
            'user' => $request->user(),
            'otpLength' => (int) AuthPolicy::get('otp_length', 6),
            'otpTtl' => (int) AuthPolicy::get('otp_ttl', 5),
            'transportReady' => false,
        ]);
    }

    public function verify(Request $request): RedirectResponse
    {
        if (! AuthPolicy::get('require_2fa')) {
            $request->session()->put('policy.two_factor_passed', true);

            return redirect()->route('dashboard');
        }

        $request->validate([
            'code' => ['required', 'string'],
        ]);

        // No transport is wired, so no code can possibly be correct. We say that
        // plainly instead of accepting any digits (which would be worse than no
        // 2FA at all) or throwing a 500 page.
        return back()->withErrors([
            'code' => 'No code can be verified yet — this build has no OTP transport wired. '
                .'A platform owner can disable mandatory 2FA from the security screen.',
        ]);
    }
}
