<?php

namespace App\Support;

use App\Models\AdminSetting;

/**
 * ধাপ O — which language this page is being read in, and what the other language says.
 *
 * The site is bilingual by design: every label has an English face and a Bangla face, and
 * until now both were printed at once (a Bangla heading with a small English caption, or the
 * other way round). That reads well on a bilingual poster and badly on a form: a member who
 * reads Bangla should not have to filter English out of every button.
 *
 * The rule this class implements is the one the client chose:
 *
 *   · the reader's language is the **primary** line;
 *   · the other language becomes the small hint underneath, where a hint already existed;
 *   · nothing is invented — if there is no other-language text, nothing is printed;
 *   · an explicit choice by the member wins, then the platform default the steward set,
 *     then `en`.
 *
 * `Lang::pair()` returns both faces so a view can lay them out where they belong; `Lang::t()`
 * returns a single string (`bn` or `en`) for places that must stay one line.
 */
class Lang
{
    /** Languages the interface actually carries. Anything else falls back to English. */
    public const SUPPORTED = ['en', 'bn'];

    /** The language being read right now. */
    public static function current(): string
    {
        $chosen = session('locale');
        if (in_array($chosen, self::SUPPORTED, true)) {
            return $chosen;
        }

        $user = auth()->user();
        if ($user && in_array($user->locale ?? null, self::SUPPORTED, true)) {
            return $user->locale;
        }

        $default = AdminSetting::get('locale.default', 'en');

        return in_array($default, self::SUPPORTED, true) ? $default : 'en';
    }

    /** The other language — the one that becomes the hint. */
    public static function other(?string $current = null): string
    {
        return ($current ?? self::current()) === 'bn' ? 'en' : 'bn';
    }

    public static function isBangla(?string $locale = null): bool
    {
        return ($locale ?? self::current()) === 'bn';
    }

    /**
     * The same label in both languages, in reading order for this reader.
     *
     * `Lang::pair('Browse items', 'উপহার দেখুন')` on a Bangla screen gives
     * `['primary' => 'উপহার দেখুন', 'hint' => 'Browse items']`, and the other way round in
     * English. Either side may be null; the hint is then null rather than an empty space.
     *
     * @return array{primary: ?string, hint: ?string, lang: string, hintLang: string}
     */
    public static function pair(?string $en, ?string $bn, ?string $current = null): array
    {
        $current ??= self::current();
        $en = self::clean($en);
        $bn = self::clean($bn);

        [$primary, $hint] = $current === 'bn' ? [$bn ?? $en, $en] : [$en ?? $bn, $bn];

        // Identical text on both sides is one label, not two.
        if ($hint !== null && $primary !== null && $hint === $primary) {
            $hint = null;
        }

        return [
            'primary' => $primary,
            'hint' => $hint,
            'lang' => $current,
            'hintLang' => $current === 'bn' ? 'en' : 'bn',
        ];
    }

    /** One line only: the reader's language, or the other one if theirs is missing. */
    public static function t(?string $en, ?string $bn, ?string $current = null): string
    {
        return self::pair($en, $bn, $current)['primary'] ?? '';
    }

    /**
     * A Bangla figure for a Bangla screen, an English one for an English screen.
     * Dates are formatted here too, because `d M Y` reads as `09 Dec 2026` in one language
     * and `৯ ডিসে ২০২৬` in the other, and a half-translated date is worse than no date.
     */
    public static function number(int|float|string|null $value, ?string $current = null): string
    {
        $formatted = is_float($value) ? number_format($value, 1) : number_format((int) $value);

        return self::isBangla($current) ? Bengali::digits($formatted) : $formatted;
    }

    public static function date(\DateTimeInterface|string|null $value, string $style = 'short', ?string $current = null): string
    {
        if ($value === null) {
            return '';
        }

        $date = $value instanceof \DateTimeInterface ? $value : \Illuminate\Support\Carbon::parse($value);
        $date->setTimezone('Asia/Dhaka');

        if (! self::isBangla($current)) {
            return $style === 'long' ? $date->format('j F Y') : $date->format('j M Y');
        }

        $months = ['জানু', 'ফেব', 'মার্চ', 'এপ্রি', 'মে', 'জুন', 'জুলা', 'আগ', 'সেপ্ট', 'অক্টো', 'নভে', 'ডিসে'];
        $long = ['জানুয়ারি', 'ফেব্রুয়ারি', 'মার্চ', 'এপ্রিল', 'মে', 'জুন', 'জুলাই', 'আগস্ট', 'সেপ্টেম্বর', 'অক্টোবর', 'নভেম্বর', 'ডিসেম্বর'];
        $month = $style === 'long' ? $long[(int) $date->format('n') - 1] : $months[(int) $date->format('n') - 1];

        return Bengali::digits($date->format('j')).' '.$month.' '.Bengali::digits($date->format('Y'));
    }

    /**
     * "2 days ago" in the reader's language. Laravel's own `diffForHumans()` only speaks the
     * locales it ships with, and `bn` is not one of them — it would print "2 days ago" on a
     * Bangla page. The four spans a gift card can actually show are written out here.
     */
    public static function ago(\DateTimeInterface|string|null $value, ?string $current = null): string
    {
        if ($value === null) {
            return '';
        }

        $date = $value instanceof \DateTimeInterface ? $value : \Illuminate\Support\Carbon::parse($value);
        $now = \Illuminate\Support\Carbon::now();

        if ($date->diffInMinutes($now) < 1) {
            return self::isBangla($current) ? 'এইমাত্র' : 'just now';
        }

        $minutes = (int) $date->diffInMinutes($now);
        $hours = (int) $date->diffInHours($now);
        $days = (int) $date->diffInDays($now);

        if (self::isBangla($current)) {
            return match (true) {
                $minutes < 60 => Bengali::digits($minutes).' মিনিট আগে',
                $hours < 24 => Bengali::digits($hours).' ঘণ্টা আগে',
                $days < 30 => Bengali::digits($days).' দিন আগে',
                default => self::date($date, 'short', $current),
            };
        }

        return match (true) {
            $minutes < 60 => $minutes.' min ago',
            $hours < 24 => $hours.' hr ago',
            $days < 30 => $days.' '.($days === 1 ? 'day' : 'days').' ago',
            default => self::date($date, 'short', $current),
        };
    }

    private static function clean(?string $text): ?string
    {
        if ($text === null) {
            return null;
        }

        $text = trim($text);

        return $text === '' ? null : $text;
    }
}
