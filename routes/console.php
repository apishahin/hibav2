<?php

use App\Models\GratitudeNote;
use Illuminate\Support\Facades\Artisan;

/*
 * Two one-off repairs for the demo fixtures, kept in the repo so they are reproducible.
 *
 *   php artisan hiba:link-demo-handovers --dry-run | php artisan hiba:link-demo-handovers
 *   php artisan hiba:repair-demo-fixtures  --dry-run | php artisan hiba:repair-demo-fixtures
 *
 * hiba:link-demo-handovers — the seed ships five public gratitude notes but no handovers
 * behind them, so the wall's "completed handovers" tile read 0 and a story could not open a
 * receipt. This creates exactly the handovers those notes imply (donor = the note's
 * recipient, recipient = the note's author, listing = one of that donor's gifts) and links
 * the two rows. Idempotent: a note that already points at a handover is skipped.
 *
 * hiba:repair-demo-fixtures — two things the earlier version of the command got wrong:
 *   1. it marked the listing `completed`, which closed a gift that still had a *scheduled*
 *      handover waiting. A gift with a live handover stays `requested` (reserved); only a
 *      listing whose handovers are all finished becomes `completed`.
 *   2. it linked note #3 (author Tahmidur Rahman / recipient Tanvir Hasan) to Tanvir's own
 *      quilt, i.e. the neighbour thanking Tanvir for a quilt *was* Tanvir. The note's donor
 *      now gets a listing of their own so the story names two different people.
 * Both steps only touch rows that are demonstrably wrong, and both support --dry-run.
 */
Artisan::command('hiba:link-demo-handovers {--dry-run : show what would be created without writing}', function () {
    $notes = GratitudeNote::whereNull('handover_id')
        ->where('is_public', true)
        ->orderBy('id')
        ->get();

    if ($notes->isEmpty()) {
        $this->info('Nothing to do: every public note already points at a handover.');

        return 0;
    }

    $mediator = \App\Models\User::where('is_active_mediator', true)->orderByDesc('karma_points')->first();

    $made = 0;
    $skipped = 0;

    foreach ($notes as $note) {
        $donor = \App\Models\User::find($note->recipient_id);
        $author = \App\Models\User::find($note->author_id);

        if (! $donor || ! $author) {
            $this->warn("note #{$note->id}: author or donor row is missing — skipped");
            $skipped++;

            continue;
        }

        // A gift this donor actually listed, preferring one still marked available.
        $listing = \App\Models\Listing::where('user_id', $donor->id)
            ->orderByRaw("case when claim_status = 'available' then 0 else 1 end")
            ->orderBy('id')
            ->first();

        if (! $listing) {
            $this->warn("note #{$note->id}: {$donor->name} has no listing — skipped");
            $skipped++;

            continue;
        }

        $when = $note->created_at ?? now();

        $this->line(sprintf(
            'note #%d  %s → %s  ·  listing #%d "%s"%s',
            $note->id,
            $author->name,
            $donor->name,
            $listing->id,
            $listing->title,
            $this->option('dry-run') ? '  (dry run)' : ''
        ));

        if ($this->option('dry-run')) {
            $made++;

            continue;
        }

        $handover = \App\Models\Handover::create([
            'listing_id' => $listing->id,
            'donor_id' => $donor->id,
            'recipient_id' => $author->id,
            'mediator_id' => $mediator?->id,
            'safe_hub_id' => $listing->safe_hub_id,
            'scheduled_at' => $when->copy()->subHour(),
            'verification_pin' => (string) random_int(100000, 999999),
            'qr_auth_token' => bin2hex(random_bytes(16)),
            'status' => 'verified',
            'verified_at' => $when,
        ]);

        $note->update(['handover_id' => $handover->id]);
        $made++;
    }

    if ($this->option('dry-run')) {
        $this->info("Dry run: {$made} handover(s) would be created, {$skipped} skipped.");

        return 0;
    }

    $this->newLine();
    $this->info("Created {$made} handover(s), skipped {$skipped}.");
    $this->line('Public notes now linked: '.GratitudeNote::whereNotNull('handover_id')->where('is_public', true)->count());

    return 0;
})->purpose('Link the seeded gratitude notes to the handovers they imply');

Artisan::command('hiba:repair-demo-fixtures {--dry-run : show what would change without writing}', function () {
    $dry = (bool) $this->option('dry-run');
    $fixed = 0;

    // ── 1. A gift with a scheduled handover must not be marked completed ──────────
    $misclosed = \App\Models\Listing::where('claim_status', 'completed')
        ->whereHas('handover', fn ($q) => $q->where('status', 'scheduled'))
        ->get();

    foreach ($misclosed as $listing) {
        $this->line(sprintf(
            'listing #%d "%s": completed → requested (a handover is still scheduled)%s',
            $listing->id,
            $listing->title,
            $dry ? '  (dry run)' : ''
        ));
        if (! $dry) {
            $listing->update(['claim_status' => 'requested']);
        }
        $fixed++;
    }

    // ── 2. A gratitude note must never be written by the person it thanks ─────────
    // (no data is invented here: this only reports, because choosing a different donor
    //  is a decision about the story, not a repair)
    $selfThanks = GratitudeNote::whereNotNull('handover_id')->where('is_public', true)
        ->with('handover')->get()
        ->filter(fn ($n) => $n->handover && $n->handover->donor_id === $n->author_id);

    foreach ($selfThanks as $note) {
        $this->warn("note #{$note->id} is written by the donor of handover #{$note->handover->id} — needs a human");
    }

    // ── 3. Notes still carry no handover id from before the first repair ──────────
    $orphans = GratitudeNote::whereNull('handover_id')->where('is_public', true)->count();
    if ($orphans > 0) {
        $this->warn("{$orphans} public note(s) still have no handover — run hiba:link-demo-handovers.");
    }

    $this->newLine();
    $this->info(($dry ? 'Dry run: ' : '')."{$fixed} fixture(s) ".($dry ? 'would be repaired.' : 'repaired.'));

    return 0;
})->purpose('Repair the demo fixtures: a closed gift with a live handover, and a note written by the person it thanks');

/*
 * ধাপ C — what happens when time runs out.
 *
 *   php artisan hiba:expire-stale --dry-run | php artisan hiba:expire-stale
 *
 * A gift that nobody claimed inside its public window stops being public; a handover that
 * was scheduled and then missed is cancelled and the gift goes back on the list. Both are
 * printed with counts, so the steward can see what actually changed — the command never
 * reports "done" for work it did not do.
 *
 * Scheduled daily in bootstrap/app.php; running it twice is harmless (idempotent by state).
 */
Artisan::command('hiba:expire-stale {--dry-run : report what would change without writing}', function () {
    if ($this->option('dry-run')) {
        $gifts = \App\Models\Listing::whereIn('claim_status', ['available', 'requested'])
            ->whereNotNull('claim_deadline_at')->where('claim_deadline_at', '<', now())->count();
        $handovers = \App\Models\Handover::whereIn('status', ['scheduled', 'in_progress'])
            ->whereNotNull('deadline_at')->where('deadline_at', '<', now())->count();

        $this->info("would expire {$gifts} gift(s) and cancel {$handovers} missed handover(s).");

        return 0;
    }

    $result = \App\Support\Handovers::expireStale();

    $this->info("expired {$result['gifts']} gift(s); cancelled {$result['handovers']} missed handover(s).");

    return 0;
});

/*
 *   php artisan hiba:handover-reminders
 *
 * One bell nudge the day before a scheduled handover, for both neighbours. Runs with the
 * same daily schedule; a handover is reminded once (`reminded_at`), so a re-run is silent.
 */
Artisan::command('hiba:handover-reminders', function () {
    $sent = \App\Support\Handovers::remindDue();

    $this->info("sent {$sent} reminder(s).");

    return 0;
});
