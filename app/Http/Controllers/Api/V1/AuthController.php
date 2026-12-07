<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\Api\ApiResponse;
use App\Support\Api\DeviceToken;
use App\Support\AuthPolicy;
use App\Support\Lang;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

/**
 * ধাপ N — the app's door.
 *
 * `POST /api/v1/auth/login` takes the same email and password as the website, applies the same
 * attempt cap the steward configured, and returns a device token. The token is the only thing
 * the app has to keep; the web session is untouched, so signing in on a phone never signs the
 * member out in their browser.
 *
 * Registration is deliberately **not** here. Joining Hiba asks for a location, a ward and the
 * dignity agreement — a screen built for reading, not a JSON body — so the app opens the
 * website's sign-up page until the mobile flow is designed (see DECISIONS §২৬).
 */
class AuthController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        // Same cap and same window as the web form (AuthPolicy), so an attacker cannot get a
        // bigger budget by going through the API.
        $key = 'api-login:'.strtolower($data['email']).'|'.$request->ip();
        $maxAttempts = max(3, (int) AuthPolicy::get('max_login_attempts', 5));
        $lockoutMinutes = max(1, (int) AuthPolicy::get('lockout_minutes', 15));

        if (RateLimiter::tooManyAttempts($key, $maxAttempts)) {
            $minutes = max(1, (int) ceil(RateLimiter::availableIn($key) / 60));

            return ApiResponse::fail(
                'rate_limited',
                "অনেকবার ভুল চেষ্টা হয়েছে। {$minutes} মিনিট পরে আবার চেষ্টা করুন। / Too many attempts. Try again in {$minutes} minute(s).",
                429,
                [],
                ['retry_after' => $minutes * 60],
            );
        }

        $user = User::where('email', $data['email'])->first();

        // One message for a wrong email and a wrong password: the API is not a member directory.
        if (! $user || ! Hash::check($data['password'], $user->password)) {
            RateLimiter::hit($key, $lockoutMinutes * 60);

            throw ValidationException::withMessages([
                'email' => 'এই ইমেইল ও পাসওয়ার্ড মিলছে না। / These credentials do not match our records.',
            ]);
        }

        if ($user->suspended_at ?? null) {
            return ApiResponse::fail(
                'account_suspended',
                'এই অ্যাকাউন্টটি স্থগিত। স্টুয়ার্ডের সঙ্গে যোগাযোগ করুন। / This account is suspended — please contact a steward.',
                403,
            );
        }

        RateLimiter::clear($key);

        // The app said which phone it is; keep that, and the language it is reading in.
        $locale = $request->header('Accept-Language');
        $locale = in_array($locale, Lang::SUPPORTED, true) ? $locale : $user->locale;
        if ($locale !== $user->locale) {
            $user->forceFill(['locale' => $locale])->saveQuietly();
        }

        $issued = DeviceToken::issue($user, $request);

        return ApiResponse::ok([
            'token' => $issued['plain'],
            'token_id' => $issued['token'],
            'abilities' => $issued['abilities'],
            'expires_at' => $issued['expires_at'],
            'user' => self::member($user->fresh()),
        ], ['message' => 'স্বাগতম। / Welcome back.']);
    }

    /** `GET /api/v1/me` — who this token belongs to, and what it may do. */
    public function me(Request $request): JsonResponse
    {
        $token = DeviceToken::current($request);

        return ApiResponse::ok([
            'user' => self::member($request->user()),
            'token' => [
                'id' => $token?->getKey(),
                'name' => $token?->name,
                'abilities' => $token?->abilities ?? [],
                'expires_at' => $token?->expires_at?->toIso8601String(),
            ],
        ]);
    }

    /**
     * `POST /api/v1/auth/logout` — end this device only.
     *
     * Signing out on a phone must not end the member's browser session or their other phones,
     * so exactly one token row is deleted.
     */
    public function logout(Request $request): JsonResponse
    {
        $token = DeviceToken::current($request);
        $token?->delete();

        return ApiResponse::ok(['signed_out' => true], ['message' => 'লগ আউট হয়েছে। / Signed out on this device.']);
    }

    /**
     * The member as the app needs them: the same facts the website's own screens print, no
     * more. `trust_label` goes through `trustLine()` so the app receives a readable sentence
     * instead of the raw seed value (`⭐` prints as an empty box on a phone).
     */
    public static function member(User $user): array
    {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'name_bn' => $user->name_bn,
            'email' => $user->email,
            'area' => $user->area,
            'avatar_initial' => $user->avatarGlyph(),
            'trust_line' => self::plain($user->trustLine()),
            'civic_tier' => $user->civic_tier,
            'karma_points' => (int) $user->karma_points,
            'gifts_given' => (int) $user->gifts_given_count,
            'duas_received' => (int) $user->duas_received_count,
            'waste_diverted_kg' => (float) $user->waste_diverted_kg,
            'role' => $user->role,
            'locale' => $user->locale,
            'member_since' => $user->created_at?->toIso8601String(),
        ];
    }

    /**
     * The trust line as plain text. On the web it carries Material icon spans, so the tag
     * stripper alone leaves their names behind ("Top Giver  star • 13 shared"). The app draws its
     * own icons, so the icon name and the doubled space go too.
     */
    private static function plain(string $html): string
    {
        $text = strip_tags($html);
        foreach (['star', 'verified', 'military_tech'] as $icon) {
            $text = str_replace(' '.$icon.' ', ' ', $text);
        }

        return trim(preg_replace('/\s+/u', ' ', $text));
    }
}
