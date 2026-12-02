<?php

namespace App\Http\Middleware;

use App\Models\AdminSetting;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * v2 screen 50 — an honest replacement for `php artisan down`.
 *
 * The switch lives in admin_settings, so it can be flipped from the screen with
 * no shell access. Rules:
 *   · stewards, admins, mediators and anyone already signed in keep full access
 *     (so the person who turned it on can turn it off again);
 *   · everyone else sees the steward's own message with a 503;
 *   · a scheduled window only applies between starts_at and ends_at.
 *
 * The bypass URL Laravel's `down` command offers is deliberately NOT shown on
 * screen — that is a secret, and screen 50 says so.
 */
class MaintenanceMode
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! AdminSetting::get('general.maintenance', false)) {
            return $next($request);
        }

        $startsAt = AdminSetting::get('system.maintenance_starts_at');
        $endsAt = AdminSetting::get('system.maintenance_ends_at');
        $now = now();

        if ($startsAt && $now->lt(\Illuminate\Support\Carbon::parse($startsAt))) {
            return $next($request);
        }
        if ($endsAt && $now->gt(\Illuminate\Support\Carbon::parse($endsAt))) {
            return $next($request);
        }

        $user = $request->user();
        if ($user && (in_array($user->role, ['admin', 'super_admin', 'steward'], true) || $user->is_active_mediator)) {
            return $next($request);
        }

        $message = AdminSetting::get('system.maintenance_message', 'The platform is being updated. Please try again shortly.');

        return response()->view('pages.errors.maintenance', [
            'message' => $message,
            'endsAt' => $endsAt,
            'signedIn' => (bool) $user,
        ], 503);
    }
}
