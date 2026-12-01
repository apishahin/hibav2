{{--
    PHONE — SMS / OTP gateways —
    the phone companion to steward_general_settings_phone_layout_admin_general_settings
    (the export pairs the two under System Settings, so the same tab strip is used).

    Provider card, OTP policy, the encrypted key block and the delivery log.
--}}
<x-admin.settings-tabs active="sms" />

<div class="lg:hidden flex flex-col gap-space-md">

    <div class="flex items-start justify-between gap-2">
        <div class="min-w-0">
            <h1 class="font-headline-sm text-headline-sm text-on-surface font-bold truncate">SMS / OTP gateways</h1>
            <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant truncate">এসএমএস ও ওয়ান-টাইম কোড</p>
        </div>
        <span class="shrink-0 inline-flex items-center gap-1 px-2.5 py-1 rounded-full font-label-sm text-label-sm {{ $settings['enabled'] ? 'bg-primary-fixed text-on-primary-fixed' : 'bg-surface-container text-on-surface-variant' }}">
            <span class="w-1.5 h-1.5 rounded-full {{ $settings['enabled'] ? 'bg-primary' : 'bg-outline' }}"></span>
            {{ $settings['enabled'] ? 'Gateway live' : 'Paused' }}
        </span>
    </div>

    <form method="POST" action="{{ route('admin.sms.save') }}" class="flex flex-col gap-space-md">
        @csrf
        <section class="flex flex-col gap-space-sm p-space-md rounded-2xl bg-surface-container-lowest shadow-sm">
            <label class="flex flex-col gap-1">
                <span class="font-label-md text-label-md text-on-surface font-semibold">Provider</span>
                <select name="provider" class="w-full h-11 px-3 bg-surface-container-low rounded-lg font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/20">
                    @foreach(['sslwireless' => 'SSL Wireless', 'bulksmsbd' => 'BulkSMS BD', 'twilio' => 'Twilio', 'whatsapp' => 'WhatsApp Cloud API'] as $value => $label)
                        <option value="{{ $value }}" @selected($settings['provider'] === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </label>

            <label class="flex flex-col gap-1">
                <span class="font-label-md text-label-md text-on-surface font-semibold">Sender ID</span>
                <input name="sender_id" maxlength="20" value="{{ $settings['sender_id'] }}"
                       class="w-full h-11 px-3 bg-surface-container-low rounded-lg font-mono text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/20"/>
            </label>

            <div class="grid grid-cols-2 gap-2">
                <label class="flex flex-col gap-1">
                    <span class="font-label-md text-label-md text-on-surface font-semibold">OTP length</span>
                    <input type="number" name="otp_length" min="4" max="8" value="{{ $settings['otp_length'] }}"
                           class="w-full h-11 px-3 bg-surface-container-low rounded-lg font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/20"/>
                </label>
                <label class="flex flex-col gap-1">
                    <span class="font-label-md text-label-md text-on-surface font-semibold">TTL (minutes)</span>
                    <input type="number" name="otp_ttl" min="1" max="60" value="{{ $settings['otp_ttl'] }}"
                           class="w-full h-11 px-3 bg-surface-container-low rounded-lg font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/20"/>
                </label>
            </div>

            <label class="flex items-center justify-between gap-2 py-1">
                <span class="font-label-md text-label-md text-on-surface">Gateway enabled</span>
                <input type="checkbox" name="enabled" value="1" @checked($settings['enabled']) class="w-5 h-5 accent-[color:var(--color-primary)]"/>
            </label>

            <label class="flex flex-col gap-1">
                <span class="font-label-md text-label-md text-on-surface font-semibold">API key</span>
                <input name="api_key" type="password" placeholder="•••• •••• ••••" maxlength="255" autocomplete="new-password"
                       class="w-full h-11 px-3 bg-surface-container-low rounded-lg font-mono text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/20"/>
                <span class="font-bilingual-hint text-[11px] text-on-surface-variant">
                    {{ $settings['has_key'] ? 'A key is stored encrypted — leave blank to keep it.' : 'No key stored yet.' }}
                </span>
            </label>

            <button type="submit" data-mobile-save="1" class="inline-flex items-center justify-center gap-2 px-space-md py-3 rounded-xl bg-primary text-on-primary font-label-lg text-label-lg">
                <span class="material-symbols-outlined text-[18px]">save</span> Save gateway
            </button>
        </section>
    </form>

    <section class="flex flex-col gap-2 p-space-md rounded-2xl bg-surface-container-lowest shadow-sm">
        <p class="font-title-sm text-title-sm text-on-surface font-bold">Recent deliveries</p>
        @foreach($deliveryLog as $row)
            <div class="flex items-center justify-between gap-2 py-1.5 border-b border-outline-variant/40 last:border-0">
                <div class="min-w-0">
                    <p class="font-mono text-[11px] text-on-surface-variant">{{ $row['ref'] }}</p>
                    <p class="font-label-md text-label-md text-on-surface truncate">{{ $row['to'] }}</p>
                </div>
                <div class="text-right shrink-0">
                    <span class="px-2 py-0.5 rounded-full font-label-sm text-label-sm {{ $row['status'] === 'delivered' ? 'bg-primary-fixed text-on-primary-fixed' : 'bg-error-container text-on-error-container' }}">
                        {{ ucfirst($row['status']) }}
                    </span>
                    <p class="font-bilingual-hint text-[11px] text-on-surface-variant">{{ $row['at']->diffForHumans(short: true) }}</p>
                </div>
            </div>
        @endforeach
    </section>
</div>
