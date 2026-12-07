<?php

namespace App\Support;

use App\Models\AdminSetting;

/**
 * ধাপ P — everything the installable app needs, in one place.
 *
 * The web shell, the manifest and the service worker have to agree on four things: the name,
 * the colours, the icon, and which paths are worth keeping offline. Written twice, a steward's
 * rename would reach one surface and not the other — so they are read here, once, and every
 * surface asks this class.
 *
 * The icon is a real upload (steward → Branding & Appearance → Install icon) and is stored on
 * exactly the disk the rest of the media lives on (MediaStore::disk()), so switching to R2 later
 * moves the icon with the photos instead of leaving a broken manifest behind.
 */
class Pwa
{
    /** Defaults, used until a steward saves something. */
    public const DEFAULTS = [
        'name_bn' => 'হীবা',
        'name_en' => 'Hiba',
        'short_name_bn' => 'হীবা',
        'short_name_en' => 'Hiba',
        'theme_color' => '#0D725C',
        'background_color' => '#F8FAF9',
        'icon_path' => null,                 // null = the shipped logo
    ];

    public const DIR = 'pwa';               // folder on the media disk
    public const SIZES = [192, 512];
    public const FALLBACK_ICON = '/images/logo.png';

    /** The service worker's version. Bump this whenever its behaviour changes. */
    public const SW_VERSION = 'pwa-1';

    /** Every setting, with defaults filled in. */
    public static function settings(): array
    {
        $saved = AdminSetting::remembered('pwa', []);

        return array_merge(self::DEFAULTS, is_array($saved) ? array_intersect_key($saved, self::DEFAULTS) : []);
    }

    /** The reader's language decides which name stands in front. */
    public static function name(): string
    {
        $s = self::settings();

        return (string) (app()->getLocale() === 'bn' ? $s['name_bn'] : $s['name_en']);
    }

    /** The name in the other language — printed as the small hint, like every other screen. */
    public static function nameOther(): string
    {
        $s = self::settings();

        return (string) (app()->getLocale() === 'bn' ? $s['name_en'] : $s['name_bn']);
    }

    /**
     * Short name — what fits under the icon on a home screen. Launchers truncate around 12
     * characters, so anything longer is cut here rather than by the launcher.
     */
    public static function shortName(): string
    {
        $s = self::settings();
        $value = (string) (app()->getLocale() === 'bn' ? $s['short_name_bn'] : $s['short_name_en']);

        return mb_strlen($value) > 12 ? mb_substr($value, 0, 12) : $value;
    }

    public static function themeColor(): string
    {
        return (string) self::settings()['theme_color'];
    }

    public static function backgroundColor(): string
    {
        return (string) self::settings()['background_color'];
    }

    /**
     * Path of the icon, absolute from the site root. Used for both sizes on purpose: a steward
     * uploads one square image and the manifest declares it at both sizes rather than shipping a
     * second file nobody chose. Android scales down cleanly; scaling *up* is what turns a logo
     * into mush, so the uploader refuses anything narrower than 512.
     *
     * Deliberately not absolute-with-host: the manifest is read by a browser that is already on
     * the site, so a path keeps the app working behind any hostname — a preview URL, a staging
     * domain, or the production one — without a rebuild. It also means the same code serves both
     * languages and both disks (local `/storage`, or the R2 public domain once storage moves).
     */
    public static function iconPath(): string
    {
        $file = self::settings()['icon_path'];

        if (! $file) {
            return self::FALLBACK_ICON;
        }

        try {
            return MediaStore::url(MediaStore::disk(), self::DIR.'/'.$file);
        } catch (\Throwable) {
            return self::FALLBACK_ICON;
        }
    }

    /** The same thing, absolute — for the Apple touch icon, which some iOS versions want fully qualified. */
    public static function iconUrl(): string
    {
        return url(self::iconPath());
    }

    /**
     * The manifest as an array.
     *
     * `start_url` carries the language, so a member who installed the Bangla app does not land
     * on the English one after a cold start. `id` is stable across languages — changing it would
     * make the browser treat a language switch as a second install.
     */
    public static function manifest(): array
    {
        $bn = app()->getLocale() === 'bn';

        return [
            'id' => '/',
            'name' => self::name().' · '.($bn ? 'উপহার ও পারস্পরিক সহায়তা' : 'Gifting & mutual aid'),
            'short_name' => self::shortName(),
            'description' => $bn
                ? 'প্রতিবেশীর সঙ্গে বিনামূল্যে উপহার দেওয়া-নেওয়ার নিরাপদ জায়গা।'
                : 'A safe place to give and receive gifts with your neighbours, free.',
            'start_url' => '/?lang='.app()->getLocale(),
            'scope' => '/',
            'display' => 'standalone',
            'display_override' => ['standalone', 'minimal-ui'],
            'theme_color' => self::themeColor(),
            'background_color' => self::backgroundColor(),
            'lang' => $bn ? 'bn-BD' : 'en',
            'dir' => 'ltr',
            'categories' => ['lifestyle', 'social'],
            'icons' => [
                ['src' => self::iconPath(), 'sizes' => '192x192', 'type' => 'image/png', 'purpose' => 'any'],
                ['src' => self::iconPath(), 'sizes' => '512x512', 'type' => 'image/png', 'purpose' => 'any'],
                // Android crops a maskable icon to the launcher's own shape, so the artwork needs
                // breathing room. The same square is declared honestly rather than pretending it
                // is padded — a steward who wants a padded one can upload it.
                ['src' => self::iconPath(), 'sizes' => '512x512', 'type' => 'image/png', 'purpose' => 'maskable'],
            ],
            'shortcuts' => [
                [
                    'name' => $bn ? 'উপহার খুঁজুন' : 'Browse gifts',
                    'url' => '/listings',
                    'icons' => [['src' => self::iconPath(), 'sizes' => '192x192']],
                ],
                [
                    'name' => $bn ? 'উপহার দিন' : 'Give a gift',
                    'url' => '/give-an-item',
                    'icons' => [['src' => self::iconPath(), 'sizes' => '192x192']],
                ],
            ],
        ];
    }

    /**
     * The offline page the service worker falls back to. Kept as one list so the worker and the
     * tests cannot drift apart.
     */
    public static function offlinePath(): string
    {
        return '/offline';
    }
}
