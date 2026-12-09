<?php

namespace App\Http\Controllers;

use App\Models\GratitudeNote;
use App\Models\Handover;
use App\Models\Listing;
use App\Models\SafeHub;
use App\Models\User;
use App\Support\ImpactNumbers;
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
     * Counts, not slogans — and no longer a second copy of them.
     *
     * This used to compute the same figures HomeController computed, separately, which is how the
     * home page came to show a seeded marketing number ("1,240 gifts ready") while this page
     * showed eleven. Both now read ImpactNumbers, so there is one answer to "how many handovers
     * have actually been verified".
     */
    private function numbers(): array
    {
        return ImpactNumbers::all();
    }
}
