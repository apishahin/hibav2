<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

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
     * Render the PIN as the formatted pass string used in the UI ("841-923").
     */
    public function formattedPin(): string
    {
        $pin = $this->verification_pin;

        return mb_substr($pin, 0, 3).'-'.mb_substr($pin, 3);
    }
}
