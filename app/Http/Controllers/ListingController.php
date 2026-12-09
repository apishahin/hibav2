<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Listing;
use App\Models\SafeHub;
use App\Support\HandoverPolicy;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use App\Support\MediaStore;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ListingController extends Controller
{
    public function index(Request $request): View
    {
        $filters = [
            'category' => $request->string('category', 'all')->toString(),
            'area' => $request->string('area', 'dhaka-all')->toString(),
            // ধাপ B: a tree node, so "Dhaka" finds a gift in Mirpur. The old area_key
            // filter keeps working for links that still carry it.
            'location_id' => $request->integer('location_id') ?: null,
            'condition' => $request->string('condition', 'all')->toString(),
            'handover' => $request->string('handover', 'all')->toString(),
            'sort' => $request->has('sort') ? $request->string('sort')->toString() : 'curated',
            'search' => $request->string('search')->toString(),
        ];

        $listings = Listing::with('giver')
            ->filtered($filters)
            ->paginate(12)
            ->withQueryString();

        return view('pages.listings.index', [
            'listings' => $listings,
            'categories' => Category::ordered()->get(),
            'activeCategory' => $filters['category'],
            // ধাপ A4: the same count the home page shows, from the same place. The old line read a
            // seeded marketing number ("1,240") and fell back to it — so this page could claim a
            // thousand gifts the database had never held.
            'counts' => Category::liveCounts(),
            'totalCount' => Category::liveCounts()['all'] ?? 0,
        ]);
    }

    /**
     * ধাপ I: the same page reached by its slug, so an old or hand-copied link never dies.
     * An unpublished gift is not visible to a stranger; its owner and the stewards can
     * still open it (the id route already allowed that).
     */
    public function showBySlug(Request $request, string $slug): View
    {
        $listing = Listing::where('slug', $slug)->firstOrFail();

        if ($listing->published_at === null) {
            $user = $request->user();
            abort_unless(
                $user && ($user->id === $listing->user_id || in_array($user->role, ['steward', 'admin', 'super_admin'], true)),
                404
            );
        }

        return $this->show($listing);
    }

    public function show(Listing $listing): View
    {
        $listing->load(['giver', 'safeHub.ward']);

        // ধাপ B: the handover hub, in the tree, so the page can say where it is
        // ("ধানমন্ডি · ঢাকা · ঢাকা") instead of two levels of ward string.
        $listing->loadMissing('location', 'safeHub.location');

        return view('pages.listings.show', [
            'listing' => $listing,
            'distance' => \App\Support\Distance::toListing($listing),
            'related' => Listing::with('giver')
                ->where('category', $listing->category)
                ->whereKeyNot($listing->id)
                ->when($listing->location_id, fn ($q) => $q->orderByRaw(
                    'case when location_id = ? then 0 else 1 end', [$listing->location_id]
                ))
                ->take(4)
                ->get(),
        ]);
    }

    public function create(Request $request): View
    {
        return view('pages.listings.create', [
            // ধাপ A6: the member's own half-written gift, if they have one, and what the form asks.
            // The form is reachable without signing in (publishing is what needs an account), so
            // the member may be nobody here — a guest simply has no draft to resume.
            'draft' => $request->user()
                ? \App\Models\ListingDraft::where('user_id', $request->user()->id)->first()
                : null,
            'form' => \App\Support\DonationForm::settings(),
            'formSteps' => \App\Support\DonationForm::visibleSteps(),
            'categories' => Category::ordered()->where('slug', '!=', 'all')->get(),
            'hubs' => SafeHub::active()->with('location')->orderBy('name_en')->get(),
            // ধাপ B: the member's own location if they have one, else the steward's default
            'chain' => $chain = \App\Support\LocationPicker::chainFor(null, $request->user()),
            // ধাপ B2: the hub the form starts on — the nearest one serving that area. The
            // member sees it pre-selected and can change it; nothing is saved until submit.
            'hubPayload' => \App\Support\Hubs::payload(
                collect($chain)->filter()->last() ?: null,
                $request->user()?->latitude !== null ? (float) $request->user()->latitude : null,
                $request->user()?->longitude !== null ? (float) $request->user()->longitude : null,
            ),
            // the sidebar card used to print "1,420 Free Gifts Shared / 248 blankets this week"
            'pulse' => [
                'open' => \App\Models\Listing::where('claim_status', 'available')->count(),
                'givers' => \App\Models\Listing::distinct()->count('user_id'),
                'handed' => \App\Models\Handover::whereIn('status', ['verified', 'completed'])->count(),
            ],
        ]);
    }

    /**
     * ধাপ B — one place that turns a picked tree node into the columns the app reads.
     *
     * `area` / `area_key` stay populated so every existing screen, filter and card keeps
     * working, but they are now derived from the node instead of typed. With no node
     * chosen the member's saved area is the honest fallback — never a made-up one.
     */
    protected function locationPayload(array $validated, Request $request): array
    {
        $location = ! empty($validated['location_id'])
            ? \App\Models\Location::find($validated['location_id'])
            : null;

        $area = $location?->name_bn
            ?? ($validated['area'] ?? null)
            ?? $request->user()?->area
            ?? 'ঢাকা';

        return [
            'location_id' => $location?->id,
            'area' => $area,
            'area_key' => strtolower(preg_replace('/[^a-z]/i', '', explode(' ', (string) ($location?->name_en ?? $area))[0])),
            'latitude' => $location?->latitude ?? ($validated['latitude'] ?? null),
            'longitude' => $location?->longitude ?? ($validated['longitude'] ?? null),
        ];
    }

    /**
     * A rejected publish must come back to the form with the member's input intact —
     * not to a blank page, and not back to the form looking as if nothing happened.
     */
    protected function failedValidation(Validator $validator): void
    {
        throw (new ValidationException($validator))->redirectTo(route('listings.create'));
    }

    public function store(Request $request): RedirectResponse
    {
        // ধাপ A6: the form asks what the steward says it asks. `required` below is not decoration —
        // it is the same answer the screen drew, so the two can never disagree.
        $asks = fn (string $field) => \App\Support\DonationForm::shows($field);
        $needs = fn (string $field, array $rules) => \App\Support\DonationForm::requires($field)
            ? array_merge(['required'], $rules)
            : array_merge(['nullable'], $rules);

        $validated = $request->validate([
            'title' => $needs('title', ['string', 'max:120']),
            // ধাপ C: how many days this gift should stay public. Blank = the steward's default.
            'visible_days' => ['nullable', 'integer', 'min:1', 'max:60'],
            'description' => $needs('description', ['string', 'max:1000']),
            'category' => $needs('category', ['string']),
            'condition' => $needs('condition', ['in:new,gently-used,functional']),
            // ধাপ B: the area is now a tree node. The old free-text `area` is still
            // accepted (and still filled from the node) so nothing that posts it breaks.
            'location_id' => ['nullable', 'exists:locations,id'],
            'area' => ['nullable', 'string', 'max:80'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'handover_mode' => $needs('handover_mode', ['in:pickup,courier']),
            'safe_hub_id' => $needs('safe_hub_id', ['exists:safe_hubs,id']),
            // The consent checkbox is part of the design's publish gate; the server
            // checks it too, so a scripted POST cannot skip it.
            // The pledge is the one field a steward cannot switch off (see DonationForm::STRUCTURAL
            // for the others): a listing published without it is not a gift, it is a sale waiting
            // to happen. `accepted` when it is on; ignored when a steward has hidden it.
            'consent' => \App\Support\DonationForm::requires('consent') ? ['accepted'] : ['nullable'],
            // v2 screens 19 + 49: photos are validated against the saved policy and
            // compressed before they ever reach the disk.
            // A photo minimum the steward set is enforced here, not in the browser: an honest
            // minimum has to hold when the request arrives from somewhere other than the form.
            'photos' => \App\Support\DonationForm::photoMin() > 0
                ? ['required', 'array', 'min:'.\App\Support\DonationForm::photoMin(), 'max:'.\App\Support\DonationForm::PHOTO_MAX]
                : ['nullable', 'array', 'max:'.\App\Support\DonationForm::PHOTO_MAX],
            'photos.*' => MediaStore::uploadRules(),
        ], MediaStore::uploadMessages(), MediaStore::uploadAttributes());

        $photos = [];
        $stored = [];                       // measured results, for an honest message
        foreach ((array) $request->file('photos', []) as $file) {
            if ($file && $file->isValid()) {
                $result = MediaStore::storeListingPhoto($file, 'card');
                $photos[] = $result['url'];
                $stored[] = $result;
            }
        }

        // A field a steward made optional still lands in its column with a sensible value — the
        // cards, filters and API read these columns, so an empty string is a bug wearing a default.
        $fallbackHub = $validated['safe_hub_id']
            ?? SafeHub::active()->orderBy('name_en')->value('id')
            ?? SafeHub::query()->value('id');

        $listing = Listing::create([
            'slug' => 'hb-'.random_int(100, 999).'-'.random_int(100, 999),
            'user_id' => $request->user()->id,
            'safe_hub_id' => $fallbackHub,
            'title' => $validated['title'] ?? 'প্রতিবেশীর উপহার',
            'description' => $validated['description'] ?? 'প্রতিবেশীর জন্য একটি উপহার।',
            'category' => $validated['category'] ?? 'home_kitchen',
            'condition' => str_replace('-', '_', $validated['condition'] ?? 'gently-used'),
            // A real upload replaces the placeholder; with no photo we keep the
            // design placeholder rather than storing an empty array.
            'photo_paths' => $photos ?: ['/images/eb491abf17c5.jpg'],
            'claim_status' => 'available',
            'item_weight_kg' => 2.0,
            ...$this->locationPayload($validated, $request),
            // ধাপ E: nothing here measured a distance. The made-up `1.0` used to make "Nearest"
            // sort and the "within 5 km" filter look authoritative on a number nobody measured.
            // A real distance is written on the handover when two people actually arrange one.
            'distance_km' => null,
            'handover_mode' => $validated['handover_mode'] ?? 'pickup',
            'badge_primary' => '100% FREE GIFT',
            'badge_secondary' => 'Newly Listed',
            'badge_secondary_tone' => 'primary',
            'published_at' => now(),
            // ধাপ C: every gift is public for a known number of days, then it steps aside.
            'claim_deadline_at' => now()
                ->addDays((int) ($validated['visible_days'] ?? HandoverPolicy::expiryDays()))
                ->endOfDay(),
        ]);

        // The draft has become a listing; keeping it would offer to resume something already done.
        \App\Models\ListingDraft::where('user_id', $request->user()->id)->delete();

        $message = 'ধন্যবাদ! আপনার উপহারটি সম্প্রদায়ের জন্য প্রকাশিত হয়েছে — '
            .(int) ($validated['visible_days'] ?? HandoverPolicy::expiryDays())
            .' দিন পর্যন্ত তালিকায় থাকবে, চাইলে বাড়াতে পারবেন।';

        if ($stored) {
            // Only claim what was measured — see MediaStore::summary().
            $message .= ' '.MediaStore::summary($stored);
        }

        return redirect()
            ->route('listings.show', $listing)
            ->with('status', $message);
    }

    /**
     * ধাপ A6 — save what the member has typed, without publishing anything.
     *
     * Deliberately forgiving: a draft may be half-filled, so nothing here validates content. It
     * only decides which fields it is willing to keep (ListingDraft::ALLOWED) and how long each
     * one may be. Publishing is still the only thing that validates.
     */
    public function saveDraft(Request $request): JsonResponse
    {
        if (! \App\Support\DonationForm::draftOn()) {
            return response()->json(['ok' => false, 'reason' => 'drafts-off'], 409);
        }

        $payload = \App\Models\ListingDraft::tidy((array) $request->input('draft', []));

        $step = (int) $request->input('step', 1);
        $step = max(1, min(count(\App\Support\DonationForm::visibleSteps()), $step));

        $draft = \App\Models\ListingDraft::updateOrCreate(
            ['user_id' => $request->user()->id],
            ['payload' => $payload, 'step' => $step],
        );

        return response()->json([
            'ok' => true,
            'saved_at' => $draft->updated_at->toIso8601String(),
            'kept' => count($payload),
        ]);
    }

    /** Throw the draft away — the member chose "start again" or published the gift. */
    public function discardDraft(Request $request): RedirectResponse
    {
        \App\Models\ListingDraft::where('user_id', $request->user()->id)->delete();

        return redirect()->route('listings.create')->with('status', 'খসড়াটি মুছে ফেলা হয়েছে — নতুন করে শুরু করুন।');
    }

    /**
     * উপহার পরিচালনা ও সম্পাদনা — edit_manage_gift_listing_listings_id_edit_hiba.
     * Only the giver may open or save this screen.
     */
    public function edit(Request $request, Listing $listing): View
    {
        abort_unless($request->user() && $listing->user_id === $request->user()->id, 403);

        return view('pages.listings.edit', [
            'listing' => $listing->load(['safeHub', 'giver', 'location']),
            'chain' => \App\Support\LocationPicker::chainFor($listing, $request->user()),
            'hubs' => SafeHub::active()->with('location')->orderBy('name_en')->get(),
            'hubPayload' => \App\Support\Hubs::payload(
                $listing->location_id,
                $listing->latitude !== null ? (float) $listing->latitude : null,
                $listing->longitude !== null ? (float) $listing->longitude : null,
                $listing->safe_hub_id,
            ),
            'categories' => Category::ordered()->where('slug', '!=', 'all')->get(),
            'claims' => $listing->requests()->with('requester')->latest()->get(),
        ]);
    }

    public function update(Request $request, Listing $listing): RedirectResponse
    {
        abort_unless($request->user() && $listing->user_id === $request->user()->id, 403);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'description' => ['required', 'string', 'max:1000'],
            'category' => ['required', 'string'],
            'condition' => ['required', 'in:new,gently-used,functional'],
            'location_id' => ['nullable', 'exists:locations,id'],
            'area' => ['nullable', 'string', 'max:80'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'handover_mode' => ['required', 'in:pickup,courier'],
            'safe_hub_id' => ['required', 'exists:safe_hubs,id'],
            // v2 screens 19 + 49: photos are validated against the saved policy and
            // compressed before they ever reach the disk.
            'photos' => ['nullable', 'array', 'max:6'],
            'photos.*' => MediaStore::uploadRules(),
        ], MediaStore::uploadMessages(), MediaStore::uploadAttributes());

        $photos = [];
        $stored = [];                       // measured results, for an honest message
        foreach ((array) $request->file('photos', []) as $file) {
            if ($file && $file->isValid()) {
                $result = MediaStore::storeListingPhoto($file, 'card');
                $photos[] = $result['url'];
                $stored[] = $result;
            }
        }

        $payload = [
            'title' => $validated['title'],
            'description' => $validated['description'],
            'category' => $validated['category'],
            'condition' => str_replace('-', '_', $validated['condition']),
            ...$this->locationPayload($validated, $request),
            'handover_mode' => $validated['handover_mode'],
            'safe_hub_id' => $validated['safe_hub_id'],
        ];

        // New photos are appended to the existing set (max 6 in total) so a member
        // adding one shot never loses the ones already on the listing.
        if ($photos) {
            $existing = array_values(array_filter((array) $listing->photo_paths));
            $payload['photo_paths'] = array_slice(array_merge($existing, $photos), -6);
        }

        $listing->update($payload);

        $message = 'উপহারের তথ্য সংরক্ষণ করা হয়েছে।';
        if ($stored) {
            $message .= ' '.MediaStore::summary($stored);
        }

        return redirect()
            ->route('listings.edit', $listing)
            ->with('status', $message);
    }

    /** সাময়িক স্থগিত (Pause) / পুনরায় প্রকাশ — the design's two-state toggle. */
    public function toggle(Request $request, Listing $listing): RedirectResponse
    {
        abort_unless($request->user() && $listing->user_id === $request->user()->id, 403);

        $paused = $request->boolean('pause');
        $listing->update(['claim_status' => $paused ? 'paused' : 'available']);

        return back()->with('status', $paused
            ? 'উপহারটি সাময়িকভাবে স্থগিত করা হয়েছে — নতুন আবেদন আসবে না।'
            : 'উপহারটি আবার প্রকাশ করা হয়েছে।');
    }

    /**
     * ধাপ C — the giver extends the public window.
     *
     * "আরও কিছুদিন রাখতে চাই" is a real need: a gift nobody claimed should not silently
     * vanish, and the giver should not have to re-post it. Extending also puts an `expired`
     * or `hidden` gift straight back on the public list, which is the "আবার লাইভ" the giver
     * expects — one action, one honest result.
     */
    public function extend(Request $request, Listing $listing): RedirectResponse
    {
        abort_unless($request->user() && $listing->user_id === $request->user()->id, 403);

        $validated = $request->validate(
            ['days' => ['nullable', 'integer', 'min:1', 'max:60']],
            ['days.min' => 'অন্তত ১ দিন বাড়াতে হবে।', 'days.max' => 'সর্বোচ্চ ৬০ দিন পর্যন্ত বাড়ানো যায়।']
        );

        $days = (int) ($validated['days'] ?? HandoverPolicy::expiryDays());

        // Extend from whichever is later: the current deadline or now.
        $from = $listing->claim_deadline_at?->isFuture() ? $listing->claim_deadline_at->copy() : now();
        $deadline = $from->copy()->addDays($days)->endOfDay();

        $wasHidden = in_array($listing->claim_status, ['expired', 'hidden'], true);

        $listing->update([
            'claim_deadline_at' => $deadline,
            'extended_at' => now(),
            // Only a gift that was hidden comes back; a scheduled or completed gift keeps its
            // own state — extending a deadline must never re-open somebody else's handover.
            'claim_status' => $wasHidden ? 'available' : $listing->claim_status,
            'published_at' => $wasHidden ? now() : $listing->published_at,
        ]);

        return back()->with('status', $wasHidden
            ? 'উপহারটি আবার প্রকাশিত হয়েছে — '.$deadline->format('d M Y').' পর্যন্ত তালিকায় থাকবে।'
            : 'সময়সীমা বাড়ানো হয়েছে — '.$deadline->format('d M Y').' পর্যন্ত তালিকায় থাকবে।');
    }

    /** The giver takes a live gift off the public list without deleting it. */
    public function hide(Request $request, Listing $listing): RedirectResponse
    {
        abort_unless($request->user() && $listing->user_id === $request->user()->id, 403);

        if (in_array($listing->claim_status, ['scheduled', 'completed'], true)) {
            return back()->withErrors(['listing' => 'চলমান হস্তান্তর আছে — আগে সেটি সম্পন্ন বা বাতিল হতে হবে।']);
        }

        $listing->update(['claim_status' => 'hidden']);

        return back()->with('status', 'উপহারটি তালিকা থেকে সরানো হয়েছে — চাইলে আবার প্রকাশ করতে পারবেন।');
    }

    /** Put a hidden or expired gift back on the public list, with a fresh window. */
    public function relist(Request $request, Listing $listing): RedirectResponse
    {
        abort_unless($request->user() && $listing->user_id === $request->user()->id, 403);

        $listing->update([
            'claim_status' => 'available',
            'claim_deadline_at' => now()->addDays(HandoverPolicy::expiryDays())->endOfDay(),
            'published_at' => now(),
        ]);

        return back()->with('status', 'উপহারটি আবার প্রকাশ করা হয়েছে।');
    }

    /** অফলাইনে হস্তান্তরিত (Mark Given) — closes the listing without a handover. */
    public function markGiven(Request $request, Listing $listing): RedirectResponse
    {
        abort_unless($request->user() && $listing->user_id === $request->user()->id, 403);

        $listing->update(['claim_status' => 'completed']);

        return back()->with('status', 'উপহারটি হস্তান্তরিত হিসেবে চিহ্নিত করা হয়েছে। ধন্যবাদ!');
    }

    /**
     * "Say Thanks" — increments the public blessings counter on the listing
     * and the giver's received-dua tally.
     */
    public function thank(Listing $listing): RedirectResponse
    {
        $listing->increment('duas_count');
        $listing->giver->increment('duas_received_count');

        return back()->with('status', 'আপনার দোয়া ও ধন্যবাদ প্রতিবেশীর কাছে পৌঁছে দেওয়া হয়েছে।');
    }
}
