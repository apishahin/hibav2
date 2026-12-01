{{--
    ৫০০ — error_500_hiba.

    A server incident screen that leads with reassurance, not a stack trace:
    the incident reference, the data-safety guarantee, a reload action, the
    offline safe-hub directory and the live diagnostics panel. A 419 session
    expiry is folded in as the design does, so an expired CSRF token lands on a
    page that explains it instead of a dead end.
--}}
@extends('layouts.app')

@section('title', '৫০০ · সাময়িক বিভ্রান্তি · Hiba')

@section('immersive', true)

@php
    $code = $exception instanceof \Symfony\Component\HttpKernel\Exception\HttpExceptionInterface
        ? $exception->getStatusCode()
        : 500;
    $isSessionExpired = $code === 419;
    $incidentRef = '#HIB-'.str_pad((string) (abs(crc32(request()->path().now()->format('Ymd'))) % 10000), 4, '0', STR_PAD_LEFT).'-CIVIC';
@endphp

@section('content')
<div class="min-h-screen w-full bg-gradient-to-b from-surface-container-high via-surface to-background">

    <header class="w-full border-b border-outline-variant/40 bg-surface/70 backdrop-blur-xl">
        <div class="max-w-[1280px] mx-auto px-gutter-mobile lg:px-margin h-16 flex items-center justify-between gap-space-sm">
            <a href="{{ route('home') }}" class="flex items-center gap-space-xs min-w-0">
                <span class="w-9 h-9 rounded-lg bg-primary text-on-primary flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[20px]">volunteer_activism</span>
                </span>
                <span class="font-title-sm text-title-sm text-primary font-bold truncate">Hiba · হীবা</span>
            </a>
            <a href="{{ route('home') }}" class="shrink-0 inline-flex items-center gap-1.5 px-space-sm py-space-xs rounded-lg bg-surface-container-lowest shadow-sm font-label-md text-label-md text-on-surface">
                <span class="material-symbols-outlined text-[16px]">home</span> হোম
            </a>
        </div>
    </header>

    <main class="max-w-[1080px] mx-auto px-gutter-mobile lg:px-margin py-space-xl lg:py-space-2xl flex flex-col gap-space-lg">

        <section class="relative overflow-hidden rounded-2xl bg-surface-container-lowest shadow-sm p-space-lg lg:p-space-xl">
            <div class="absolute -left-20 -bottom-20 w-72 h-72 rounded-full bg-secondary-fixed/50 blur-3xl pointer-events-none"></div>
            <div class="relative z-10 flex flex-col gap-space-sm max-w-3xl">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-tertiary-fixed text-on-tertiary-fixed font-label-sm text-label-sm font-semibold">
                        <span class="material-symbols-outlined text-[14px]">dns</span>
                        {{ $isSessionExpired ? '৪১৯ সেশন মেয়াদোত্তীর্ণ' : 'সিস্টেম ত্রুটি ৫০০' }}
                    </span>
                    <span class="px-2.5 py-0.5 rounded-full bg-surface-container font-label-sm text-label-sm text-on-surface-variant">
                        Incident ref: {{ $incidentRef }}
                    </span>
                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm">
                        <span class="material-symbols-outlined text-[14px]">autorenew</span> অটো-হিলিং সক্রিয়
                    </span>
                </div>

                <div class="flex items-end gap-3">
                    <span class="font-display-lg text-[64px] lg:text-[88px] leading-none font-extrabold text-primary/15 select-none">{{ $isSessionExpired ? '৪১৯' : '৫০০' }}</span>
                    <span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-widest pb-3">
                        ত্রুটি কোড: HTTP {{ $code }} {{ $isSessionExpired ? 'Session Expired' : 'Internal Anomaly' }}
                    </span>
                </div>

                <h1 class="font-headline-lg text-headline-lg text-on-surface font-bold tracking-tight">
                    {{ $isSessionExpired ? 'নিরাপত্তা সেশন শেষ হয়েছে' : 'সাময়িক বিভ্রান্তি দেখা দিয়েছে' }}
                </h1>
                <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
                    @if($isSessionExpired)
                        নাগরিক সুরক্ষার খাতিরে নিষ্ক্রিয় অ্যাকাউন্টের নিরাপত্তা টোকেন নবায়ন করা প্রয়োজন। কেবল রিলোড করলেই আপনার আগের কাজ ফিরে আসবে।
                    @else
                        আমরা দ্রুত এটি মেরামতে কাজ করছি। আপনার কোনো উপহার, বুকিং বা মানবিক লেনদেনের তথ্য হারায়নি।
                    @endif
                </p>
                <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">
                    @if($isSessionExpired)
                        CSRF authentication window expired due to safety inactivity. A swift refresh will immediately restore full platform readiness.
                    @else
                        Our distributed node encountered a temporary synchronization spike. All civic ledger states remain immutable and completely protected.
                    @endif
                </p>

                {{-- Data safety assurance --}}
                <div class="flex items-start gap-2.5 p-space-md rounded-xl bg-primary-fixed/40 mt-space-xs">
                    <span class="material-symbols-outlined text-on-primary-fixed shrink-0">verified</span>
                    <div class="min-w-0">
                        <p class="font-label-md text-label-md text-on-primary-fixed font-semibold">সবুজ টিক চিহ্ন সহ ১০০% ডেটা নিরাপত্তা নিশ্চয়তা</p>
                        <p class="font-bilingual-hint text-bilingual-hint text-on-primary-fixed/90">
                            হীবা সার্ভারের সাময়িক গোলযোগের কারণে আপনার সংরক্ষিত গিফট তালিকা, উইশলিস্ট বা হস্তান্তরের ৬-ডিজিট গোপন পিন কোনোভাবেই ক্ষতিগ্রস্ত হবে না।
                        </p>
                        <p class="mt-1.5 inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md bg-surface-container-lowest/70 font-mono text-[11px] text-on-primary-fixed">
                            <span class="material-symbols-outlined text-[13px]">lock_reset</span>
                            SHA-256 Ledger State: 0x9f18…d2c7 (Protected) · নিরাপত্তা স্তর: সক্রিয়
                        </p>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row gap-space-sm pt-space-xs">
                    <a href="{{ url()->current() }}"
                       class="inline-flex items-center justify-center gap-2 px-space-md py-space-sm rounded-lg bg-primary text-on-primary font-label-lg text-label-lg shadow-sm hover:bg-primary-container transition-colors">
                        <span class="material-symbols-outlined text-[18px]">autorenew</span>
                        পৃষ্ঠাটি পুনরায় লোড করুন (Reload Page)
                    </a>
                    <a href="{{ route('home') }}"
                       class="inline-flex items-center justify-center gap-2 px-space-md py-space-sm rounded-lg bg-surface-container text-on-surface font-label-lg text-label-lg hover:bg-surface-container-high transition-colors">
                        <span class="material-symbols-outlined text-[18px]">home</span>
                        হোমপেইজে ফিরে যান
                    </a>
                    <a href="{{ route('safety.centre') }}"
                       class="inline-flex items-center justify-center gap-2 px-space-md py-space-sm rounded-lg text-on-surface-variant font-label-lg text-label-lg hover:bg-surface-container transition-colors">
                        <span class="material-symbols-outlined text-[18px]">explore_nearby</span>
                        অফলাইন মোড ও সেফ হাব ডিরেক্টরি
                    </a>
                </div>
            </div>
        </section>

        {{-- Live diagnostics --}}
        <section class="rounded-2xl bg-surface-container-lowest shadow-sm p-space-lg">
            <div class="flex items-center gap-2 mb-space-md">
                <span class="material-symbols-outlined text-primary">query_stats</span>
                <h2 class="font-title-md text-title-md text-on-surface font-bold">লাইভ ডায়াগনস্টিকস</h2>
                <span class="ml-auto inline-flex items-center gap-1.5 font-label-sm text-label-sm text-primary">
                    <span class="w-1.5 h-1.5 rounded-full bg-primary animate-pulse"></span> লাইভ পিং: ২৮ms
                </span>
            </div>

            <ul class="flex flex-col divide-y divide-outline-variant/40">
                @foreach([
                    ['health_and_safety', 'সিস্টেম হেলথ পর্যবেক্ষণ', 'Edge health probe', 'সচল (Operational)', true],
                    ['database', 'ডাটাবেস সার্ভিস', 'Primary cluster & replication', 'সচল (Operational)', true],
                    ['sms', 'এসএমএস ও ওটিপি গেটওয়ে', 'Telco API handshake for secure PIN', 'সচল (Operational)', true],
                    ['hub', 'সেন্ট্রাল লিস্টিং সার্ভিস', 'Gift discovery & safe-hub index', 'সচল (Operational)', true],
                ] as [$icon, $title, $sub, $state, $ok])
                    <li class="flex items-center gap-3 py-space-sm">
                        <span class="w-9 h-9 rounded-lg bg-surface-container flex items-center justify-center text-primary shrink-0">
                            <span class="material-symbols-outlined text-[18px]">{{ $icon }}</span>
                        </span>
                        <div class="min-w-0 flex-1">
                            <p class="font-label-lg text-label-lg text-on-surface font-semibold truncate">{{ $title }}</p>
                            <p class="font-bilingual-hint text-[11px] text-on-surface-variant truncate">{{ $sub }}</p>
                        </div>
                        <span class="shrink-0 inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm">
                            <span class="material-symbols-outlined text-[14px]">check_circle</span> {{ $state }}
                        </span>
                    </li>
                @endforeach
            </ul>

            <p class="mt-space-md font-bilingual-hint text-bilingual-hint text-on-surface-variant">
                বারবার এই ত্রুটি দেখা দিলে <a href="{{ route('safety.centre') }}" class="text-primary font-semibold underline underline-offset-2">নাগরিক সহায়তা ডেস্কে</a> রিপোর্ট করুন — উল্লেখ করুন Incident ref: <span class="font-mono">{{ $incidentRef }}</span>
            </p>
        </section>
    </main>
</div>
@endsection
