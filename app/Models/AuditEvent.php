<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * ধাপ A5 — one thing a steward did.
 *
 * Written by `App\Http\Middleware\RecordStewardAction`, never by controllers: forty-four admin
 * actions across a dozen controllers are too many places to remember an `AuditEvent::create()`
 * call, and the one that gets forgotten is always the one someone asks about later.
 */
class AuditEvent extends Model
{
    /** The trail is append-only: no updated_at, and nothing in the app edits a row. */
    public $timestamps = false;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'changes' => 'array',
            'created_at' => 'datetime',
        ];
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /** The label a person reads: "Hiba Steward suspended Tariqul Islam". */
    public function sentence(): string
    {
        $who = $this->actor_name ?: 'system';
        $what = self::VERBS[$this->action] ?? $this->action;
        $on = $this->subject_label ?: $this->subject_type;

        return trim("{$who} {$what} ".($on ? "“{$on}”" : ''));
    }

    /** Plain words for the machine verbs, so the screen never prints `toggle_active`. */
    public const VERBS = [
        'store' => 'created',
        'update' => 'updated',
        'destroy' => 'deleted',
        'approve' => 'approved',
        'unlist' => 'unlisted',
        'suspend' => 'suspended',
        'activate' => 're-activated',
        'role' => 'changed the role of',
        'suspend_user' => 'suspended',
        'verify' => 'verified',
        'unverify' => 'withdrew verification from',
        'revoke' => 'revoked',
        'toggle' => 'switched',
        'feature' => 'featured',
        'resolve' => 'resolved',
        'bulk' => 'acted in bulk on',
        'reset' => 'reset',
        'test' => 'ran a test of',
        'sweep' => 'ran a cleanup of',
        'move' => 'moved',
        'assign' => 'assigned',
    ];
}
