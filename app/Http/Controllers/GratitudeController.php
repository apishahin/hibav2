<?php

namespace App\Http\Controllers;

use App\Models\GratitudeNote;
use App\Models\Handover;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Gratitude notes are written by the people who actually finished a handover.
 *
 * The stories wall is a list of these rows — nothing else. A note can only be
 * created from a verified handover, only by one of its two participants, and
 * only once; editing is not offered because the wall is a record, not a diary.
 */
class GratitudeController extends Controller
{
    public function store(Request $request, Handover $handover): RedirectResponse
    {
        $user = $request->user();

        abort_unless(
            in_array($user->id, [$handover->donor_id, $handover->recipient_id], true),
            403,
            'এই হস্তান্তরের অংশ নয় এমন কেউ কৃতজ্ঞতা লিখতে পারেন না।'
        );

        abort_unless(
            in_array($handover->status, ['verified', 'completed'], true),
            403,
            'হস্তান্তর সম্পন্ন হওয়ার আগে কৃতজ্ঞতা লেখা যায় না।'
        );

        if (GratitudeNote::where('handover_id', $handover->id)->where('author_id', $user->id)->exists()) {
            return redirect()
                ->route('handovers.success', $handover)
                ->with('status', 'আপনি ইতিমধ্যে এই হস্তান্তরের কৃতজ্ঞতা লিখেছেন।');
        }

        $validated = $request->validate([
            'note_text' => ['required', 'string', 'min:8', 'max:600'],
            'kindness_token' => ['nullable', 'string', 'in:garland,tea,sprout'],
            'is_public' => ['nullable', 'boolean'],
        ]);

        // The counterpart of whoever is writing gets the credit line.
        $recipientId = $user->id === $handover->donor_id ? $handover->recipient_id : $handover->donor_id;

        GratitudeNote::create([
            'handover_id' => $handover->id,
            'author_id' => $user->id,
            'recipient_id' => $recipientId,
            'note_text' => $validated['note_text'],
            'kindness_token' => $validated['kindness_token'] ?? 'sprout',
            'is_public' => (bool) ($validated['is_public'] ?? true),
        ]);

        // Keep the public dua counter on the listing honest.
        $handover->listing?->increment('duas_count');

        return redirect()
            ->route('handovers.success', $handover)
            ->with('status', 'কৃতজ্ঞতা প্রকাশিত হয়েছে। ধন্যবাদ!');
    }
}
