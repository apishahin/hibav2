<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use App\Support\Threads;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $conversations = $this->sidebars($request);

        // No thread id in the URL: open the newest one, which is what a member expects when
        // they tap "Messages" rather than a specific neighbour. `?lean=1` keeps the phone
        // layout on the list only, so the thread gets the whole screen width.
        $active = $request->boolean('lean') ? null : $conversations->first();

        return $this->render($request, $active, $conversations);
    }

    public function show(Request $request, Conversation $conversation): View
    {
        $user = $request->user();
        abort_unless($conversation->involves($user), 403);

        // Opening the thread clears the unread counter for this side, and marks the messages
        // the other side sent as read — the badge and the row agree after a reload.
        $column = $user->id === $conversation->giver_id ? 'unread_giver' : 'unread_recipient';
        $conversation->update([$column => 0]);

        Message::where('conversation_id', $conversation->id)
            ->where('sender_id', '!=', $user->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return $this->render($request, $conversation->fresh(), $this->sidebars($request));
    }

    public function store(Request $request, Conversation $conversation): RedirectResponse
    {
        $user = $request->user();
        abort_unless($conversation->involves($user), 403);

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:1000'],
        ]);

        Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => $user->id,
            'body' => trim($validated['body']),
        ]);

        $counterpartColumn = $user->id === $conversation->giver_id ? 'unread_recipient' : 'unread_giver';

        $conversation->update([
            'snippet' => mb_substr(trim($validated['body']), 0, 60),
            'last_message_at' => now(),
            $counterpartColumn => $conversation->{$counterpartColumn} + 1,
        ]);

        return redirect()
            ->route('messages.show', $conversation)
            ->with('status', 'বার্তা পাঠানো হয়েছে।');
    }

    /**
     * Undo a message that was sent by mistake. Only the author, and only while it is fresh —
     * a thread that can be rewritten a week later is not a record of anything.
     */
    public function destroy(Request $request, Conversation $conversation, Message $message): RedirectResponse
    {
        $user = $request->user();
        abort_unless($conversation->involves($user), 403);
        abort_unless($message->conversation_id === $conversation->id, 404);

        abort_unless(
            Threads::canDelete($message, $user),
            403,
            'শুধু নিজের পাঠানো বার্তা, পাঠানোর ১৫ মিনিটের মধ্যে মুছতে পারবেন।',
        );

        $message->delete();

        // Keep the list snippet honest: it now quotes whatever really is last in the thread.
        $last = $conversation->messages()->latest('id')->first();

        $conversation->update([
            'snippet' => $last ? mb_substr($last->body, 0, 60) : null,
            'last_message_at' => $last?->created_at ?? $conversation->created_at,
        ]);

        return redirect()
            ->route('messages.show', $conversation)
            ->with('status', 'বার্তাটি মুছে ফেলা হয়েছে।');
    }

    /** The list column plus the counts the tabs print, so the view computes nothing. */
    private function sidebars(Request $request)
    {
        return Conversation::with(['listing', 'giver', 'recipient'])
            ->forUser($request->user())
            ->orderByDesc('last_message_at')
            ->get();
    }

    private function render(Request $request, ?Conversation $active, $conversations): View
    {
        $user = $request->user();

        return view('pages.messages.index', [
            'user' => $user,
            'conversations' => $conversations,
            'counts' => Threads::counts($conversations),
            'active' => $active,
            'other' => $active?->counterpartFor($user),
            'messages' => $active ? $active->messages()->with('sender')->get() : collect(),
            'handover' => $active ? Threads::liveHandover($active) : null,
            'meetup' => $this->meetup($active),
            'awaiting' => $active ? Threads::awaitingReply($active, $user) : null,
        ]);
    }

    /**
     * The meeting point as the rows know it: the handover's own hub when there is one,
     * otherwise the conversation's saved label. Never a made-up landmark.
     */
    private function meetup(?Conversation $active): ?array
    {
        if (! $active) {
            return null;
        }

        $hub = Threads::liveHandover($active)?->safeHub;

        $label = $hub?->name_en ?? $active->meetup_label;
        $detail = $hub?->address ?? $active->meetup_detail;

        if (! $label && ! $detail) {
            return null;
        }

        return [
            'label' => $label,
            'detail' => $detail,
            'map' => $hub ? '/hubs/'.$hub->id : null,
            'at' => Threads::liveHandover($active)?->scheduled_at ?? $active->meetup_at,
        ];
    }
}
