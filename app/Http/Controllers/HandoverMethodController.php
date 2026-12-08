<?php

namespace App\Http\Controllers;

use App\Models\Handover;
use App\Support\HandoverPolicy;
use App\Support\Handovers;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * ধাপ A3 — the recipient chooses HOW they will receive the gift.
 *
 * The donor's plan screen used to force one method, which meant the donor had to guess what the
 * recipient could manage. The guess is what `handovers.method` recorded, and when it was wrong the
 * arrangement ran out of time and the gift went back on the list.
 *
 * Now the donor offers one or more and this screen belongs to the recipient alone. It is
 * deliberately a separate page rather than a dropdown on the pass screen: the choice decides the
 * meeting place, the courier line, and what the PIN screen prints at the door — it deserves to be
 * read, not skimmed.
 */
class HandoverMethodController extends Controller
{
    /** GET /handovers/{handover}/method — the recipient's choice. */
    public function choose(Request $request, Handover $handover): View|RedirectResponse
    {
        $handover->load(['listing.giver', 'donor', 'recipient', 'safeHub']);

        $this->authorizeParticipant($request, $handover);

        // Already settled, or the offer was a single method: nothing to ask. Sending them back to
        // the pass is kinder than an empty screen with one disabled option on it.
        if ($handover->hasChosenMethod() || count($handover->offers()) < 2) {
            return redirect()
                ->route('handovers.pin', $handover)
                ->with('status', $handover->hasChosenMethod()
                    ? 'মাধ্যম আগেই বেছে নেওয়া হয়েছে — '.$handover->methodLabel().'।'
                    : 'দাতা একটি মাধ্যমই দিয়েছেন, তাই বাছাইয়ের কিছু নেই।');
        }

        return view('pages.handovers.method', [
            'handover' => $handover,
            'offers' => $handover->offerSummary(),
            'policy' => HandoverPolicy::all(),
            // What each offer will look like once chosen, so the choice is informed rather than
            // a word on a card: the hub's own name, the meeting note, the courier line.
            'hub' => $handover->safeHub ?: Handovers::suggestedHub($handover->listing),
        ]);
    }

    /** POST /handovers/{handover}/method — settle it. */
    public function store(Request $request, Handover $handover): RedirectResponse
    {
        $this->authorizeParticipant($request, $handover);

        // The recipient answers for themselves. A donor or a mediator may look, never answer.
        abort_unless(
            $handover->recipientCanChoose($request->user()->id),
            403,
            'Only the recipient can choose how the gift is received.'
        );

        $validated = $request->validate([
            'method' => ['required', 'string'],
        ]);

        $chosen = $handover->chooseMethod($validated['method']);

        if ($chosen === null) {
            // Named as a rule, not as a silent no-op: the offer list is the authority, and a
            // crafted request must not be able to pick a method the donor never offered.
            return back()->withErrors([
                'method' => 'এই মাধ্যমটি দাতা প্রস্তাব করেননি — তালিকা থেকে একটি বেছে নিন।',
            ]);
        }

        // Both sides are told, because both sides' plans change: the donor may need to bring the
        // item to the hub, and the recipient needs to know where to be.
        Handovers::notify($handover->fresh(), 'method_chosen');

        return redirect()
            ->route('handovers.pin', $handover)
            ->with('status', 'ধন্যবাদ — '.$handover->fresh()->methodLabel().' বেছে নেওয়া হয়েছে। দুই পক্ষকে জানানো হয়েছে।');
    }

    /**
     * Only the two people in this arrangement, or a steward/mediator who is already assigned to
     * it. Same rule the PIN screen uses, kept identical rather than re-invented.
     */
    protected function authorizeParticipant(Request $request, Handover $handover): void
    {
        $user = $request->user();
        abort_unless($user, 403);

        $allowed = in_array($user->id, [$handover->donor_id, $handover->recipient_id], true)
            || ($handover->mediator_id && $user->id === $handover->mediator_id)
            || ($user->role ?? null) === 'admin';

        abort_unless($allowed, 403, 'This handover does not involve you.');
    }
}
