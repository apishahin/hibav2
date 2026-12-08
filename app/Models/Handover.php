<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Support\HandoverPolicy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Collection;

class Handover extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'verified_at' => 'datetime',
        // ধাপ C: the arrangement's own deadline, and how many times it has moved
        'deadline_at' => 'datetime',
        'reminded_at' => 'datetime',
        'reschedule_count' => 'integer',
        // ধাপ B: the distance frozen when this handover was planned
        'distance_km' => 'float',
        // ধাপ A3: the donor's offers (a list).
        'handover_methods' => 'array',
    ];

    public function listing(): BelongsTo
    {
        return $this->belongsTo(Listing::class);
    }

    public function donor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'donor_id');
    }

    public function recipient(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recipient_id');
    }

    public function mediator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'mediator_id');
    }

    public function safeHub(): BelongsTo
    {
        return $this->belongsTo(SafeHub::class);
    }

    public function gratitudeNote(): HasOne
    {
        return $this->hasOne(GratitudeNote::class);
    }

    /**
     * Verify a handover against the 6-digit PIN.
     *
     * Ported from the production blueprint: on success the handover becomes
     * "verified", the donor is awarded 25 Karma / 15 XP, their gifting counters
     * advance, waste diverted accrues in kg and the listing is marked completed.
     */
    public function verifyWithPin(string $inputPin): bool
    {
        if ($this->status !== 'scheduled' && $this->status !== 'in_progress') {
            return false;
        }

        if ($this->verification_pin === trim($inputPin)) {
            $this->update([
                'status' => 'verified',
                'verified_at' => now(),
            ]);

            $donor = $this->donor;
            $donor->increment('karma_points', 25);
            $donor->increment('xp_points', 15);
            $donor->increment('gifts_given_count', 1);
            $donor->increment('waste_diverted_kg', $this->listing->item_weight_kg);

            $this->listing->update(['claim_status' => 'completed']);

            return true;
        }

        return false;
    }

    /**
     * ধাপ A3 — the ways the donor is offering to hand this over.
     *
     * Falls back to the settled method for a row written before this step (and for an API client
     * that only knows the old shape), so nothing ever reports "no offer" for a live arrangement.
     * Returned in the order the policy lists them, so two screens never show a different order.
     */
    public function offers(): array
    {
        $stored = (array) ($this->handover_methods ?? []);

        if ($stored === [] && $this->method) {
            $stored = [$this->method];
        }

        $order = array_keys(HandoverPolicy::METHODS);

        return array_values(array_filter($order, fn ($m) => in_array($m, $stored, true)));
    }

    /** The one method both sides have agreed on, or null while the recipient is still choosing. */
    public function chosenMethod(): ?string
    {
        return $this->method ?: null;
    }

    /** Has the recipient settled it? Every screen that needs a place asks this first. */
    public function hasChosenMethod(): bool
    {
        return $this->chosenMethod() !== null;
    }

    /** `direct` → "সরাসরি হস্তান্তর", with the raw key as the honest fallback. */
    public function methodLabel(?string $key = null): string
    {
        $key ??= $this->chosenMethod();

        return HandoverPolicy::METHODS[$key][0] ?? ($key ?: 'হস্তান্তর');
    }

    /**
     * Can this person still choose the method?
     *
     * The recipient decides — it is their journey, and the donor has already had their say by
     * offering. A donor, a mediator or a steward can see the arrangement but cannot answer for
     * someone else: that would be the same failure as a default the app invented.
     */
    public function recipientCanChoose(?int $userId): bool
    {
        return $userId !== null
            && $userId === $this->recipient_id
            && ! $this->hasChosenMethod()
            && in_array($this->status, ['scheduled', 'in_progress'], true)
            && count($this->offers()) > 0;
    }

    /**
     * The recipient settles the method. Returns the settled key, or null when the offer is not
     * one they were given — validation is a rule here, not a courtesy in a controller.
     */
    public function chooseMethod(string $method): ?string
    {
        if (! in_array($method, $this->offers(), true)) {
            return null;
        }

        $this->update([
            'method' => $method,
            'method_chosen_at' => now(),
        ]);

        return $method;
    }

    /** Every method still allowed by the steward — the offers plus what is already settled. */
    public function offerSummary(): Collection
    {
        return collect($this->offers())->map(fn ($key) => [
            'key' => $key,
            'bn' => HandoverPolicy::METHODS[$key][0] ?? $key,
            'en' => HandoverPolicy::METHODS[$key][1] ?? $key,
            'icon' => HandoverPolicy::METHODS[$key][2] ?? 'handshake',
            'chosen' => $key === $this->chosenMethod(),
        ]);
    }

    /**
     * Render the PIN as the formatted pass string used in the UI ("841-923").
     */
    public function formattedPin(): string
    {
        $pin = $this->verification_pin;

        return mb_substr($pin, 0, 3).'-'.mb_substr($pin, 3);
    }
}
