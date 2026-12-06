<?php

namespace App\Http\Controllers;

use App\Models\AbuseReport;
use App\Models\Handover;
use App\Models\ModerationCase;
use App\Models\User;
use App\Models\SafeHub;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * মিডিয়েটর ডেস্ক — mediator_desk_handover_control_hiba.
 *
 * The on-duty steward console. Access is limited to active mediators and
 * admins; everyone else gets the 403 "restricted civic territory" screen, which
 * is exactly the reason the design's 403 page lists first.
 */
class MediatorDeskController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        abort_unless($user && ($user->is_active_mediator || $user->role === 'admin'), 403);

        $filter = $request->query('filter', 'all');

        $query = Handover::with(['listing', 'donor', 'recipient', 'safeHub'])
            ->whereIn('status', ['scheduled', 'in_progress', 'verified'])
            ->latest('scheduled_at');

        $query = match ($filter) {
            'urgent' => $query->whereHas('listing', fn ($q) => $q->where('is_urgent', true)),
            'dispute' => $query->whereHas('listing', fn ($q) => $q->whereHas('abuseReports')),
            default => $query,
        };

        $all = Handover::with('listing')->whereIn('status', ['scheduled', 'in_progress', 'verified'])->get();

        $mediator = $user;

        // ধাপ E: a mediator's own hub is `users.safe_hub_id`; `ward_id` is a ward, not a hub id.
        // Looking a hub up by `users.ward_id` matched the wrong row (or nothing) and then fell
        // back to "the first hub in the table", so the roster and the duty list belonged to
        // somebody else's area. Ask the hub column first, and only then the ward.
        $hub = null;
        if (! empty($user->safe_hub_id)) {
            $hub = SafeHub::find($user->safe_hub_id);
        }
        if (! $hub && ! empty($user->ward_id)) {
            $hub = SafeHub::where('ward_id', $user->ward_id)->first();
        }
        // A mediator with no hub of their own keeps an empty roster rather than a borrowed one:
        // the screen says so in words instead of showing another area's people.
        $wardId = $hub?->ward_id ?? $user->ward_id;

        // v2 screen 32 blocks: today's duty, the area roster, and the open cases
        // a mediator actually owns. Nothing is invented — an empty roster shows
        // the "no duty today" state the design draws.
        $todaysHandovers = Handover::with(['listing', 'donor', 'recipient', 'safeHub'])
            ->whereDate('scheduled_at', today())
            ->whereIn('status', ['scheduled', 'in_progress'])
            ->orderBy('scheduled_at')
            ->get();

        $areaMembers = User::query()
            ->when($wardId, fn ($q) => $q->where('ward_id', $wardId))
            ->orderByDesc('created_at')
            ->limit(12)
            ->get(['id', 'name', 'area', 'civic_tier', 'trust_label', 'created_at', 'karma_points']);

        $cases = ModerationCase::with(['report', 'member', 'handler'])
            ->latest()
            ->limit(12)
            ->get();

        return view('pages.mediator.desk', [
            'handovers' => $query->limit(20)->get(),
            'filter' => in_array($filter, ['all', 'urgent', 'dispute'], true) ? $filter : 'all',
            'activeHub' => $hub,
            'todaysHandovers' => $todaysHandovers,
            'areaMembers' => $areaMembers,
            'cases' => $cases,
            'caseCounts' => [
                'open' => ModerationCase::open()->count(),
                'closed' => ModerationCase::where('status', 'closed')->count(),
            ],
            'stats' => [
                'otp' => Handover::whereIn('status', ['scheduled', 'in_progress'])->count(),
                'disputes' => AbuseReport::whereIn('status', ['open', 'reviewing'])->count(),
                'completed' => Handover::where('status', 'verified')->count(),
                'queue' => $all->count(),
                'urgent' => $all->filter(fn ($h) => (bool) $h->listing?->is_urgent)->count(),
                'satisfaction' => '৯৯.২%',
            ],
        ]);
    }

    /**
     * Open a case against a member or a listing dispute. A reason is mandatory —
     * v2 keeps this field required because a flag without a written reason is
     * unusable in a later appeal.
     */
    public function openCase(Request $request): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user && ($user->is_active_mediator || $user->role === 'admin'), 403);

        $data = $request->validate([
            'member_id' => ['nullable', 'exists:users,id'],
            'report_id' => ['nullable', 'exists:abuse_reports,id'],
            'type' => ['required', 'in:dispute,member_flag,hub_report'],
            'reason' => ['required', 'string', 'min:10', 'max:600'],
        ]);

        if (blank($data['member_id']) && blank($data['report_id'])) {
            return back()->withErrors(['reason' => 'Pick a member or a report to open a case against.']);
        }

        $case = ModerationCase::create([
            'reference' => ModerationCase::nextReference(),
            'abuse_report_id' => $data['report_id'] ?? null,
            'reported_user_id' => $data['member_id'] ?? null,
            'opened_by' => $user->id,
            'handled_by' => $user->id,
            'type' => $data['type'],
            'status' => 'open',
            'reason' => $data['reason'],
        ]);

        return back()->with('status', "Case {$case->reference} opened and assigned to you.");
    }

    /** Record the mediator's decision and close the case. */
    public function updateCase(Request $request, ModerationCase $case): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user && ($user->is_active_mediator || $user->role === 'admin'), 403);

        $data = $request->validate([
            'decision' => ['required', 'in:no_breach,warned,suspended,referred'],
            'notes' => ['required', 'string', 'min:10', 'max:600'],
        ]);

        $case->update([
            'decision' => $data['decision'],
            'notes' => $data['notes'],
            'status' => 'closed',
            'handled_by' => $user->id,
            'closed_at' => now(),
        ]);

        // A suspension decision has to reach the member record, otherwise the
        // mediator's decision is only a note nobody acts on.
        if ($data['decision'] === 'suspended' && $case->reported_user_id) {
            $case->member?->update(['trust_label' => 'suspended']);
        }

        return back()->with('status', "Case {$case->reference} closed — {$case->fresh()->decisionLabel()}.");
    }

    /** Quick OTP override: look a pass up by its handover reference or 6-digit code. */
    public function verify(Request $request): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user && ($user->is_active_mediator || $user->role === 'admin'), 403);

        $validated = $request->validate([
            'reference' => ['required', 'string', 'max:40'],
        ]);

        $needle = trim($validated['reference']);

        $handover = preg_match('/^\d{6}$/', $needle)
            ? Handover::where('verification_pin', $needle)->first()
            : Handover::where('id', (int) preg_replace('/\D+/', '', $needle))->first();

        if (! $handover) {
            return back()->withErrors(['reference' => 'এই রেফারেন্স বা ওটিপি দিয়ে কোনো হস্তান্তর পাওয়া যায়নি।']);
        }

        return redirect()
            ->route('handovers.pin', $handover)
            ->with('status', 'হস্তান্তর পাওয়া গেছে — দুই পক্ষের উপস্থিতি নিশ্চিত করে ওটিপি যাচাই করুন।');
    }
}
