<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AbuseReport extends Model
{
    protected $fillable = [
        'reporter_id', 'listing_id', 'reported_user_id', 'reference', 'reason',
        'detail', 'severity', 'status', 'resolution_note', 'handled_by', 'resolved_at',
    ];

    protected function casts(): array
    {
        return ['resolved_at' => 'datetime'];
    }

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    public function listing(): BelongsTo
    {
        return $this->belongsTo(Listing::class);
    }

    public function reportedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reported_user_id');
    }

    public function reasonLabel(): string
    {
        return [
            'spam' => 'Spam / duplicate listing',
            'unsafe_item' => 'Unsafe or prohibited item',
            'no_show' => 'No-show at handover',
            'harassment' => 'Harassment in chat',
            'fake_listing' => 'Fake or misleading listing',
        ][$this->reason] ?? ucfirst(str_replace('_', ' ', $this->reason));
    }

    /** Plain-language severity line used on the member's report receipt. */
    public function severityLabel(): string
    {
        return match ($this->severity) {
            'high', 'critical' => 'High severity',
            'medium' => 'Medium severity',
            default => 'Low severity',
        };
    }

    /** Chip styling pulled from the existing badge tones used across the app. */
    public function severityTone(): string
    {
        return [
            'high' => 'bg-error-container text-on-error-container',
            'medium' => 'bg-secondary-fixed text-on-secondary-fixed',
            'low' => 'bg-surface-container text-on-surface-variant',
        ][$this->severity] ?? 'bg-surface-container text-on-surface-variant';
    }
}
