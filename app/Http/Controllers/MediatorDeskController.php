<?php

namespace App\Http\Controllers;

use App\Models\AbuseReport;
use App\Models\Handover;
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

        return view('pages.mediator.desk', [
            'handovers' => $query->limit(20)->get(),
            'filter' => in_array($filter, ['all', 'urgent', 'dispute'], true) ? $filter : 'all',
            'activeHub' => SafeHub::first(),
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
