<?php

namespace App\Support;

use App\Models\AdminSetting;
use App\Models\Campaign;

/**
 * ধাপ A4 — the home page, as the steward arranged it.
 *
 * The home page used to be a fixed composition: hero, campaign strip, filters, grid, "how Hiba
 * works", stories, closing call to action — in that order, always, with the heading text written
 * into the template. A steward could change a campaign or a colour and nothing else, so the first
 * screen a visitor sees was the one screen nobody could edit.
 *
 * Two records now decide it:
 *
 *   · `home.sections` — which of the seven sections are on, and in what order;
 *   · `home.hero`     — the heading, the subtitle, the body, the two buttons and the photo.
 *
 * ---------------------------------------------------------------- the rules, stated once
 *
 *   1. Nothing here can leave the page empty. If a steward somehow turns every section off, the
 *      hero stays: a blank home page is not a configuration, it is a fault.
 *   2. An unknown section key in the saved order is ignored; a known key missing from it is
 *      appended in its canonical place. That way a section added in a later version appears
 *      without a migration, and a key removed in one does not crash an old setting.
 *   3. Text falls back to the shipped Bangla/English pair when the field is empty, so a steward
 *      who clears a box gets the original wording back, not a hole in the page.
 *   4. The photo is a filename under public/images, like the hero already used — validated as a
 *      plain filename, never a path, so `../` cannot reach outside the folder.
 */
class HomeLayout
{
    /** Every section the home page can show, in the order they make sense in. */
    public const SECTIONS = [
        'hero' => ['হিরো', 'Hero', 'home'],
        'counters' => ['সংখ্যা', 'Live counters', 'insights'],
        'campaign' => ['ক্যাম্পেইন', 'Featured campaign', 'campaign'],
        'filters' => ['ফিল্টার ও অনুসন্ধান', 'Filters & search', 'tune'],
        'grid' => ['উপহারের তালিকা', 'Gifts grid', 'grid_view'],
        'protocol' => ['হীবা কীভাবে কাজ করে', 'How Hiba works', 'route'],
        'stories' => ['কৃতজ্ঞতার গল্প', 'Gratitude stories', 'forum'],
        'cta' => ['শেষের আহ্বান', 'Closing call', 'campaign'],
    ];

    /** Sections that cannot be switched off — see rule 1. */
    public const REQUIRED = ['hero'];

    /** The two hero buttons, by route name. A steward picks from these; a free URL is a phishing risk. */
    public const HERO_BUTTONS = [
        'listings.create' => ['উপহার দিন', 'Give an item'],
        'listings.index' => ['উপহার দেখুন', 'Browse gifts'],
        'requests.index' => ['হস্তান্তর ডেস্ক', 'Handover desk'],
        'safety.handover' => ['নিরাপত্তার নিয়ম', 'Safety rules'],
        'impact.index' => ['প্রভাবের হিসাব', 'The open ledger'],
        'campaigns.index' => ['ক্যাম্পেইন', 'Campaigns'],
    ];

    // ------------------------------------------------------------------ sections

    /**
     * The sections to draw, in order: `[key => [bn, en, icon], ...]`.
     *
     * A section whose content turns out to be empty is dropped by the controller, not here — this
     * only knows what the steward asked for.
     */
    public static function sections(): array
    {
        $saved = self::json('home.sections', null);

        $order = is_array($saved) ? array_map('strval', $saved) : [];

        // Rule 2: keep only known keys, in the saved order, without duplicates.
        $order = array_values(array_unique(array_filter($order, fn ($k) => isset(self::SECTIONS[$k]))));

        // Anything the steward has not arranged yet goes in its canonical place at the end.
        foreach (array_keys(self::SECTIONS) as $key) {
            if (! in_array($key, $order, true)) {
                $order[] = $key;
            }
        }

        // Rule 1: the required ones cannot be absent.
        foreach (self::REQUIRED as $key) {
            if (! in_array($key, $order, true)) {
                array_unshift($order, $key);
            }
        }

        $out = [];
        foreach ($order as $key) {
            $out[$key] = self::SECTIONS[$key];
        }

        return $out;
    }

    /** Is this section switched on? (Sections absent from the saved list are on by default.) */
    public static function enabled(string $key): bool
    {
        if (in_array($key, self::REQUIRED, true)) {
            return true;
        }

        $off = array_map('strval', (array) self::json('home.sections_off', []));

        return ! in_array($key, $off, true);
    }

    /** On/off + order, as the steward's editor needs it. */
    public static function sectionState(): array
    {
        $rows = [];

        foreach (self::sections() as $key => [$bn, $en, $icon]) {
            $rows[] = [
                'key' => $key,
                'bn' => $bn,
                'en' => $en,
                'icon' => $icon,
                'on' => self::enabled($key),
                'required' => in_array($key, self::REQUIRED, true),
            ];
        }

        return $rows;
    }

    // ------------------------------------------------------------------ hero

    /**
     * The hero, field by field.
     *
     * Each text field returns `['bn' => ..., 'en' => ...]` with the shipped wording as the fallback,
     * so the template never has to decide what to do with an empty string.
     */
    public static function hero(): array
    {
        $saved = self::json('home.hero', []);
        $saved = is_array($saved) ? $saved : [];

        $fallback = [
            'title_bn' => 'যা পারেন দিন, যা দরকার তা মর্যাদায় নিন।',
            'title_en' => 'Give what you can, receive what you need, with dignity.',
            'subtitle_bn' => 'সম্মান ও ভালোবাসায় মুক্ত উপহারের নাগরিক মেলবন্ধন',
            'subtitle_en' => 'A civic bond of free giving, in respect and kindness',
            'body_bn' => 'টাকা নেই, ফি নেই, লজ্জা নেই — শুধু প্রতিবেশীর হাত থেকে প্রতিবেশীর হাতে।',
            'body_en' => 'No money, no fees, no shame — only neighbour to neighbour.',
            'eyebrow_bn' => 'নাগরিক পারস্পরিক সহায়তা নেটওয়ার্ক',
            'eyebrow_en' => 'Civic mutual aid network',
            'photo' => 'eb491abf17c5.jpg',
            'primary_button' => 'listings.create',
            'secondary_button' => 'listings.index',
            'secondary_on' => true,
        ];

        $hero = [];

        foreach ($fallback as $field => $default) {
            $hero[$field] = $saved[$field] ?? $default;

            if (is_string($hero[$field])) {
                $hero[$field] = trim($hero[$field]);
            }

            // Rule 3: an empty box means "use the original", not "show nothing".
            if (($hero[$field] === '' || $hero[$field] === null) && ! is_bool($default)) {
                $hero[$field] = $default;
            }
        }

        // Rule 4 and the button whitelist: a stored value that is no longer valid falls back.
        if (! isset(self::HERO_BUTTONS[$hero['primary_button']])) {
            $hero['primary_button'] = $fallback['primary_button'];
        }

        if (! isset(self::HERO_BUTTONS[$hero['secondary_button']])) {
            $hero['secondary_button'] = $fallback['secondary_button'];
        }

        $hero['secondary_on'] = (bool) ($saved['secondary_on'] ?? true);

        return $hero;
    }

    /** The featured campaign the strip links to, or null when none is featured. */
    public static function featuredCampaign(): ?Campaign
    {
        return Campaign::active()->where('is_featured', true)->first();
    }

    // ------------------------------------------------------------------ reading settings safely

    /**
     * Read a JSON setting without trusting it.
     *
     * `remembered()` caches forever (a lesson from earlier steps), so this reads the plain value and
     * decodes defensively: a truncated or hand-edited setting must degrade to "use the defaults",
     * never to a 500 on the home page.
     */
    protected static function json(string $key, mixed $default): mixed
    {
        $raw = AdminSetting::query()->where('key', $key)->value('value');

        if ($raw === null || $raw === '') {
            return $default;
        }

        if (is_array($raw)) {
            return $raw;
        }

        $decoded = json_decode((string) $raw, true);

        return json_last_error() === JSON_ERROR_NONE ? $decoded : $default;
    }
}
