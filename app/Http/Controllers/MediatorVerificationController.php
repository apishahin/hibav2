<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Contracts\View\View;

/**
 * Public mediator registry lookup — what the QR on the mediator pass points at:
 * "Scan to instantly authenticate active mediator authority on Hiba public
 * registry without login."
 *
 * Deliberately exposes nothing private: no phone, no email, no address, no
 * counters. A neighbour standing at a safe hub only needs to know that the
 * person in front of them really is an Hiba mediator for that ward, and which
 * hubs they are authorised at.
 */
class MediatorVerificationController extends Controller
{
    public function show(string $license): View
    {
        $mediator = User::query()
            ->where('mediator_license_id', $license)
            ->with(['ward.safeHubs'])
            ->first();

        return view('pages.honors.verify', [
            'license' => $license,
            'mediator' => $mediator,
            'isActive' => $mediator
                ? (bool) $mediator->is_active_mediator
                : false,
        ]);
    }
}
