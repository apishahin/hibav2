<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AbuseReport;
use App\Models\AdminSetting;
use App\Models\Campaign;
use App\Models\GratitudeNote;
use App\Models\Handover;
use App\Models\Listing;
use App\Models\Request as ItemRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse as SymfonyStreamedResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function dashboard(): View
    {
        $stats = [
            'listings' => Listing::count(),
            'live' => Listing::where('claim_status', 'available')->count(),
            'members' => User::where('role', 'member')->count(),
            'handovers' => Handover::where('status', 'verified')->count(),
            'open_reports' => AbuseReport::whereIn('status', ['open', 'reviewing'])->count(),
            'gratitude' => GratitudeNote::count(),
        ];

        // Items that need an action from a steward, newest first.
        $queue = collect()
            ->merge(Listing::where('claim_status', 'available')->latest()->take(5)->get()
                ->map(fn ($l) => [
                    'icon' => 'inventory_2',
                    'title' => $l->title,
                    'meta' => 'Listing · '.$l->area.' · '.$l->created_at->diffForHumans(),
                    'href' => route('admin.listings'),
                ]))
            ->merge(AbuseReport::whereIn('status', ['open', 'reviewing'])->latest()->take(4)->get()
                ->map(fn ($r) => [
                    'icon' => 'gavel',
                    'title' => $r->reference.' — '.$r->reasonLabel(),
                    'meta' => 'Abuse report · '.ucfirst($r->severity).' · '.$r->created_at->diffForHumans(),
                    'href' => route('admin.abuse'),
                ]))
            ->merge(Handover::where('status', 'scheduled')->latest()->take(4)->get()
                ->map(fn ($h) => [
                    'icon' => 'handshake',
                    'title' => 'Handover · '.($h->listing?->title ?? 'Listing removed'),
                    'meta' => 'Scheduled · '.optional($h->scheduled_at)->format('d M, H:i'),
                    'href' => route('admin.dashboard'),
                ]))
            ->take(9);

        return view('pages.admin.dashboard', [
            'stats' => $stats,
            'queue' => $queue,
            'campaigns' => Campaign::active()->orderByDesc('is_featured')->take(4)->get(),
            'recentHandovers' => Handover::with(['listing', 'donor', 'recipient'])->latest()->take(6)->get(),
        ]);
    }

    /** Global search behind the top bar field. */
    public function search(Request $request): View
    {
        $term = trim((string) $request->query('q'));

        if ($term === '') {
            return view('pages.admin.search', ['term' => '', 'listings' => collect(), 'users' => collect(), 'reports' => collect()]);
        }

        $like = '%'.$term.'%';

        return view('pages.admin.search', [
            'term' => $term,
            'listings' => Listing::where('title', 'like', $like)->orWhere('slug', 'like', $like)->take(20)->get(),
            'users' => User::where('name', 'like', $like)->orWhere('email', 'like', $like)->take(20)->get(),
            'reports' => AbuseReport::where('reference', 'like', $like)->orWhere('detail', 'like', $like)->take(20)->get(),
        ]);
    }

    /** Analytics — kept to real aggregates from our own tables. */
    public function analytics(): View
    {
        $byStatus = Listing::select('claim_status', DB::raw('count(*) as total'))
            ->groupBy('claim_status')->pluck('total', 'claim_status');

        $byCategory = Listing::select('category', DB::raw('count(*) as total'))
            ->groupBy('category')->orderByDesc('total')->take(6)->pluck('total', 'category');

        $handoverTrend = Handover::select(
            DB::raw("strftime('%Y-%m', created_at) as bucket"),
            DB::raw('count(*) as total')
        )->groupBy('bucket')->orderBy('bucket')->pluck('total', 'bucket');

        return view('pages.admin.analytics', [
            'byStatus' => $byStatus,
            'byCategory' => $byCategory,
            'handoverTrend' => $handoverTrend,
            'karma' => User::sum('karma_points'),
            'waste' => (float) Listing::sum('item_weight_kg'),
            'requests' => ItemRequest::count(),
            'verifiedHandovers' => Handover::where('status', 'verified')->count(),
        ]);
    }

    /** Audit log of steward actions, derived from settings + report history. */
    public function audits(): View
    {
        $logs = AbuseReport::whereNotNull('handled_by')->latest('resolved_at')->take(30)->get()
            ->map(fn ($r) => [
                'who' => $r->handled_by,
                'what' => "Report {$r->reference} → {$r->status}",
                'when' => $r->resolved_at,
            ]);

        $settingLogs = AdminSetting::latest('updated_at')->take(20)->get()
            ->map(fn ($s) => [
                'who' => $s->updated_by ?? 'system',
                'what' => "Setting “{$s->key}” updated",
                'when' => $s->updated_at,
            ]);

        return view('pages.admin.audits', [
            'logs' => $logs->concat($settingLogs)->sortByDesc('when')->take(40),
        ]);
    }

    /**
     * What the audit screen exports: the same two sources it displays, as CSV.
     * Kept identical to audits() on purpose — an export that shows different
     * rows than the screen is worse than no export.
     */
    public function exportAudits(): SymfonyStreamedResponse
    {
        $rows = AbuseReport::whereNotNull('handled_by')->latest('resolved_at')->take(500)->get()
            ->map(fn ($r) => [$r->resolved_at?->toDateTimeString(), $r->handled_by, 'report', $r->reference, $r->status, $r->resolution_note])
            ->concat(
                AdminSetting::latest('updated_at')->take(200)->get()
                    ->map(fn ($s) => [$s->updated_at?->toDateTimeString(), $s->updated_by ?? 'system', 'setting', $s->key, 'updated', ''])
            )->sortByDesc(fn ($r) => $r[0]);

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['occurred_at', 'actor', 'scope', 'target', 'action', 'note']);
            foreach ($rows as $row) {
                fputcsv($out, $row);
            }
            fclose($out);
        }, 'hiba-audit-'.now()->format('Ymd-His').'.csv', ['Content-Type' => 'text/csv']);
    }
}
