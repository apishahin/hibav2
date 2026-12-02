<?php

use App\Models\GratitudeNote;
use App\Models\Handover;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Support\Facades\Artisan;

/*
 * One-off fixture repair, kept as a console command so it is part of the repo.
 *
 *   php artisan hiba:link-demo-handovers --dry-run
 *   php artisan hiba:link-demo-handovers
 *
 * The demo seed ships five public gratitude notes but no handovers behind them, so the
 * wall's "completed handovers" tile read 0 and a story could not open a receipt. This
 * creates exactly the handovers those notes imply — donor = the note's recipient,
 * recipient = the note's author, listing = one of that donor's gifts — and links the two
 * rows. It is idempotent: a note that already points at a handover is skipped.
 *
 * It lives in routes/console.php because closing over the model layer here needs no new
 * folder; it is not a "deleted command" and no file is moved.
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

    $mediator = User::where('is_active_mediator', true)->orderByDesc('karma_points')->first();

    $made = 0;
    $skipped = 0;

    foreach ($notes as $note) {
        $donor = User::find($note->recipient_id);
        $author = User::find($note->author_id);

        if (! $donor || ! $author) {
            $this->warn("note #{$note->id}: author or donor row is missing — skipped");
            $skipped++;

            continue;
        }

        // A gift this donor actually listed, preferring one still marked available.
        $listing = Listing::where('user_id', $donor->id)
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

        $handover = Handover::create([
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
        $listing->update(['claim_status' => 'completed']);
        $made++;
    }

    if ($this->option('dry-run')) {
        $this->info("Dry run: {$made} handover(s) would be created, {$skipped} skipped.");

        return 0;
    }

    $this->newLine();
    $this->info("Created {$made} handover(s), skipped {$skipped}.");
    $this->line('Public notes now linked: '.GratitudeNote::whereNotNull('handover_id')->where('is_public', true)->count());
    $this->line('Verified handovers:     '.Handover::whereIn('status', ['verified', 'completed'])->count());

    return 0;
})->purpose('Link the seeded gratitude notes to the handovers they imply');
