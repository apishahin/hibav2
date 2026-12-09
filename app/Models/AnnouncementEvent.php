<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * ধাপ A5 — one row per thing that happened to an announcement.
 *
 * `impression` · `click` · `dismiss`. Written once, never updated: the count is derived, so the
 * numbers a steward sees on the analytics screen can always be re-derived after a bug, and the
 * events can be looked at per announcement instead of trusting one integer per row.
 *
 * `token` is the salted hash of the visitor (user id when signed in, a generated cookie otherwise).
 * It exists so "how many different people saw this" is answerable — and so a dismissal can be
 * honoured for a guest who has no account. It is a hash, not an id, and it is never shown back.
 */
class AnnouncementEvent extends Model
{
    public const IMPRESSION = 'impression';
    public const CLICK = 'click';
    public const DISMISS = 'dismiss';

    public $timestamps = false;

    protected $fillable = ['announcement_id', 'type', 'token', 'user_id', 'path', 'created_at'];

    protected function casts(): array
    {
        return ['created_at' => 'datetime'];
    }

    public function announcement(): BelongsTo
    {
        return $this->belongsTo(Announcement::class);
    }
}
