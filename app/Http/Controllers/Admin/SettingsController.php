<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminSetting;
use App\Models\Category;
use App\Support\UiStrings;
use App\Models\Ward;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Integrations (SMS/OTP, courier) and system settings (languages, general).
 * Credentials are stored in admin_settings and never echoed back in full.
 */
class SettingsController extends Controller
{
    public function sms(): View
    {
        return view('pages.admin.sms', [
            'settings' => [
                'provider' => AdminSetting::get('sms.provider', 'sslwireless'),
                'sender_id' => AdminSetting::get('sms.sender_id', 'HIBA-HUB'),
                'otp_length' => AdminSetting::get('sms.otp_length', 6),
                'otp_ttl' => AdminSetting::get('sms.otp_ttl', 5),
                'enabled' => (bool) AdminSetting::get('sms.enabled', true),
                'has_key' => filled(AdminSetting::get('sms.api_key')),
            ],
            'deliveryLog' => [
                ['ref' => 'OTP-9218', 'to' => '+880 17•• ••• 402', 'status' => 'delivered', 'at' => now()->subMinutes(4)],
                ['ref' => 'OTP-9211', 'to' => '+880 19•• ••• 118', 'status' => 'delivered', 'at' => now()->subMinutes(22)],
                ['ref' => 'OTP-9204', 'to' => '+880 16•• ••• 774', 'status' => 'failed', 'at' => now()->subHour()],
            ],
        ]);
    }

    public function saveSms(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'provider' => ['required', 'in:sslwireless,alpha_sms,bulksmsbd,twilio'],
            'sender_id' => ['required', 'string', 'max:24'],
            'otp_length' => ['required', 'integer', 'min:4', 'max:8'],
            'otp_ttl' => ['required', 'integer', 'min:1', 'max:30'],
            'api_key' => ['nullable', 'string', 'max:255'],
            'enabled' => ['nullable', 'boolean'],
        ]);

        AdminSetting::put('sms.provider', $data['provider']);
        AdminSetting::put('sms.sender_id', $data['sender_id']);
        AdminSetting::put('sms.otp_length', (int) $data['otp_length']);
        AdminSetting::put('sms.otp_ttl', (int) $data['otp_ttl']);
        AdminSetting::put('sms.enabled', $request->boolean('enabled'));

        if (filled($data['api_key'] ?? null)) {
            AdminSetting::put('sms.api_key', $data['api_key']);
        }

        return back()->with('status', 'SMS / OTP gateway settings saved.');
    }

    public function courier(): View
    {
        return view('pages.admin.courier', [
            'settings' => [
                'provider' => AdminSetting::get('courier.provider', 'steadfast'),
                'pickup_hub' => AdminSetting::get('courier.pickup_hub', 'Dhanmondi Safe Hub'),
                'auto_dispatch' => (bool) AdminSetting::get('courier.auto_dispatch', false),
                'has_key' => filled(AdminSetting::get('courier.api_key')),
            ],
            'hubs' => Ward::orderBy('name_en')->get(),
        ]);
    }

    public function saveCourier(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'provider' => ['required', 'in:steadfast,pathao,redx,paperfly'],
            'pickup_hub' => ['required', 'string', 'max:80'],
            'api_key' => ['nullable', 'string', 'max:255'],
            'auto_dispatch' => ['nullable', 'boolean'],
        ]);

        AdminSetting::put('courier.provider', $data['provider']);
        AdminSetting::put('courier.pickup_hub', $data['pickup_hub']);
        AdminSetting::put('courier.auto_dispatch', $request->boolean('auto_dispatch'));

        if (filled($data['api_key'] ?? null)) {
            AdminSetting::put('courier.api_key', $data['api_key']);
        }

        return back()->with('status', 'Courier API settings saved.');
    }

    public function languages(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $place = $request->query('place');
        $place = in_array($place, UiStrings::places(), true) ? $place : null;

        return view('pages.admin.languages', [
            'default' => AdminSetting::get('locale.default', 'en'),
            'secondary' => AdminSetting::get('locale.secondary', 'bn'),
            'show_hints' => (bool) AdminSetting::get('locale.show_bilingual_hints', true),
            'categories' => Category::orderBy('position')->get(),
            // ধাপ O — the interface strings the steward may reword, filtered by search/place.
            'rows' => UiStrings::rows($search, $place),
            'places' => UiStrings::places(),
            'coverage' => UiStrings::coverage(),
            'search' => $search,
            'place' => $place,
        ]);
    }

    /**
     * ধাপ O — save reworded interface strings.
     *
     * One form for the whole filtered list: an empty box puts the shipped wording back, and a
     * box that still holds the shipped wording stores nothing, so "edited" means edited.
     */
    public function saveStrings(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'strings' => ['nullable', 'array'],
            'strings.*.en' => ['nullable', 'string', 'max:300'],
            'strings.*.bn' => ['nullable', 'string', 'max:300'],
        ]);

        $changed = UiStrings::save($data['strings'] ?? [], $request->user()?->name);

        // The whole request is answered from this catalogue — drop any rendered copies in this
        // response path, and the remember-forever cache the settings layer keeps.
        cache()->forget('admin.setting.'.UiStrings::SETTING);

        return back()->with('status', $changed === 0
            ? 'No wording changed.'
            : $changed.' label'.($changed === 1 ? '' : 's').' updated. Every screen picks it up on the next page load.');
    }

    /** ধাপ O — put one label, or every label, back to the shipped wording. */
    public function resetStrings(Request $request): RedirectResponse
    {
        $key = $request->input('key');

        if ($key !== null && ! array_key_exists($key, UiStrings::CATALOGUE)) {
            abort(404);
        }

        UiStrings::reset($key);
        cache()->forget('admin.setting.'.UiStrings::SETTING);

        return back()->with('status', $key === null
            ? 'Every label is back to the shipped wording.'
            : 'That label is back to the shipped wording.');
    }

    public function saveLanguages(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'default' => ['required', 'in:en,bn'],
            'secondary' => ['required', 'in:en,bn', 'different:default'],
            'show_hints' => ['nullable', 'boolean'],
        ]);

        AdminSetting::put('locale.default', $data['default']);
        AdminSetting::put('locale.secondary', $data['secondary']);
        AdminSetting::put('locale.show_bilingual_hints', $request->boolean('show_hints'));

        return back()->with('status', 'Language settings saved.');
    }

    public function general(): View
    {
        return view('pages.admin.settings', [
            'settings' => [
                'platform_name' => AdminSetting::get('general.platform_name', 'Hiba'),
                'support_email' => AdminSetting::get('general.support_email', 'hello@hiba.org'),
                'hub_name' => AdminSetting::get('general.hub_name', 'Dhaka City'),
                'handover_ttl' => AdminSetting::get('general.handover_ttl', 48),
                'show_phone' => (bool) AdminSetting::get('general.show_phone', false),
                'maintenance' => (bool) AdminSetting::get('general.maintenance', false),
            ],
            'wards' => Ward::orderBy('name_en')->get(),
            // ধাপ B — everything the location tree does is decided here.
            'location' => [
                'default_division' => (int) AdminSetting::get('location.default_division', \App\Models\Location::level('division')->orderBy('position')->value('id')),
                'distance_unit' => (string) AdminSetting::get('location.distance_unit', 'km'),
                'show_distance_public' => (bool) AdminSetting::get('location.show_distance_public', true),
                'detect_default' => (string) AdminSetting::get('location.detect_default', 'auto'),
            ],
            'divisions' => \App\Models\Location::level('division')->orderBy('position')->get(),
            // ধাপ C — the handover rules, all of them steward-controlled.
            'handover' => \App\Support\HandoverPolicy::all(),
            // ধাপ F — the request-limit card reads the same resolver the screens use, so what
            // the steward sees is exactly what a member is subject to.
            'requestLimit' => \App\Support\RequestLimit::all(),
            'handoverMethods' => \App\Support\HandoverPolicy::METHODS,
        ]);
    }

    public function saveGeneral(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'platform_name' => ['required', 'string', 'max:40'],
            'support_email' => ['required', 'email', 'max:120'],
            'hub_name' => ['required', 'string', 'max:60'],
            'handover_ttl' => ['required', 'integer', 'min:1', 'max:168'],
        ]);

        foreach ($data as $key => $value) {
            AdminSetting::put('general.'.$key, $value);
        }

        AdminSetting::put('general.show_phone', $request->boolean('show_phone'));
        AdminSetting::put('general.maintenance', $request->boolean('maintenance'));

        // ধাপ B — the location block on the same form.
        $location = $request->validate([
            'default_division' => ['nullable', 'exists:locations,id'],
            'distance_unit' => ['nullable', 'in:km,mi'],
            'detect_default' => ['nullable', 'in:auto,manual'],
        ]);

        AdminSetting::put('location.default_division', $location['default_division'] ?? null);
        AdminSetting::put('location.distance_unit', $location['distance_unit'] ?? 'km');
        AdminSetting::put('location.detect_default', $location['detect_default'] ?? 'auto');
        AdminSetting::put('location.show_distance_public', $request->boolean('show_distance_public'));
        \App\Support\Locations::forget();

        // ধাপ C — the Handover policy block on the same form. Methods are stored as the list
        // the steward ticked; the rest as the numbers it typed, with the defaults as guards.
        $handover = $request->validate([
            'methods' => ['nullable', 'array'],
            'methods.*' => ['string', \Illuminate\Validation\Rule::in(array_keys(\App\Support\HandoverPolicy::METHODS))],
            'default_method' => ['nullable', \Illuminate\Validation\Rule::in(array_keys(\App\Support\HandoverPolicy::METHODS))],
            'min_notice_hours' => ['nullable', 'integer', 'min:0', 'max:168'],
            'max_days_ahead' => ['nullable', 'integer', 'min:1', 'max:365'],
            'slot_minutes' => ['nullable', 'integer', 'min:5', 'max:240'],
            'expiry_days' => ['nullable', 'integer', 'min:1', 'max:365'],
            'max_reschedules' => ['nullable', 'integer', 'min:0', 'max:20'],
        ]);

        // An empty tick list would leave the donor with no way to hand anything over, so at
        // least one method always survives — the default one, if nothing else is ticked.
        $chosen = array_values(array_intersect(
            array_keys(\App\Support\HandoverPolicy::METHODS),
            (array) ($handover['methods'] ?? [])
        ));
        if ($chosen === []) {
            $chosen = ['hub'];
        }

        AdminSetting::put('handover.methods', $chosen);
        AdminSetting::put('handover.default_method', in_array($handover['default_method'] ?? null, $chosen, true)
            ? $handover['default_method']
            : $chosen[0]);
        AdminSetting::put('handover.min_notice_hours', (int) ($handover['min_notice_hours'] ?? 2));
        AdminSetting::put('handover.max_days_ahead', (int) ($handover['max_days_ahead'] ?? 14));
        AdminSetting::put('handover.slot_minutes', (int) ($handover['slot_minutes'] ?? 30));
        AdminSetting::put('handover.expiry_days', (int) ($handover['expiry_days'] ?? 7));
        AdminSetting::put('handover.max_reschedules', (int) ($handover['max_reschedules'] ?? 3));
        AdminSetting::put('handover.date_required', $request->boolean('date_required'));
        AdminSetting::put('handover.reschedule_allowed', $request->boolean('reschedule_allowed'));

        // ---------------------------------------------------------- ধাপ F — request limits
        $limits = $request->validate([
            'limit_enabled' => ['nullable'],
            'limit_mode' => ['nullable', 'in:daily,dates,both'],
            'daily_max' => ['nullable', 'integer', 'min:0', 'max:99'],
            'count_status' => ['nullable', 'in:pending_approved,pending,active'],
            'given_ratio' => ['nullable', 'integer', 'min:1', 'max:20'],
            'block_while_handover_open' => ['nullable'],
            'give_to_get' => ['nullable'],
            'date_limits' => ['nullable', 'array'],
            'date_limits.*.date' => ['nullable', 'date'],
            'date_limits.*.max' => ['nullable', 'integer', 'min:0', 'max:99'],
            'window_limits' => ['nullable', 'array'],
            'window_limits.*.from' => ['nullable', 'date'],
            'window_limits.*.to' => ['nullable', 'date'],
            'window_limits.*.max' => ['nullable', 'integer', 'min:0', 'max:99'],
            'weekday_limits' => ['nullable', 'array'],
            'weekday_limits.*' => ['nullable', 'integer', 'min:0', 'max:99'],
            'tier_limits' => ['nullable', 'array'],
            'tier_limits.*' => ['nullable', 'integer', 'min:0', 'max:99'],
        ]);

        AdminSetting::put('requests.limit_enabled', $request->boolean('limit_enabled'));
        AdminSetting::put('requests.mode', $limits['limit_mode'] ?? 'both');
        AdminSetting::put('requests.daily_max', (int) ($limits['daily_max'] ?? 2));
        AdminSetting::put('requests.count_status', $limits['count_status'] ?? 'pending_approved');
        AdminSetting::put('requests.given_ratio', max(1, (int) ($limits['given_ratio'] ?? 1)));
        AdminSetting::put('requests.block_while_handover_open', $request->boolean('block_while_handover_open'));
        AdminSetting::put('requests.give_to_get', $request->boolean('give_to_get'));

        // Exact dates: a blank date row disappears, the same date overwrites the old number.
        $dates = [];
        foreach ((array) $request->input('date_limits', []) as $row) {
            $date = trim((string) ($row['date'] ?? ''));
            $max = $row['max'] ?? null;
            if ($date === '' || $max === null || $max === '') {
                continue;
            }
            $dates[\Illuminate\Support\Carbon::parse($date)->toDateString()] = max(0, (int) $max);
        }
        AdminSetting::put('requests.date_limits', $dates);

        // Windows: both ends required and the order is fixed for the steward.
        $windows = [];
        foreach ((array) $request->input('window_limits', []) as $row) {
            $from = trim((string) ($row['from'] ?? ''));
            $to = trim((string) ($row['to'] ?? ''));
            $max = $row['max'] ?? null;
            if ($from === '' || $to === '' || $max === null || $max === '') {
                continue;
            }
            $fromDate = \Illuminate\Support\Carbon::parse($from)->toDateString();
            $toDate = \Illuminate\Support\Carbon::parse($to)->toDateString();
            if ($toDate < $fromDate) {
                [$fromDate, $toDate] = [$toDate, $fromDate];
            }
            $windows[] = ['from' => $fromDate, 'to' => $toDate, 'max' => max(0, (int) $max)];
        }
        AdminSetting::put('requests.window_limits', $windows);

        // Weekdays and tiers: an empty box means "no special rule", not zero.
        $weekdays = [];
        foreach ((array) $request->input('weekday_limits', []) as $day => $max) {
            if ($max === null || $max === '') {
                continue;
            }
            $weekdays[(int) $day] = max(0, (int) $max);
        }
        AdminSetting::put('requests.weekday_limits', $weekdays);

        $tiers = [];
        foreach ((array) $request->input('tier_limits', []) as $tier => $max) {
            if ($max === null || $max === '') {
                continue;
            }
            $tiers[(string) $tier] = max(0, (int) $max);
        }
        AdminSetting::put('requests.tier_limits', $tiers);

        return back()->with('status', 'General settings saved.');
    }
}
