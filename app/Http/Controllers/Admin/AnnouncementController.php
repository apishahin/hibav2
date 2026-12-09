<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\AnnouncementDismissal;
use App\Models\AnnouncementEvent;
use App\Models\AdminSetting;
use App\Support\Popups;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\View\View;

/**
 * ধাপ A5 — the popup screen.
 *
 * Everything the system can do is decided on this screen: which announcements exist, what they
 * say in both languages, where their buttons go, who may see them, on which pages, how often, and
 * when they start and stop. Nothing here needs a code change, which was the requirement.
 *
 * Two decisions worth reading before the code:
 *
 *   1. **The button targets are route names, not URLs.** Exactly the reason A4's home-page buttons
 *      are a whitelist: this screen must not become a way to point a public button at anywhere on
 *      the internet. A route name that the app does not ship fails validation here.
 *   2. **"কেন দেখাবে না" is printed per announcement.** The rules are dense (audience, pages,
 *      frequency, caps, dates); a steward who saves something and sees nothing must be able to
 *      read *which* rule is holding it back, in one line, without asking a developer.
 */
class AnnouncementController extends Controller
{
    public function index(Request $request): View
    {
        $announcements = Announcement::query()
            ->withCount([
                'events as impressions_count' => fn ($q) => $q->where('type', AnnouncementEvent::IMPRESSION),
                'events as clicks_count' => fn ($q) => $q->where('type', AnnouncementEvent::CLICK),
                'events as dismissals_count' => fn ($q) => $q->where('type', AnnouncementEvent::DISMISS),
            ])
            ->orderByDesc('is_active')
            ->orderByDesc('priority')
            ->orderByDesc('id')
            ->get();

        $editing = $request->filled('edit')
            ? Announcement::find($request->integer('edit'))
            : null;

        return view('pages.admin.announcements', [
            'announcements' => $announcements,
            'editing' => $editing,
            'settings' => Popups::settings(),
            'kinds' => Announcement::KINDS,
            'audiences' => Announcement::AUDIENCES,
            'pages' => Announcement::PAGES,
            'never' => Popups::NEVER_ON,
            // The same route list the whitelist validates against, so the dropdown and the guard
            // can never disagree.
            'routes' => $this->routeChoices(),
            'stats' => $announcements->mapWithKeys(fn ($a) => [$a->getKey() => Popups::stats($a)]),
            'preview' => $request->filled('preview')
                ? Announcement::find($request->integer('preview'))
                : null,
        ]);
    }

    /** Create or update. One form for both — the fields are the same set. */
    public function save(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'id' => ['nullable', 'integer', 'exists:announcements,id'],
            'name' => ['required', 'string', 'max:120'],
            'kind' => ['required', 'string', 'in:'.implode(',', array_keys(Announcement::KINDS))],
            'priority' => ['nullable', 'integer', 'min:-99', 'max:99'],
            'audience' => ['required', 'string', 'in:'.implode(',', array_keys(Announcement::AUDIENCES))],

            'title_bn' => ['required', 'string', 'max:160'],
            'title_en' => ['required', 'string', 'max:160'],
            'body_bn' => ['nullable', 'string', 'max:600'],
            'body_en' => ['nullable', 'string', 'max:600'],
            // A bare filename inside public/images, never a path. Same rule as the home page.
            'image' => ['nullable', 'string', 'max:120', 'regex:/^[A-Za-z0-9._-]+\.(jpg|jpeg|png|webp)$/'],

            'primary_label_bn' => ['nullable', 'string', 'max:60'],
            'primary_label_en' => ['nullable', 'string', 'max:60'],
            'primary_route' => ['nullable', 'string', 'in:'.implode(',', array_keys($this->routeChoices()))],
            'secondary_label_bn' => ['nullable', 'string', 'max:60'],
            'secondary_label_en' => ['nullable', 'string', 'max:60'],
            'secondary_route' => ['nullable', 'string', 'in:'.implode(',', array_keys($this->routeChoices()))],
            'dismiss_label_bn' => ['nullable', 'string', 'max:60'],
            'dismiss_label_en' => ['nullable', 'string', 'max:60'],

            'pages_on' => ['nullable', 'array'],
            'pages_on.*' => ['string', 'in:'.implode(',', array_keys(Announcement::PAGES))],
            'pages_off' => ['nullable', 'array'],
            'pages_off.*' => ['string', 'in:'.implode(',', array_keys(Announcement::PAGES))],

            'delay_seconds' => ['nullable', 'integer', 'min:0', 'max:60'],
            'scroll_percent' => ['nullable', 'integer', 'min:0', 'max:100'],
            'frequency_hours' => ['nullable', 'integer', 'min:0', 'max:720'],
            'max_views' => ['nullable', 'integer', 'min:1', 'max:99'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
        ], [
            'image.regex' => 'ছবির নাম শুধু ফাইলের নাম হবে (যেমন: drive.jpg) — পুরো ঠিকানা বা ফোল্ডার নয়।',
            'primary_route.in' => 'বোতামের গন্তব্য অ্যাপের নিজের একটি পাতা হতে হবে — বাইরের লিংক নয়।',
            'secondary_route.in' => 'বোতামের গন্তব্য অ্যাপের নিজের একটি পাতা হতে হবে — বাইরের লিংক নয়।',
            'ends_at.after_or_equal' => 'শেষের তারিখ শুরুর তারিখের আগে হতে পারে না।',
        ]);

        // A new announcement has no `id` in the payload at all — `??` and not a bare read.
        $announcement = ! empty($data['id']) ? Announcement::findOrFail($data['id']) : new Announcement();
        $isNew = ! $announcement->exists;

        $announcement->fill([
            'name' => $data['name'],
            'kind' => $data['kind'],
            'priority' => $data['priority'] ?? 0,
            'audience' => $data['audience'],
            'title_bn' => $data['title_bn'],
            'title_en' => $data['title_en'],
            'body_bn' => $data['body_bn'] ?? null,
            'body_en' => $data['body_en'] ?? null,
            'image' => $data['image'] ?? null,
            'primary_label_bn' => $data['primary_label_bn'] ?? null,
            'primary_label_en' => $data['primary_label_en'] ?? null,
            'primary_route' => $data['primary_route'] ?? null,
            'secondary_label_bn' => $data['secondary_label_bn'] ?? null,
            'secondary_label_en' => $data['secondary_label_en'] ?? null,
            'secondary_route' => $data['secondary_route'] ?? null,
            'dismiss_label_bn' => $data['dismiss_label_bn'] ?? null,
            'dismiss_label_en' => $data['dismiss_label_en'] ?? null,
            'pages_on' => array_values($data['pages_on'] ?? []),
            'pages_off' => array_values($data['pages_off'] ?? []),
            'delay_seconds' => $data['delay_seconds'] ?? 0,
            'scroll_percent' => $data['scroll_percent'] ?? 0,
            'frequency_hours' => $data['frequency_hours'] ?? 0,
            'max_views' => $data['max_views'] ?? null,
            'starts_at' => $data['starts_at'] ?? null,
            'ends_at' => $data['ends_at'] ?? null,
            // Checkboxes: absent means off, which is why they are read from the request, not $data.
            'is_active' => $request->boolean('is_active'),
            'first_visit_only' => $request->boolean('first_visit_only'),
            'once_per_session' => $request->boolean('once_per_session'),
        ])->save();

        return redirect()
            ->route('admin.announcements', ['edit' => $announcement->getKey()])
            ->with('status', $isNew ? 'নতুন ঘোষণা তৈরি হয়েছে।' : 'ঘোষণাটি সংরক্ষণ করা হয়েছে।');
    }

    /** Switch one on or off without opening the form. */
    public function toggle(Request $request, Announcement $announcement): RedirectResponse
    {
        $announcement->forceFill(['is_active' => ! $announcement->is_active])->save();

        return back()->with('status', $announcement->is_active
            ? 'ঘোষণাটি এখন চালু।'
            : 'ঘোষণাটি বন্ধ করা হয়েছে — কোথাও দেখাবে না।');
    }

    /** Delete for good, with its events and dismissals (cascade). */
    public function destroy(Announcement $announcement): RedirectResponse
    {
        $announcement->delete();

        return redirect()->route('admin.announcements')->with('status', 'ঘোষণাটি মুছে ফেলা হয়েছে।');
    }

    /**
     * "আবার দেখাও" — forget who said "do not show again".
     *
     * Editing the words is not enough: someone who pressed the button made a promise with us, and
     * it holds until a steward explicitly decides otherwise. This is that decision, and it is a
     * button with its own confirmation rather than a side effect of saving the form.
     */
    public function rearm(Announcement $announcement): RedirectResponse
    {
        $n = AnnouncementDismissal::query()->where('announcement_id', $announcement->getKey())->delete();

        return back()->with('status', "{$n} জনের “আর দেখাবে না” মুছে ফেলা হয়েছে — আবার দেখা যাবে।");
    }

    /** Reset the whole system's own settings (on/off, first-visit, one-at-a-time). */
    public function saveSettings(Request $request): RedirectResponse
    {
        AdminSetting::put(Popups::SETTINGS_KEY, [
            'on' => $request->boolean('on'),
            'first_visit' => $request->boolean('first_visit'),
            'max_per_page' => max(0, min(1, (int) $request->input('max_per_page', 1))),
            'respect_reduced_motion' => $request->boolean('respect_reduced_motion'),
        ]);

        return back()->with('status', 'পপআপ সিস্টেমের সেটিংস সংরক্ষণ করা হয়েছে।');
    }

    /**
     * The routes a button may point at: a hand-picked public list, plus whatever the announcements
     * whitelist already names. Not "every route in the app" — an admin panel URL is not a place to
     * send the public.
     */
    private function routeChoices(): array
    {
        $names = array_keys(Announcement::PAGES);
        $extra = ['requests.index', 'stories.index', 'hubs.map', 'safety.centre', 'mediator.desk'];

        $out = [];
        foreach (array_unique(array_merge($names, $extra)) as $name) {
            if (Route::has($name)) {
                $out[$name] = Announcement::PAGES[$name] ?? $name;
            }
        }

        return $out;
    }
}
