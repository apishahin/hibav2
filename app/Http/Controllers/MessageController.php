<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Handover;
use App\Models\Message;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $conversations = Conversation::with(['listing', 'giver', 'recipient'])
            ->forUser($user)
            ->orderByDesc('last_message_at')
            ->get();

        return $this->render($request, $conversations->first(), $conversations);
    }

    public function show(Request $request, Conversation $conversation): View
    {
        $user = $request->user();
        abort_unless($conversation->involves($user), 403);

        // Opening the thread clears the unread counter for this side.
        $column = $user->id === $conversation->giver_id ? 'unread_giver' : 'unread_recipient';
        $conversation->update([$column => 0]);

        $conversations = Conversation::with(['listing', 'giver', 'recipient'])
            ->forUser($user)
            ->orderByDesc('last_message_at')
            ->get();

        return $this->render($request, $conversation->fresh(), $conversations);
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
            'body' => $validated['body'],
        ]);

        $counterpartColumn = $user->id === $conversation->giver_id ? 'unread_recipient' : 'unread_giver';

        $conversation->update([
            'snippet' => mb_substr($validated['body'], 0, 60),
            'last_message_at' => now(),
            $counterpartColumn => $conversation->{$counterpartColumn} + 1,
        ]);

        return redirect()
            ->route('messages.show', $conversation)
            ->with('status', 'বার্তা পাঠানো হয়েছে।');
    }

    private function render(Request $request, ?Conversation $active, $conversations): View
    {
        $user = $request->user();

        return view('pages.messages.index', [
            'user' => $user,
            'conversations' => $conversations,
            'active' => $active,
            'other' => $active?->counterpartFor($user),
            'messages' => $active ? $active->messages()->with('sender')->get() : collect(),
            'handover' => $active
                ? Handover::where('listing_id', $active->listing_id)
                    ->where('status', 'scheduled')
                    ->first()
                : null,
        ]);
    }
}
