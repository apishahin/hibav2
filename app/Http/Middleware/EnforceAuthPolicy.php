<?php

namespace App\Http\Middleware;

use App\Support\AuthPolicy;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * v2 screen 47 enforcement, in one place.
 *
 * Two policies can only be honoured on a real request, not in a settings form:
 *   · idle timeout   — log the member out after N idle minutes
 *   · 2FA for admins — refuse privileged screens until the steward confirms an
 *                      OTP. No SMS transport is wired in this app, so the
 *                      challenge screen says so instead of pretending to send.
 *
 * The session lifetime is applied here rather than in config/session.php on
 * purpose: config files are loaded *before* provider registration, so a DB read
 * from a config file always throws and silently falls back to the env default.
 * Setting it from this middleware (which runs inside the session group) does
 * reach the cookie expiry written on the response.
 */
class EnforceAuthPolicy
{
    public function handle(Request $request, Closure $next): Response
    {
        // ---- session lifetime --------------------------------------------
        $lifetime = (int) AuthPolicy::get('session_lifetime', (int) config('session.lifetime'));
        if ($lifetime >= 15) {
            config(['session.lifetime' => $lifetime]);
        }

        $user = $request->user();

        if (! $user) {
            return $next($request);
        }

        // ---- suspended accounts ------------------------------------------
        // Suspending a member used to set a label and nothing else: they could keep
        // posting and requesting. The label now means what it says. Stewards keep access
        // so they can see and undo a suspension.
        $exemptSuspended = ['logout', '2fa.challenge', '2fa.verify'];

        if ($user->suspended_at && ! in_array($request->route()?->getName(), $exemptSuspended, true)) {
            if (! in_array($user->role, ['steward', 'admin', 'super_admin'], true)) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')
                    ->withErrors(['email' => $user->suspended_reason
                        ? 'এই অ্যাকাউন্টটি স্থগিত: '.$user->suspended_reason
                        : 'এই অ্যাকাউন্টটি স্থগিত করা হয়েছে।']);
            }
        }

        // ---- idle timeout -------------------------------------------------
        $idle = (int) AuthPolicy::get('idle_timeout');
        if ($idle > 0) {
            $last = (int) $request->session()->get('policy.last_seen', now()->timestamp);
            if (now()->timestamp - $last > $idle * 60) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')
                    ->withErrors(['email' => "You were signed out after {$idle} minutes of inactivity."]);
            }
            $request->session()->put('policy.last_seen', now()->timestamp);
        }

        // ---- 2FA gate for privileged roles --------------------------------
        $privileged = in_array($user->role, ['admin', 'super_admin', 'steward'], true)
            || (bool) $user->is_active_mediator;

        if ($privileged && AuthPolicy::get('require_2fa') && ! $request->session()->get('policy.two_factor_passed')) {
            $exempt = ['2fa.challenge', '2fa.verify', 'logout'];

            if (! in_array($request->route()?->getName(), $exempt, true)) {
                return redirect()->route('2fa.challenge');
            }
        }

        return $next($request);
    }
}
