<?php

namespace App\Http\Middleware;

use App\Support\Lang;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

/**
 * ধাপ O — make the page's language true before anything renders.
 *
 * Order matters and is deliberate: a choice made in this session, then the member's saved
 * preference, then the platform default the steward set, then English. That is the same order
 * `Lang::current()` uses, so a view that asks for a label and the middleware that sets
 * `app()->getLocale()` can never disagree.
 *
 * Runs on the web group, after the session starts and before the auth-dependent screens read
 * anything.
 */
class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        App::setLocale(Lang::current());

        return $next($request);
    }
}
