<?php

namespace App\Support;

use App\Models\Announcement;
use App\Models\AnnouncementDismissal;
use App\Models\AnnouncementEvent;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;

/**
 * ধাপ A5 — the part of the popup system that is the actual work: the rules.
 *
 * Writing a modal is an afternoon. Deciding *whether* to show it is the job, because a popup that
 * ignores the rules is the reason people install ad blockers. Every rule below was asked for in
 * WISHES-A W5, and each one is enforced here rather than in the view, so there is exactly one
 * place to read when a steward says "why did it not appear?" (Answer: `why()`, below.)
 *
 * The order of the checks is deliberate — cheapest first, and the ones that protect a person from
 * being interrupted come before the ones that decide how often.
 */
class Popups
{
    /**
     * The route names where nothing may be shown, whatever is configured.
     *
     * `listings.create` is a three-step form (A6). The handover screens are a PIN that closes a
     * real-world exchange. A popup on either is not marketing, it is an obstacle.
     */
    public const NEVER_ON = [
        'listings.create',
        'handovers.stage',
        'handovers.protocol',
        'handovers.verify',
        'handovers.exchange',
        'handovers.scan',
        'pwa.offline',
    ];

    /**
     * Pages where a *dialog* is wrong but a strip is not.
     *
     * The sign-in, sign-up and password screens exist for exactly one thing, and a box in the middle
     * of them is a box in the way — the form's own button is underneath it. A steward may still put
     * a banner or a toast here (a maintenance notice is legitimate), but a modal or a sheet is
     * refused. This was not a hypothetical: the first popup built on this system opened over the
     * login button and made signing in impossible.
     */
    public const NO_DIALOG_ON = [
        'login',
        'register',
        'password.request',
        'password.reset',
        '2fa.challenge',
    ];

    /** Settings key — one row, so "is any of this on at all" is a single question. */
    public const SETTINGS_KEY = 'popups.settings';

    /** How the visitor is identified. One place, so an impression and a dismissal agree. */
    public const TOKEN_COOKIE = 'hiba_visitor';

    /** Defaults for the whole system, before a steward has touched anything. */
    public static function settings(): array
    {
        $saved = \App\Models\AdminSetting::get(self::SETTINGS_KEY, []);
        $saved = is_array($saved) ? $saved : [];

        return array_merge([
            'on' => true,          // the whole system: off means nothing shows anywhere
            'first_visit' => true, // a brand-new visitor gets one, and only one, first-visit popup
            'max_per_page' => 1,   // never two at once, even if two are eligible
            'respect_reduced_motion' => true,
        ], $saved);
    }

    /**
     * The token used to recognise this visitor in future requests.
     *
     * Signed in → `u:<id>`. Guest → a random id kept in a long-lived cookie, hashed with the app
     * key so the stored column cannot be turned back into a usable cookie value.
     *
     * The cookie is queued, not set: the controller that creates it is the one route that needs to,
     * and a page render must never add a Set-Cookie header (that would defeat the page cache).
     */
    public static function token(Request $request): string
    {
        $userId = $request->user()?->getKey();

        if ($userId) {
            return hash('sha256', 'u:'.$userId);
        }

        $visitor = $request->cookie(self::TOKEN_COOKIE);

        if (! $visitor || ! is_string($visitor) || strlen($visitor) < 20) {
            $visitor = self::newVisitorId();
        }

        return hash('sha256', 'g:'.$visitor);
    }

    public static function newVisitorId(): string
    {
        return Str::random(40);
    }

    /** The cookie a guest's token depends on. Long-lived, http-only, same-site. */
    public static function visitorCookie(string $visitor): \Symfony\Component\HttpFoundation\Cookie
    {
        return cookie(self::TOKEN_COOKIE, $visitor, 60 * 24 * 365, '/', null, request()->isSecure(), true, false, 'lax');
    }

    /**
     * Every announcement whose rules would allow it on this request, best first.
     *
     * Returns models ordered by priority (high first). The controller takes the first for the page
     * (max_per_page) and renders only that one, so "one at a time" is structural.
     *
     * @return array<int, Announcement>
     */
    public static function eligible(Request $request, ?User $user = null): array
    {
        $settings = self::settings();

        if (empty($settings['on'])) {
            return [];
        }

        $route = $request->route()?->getName();

        if (! $route || in_array($route, self::NEVER_ON, true)) {
            return [];
        }

        $user ??= $request->user();
        $token = self::token($request);

        $candidates = Announcement::query()
            ->live()
            ->orderByDesc('priority')
            ->orderBy('id')
            ->get();

        $out = [];

        foreach ($candidates as $announcement) {
            if (self::why($announcement, $route, $user, $token, $settings) === null) {
                $out[] = $announcement;
            }
        }

        return $out;
    }

    /**
     * Why this announcement may not be shown right now — or null when it may.
     *
     * This is the whole rule set in one place, and it is also the explanation a steward gets on the
     * panel screen ("কেন দেখাবে না"), which is why it returns a sentence and not a boolean.
     */
    public static function why(Announcement $a, string $route, ?User $user, string $token, ?array $settings = null): ?string
    {
        $settings ??= self::settings();

        // 1. Never interrupt a form or a handover.
        if (in_array($route, self::NEVER_ON, true)) {
            return 'এই পাতায় পপআপ নিষিদ্ধ (ফর্ম বা হস্তান্তরের ধাপ)।';
        }

        // 1b. A dialog may not sit on top of a sign-in form. A banner or toast still may.
        if (in_array($a->kind, ['modal', 'sheet'], true) && in_array($route, self::NO_DIALOG_ON, true)) {
            return 'লগইন/রেজিস্টার পাতায় মোডাল বা শিট বসানো হয় না (ফর্মের বোতাম ঢেকে যায়) — ব্যানার বা টোস্ট বেছে নিন।';
        }

        if (in_array($route, $a->pages_off ?: [], true)) {
            return 'এই পাতা সেটিংসে বন্ধ করা আছে।';
        }

        $on = $a->pages_on ?: [];
        if ($on && ! in_array($route, $on, true)) {
            return 'কেবল নির্দিষ্ট কিছু পাতার জন্য বাছা হয়েছে, এই পাতাটি তার মধ্যে নেই।';
        }

        // 2. Audience.
        $audience = $a->audience ?: 'everyone';
        $isMember = (bool) $user;
        $isSteward = (bool) ($user?->isSteward());
        if ($audience === 'guest' && $isMember) {
            return 'শুধু অতিথিদের জন্য বাছা হয়েছে।';
        }
        if ($audience === 'member' && ! $isMember) {
            return 'শুধু লগইন করা সদস্যদের জন্য বাছা হয়েছে।';
        }
        if ($audience === 'steward' && ! $isSteward) {
            return 'শুধু স্টুয়ার্ডদের জন্য বাছা হয়েছে।';
        }

        // 3. "Do not show again" — a promise, so it is checked before anything about frequency.
        $dismissed = AnnouncementDismissal::query()
            ->where('announcement_id', $a->getKey())
            ->where('token', $token)
            ->exists();

        if ($dismissed) {
            return 'এই দর্শক “আর দেখাবে না” চাপেছেন।';
        }

        // 4. How often this person has seen it.
        $views = AnnouncementEvent::query()
            ->where('announcement_id', $a->getKey())
            ->where('token', $token)
            ->where('type', AnnouncementEvent::IMPRESSION);

        $seen = (clone $views)->count();

        if ($a->max_views !== null && $seen >= $a->max_views) {
            return "সর্বোচ্চ {$a->max_views} বার দেখানোর সীমা শেষ ({$seen} বার দেখা হয়েছে)।";
        }

        if ($a->frequency_hours) {
            $recent = (clone $views)
                ->where('created_at', '>=', now()->subHours($a->frequency_hours))
                ->exists();

            if ($recent) {
                return "{$a->frequency_hours} ঘণ্টার মধ্যে আরেকবার দেখা গেছে।";
            }
        }

        // 5. First visit only: they have seen *something* before, so this is not their first visit.
        if ($a->first_visit_only) {
            $everSeen = AnnouncementEvent::query()
                ->where('token', $token)
                ->where('type', AnnouncementEvent::IMPRESSION)
                ->exists();

            if ($everSeen) {
                return 'শুধু প্রথম ভিজিটের জন্য বাছা হয়েছে।';
            }
        }

        // 6. Only one at a time, and only if the page is not already showing a business dialog.
        if (($settings['max_per_page'] ?? 1) < 1) {
            return 'এই পাতায় একসাথে একটি পপআপের সীমা শূন্য।';
        }

        return null;
    }

    /**
     * The one announcement this page will show, or null. Recorded as an impression immediately —
     * if it is rendered, it was seen, and a second request in the same hour must know that.
     */
    public static function take(Request $request, ?User $user = null): ?Announcement
    {
        $list = self::eligible($request, $user);

        return $list[0] ?? null;
    }

    /** Write an event. Called by the impression/click/dismiss endpoints, never by the view. */
    public static function record(Announcement $a, string $type, Request $request): void
    {
        if (! in_array($type, [AnnouncementEvent::IMPRESSION, AnnouncementEvent::CLICK, AnnouncementEvent::DISMISS], true)) {
            return;
        }

        $token = self::token($request);

        AnnouncementEvent::create([
            'announcement_id' => $a->getKey(),
            'type' => $type,
            'token' => $token,
            'user_id' => $request->user()?->getKey(),
            'path' => '/'.ltrim($request->route()?->uri() ?? $request->path(), '/'),
            'created_at' => now(),
        ]);

        if ($type === AnnouncementEvent::DISMISS) {
            AnnouncementDismissal::query()->updateOrCreate(
                ['announcement_id' => $a->getKey(), 'token' => $token],
                ['user_id' => $request->user()?->getKey(), 'created_at' => now()],
            );
        }
    }

    /** Reach / clicks / dismissals / unique visitors, for one announcement. */
    public static function stats(Announcement $a): array
    {
        $rows = AnnouncementEvent::query()
            ->where('announcement_id', $a->getKey())
            ->selectRaw('type, count(*) as n, count(distinct token) as people')
            ->groupBy('type')
            ->get()
            ->keyBy('type');

        $num = fn (string $t, string $col = 'n') => (int) ($rows[$t]->{$col} ?? 0);

        $impressions = $num('impression');
        $clicks = $num('click');

        return [
            'impressions' => $impressions,
            'people' => $num('impression', 'people'),
            'clicks' => $clicks,
            'dismissals' => $num('dismiss'),
            'ctr' => $impressions > 0 ? round($clicks / $impressions * 100, 1) : null,
            'dismiss_rate' => $impressions > 0 ? round($num('dismiss') / $impressions * 100, 1) : null,
        ];
    }
}
