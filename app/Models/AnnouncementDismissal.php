<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * ধাপ A5 — "আর দেখাবে না", remembered per person.
 *
 * One row per (announcement, visitor). The visitor is a user id when signed in, and a salted hash
 * of a long-lived cookie otherwise — so the promise holds for guests too, and it survives a
 * cleared session because the cookie does not depend on the session.
 *
 * A dismissal is permanent for that announcement. If a steward edits the words and wants it seen
 * again, they use "আবার দেখাও" on the panel screen, which deletes these rows; silently showing it
 * again after someone said no would make the button a lie.
 */
class AnnouncementDismissal extends Model
{
    public $timestamps = false;

    protected $fillable = ['announcement_id', 'token', 'user_id', 'created_at'];

    protected function casts(): array
    {
        return ['created_at' => 'datetime'];
    }

    public function announcement(): BelongsTo
    {
        return $this->belongsTo(Announcement::class);
    }
}
