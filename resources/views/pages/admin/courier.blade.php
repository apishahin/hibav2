@extends('layouts.admin')

@section('title', 'Courier APIs · Hiba')

@section('content')

{{-- Phone layout — steward_courier_apis_with_rotate_key_sheet_phone_layout_admin_courier_apis --}}
@include('pages.admin.partials.courier-mobile')

<div class="hidden lg:block w-full">

    <x-admin.page-header
        :trail="['Integrations', 'Courier APIs']"
        title="Courier APIs"
        bn="কুরিয়ার এপিআই"
        description="Used when an item moves between Safe Hubs or is delivered to a member who cannot travel. Dispatch stays manual unless auto-dispatch is enabled.">
    </x-admin.page-header>

    <form method="POST" action="{{ route('admin.courier.save') }}" class="grid grid-cols-1 xl:grid-cols-12 gap-space-xl items-start">
        @csrf

        <div class="xl:col-span-7 rounded-xl bg-surface-container-lowest p-space-lg shadow-sm">
            <div class="flex items-center gap-space-sm mb-space-md">
                <span class="w-10 h-10 rounded-xl bg-primary-fixed text-primary flex items-center justify-center">
                    <span class="material-symbols-outlined">local_shipping</span>
                </span>
                <div>
                    <h2 class="font-title-md text-title-md text-on-surface">Dispatch Configuration</h2>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">Pickup defaults for every outbound parcel.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
                <label class="block">
                    <span class="font-label-md text-label-md text-on-surface-variant">Courier partner</span>
                    <select name="provider" class="mt-1 w-full h-11 px-3 bg-surface-container-low rounded-lg font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/20">
                        @foreach(['steadfast' => 'Steadfast', 'pathao' => 'Pathao Courier', 'redx' => 'REDX', 'paperfly' => 'Paperfly'] as $value => $label)
                            <option value="{{ $value }}" @selected($settings['provider'] === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>

                <label class="block">
                    <span class="font-label-md text-label-md text-on-surface-variant">Default pickup hub</span>
                    <select name="pickup_hub" class="mt-1 w-full h-11 px-3 bg-surface-container-low rounded-lg font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/20">
                        @foreach($hubs as $hub)
                            <option value="{{ $hub->name_en }}" @selected($settings['pickup_hub'] === $hub->name_en)>{{ $hub->name_en }}</option>
                        @endforeach
                        <option value="Dhanmondi Safe Hub" @selected($settings['pickup_hub'] === 'Dhanmondi Safe Hub')>Dhanmondi Safe Hub</option>
                    </select>
                </label>

                <label class="block sm:col-span-2">
                    <span class="font-label-md text-label-md text-on-surface-variant">
                        API key {{ $settings['has_key'] ? '(a key is stored — leave blank to keep it)' : '' }}
                    </span>
                    <input type="password" name="api_key" placeholder="{{ $settings['has_key'] ? '••••••••••••••••' : 'Paste the courier API key' }}"
                           class="mt-1 w-full h-11 px-3 bg-surface-container-low rounded-lg font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/20"/>
                </label>
            </div>

            <label class="flex items-center gap-space-sm mt-space-md cursor-pointer">
                <input type="checkbox" name="auto_dispatch" value="1" @checked($settings['auto_dispatch'])
                       class="w-4 h-4 rounded border-outline text-primary focus:ring-primary/20"/>
                <span class="font-body-sm text-body-sm text-on-surface">Auto-dispatch when a handover is scheduled out of hub</span>
            </label>

            <button class="mt-space-lg inline-flex items-center gap-2 px-space-lg py-2.5 rounded-lg bg-primary hover:bg-primary-container text-on-primary font-label-lg text-label-lg shadow-sm transition-all">
                <span class="material-symbols-outlined text-[18px]">check_circle</span>
                Save Courier Settings
            </button>
        </div>

        <div class="xl:col-span-5 rounded-xl bg-surface-container-lowest p-space-lg shadow-sm">
            <h2 class="font-title-md text-title-md text-on-surface mb-1">Safe Hub Coverage</h2>
            <p class="font-body-sm text-body-sm text-on-surface-variant mb-space-md">Parcels between these hubs can be booked automatically.</p>

            <div class="space-y-1">
                @foreach($hubs as $hub)
                    <div class="flex items-center justify-between gap-space-sm py-2 border-b border-outline-variant/30 last:border-0">
                        <div class="flex items-center gap-space-sm min-w-0">
                            <span class="material-symbols-outlined text-primary text-[18px] shrink-0">location_on</span>
                            <div class="min-w-0">
                                <p class="font-label-lg text-label-lg text-on-surface truncate">{{ $hub->name_en }}</p>
                                <p class="font-label-sm text-label-sm text-on-surface-variant truncate">{{ $hub->name_bn }} · {{ $hub->division }}</p>
                            </div>
                        </div>
                        @if($settings['pickup_hub'] === $hub->name_en)
                            <span class="shrink-0 px-2 py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm">Default</span>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </form>
</div>
@endsection
