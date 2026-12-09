<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminSetting;
use App\Models\Campaign;
use App\Support\HomeLayout;
use App\Support\ImpactNumbers;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * ধাপ A4 — the home page the steward actually controls.
 *
 * Everything on this screen is a setting the public page reads back:
 *
 *   · the hero — heading, subtitle, body, photo, the two buttons (from a whitelist of routes);
 *   · the counter strip — which tiles, live or promotional, and a promotional tile's own wording;
 *   · the section order — drag the arrows, switch a section off and it leaves the page.
 *
 * The validation is the guard rail: a photo must be a bare filename inside public/images, a button
 * must be one of the routes the app ships, and a promotional number is stored as a number. Nothing
 * here accepts a URL, so this screen cannot be used to point a public button at somewhere else.
 */
class HomePageController extends Controller
{
    public function edit(): View
    {
        return view('pages.admin.homepage', [
            'hero' => HomeLayout::hero(),
            'buttons' => HomeLayout::HERO_BUTTONS,
            'sections' => HomeLayout::sectionState(),
            'counters' => ImpactNumbers::counters(),
            'counterDefinitions' => ImpactNumbers::counterDefinitions(),
            'live' => ImpactNumbers::all(),
            'campaigns' => Campaign::orderByDesc('is_featured')->orderBy('title')->get(),
            'featured' => HomeLayout::featuredCampaign(),
        ]);
    }

    /** The hero: text, photo and the two buttons. */
    public function saveHero(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title_bn' => ['required', 'string', 'max:140'],
            'title_en' => ['required', 'string', 'max:180'],
            'subtitle_bn' => ['nullable', 'string', 'max:180'],
            'subtitle_en' => ['nullable', 'string', 'max:180'],
            'body_bn' => ['nullable', 'string', 'max:400'],
            'body_en' => ['nullable', 'string', 'max:400'],
            'eyebrow_bn' => ['nullable', 'string', 'max:80'],
            'eyebrow_en' => ['nullable', 'string', 'max:80'],
            // A bare filename, never a path: `../`, `http://` and slashes are all refused.
            'photo' => ['required', 'string', 'max:120', 'regex:/^[A-Za-z0-9._-]+\.(jpg|jpeg|png|webp)$/'],
            'primary_button' => ['required', 'string', 'in:'.implode(',', array_keys(HomeLayout::HERO_BUTTONS))],
            'secondary_button' => ['required', 'string', 'in:'.implode(',', array_keys(HomeLayout::HERO_BUTTONS))],
        ], [
            'photo.regex' => 'ছবির নাম শুধু ফাইলের নাম হবে (যেমন: hero.jpg) — পুরো ঠিকানা বা ফোল্ডার নয়।',
            'primary_button.in' => 'বোতামটি তালিকার বাইরে — তালিকা থেকে একটি বেছে নিন।',
        ]);

        $data['secondary_on'] = $request->boolean('secondary_on');

        AdminSetting::put('home.hero', $data);

        return back()->with('status', 'হিরো হালনাগাদ হয়েছে — হোম পেজে এখনই দেখা যাবে।');
    }

    /** The counter strip: which tiles, live or promotional, and the promotional wording. */
    public function saveCounters(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'counters' => ['required', 'array'],
            'counters.*.on' => ['nullable'],
            'counters.*.mode' => ['nullable', 'in:live,promo'],
            'counters.*.value' => ['nullable', 'integer', 'min:0', 'max:9999999'],
            'counters.*.label_bn' => ['nullable', 'string', 'max:60'],
            'counters.*.label_en' => ['nullable', 'string', 'max:60'],
            'counters.*.note_bn' => ['nullable', 'string', 'max:80'],
        ]);

        // Start from what is stored, then overwrite only the tiles this request actually sent.
        // A half-filled form (or a future partial save) must never blank the strip.
        $existing = AdminSetting::get('home.counters');
        $existing = is_string($existing) ? (json_decode($existing, true) ?: []) : (is_array($existing) ? $existing : []);
        $clean = [];

        foreach ($existing as $key => $row) {
            if (in_array($key, ImpactNumbers::counterDefinitions(), true) && is_array($row)) {
                $clean[$key] = $row;
            }
        }

        foreach ($validated['counters'] as $key => $row) {
            if (! in_array($key, ImpactNumbers::counterDefinitions(), true)) {
                continue;   // an unknown tile is ignored, not stored
            }

            $clean[$key] = [
                'on' => (bool) ($row['on'] ?? false),
                'mode' => ($row['mode'] ?? 'live') === 'promo' ? 'promo' : 'live',
                'value' => (int) ($row['value'] ?? 0),
                'label_bn' => $row['label_bn'] ?? null,
                'label_en' => $row['label_en'] ?? null,
                'note_bn' => $row['note_bn'] ?? null,
            ];
        }

        AdminSetting::put('home.counters', $clean);

        return back()->with('status', 'সংখ্যার সারি হালনাগাদ হয়েছে।');
    }

    /** The section order and which ones are on. */
    public function saveSections(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'order' => ['required', 'array'],
            'order.*' => ['string'],
            'off' => ['nullable', 'array'],
            'off.*' => ['string'],
        ]);

        // HomeLayout::sections() already drops unknown keys, appends anything missing and keeps the
        // required ones; storing its answer means a damaged request cannot leave the page broken.
        $order = array_values(array_filter(
            array_map('strval', $validated['order']),
            fn ($k) => isset(HomeLayout::SECTIONS[$k]),
        ));

        // The stored order is the one the page will use: the request's order, with anything it left
        // out appended. A damaged or partial request must not be able to hide a section forever.
        $order = array_values(array_unique($order));

        foreach (array_keys(HomeLayout::SECTIONS) as $key) {
            if (! in_array($key, $order, true)) {
                $order[] = $key;
            }
        }

        AdminSetting::put('home.sections', $order);

        $off = array_values(array_filter(
            array_map('strval', $validated['off'] ?? []),
            fn ($k) => isset(HomeLayout::SECTIONS[$k]) && ! in_array($k, HomeLayout::REQUIRED, true),
        ));

        AdminSetting::put('home.sections_off', $off);

        return back()->with('status', 'সেকশনের ক্রম ও চালু/বন্ধ সংরক্ষণ হয়েছে।');
    }
}
