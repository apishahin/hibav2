<?php

namespace App\Support;

use App\Models\Conversation;
use App\Models\Handover;
use App\Models\Message;
use App\Models\User;
use Illuminate\Support\Collection;

/**
 * What a conversation thread is allowed to claim.
 *
 * The page used to print one seeded PIN and one seeded meeting point on every thread, and
 * every thread carried "4 Active" tabs regardless of what the member actually had. Everything
 * here is derived from the rows: the live handover for this listing (if any), the unread
 * counts, the filter counts, and the last time the counterpart said anything.
 */
class Threads
{
    /** The one live arrangement behind a conversation, or null. */
    public static function liveHandover(Conversation $conversation): ?Handover
    {
        return Handover::where('listing_id', $conversation->listing_id)
            ->whereIn('status', ['scheduled', 'in_progress'])
            ->orderBy('scheduled_at')
            ->first();
    }

    /** Counts for the three filter tabs, counted rather than typed. */
    public static function counts(Collection $conversations): array
    {
        return [
            'all' => $conversations->count(),
            'live' => $conversations->where('status', 'handover_live')->count(),
            'completed' => $conversations->where('status', 'completed')->count(),
        ];
    }

    /**
     * Who is waiting on whom: whose turn it is to reply, in Bangla, for the thread header.
     * Null when the last message is the viewer's own (nothing to chase).
     */
    public static function awaitingReply(Conversation $conversation, User $viewer): ?string
    {
        // `messages()` already orders ascending; reorder() is what makes "latest" mean latest.
        $last = $conversation->messages()->reorder()->orderByDesc('created_at')->orderByDesc('id')->first();

        if (! $last || $last->sender_id === $viewer->id) {
            return null;
        }

        $name = $last->sender_id === $conversation->giver_id
            ? $conversation->giver?->name
            : $conversation->recipient?->name;

        return ($name ?? 'সামনের জন').' উত্তরের অপেক্ষায়';
    }

    /** A message the member may still delete: their own, and only from the last few minutes. */
    public static function canDelete(Message $message, User $user): bool
    {
        return $message->sender_id === $user->id
            && $message->created_at?->gt(now()->subMinutes(15)) === true;
    }
}
