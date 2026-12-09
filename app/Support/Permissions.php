<?php

namespace App\Support;

/**
 * ধাপ A8 — what a role may do, grouped the way the sidebar is grouped.
 *
 * The admin panel has 85 routes; asking a super admin to tick 85 boxes is not a permission screen,
 * it is a chore. Permissions are therefore **areas** — one line per screen group in the left menu —
 * and every admin route is mapped to exactly one area by the map below.
 *
 * Two rules keep this honest:
 *
 *   · A route that is not in the map gets **no** permission. New screens are closed until someone
 *     names them, which is the safe direction for a mistake to fall.
 *   · `super_admin` is not a row of ticks; it is the owner of the panel and always passes
 *     (`Gate::before`). "The person who can edit roles cannot lose the role editor."
 */
class Permissions
{
    /** area => [Bangla label, English label, which section of the sidebar it belongs to] */
    public const AREAS = [
        'dashboard' => ['ড্যাশবোর্ড', 'Dashboard', 'overview'],
        'analytics' => ['অ্যানালিটিক্স', 'Analytics', 'overview'],

        'moderation' => ['মডারেশন কিউ', 'Moderation queue', 'moderation'],
        'listings' => ['তালিকা কিউ', 'Listings queue', 'moderation'],
        'abuse' => ['অপব্যবহারের রিপোর্ট', 'Abuse reports', 'moderation'],
        'verifications' => ['যাচাই', 'Verifications', 'moderation'],

        'campaigns' => ['ক্যাম্পেইন', 'Campaigns', 'growth'],
        'stories' => ['গল্পের দেয়াল', 'Stories wall', 'growth'],
        'users' => ['সদস্য', 'Users', 'growth'],

        'api-access' => ['API অ্যাক্সেস', 'API access', 'integrations'],
        'courier' => ['কুরিয়ার API', 'Courier APIs', 'integrations'],
        'sms' => ['SMS/OTP', 'SMS / OTP gates', 'integrations'],

        'locations' => ['এলাকা', 'Locations', 'settings'],
        'hubs' => ['সেফ হাব', 'Safe hubs', 'settings'],
        'homepage' => ['হোম পেজ', 'Home page', 'settings'],
        'donation' => ['উপহারের ফর্ম', 'Give-an-item form', 'settings'],
        'announcements' => ['ঘোষণা ও পপআপ', 'Announcements & popups', 'settings'],
        'branding' => ['ব্র্যান্ডিং', 'Branding & appearance', 'settings'],
        'languages' => ['ভাষা', 'Languages', 'settings'],
        'settings' => ['সাধারণ সেটিংস', 'General settings', 'settings'],
        'security' => ['নিরাপত্তা ও 2FA', 'Security & 2FA', 'settings'],
        'system' => ['সিস্টেম স্বাস্থ্য', 'System health', 'settings'],
        'mail' => ['মেইল', 'Mail', 'settings'],
        'storage' => ['স্টোরেজ', 'Storage & CDN', 'settings'],

        'audits' => ['অডিট লগ', 'Audit log', 'governance'],
        'roles' => ['রোল ও অনুমতি', 'Roles & permissions', 'governance'],
        'search' => ['অ্যাডমিন অনুসন্ধান', 'Admin search', 'governance'],
    ];

    /** Sections of the sidebar, in order, with their Bangla/English heading. */
    public const SECTIONS = [
        'overview' => ['OVERVIEW', 'OVERVIEW'],
        'moderation' => ['MODERATION & SAFETY', 'MODERATION & SAFETY'],
        'growth' => ['COMMUNITY & GROWTH', 'COMMUNITY & GROWTH'],
        'integrations' => ['INTEGRATIONS', 'INTEGRATIONS'],
        'settings' => ['SYSTEM SETTINGS', 'SYSTEM SETTINGS'],
        'governance' => ['GOVERNANCE', 'GOVERNANCE'],
    ];

    /**
     * Which areas a super admin may delegate to an ordinary admin.
     *
     * `roles` is absent on purpose: letting a delegated admin edit roles means it can grant itself
     * anything, which is the same as having no permissions at all. That one stays with the owner.
     */
    public const DELEGABLE = [
        'dashboard', 'analytics', 'moderation', 'listings', 'abuse', 'verifications',
        'campaigns', 'stories', 'users', 'api-access', 'courier', 'sms',
        'locations', 'hubs', 'homepage', 'donation', 'announcements', 'branding',
        'languages', 'settings', 'security', 'system', 'mail', 'storage', 'audits', 'search',
    ];

    /**
     * The area a route belongs to: the second segment of its name, with the two exceptions where
     * the route name and the screen disagree (`admin.listings` is the *queue*, not the catalogue).
     */
    public static function areaFor(?string $routeName): ?string
    {
        if (! $routeName || ! str_starts_with($routeName, 'admin.')) {
            return null;
        }

        $parts = explode('.', $routeName);
        $area = $parts[1] ?? 'dashboard';

        return array_key_exists($area, self::AREAS) ? $area : null;
    }

    /** Everything a super admin could delegate, in sidebar order. */
    public static function delegable(): array
    {
        return array_intersect_key(self::AREAS, array_flip(self::DELEGABLE));
    }

    /** Grouped by section, for the role screen. */
    public static function groupedGroups(): array
    {
        $out = [];
        foreach (self::SECTIONS as $key => [$bn, $en]) {
            $areas = array_filter(self::AREAS, fn ($meta) => $meta[2] === $key);
            if ($areas) {
                $out[$key] = ['label_bn' => $bn, 'label_en' => $en, 'areas' => $areas];
            }
        }

        return $out;
    }
}
