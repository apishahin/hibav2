<?php

namespace App\Http\Controllers;

use App\Models\GratitudeNote;
use App\Models\Handover;
use App\Models\Listing;
use App\Models\User;
use App\Support\AuthPolicy;
use App\Models\SavedGift;
use App\Models\Ward;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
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

    /**
     * The member's own profile — five panes, one page, no reload.
     *
     * ধাপ L (৮ ডিসে): the user called the old screen "খুবই নিম্নমানের" and asked for a clean
     * redesign, tabs on one page, and permission to drop what is not needed. So the screen is
     * now: identity + four real numbers, then My gifts · Handovers · Duas · Badges · Settings.
     *
     * What was removed and why (nothing invented, nothing silently lost):
     *   · the "Dignity score" tile — it was a stored column that nothing on the site updated;
     *   · the "Century Pillar" tier progress bar — a hard-coded 25/25 that read as a real
     *     milestone; the same progress now lives inside the Badges pane, with real counts;
     *   · the "Wealth preserved ৳" figure — an estimate (kg × ৳2500) that looked like money
     *     the member had received. The kg itself stays, which is the honest number.
     *
     * `?tab=` (and `#duas`) still work, so old links and bookmarks keep landing in place.
     */
    public function show(Request $request): View
    {
        $user = $request->user();

        // Everyday work stays here; anything list-shaped asks the member to narrow it down.
        $listings = Listing::where('user_id', $user->id)
            ->latest('created_at')
            ->take(12)
            ->get();

        $counts = [
            'gifts' => Listing::where('user_id', $user->id)->count(),
            'published' => Listing::where('user_id', $user->id)->whereNotNull('published_at')->count(),
        ];

        $duas = GratitudeNote::with(['author', 'recipient', 'handover.listing'])
            ->where(fn ($q) => $q->where('author_id', $user->id)->orWhere('recipient_id', $user->id))
            ->latest()
            ->take(12)
            ->get();

        $handovers = Handover::with('listing')
            ->where(fn ($q) => $q->where('donor_id', $user->id)->orWhere('recipient_id', $user->id))
            ->latest()
            ->take(8)
            ->get();

        $saved = SavedGift::with('listing')
            ->where('user_id', $user->id)
            ->latest()
            ->take(6)
            ->get()
            ->filter(fn ($save) => $save->listing !== null);

        // ধাপ G: one source of truth — the gifts are the ledger (see §১৯).
        $waste = (float) Listing::where('user_id', $user->id)->sum('item_weight_kg');

        $live = $handovers->whereNotIn('status', ['verified', 'cancelled'])->count();
        $completedHandovers = Handover::where('donor_id', $user->id)->where('status', 'verified')->count();

        return view('pages.profile.show', [
            'member' => $user,
            'listings' => $listings,
            'duas' => $duas,
            'handovers' => $handovers,
            'saved' => $saved,
            'counts' => $counts,
            'stats' => [
                'gifts' => $counts['published'],
                'duas' => $user->duas_received_count,
                'waste' => $waste,
                'handedOver' => $completedHandovers,
                'live' => $live,
                'karma' => $user->karma_points,
                'saved' => $saved->count(),
            ],
            'honors' => $this->honors($user, $counts['gifts'], $waste),
            'nextHonor' => $this->nextHonor($user),
            'ward' => $user->ward,
            'tab' => $request->query('tab', 'gifts'),
            'handedOverKg' => $this->handedOverKg($user),
        ]);
    }

    /**
     * GET /neighbours/{user} — the public face of a giver.
     *
     * ধাপ G: a name anywhere on the site (a gift card, a gift page, a story) now opens this page,
     * so a neighbour can see what that person has actually given — not a badge with no evidence
     * behind it. Only what is already public on the gift surfaces is shown: the display name,
     * the area, the gifts that are (or were) listed, and the gratitude they received. Phone
     * numbers, coordinates and the proxy token are never read here.
     */
    public function publicProfile(Request $request, User $user): View
    {
        abort_unless($user->is_active ?? true, 404);

        // Gifts this neighbour has published, newest first. A removed or draft listing stays out.
        $given = Listing::with(['location', 'safeHub'])
            ->where('user_id', $user->id)
            ->whereNotNull('published_at')
            ->latest('published_at')
            ->get();

        // Gratitude notes hang off the handover, not the listing — `note_text` is the body.
        $duas = GratitudeNote::with(['author', 'handover.listing'])
            ->where('recipient_id', $user->id)
            ->where('is_public', true)
            ->latest()
            ->take(6)
            ->get();

        $completed = $given->filter(fn ($listing) => in_array($listing->claim_status, ['completed', 'claimed'], true));

        $categories = $given->groupBy('category')
            ->map(fn ($rows) => $rows->count())
            ->sortDesc()
            ->take(6);

        // Same rule as the member's own desk: the weight of the gifts shown below is the number.
        $weight = (float) $given->sum('item_weight_kg');

        return view('pages.profile.public', [
            'member' => $user,
            'given' => $given,
            'available' => $given->filter(fn ($l) => $l->claim_status === 'available'),
            'completed' => $completed,
            'duas' => $duas,
            'categories' => $categories,
            'stats' => [
                'gifts' => $given->count(),
                'completed' => $completed->count(),
                'duas' => $duas->count(),
                'waste' => $weight,
                'karma' => $user->karma_points,
                'since' => $user->created_at,
            ],
            'handedOverKg' => $this->handedOverKg($user),
            'honors' => $this->honors($user, $given->count(), $weight),
            'isSelf' => $request->user()?->id === $user->id,
        ]);
    }

    /**
     * "ব্যক্তিগত তথ্য ও ছদ্মনাম (Civic Persona & Privacy)" —
     * user_profile_account_settings_responsive_hiba.
     *
     * One page, three blocks: the civic persona (display name, ward + safe hub,
     * privacy-safe phone), the reciprocal ledger (gifts given / received /
     * wished) and the security block (password change).
     */
    public function account(Request $request): View
    {
        $user = $request->user();

        $given = Listing::where('user_id', $user->id)->count();
        $received = Handover::where('recipient_id', $user->id)->where('status', 'verified')->count();
        $wished = \App\Models\Request::where('requester_id', $user->id)->count();

        return view('pages.profile.account', [
            'member' => $user,
            'wards' => Ward::with('safeHubs')->orderBy('name_en')->get(),
            'personaOptions' => $this->personaOptions($user),
            'ward' => $user->ward,
            'ledger' => [
                'given' => max($given, (int) $user->gifts_given_count),
                'received' => $received,
                'wished' => $wished,
                'karma' => (int) $user->karma_points,
                'tier' => $user->civic_tier ?: 'Level 1 Neighbour',
            ],
            'tab' => $request->query('tab', 'persona'),
        ]);
    }

    /** Save the persona / ward / phone block. */
    public function updateAccount(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:60'],
            'area' => ['nullable', 'string', 'max:60'],
            'ward_id' => ['nullable', 'exists:wards,id'],
            // ধাপ B — the tree node and, when the member allowed it, their position.
            'location_id' => ['nullable', 'exists:locations,id'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'phone' => ['nullable', 'string', 'max:20'],
        ]);

        // ধাপ B: when a tree node is chosen it names the area, so the profile card and every
        // card that prints `area` stay in step with the filter that found it.
        if (! empty($validated['location_id'])) {
            $node = \App\Models\Location::find($validated['location_id']);
            if ($node) {
                // `area` is optional in the form, so it is absent (not null) when left blank —
                // reading it directly is what made saving the profile a 500. ধাপ E depends on
                // this save working: it is how a member fixes an area that maps to nothing.
                $validated['area'] = ($validated['area'] ?? null) ?: ($node->name_bn ?: $node->name_en);
            }
        }

        $user->update($validated);

        return redirect()
            ->route('profile.account')
            ->with('status', 'আপনার নাগরিক পরিচয় ও ওয়ার্ড হালনাগাদ করা হয়েছে।');
    }

    /** The password & security block. */
    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            // v2 screen 47: length, number and common-password rules all come
            // from AuthPolicy::passwordRules(), the same list registration uses.
            'password' => AuthPolicy::passwordRules(),
        ], AuthPolicy::passwordMessages());

        $request->user()->update(['password' => $validated['password']]);

        return redirect()
            ->route('profile.account', ['tab' => 'security'])
            ->with('status', 'পাসওয়ার্ড পরিবর্তন সম্পন্ন হয়েছে।');
    }

    /**
     * The four dignified display personas the design offers. Saved
     * descriptors already stored on the member are always offered too, so a
     * custom persona is never silently dropped.
     */
    private function personaOptions(User $user): array
    {
        $presets = [
            'ধানমন্ডি বৃক্ষ (Dhanmondi Brikkho)',
            'সবুজ ছায়া (Sobuj Chhaya)',
            'নগর বন্ধু (Nogor Bondhu)',
            'আলো ছড়াই (Alo Chhorai)',
        ];

        if ($user->trust_label && ! in_array($user->trust_label, $presets, true)) {
            $presets[] = $user->trust_label;
        }

        return $presets;
    }

    /**
     * Badge thresholds, mirroring the five honors shown on the design.
     * Each returns [unlocked, label, bangla, requirement, icon, tone].
     */
    /**
     * How much of the member's weight sits on handovers that actually finished — the honest
     * backing for the "বাঁচানো জিনিস" tile, which otherwise counts a gift that never left.
     */
    private function handedOverKg(User $user): float
    {
        return (float) Handover::where('donor_id', $user->id)
            ->where('status', 'verified')
            ->join('listings', 'listings.id', '=', 'handovers.listing_id')
            ->sum('listings.item_weight_kg');
    }

    private function honors(User $user, int $listingCount, float $divertedKg = 0.0): array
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
                // Uses the figure the page prints, not the seeded counter.
                'unlocked' => $divertedKg >= 15,
                'progress' => min(100, (int) round($divertedKg / 15 * 100)),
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
