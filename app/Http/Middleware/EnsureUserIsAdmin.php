<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Gate for the steward portal. Members who are signed in get a 403 (they exist
 * but have no standing here); guests hit the auth middleware first.
 */
class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless($request->user()?->isAdmin(), 403, 'Steward access only.');

        return $next($request);
    }
}
