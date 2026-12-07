<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * ধাপ N — inside /api/v1 a member is whoever the bearer token says, always.
 *
 * Public routes (the feed, a gift's page) must still recognise a signed-in caller: a gift's owner
 * may look at it before it is published, and "can I ask for this?" depends on who is asking. But
 * without `auth:sanctum` the framework answers `$request->user()` from the default guard, which on
 * this app is the browser session — so the token was simply ignored and every such check saw a
 * stranger. Pinning the guard for the whole version prefix fixes it once, instead of every
 * controller remembering to write `user('sanctum')`.
 *
 * Nothing outside /api/v1 is touched: the website keeps its own session guard.
 */
class UseSanctumGuard
{
    public function handle(Request $request, Closure $next): Response
    {
        Auth::shouldUse('sanctum');

        return $next($request);
    }
}
