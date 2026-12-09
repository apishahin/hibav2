<?php

namespace App\Support;

use App\Models\AdminSetting;

/**
 * ধাপ A6 — how much the "give an item" form asks, and in what order.
 *
 * The form was 13 fields in a single column: 8.3 phone screens, one Publish button at the very
 * bottom, and a "Save Draft" button that only ran an alert saying drafts do not exist. A steward
 * could not turn a field off, and could not make one matter without editing Blade.
 *
 * Everything a steward decides about that form now lives in one setting (`donation.form`), and
 * every value here has a shipped default, so a blank or damaged setting still produces a working
 * form. The defaults are the form as it reads today — this phase changes the arrangement, not the
 * English copy of anyone's gift.
 *
 * ------------------------------------------------------------------ the rules, stated once
 *
 *   1. Four fields are structural, not optional: title, description, category, condition. The
 *      listing table and every card in the app read them. A steward may mark them optional; they
 *      cannot make the form unable to produce a listing at all — `required` for those four is
 *      stored but never removes the field.
 *   2. A hidden field is never required. If someone hides the photo slot, photos stop being
 *      mandatory in the same breath.
 *   3. Numbers are numbers. A photo minimum above the maximum is clamped, not trusted.
 *   4. Nothing here decides what is legal — the controller still validates every value it stores.
 *      This decides what is *asked*.
 */
class DonationForm
{
    /** The three steps, in the order they are walked. */
    public const STEPS = [
        'item' => ['কী দিচ্ছেন', 'What you are giving', 'inventory_2'],
        'where' => ['কোথায় ও কীভাবে', 'Where and how', 'handshake'],
        'publish' => ['নিশ্চিত করে প্রকাশ', 'Check and publish', 'task_alt'],
    ];

    /**
     * Fields a listing cannot be drawn or found without: cards read the title, the category is
     * what the filter pills and the search use, and the condition is printed on the card.
     */
    public const STRUCTURAL = ['title', 'category', 'condition'];

    /**
     * Fields that must stay on the form but may be optional.
     *
     * The pledge is not a preference: a listing published without it is not a gift, it is a sale
     * waiting to happen. So the steward cannot hide it — and also cannot switch it off, which is
     * what `Pinned` means here rather than "cannot be edited".
     */
    public const PINNED = ['consent'];

    /**
     * Every field the form can show, where it lives, and what it is called on screen.
     *
     * `required` is the shipped default; `on` is whether the field ships visible.
     */
    public const FIELDS = [
        // step 1 — the gift itself
        'photos' => ['step' => 'item', 'required' => false, 'on' => true, 'bn' => 'ছবি', 'en' => 'Photos'],
        'title' => ['step' => 'item', 'required' => true, 'on' => true, 'bn' => 'উপহারের নাম', 'en' => 'Title'],
        'category' => ['step' => 'item', 'required' => true, 'on' => true, 'bn' => 'ক্যাটাগরি', 'en' => 'Category'],
        'condition' => ['step' => 'item', 'required' => true, 'on' => true, 'bn' => 'অবস্থা', 'en' => 'Condition'],
        'description' => ['step' => 'item', 'required' => true, 'on' => true, 'bn' => 'বিবরণ', 'en' => 'Description'],

        // step 2 — where it is handed over
        'location' => ['step' => 'where', 'required' => false, 'on' => true, 'bn' => 'এলাকা', 'en' => 'Area'],
        'safe_hub_id' => ['step' => 'where', 'required' => true, 'on' => true, 'bn' => 'সেফ হাব', 'en' => 'Safe hub'],
        'handover_mode' => ['step' => 'where', 'required' => true, 'on' => true, 'bn' => 'হস্তান্তরের ধরন', 'en' => 'Handover mode'],
        'visible_days' => ['step' => 'where', 'required' => false, 'on' => true, 'bn' => 'কত দিন তালিকায় থাকবে', 'en' => 'Listing period'],

        // step 3 — the pledge, and the two decisions a giver makes at the end
        'consent' => ['step' => 'publish', 'required' => true, 'on' => true, 'bn' => 'অঙ্গীকার', 'en' => 'Pledge'],
        'pin_note' => ['step' => 'publish', 'required' => false, 'on' => true, 'bn' => '৬-সংখ্যার পিনের নিয়ম', 'en' => 'Handover PIN note'],
        'preview' => ['step' => 'publish', 'required' => false, 'on' => true, 'bn' => 'প্রিভিউ কার্ড', 'en' => 'Preview card'],
    ];

    /** Photo count limits the steward may choose between. */
    public const PHOTO_MAX = 6;

    /** The shipped defaults — the form exactly as it reads today, plus the arrangement. */
    public static function defaults(): array
    {
        $settings = ['fields' => [], 'photo_min' => 0, 'steps_on' => true, 'draft_on' => true];

        foreach (self::FIELDS as $key => $meta) {
            $settings['fields'][$key] = ['on' => $meta['on'], 'required' => $meta['required']];
        }

        return $settings;
    }

    /**
     * The settings as they should be used: defaults, then whatever is stored, in range.
     *
     * @return array{fields: array<string, array{on: bool, required: bool}>, photo_min: int, steps_on: bool, draft_on: bool}
     */
    public static function settings(): array
    {
        $saved = AdminSetting::get('donation.form');
        $saved = is_string($saved) ? (json_decode($saved, true) ?: []) : (is_array($saved) ? $saved : []);

        $out = self::defaults();

        foreach (self::FIELDS as $key => $meta) {
            $row = $saved['fields'][$key] ?? null;

            if (! is_array($row)) {
                continue;   // untouched field keeps its shipped default
            }

            $on = array_key_exists('on', $row) ? (bool) $row['on'] : $meta['on'];

            // Rule 1: the structural and pinned fields cannot leave the form.
            if (self::isLocked($key)) {
                $on = true;
            }

            $out['fields'][$key] = [
                'on' => $on,
                // Rule 2: a hidden field is never required.
                'required' => $on && (array_key_exists('required', $row) ? (bool) $row['required'] : $meta['required']),
            ];
        }

        // Rule 3: the photo minimum lives between 0 and the maximum, whatever was stored.
        $out['photo_min'] = max(0, min(self::PHOTO_MAX, (int) ($saved['photo_min'] ?? 0)));

        if (! $out['fields']['photos']['on']) {
            $out['photo_min'] = 0;
        }

        // The pledge is asked, always: there is no legitimate listing that skips it.
        $out['fields']['consent']['required'] = true;

        $out['steps_on'] = array_key_exists('steps_on', $saved) ? (bool) $saved['steps_on'] : true;
        $out['draft_on'] = array_key_exists('draft_on', $saved) ? (bool) $saved['draft_on'] : true;

        return $out;
    }

    /** Cannot be taken off the form. */
    public static function isLocked(string $field): bool
    {
        return in_array($field, self::STRUCTURAL, true) || in_array($field, self::PINNED, true);
    }

    /** ------------------------------------------------------------------ asking

    /** Is this field on the form? */
    public static function shows(string $field): bool
    {
        if (self::isLocked($field)) {
            return true;   // rule 1 — decided here, once, not in each caller
        }

        return self::settings()['fields'][$field]['on'] ?? false;
    }

    /** Must this field be filled? */
    public static function requires(string $field): bool
    {
        return self::settings()['fields'][$field]['required'] ?? false;
    }

    /** The fields of one step that are actually on the form. */
    public static function fieldsFor(string $step): array
    {
        $settings = self::settings();

        return array_keys(array_filter(
            self::FIELDS,
            fn ($meta, $key) => $meta['step'] === $step && ($settings['fields'][$key]['on'] ?? false),
            ARRAY_FILTER_USE_BOTH,
        ));
    }

    /** How many photos a listing must carry before it can be published. */
    public static function photoMin(): int
    {
        return self::settings()['photo_min'];
    }

    public static function stepsOn(): bool
    {
        return self::settings()['steps_on'];
    }

    public static function draftOn(): bool
    {
        return self::settings()['draft_on'];
    }

    /**
     * The steps worth drawing: a step with no visible field is skipped rather than shown empty.
     *
     * @return array<string, array{0: string, 1: string, 2: string}>
     */
    public static function visibleSteps(): array
    {
        $out = [];

        foreach (self::STEPS as $key => $meta) {
            if (self::fieldsFor($key) !== []) {
                $out[$key] = $meta;
            }
        }

        // The publish step always has a button, even with every optional field off.
        $out['publish'] ??= self::STEPS['publish'];

        return $out;
    }
}
