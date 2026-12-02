<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AbuseReport;
use App\Models\Campaign;
use App\Models\GratitudeNote;
use App\Models\Handover;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ModerationController extends Controller
{
    /** Listings Queue — every listing that still needs a steward's eyes. */
    public function listings(Request $request): View
    {
        $filter = $request->query('filter', 'pending');

        $query = Listing::with('giver')->latest('created_at');

        $query = match ($filter) {
            'pending' => $query->whereIn('claim_status', ['available', 'requested']),
            'scheduled' => $query->where('claim_status', 'scheduled'),
            'completed' => $query->where('claim_status', 'completed'),
            'flagged' => $query->whereHas('abuseReports'),
            default => $query,
        };

        return view('pages.admin.listings', [
            'listings' => $query->paginate(12)->withQueryString(),
            'filter' => $filter,
            'counts' => [
                'pending' => Listing::whereIn('claim_status', ['available', 'requested'])->count(),
                'scheduled' => Listing::where('claim_status', 'scheduled')->count(),
                'completed' => Listing::where('claim_status', 'completed')->count(),
                'flagged' => AbuseReport::whereIn('status', ['open', 'reviewing'])->count(),
            ],
        ]);
    }

    /** Approve a listing — takes it live on the public feed. */
    public function approveListing(Listing $listing): RedirectResponse
    {
        $listing->update([
            'claim_status' => $listing->claim_status === 'draft' ? 'available' : $listing->claim_status,
            'published_at' => $listing->published_at ?? now(),
        ]);

        return back()->with('status', "“{$listing->title}” approved and live on the public feed.");
    }

    /** Pull a listing out of the feed without deleting it. */
    public function unlistListing(Listing $listing): RedirectResponse
    {
        $listing->update(['claim_status' => 'draft', 'published_at' => null]);

        return back()->with('status', "“{$listing->title}” removed from the public feed.");
    }

    /**
     * v2 screen 35 — one moderation queue for both listings and abuse reports
     * (/admin/moderation). The two older pages stay reachable; both are linked
     * back here so a steward never has to guess where the decision lives.
     */
    public function catalog(Request $request): View
    {
        $tab = $request->string('tab', 'listings')->toString();
        $tab = in_array($tab, ['listings', 'reports'], true) ? $tab : 'listings';
        $q = trim($request->string('q')->toString());
        $risk = $request->string('risk', 'all')->toString();

        $listingsQuery = Listing::with(['giver', 'safeHub'])->latest('created_at');
        if ($q !== '') {
            $listingsQuery->where(fn ($w) => $w->where('title', 'like', "%{$q}%")
                ->orWhereHas('giver', fn ($g) => $g->where('name', 'like', "%{$q}%")));
        }
        // "Risk" is derived, not stored: an item that already has community
        // reports or belongs to a paused account is the one that needs eyes.
        $listingsQuery->withCount(['abuseReports as open_reports_count' => fn ($w) => $w->whereIn('status', ['open', 'reviewing'])]);
        if ($risk === 'flagged') {
            // whereHas, not having(): the alias is not groupable on SQLite.
            $listingsQuery->whereHas('abuseReports', fn ($w) => $w->whereIn('status', ['open', 'reviewing']));
        }
        $listings = $listingsQuery->paginate(10)->withQueryString();

        $reportsQuery = AbuseReport::with(['reporter', 'listing', 'reportedUser'])->latest('created_at');
        if ($q !== '') {
            $reportsQuery->where(fn ($w) => $w->where('reference', 'like', "%{$q}%")
                ->orWhere('reason', 'like', "%{$q}%")
                ->orWhereHas('listing', fn ($l) => $l->where('title', 'like', "%{$q}%")));
        }
        if ($risk === 'flagged') {
            $reportsQuery->whereIn('status', ['open', 'reviewing']);
        }
        $reports = $reportsQuery->paginate(10, ['*'], 'rpage')->withQueryString();

        return view('pages.admin.moderation', [
            'tab' => $tab,
            'q' => $q,
            'risk' => $risk,
            'listings' => $listings,
            'reports' => $reports,
            'counts' => [
                'listings' => Listing::where('claim_status', 'available')->count(),
                'reports' => AbuseReport::whereIn('status', ['open', 'reviewing'])->count(),
                'flagged_listings' => Listing::whereHas('abuseReports', fn ($w) => $w->whereIn('status', ['open', 'reviewing']))->count(),
            ],
        ]);
    }

    /**
     * Bulk decision from the queue. Rejections must carry a reason (v2 keeps it
     * mandatory), approvals do not — both are written to the same statuses the
     * single-item buttons use, so nothing downstream has to learn a new state.
     */
    public function bulk(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer'],
            'action' => ['required', 'in:approve,reject,resolve,dismiss'],
            'reason' => ['nullable', 'string', 'max:255'],
        ]);

        if (in_array($data['action'], ['reject', 'dismiss'], true) && blank($data['reason'])) {
            return back()->withErrors(['reason' => 'A reason is mandatory when rejecting or dismissing.']);
        }

        $touched = 0;

        if ($data['action'] === 'approve') {
            $touched = Listing::whereIn('id', $data['ids'])->where('claim_status', '!=', 'available')
                ->update(['claim_status' => 'available', 'published_at' => now()]);
        } elseif ($data['action'] === 'reject') {
            $touched = Listing::whereIn('id', $data['ids'])
                ->update(['claim_status' => 'withdrawn', 'published_at' => null]);
        } elseif ($data['action'] === 'resolve') {
            $touched = AbuseReport::whereIn('id', $data['ids'])->update([
                'status' => 'resolved',
                'resolution_note' => $data['reason'],
                'handled_by' => $request->user()->id,
                'resolved_at' => now(),
            ]);
        } else {
            $touched = AbuseReport::whereIn('id', $data['ids'])->update([
                'status' => 'dismissed',
                'resolution_note' => $data['reason'],
                'handled_by' => $request->user()->id,
                'resolved_at' => now(),
            ]);
        }

        return back()->with('status', ucfirst($data['action']).'d '.$touched.' item(s) from the moderation queue.');
    }

    public function abuse(Request $request): View
    {
        $status = $request->query('status', 'open');

        $q = trim((string) $request->query('q'));

        $reports = AbuseReport::with(['reporter', 'listing.safeHub', 'reportedUser'])
            ->when($status !== 'all', fn ($query) => $query->where('status', $status))
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($inner) use ($q) {
                    $inner->where('reference', 'like', "%{$q}%")
                        ->orWhere('reason', 'like', "%{$q}%")
                        ->orWhere('detail', 'like', "%{$q}%");
                });
            })
            ->orderByRaw("case severity when 'high' then 0 when 'medium' then 1 else 2 end")
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('pages.admin.abuse', [
            'reports' => $reports,
            'status' => $status,
            'counts' => [
                'open' => AbuseReport::where('status', 'open')->count(),
                'reviewing' => AbuseReport::where('status', 'reviewing')->count(),
                'resolved' => AbuseReport::where('status', 'resolved')->count(),
                'dismissed' => AbuseReport::where('status', 'dismissed')->count(),
            ],
        ]);
    }

    public function resolveAbuse(Request $request, AbuseReport $report): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:reviewing,resolved,dismissed'],
            'resolution_note' => ['nullable', 'string', 'max:255'],
        ]);

        $report->update([
            'status' => $data['status'],
            'resolution_note' => $data['resolution_note'] ?? $report->resolution_note,
            'handled_by' => $request->user()->name,
            'resolved_at' => in_array($data['status'], ['resolved', 'dismissed'], true) ? now() : null,
        ]);

        return back()->with('status', "Report {$report->reference} marked {$data['status']}.");
    }

    /** Verifications — mediator licences and identity checks awaiting review. */
    public function verifications(Request $request): View
    {
        $queue = User::query()
            ->whereIn('role', ['member', 'mediator', 'steward'])
            ->where(fn ($q) => $q->whereNull('mediator_verified_at')->orWhere('role', 'mediator'))
            ->orderByDesc('is_active_mediator')
            ->latest()
            ->paginate(12);

        return view('pages.admin.verifications', [
            'queue' => $queue,
            'pending' => User::whereNull('mediator_verified_at')->whereNull('mediator_license_id')->count(),
            'licensed' => User::whereNotNull('mediator_license_id')->count(),
            'verified' => User::whereNotNull('mediator_verified_at')->count(),
        ]);
    }

    public function verifyUser(User $user): RedirectResponse
    {
        $user->forceFill([
            'is_active_mediator' => true,
            'mediator_verified_at' => now(),
            'mediator_license_id' => $user->mediator_license_id ?: 'HBA-'.str_pad((string) $user->id, 4, '0', STR_PAD_LEFT),
        ])->save();

        return back()->with('status', "{$user->name} verified as an active mediator.");
    }

    public function unverifyUser(User $user): RedirectResponse
    {
        $user->forceFill([
            'is_active_mediator' => false,
            'mediator_verified_at' => null,
        ])->save();

        return back()->with('status', "{$user->name}'s verification was revoked.");
    }
}
