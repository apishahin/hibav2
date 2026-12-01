<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Models\Request as GiftRequest;
use App\Models\Ward;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * "মর্যাদাপূর্ণ নাগরিক চাহিদা ও উইশলিস্ট" — community_wishlist_requests_hiba.
 *
 * A wish is a member's dignified statement of need. On the platform a wish is
 * stored as a gift request that has no listing yet (the request's message is
 * the need), so this screen shows every open wish in the member's ward without
 * inventing a second data model. Where a wish has since been matched to a real
 * gift the wish is shown as fulfilled.
 */
class WishlistController extends Controller
{
    public function index(Request $request): View
    {
        $ward = $request->query('ward', 'all');
        $search = trim((string) $request->query('search'));
        $urgentOnly = $request->boolean('urgent');

        $wards = Ward::orderBy('name_en')->get();

        // Open wishes = pending requests that do not yet point at a listing we
        // can match, plus every pending request on an available gift (those are
        // neighbours asking for something that is still on the shelf).
        $wishes = GiftRequest::with(['requester', 'listing.safeHub'])
            ->whereIn('status', ['pending', 'approved'])
            ->latest()
            ->get()
            ->when($search !== '', fn ($c) => $c->filter(function ($w) use ($search) {
                $haystack = mb_strtolower(($w->message ?? '').' '.($w->listing->title ?? '').' '.($w->listing->area ?? ''));

                return str_contains($haystack, mb_strtolower($search));
            }))
            ->when($urgentOnly, fn ($c) => $c->filter(fn ($w) => (bool) ($w->listing->is_urgent ?? false)))
            ->when($ward !== 'all', fn ($c) => $c->filter(
                fn ($w) => $w->requester?->ward_id == $ward || $w->listing?->safeHub?->ward_id == $ward
            ))
            ->values();

        $fulfilled = GiftRequest::with(['requester', 'listing'])
            ->where('status', 'completed')
            ->count();

        $available = Listing::where('claim_status', 'available')->count();

        return view('pages.wishlist.index', [
            'wishes' => $wishes,
            'wards' => $wards,
            'ward' => $ward,
            'search' => $search,
            'urgentOnly' => $urgentOnly,
            'stats' => [
                'open' => $wishes->count(),
                'fulfilled' => $fulfilled,
                'available' => $available,
                'urgent' => $wishes->filter(fn ($w) => (bool) ($w->listing->is_urgent ?? false))->count(),
            ],
            'myWishes' => auth()->check()
                ? GiftRequest::with('listing')->where('requester_id', auth()->id())->latest()->limit(5)->get()
                : collect(),
        ]);
    }
}
