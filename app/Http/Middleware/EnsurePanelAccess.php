<?php

namespace App\Http\Middleware;

use App\Support\Permissions;
use App\Support\RoleGate;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * ধাপ A8 — the gate on `/admin`.
 *
 * It replaces the old "is this user an admin?" check with "may this role open *this* area?".
 * A member or guest is refused as before; a signed-in person with a role that has no business here
 * gets 403 as before; a delegated admin who wanders into an area they were not given now gets 403
 * too, instead of the whole panel.
 *
 * The refusal page says which area was refused — an admin who has to guess why a link is dead will
 * ask a developer, and the answer should have been on the screen.
 */
class EnsurePanelAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // Two questions, in order: may this account stand in the panel at all, and may this role
        // open *this* area. A role invented on the Roles screen passes the first and is judged by
        // the second, exactly like the built-in ones.
        abort_unless($user?->hasPanelRole(), 403, 'Steward access only.');

        $route = $request->route()?->getName();
        $area = Permissions::areaFor($route);

        if ($area !== null && ! RoleGate::allows($user, $area)) {
            abort(403, 'এই অংশটি আপনার রোলে নেই।');
        }

        return $next($request);
    }
}
