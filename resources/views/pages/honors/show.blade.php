@extends('layouts.app')

@section('title', 'Civic Honors & Mediator Kit · Hiba')

@section('content')
@php
    $spotZones = $honors->safeZones();
    $isMediator = $honors->isMediator();
    $defaultHub = $member->ward?->safeHubs?->first();
    $tracking = $claim?->tracking_code;
    $license = $member->mediator_license_id ?? 'HIB-MED-'.now()->format('Y').'-DH'.str_pad((string) $member->ward_id, 2, '0', STR_PAD_LEFT);
    $validity = $member->mediator_verified_at
        ? 'Valid '.$member->mediator_verified_at->format('Y').'–'.now()->addYear()->format('Y').' • Re-verified'
        : 'Validity: Lifetime Pillar Access';
@endphp

<div class="flex flex-col w-full max-w-[480px] mx-auto pb-8">

    {{-- Rounded sheet, as in the design --}}
    <div class="w-full bg-surface-container-low rounded-t-[28px] shadow-2xl flex flex-col overflow-hidden">

        <!-- Drag handle & modal header -->
        <div class="pt-3 pb-2 px-gutter-mobile flex flex-col items-center">
            <div class="w-12 h-1.5 rounded-full bg-outline-variant/60 mb-3"></div>

            <div class="w-full flex items-start justify-between gap-space-sm">
                <div class="flex flex-col">
                    <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-secondary-fixed text-on-secondary-fixed w-fit mb-1.5">
                        <span class="material-symbols-outlined text-[14px] text-secondary">workspace_premium</span>
                        <span class="font-label-sm text-label-sm font-semibold tracking-wide uppercase">{{ $honors->milestoneLabel() }}</span>
                    </div>
                    <h1 class="font-headline-lg-mobile text-headline-lg-mobile text-on-surface tracking-tight font-semibold">
                        Civic Honors &amp; Mediator Kit
                    </h1>
                    <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant font-medium mt-0.5">
                        নাগরিক সম্মাননা সনদ ও মধ্যস্থতাকারী কিট
                    </span>
                </div>
                <a href="{{ url()->previous() }}" aria-label="Close modal"
                   class="w-9 h-9 rounded-full bg-surface-container flex items-center justify-center text-on-surface-variant hover:text-on-surface transition-colors shrink-0">
                    <span class="material-symbols-outlined text-[20px]">close</span>
                </a>
            </div>

            <p class="font-body-sm text-body-sm text-on-surface-variant w-full mt-1.5">
                Handcrafted physical honors commemorating zero-waste solidarity &amp; trusted mediation in {{ $honors->wardLabel() }}.
            </p>
        </div>

        <!-- Segmented preview selector -->
        <div class="px-gutter-mobile pt-2 pb-3">
            <div class="w-full bg-surface-container p-1 rounded-xl flex items-center gap-1" role="tablist">
                <button aria-selected="true" id="tab-cert" data-preview="cert" role="tab" type="button"
                        class="flex-1 py-2 px-3 rounded-lg bg-surface-container-lowest text-primary shadow-sm font-label-lg text-label-lg font-semibold flex items-center justify-center gap-1.5 transition-all">
                    <span class="material-symbols-outlined text-[18px]">verified</span>
                    <span>Jute Certificate</span>
                    <span class="font-bilingual-hint text-bilingual-hint opacity-70">সনদ</span>
                </button>
                <button aria-selected="false" id="tab-card" data-preview="card" role="tab" type="button"
                        class="flex-1 py-2 px-3 rounded-lg text-on-surface-variant hover:text-on-surface font-label-lg text-label-lg font-medium flex items-center justify-center gap-1.5 transition-all">
                    <span class="material-symbols-outlined text-[18px]">badge</span>
                    <span>Mediator Card</span>
                    <span class="font-bilingual-hint text-bilingual-hint opacity-70">পরিচয়পত্র</span>
                </button>
            </div>
        </div>

        <!-- CERTIFICATE PREVIEW -->
        <div class="px-gutter-mobile flex flex-col transition-opacity duration-300" id="view-certificate">
            <div class="w-full bg-surface-container-lowest rounded-2xl p-4 shadow-sm flex flex-col relative overflow-hidden">
                <div class="absolute -top-12 -right-12 w-32 h-32 rounded-full bg-secondary-fixed/30 pointer-events-none blur-xl"></div>
                <div class="absolute -bottom-10 -left-10 w-28 h-28 rounded-full bg-primary-fixed/30 pointer-events-none blur-xl"></div>

                <!-- Jute texture panel -->
                <div class="w-full bg-[#fbf8f1] rounded-xl p-4 flex flex-col text-center relative overflow-hidden shadow-inner">
                    <div class="flex items-center justify-between pb-3">
                        <span class="font-label-sm text-label-sm font-semibold tracking-wider text-secondary uppercase">Dhaka Civic Charter</span>
                        <div class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-surface-container-highest text-on-surface-variant">
                            <span class="font-label-sm text-label-sm font-mono font-medium">{{ $claim?->reference ?? \App\Models\CivicClaim::nextReference() }}</span>
                        </div>
                    </div>

                    <div class="mx-auto w-14 h-14 rounded-full bg-secondary-container/20 flex items-center justify-center mb-2 shadow-sm">
                        <div class="w-11 h-11 rounded-full bg-secondary-container/90 flex items-center justify-center text-on-secondary-container shadow-inner">
                            <span class="material-symbols-outlined text-[24px]" style="font-variation-settings: 'FILL' 1;">nature_people</span>
                        </div>
                    </div>

                    <span class="font-label-sm text-label-sm font-semibold tracking-widest text-primary uppercase">
                        Hiba Civic Mutual Aid • হীবা নাগরিক সংহতি
                    </span>
                    <h2 class="font-headline-sm text-headline-sm text-on-surface font-semibold tracking-tight mt-0.5">
                        Certificate of Civic Honor
                    </h2>
                    <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">
                        বিশেষ নাগরিক সংহতি ও নিঃস্বার্থ উপহার সম্মাননা
                    </span>

                    <div class="my-3 py-2 px-3 rounded-lg bg-surface-container-lowest/80 mx-auto max-w-full">
                        <span class="font-label-sm text-label-sm text-on-surface-variant block uppercase tracking-wider">Conferred With Esteem Upon</span>
                        <p class="font-headline-md text-headline-md text-primary font-bold tracking-tight break-words" data-cert-name>
                            {{ $honors->displayName($nameFormat) }}
                        </p>
                        <span class="font-label-sm text-label-sm text-secondary font-semibold">{{ $honors->jurisdiction() }}</span>
                    </div>

                    <p class="font-body-sm text-body-sm text-on-surface leading-relaxed max-w-sm mx-auto">
                        “{{ $honors->citation() }}”
                    </p>

                    <div class="mt-4 pt-3 flex items-end justify-between text-left gap-2">
                        <div class="flex flex-col min-w-0">
                            <span class="font-label-sm text-label-sm font-semibold text-on-surface">Dr. A. Chowdhury</span>
                            <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">Registrar, Dhaka Civic Charter</span>
                        </div>
                        <div class="flex flex-col items-center shrink-0">
                            <div class="w-8 h-8 rounded-full bg-secondary flex items-center justify-center text-on-secondary shadow-md">
                                <span class="material-symbols-outlined text-[16px]">verified</span>
                            </div>
                            <span class="font-label-sm text-label-sm font-bold text-secondary mt-0.5">EST. {{ now()->format('Y') }}</span>
                        </div>
                        <div class="flex flex-col text-right min-w-0">
                            <span class="font-label-sm text-label-sm font-semibold text-on-surface">Tanvir Hasan</span>
                            <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">{{ $member->ward?->name_en ?? 'Dhaka' }} Hub</span>
                        </div>
                    </div>
                </div>

                <div class="mt-2.5 px-1 flex items-center justify-between gap-2">
                    <div class="flex items-center gap-1.5 text-on-surface-variant min-w-0">
                        <span class="material-symbols-outlined text-[16px] text-secondary shrink-0">eco</span>
                        <span class="font-label-sm text-label-sm truncate">100% Biodegradable Jute Paper • Local Dhaka Weave</span>
                    </div>
                    <span class="font-label-sm text-label-sm font-semibold text-primary shrink-0">A4 Framed Keepsake</span>
                </div>
            </div>
        </div>

        <!-- MEDIATOR CARD PREVIEW — full pass, from civic_honors_active_mediator_card_modal -->
        <div class="px-gutter-mobile hidden flex-col gap-space-lg transition-opacity duration-300" id="view-card">

            <div class="flex flex-col items-center">
                {{-- Lanyard clip --}}
                <div class="w-16 h-4 bg-surface-container-highest rounded-t-lg mx-auto flex items-center justify-center shadow-inner">
                    <div class="w-8 h-1.5 bg-outline-variant/60 rounded-full"></div>
                </div>
                <div class="w-6 h-3 bg-surface-dim mx-auto -mb-[2px] rounded-b-sm"></div>

                <div class="w-full bg-surface-container-lowest rounded-2xl shadow-xl overflow-hidden relative">
                    <div class="w-12 h-2.5 bg-background rounded-full mx-auto mt-2.5 shadow-inner"></div>

                    <!-- Civic trust emblem header -->
                    <div class="px-space-md pt-3 pb-2 bg-gradient-to-r from-primary to-primary-container text-on-primary">
                        <div class="flex items-center justify-between gap-2">
                            <div class="flex items-center gap-2 min-w-0">
                                <div class="w-7 h-7 rounded-full bg-on-primary/15 flex items-center justify-center backdrop-blur-sm shrink-0">
                                    <span class="material-symbols-outlined text-[17px] text-primary-fixed">diversity_1</span>
                                </div>
                                <div class="flex flex-col min-w-0">
                                    <span class="font-label-sm text-[10px] uppercase tracking-wider text-primary-fixed leading-tight">Hiba Civic Trust Network</span>
                                    <span class="font-bilingual-hint text-[11px] font-medium leading-none truncate">হীবা ট্রাস্ট • {{ $honors->wardLabel() }}</span>
                                </div>
                            </div>
                            <div class="px-2 py-0.5 rounded-full bg-secondary-fixed text-on-secondary-fixed text-[10px] font-semibold shrink-0">
                                {{ $isMediator ? 'Official Pass' : 'Preview Pass' }}
                            </div>
                        </div>
                    </div>

                    <!-- Serial & validity -->
                    <div class="px-space-md py-1.5 bg-surface-container flex items-center justify-between gap-2 text-on-surface-variant font-label-sm text-[11px]">
                        <span class="font-mono tracking-tight font-medium text-on-surface whitespace-nowrap">ID: {{ $license }}</span>
                        <span class="flex items-center gap-1 text-primary font-medium min-w-0 truncate">
                            <span class="material-symbols-outlined text-[13px]">verified</span>
                            {{ $validity }}
                        </span>
                    </div>

                    <!-- Identity -->
                    <div class="p-space-md flex flex-col gap-space-md">
                        <div class="flex items-start gap-space-md">
                            <div class="relative shrink-0">
                                <div class="w-20 h-24 rounded-xl overflow-hidden bg-primary-container text-on-primary flex items-center justify-center font-title-md text-title-md font-bold shadow-md">
                                    {{ $member->avatarGlyph() }}
                                </div>
                                <div class="absolute -bottom-2 -right-2 w-6 h-6 rounded-full bg-secondary text-on-secondary flex items-center justify-center shadow-sm">
                                    <span class="material-symbols-outlined text-[14px]" style="font-variation-settings:'FILL' 1">shield_with_heart</span>
                                </div>
                            </div>

                            <div class="flex flex-col flex-1 min-w-0">
                                <h2 class="font-title-md text-title-md text-on-surface font-semibold truncate">{{ $member->name }}</h2>
                                @if($member->name_bn)
                                    <p class="font-bilingual-hint text-bilingual-hint text-primary font-medium">{{ $member->name_bn }}</p>
                                @endif
                                <div class="mt-1.5 flex flex-col gap-0.5">
                                    <span class="font-label-sm text-label-sm font-semibold text-primary">{{ $honors->jurisdiction() }}</span>
                                    <span class="font-body-sm text-[12px] text-on-surface-variant leading-tight">
                                        {{ $isMediator ? 'Handover Mediator • প্রতিবেশী মধ্যস্থতাকারী' : 'Verified Neighbor • যাচাইকৃত প্রতিবেশী' }}
                                    </span>
                                    <span class="font-body-sm text-[11px] text-on-surface-variant/80 flex items-center gap-1 mt-0.5">
                                        <span class="material-symbols-outlined text-[13px] text-outline">location_on</span>
                                        {{ $member->area ?? 'Dhaka' }}
                                    </span>
                                </div>
                                <div class="mt-2 inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-primary-fixed/40 text-on-primary-fixed-variant text-[10px] font-semibold w-fit">
                                    <span class="material-symbols-outlined text-[12px] text-primary">check_circle</span>
                                    <span>NID Verified Neighbor • যাচাইকৃত</span>
                                </div>
                            </div>
                        </div>

                        <!-- Holographic foil bar -->
                        <div class="w-full py-1.5 px-3 rounded-lg bg-gradient-to-r from-secondary-fixed via-primary-fixed to-secondary-fixed text-on-surface flex flex-wrap items-center justify-between gap-x-2 gap-y-0.5 shadow-inner">
                            <div class="flex items-center gap-1.5">
                                <span class="material-symbols-outlined text-[14px] text-primary shrink-0">lock</span>
                                <span class="font-label-sm text-[10px] uppercase font-bold tracking-wide">Holographic Civic Security Foil</span>
                            </div>
                            <span class="font-label-sm text-[10px] text-on-surface-variant font-medium">Non-Monetary Stewardship Charter</span>
                        </div>

                        <!-- QR authentication -->
                        <div class="p-space-sm bg-surface-container-low rounded-xl flex items-center gap-space-sm">
                            <div class="w-16 h-16 bg-surface-container-lowest rounded-lg p-1.5 shrink-0 flex items-center justify-center shadow-sm">
                                <svg class="w-full h-full text-on-surface" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M2 2h8v8H2V2zm2 2v4h4V4H4zm10-2h8v8h-8V2zm2 2v4h4V4h-4zM2 14h8v8H2v-8zm2 2v4h4v-4H4zm13-2h3v2h-3v-2zm-3 3h2v2h-2v-2zm5 0h2v5h-2v-5zm-2 2h2v3h-2v-3zm-3 1h2v2h-2v-2zM5 5h2v2H5V5zm12 0h2v2h-2V5zM5 17h2v2H5v-2z"/>
                                </svg>
                            </div>
                            <div class="flex flex-col flex-1 min-w-0">
                                <span class="font-label-sm text-label-sm font-semibold text-on-surface">Citizen QR Authentication</span>
                                <p class="font-body-sm text-[12px] text-on-surface-variant leading-snug mt-0.5">
                                    Scan to instantly authenticate active mediator authority on Hiba public registry without login.
                                </p>
                                <a href="{{ route('mediators.verify', $license) }}" class="font-label-sm text-[10px] text-primary font-mono mt-1 truncate hover:underline">
                                    /verify/mediator/{{ $license }}
                                </a>
                            </div>
                        </div>

                        <!-- Authorised hubs -->
                        <div class="flex flex-col gap-1.5 pt-1">
                            <span class="font-label-sm text-label-sm text-on-surface-variant font-semibold uppercase tracking-wide">
                                Authorized Safe Handover Hubs (অনুমোদিত কেন্দ্র):
                            </span>
                            <div class="flex flex-wrap gap-1.5">
                                @foreach($spotZones as $i => $zone)
                                    <span class="inline-flex items-center gap-1 px-2 py-1 rounded-md bg-surface-container text-on-surface text-[11px] font-medium">
                                        <span class="material-symbols-outlined text-[13px] text-primary">{{ ['park', 'storefront', 'local_library'][$i] ?? 'place' }}</span>
                                        {{ $zone }}
                                    </span>
                                @endforeach
                            </div>
                        </div>

                        <div class="flex items-center justify-between gap-2 text-on-surface-variant font-label-sm text-[11px] pt-1">
                            <span class="flex items-center gap-1">
                                <span class="material-symbols-outlined text-[14px] text-tertiary">support_agent</span>
                                Civic Dispatch: <strong class="text-on-surface font-semibold">16263</strong>
                            </span>
                            <span class="truncate">{{ $honors->wardLabel() }} Help Desk</span>
                        </div>
                    </div>

                    <!-- Reverse side banner -->
                    <div class="bg-surface-container-high px-space-md py-2.5 flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2 min-w-0">
                            <span class="material-symbols-outlined text-[18px] text-primary shrink-0">flip</span>
                            <div class="flex flex-col min-w-0">
                                <span class="font-label-sm text-label-sm font-semibold text-on-surface">Card Reverse Charter</span>
                                <span class="font-body-sm text-[11px] text-on-surface-variant truncate">Zero Means Testing • Neutral Peer Respect</span>
                            </div>
                        </div>
                        <a href="{{ route('honors.card.reverse') }}"
                           class="text-primary font-label-sm text-label-sm font-medium shrink-0 flex items-center gap-0.5">
                            Preview Back
                            <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Physical kit contents -->
            <div class="bg-surface-container-lowest p-space-md rounded-2xl shadow-sm flex flex-col gap-space-md">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex flex-col">
                        <h3 class="font-title-sm text-title-sm text-on-surface font-semibold">Physical Kit Items Included</h3>
                        <span class="font-bilingual-hint text-bilingual-hint text-primary">কিটের অন্তর্ভুক্ত দ্রব্যাদি</span>
                    </div>
                    <div class="w-8 h-8 rounded-full bg-primary-fixed/50 flex items-center justify-center text-primary shrink-0">
                        <span class="material-symbols-outlined text-[18px]">inventory_2</span>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-space-sm">
                    @foreach([
                        ['card_membership', 'Recycled Cotton Lanyard & Bamboo Passholder', 'Biodegradable waterproof casing tailored for all-weather outdoor handovers.'],
                        ['label_important', '2x "Hiba Safe Handover Zone" Table Decals', 'Pre-authorized window/table stickers for local partner tea stalls & kiosks.'],
                        ['lock_clock', 'Handover Verification Tamper-Tape Roll', 'Numbered peel-off security tape for contactless item drops between neighbors.'],
                        ['headset_mic', 'Priority Ward Conciliation Channel', 'Direct line to community elders & legal volunteer circle for complex gift transitions.'],
                    ] as [$icon, $title, $copy])
                        <div class="flex items-start gap-space-sm p-space-sm rounded-xl bg-surface-container-low">
                            <div class="w-8 h-8 rounded-lg bg-surface-container flex items-center justify-center text-primary shrink-0">
                                <span class="material-symbols-outlined text-[18px]">{{ $icon }}</span>
                            </div>
                            <div class="flex flex-col flex-1 min-w-0">
                                <span class="font-label-sm text-label-sm font-semibold text-on-surface">{{ $title }}</span>
                                <span class="font-body-sm text-[12px] text-on-surface-variant">{{ $copy }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Name representation -->
        <div class="px-gutter-mobile mt-4 flex flex-col">
            <div class="flex items-center justify-between mb-1.5 gap-2">
                <label class="font-label-lg text-label-lg font-semibold text-on-surface flex items-center gap-1.5 min-w-0">
                    <span class="material-symbols-outlined text-[18px] text-primary shrink-0">edit_note</span>
                    <span class="truncate">Name on Physical Keepsakes</span>
                </label>
                <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant shrink-0">নামের রূপরেখা</span>
            </div>

            <div class="grid grid-cols-3 gap-2">
                @foreach([['both', 'Both (উভয়)'], ['bn', 'বাংলা'], ['en', 'English']] as [$key, $label])
                    <button type="button" data-name-format="{{ $key }}"
                            class="py-2 px-2.5 rounded-lg font-label-md text-label-md font-medium text-center transition-colors {{ $nameFormat === $key ? 'bg-primary text-on-primary' : 'bg-surface-container text-on-surface-variant' }}">
                        {{ $label }}
                    </button>
                @endforeach
            </div>
        </div>

        <!-- Claim & fulfilment -->
        <form method="POST" action="{{ route('honors.claim') }}" id="claim-form">
            @csrf
            <input type="hidden" name="type" id="claim-type" value="certificate"/>
            <input type="hidden" name="name_format" id="claim-name-format" value="{{ $nameFormat }}"/>
            <input type="hidden" name="claim_method" id="claim-method" value="courier"/>

            <div class="px-gutter-mobile mt-5 flex flex-col">
                <h3 class="font-title-sm text-title-sm text-on-surface font-semibold mb-2 flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[18px] text-primary">local_shipping</span>
                    <span>Choose Honor Delivery Method</span>
                    <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant font-normal">প্রাপ্তির মাধ্যম</span>
                </h3>

                <div class="space-y-2.5">
                    <!-- Eco-courier -->
                    <label class="w-full bg-surface-container-lowest p-3.5 rounded-xl shadow-sm flex flex-col cursor-pointer transition-all" id="dispatch-courier-box">
                        <div class="flex items-start gap-3">
                            <input checked type="radio" name="method_pick" value="courier" data-method="courier"
                                   class="mt-1 w-4 h-4 text-primary accent-primary"/>
                            <div class="flex-1 flex flex-col min-w-0">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-label-lg text-label-lg font-semibold text-on-surface">Eco-Courier to Home Address</span>
                                    <span class="px-2 py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm font-semibold shrink-0">Zero Fee • 100% Free</span>
                                </div>
                                <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant mt-0.5">
                                    বাসায় ডেলিভারি • ৩–৪ কার্যদিবস
                                </span>

                                <div class="mt-2 p-2.5 rounded-lg bg-surface-container-low flex flex-col" id="address-field-block">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="font-label-sm text-label-sm font-semibold text-primary truncate">
                                            Registered {{ $address?->area ?? $member->area ?? 'Dhaka' }} Address
                                        </span>
                                        <a href="{{ route('profile.show') }}" class="font-label-sm text-label-sm text-secondary font-semibold hover:underline shrink-0">Edit</a>
                                    </div>
                                    <p class="font-body-sm text-body-sm text-on-surface mt-0.5">
                                        {{ $address?->oneLine() ?? 'No address saved yet — add one from your profile.' }}
                                    </p>
                                    <div class="mt-1.5 flex items-center gap-1 text-on-surface-variant">
                                        <span class="material-symbols-outlined text-[14px] text-primary shrink-0">inventory_2</span>
                                        <span class="font-label-sm text-label-sm">Recycled brown jute parcel with tamper-evident seal</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </label>

                    <!-- Hub pickup -->
                    <label class="w-full bg-surface-container-lowest p-3.5 rounded-xl shadow-sm flex flex-col cursor-pointer opacity-85 transition-all" id="dispatch-hub-box">
                        <div class="flex items-start gap-3">
                            <input type="radio" name="method_pick" value="hub" data-method="hub"
                                   class="mt-1 w-4 h-4 text-primary accent-primary"/>
                            <div class="flex-1 flex flex-col min-w-0">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-label-lg text-label-lg font-semibold text-on-surface">Collect at Hub Assembly</span>
                                    <span class="font-label-sm text-label-sm text-on-surface-variant font-medium shrink-0">Next Saturday</span>
                                </div>
                                <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant mt-0.5">
                                    কমিউনিটি হাব থেকে সংগ্রহ ও সংবর্ধনা
                                </span>
                                <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
                                    Receive directly at the {{ $defaultHub?->name_bn ?? 'community hub' }} during the 10:00 AM Neighbor Morning Tea.
                                </p>
                            </div>
                        </div>
                    </label>
                </div>
            </div>

            @error('claim')
                <div class="px-gutter-mobile mt-3">
                    <p class="font-body-sm text-body-sm text-error bg-error-container rounded-lg py-2 px-3">{{ $message }}</p>
                </div>
            @enderror

            <!-- Civic reassurance -->
            <div class="px-gutter-mobile mt-4">
                <div class="w-full bg-secondary-fixed/30 rounded-xl p-3 flex items-start gap-2.5">
                    <span class="material-symbols-outlined text-secondary text-[20px] mt-0.5 shrink-0" style="font-variation-settings: 'FILL' 1;">favorite</span>
                    <div class="flex flex-col">
                        <span class="font-label-md text-label-md font-semibold text-on-secondary-fixed">Grounded in Mutual Aid Stewardship</span>
                        <p class="font-body-sm text-body-sm text-on-secondary-fixed-variant mt-0.5 leading-snug">
                            This physical tribute is 100% funded by Dhaka neighborhood solidarity contributions. No renewal fees, subscription costs, or transactional requirements—now or ever.
                        </p>
                        <span class="font-bilingual-hint text-bilingual-hint text-on-secondary-fixed-variant/80 mt-0.5">
                            হীবা একটি অলাভজনক সামাজিক উদ্যোগ—নাগরিক মর্যাদা আমাদের অঙ্গীকার।
                        </span>
                    </div>
                </div>
            </div>

            <!-- Sticky action footer -->
            <div class="mt-5 px-gutter-mobile pt-3 pb-safe bg-surface-container-low flex flex-col gap-2.5">
                {{-- Last claim summary, kept separate so the other artefact can still be
                 requested after one has been dispatched. --}}
            @if($claim)
                <div class="flex items-center gap-2 px-3 py-2 rounded-xl bg-primary-fixed/30">
                    <span class="material-symbols-outlined text-[18px] text-primary shrink-0">check_circle</span>
                    <div class="flex flex-col min-w-0">
                        <span class="font-label-sm text-label-sm font-semibold text-on-surface truncate">
                            {{ $claim->type === 'mediator_card' ? 'Mediator Kit' : 'Jute Certificate' }} confirmed
                        </span>
                        <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant truncate">
                            Tracking {{ $claim->tracking_code }} • {{ ucfirst($claim->claim_method) }} • {{ ucfirst($claim->status) }}
                        </span>
                    </div>
                </div>
            @endif

            <button type="submit" id="main-claim-btn"
                    class="w-full py-3.5 px-space-md rounded-xl bg-primary text-on-primary font-label-lg text-label-lg font-semibold flex items-center justify-center gap-2 shadow-md hover:bg-primary/90 transition-all active:scale-[0.99]">
                <span class="material-symbols-outlined text-[20px]">local_shipping</span>
                <span id="claim-btn-label">Claim &amp; Dispatch Civic Kit | কিট গ্রহণ করুন</span>
            </button>

                <a href="{{ route('honors.certificate', ['name' => $nameFormat]) }}" target="_blank" rel="noopener"
                   class="w-full py-2.5 px-space-md rounded-xl bg-surface-container text-primary font-label-lg text-label-lg font-semibold flex items-center justify-center gap-2 hover:bg-surface-container-high transition-colors">
                    <span class="material-symbols-outlined text-[18px]">file_download</span>
                    <span id="claim-pdf-label">Download High-Res PDF (ডিজিটাল সনদ)</span>
                </a>

                <a href="{{ route('profile.show') }}"
                   class="py-1 text-center font-label-sm text-label-sm text-on-surface-variant hover:text-on-surface transition-colors mt-1">
                    Review later • পরবর্তীতে সিদ্ধান্ত নিন
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    var body = document.body;

    // ---- preview switcher (Jute Certificate <-> Mediator Card) ----------
    function switchPreview(mode) {
        var cert = document.getElementById('view-certificate');
        var card = document.getElementById('view-card');
        var tabCert = document.getElementById('tab-cert');
        var tabCard = document.getElementById('tab-card');

        var on  = ['bg-surface-container-lowest', 'text-primary', 'shadow-sm', 'font-semibold'];
        var off = ['text-on-surface-variant', 'font-medium'];

        var isCert = mode === 'cert';
        cert.classList.toggle('hidden', !isCert);
        card.classList.toggle('hidden', isCert);

        [[tabCert, isCert], [tabCard, !isCert]].forEach(function (pair) {
            var el = pair[0], active = pair[1];
            on.forEach(function (c)  { el.classList.toggle(c, active); });
            off.forEach(function (c) { el.classList.toggle(c, !active); });
            el.setAttribute('aria-selected', active ? 'true' : 'false');
        });

        // the claim form records which artefact is being requested, and the
        // footer wording follows so the button says what it will actually send
        var typeField = document.getElementById('claim-type');
        if (typeField) typeField.value = isCert ? 'certificate' : 'mediator_card';

        var btnLabel = document.getElementById('claim-btn-label');
        if (btnLabel) {
            btnLabel.textContent = isCert
                ? 'Claim & Dispatch Civic Kit | কিট গ্রহণ করুন'
                : 'Claim & Dispatch Mediator Kit | কিট গ্রহণ করুন';
        }
        var pdfLabel = document.getElementById('claim-pdf-label');
        if (pdfLabel) {
            pdfLabel.textContent = isCert
                ? 'Download High-Res PDF (ডিজিটাল সনদ)'
                : 'Download Digital Mediator Pass (Wallet & PDF)';
        }
    }

    document.querySelectorAll('[data-preview]').forEach(function (btn) {
        btn.addEventListener('click', function () { switchPreview(btn.dataset.preview); });
    });

    // ---- name format ---------------------------------------------------
    var NAME = {
        both: { cert: @json($honors->displayName('both')), card: @json($honors->cardName('both')) },
        bn:   { cert: @json($honors->displayName('bn')),   card: @json($honors->cardName('bn')) },
        en:   { cert: @json($honors->displayName('en')),   card: @json($honors->cardName('en')) }
    };

    function selectNameFormat(fmt) {
        document.querySelectorAll('[data-name-format]').forEach(function (btn) {
            var active = btn.dataset.nameFormat === fmt;
            btn.classList.toggle('bg-primary', active);
            btn.classList.toggle('text-on-primary', active);
            btn.classList.toggle('bg-surface-container', !active);
            btn.classList.toggle('text-on-surface-variant', !active);
        });
        var cert = document.querySelector('[data-cert-name]');
        var card = document.querySelector('[data-card-name]');
        if (cert && NAME[fmt]) cert.textContent = NAME[fmt].cert;
        if (card && NAME[fmt]) card.textContent = NAME[fmt].card;
        var field = document.getElementById('claim-name-format');
        if (field) field.value = fmt;
    }

    document.querySelectorAll('[data-name-format]').forEach(function (btn) {
        btn.addEventListener('click', function () { selectNameFormat(btn.dataset.nameFormat); });
    });

    // ---- delivery method ----------------------------------------------
    document.querySelectorAll('[data-method]').forEach(function (radio) {
        radio.addEventListener('change', function () {
            var method = radio.dataset.method;
            document.getElementById('claim-method').value = method;
            document.getElementById('dispatch-courier-box').style.opacity = method === 'courier' ? '1' : '0.85';
            document.getElementById('dispatch-hub-box').style.opacity = method === 'hub' ? '1' : '0.85';
            document.getElementById('address-field-block').style.display = method === 'courier' ? '' : 'none';
        });
    });

    // initial state from the server-rendered ?name= selection
    selectNameFormat(@json($nameFormat));
})();
</script>
@endpush
