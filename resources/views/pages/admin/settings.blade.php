@extends('layouts.admin')

@section('title', 'General Settings · Hiba')

@section('content')

{{-- Phone layout — steward_general_settings_phone_layout_admin_general_settings --}}
@include('pages.admin.partials.settings-mobile')

<div class="hidden lg:block w-full">

    <x-admin.page-header
        :trail="['System Settings', 'General Settings']"
        title="General Settings"
        bn="সাধারণ সেটিংস"
        description="Platform identity, the active hub, and the handover window. These values feed the public header, the impact counters, and the OTP expiry copy.">
    </x-admin.page-header>

    <form method="POST" action="{{ route('admin.settings.save') }}" class="grid grid-cols-1 xl:grid-cols-12 gap-space-xl items-start">
        @csrf

        <div class="xl:col-span-7 rounded-xl bg-surface-container-lowest p-space-lg shadow-sm">
            <div class="flex items-center gap-space-sm mb-space-md">
                <span class="w-10 h-10 rounded-xl bg-primary-fixed text-primary flex items-center justify-center">
                    <span class="material-symbols-outlined">tune</span>
                </span>
                <div>
                    <h2 class="font-title-md text-title-md text-on-surface">Platform Identity</h2>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">Shown in page titles, emails and the public footer.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
                <label class="block">
                    <span class="font-label-md text-label-md text-on-surface-variant">Platform name</span>
                    <input name="platform_name" value="{{ $settings['platform_name'] }}" maxlength="40"
                           class="mt-1 w-full h-11 px-3 bg-surface-container-low rounded-lg font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/20"/>
                </label>

                <label class="block">
                    <span class="font-label-md text-label-md text-on-surface-variant">Support email</span>
                    <input type="email" name="support_email" value="{{ $settings['support_email'] }}" maxlength="120"
                           class="mt-1 w-full h-11 px-3 bg-surface-container-low rounded-lg font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/20"/>
                </label>

                <label class="block">
                    <span class="font-label-md text-label-md text-on-surface-variant">Active hub</span>
                    <select name="hub_name" class="mt-1 w-full h-11 px-3 bg-surface-container-low rounded-lg font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/20">
                        @foreach($wards as $ward)
                            <option value="{{ $ward->name_en }}" @selected($settings['hub_name'] === $ward->name_en)>{{ $ward->name_en }}</option>
                        @endforeach
                        <option value="Dhaka City" @selected($settings['hub_name'] === 'Dhaka City')>Dhaka City</option>
                    </select>
                </label>

                <label class="block">
                    <span class="font-label-md text-label-md text-on-surface-variant">Handover window (hours)</span>
                    <input type="number" name="handover_ttl" value="{{ $settings['handover_ttl'] }}" min="1" max="168"
                           class="mt-1 w-full h-11 px-3 bg-surface-container-low rounded-lg font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/20"/>
                </label>
            </div>

            <div class="mt-space-md space-y-2">
                <label class="flex items-start gap-space-sm cursor-pointer">
                    <input type="checkbox" name="show_phone" value="1" @checked($settings['show_phone'])
                           class="w-4 h-4 mt-0.5 rounded border-outline text-primary focus:ring-primary/20"/>
                    <span>
                        <span class="font-body-sm text-body-sm text-on-surface block">Reveal member phone numbers to mediators</span>
                        <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">Off by default — calls route through the proxy number.</span>
                    </span>
                </label>

                <label class="flex items-start gap-space-sm cursor-pointer">
                    <input type="checkbox" name="maintenance" value="1" @checked($settings['maintenance'])
                           class="w-4 h-4 mt-0.5 rounded border-outline text-primary focus:ring-primary/20"/>
                    <span>
                        <span class="font-body-sm text-body-sm text-on-surface block">Maintenance mode (stewards can still sign in)</span>
                        <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">The public site shows a notice instead of listings.</span>
                    </span>
                </label>
            </div>

            {{-- ধাপ B — location policy: what the picker does, and how far a distance may travel --}}
            <div class="mt-space-xl pt-space-lg border-t border-outline-variant/40">
                <div class="flex items-center gap-space-sm mb-space-md">
                    <span class="w-10 h-10 rounded-xl bg-primary-fixed text-primary flex items-center justify-center">
                        <span class="material-symbols-outlined">pin_drop</span>
                    </span>
                    <div>
                        <h2 class="font-title-md text-title-md text-on-surface">Location &amp; Distance</h2>
                        <p class="font-body-sm text-body-sm text-on-surface-variant">এলাকা ও দূরত্ব — the tree behind every “area” field.</p>
                    </div>
                    <a href="{{ route('admin.locations') }}" class="ml-auto font-label-sm text-label-sm text-primary hover:underline">Manage tree →</a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-space-md">
                    <label class="block">
                        <span class="font-label-md text-label-md text-on-surface-variant">Default division</span>
                        <select name="default_division" class="mt-1 w-full h-11 px-3 bg-surface-container-low rounded-lg font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/20">
                            <option value="">— none —</option>
                            @foreach($divisions as $division)
                                <option value="{{ $division->id }}" @selected($location['default_division'] === $division->id)>{{ $division->name_bn }} ({{ $division->name_en }})</option>
                            @endforeach
                        </select>
                        <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">Pre-selected where a member has no saved location.</span>
                    </label>

                    <label class="block">
                        <span class="font-label-md text-label-md text-on-surface-variant">Distance unit</span>
                        <select name="distance_unit" class="mt-1 w-full h-11 px-3 bg-surface-container-low rounded-lg font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/20">
                            <option value="km" @selected($location['distance_unit'] === 'km')>Kilometres (কিমি)</option>
                            <option value="mi" @selected($location['distance_unit'] === 'mi')>Miles (মাইল)</option>
                        </select>
                        <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">Every distance on the site follows this.</span>
                    </label>

                    <label class="block">
                        <span class="font-label-md text-label-md text-on-surface-variant">Auto-detect</span>
                        <select name="detect_default" class="mt-1 w-full h-11 px-3 bg-surface-container-low rounded-lg font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/20">
                            <option value="auto" @selected($location['detect_default'] === 'auto')>Offer the button (auto)</option>
                            <option value="manual" @selected($location['detect_default'] === 'manual')>Manual only</option>
                        </select>
                        <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">Manual hides “আমার লোকেশন নিন”.</span>
                    </label>
                </div>

                <label class="flex items-start gap-space-sm cursor-pointer mt-space-md">
                    <input type="checkbox" name="show_distance_public" value="1" @checked($location['show_distance_public'])
                           class="w-4 h-4 mt-0.5 rounded border-outline text-primary focus:ring-primary/20"/>
                    <span>
                        <span class="font-body-sm text-body-sm text-on-surface block">Show distance on public gift pages</span>
                        <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">
                            Off = guests see the area only. A member always sees their own distance; exact coordinates are never shown to anyone.
                        </span>
                    </span>
                </label>
            </div>

            <button class="mt-space-lg inline-flex items-center gap-2 px-space-lg py-2.5 rounded-lg bg-primary hover:bg-primary-container text-on-primary font-label-lg text-label-lg shadow-sm transition-all">
                <span class="material-symbols-outlined text-[18px]">check_circle</span>
                Save General Settings
            </button>
        </div>

        <div class="xl:col-span-5 rounded-xl bg-surface-container-lowest p-space-lg shadow-sm">
            <h2 class="font-title-md text-title-md text-on-surface mb-1">Active Wards</h2>
            <p class="font-body-sm text-body-sm text-on-surface-variant mb-space-md">Coverage area used by the public “Active Hub” indicator.</p>

            <div class="space-y-1">
                @foreach($wards as $ward)
                    <div class="flex items-center justify-between gap-space-sm py-2 border-b border-outline-variant/30 last:border-0">
                        <div class="flex items-center gap-space-sm min-w-0">
                            <span class="material-symbols-outlined text-primary text-[18px] shrink-0">pin_drop</span>
                            <div class="min-w-0">
                                <p class="font-label-lg text-label-lg text-on-surface truncate">{{ $ward->name_en }}</p>
                                <p class="font-label-sm text-label-sm text-on-surface-variant truncate">{{ $ward->division }}</p>
                            </div>
                        </div>
                        @if($settings['hub_name'] === $ward->name_en)
                            <span class="shrink-0 px-2 py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm">Active</span>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </form>
</div>
@endsection
