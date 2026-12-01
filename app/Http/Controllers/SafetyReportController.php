<?php

namespace App\Http\Controllers;

use App\Models\AbuseReport;
use App\Models\Handover;
use App\Models\Listing;
use App\Models\SafeHub;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Str;

/**
 * "নাগরিক সুরক্ষা ও রিপোর্ট কেন্দ্র" — member_safety_incident_report_flow_hiba.
 *
 * A member (or a visitor who is not signed in) files a confidential report
 * against a gift listing or against a conversation/behaviour. No identity is
 * published anywhere in the flow; the reference code is the only handle.
 */
class SafetyReportController extends Controller
{
    public function create(Request $request): View
    {
        $target = $request->query('target', 'listing');   // listing | chat
        $listing = $request->filled('listing')
            ? Listing::with('safeHub')->find($request->query('listing'))
            : Listing::with('safeHub')->latest('published_at')->first();

        $lastReport = auth()->check()
            ? AbuseReport::where('reporter_id', auth()->id())->latest()->first()
            : null;

        return view('pages.safety.report', [
            'target' => in_array($target, ['listing', 'chat'], true) ? $target : 'listing',
            'listing' => $listing,
            'hubs' => SafeHub::all(),
            'lastReport' => $lastReport,
            'handover' => auth()->check()
                ? Handover::where('recipient_id', auth()->id())->orWhere('donor_id', auth()->id())->latest()->first()
                : null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'target' => ['required', 'in:listing,chat'],
            'listing_id' => ['nullable', 'exists:listings,id'],
            'reason' => ['required', 'string', 'max:120'],
            'detail' => ['required', 'string', 'min:20', 'max:2000'],
            'severity' => ['required', 'in:low,medium,high'],
            'evidence_note' => ['nullable', 'string', 'max:300'],
            'contact_consent' => ['nullable', 'boolean'],
        ]);

        $report = AbuseReport::create([
            'reporter_id' => $request->user()?->id,
            'listing_id' => $validated['listing_id'] ?? null,
            'reference' => 'REP-'.strtoupper(Str::random(6)),
            'reason' => $validated['reason'],
            'detail' => $validated['detail'].($validated['evidence_note'] ? "\n\nEvidence note: ".$validated['evidence_note'] : ''),
            'severity' => $validated['severity'],
            'status' => 'open',
        ]);

        return redirect()
            ->route('safety.report.received', $report)
            ->with('status', 'আপনার রিপোর্টটি সম্পূর্ণ গোপনীয়ভাবে গ্রহণ করা হয়েছে।');
    }

    /** The confirmation / tracker screen (whistleblower trust gate). */
    public function received(Request $request, AbuseReport $report): View
    {
        // A signed-in reporter may re-open their own receipt; nobody else may.
        if ($request->user() && $report->reporter_id && $report->reporter_id !== $request->user()->id) {
            abort(403);
        }

        return view('pages.safety.report-received', [
            'report' => $report->load('listing'),
            'queue' => AbuseReport::whereIn('status', ['open', 'reviewing'])->count(),
        ]);
    }
}
