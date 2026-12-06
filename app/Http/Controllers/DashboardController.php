<?php

namespace App\Http\Controllers;

use App\Models\GratitudeNote;
use App\Models\Handover;
use App\Models\HibaNotification;
use App\Models\Listing;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        $myListings = $user->listings()->latest()->take(6)->get();
        $myRequests = $user->requests()->with('listing')->latest()->take(4)->get();

        // Handovers this member is part of and that are still open. The card on the
        // dashboard used to be a hardcoded receipt for a gift the viewer never made.
        $openHandovers = Handover::with(['listing', 'donor', 'recipient', 'safeHub'])
            ->where(fn ($q) => $q->where('donor_id', $user->id)->orWhere('recipient_id', $user->id))
            ->whereIn('status', ['scheduled', 'in_progress'])
            ->orderBy('scheduled_at')
            ->get();

        // Finished swaps this member took part in (either side), newest first — the pane the
        // "Completed Gifts" chip opens.
        $completedHandovers = Handover::with(['listing', 'recipient', 'donor'])
            ->where(fn ($q) => $q->where('donor_id', $user->id)->orWhere('recipient_id', $user->id))
            ->whereIn('status', ['verified', 'completed'])
            ->orderByDesc('id')
            ->take(20)
            ->get();

        $handedOver = $completedHandovers->count();

        // Gifts this member bookmarked, in the order they saved them.
        try {
            $savedIds = \Illuminate\Support\Facades\DB::table('saved_gifts')
                ->where('user_id', $user->id)
                ->orderByDesc('id')
                ->limit(30)
                ->pluck('listing_id');
        } catch (\Throwable $e) {
            $savedIds = collect();   // no bookmark table in this install: the pane says so
        }

        $savedListings = Listing::whereIn('id', $savedIds)->get()
            ->sortBy(fn ($l) => array_search($l->id, $savedIds->all(), true))
            ->values();

        // Gratitude written *for* this member, newest first.
        $gratitude = GratitudeNote::with(['author', 'handover.listing'])
            ->where('recipient_id', $user->id)
            ->where('is_public', true)
            ->latest()
            ->take(3)
            ->get();

        $badgeCount = (int) floor(($user->karma_points ?? 0) / 100);
        $nextMilestone = max(50, (int) (ceil((($user->gifts_given_count ?? 0) + 1) / 50) * 50));

        return view('pages.dashboard.index', [
            'user' => $user,
            // every number below is a count; nothing on this screen is a slogan
            'civicPulse' => Listing::where('claim_status', 'available')->count(),
            'myOpenGifts' => $myListings->where('claim_status', 'available')->count(),
            'myListings' => $myListings,
            'myRequests' => $myRequests,
            'openHandovers' => $openHandovers,
            'completedHandovers' => $completedHandovers,
            'savedListings' => $savedListings,
            'managementCounts' => [
                'listings' => $myListings->whereIn('claim_status', ['available', 'requested'])->count(),
                'handovers' => $openHandovers->count(),
                'completed' => $handedOver,
                'saved' => $savedListings->count(),
            ],
            'gratitude' => $gratitude,
            'unreadAlerts' => HibaNotification::where('user_id', $user->id)->unread()->count(),
            'badgeCount' => $badgeCount,
            'nextBadge' => [
                'label' => 'Next milestone (পরবর্তী ধাপ)',
                'have' => (int) ($user->gifts_given_count ?? 0),
                'need' => $nextMilestone,
                'pct' => $nextMilestone > 0
                    ? min(100, (int) round((($user->gifts_given_count ?? 0) / $nextMilestone) * 100))
                    : 0,
            ],
            'stats' => [
                'shared' => $user->listings()->count(),
                'duas' => (int) ($user->duas_received_count ?? 0),
                'handed' => $handedOver,
                'dignity' => (int) round($user->dignity_score ?? 0),
            ],
        ]);
    }
}
