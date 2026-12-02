<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

/** Mediator-owned case file (v2 screen 32). */
class ModerationCase extends Model
{
    protected $fillable = [
        'reference', 'abuse_report_id', 'reported_user_id', 'opened_by', 'handled_by',
        'type', 'status', 'decision', 'reason', 'notes', 'closed_at',
    ];

    protected function casts(): array
    {
        return ['closed_at' => 'datetime'];
    }

    public static function nextReference(): string
    {
        return 'CASE-'.str_pad((string) (self::max('id') + 1), 4, '0', STR_PAD_LEFT);
    }

    public function report(): BelongsTo
    {
        return $this->belongsTo(AbuseReport::class, 'abuse_report_id');
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reported_user_id');
    }

    public function handler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by');
    }

    public function scopeOpen($query)
    {
        return $query->whereIn('status', ['open', 'investigating']);
    }

    public function statusTone(): string
    {
        return match ($this->status) {
            'open' => 'bg-error-container text-on-error-container',
            'investigating' => 'bg-secondary-container/40 text-on-secondary-container',
            default => 'bg-surface-container text-on-surface-variant',
        };
    }

    public function decisionLabel(): string
    {
        return match ($this->decision) {
            'no_breach' => 'No breach',
            'warned' => 'Warning issued',
            'suspended' => 'Member suspended',
            'referred' => 'Referred to steward',
            default => 'Pending decision',
        };
    }
}
