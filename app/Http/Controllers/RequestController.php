<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Models\Request as GiftRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RequestController extends Controller
{
    /**
     * "কার্যক্রম ও নিরাপদ বিনিময় / Handover Desk" — manage_requests_claims_handovers_hiba.
     *
     * Outgoing requests are what the member asked for; the design also keeps a
     * mirror of the requests other neighbours sent on the member's own gifts,
     * because the same desk is where both sides of a handover are confirmed.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        $outgoing = GiftRequest::with(['listing.safeHub', 'listing.giver'])
            ->where('requester_id', $user->id)
            ->latest()
            ->get();

        $incoming = GiftRequest::with(['listing', 'requester'])
            ->whereHas('listing', fn ($q) => $q->where('user_id', $user->id))
            ->latest()
            ->get();

        // ধাপ B: how far each requester is from the donor's own position. Null (printed as
        // "দূরত্ব অজানা") when either side has no coordinate — never 0 km.
        $originLat = $user->latitude ?? $incoming->first()?->listing?->latitude;
        $originLng = $user->longitude ?? $incoming->first()?->listing?->longitude;
        $incomingDistances = $incoming->mapWithKeys(function (GiftRequest $r) use ($originLat, $originLng) {
            $km = \App\Support\Geo::between(
                $originLat, $originLng,
                $r->latitude ?? $r->requester?->latitude,
                $r->longitude ?? $r->requester?->longitude,
            );

            return [$r->id => $km === null ? null : \App\Support\Geo::format($km)];
        })->all();

        $scheduled = $outgoing->filter(fn ($r) => $r->status === 'approved')->count()
            + $incoming->filter(fn ($r) => $r->status === 'approved')->count();

        $completed = $outgoing->filter(fn ($r) => $r->status === 'completed')->count()
            + $incoming->filter(fn ($r) => $r->status === 'completed')->count();

        $nextSlot = $incoming->concat($outgoing)
            ->map(fn ($r) => $r->listing?->safeHub)
            ->filter()
            ->first();

        return view('pages.requests.index', [
            'outgoing' => $outgoing,
            'incoming' => $incoming,
            'incomingDistances' => $incomingDistances,
            'counts' => [
                'pending' => $outgoing->where('status', 'pending')->count()
                    + $incoming->where('status', 'pending')->count(),
                'approved' => $scheduled,
                'completed' => $completed,
            ],
            'nextSlot' => $nextSlot,
            // ধাপ F2: the member's own allowance, on their own desk — the same resolver every
            // other screen uses, so the number here can never disagree with the button there.
            'requestLimit' => $request->user() ? \App\Support\RequestLimit::check($request->user()) : null,
            'giveToGet' => \App\Support\RequestLimit::giveToGet(),
        ]);
    }

    public function store(Request $request, Listing $listing): RedirectResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'min:10', 'max:1000'],
            'handover_window' => ['nullable', 'string', 'max:80'],
            'intended_use' => ['nullable', 'string', 'max:120'],
            // ধাপ C: when the requester could manage, and which ways of handing over they can.
            // A preference the donor sees on the plan screen — it never books anything.
            'preferred_at' => ['nullable', 'date', 'after:now'],
            'handover_methods' => ['nullable', 'array'],
            'handover_methods.*' => ['string', \Illuminate\Validation\Rule::in(array_keys(\App\Support\HandoverPolicy::METHODS))],
        ], [
            'preferred_at.after' => 'একটা ভবিষ্যতের সময় বেছে নিন।',
        ]);

        if ($listing->user_id === $request->user()->id) {
            return back()->withErrors(['message' => 'আপনি নিজের উপহারের জন্য অনুরোধ করতে পারবেন না।']);
        }

        if (! $listing->isAvailable()) {
            return back()->withErrors(['message' => 'এই উপহারটি ইতিমধ্যে অন্য একজন প্রতিবেশী গ্রহণ করেছেন।']);
        }

        // ধাপ F: one rule, checked here — not only on the button. Re-asking for the same gift is
        // an update of an existing request, so it is never counted twice.
        $existing = GiftRequest::where('listing_id', $listing->id)
            ->where('requester_id', $request->user()->id)
            ->first();

        $verdict = \App\Support\RequestLimit::check($request->user(), $existing);
        if (! $verdict['allowed']) {
            return back()->withErrors(['message' => $verdict['message']])->withInput();
        }

        GiftRequest::updateOrCreate(
            ['listing_id' => $listing->id, 'requester_id' => $request->user()->id],
            [
                'message' => $validated['message'],
                'intended_use' => $validated['intended_use'] ?? null,
                'preferred_at' => $validated['preferred_at'] ?? null,
                'handover_methods' => $validated['handover_methods'] ?? null,
                'status' => 'pending',
                // ধাপ B: where the requester was when they asked — a later move must not
                // rewrite the distance the handover was planned around.
                'latitude' => $request->user()->latitude,
                'longitude' => $request->user()->longitude,
            ]
        );

        return redirect()
            ->route('requests.index')
            ->with('status', 'ধন্যবাদ! আপনার অনুরোধটি সম্মানের সাথে প্রতিবেশীর কাছে পাঠানো হয়েছে।');
    }

    /** The member takes back a request before the giver accepts it. */
    public function withdraw(Request $request, GiftRequest $giftRequest): RedirectResponse
    {
        abort_unless($giftRequest->requester_id === $request->user()->id, 403);

        $giftRequest->update(['status' => 'withdrawn']);

        return back()->with('status', 'আপনার অনুরোধটি প্রত্যাহার করা হয়েছে।');
    }

    /** The giver respectfully declines a neighbour's request. */
    public function decline(Request $request, GiftRequest $giftRequest): RedirectResponse
    {
        $giftRequest->load('listing');
        abort_unless($giftRequest->listing?->user_id === $request->user()->id, 403);

        $giftRequest->update(['status' => 'declined']);

        return back()->with('status', 'অনুরোধটি বিনম্রভাবে ফিরিয়ে দেওয়া হয়েছে — উপহারটি অন্য প্রতিবেশীর জন্য উন্মুক্ত থাকবে।');
    }

    /**
     * The giver accepts a neighbour's request — and is taken straight to planning.
     *
     * Accepting is a promise; the date, the method and the place are what make it real.
     * So `approve` does not pretend the handover exists: it approves, reserves the gift, and
     * opens the plan form where the donor chooses how and when. Nothing is "scheduled" until
     * that form is submitted (see Handovers::plan).
     */
    public function approve(Request $request, GiftRequest $giftRequest): RedirectResponse
    {
        $giftRequest->load('listing');
        abort_unless($giftRequest->listing?->user_id === $request->user()->id, 403);

        if (! in_array($giftRequest->status, ['pending', 'approved'], true)) {
            return back()->withErrors(['request' => 'এই অনুরোধটি আর সক্রিয় নেই।']);
        }

        $giftRequest->update(['status' => 'approved']);

        // Reserved, not closed: the gift stops taking new requests while the donor plans,
        // and stays visible to its own two people.
        $giftRequest->listing->update([
            'claim_status' => 'requested',
            'claim_deadline_at' => $giftRequest->listing->claim_deadline_at
                ?? now()->addDays(\App\Support\HandoverPolicy::expiryDays()),
        ]);

        return redirect()
            ->route('requests.plan', $giftRequest)
            ->with('status', 'অনুরোধটি অনুমোদিত হয়েছে। এখন মাধ্যম ও সময় ঠিক করুন।');
    }

    /**
     * GET /requests/{id}/plan — the donor sets how, when and where.
     *
     * One screen, everything the decision needs: the methods the steward allows, the slots
     * the policy opens, the nearest safe hub for this gift's own area, and the neighbour's
     * own preference as a starting point. A date is proposed, never imposed.
     */
    public function plan(Request $request, GiftRequest $giftRequest): View
    {
        $giftRequest->load(['listing.safeHub', 'listing.location', 'requester']);
        abort_unless($giftRequest->listing?->user_id === $request->user()->id, 403);

        $listing = $giftRequest->listing;
        $policy = \App\Support\HandoverPolicy::all();
        // The live arrangement, never history: a verified handover must not be re-planned.
        $existing = \App\Models\Handover::where('listing_id', $listing->id)
            ->whereIn('status', ['scheduled', 'in_progress'])
            ->first();

        return view('pages.requests.plan', [
            'giftRequest' => $giftRequest,
            'listing' => $listing,
            'policy' => $policy,
            'methods' => \App\Support\HandoverPolicy::METHODS,
            'existing' => $existing,
            'hubPayload' => \App\Support\Handovers::hubPayload($listing),
            'suggestedHub' => \App\Support\Handovers::suggestedHub($listing),
            // The requester's own "when I can manage" becomes the suggested slot, not a rule.
            'suggested' => $giftRequest->preferred_at?->copy()->max(\App\Support\HandoverPolicy::earliest())
                ?? \App\Support\HandoverPolicy::earliest()->copy()->addHour(),
            'slots' => \App\Support\HandoverPolicy::slotsFor(
                $giftRequest->preferred_at?->copy()->max(\App\Support\HandoverPolicy::earliest())
                    ?? \App\Support\HandoverPolicy::earliest()->copy()->addHour()
            ),
            'windowLabel' => \App\Support\HandoverPolicy::windowLabel(),
        ]);
    }

    /**
     * POST /requests/{id}/plan — the donor commits to a method, a date and a place.
     *
     * Validated against the policy, not against hard-coded numbers: an hour nobody could
     * reach, a method the steward switched off, or a hub that is not active is refused with
     * a sentence explaining which rule was hit.
     */
    public function planStore(Request $request, GiftRequest $giftRequest): RedirectResponse
    {
        $giftRequest->load(['listing', 'requester']);
        abort_unless($giftRequest->listing?->user_id === $request->user()->id, 403);

        $listing = $giftRequest->listing;
        $policy = \App\Support\HandoverPolicy::all();

        // ধাপ A3: several offers are allowed, so the rules are about the LIST. `method` is still
        // accepted on its own — the API and any cached form send the old shape, and breaking them
        // silently would be worse than reading both.
        $methodsIn = collect((array) $request->input('methods', $request->input('method')))
            ->filter()->map(fn ($m) => (string) $m)->all();
        $offersHub = in_array('hub', $methodsIn, true);

        $rules = [
            'methods' => ['required_without:method', 'array', 'min:1', 'max:'.count($policy['methods'])],
            'methods.*' => [\Illuminate\Validation\Rule::in($policy['methods'])],
            'method' => ['required_without:methods', \Illuminate\Validation\Rule::in($policy['methods'])],
            'scheduled_at' => ['required', 'date',
                'after_or_equal:'.\App\Support\HandoverPolicy::earliest()->format('Y-m-d H:i:s'),
                'before_or_equal:'.\App\Support\HandoverPolicy::latest()->format('Y-m-d H:i:s')],
            'note' => ['nullable', 'string', 'max:400'],
            'micro_spot_decal' => ['nullable', 'string', 'max:8'],
            'safe_hub_id' => [$offersHub ? 'required' : 'nullable', 'exists:safe_hubs,id'],
        ];

        $validated = $request->validate($rules, [
            'methods.required_without' => 'অন্তত একটি মাধ্যম বেছে নিন — অথবা ঠিক করুন কে বাছবে।',
            'methods.max' => 'সর্বোচ্চ '.count($policy['methods']).'টি মাধ্যম দেওয়া যায়।',
            'methods.*.in' => 'স্টুয়ার্ড এই মাধ্যমটি এখন বন্ধ রেখেছেন — অন্য একটি বেছে নিন।',
            'method.in' => 'স্টুয়ার্ড এই মাধ্যমটি এখন বন্ধ রেখেছেন — অন্য একটি বেছে নিন।',
            'scheduled_at.after_or_equal' => 'অন্তত '.(int) $policy['min_notice_hours'].' ঘণ্টা পরে একটা সময় দিন।',
            'scheduled_at.before_or_equal' => 'সর্বোচ্চ '.(int) $policy['max_days_ahead'].' দিন পর্যন্ত তারিখ দেওয়া যায়।',
            'safe_hub_id.required' => 'হাব বেছে নিলে কোন হাব, সেটাও বেছে নিতে হবে।',
        ]);

        // `methods` may be missing when the old single `method` was sent; offersFrom() reads both,
        // so the support layer stays the one place that decides what an offer is.
        $handover = \App\Support\Handovers::plan($giftRequest, $validated);

        // Two honest endings. One offer is settled immediately; several means the next move is
        // the recipient's, and telling the donor "নির্ধারিত হয়েছে" would describe a promise that
        // has not been made yet.
        if ($handover->hasChosenMethod()) {
            return redirect()
                ->route('handovers.pin', $handover)
                ->with('status', 'হস্তান্তর নির্ধারিত হয়েছে — দুই পক্ষের কাছেই পাস পাঠানো হয়েছে।');
        }

        return redirect()
            ->route('handovers.pin', $handover)
            ->with('status', 'প্রস্তাব পাঠানো হয়েছে — প্রাপক '.count($handover->offers()).'টি পথের মধ্যে একটি বেছে নিলে পাস তৈরি হবে।');
    }
}
