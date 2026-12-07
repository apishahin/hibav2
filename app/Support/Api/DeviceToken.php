<?php

namespace App\Support\Api;

use App\Models\User;
use Illuminate\Http\Request;
use Laravel\Sanctum\PersonalAccessToken;

/**
 * ধাপ N — a token belongs to one phone, and the member can see it and stop it.
 *
 * Two decisions are encoded here:
 *
 *   · **Scopes.** An app token carries `member:read` and/or `member:write`. A read token can
 *     browse but not post a gift; a write token can do both. A token with neither is refused
 *     outright, so a scope typo fails closed rather than silently granting everything.
 *   · **Identity of the device.** The app sends a name ("Samsung A54 · Flutter"), which is
 *     what the profile screen lists. Without it a member has no way to tell three expired
 *     phones apart, and "log out everywhere" would be the only safe button.
 */
class DeviceToken
{
    public const READ = 'member:read';

    public const WRITE = 'member:write';

    /** How long a device token lives. The app refreshes by signing in again. */
    public const LIFETIME_DAYS = 30;

    /**
     * Issue a token for this request's device.
     *
     * @return array{token: string, plain: string, expires_at: string}
     */
    public static function issue(User $user, Request $request, bool $withWrite = true): array
    {
        $name = self::deviceName($request);
        $abilities = $withWrite ? [self::READ, self::WRITE] : [self::READ];

        $token = $user->createToken(
            $name,
            $abilities,
            now()->addDays(self::LIFETIME_DAYS),
        );

        return [
            'token' => $token->accessToken->getKey(),
            'plain' => $token->plainTextToken,
            'name' => $name,
            'abilities' => $abilities,
            'expires_at' => $token->accessToken->expires_at?->toIso8601String(),
        ];
    }

    /**
     * The device label, safe to print and safe to store.
     *
     * The app sends `X-Device-Name`; a browser test or a curl call sends nothing and gets a
     * neutral label rather than an empty cell on the member's screen.
     */
    public static function deviceName(Request $request): string
    {
        $raw = trim((string) $request->header('X-Device-Name', ''));

        if ($raw === '') {
            return 'Hiba app';
        }

        // Strip control characters, collapse whitespace, and keep it short enough for a row.
        $clean = preg_replace('/[\x00-\x1F\x7F]+/u', ' ', $raw);
        $clean = trim(preg_replace('/\s+/u', ' ', (string) $clean));

        return mb_substr($clean === '' ? 'Hiba app' : $clean, 0, 60);
    }

    /** The token behind this request, or null. */
    public static function current(Request $request): ?PersonalAccessToken
    {
        $token = $request->user()?->currentAccessToken();

        return $token instanceof PersonalAccessToken ? $token : null;
    }

    /** Does the request's token carry the ability? */
    public static function can(Request $request, string $ability): bool
    {
        return $request->user()?->tokenCan($ability) ?? false;
    }
}
