<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AbuseReport;
use App\Models\AdminSetting;
use App\Models\AuditEvent;
use App\Models\Campaign;
use App\Models\GratitudeNote;
use App\Models\Handover;
use App\Models\Listing;
use App\Models\Request as ItemRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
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
    public function analytics(Request $request): View
    {
        // v2 screen 34 — the range switcher drives a *window* panel underneath
        // the all-time aggregates, so nothing the v1 page already showed changes.
        [$range, $from, $to, $rangeLabel] = $this->resolveRange($request);
        $window = $this->windowStats($from, $to);

        $byStatus = Listing::select('claim_status', DB::raw('count(*) as total'))
            ->groupBy('claim_status')->pluck('total', 'claim_status');

        $byCategory = Listing::select('category', DB::raw('count(*) as total'))
            ->groupBy('category')->orderByDesc('total')->take(6)->pluck('total', 'category');

        $handoverTrend = Handover::select(
            DB::raw("strftime('%Y-%m', created_at) as bucket"),
            DB::raw('count(*) as total')
        )->groupBy('bucket')->orderBy('bucket')->pluck('total', 'bucket');

        return view('pages.admin.analytics', [
            'range' => $range,
            'rangeFrom' => $from,
            'rangeTo' => $to,
            'rangeLabel' => $rangeLabel,
            'window' => $window,
            'byStatus' => $byStatus,
            'byCategory' => $byCategory,
            'handoverTrend' => $handoverTrend,
            'karma' => User::sum('karma_points'),
            'waste' => (float) Listing::sum('item_weight_kg'),
            'requests' => ItemRequest::count(),
            'verifiedHandovers' => Handover::where('status', 'verified')->count(),
        ]);
    }

    /**
     * v2 screen 34 — validated window for the analytics range switcher.
     *
     * Accepts ?range=7|30|90 or ?from=YYYY-MM-DD&to=YYYY-MM-DD. A custom span
     * longer than 366 days is clamped, and a reversed span is swapped rather
     * than silently returning an empty screen.
     *
     * @return array{0:string,1:\Illuminate\Support\Carbon,2:\Illuminate\Support\Carbon,3:string}
     */
    private function resolveRange(Request $request): array
    {
        $range = (string) $request->query('range', '30');

        if ($range === 'custom') {
            $fromRaw = $request->query('from');
            $toRaw = $request->query('to');

            try {
                $from = $fromRaw ? \Illuminate\Support\Carbon::parse($fromRaw)->startOfDay() : now()->subDays(29)->startOfDay();
                $to = $toRaw ? \Illuminate\Support\Carbon::parse($toRaw)->endOfDay() : now()->endOfDay();
            } catch (\Throwable) {
                $from = now()->subDays(29)->startOfDay();
                $to = now()->endOfDay();
            }

            if ($from->greaterThan($to)) {
                [$from, $to] = [$to->copy()->startOfDay(), $from->copy()->endOfDay()];
            }

            if ($from->diffInDays($to) > 366) {
                $from = $to->copy()->subDays(366)->startOfDay();
            }

            return ['custom', $from, $to, $from->format('j M Y').' – '.$to->format('j M Y')];
        }

        $days = in_array($range, ['7', '30', '90'], true) ? (int) $range : 30;
        $range = (string) $days;

        return [$range, now()->subDays($days - 1)->startOfDay(), now()->endOfDay(), "Last {$days} days"];
    }

    /**
     * Everything the window panel prints — counted inside [$from, $to] only.
     *
     * Bucket size follows the span (days <14 → daily, otherwise weekly) so the
     * bar chart never draws a 90-day span as a single bar. When a window has no
     * rows at all the caller shows the empty state instead of a flat chart.
     *
     * @return array<string, mixed>
     */
    private function windowStats(\Illuminate\Support\Carbon $from, \Illuminate\Support\Carbon $to): array
    {
        $span = (int) $from->diffInDays($to);
        $bucketDays = $span < 14 ? 1 : 7;

        $registrations = User::whereBetween('created_at', [$from, $to])->pluck('created_at');
        $handovers = Handover::whereBetween('created_at', [$from, $to])->get(['created_at', 'status']);
        $verifiedHandovers = $handovers->where('status', 'verified')->count();

        // Build the bucket grid first, then fill it — a bucket with no activity
        // stays an explicit 0 instead of silently disappearing.
        $buckets = [];
        $cursor = $from->copy()->startOfDay();
        while ($cursor->lessThanOrEqualTo($to)) {
            $end = $cursor->copy()->addDays($bucketDays - 1)->endOfDay();
            $label = $bucketDays === 1
                ? $cursor->format('j M')
                : $cursor->format('j M').' – '.$end->format('j M');
            // Weeks get a short axis label ("7 Sep"); the full span stays in the
            // tooltip and the CSV so a 90-day window does not print 13 overlapping
            // date ranges under the bars.
            $buckets[$label] = [
                'registrations' => 0,
                'handovers' => 0,
                'short' => $cursor->format('j M'),
                'from' => $cursor->copy(),
                'to' => $end->copy(),
            ];
            $cursor = $cursor->copy()->addDays($bucketDays);
        }

        $place = function ($createdAt) use (&$buckets) {
            foreach ($buckets as $label => $bucket) {
                if ($createdAt->between($bucket['from'], $bucket['to'])) {
                    return $label;
                }
            }

            return null;
        };

        foreach ($registrations as $createdAt) {
            if ($label = $place($createdAt)) {
                $buckets[$label]['registrations']++;
            }
        }
        foreach ($handovers as $row) {
            if ($label = $place($row->created_at)) {
                $buckets[$label]['handovers']++;
            }
        }

        $trend = collect($buckets)->map(fn ($b) => [
            'registrations' => $b['registrations'],
            'handovers' => $b['handovers'],
            'short' => $b['short'],
        ]);

        $regSeries = $trend->pluck('registrations');
        $handSeries = $trend->pluck('handovers');
        $trendMax = max(1, $regSeries->max() ?? 0, $handSeries->max() ?? 0);

        // A "day with activity" count is the honest test for whether a trend
        // line means anything yet — not the row count.
        $activeDates = User::whereBetween('created_at', [$from, $to])->pluck('created_at')
            ->map(fn ($d) => $d->toDateString())
            ->merge(Handover::whereBetween('created_at', [$from, $to])->pluck('created_at')->map(fn ($d) => $d->toDateString()))
            ->unique();

        $byCategory = Listing::whereBetween('created_at', [$from, $to])
            ->select('category', DB::raw('count(*) as total'))
            ->groupBy('category')->orderByDesc('total')->take(8)->pluck('total', 'category');

        $byArea = Listing::whereBetween('created_at', [$from, $to])
            ->select('area', DB::raw('count(*) as total'))
            ->groupBy('area')->orderByDesc('total')->take(8)->pluck('total', 'area');

        return [
            'from' => $from,
            'to' => $to,
            'bucketDays' => $bucketDays,
            'registrations' => $registrations->count(),
            'handovers' => $handovers->count(),
            'verifiedHandovers' => $verifiedHandovers,
            'listings' => Listing::whereBetween('created_at', [$from, $to])->count(),
            'requests' => ItemRequest::whereBetween('created_at', [$from, $to])->count(),
            'reports' => AbuseReport::whereBetween('created_at', [$from, $to])->count(),
            'trend' => $trend,
            'trendMax' => $trendMax,
            'activeDays' => $activeDates->count(),
            'isEmpty' => $registrations->isEmpty() && $handovers->isEmpty(),
            'byCategory' => $byCategory,
            'byArea' => $byArea,
        ];
    }

    /**
     * ধাপ A5 — the audit trail is now a real table, not a guess.
     *
     * It used to be assembled from two side effects (`admin_settings.updated_by` and a resolved
     * abuse report's `handled_by`), which covered two of the forty-four things a steward can do.
     * Suspending an account, approving a listing, editing a hub or deleting a campaign left no
     * trace at all — the screen looked authoritative and was answering a different question.
     *
     * The screen now reads `audit_events`, written by RecordStewardAction for every state-changing
     * request under /admin. Two extras are shown because they are honest and cheap: whether the
     * table exists yet (a fresh clone before `php artisan migrate`), and how many actions were
     * recorded today, so "nothing happened" and "nothing is being recorded" cannot look alike.
     */
    public function audits(Request $request): View|RedirectResponse
    {
        if (! Schema::hasTable('audit_events')) {
            return view('pages.admin.audits', [
                'events' => collect(),
                'missingTable' => true,
                'today' => 0,
                'total' => 0,
                'steward' => null,
            ]);
        }

        $actor = trim((string) $request->query('steward'));

        $events = AuditEvent::query()
            ->when($actor !== '', fn ($q) => $q->where('actor_name', 'like', "%{$actor}%"))
            ->latest('id')
            ->paginate(50)
            ->withQueryString();

        return view('pages.admin.audits', [
            'events' => $events,
            'missingTable' => false,
            'today' => AuditEvent::whereDate('created_at', today())->count(),
            'total' => AuditEvent::count(),
            'steward' => $actor,
        ]);
    }

    /**
     * The audit screen, as CSV — the same rows, from the same table.
     *
     * This used to export the same two derived sources the screen displayed. Keeping them in
     * step was the whole point of the old comment, and the lesson survives the rewrite: an export
     * that shows different rows than the screen is worse than no export at all. Both now read
     * `audit_events`, so they cannot drift.
     */
    public function exportAudits(Request $request): SymfonyStreamedResponse
    {
        if (! Schema::hasTable('audit_events')) {
            return response()->streamDownload(function () {
                $out = fopen('php://output', 'w');
                fputcsv($out, ['error']);
                fputcsv($out, ['the audit table does not exist yet — run php artisan migrate']);
                fclose($out);
            }, 'hiba-audit-empty.csv', ['Content-Type' => 'text/csv']);
        }

        $actor = trim((string) $request->query('steward'));

        $rows = AuditEvent::query()
            ->when($actor !== '', fn ($q) => $q->where('actor_name', 'like', "%{$actor}%"))
            ->latest('id')
            ->take(5000)
            ->get();

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['occurred_at', 'actor', 'actor_role', 'action', 'subject_type', 'subject', 'changed', 'route', 'ip']);
            foreach ($rows as $e) {
                fputcsv($out, [
                    $e->created_at?->toDateTimeString(),
                    $e->actor_name ?? 'system',
                    $e->actor_role ?? '',
                    $e->action,
                    $e->subject_type ?? '',
                    $e->subject_label ?? '',
                    $e->changes ? json_encode($e->changes, JSON_UNESCAPED_UNICODE) : '',
                    $e->route ?? '',
                    $e->ip ?? '',
                ]);
            }
            fclose($out);
        }, 'hiba-audit-'.now()->format('Ymd-His').'.csv', ['Content-Type' => 'text/csv']);
    }

    /**
     * v2 screen 34 — the same window the screen shows, as CSV.
     *
     * Deliberately takes the same ?range/from/to parameters so a steward can
     * reproduce exactly what they exported.
     */
    public function exportAnalytics(Request $request): SymfonyStreamedResponse
    {
        [$range, $from, $to, $rangeLabel] = $this->resolveRange($request);
        $w = $this->windowStats($from, $to);

        return response()->streamDownload(function () use ($w, $rangeLabel) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['section', 'label', 'value', 'note']);
            fputcsv($out, ['window', 'range', $rangeLabel, $w['from']->format('Y-m-d').' → '.$w['to']->format('Y-m-d')]);
            fputcsv($out, ['kpi', 'New registrations', $w['registrations'], '']);
            fputcsv($out, ['kpi', 'Handovers created', $w['handovers'], '']);
            fputcsv($out, ['kpi', 'Handovers verified', $w['verifiedHandovers'], '']);
            fputcsv($out, ['kpi', 'Listings posted', $w['listings'], '']);
            fputcsv($out, ['kpi', 'Requests raised', $w['requests'], '']);
            fputcsv($out, ['kpi', 'Abuse reports', $w['reports'], '']);
            fputcsv($out, ['kpi', 'Days with activity', $w['activeDays'], $w['bucketDays'].'-day buckets']);
            foreach ($w['trend'] as $label => $row) {
                fputcsv($out, ['trend', $label, $row['registrations'], 'registrations']);
                fputcsv($out, ['trend', $label, $row['handovers'], 'handovers']);
            }
            foreach ($w['byCategory'] as $category => $total) {
                fputcsv($out, ['category', $category ?: 'uncategorised', $total, 'listings']);
            }
            foreach ($w['byArea'] as $area => $total) {
                fputcsv($out, ['area', $area ?: 'unlisted', $total, 'listings']);
            }
            fclose($out);
        }, 'hiba-analytics-'.$range.'-'.now()->format('Ymd-His').'.csv', ['Content-Type' => 'text/csv']);
    }
}
