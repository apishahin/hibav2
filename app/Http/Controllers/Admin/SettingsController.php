<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminSetting;
use App\Models\Category;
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

    public function languages(): View
    {
        return view('pages.admin.languages', [
            'default' => AdminSetting::get('locale.default', 'en'),
            'secondary' => AdminSetting::get('locale.secondary', 'bn'),
            'show_hints' => (bool) AdminSetting::get('locale.show_bilingual_hints', true),
            'categories' => Category::orderBy('position')->get(),
        ]);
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

        return back()->with('status', 'General settings saved.');
    }
}
