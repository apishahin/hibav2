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
        ]);
    }

    public function store(Request $request, Listing $listing): RedirectResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'min:10', 'max:1000'],
            'handover_window' => ['nullable', 'string', 'max:80'],
            'intended_use' => ['nullable', 'string', 'max:120'],
        ]);

        if ($listing->user_id === $request->user()->id) {
            return back()->withErrors(['message' => 'আপনি নিজের উপহারের জন্য অনুরোধ করতে পারবেন না।']);
        }

        if (! $listing->isAvailable()) {
            return back()->withErrors(['message' => 'এই উপহারটি ইতিমধ্যে অন্য একজন প্রতিবেশী গ্রহণ করেছেন।']);
        }

        GiftRequest::updateOrCreate(
            ['listing_id' => $listing->id, 'requester_id' => $request->user()->id],
            [
                'message' => $validated['message'],
                'intended_use' => $validated['intended_use'] ?? null,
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

    /** The giver accepts one neighbour's request for their own gift. */
    public function approve(Request $request, GiftRequest $giftRequest): RedirectResponse
    {
        $giftRequest->load('listing');
        abort_unless($giftRequest->listing?->user_id === $request->user()->id, 403);

        $giftRequest->update(['status' => 'approved']);
        $giftRequest->listing->update(['claim_status' => 'requested']);

        return back()->with('status', 'অনুরোধটি অনুমোদিত হয়েছে। সেফ হাব হস্তান্তরের সময় নির্ধারণ করুন।');
    }
}
