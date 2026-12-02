<?php

namespace App\Http\Middleware;

use App\Models\ApiToken;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * v2 screen 51 — bearer-token auth for /api/*.
 *
 * Read-only on purpose: every ability in ApiToken::ABILITIES ends in ':read',
 * and routes are GETs. A token is rejected the moment it is revoked or expires,
 * and last_used_at is touched so the list screen shows real usage.
 */
class AuthenticateApiToken
{
    /** Ability the current route needs, e.g. 'gifts:read'. */
    public function handle(Request $request, Closure $next, ?string $ability = null): Response
    {
        $header = (string) $request->header('Authorization', '');
        $plain = str_starts_with($header, 'Bearer ') ? trim(substr($header, 7)) : '';

        if ($plain === '') {
            return response()->json([
                'error' => 'missing_token',
                'message' => 'Send a token as: Authorization: Bearer hiba_…',
            ], 401);
        }

        $token = ApiToken::findByToken($plain);

        if (! $token) {
            return response()->json([
                'error' => 'invalid_token',
                'message' => 'This token is unknown, revoked or expired.',
            ], 401);
        }

        if ($ability && ! $token->hasAbility($ability)) {
            return response()->json([
                'error' => 'insufficient_scope',
                'message' => "This token does not carry the {$ability} ability.",
                'abilities' => $token->abilities,
            ], 403);
        }

        // One write per API request, but it is what makes "last used" honest.
        $token->forceFill(['last_used_at' => now()])->saveQuietly();
        $request->attributes->set('api_token', $token);

        return $next($request);
    }
}
