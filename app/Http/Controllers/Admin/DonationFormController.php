<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminSetting;
use App\Support\DonationForm;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * ধাপ A6 — the "give an item" form, as a steward configures it.
 *
 * This screen does not build the form; it decides what the form asks. Every row here is a field a
 * member sees, with two switches: show it, and make it mandatory. The same class
 * (`App\Support\DonationForm`) is what the public form and the controller's validation both read,
 * so a switch turned here cannot mean one thing on the screen and another on the server.
 *
 * Two rows are not switchable off, and the page says so plainly instead of showing a disabled
 * checkbox and leaving the steward to wonder:
 *   · the four fields a listing cannot exist without (title, description, category, condition);
 *   · the civic pledge — a listing published without it is not a gift.
 */
class DonationFormController extends Controller
{
    public function edit(): View
    {
        return view('pages.admin.donation-form', [
            'fields' => DonationForm::FIELDS,
            'steps' => DonationForm::STEPS,
            'settings' => DonationForm::settings(),
            'structural' => DonationForm::STRUCTURAL,
            'photoMax' => DonationForm::PHOTO_MAX,
        ]);
    }

    public function save(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'fields' => ['nullable', 'array'],
            'fields.*.on' => ['nullable'],
            'fields.*.required' => ['nullable'],
            'photo_min' => ['nullable', 'integer', 'min:0', 'max:'.DonationForm::PHOTO_MAX],
            'steps_on' => ['nullable'],
            'draft_on' => ['nullable'],
        ]);

        $clean = ['fields' => []];

        foreach (DonationForm::FIELDS as $key => $meta) {
            $row = $validated['fields'][$key] ?? [];

            $on = (bool) ($row['on'] ?? false);

            // The structural fields cannot be switched off — see DonationForm::STRUCTURAL.
            if (in_array($key, DonationForm::STRUCTURAL, true)) {
                $on = true;
            }

            $clean['fields'][$key] = [
                'on' => $on,
                'required' => $on && (bool) ($row['required'] ?? false),
            ];
        }

        $clean['photo_min'] = (int) ($validated['photo_min'] ?? 0);
        $clean['steps_on'] = $request->boolean('steps_on');
        $clean['draft_on'] = $request->boolean('draft_on');

        AdminSetting::put('donation.form', $clean);

        return back()->with('status', 'উপহার দেওয়ার ফর্ম সংরক্ষণ হয়েছে — এখনই সদস্যরা এই রূপটাই দেখবেন।');
    }

    /** Back to the form the app shipped with. */
    public function reset(): RedirectResponse
    {
        AdminSetting::put('donation.form', DonationForm::defaults());

        return back()->with('status', 'ফর্মটি আগের মতো ফিরিয়ে আনা হয়েছে।');
    }
}
