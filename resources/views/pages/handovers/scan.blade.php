@extends('layouts.app')

@section('title', 'Scan Donor QR · Hiba')

{{-- Camera screen carries its own chrome: no site header, footer or bottom nav.
     The design shows a close button and a back-to-keypad arrow instead. --}}
@section('immersive', true)

@section('content')
@php
    $spot = ltrim((string) $handover->micro_spot_decal, '#0') ?: '—';
    // Design shows a short hub label on one line ("টেবিল ৪ (Rabindra Sarobar)"),
    // so keep the first two words of the stored Bangla hub name.
    $hubName = \Illuminate\Support\Str::of($hub?->name_bn ?? 'সেফ হাব')->words(2, '');
@endphp

<div class="flex flex-col w-full relative overflow-hidden select-none pb-0">

    <!-- Live Camera Viewfinder Layer -->
    <div class="relative w-full overflow-hidden bg-inverse-surface min-h-[640px] flex flex-col items-center justify-between">

        <!-- Camera feed background (lake pavilion), blurred like the live preview -->
        <div class="absolute inset-0 bg-cover bg-center scale-105 blur-[3px] opacity-70"
             style="background-image: url('/images/8ffe1cded48e.jpg')"></div>

        <!-- Soft scrim vignette -->
        <div class="absolute inset-0 bg-gradient-to-b from-inverse-surface/90 via-inverse-surface/40 to-inverse-surface/95 pointer-events-none"></div>

        <!-- Scanner top HUD -->
        <div class="relative z-10 w-full px-gutter-mobile pt-space-sm flex flex-col gap-space-xs">
            <div class="flex items-center justify-between w-full">

                <div class="flex items-center gap-2">
                    <a href="{{ route('handovers.pin', $handover) }}"
                       aria-label="Back to manual keypad"
                       class="w-10 h-10 rounded-full bg-inverse-surface/70 backdrop-blur-md text-surface flex items-center justify-center active:scale-95 transition-transform">
                        <span class="material-symbols-outlined text-[20px]">arrow_back</span>
                    </a>
                    <a href="{{ url()->previous() }}"
                       aria-label="Close scan"
                       class="w-10 h-10 rounded-full bg-inverse-surface/70 backdrop-blur-md text-surface flex items-center justify-center active:scale-95 transition-transform">
                        <span class="material-symbols-outlined text-[20px]">close</span>
                    </a>
                </div>

                <!-- Location HUD pill -->
                <div class="flex items-center gap-2 px-3 py-1.5 rounded-full bg-inverse-surface/80 backdrop-blur-md shadow-sm">
                    <span class="w-2 h-2 rounded-full bg-primary-fixed animate-ping"></span>
                    <span class="font-label-md text-label-md text-inverse-on-surface font-semibold tracking-wide flex items-center gap-1 whitespace-nowrap">
                        <span>LIVE SCAN</span>
                        <span class="text-surface-variant/40">•</span>
                        <span class="text-primary-fixed">টেবিল {{ $spot }} ({{ $hubName }})</span>
                    </span>
                </div>

                <div class="flex items-center gap-1.5">
                    <button aria-label="Torch Toggle" id="torch-btn" type="button"
                            class="px-2.5 h-10 rounded-full bg-inverse-surface/70 backdrop-blur-md text-surface flex items-center gap-1 active:bg-surface/20 transition-colors">
                        <span class="material-symbols-outlined text-[18px] text-secondary-fixed">flashlight_on</span>
                        <span class="font-label-sm text-label-sm text-surface hidden sm:inline">Torch</span>
                    </button>
                    <button aria-label="Switch Camera" type="button"
                            class="w-10 h-10 rounded-full bg-inverse-surface/70 backdrop-blur-md text-surface flex items-center justify-center active:rotate-180 transition-transform duration-300">
                        <span class="material-symbols-outlined text-[20px]">flip_camera_ios</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Viewfinder centre reticle -->
        <div class="relative z-10 flex flex-col items-center justify-center w-full my-auto px-4">
            <div class="relative w-[272px] h-[272px] rounded-3xl overflow-hidden shadow-2xl bg-inverse-surface/20 backdrop-blur-[2px]">

                <!-- Corner brackets: geometric pills, no borders -->
                <div class="absolute top-2 left-2 w-8 h-2 rounded-full bg-primary-fixed"></div>
                <div class="absolute top-2 left-2 h-8 w-2 rounded-full bg-primary-fixed"></div>
                <div class="absolute top-2 right-2 w-8 h-2 rounded-full bg-primary-fixed"></div>
                <div class="absolute top-2 right-2 h-8 w-2 rounded-full bg-primary-fixed"></div>
                <div class="absolute bottom-2 left-2 w-8 h-2 rounded-full bg-primary-fixed"></div>
                <div class="absolute bottom-2 left-2 h-8 w-2 rounded-full bg-primary-fixed"></div>
                <div class="absolute bottom-2 right-2 w-8 h-2 rounded-full bg-primary-fixed"></div>
                <div class="absolute bottom-2 right-2 h-8 w-2 rounded-full bg-primary-fixed"></div>

                <!-- Donor pass inside the frame -->
                <div class="absolute inset-4 rounded-2xl bg-surface flex flex-col items-center justify-center p-3 text-center shadow-inner overflow-hidden">
                    <div class="flex items-center gap-1 text-primary mb-1">
                        <span class="material-symbols-outlined text-[16px]">volunteer_activism</span>
                        <span class="font-label-sm text-label-sm font-semibold tracking-wider uppercase">Hiba Pass • হীবা পাস</span>
                    </div>

                    <!-- Stylised pass glyph (decorative: the real payload is qr_auth_token) -->
                    <div class="w-28 h-28 bg-surface-container-low rounded-xl p-2 flex flex-col items-center justify-between shadow-sm relative">
                        <div class="grid grid-cols-4 gap-1 w-full h-full p-1">
                            <div class="bg-primary rounded-xs"></div>
                            <div class="bg-on-surface rounded-xs"></div>
                            <div class="bg-on-surface rounded-xs"></div>
                            <div class="bg-primary rounded-xs"></div>
                            <div class="bg-primary rounded-xs col-span-2"></div>
                            <div class="bg-on-surface rounded-xs col-span-2"></div>
                            <div class="bg-on-surface rounded-xs"></div>
                            <div class="bg-primary rounded-xs"></div>
                            <div class="bg-primary rounded-xs"></div>
                            <div class="bg-on-surface rounded-xs"></div>
                            <div class="bg-primary rounded-xs"></div>
                            <div class="bg-on-surface rounded-xs col-span-2"></div>
                            <div class="bg-primary rounded-xs"></div>
                        </div>
                        <div class="absolute inset-0 flex items-center justify-center">
                            <div class="w-7 h-7 rounded-lg bg-surface flex items-center justify-center shadow-md">
                                <span class="material-symbols-outlined text-primary text-[18px]">favorite</span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-2 flex flex-col items-center">
                        {{-- The QR carries the token; the 6-digit code stays out of sight on this screen
                             and is shown on the keypad where the person holding the gift expects it. --}}
                        <span class="font-label-sm text-label-sm text-on-surface-variant font-medium">
                            পাস #{{ str_pad((string) $handover->id, 4, '0', STR_PAD_LEFT) }} · কোড লুকানো
                        </span>
                        <span class="font-bilingual-hint text-bilingual-hint text-primary font-semibold">দাতা: {{ $handover->donor?->name ?? '—' }}</span>
                    </div>
                </div>

                <!-- Animated scanner beam -->
                <div class="absolute left-0 right-0 h-1 bg-gradient-to-r from-transparent via-primary-fixed to-transparent opacity-90 shadow-[0_0_12px_#81d7bc] animate-[bounce_2.5s_infinite]"></div>

                <!-- Detection flash -->
                <div class="absolute inset-0 bg-primary/10 pointer-events-none animate-pulse"></div>
            </div>

            <!-- Recognition badge — only true when a token really arrived and matched -->
            @if($matched)
                <div class="mt-3 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-primary text-on-primary shadow-lg">
                    <span class="material-symbols-outlined text-[16px] text-primary-fixed">verified</span>
                    <span class="font-label-md text-label-md font-semibold">Pass Detected • কোড সনাক্ত হয়েছে</span>
                </div>
            @else
                <div class="mt-3 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-inverse-surface/80 text-surface shadow-lg">
                    <span class="material-symbols-outlined text-[16px]">qr_code_scanner</span>
                    <span class="font-label-md text-label-md font-semibold">স্ক্যানার প্রস্তুত • দাতার পাসটি ফ্রেমে ধরুন</span>
                </div>
            @endif

            <div class="mt-2 flex flex-col items-center gap-0.5 text-center">
                <p class="font-body-sm text-body-sm text-surface font-medium drop-shadow">
                    Align {{ $handover->donor?->name ?? 'the donor' }}'s screen inside frame • কোডটি ফ্রেমের মাঝে রাখুন
                </p>
                <div class="flex items-center gap-1.5 text-surface-variant/80 font-label-sm text-label-sm">
                    <span class="material-symbols-outlined text-[14px]">vibration</span>
                    <span>Haptic vibration confirmed on match • রোদেও স্বয়ংক্রিয় স্ক্যান</span>
                </div>
            </div>
        </div>

        <div class="h-6 relative z-0"></div>
    </div>

    <!-- Bottom sheet / match card -->
    <div class="relative z-20 w-full bg-surface-container-lowest rounded-t-3xl shadow-[0_-12px_30px_rgba(15,23,42,0.18)] p-gutter-mobile flex flex-col gap-space-md -mt-4">

        <div class="w-12 h-1.5 rounded-full bg-outline-variant/50 self-center"></div>

        @if($errors->any())
            <div class="rounded-xl bg-error-container px-3 py-2 font-label-sm text-label-sm text-on-error-container">
                {{ $errors->first() }}
            </div>
        @endif

        <!-- Match header -->
        <div class="flex items-center justify-between gap-2">
            <div class="flex items-center gap-2.5 min-w-0">
                <div class="w-9 h-9 rounded-full bg-primary-fixed flex items-center justify-center text-on-primary-fixed shrink-0">
                    <span class="material-symbols-outlined text-[20px]">check_circle</span>
                </div>
                <div class="flex flex-col min-w-0">
                    <span class="font-title-sm text-title-sm text-on-surface">{{ $matched ? 'QR Code Matched!' : 'QR এখনো পড়া হয়নি · Not scanned yet' }}</span>
                    <span class="font-bilingual-hint text-bilingual-hint text-primary font-medium">
                        {{ $matched ? 'হস্তান্তর পাস সফলভাবে পাওয়া গেছে' : 'নিচে কোড লিখে হস্তান্তর শেষ করতে পারবেন' }}
                    </span>
                </div>
            </div>
            <div class="px-2.5 py-1 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm font-semibold flex items-center gap-1 shrink-0">
                <span class="material-symbols-outlined text-[14px]">nest_eco_leaf</span>
                <span>Table #{{ $spot }}</span>
            </div>
        </div>

        <!-- Item & donor card -->
        <div class="bg-surface-container-low rounded-2xl p-space-sm flex items-center gap-3">
            <div class="w-16 h-16 rounded-xl bg-cover bg-center shrink-0 shadow-sm"
                 style="background-image: url('{{ $handover->listing?->primaryPhoto() ?? '/images/b9f344265b98.jpg' }}')"></div>
            <div class="flex flex-col min-w-0 flex-1">
                <div class="flex items-center gap-1 min-w-0">
                    <span class="px-1.5 py-0.5 rounded-md bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm font-semibold text-[10px] shrink-0">GIFT</span>
                    <h2 class="font-title-sm text-title-sm text-on-surface truncate">{{ $handover->listing?->title ?? 'Listing removed' }}</h2>
                </div>
                <p class="font-body-sm text-body-sm text-on-surface-variant truncate">
                    {{ $handover->listing?->categoryLabel() ?? '—' }} • {{ $handover->listing?->conditionLabel() ?? '—' }}
                </p>
                <div class="flex items-center gap-1.5 mt-0.5 text-on-surface-variant min-w-0">
                    <span class="font-label-sm text-label-sm font-medium text-on-surface truncate">{{ $handover->donor?->name ?? '—' }}</span>
                    <span class="w-1 h-1 rounded-full bg-outline-variant shrink-0"></span>
                    <span class="font-label-sm text-label-sm text-secondary font-semibold truncate">{{ $handover->safeHub?->ward?->name_en ?? 'Neighbour' }}</span>
                </div>
            </div>
        </div>

        <!-- Handover code — the 6 digits are typed here, so they must be inside the form that
             posts to handovers.verify. ধাপ E: the field used to sit outside every form. -->
        <form method="POST" action="{{ route('handovers.verify', $handover) }}" class="flex flex-col gap-1.5">
            @csrf
            <div class="flex items-center justify-between px-1">
                <span class="font-label-sm text-label-sm text-on-surface-variant">Verified Handover Code</span>
                <span class="font-bilingual-hint text-bilingual-hint text-primary-container font-medium">{{ $matched ? 'পাস মিলেছে — কোড লিখে শেষ করুন' : 'কোড হাতে লিখে যাচাই হবে' }}</span>
            </div>
            <p class="font-body-sm text-body-sm text-on-surface-variant px-1">
                এই স্ক্রিনে কোডটি দেখানো হয় না — কেউ পাশ থেকে দেখে ফেলতে পারে। দাতা নিজের পাস খুলে ছয়টি
                সংখ্যা বলবেন, সেটি নিচের ঘরে লিখুন; সংখ্যাটা দুই পক্ষের সম্মতিতেই মিলবে।
            </p>
            <input name="pin" required inputmode="numeric" pattern="[0-9]{6}" autocomplete="one-time-code" placeholder="• • • • • •"
                   class="w-full h-12 rounded-xl bg-surface-container-low text-center font-title-md text-title-md tracking-[0.4em] text-on-surface"/>
            <p class="font-label-sm text-label-sm text-on-surface-variant px-1">QR স্ক্যান হলো — কোড ছাড়া শেষ ধাপ সম্ভব নয়।</p>

        <!-- Mediator tag -->
        @if($handover->mediator)
            <div class="flex items-center gap-2 px-3 py-2 rounded-xl bg-surface-container">
                <span class="material-symbols-outlined text-[18px] text-primary shrink-0">handshake</span>
                <p class="font-label-sm text-label-sm text-on-surface-variant">
                    On-site park mediator <strong class="text-on-surface">{{ $handover->mediator->name }}</strong> present at Table #{{ $spot }} for safe handover.
                </p>
            </div>
        @endif

        <!-- Actions -->
        <div class="flex flex-col gap-2 pt-1">
                <button type="submit"
                        class="w-full h-12 rounded-xl bg-primary text-on-primary font-label-lg text-label-lg font-semibold flex items-center justify-center gap-2 shadow-md active:bg-primary-container active:scale-[0.99] transition-all">
                    <span>Confirm Handover &amp; Say Thanks</span>
                    <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                </button>
        </form>

            <a href="{{ route('handovers.pin', $handover) }}"
               class="w-full h-10 rounded-xl bg-surface-container-low text-on-surface font-label-md text-label-md font-medium flex items-center justify-center gap-1.5 active:bg-surface-container transition-colors">
                <span class="material-symbols-outlined text-[16px]">dialpad</span>
                <span>Switch to Manual PIN Keypad (কীপ্যাডে লিখুন)</span>
            </a>
        </div>

        <!-- Glare footnote -->
        <div class="pt-1 text-center">
            <p class="font-bilingual-hint text-bilingual-hint text-outline">
                রোদে পড়তে অসুবিধা? {{ $handover->donor?->name ?? 'দাতা' }}-কে বলুন নিজের পাস খুলে কোডটি বলতে —
                কোড কখনো স্ক্রিনে ছাপা হয় না, তাই কেউ আড়ি পেতে শিখে ফেলতে পারে না.
            </p>
        </div>
    </div>
</div>
@endsection
