<?php

namespace App\Http\Controllers;

use App\Models\GratitudeNote;
use Illuminate\Contracts\View\View;

class StoriesController extends Controller
{
    public function index(): View
    {
        return view('pages.stories.index', [
            'stories' => GratitudeNote::with(['author', 'recipient', 'handover.safeHub', 'handover.listing'])
                ->public()
                ->latest()
                ->paginate(9),
            // Headline numbers on the wall are counts of real rows, never copy.
            // The "most giving neighbours" panel is a real leaderboard, not copy.
            'topGivers' => \App\Models\User::query()
                ->where('gifts_given_count', '>', 0)
                ->orderByDesc('gifts_given_count')
                ->take(5)
                ->get(),
            'latestNotes' => GratitudeNote::with(['author', 'recipient'])->public()->latest()->take(5)->get(),
            'stats' => [
                'notes' => GratitudeNote::public()->count(),
                'handovers' => \App\Models\Handover::whereIn('status', ['verified', 'completed'])->count(),
                'givers' => \App\Models\Listing::distinct('user_id')->count('user_id'),
            ],
        ]);
    }
}
