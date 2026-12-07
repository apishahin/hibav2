<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Message;
use App\Support\Api\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * ধাপ N — the member's messages, read-only in this version.
 *
 * Sending from the app is deliberately not here yet: the web thread carries a mediator, a
 * handover plan and a read receipt that agree with each other, and a half-built send path would
 * let those disagree. The app shows the thread and says plainly that replies are written on the
 * website. Reading is safe, so reading is shipped.
 */
class MessageController extends Controller
{
    /** `GET /api/v1/conversations` — the thread list, newest first. */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        $rows = Conversation::with('listing')
            ->where(fn ($q) => $q->where('giver_id', $user->id)
                ->orWhere('recipient_id', $user->id)
                ->orWhere('mediator_id', $user->id))
            ->orderByDesc('last_message_at')
            ->paginate(15);

        return ApiResponse::paginated($rows, fn (Conversation $c) => [
            'id' => $c->id,
            'status' => $c->status,
            'status_label' => $c->status_label,
            'snippet' => $c->snippet,
            'meetup_label' => $c->meetup_label,
            'meetup_at' => $c->meetup_at?->toIso8601String(),
            'last_message_at' => $c->last_message_at?->toIso8601String(),
            'unread' => $c->unreadFor($user),
            'listing' => $c->listing ? GiftController::card($c->listing) : null,
            'role' => $c->giver_id === $user->id ? 'giver' : ($c->recipient_id === $user->id ? 'recipient' : 'mediator'),
        ]);
    }

    /** `GET /api/v1/conversations/{id}` — the messages, and the counter is cleared like the web does. */
    public function show(Request $request, int $id): JsonResponse
    {
        $user = $request->user();
        $conversation = Conversation::with('listing')->find($id);

        // A thread that is not yours does not exist — the same answer either way.
        if (! $conversation || ! $conversation->involves($user)) {
            return ApiResponse::fail('not_found', 'কথোপকথনটি পাওয়া যায়নি। / That conversation could not be found.', 404);
        }

        $column = $user->id === $conversation->giver_id ? 'unread_giver' : 'unread_recipient';
        $conversation->update([$column => 0]);

        Message::where('conversation_id', $conversation->id)
            ->where('sender_id', '!=', $user->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        $messages = Message::where('conversation_id', $conversation->id)
            ->orderBy('created_at')
            ->paginate(50);

        return ApiResponse::paginated($messages, fn (Message $m) => [
            'id' => $m->id,
            'body' => $m->body,
            'kind' => $m->kind,
            'mine' => $m->sender_id === $user->id,
            'read_at' => $m->read_at?->toIso8601String(),
            'sent_at' => $m->created_at?->toIso8601String(),
        ], [
            'conversation' => [
                'id' => $conversation->id,
                'status' => $conversation->status,
                'listing' => $conversation->listing ? GiftController::card($conversation->listing) : null,
                'can_reply' => false,
                'reply_hint' => 'উত্তর দিতে ওয়েবসাইটের কথোপকথন খুলুন। / Open this thread on the website to reply.',
            ],
        ]);
    }
}
