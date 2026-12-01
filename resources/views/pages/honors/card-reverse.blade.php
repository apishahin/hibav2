@extends('layouts.app')

@section('title', 'Mediator Card · Reverse Charter · Hiba')

@section('content')
@php
    $license = $honors->license ?? 'HIB-MED-'.now()->year.'-DH15';
    // Serial in the design's own shape: MED-DH15-2024-0842-REV
    $reverseSerial = $honors->reverseSerial();
    $wardLabel = $honors->wardLabel();
@endphp

<div class="flex flex-col w-full max-w-[480px] mx-auto pb-safe">

    {{-- Drawer header --}}
    <div class="px-gutter-mobile pt-space-md flex items-center gap-space-sm">
        <a href="{{ route('honors.show') }}"
           class="min-w-[44px] min-h-[44px] flex items-center justify-center rounded-full bg-surface-container-lowest text-on-surface-variant shadow-sm shrink-0"
           aria-label="Close reverse charter">
            <span class="material-symbols-outlined text-[22px]">close</span>
        </a>
        <div class="flex flex-col min-w-0">
            <h1 class="font-title-md text-title-md text-on-surface font-bold truncate">Mediator Card Reverse</h1>
            <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant truncate">হীবা মধ্যস্থতাকারী কার্ড</span>
        </div>
    </div>

    {{-- Front / back toggle --}}
    <div class="px-gutter-mobile pt-space-md">
        <div class="flex gap-1.5 p-1 bg-surface-container-low rounded-lg">
            <a href="{{ route('honors.show') }}"
               class="flex-1 py-1.5 rounded-md font-label-sm text-label-sm font-semibold text-on-surface-variant flex items-center justify-center gap-1">
                <span class="material-symbols-outlined text-[14px]">badge</span>Front side
            </a>
            <span class="flex-1 py-1.5 rounded-md bg-surface-container-lowest text-primary shadow-sm font-label-sm text-label-sm font-semibold flex items-center justify-center gap-1">
                <span class="material-symbols-outlined text-[14px]">3d_rotation</span>Back / Charter
            </span>
        </div>
        <p class="font-bilingual-hint text-[11px] text-on-surface-variant text-center mt-2">
            পরিচয়পত্রের বিপরীত পিঠ • নাগরিক চার্টার ও নীতিমালা
        </p>
    </div>

    {{-- The card reverse --}}
    <div class="px-gutter-mobile pt-space-md">
        <div class="rounded-2xl overflow-hidden shadow-xl bg-primary text-on-primary">
            {{-- tap-nfc strip --}}
            <div class="flex items-center justify-between px-space-md py-2 bg-primary-container">
                <span class="flex items-center gap-1.5 min-w-0">
                    <span class="material-symbols-outlined text-[16px] text-on-primary-container shrink-0">contactless</span>
                    <span class="font-label-sm text-[9px] font-bold tracking-wider text-on-primary-container truncate min-w-0">CIVIC TAP-NFC • OFFLINE SYNC</span>
                </span>
                <span class="px-1.5 py-0.5 rounded bg-on-primary/15 font-label-sm text-[9px] font-bold tracking-wider">ENCRYPTED</span>
            </div>

            <div class="px-space-md py-space-md flex flex-col gap-space-sm">
                <div class="flex items-start justify-between gap-2">
                    <div class="flex flex-col min-w-0 flex-1">
                        <span class="font-label-sm text-[10px] tracking-[0.18em] font-bold text-on-primary-container">HIBA CIVIC TRUST NETWORK</span>
                        <span class="font-title-sm text-[15px] leading-5 font-bold text-on-primary truncate pr-1">DHAKA WARD 15 • DHANMONDI</span>
                        <span class="font-bilingual-hint text-[10px] text-on-primary/70">পারস্পরিক নাগরিক সংহতি চার্টার ও আচরণবিধি</span>
                    </div>
                    <div class="w-11 h-11 rounded-full border-2 border-on-primary/40 flex items-center justify-center shrink-0 ml-1">
                        <div class="flex flex-col items-center">
                            <span class="material-symbols-outlined text-[16px] text-on-primary">verified</span>
                            <span class="font-label-sm text-[7px] font-bold tracking-widest">SEAL</span>
                        </div>
                    </div>
                </div>

                <div class="h-px bg-on-primary/20"></div>

                <div class="flex flex-col gap-2.5">
                    <div class="flex items-center justify-between gap-2">
                        <h2 class="font-label-md text-label-md font-bold text-on-primary">Five Mediator Obligations</h2>
                        <span class="font-bilingual-hint text-[10px] text-on-primary-container font-semibold shrink-0">পাঁচটি অঙ্গীকার</span>
                    </div>

                    @foreach([
                        ['Zero Means-Testing', 'মর্যাদাপূর্ণ সমতা', 'Never ask for proof of poverty, income certificates or intrusive family questions. Mutual gifting is dignified neighbourly sharing.'],
                        ['Absolute Non-Monetary Stewardship', 'অর্থহীন সেবা', 'Strictly refuse cash tips, delivery fees or favours in exchange for mediation. All community mediation is unconditional and voluntary.'],
                        ['Neutral Ground Priority', 'নিরপেক্ষ কেন্দ্র', 'Conduct handovers at designated civic spots during daylight hours only.'],
                        ['Privacy Shield Guarantee', 'গোপনীয়তা রক্ষা', 'Protect neighbour telephone numbers, home addresses and private messages. Never publish photos without mutual affirmative consent.'],
                        ['Peaceful Conciliation & Respect', 'পারস্পরিক সম্মান', 'Handle scheduling mismatches or condition disputes with patience, quiet diplomacy and neighbourly generosity.'],
                    ] as $i => [$title, $bn, $copy])
                        <div class="flex items-start gap-2">
                            <span class="w-5 h-5 rounded-full bg-on-primary text-primary flex items-center justify-center font-label-sm text-[10px] font-bold shrink-0">{{ $i + 1 }}</span>
                            <div class="flex flex-col min-w-0">
                                <span class="font-label-sm text-[11px] font-bold text-on-primary">{{ $title }}</span>
                                <span class="font-bilingual-hint text-[10px] text-on-primary-container">{{ $bn }}</span>
                                <span class="font-bilingual-hint text-[10px] leading-4 text-on-primary/75 mt-0.5">{{ $copy }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="h-px bg-on-primary/20"></div>

                {{-- Dispatch + registrar --}}
                <div class="flex items-center justify-between gap-2">
                    <div class="flex items-center gap-1.5 min-w-0">
                        <span class="material-symbols-outlined text-[16px] text-on-primary-container shrink-0">phone_in_talk</span>
                        <div class="flex flex-col min-w-0">
                            <span class="font-label-md text-label-md font-bold text-on-primary">16263</span>
                            <span class="font-label-sm text-[9px] text-on-primary/70">(24/7 Free)</span>
                        </div>
                    </div>
                    <div class="flex flex-col items-end min-w-0">
                        <span class="font-label-sm text-[10px] font-semibold text-on-primary truncate">Registrar, Ward 15 Mutual Trust</span>
                        <span class="font-bilingual-hint text-[9px] text-on-primary/70 truncate">ঢাকা নাগরিক সাধারণ ট্রাস্ট</span>
                    </div>
                    <span class="w-9 h-9 rounded-lg bg-on-primary/15 flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[18px] text-on-primary">local_police</span>
                    </span>
                </div>

                <div class="flex items-center justify-between gap-2 pt-0.5">
                    <span class="font-label-sm text-[9px] tracking-wider font-semibold text-on-primary/70 truncate">{{ $reverseSerial }} • ENCRYPTED ID</span>
                    <span class="font-label-sm text-[9px] font-bold text-on-primary-container shrink-0">Civic Certified</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Actions --}}
    <div class="px-gutter-mobile pt-space-lg flex flex-col gap-space-sm">
        <a href="{{ route('honors.show') }}"
           class="w-full py-3 rounded-lg bg-primary-container text-on-primary font-label-lg text-label-lg shadow-sm flex items-center justify-center gap-2">
            <span class="material-symbols-outlined text-[20px]">flip_camera_android</span>
            <span>Flip to Front Side (সামনের পিঠ দেখুন)</span>
        </a>
        <div class="grid grid-cols-2 gap-space-sm">
            <a href="{{ route('honors.show') }}#view-card"
               class="h-11 rounded-lg bg-surface-container-high text-on-surface font-label-md text-label-md font-semibold flex items-center justify-center gap-1.5">
                <span class="material-symbols-outlined text-[18px]">account_balance_wallet</span>
                Add to Wallet
            </a>
            <a href="{{ route('honors.certificate') }}" target="_blank" rel="noopener"
               class="h-11 rounded-lg bg-surface-container-high text-on-surface font-label-md text-label-md font-semibold flex items-center justify-center gap-1.5">
                <span class="material-symbols-outlined text-[18px]">download</span>
                Charter PDF
            </a>
        </div>
    </div>

    {{-- Mutual recognition --}}
    <div class="px-gutter-mobile pt-space-md pb-space-lg">
        <div class="bg-surface-container-low rounded-xl p-space-md flex items-start gap-2.5">
            <span class="material-symbols-outlined text-[18px] text-primary shrink-0">verified_user</span>
            <div class="flex flex-col gap-1 min-w-0">
                <span class="font-label-md text-label-md font-semibold text-on-surface">Civic Mutual Recognition</span>
                <span class="font-bilingual-hint text-[11px] leading-4 text-on-surface-variant">
                    This physical pass is recognised by {{ $wardLabel }} community centres, partner tea kiosks and
                    local neighbourhood watches, so exchanges stay safe and dignified without bureaucratic friction.
                </span>
                <span class="font-bilingual-hint text-[11px] leading-4 text-primary">
                    ধানমন্ডি ওয়ার্ডের কমিউনিটি সেন্টার এবং অনুমোদিত চা-স্টলে এই পরিচয়পত্রটি গ্রাহ্য ও সম্মানিত।
                </span>
            </div>
        </div>
    </div>
</div>
@endsection
