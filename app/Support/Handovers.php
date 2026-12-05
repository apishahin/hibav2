<?php

namespace App\Support;

use App\Models\Handover;
use App\Models\HibaNotification;
use App\Models\Listing;
use App\Models\Request as GiftRequest;
use App\Models\SafeHub;
use Illuminate\Support\Carbon;

/**
 * Every step of a handover that more than one screen has to agree on:
 * creating it when a donor accepts a request, rescheduling it, reminding both sides,
 * and expiring what nobody collected.
 *
 * The rules live in HandoverPolicy; this class only applies them, and writes what it did.
 */
class Handovers
{
    /**
     * The donor accepted a request: create the handover the request implies.
     *
     * Idempotent — one handover per listing. If the listing already has a live handover
     * (the same donor planning twice, or another request approved earlier), that row is
     * updated instead of a second one being created, because two PINs for one gift is a
     * bug the recipient would pay for.
     */
    public static function plan(GiftRequest $request, array $data): Handover
    {
        /** @var Listing $listing */
        $listing = $request->listing;
        $method = $data['method'];
        $scheduledAt = Carbon::parse($data['scheduled_at']);

        // Only a live arrangement is "the existing one": a verified or cancelled handover is
        // history, and reusing its row would overwrite a record of something that happened.
        $existing = Handover::where('listing_id', $listing->id)
            ->whereIn('status', ['scheduled', 'in_progress'])
            ->first();

        $payload = [
            'listing_id' => $listing->id,
            'donor_id' => $listing->user_id,
            'recipient_id' => $request->requester_id,
            'method' => $method,
            // A hub id is only kept when a hub is the method; otherwise it is the listing's
            // own hub, which the PIN screen still prints as the fallback meeting point.
            'safe_hub_id' => $data['safe_hub_id'] ?? $listing->safe_hub_id,
            'micro_spot_decal' => $data['micro_spot_decal'] ?? '#04',
            'note' => $data['note'] ?? null,
            'scheduled_at' => $scheduledAt,
            'deadline_at' => HandoverPolicy::deadlineFor($scheduledAt),
            // The distance frozen for this arrangement: between the two people, measured the
            // same way the rest of the app measures it (null when either side has no point).
            'distance_km' => Geo::between(
                $request->requester?->latitude, $request->requester?->longitude,
                $listing->latitude, $listing->longitude,
            ),
            'status' => 'scheduled',
        ];

        if ($existing) {
            $existing->update($payload);

            // The gift's own state follows the arrangement, whether the handover was just
            // created or simply moved: reserved, with the new deadline as its window.
            $listing->update([
                'claim_status' => 'scheduled',
                'claim_deadline_at' => $existing->deadline_at,
            ]);

            self::notify($existing, 'planned');

            return $existing;
        }

        $handover = Handover::create($payload + [
            'verification_pin' => (string) random_int(100000, 999999),
            'qr_auth_token' => hash('sha256', $listing->id.now()->timestamp.random_int(1000, 9999)),
        ]);

        // The gift is reserved, not closed: it stays off the public list until the handover
        // finishes or expires, and the deadline is what brings it back.
        $listing->update([
            'claim_status' => 'scheduled',
            'claim_deadline_at' => $handover->deadline_at,
        ]);

        self::notify($handover, 'planned');

        return $handover;
    }

    /**
     * Move a planned handover. Allowed while it is still live and the policy has reschedules
     * left; the deadline moves with it, and both neighbours get told.
     */
    public static function reschedule(Handover $handover, Carbon $scheduledAt, ?string $note = null): array
    {
        $policy = HandoverPolicy::all();

        if (! $policy['reschedule_allowed']) {
            return [false, 'এই মুহূর্তে তারিখ বদলানোর সুযোগ বন্ধ রেখেছেন স্টুয়ার্ড।'];
        }

        if ($handover->reschedule_count >= $policy['max_reschedules']) {
            return [false, 'সর্বোচ্চ '.$policy['max_reschedules'].' বার তারিখ বদলানো যায় — এরপর স্টুয়ার্ডের সাথে যোগাযোগ করুন।'];
        }

        $handover->update([
            'scheduled_at' => $scheduledAt,
            'deadline_at' => HandoverPolicy::deadlineFor($scheduledAt),
            'note' => $note ?? $handover->note,
            'reschedule_count' => $handover->reschedule_count + 1,
            'status' => 'scheduled',
            'reminded_at' => null,
        ]);

        $handover->listing?->update([
            'claim_status' => 'scheduled',
            'claim_deadline_at' => $handover->deadline_at,
        ]);

        self::notify($handover, 'rescheduled');

        return [true, 'নতুন সময় নির্ধারিত হয়েছে: '.$scheduledAt->format('d M Y, H:i')];
    }

    /** Both neighbours are told, once per event — never twice, never silently. */
    public static function notify(Handover $handover, string $event): void
    {
        $listing = $handover->listing;
        $when = $handover->scheduled_at?->format('d M Y, H:i');
        $method = HandoverPolicy::METHODS[$handover->method][0] ?? 'হস্তান্তর';

        [$title, $body] = match ($event) {
            'planned' => [
                'হস্তান্তর নির্ধারিত হয়েছে',
                '“'.$listing?->title.'” — '.$method.' · '.$when,
            ],
            'rescheduled' => [
                'হস্তান্তরের সময় বদলানো হয়েছে',
                '“'.$listing?->title.'” — নতুন সময় '.$when,
            ],
            'reminder' => [
                'আগামীকাল হস্তান্তর',
                '“'.$listing?->title.'” — '.$when.' · '.$method,
            ],
            'expired' => [
                'উপহারটি আবার প্রকাশিত হয়েছে',
                '“'.$listing?->title.'” — নির্ধারিত সময়ে না নেওয়ায় আবার সবার জন্য খোলা হয়েছে।',
            ],
            'expired_giver' => [
                'উপহারটি আবার তালিকায় ফিরেছে',
                '“'.$listing?->title.'” — কেউ নির্ধারিত সময়ে নেয়নি। নতুন তারিখ দিলে আবার নির্ধারিত হবে।',
            ],
            default => ['হস্তান্তর হালনাগাদ', '“'.$listing?->title.'”'],
        };

        foreach ([$handover->recipient_id, $handover->donor_id] as $userId) {
            if (! $userId) {
                continue;
            }

            // One row per person per event: re-running the command must not spam the bell.
            $exists = HibaNotification::where('user_id', $userId)
                ->where('listing_id', $listing?->id)
                ->where('title', $title)
                ->where('created_at', '>=', now()->subMinutes(2))
                ->exists();

            if ($exists) {
                continue;
            }

            HibaNotification::create([
                'user_id' => $userId,
                'type' => 'handover',
                'title' => $title,
                'body' => $body,
                'icon' => $event === 'reminder' ? 'alarm' : 'handshake',
                'listing_id' => $listing?->id,
                'action_label' => 'পাস দেখুন',
                'action_url' => '/handovers/'.$handover->id.'/pin',
            ]);
        }
    }

    /** The hub a donor is offered first: the nearest one serving the gift's own area. */
    public static function suggestedHub(?Listing $listing): ?SafeHub
    {
        if (! $listing) {
            return null;
        }

        if ($listing->safe_hub_id) {
            return SafeHub::find($listing->safe_hub_id);
        }

        $payload = Hubs::payload(
            $listing->location_id,
            $listing->latitude === null ? null : (float) $listing->latitude,
            $listing->longitude === null ? null : (float) $listing->longitude,
        );

        $suggested = $payload['suggested'] ?? null;

        return $suggested ? SafeHub::find($suggested) : null;
    }

    /** Where the donor's hub list should start, for the plan form. */
    public static function hubPayload(Listing $listing): array
    {
        return Hubs::payload(
            $listing->location_id,
            $listing->latitude === null ? null : (float) $listing->latitude,
            $listing->longitude === null ? null : (float) $listing->longitude,
            $listing->safe_hub_id,
        );
    }

    /**
     * Expire what nobody collected.
     *
     * Two separate promises, so two separate passes:
     *   · an available gift past its `claim_deadline_at` → hidden (claim_status `expired`);
     *   · a planned handover past its `deadline_at` → cancelled and the gift re-listed.
     *
     * Returns counts, so the nightly command can print what it actually did.
     */
    public static function expireStale(): array
    {
        $now = now();
        $gifts = 0;
        $handovers = 0;

        // 1. Planned handovers that lapsed: the arrangement is gone, the gift is not.
        Handover::query()
            ->with('listing')
            ->whereIn('status', ['scheduled', 'in_progress'])
            ->whereNotNull('deadline_at')
            ->where('deadline_at', '<', $now)
            ->get()
            ->each(function (Handover $handover) use (&$handovers) {
                $handover->update(['status' => 'cancelled']);

                $listing = $handover->listing;
                if ($listing && $listing->claim_status === 'scheduled') {
                    // Back on the public list with a fresh window — visible, and honest about
                    // why: the previous date was missed, not the gift withdrawn.
                    $listing->update([
                        'claim_status' => 'available',
                        'claim_deadline_at' => now()->addDays(HandoverPolicy::expiryDays()),
                        'published_at' => now(),
                    ]);
                }

                self::notify($handover, 'expired');
                $handovers++;
            });

        // 2. Plain gifts nobody asked for in time.
        Listing::query()
            ->whereIn('claim_status', ['available', 'requested'])
            ->whereNotNull('claim_deadline_at')
            ->where('claim_deadline_at', '<', $now)
            ->get()
            ->each(function (Listing $listing) use (&$gifts) {
                $listing->update(['claim_status' => 'expired']);
                $gifts++;
            });

        return ['gifts' => $gifts, 'handovers' => $handovers];
    }

    /** Reminder pass: one bell nudge the day before, only for live handovers. */
    public static function remindDue(): int
    {
        $sent = 0;

        Handover::query()
            ->where('status', 'scheduled')
            ->whereNull('reminded_at')
            ->whereBetween('scheduled_at', [now(), now()->addDay()])
            ->get()
            ->each(function (Handover $handover) use (&$sent) {
                self::notify($handover, 'reminder');
                $handover->update(['reminded_at' => now()]);
                $sent++;
            });

        return $sent;
    }

    /**
     * Give every live gift a public window if it has none.
     *
     * The demo fixtures predate step C, so their gifts would otherwise be "published forever",
     * which is exactly the behaviour this step removes. Called by the seeder (and safe to run
     * again): only rows with a null deadline are touched, and each gets the policy's window
     * from *now*, not from an invented publish date in the past.
     */
    public static function backfillWindows(): int
    {
        $rows = Listing::query()
            ->whereIn('claim_status', ['available', 'requested'])
            ->whereNull('claim_deadline_at')
            ->get();

        foreach ($rows as $listing) {
            $listing->update([
                'claim_deadline_at' => now()->addDays(HandoverPolicy::expiryDays())->endOfDay(),
            ]);
        }

        return $rows->count();
    }

    /**
     * Give the older rows their tree node.
     *
     * Step B added `location_id` but left the demo fixtures (and anything published before it)
     * on plain `area` text, which means the hub block had no area to reason about and offered
     * a hub from the other end of the country. `Locations::guessNodeFromText` resolves the
     * text; only a confident match is written, and `area` is kept as typed so nothing the
     * member wrote is rewritten.
     */
    public static function backfillNodes(): array
    {
        $stats = ['listings' => [0, 0], 'users' => [0, 0]];   // [matched, unmatched]

        Listing::query()->whereNull('location_id')->whereNotNull('area')->get()
            ->each(function (Listing $listing) use (&$stats) {
                $node = Locations::guessNodeFromText((string) $listing->area);

                if ($node) {
                    $listing->update(['location_id' => $node->id]);
                    $stats['listings'][0]++;
                } else {
                    $stats['listings'][1]++;
                }
            });

        \App\Models\User::query()->whereNull('location_id')->whereNotNull('area')->get()
            ->each(function ($user) use (&$stats) {
                $node = Locations::guessNodeFromText((string) $user->area);

                if ($node) {
                    $user->update(['location_id' => $node->id]);
                    $stats['users'][0]++;
                } else {
                    $stats['users'][1]++;
                }
            });

        Locations::forget();

        return $stats;
    }

    /** The sentence a screen prints about a gift's public window. */
    public static function windowSentence(Listing $listing): string
    {
        if ($listing->claim_status === 'expired') {
            return 'সময় শেষ — তালিকা থেকে সরানো হয়েছে। তারিখ বাড়ালে আবার প্রকাশিত হবে।';
        }

        if (! $listing->claim_deadline_at) {
            return 'প্রকাশিত — কোনো সময়সীমা নেই।';
        }

        $left = now()->diffInDays($listing->claim_deadline_at, false);

        if ($left < 0) {
            return 'সময় শেষ হয়েছে।';
        }

        return $left < 1
            ? 'আজ রাত '.$listing->claim_deadline_at->format('H:i').' পর্যন্ত প্রকাশিত।'
            : 'আর '.((int) $left).' দিন প্রকাশিত থাকবে ('.$listing->claim_deadline_at->format('d M').' পর্যন্ত)।';
    }
}
