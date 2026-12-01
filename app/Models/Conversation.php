<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Conversation extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'meetup_at' => 'datetime',
        'last_message_at' => 'datetime',
    ];

    public function listing(): BelongsTo
    {
        return $this->belongsTo(Listing::class);
    }

    public function giver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'giver_id');
    }

    public function recipient(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recipient_id');
    }

    public function mediator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'mediator_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class)->orderBy('created_at');
    }

    /** The neighbour on the other side of this conversation. */
    public function counterpartFor(User $user): User
    {
        return $user->id === $this->giver_id ? $this->recipient : $this->giver;
    }

    public function involves(User $user): bool
    {
        return in_array($user->id, [$this->giver_id, $this->recipient_id, $this->mediator_id], true);
    }

    public function unreadFor(User $user): int
    {
        return $user->id === $this->giver_id ? $this->unread_giver : $this->unread_recipient;
    }

    public function scopeForUser($query, User $user)
    {
        return $query->where('giver_id', $user->id)
            ->orWhere('recipient_id', $user->id)
            ->orWhere('mediator_id', $user->id);
    }
}
