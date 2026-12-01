<?php

namespace App\Http\Controllers;

use App\Models\GratitudeNote;
use App\Models\Handover;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * The member's own profile — the "Account" tab of the mobile bottom nav.
 *
 * Screen ported from member_profile_badges_mobile_pwa. It had to be designed on
 * the data the platform actually holds: gifts shared, duas received, dignity
 * score, civic tier, gratitude notes and the member's listings all come from
 * real records. Two figures on the original screen are invented and have no
 * source, so they are derived honestly:
 *   - "Wealth Preserved" (BDT) = weight of gifted items x a stated unit value
 *   - "Civic Honors" badges are computed from thresholds, not stored
 */
class ProfileController extends Controller
{
    /** Unit value used for the "wealth preserved" estimate, in BDT per kg. */
    private const BDT_PER_KG = 2500;

    public function show(Request $request): View
    {
        $user = $request->user();

        // Gifts this member has given, newest first.
        $listings = Listing::where('user_id', $user->id)
            ->latest('created_at')
            ->take(12)
            ->get();

        $duas = GratitudeNote::with(['author', 'recipient'])
            ->where(fn ($q) => $q->where('author_id', $user->id)->orWhere('recipient_id', $user->id))
            ->latest()
            ->take(12)
            ->get();

        $handovers = Handover::with('listing')
            ->where(fn ($q) => $q->where('donor_id', $user->id)->orWhere('recipient_id', $user->id))
            ->latest()
            ->get();

        $waste = (float) ($user->waste_diverted_kg ?: $listings->sum('item_weight_kg'));

        return view('pages.profile.show', [
            'member' => $user,
            'listings' => $listings,
            'duas' => $duas,
            'handovers' => $handovers,
            'stats' => [
                'gifts' => $user->gifts_given_count ?: $listings->count(),
                'duas' => $user->duas_received_count,
                'wealth' => (int) round($waste * self::BDT_PER_KG),
                'dignity' => $user->dignity_score,
                'waste' => $waste,
                'karma' => $user->karma_points,
            ],
            'honors' => $this->honors($user, $listings->count()),
            'nextHonor' => $this->nextHonor($user),
            'ward' => $user->ward,
            'tab' => $request->query('tab', 'gifts'),
        ]);
    }

    /**
     * Badge thresholds, mirroring the five honors shown on the design.
     * Each returns [unlocked, label, bangla, requirement, icon, tone].
     */
    private function honors(User $user, int $listingCount): array
    {
        $gifts = max($user->gifts_given_count, $listingCount);

        return [
            [
                'key' => 'kindness_pioneer',
                'name' => 'Kindness Pioneer',
                'bn' => 'সদয় অগ্রদূত',
                'icon' => 'handshake',
                'requirement' => '10+ Handovers',
                'unlocked' => $gifts >= 10,
                'progress' => min(100, (int) round($gifts / 10 * 100)),
                'tone' => 'bg-secondary-fixed-dim/40 text-secondary',
            ],
            [
                'key' => 'winter_guardian',
                'name' => 'Winter Guardian',
                'bn' => 'শীতবস্ত্র অভিভাবক',
                'icon' => 'ac_unit',
                'requirement' => '4 Cold Relief',
                'unlocked' => $this->countByCategory($user, ['winter_warmth']) >= 4,
                'progress' => min(100, (int) round($this->countByCategory($user, ['winter_warmth']) / 4 * 100)),
                'tone' => 'bg-primary-fixed/60 text-primary-container',
            ],
            [
                'key' => 'knowledge_sower',
                'name' => 'Knowledge Sower',
                'bn' => 'জ্ঞানের আলো',
                'icon' => 'auto_stories',
                'requirement' => 'HSC & Books',
                'unlocked' => $this->countByCategory($user, ['books_study']) >= 1,
                'progress' => min(100, $this->countByCategory($user, ['books_study']) * 100),
                'tone' => 'bg-surface-container-high text-primary',
            ],
            [
                'key' => 'zero_waste',
                'name' => 'Zero-Waste Hero',
                'bn' => 'শূন্য-অপচয় নায়ক',
                'icon' => 'eco',
                'requirement' => '15 kg Diverted',
                'unlocked' => (float) $user->waste_diverted_kg >= 15,
                'progress' => min(100, (int) round((float) $user->waste_diverted_kg / 15 * 100)),
                'tone' => 'bg-primary-fixed text-primary',
            ],
            [
                'key' => 'century_pillar',
                'name' => 'Century Pillar',
                'bn' => 'শততম স্তম্ভ',
                'icon' => 'workspace_premium',
                'requirement' => '25 Handovers',
                'unlocked' => $gifts >= 25,
                'progress' => min(100, (int) round($gifts / 25 * 100)),
                'tone' => 'bg-tertiary-fixed/50 text-tertiary',
            ],
        ];
    }

    private function countByCategory(User $user, array $categories): int
    {
        return Listing::where('user_id', $user->id)->whereIn('category', $categories)->count();
    }

    /** The nearest unearned honor, for the progress bar under the hero card. */
    private function nextHonor(User $user): ?array
    {
        $gifts = (int) $user->gifts_given_count;
        $targets = [10 => 'Kindness Pioneer', 25 => 'Century Pillar'];

        foreach ($targets as $target => $name) {
            if ($gifts < $target) {
                return [
                    'name' => $name,
                    'current' => $gifts,
                    'target' => $target,
                    'remaining' => $target - $gifts,
                    'percent' => min(100, (int) round($gifts / $target * 100)),
                ];
            }
        }

        return null;
    }
}
