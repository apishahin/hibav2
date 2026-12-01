<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Models\SavedGift;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * "সংরক্ষিত উপহার ও পছন্দের তালিকা" — saved_gifts_bookmarks_saved_hiba.
 *
 * The list is strictly private: every query is scoped to the signed-in member,
 * and no other member can see or count someone else's saves.
 */
class SavedGiftController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $status = $request->query('status', 'all');
        $search = trim((string) $request->query('search'));
        $sort = $request->query('sort', 'recent');
        $category = $request->query('category', 'all');

        $saves = SavedGift::with(['listing.safeHub'])
            ->where('user_id', $user->id)
            ->get()
            ->filter(fn (SavedGift $save) => $save->listing !== null);

        // The three headline counters in the design's banner.
        $total = $saves->count();
        $openCount = $saves->filter(fn ($s) => $s->listing->isAvailable())->count();
        $handedOver = $total - $openCount;

        $cards = $saves
            ->when($status !== 'all', fn ($c) => $c->filter(
                fn ($s) => match ($status) {
                    'available' => $s->listing->isAvailable(),
                    'pending' => $s->listing->claim_status === 'requested',
                    'given' => ! $s->listing->isAvailable(),
                    default => true,
                }
            ))
            ->when($category !== 'all', fn ($c) => $c->filter(fn ($s) => $s->listing->category === $category))
            ->when($search !== '', fn ($c) => $c->filter(function ($s) use ($search) {
                $haystack = mb_strtolower($s->listing->title.' '.$s->listing->area.' '.($s->listing->giver->name ?? ''));

                return str_contains($haystack, mb_strtolower($search));
            }))
            ->sortBy(fn ($s) => $sort === 'urgent'
                ? [!(bool) $s->listing->is_urgent, -1 * $s->created_at->timestamp]
                : ($sort === 'nearest'
                    ? [$s->listing->distance_km ?? 99, -1 * $s->created_at->timestamp]
                    : [-1 * $s->created_at->timestamp]))
            ->values();

        // Category chips: only the categories the member actually saved.
        $chips = $saves->groupBy(fn ($s) => $s->listing->category)
            ->map(fn ($group, $slug) => [
                'slug' => $slug,
                'label' => $group->first()->listing->categoryLabel(),
                'count' => $group->count(),
            ])->sortByDesc('count')->values();

        return view('pages.saved.index', [
            'cards' => $cards,
            'stats' => ['total' => $total, 'open' => $openCount, 'handed_over' => $handedOver],
            'chips' => $chips,
            'status' => $status,
            'sort' => $sort,
            'search' => $search,
            'category' => $category,
            'alertsOn' => (bool) ($saves->first()->alerts_enabled ?? true),
        ]);
    }

    public function store(Request $request, Listing $listing): RedirectResponse
    {
        $saved = SavedGift::firstOrCreate([
            'user_id' => $request->user()->id,
            'listing_id' => $listing->id,
        ]);

        $message = $saved->wasRecentlyCreated
            ? 'উপহারটি সংরক্ষিত তালিকায় যোগ করা হয়েছে।'
            : 'উপহারটি আগেই আপনার সংরক্ষিত তালিকায় আছে।';

        return back()->with('status', $message);
    }

    public function destroy(Request $request, Listing $listing): RedirectResponse
    {
        SavedGift::where('user_id', $request->user()->id)
            ->where('listing_id', $listing->id)
            ->delete();

        return back()->with('status', 'উপহারটি সংরক্ষিত তালিকা থেকে সরানো হয়েছে।');
    }

    /** The WhatsApp & SMS alert switch in the banner. */
    public function toggleAlerts(Request $request): RedirectResponse
    {
        $saves = SavedGift::where('user_id', $request->user()->id);
        $enable = ! (bool) ($saves->first()->alerts_enabled ?? true);

        $saves->update(['alerts_enabled' => $enable]);

        return back()->with('status', $enable
            ? 'সংরক্ষিত উপহারের স্ট্যাটাস অ্যালার্ট চালু হয়েছে।'
            : 'সংরক্ষিত উপহারের স্ট্যাটাস অ্যালার্ট বন্ধ হয়েছে।');
    }
}
