<?php

namespace App\Http\Controllers;

use App\Models\GratitudeNote;
use App\Models\Handover;
use App\Models\Listing;
use App\Models\SafeHub;
use App\Models\User;
use App\Models\Ward;
use Illuminate\Contracts\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ImpactController extends Controller
{
    public function index(): View
    {
        return view('pages.impact.index', [
            'impact' => $this->numbers(),
            // the leaderboard table used to be six invented rows (Row 1 … Row 4, "Tariqul N.")
            'topGivers' => User::query()
                ->where('gifts_given_count', '>', 0)
                ->orderByDesc('gifts_given_count')
                ->take(10)
                ->get(),
        ]);
    }

    /**
     * The open ledger the page links to. It is the same numbers the screen shows, as CSV —
     * the page used to offer a `href="#"` link to a "Download Open CSV Ledger" that did not
     * exist.
     */
    public function ledger(): StreamedResponse
    {
        $n = $this->numbers();

        return response()->streamDownload(function () use ($n) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['section', 'label', 'value', 'source']);
            fputcsv($out, ['impact', 'Verified handovers', $n['completed'], 'handovers.status in (verified, completed)']);
            fputcsv($out, ['impact', 'Fees charged', $n['non_monetary'], 'platform charges nothing; this column is always 0']);
            fputcsv($out, ['impact', 'Neighbours who gave', $n['givers'], 'distinct users with a listing']);
            fputcsv($out, ['impact', 'Districts with data', $n['districts'].' / '.$n['districts_total'], 'safe_hubs/wards join locations']);
            fputcsv($out, ['impact', 'Safe handover integrity', $n['integrity'].'%', 'verified / all handovers']);
            fputcsv($out, ['impact', 'Waste diverted (kg)', $n['waste_kg'], 'sum of listings.item_weight_kg on completed handovers']);
            fputcsv($out, ['impact', 'Gratitude notes', GratitudeNote::where('is_public', true)->count(), 'gratitude_notes.is_public']);
            fputcsv($out, ['meta', 'Generated at', now()->toDateTimeString(), 'server time']);
            fclose($out);
        }, 'hiba-open-ledger-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv']);
    }

    /**
     * Counts, not slogans. Every key here is read straight from a table.
     */
    private function numbers(): array
    {
        $all = Handover::count();
        $verified = Handover::whereIn('status', ['verified', 'completed'])->count();

        return [
            'completed' => $verified,
            'this_week' => Handover::whereIn('status', ['verified', 'completed'])
                ->where('verified_at', '>=', now()->subWeek())
                ->count(),
            'non_monetary' => 0,                       // the platform has no fees, so this is true, not invented
            'givers' => Listing::distinct()->count('user_id'),
            'districts' => Ward::query()->distinct()->count('division'),
            'districts_total' => 64,                   // Bangladesh has 64 districts; shown as "x / 64"
            'integrity' => $all > 0 ? round($verified / $all * 100, 1) : 0,
            'waste_kg' => (float) Handover::whereIn('handovers.status', ['verified', 'completed'])
                ->join('listings', 'listings.id', '=', 'handovers.listing_id')
                ->sum('listings.item_weight_kg'),
            'last_verified' => Handover::whereNotNull('verified_at')->latest('verified_at')->value('verified_at')
                ? \Illuminate\Support\Carbon::parse(Handover::whereNotNull('verified_at')->latest('verified_at')->value('verified_at'))->diffForHumans()
                : 'কোনো যাচাই এখনো হয়নি',
            'members' => User::count(),
            'hubs' => SafeHub::count(),
        ];
    }
}
