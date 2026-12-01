<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\GratitudeNote;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContentController extends Controller
{
    public function campaigns(): View
    {
        return view('pages.admin.campaigns', [
            'campaigns' => Campaign::orderByDesc('is_featured')->orderBy('title')->paginate(9),
            'totals' => [
                'active' => Campaign::where('is_active', true)->count(),
                'featured' => Campaign::where('is_featured', true)->count(),
                'raised' => Campaign::sum('raised_count'),
                'goal' => Campaign::sum('goal_count'),
            ],
        ]);
    }

    public function toggleCampaign(Campaign $campaign): RedirectResponse
    {
        $campaign->update(['is_active' => ! $campaign->is_active]);

        return back()->with('status', $campaign->is_active
            ? "“{$campaign->title}” published."
            : "“{$campaign->title}” unpublished.");
    }

    public function featureCampaign(Campaign $campaign): RedirectResponse
    {
        $campaign->update(['is_featured' => ! $campaign->is_featured]);

        return back()->with('status', $campaign->is_featured
            ? "“{$campaign->title}” pinned to the Impact page hero."
            : "“{$campaign->title}” unpinned.");
    }

    /** Stories Wall — gratitude notes, including moderation of public ones. */
    public function stories(Request $request): View
    {
        $tone = $request->query('tone', 'all');

        $notes = GratitudeNote::with(['author', 'recipient'])
            ->when($tone === 'public', fn ($q) => $q->where('is_public', true))
            ->when($tone === 'hidden', fn ($q) => $q->where('is_public', false))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('pages.admin.stories', [
            'notes' => $notes,
            'tone' => $tone,
            'totals' => [
                'all' => GratitudeNote::count(),
                'public' => GratitudeNote::where('is_public', true)->count(),
                'hidden' => GratitudeNote::where('is_public', false)->count(),
                'stars' => (int) GratitudeNote::sum('stars'),
            ],
        ]);
    }

    public function toggleStory(GratitudeNote $note): RedirectResponse
    {
        $note->update(['is_public' => ! $note->is_public]);

        return back()->with('status', $note->is_public
            ? 'Note is now visible on the public gratitude wall.'
            : 'Note hidden from the public gratitude wall.');
    }
}
