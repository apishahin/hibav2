@extends('layouts.admin')

@section('title', 'SMS / OTP Gateways · Hiba')

@section('content')

{{-- Phone layout — SMS / OTP companion to the steward settings batch --}}
@include('pages.admin.partials.sms-mobile')

<div class="hidden lg:block w-full">

    <x-admin.page-header
        :trail="['Integrations', 'SMS/OTP Gateways']"
        title="SMS / OTP Gateways"
        bn="এসএমএস ও ওটিপি গেটওয়ে"
        description="The SMS gateway that delivers Safe Handover OTP codes and login PINs. Saving a new API key replaces the stored one; existing keys are never displayed back.">
    </x-admin.page-header>

    <div class="grid grid-cols-1 xl:grid-cols-12 gap-space-xl items-start">

        <form method="POST" action="{{ route('admin.sms.save') }}" class="xl:col-span-7 rounded-xl bg-surface-container-lowest p-space-lg shadow-sm">
            @csrf

            <div class="flex items-center gap-space-sm mb-space-md">
                <span class="w-10 h-10 rounded-xl bg-primary-fixed text-primary flex items-center justify-center">
                    <span class="material-symbols-outlined">sms</span>
                </span>
                <div>
                    <h2 class="font-title-md text-title-md text-on-surface">Gateway Configuration</h2>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">Applied to every OTP sent after saving.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
                <label class="block">
                    <span class="font-label-md text-label-md text-on-surface-variant">Provider</span>
                    <select name="provider" class="mt-1 w-full h-11 px-3 bg-surface-container-low rounded-lg font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/20">
                        @foreach(['sslwireless' => 'SSL Wireless', 'alpha_sms' => 'Alpha SMS', 'bulksmsbd' => 'BulkSMS BD', 'twilio' => 'Twilio'] as $value => $label)
                            <option value="{{ $value }}" @selected($settings['provider'] === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>

                <label class="block">
                    <span class="font-label-md text-label-md text-on-surface-variant">Sender ID / Mask</span>
                    <input name="sender_id" value="{{ $settings['sender_id'] }}" maxlength="24"
                           class="mt-1 w-full h-11 px-3 bg-surface-container-low rounded-lg font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/20"/>
                </label>

                <label class="block">
                    <span class="font-label-md text-label-md text-on-surface-variant">OTP length</span>
                    <input type="number" name="otp_length" value="{{ $settings['otp_length'] }}" min="4" max="8"
                           class="mt-1 w-full h-11 px-3 bg-surface-container-low rounded-lg font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/20"/>
                </label>

                <label class="block">
                    <span class="font-label-md text-label-md text-on-surface-variant">OTP validity (minutes)</span>
                    <input type="number" name="otp_ttl" value="{{ $settings['otp_ttl'] }}" min="1" max="30"
                           class="mt-1 w-full h-11 px-3 bg-surface-container-low rounded-lg font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/20"/>
                </label>

                <label class="block sm:col-span-2">
                    <span class="font-label-md text-label-md text-on-surface-variant">
                        API key {{ $settings['has_key'] ? '(a key is stored — leave blank to keep it)' : '' }}
                    </span>
                    <input type="password" name="api_key" placeholder="{{ $settings['has_key'] ? '••••••••••••••••' : 'Paste the provider API key' }}"
                           class="mt-1 w-full h-11 px-3 bg-surface-container-low rounded-lg font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/20"/>
                </label>
            </div>

            <label class="flex items-center gap-space-sm mt-space-md cursor-pointer">
                <input type="checkbox" name="enabled" value="1" @checked($settings['enabled'])
                       class="w-4 h-4 rounded border-outline text-primary focus:ring-primary/20"/>
                <span class="font-body-sm text-body-sm text-on-surface">Send OTP codes through this gateway</span>
            </label>

            <button class="mt-space-lg inline-flex items-center gap-2 px-space-lg py-2.5 rounded-lg bg-primary hover:bg-primary-container text-on-primary font-label-lg text-label-lg shadow-sm transition-all">
                <span class="material-symbols-outlined text-[18px]">check_circle</span>
                Save Gateway Settings
            </button>
        </form>

        <div class="xl:col-span-5 rounded-xl bg-surface-container-lowest p-space-lg shadow-sm">
            <h2 class="font-title-md text-title-md text-on-surface mb-1">Recent Deliveries</h2>
            <p class="font-body-sm text-body-sm text-on-surface-variant mb-space-md">Last OTP attempts. Numbers are masked at the proxy layer.</p>

            <div class="space-y-1">
                @foreach($deliveryLog as $entry)
                    <div class="flex items-center justify-between gap-space-sm py-2 border-b border-outline-variant/30 last:border-0">
                        <div class="min-w-0">
                            <p class="font-label-lg text-label-lg text-on-surface">{{ $entry['ref'] }}</p>
                            <p class="font-label-sm text-label-sm text-on-surface-variant truncate">{{ $entry['to'] }} · {{ $entry['at']->diffForHumans() }}</p>
                        </div>
                        <span class="shrink-0 px-2 py-0.5 rounded-full font-label-sm text-label-sm
                            {{ $entry['status'] === 'delivered' ? 'bg-primary-fixed text-on-primary-fixed' : 'bg-error-container text-on-error-container' }}">
                            {{ ucfirst($entry['status']) }}
                        </span>
                    </div>
                @endforeach
            </div>

            <div class="mt-space-md rounded-lg bg-secondary-fixed/40 px-space-sm py-2 flex items-start gap-2">
                <span class="material-symbols-outlined text-[16px] text-on-secondary-fixed mt-0.5">info</span>
                <p class="font-bilingual-hint text-bilingual-hint text-on-secondary-fixed">
                    This build stores gateway credentials locally. Connect a live provider before production traffic.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
