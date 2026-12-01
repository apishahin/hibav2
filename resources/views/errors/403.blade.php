{{--
    ৪০৩ — error_403_hiba.

    "সুরক্ষিত নাগরিক অঞ্চল" — restricted civic territory. The design explains
    the gate, offers the two legitimate ways through (sign in / request mediator
    approval), shows the session reference and prints the reason diagnostics, so
    a neighbour is never left guessing why the door closed.
--}}
@extends('layouts.app')

@section('title', '৪০৩ · সুরক্ষিত নাগরিক অঞ্চল · Hiba')

@section('immersive', true)

@php
    $sessionRef = '#HB-SEC-403-'.(auth()->check() ? str_pad((string) auth()->id(), 3, '0', STR_PAD_LEFT) : 'GUEST');
    $reason = $exception->getMessage() ?: null;
@endphp

@section('content')
<div class="min-h-screen w-full bg-gradient-to-b from-surface-container via-surface to-background">

    <header class="w-full border-b border-outline-variant/40 bg-surface/70 backdrop-blur-xl">
        <div class="max-w-[1280px] mx-auto px-gutter-mobile lg:px-margin h-16 flex items-center justify-between gap-space-sm">
            <a href="{{ route('home') }}" class="flex items-center gap-space-xs min-w-0">
                <span class="w-9 h-9 rounded-lg bg-primary text-on-primary flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[20px]">volunteer_activism</span>
                </span>
                <span class="flex flex-col min-w-0">
                    <span class="font-title-sm text-title-sm text-primary font-bold truncate">Hiba · হীবা</span>
                    <span class="font-bilingual-hint text-[11px] text-on-surface-variant truncate">নাগরিক প্রোটোকল: স্তর ৩ সুরক্ষা ব্যবস্থা</span>
                </span>
            </a>
            <span class="shrink-0 inline-flex items-center gap-1.5 px-space-sm py-space-xs rounded-full bg-surface-container-lowest shadow-sm font-label-sm text-label-sm text-on-surface-variant">
                <span class="material-symbols-outlined text-primary text-[16px]">verified_user</span> gshield
            </span>
        </div>
    </header>

    <main class="max-w-[1080px] mx-auto px-gutter-mobile lg:px-margin py-space-xl lg:py-space-2xl flex flex-col gap-space-lg">

        {{-- Gate --}}
        <section class="relative overflow-hidden rounded-2xl bg-surface-container-lowest shadow-sm p-space-lg lg:p-space-xl">
            <div class="absolute -right-16 -top-16 w-64 h-64 rounded-full bg-tertiary-fixed/40 blur-3xl pointer-events-none"></div>
            <div class="relative z-10 flex flex-col gap-space-sm max-w-3xl">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-tertiary">gshield</span>
                    <span class="font-label-sm text-label-sm uppercase tracking-widest text-tertiary font-bold">৪০৩ · HTTP Error</span>
                </div>
                <h1 class="font-headline-lg text-headline-lg text-on-surface font-bold tracking-tight">
                    ৪০৩: সুরক্ষিত নাগরিক অঞ্চল
                </h1>
                <p class="font-title-sm text-title-sm text-primary-container font-semibold">
                    মর্যাদা ও বিশ্বাস নীতি — প্রবেশের অনুমতি সংরক্ষিত বা নাগরিক যাচাইকরণ আবশ্যক
                </p>
                <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">
                    HTTP Error 403 • Restricted Civic Territory &amp; Mutual Trust Barrier
                </p>
                <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
                    এই অংশটি কেবল নির্ধারিত অন-ডিউটি ওয়ার্ড মিডিয়েটর অথবা নির্দিষ্ট হস্তান্তরের অংশীদার (দাতা ও গ্রহীতা)-দের গোপনীয়তা সুরক্ষার জন্য সংরক্ষিত। হীবা প্ল্যাটফর্ম কারও সম্মানহানি না করে নাগরিক তথ্যের পূর্ণ আমানত বজায় রাখতে প্রতিশ্রুতিবদ্ধ।
                </p>
                <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">
                    যদি আপনার কোনো সক্রিয় হ্যান্ডওভার থাকে, তবে সঠিক ৬-ডিজিট কোড এবং নিবন্ধিত অ্যাকাউন্ট দিয়ে সাইন-ইন নিশ্চিত করে পুনরায় চেষ্টা করুন।
                </p>

                <div class="flex flex-col sm:flex-row gap-space-sm pt-space-xs">
                    <a href="{{ auth()->check() ? route('dashboard') : route('login') }}"
                       class="inline-flex items-center justify-center gap-2 px-space-md py-space-sm rounded-lg bg-primary text-on-primary font-label-lg text-label-lg shadow-sm hover:bg-primary-container transition-colors">
                        <span class="material-symbols-outlined text-[18px]">login</span>
                        {{ auth()->check() ? 'আপনার ড্যাশবোর্ডে যান' : 'আপনার সদস্য অ্যাকাউন্টে লগইন করুন (Sign In)' }}
                    </a>
                    <a href="{{ route('safety.report', ['target' => 'chat']) }}"
                       class="inline-flex items-center justify-center gap-2 px-space-md py-space-sm rounded-lg bg-surface-container text-on-surface font-label-lg text-label-lg hover:bg-surface-container-high transition-colors">
                        <span class="material-symbols-outlined text-[18px]">how_to_reg</span>
                        মিডিয়েটর অনুমোদন অনুরোধ করুন
                    </a>
                    <a href="{{ route('home') }}"
                       class="inline-flex items-center justify-center gap-2 px-space-md py-space-sm rounded-lg text-on-surface-variant font-label-lg text-label-lg hover:bg-surface-container transition-colors">
                        <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                        নিরাপদ ড্যাশবোর্ডে ফিরে যান
                    </a>
                </div>

                <p class="font-label-sm text-label-sm text-on-surface-variant pt-space-xs">
                    Session Ref: <span class="font-mono text-on-surface">{{ $sessionRef }}</span>
                </p>
            </div>
        </section>

        {{-- Three reassurance chips --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-space-sm">
            @foreach([
                ['lock_clock', 'নিরাপত্তা মেয়াদ', '১৫ মিনিট লকআউট'],
                ['diversity_3', 'সক্রিয় পিয়ার গার্ড', 'ওয়ার্ড ১৫ ঢাকা'],
                ['handshake', 'নিশ্চিত বিনিময়', 'শতভাগ অবাণিজ্যিক'],
            ] as [$icon, $label, $value])
                <div class="flex items-center gap-2.5 p-space-md rounded-xl bg-surface-container-lowest shadow-sm">
                    <span class="w-9 h-9 rounded-lg bg-surface-container flex items-center justify-center text-primary shrink-0">
                        <span class="material-symbols-outlined text-[18px]">{{ $icon }}</span>
                    </span>
                    <div class="min-w-0">
                        <p class="font-label-sm text-label-sm text-on-surface-variant truncate">{{ $label }}</p>
                        <p class="font-label-md text-label-md text-on-surface font-semibold truncate">{{ $value }}</p>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Reason diagnostics --}}
        <section class="rounded-2xl bg-surface-container-lowest shadow-sm p-space-lg">
            <div class="flex items-center gap-2 mb-space-md">
                <span class="material-symbols-outlined text-primary">troubleshoot</span>
                <h2 class="font-title-md text-title-md text-on-surface font-bold">সম্ভাব্য কারণসমূহ (Reason Diagnostics)</h2>
                <span class="ml-auto px-2 py-0.5 rounded-full bg-surface-container font-label-sm text-label-sm text-on-surface-variant">স্বয়ংক্রিয় চেক</span>
            </div>

            <ul class="flex flex-col divide-y divide-outline-variant/40">
                @foreach([
                    ['অননুমোদিত মিডিয়েটর ডেস্ক প্রবেশ', 'আপনি মিডিয়েটর ডেস্কে প্রবেশের চেষ্টা করছেন কিন্তু আপনার বর্তমান অ্যাকাউন্টে স্বেচ্ছাসেবী ওয়ার্ড মিডিয়েটর অনুমতি সক্রিয় নেই।'],
                    ['ব্যক্তিগত হস্তান্তর বা গোপন চ্যাট লিংক', 'এই উপহার বা হস্তান্তরের হ্যান্ডঅভার পাসটি নির্দিষ্ট দুইজন সদস্যের মধ্যে এনক্রিপ্ট করা ও সুরক্ষিত। তৃতীয় পক্ষের অ্যাক্সেস সীমাবদ্ধ।'],
                    ['অপেক্ষমাণ ওটিপি বা ফোন যাচাইকরণ', 'অ্যাকাউন্টের সাময়িক নিরাপত্তা যাচাইকরণ (SMS OTP) স্থগিত অবস্থায় রয়েছে। নিরাপদ লেনদেনের স্বার্থে পরিচয় নিশ্চিতকরণ আবশ্যক।'],
                ] as [$title, $body])
                    <li class="flex items-start gap-space-sm py-space-sm">
                        <span class="material-symbols-outlined text-secondary text-[20px] shrink-0">emergency_home</span>
                        <div class="min-w-0">
                            <p class="font-label-lg text-label-lg text-on-surface font-semibold">{{ $title }}</p>
                            <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">{{ $body }}</p>
                        </div>
                    </li>
                @endforeach
            </ul>

            @if($reason)
                {{-- Only shown when the framework supplies a specific reason. --}}
                <p class="mt-space-sm px-space-sm py-2 rounded-lg bg-error-container/50 text-on-error-container font-label-sm text-label-sm break-words">
                    {{ $reason }}
                </p>
            @endif

            <div class="mt-space-md flex items-start gap-2 p-space-sm rounded-xl bg-primary-fixed/40">
                <span class="material-symbols-outlined text-on-primary-fixed text-[18px] shrink-0">verified</span>
                <p class="font-bilingual-hint text-bilingual-hint text-on-primary-fixed">
                    হীবা কোনো সদস্যের সুযোগ ব্লক করার উদ্দেশ্যে এটি করে না; এটি স্রেফ তথ্য আমানতের বিধান।
                </p>
            </div>
        </section>

        {{-- Support desk --}}
        <section class="flex flex-col sm:flex-row sm:items-center gap-space-md rounded-2xl bg-primary text-on-primary p-space-lg">
            <div class="flex items-start gap-2.5 min-w-0 flex-1">
                <span class="material-symbols-outlined shrink-0">contact_support</span>
                <div class="min-w-0">
                    <p class="font-title-sm text-title-sm font-bold">নাগরিক সহায়তা ডেস্ক</p>
                    <p class="font-bilingual-hint text-bilingual-hint text-on-primary/85">
                        আপনার অ্যাকাউন্টে কোনো বিভ্রান্তি হলে সরাসরি স্থানীয় ওয়ার্ড ১৫ সমন্বয়কের সাথে কথা বলুন অথবা জরুরি হেল্পলাইনে সংযোগ স্থাপন করুন।
                    </p>
                </div>
            </div>
            <a href="{{ route('safety.centre') }}"
               class="shrink-0 inline-flex items-center justify-center gap-2 px-space-md py-space-sm rounded-lg bg-surface-container-lowest text-primary font-label-lg text-label-lg">
                <span class="material-symbols-outlined text-[18px]">phone_in_talk</span>
                টোল-ফ্রি হেল্পলাইন · ১৬২৪৮
            </a>
        </section>
    </main>
</div>
@endsection
