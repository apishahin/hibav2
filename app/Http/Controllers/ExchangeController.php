<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Handover;
use App\Models\Message;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * Live coordination & handover confirmation after a gift is claimed
 * (design: uploads/code-2.html · archived as live_coordination_handover_confirmation_hiba).
 *
 * The screen the donor and the claimant both land on once a claim is accepted:
 * the exchange summary, the P2P thread with the on-duty mediator in it, the
 * agreed slot with a live countdown, the hub's safety amenities, and the
 * two-sided handover pass. Desktop runs the design's 12-column split; mobile
 * puts the conversation first and stacks the schedule and pass underneath.
 */
class ExchangeController extends Controller
{
    public function show(Request $request, Handover $handover): View
    {
        $user = $request->user();

        // Opening the route cold (/handovers/1/exchange) should land a neighbour on
        // their own exchange rather than a 403 wall.
        if (! $this->involves($handover, $user)) {
            $own = Handover::query()
                ->where(fn ($q) => $q->where('donor_id', $user->id)
                    ->orWhere('recipient_id', $user->id)
                    ->orWhere('mediator_id', $user->id))
                ->whereNotNull('listing_id')
                ->orderByRaw('scheduled_at IS NULL, scheduled_at DESC')
                ->first();

            if (! $own) {
                abort(403, 'This exchange belongs to other neighbours.');
            }

            $handover = $own;
        }

        $handover->load(['listing.giver', 'donor', 'recipient', 'mediator', 'safeHub.ward']);

        $conversation = $this->conversationFor($handover);

        $messages = $conversation
            ? $conversation->messages()->with('sender')->get()
            : collect();

        $hub = $handover->safeHub;
        // ধাপ E: an unrecorded spot is "—" here, never a borrowed "#4".
        $spot = $handover->micro_spot_decal
            ? '#'.ltrim(ltrim($handover->micro_spot_decal, '#'), '0')
            : '—';

        $pin = (string) $handover->verification_pin;
        $isDonor = $user->id === $handover->donor_id;

        // The two-sided pass: a donor presents the PIN at the hub, so only the
        // donor's own copy prints the digits.
        $visiblePin = $isDonor || $handover->status === 'verified' ? $pin : null;

        return view('pages.handovers.exchange', [
            'handover' => $handover,
            'listing' => $handover->listing,
            'conversation' => $conversation,
            'messages' => $messages,
            'hub' => $hub,
            'spot' => $spot,
            'ward' => $hub?->ward,
            'wishId' => '#WSH-'.str_pad((string) $handover->listing_id, 4, '0', STR_PAD_LEFT),
            'passId' => $pin ? substr($pin, 0, 3).'-'.substr($pin, 3) : '—',
            'visiblePin' => $visiblePin,
            'countdown' => $this->countdown($handover),
            'isDonor' => $isDonor,
            'isRecipient' => $user->id === $handover->recipient_id,
            'isMediator' => $user->id === $handover->mediator_id,
            'roleLabel' => $user->id === $handover->donor_id ? 'Donor'
                : ($user->id === $handover->mediator_id ? 'Mediator' : 'Recipient'),
            'tab' => $request->query('tab') === 'pass' ? 'pass' : 'chat',
        ]);
    }

    private function involves(Handover $handover, User $user): bool
    {
        return in_array($user->id, [$handover->donor_id, $handover->recipient_id, $handover->mediator_id], true);
    }

    /** The composer: same thread as /messages, but the sender stays on the pass. */
    public function postMessage(Request $request, Handover $handover): RedirectResponse
    {
        $user = $request->user();

        abort_unless($this->involves($handover, $user), 403);

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:1000'],
        ]);

        $conversation = $this->conversationFor($handover);

        if (! $conversation) {
            return redirect()->route('handovers.exchange', $handover);
        }

        $this->post($conversation, $user, $validated['body']);

        return redirect()->route('handovers.exchange', [
            'handover' => $handover,
            'tab' => $request->input('tab') === 'pass' ? 'pass' : null,
        ]);
    }

    /** Quick replies from the composer dock, posted as normal messages. */
    public function quickReply(Request $request, Handover $handover): RedirectResponse
    {
        $user = $request->user();

        abort_unless($this->involves($handover, $user), 403);

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:1000'],
        ]);

        $conversation = $this->conversationFor($handover);

        if (! $conversation) {
            return back()->withErrors(['body' => 'এই হস্তান্তরের জন্য কোনো কথপোকথন পাওয়া যায়নি।']);
        }

        $this->post($conversation, $user, $validated['body']);

        return redirect()->route('handovers.exchange', $handover);
    }

    /**
     * The thread between the donor and the claimant for this listing. Created
     * on first visit so the mediator's introduction has somewhere to live.
     */
    private function conversationFor(Handover $handover): ?Conversation
    {
        if (! $handover->listing_id || ! $handover->recipient_id) {
            return null;
        }

        // Match on the actual pair, not just the listing: an earlier visitor
        // may already have opened a thread for this gift.
        $conversation = Conversation::firstOrCreate(
            [
                'listing_id' => $handover->listing_id,
                'giver_id' => $handover->donor_id,
                'recipient_id' => $handover->recipient_id,
            ],
            [
                'status' => 'active',
                'status_label' => 'Match complete & wish accepted',
                'snippet' => 'Handover being arranged at the safe hub.',
                'meetup_label' => $handover->safeHub?->name_en,
                'meetup_detail' => $handover->safeHub?->address,
                'meetup_at' => $handover->scheduled_at,
                'last_message_at' => now(),
            ]
        );

        // Keep the meetup card in step with the pass, without touching the chat.
        $conversation->fill([
            'mediator_id' => $handover->mediator_id,
            'meetup_label' => $handover->safeHub?->name_en,
            'meetup_detail' => $handover->safeHub?->address,
            'meetup_at' => $handover->scheduled_at,
        ])->save();

        return $conversation;
    }

    private function post(Conversation $conversation, User $user, string $body): void
    {
        Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => $user->id,
            'body' => $body,
        ]);

        $counterpartColumn = $user->id === $conversation->giver_id ? 'unread_recipient' : 'unread_giver';

        $conversation->update([
            'snippet' => mb_substr($body, 0, 60),
            'last_message_at' => now(),
            $counterpartColumn => $conversation->{$counterpartColumn} + 1,
        ]);
    }

    /**
     * "1 hr 20 min to go" — the card re-renders every minute from the server
     * value, and the page keeps it counting down in the browser.
     */
    private function countdown(Handover $handover): array
    {
        if (! $handover->scheduled_at) {
            return ['label' => 'Not scheduled', 'minutes' => null, 'at' => null];
        }

        $minutes = (int) now()->diffInMinutes($handover->scheduled_at, false);

        if ($minutes < 0) {
            return ['label' => 'Slot passed', 'minutes' => $minutes, 'at' => $handover->scheduled_at->toIso8601String()];
        }

        $hours = intdiv($minutes, 60);
        $rest = $minutes % 60;

        $label = trim(($hours > 0 ? $hours.' hr ' : '').($rest > 0 ? $rest.' min' : '')) ?: 'Any minute now';

        return ['label' => $label, 'minutes' => $minutes, 'at' => $handover->scheduled_at->toIso8601String()];
    }
}
