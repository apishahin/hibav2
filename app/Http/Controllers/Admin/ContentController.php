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
    /** A steward opens a new drive: title, one line of context, a goal. Nothing invented. */
    public function storeCampaign(Request $request): RedirectResponse
    {
        $data = $this->validateCampaign($request);
        Campaign::create($data + ['is_active' => true]);

        return back()->with('status', 'নতুন ড্রাইভ যোগ হয়েছে: '.$data['title']);
    }

    public function updateCampaign(Request $request, Campaign $campaign): RedirectResponse
    {
        $campaign->update($this->validateCampaign($request));

        return back()->with('status', 'ড্রাইভ হালনাগাদ হয়েছে: '.$campaign->title);
    }

    /** Deleting a drive never deletes a gift: gifts point at categories, not campaigns. */
    public function destroyCampaign(Campaign $campaign): RedirectResponse
    {
        $title = $campaign->title;
        $campaign->delete();

        return back()->with('status', 'ড্রাইভ মুছে ফেলা হয়েছে: '.$title);
    }

    private function validateCampaign(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'eyebrow' => ['nullable', 'string', 'max:80'],
            'eyebrow_bn' => ['nullable', 'string', 'max:80'],
            'summary' => ['nullable', 'string', 'max:600'],
            'icon' => ['nullable', 'string', 'max:40'],
            'goal_count' => ['required', 'integer', 'min:1', 'max:1000000'],
            'raised_count' => ['nullable', 'integer', 'min:0', 'max:1000000'],
            'cta_label' => ['nullable', 'string', 'max:60'],
        ]);

        // Optional fields are absent (not null) when the form leaves them empty, so read them
        // through ?? — indexing the array directly is what broke the first create.
        $data['raised_count'] = (int) ($data['raised_count'] ?? 0);
        $data['icon'] = ($data['icon'] ?? null) ?: 'volunteer_activism';
        // These columns are NOT NULL in the schema; an empty string is the honest value for
        // "the steward left it blank", and the views already fall back on it.
        $data['eyebrow'] = (string) ($data['eyebrow'] ?? '');
        $data['eyebrow_bn'] = (string) ($data['eyebrow_bn'] ?? '');
        $data['summary'] = (string) ($data['summary'] ?? '');
        // `cta_label` and `tone` are NOT NULL too; the shirt-tail defaults keep the public
        // cards readable even when a steward only fills in a title and a goal.
        $data['cta_label'] = (string) (($data['cta_label'] ?? null) ?: 'এই অভিযানে দিন');
        $data['tone'] = (string) ($data['tone'] ?? 'primary');
        // A second drive with the same title must not collide with the first one's slug:
        // the slug is unique, and a steward typing the same name twice is not an error.
        $base = \Illuminate\Support\Str::slug($data['title']) ?: 'drive';
        $slug = $base;
        $n = 2;
        while (Campaign::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$n++;
        }
        $data['slug'] = $slug;

        return $data;
    }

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
