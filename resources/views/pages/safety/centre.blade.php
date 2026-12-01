{{--
    হীবা নাগরিক সুরক্ষা ও মর্যাদা কেন্দ্র — safety_centre_safety_hiba.

    Trust bar → 24/7 monitoring promises → emergency & support lines →
    quick actions → safe-hub directory → my report tracker. The helpline and
    WhatsApp numbers below are the ones printed in the design export.
--}}
@extends('layouts.app')

@section('title', 'নাগরিক সুরক্ষা ও সেফটি সেন্টার · Safety Centre · Hiba')

@section('content')
<div class="flex flex-col w-full">
    <div class="max-w-[1280px] w-full mx-auto px-gutter-mobile lg:px-margin py-space-xl flex flex-col gap-space-lg">

        {{-- Breadcrumb --}}
        <nav class="flex items-center gap-space-xs text-on-surface-variant font-label-md text-label-md flex-wrap">
            <a class="hover:text-primary transition-colors flex items-center gap-1" href="{{ route('home') }}">
                <span class="material-symbols-outlined text-[16px]">home</span> হোম (Home)
            </a>
            <span class="material-symbols-outlined text-[14px]">chevron_right</span>
            <span class="text-primary font-semibold">নাগরিক সুরক্ষা ও সেফটি সেন্টার (Safety Centre)</span>
        </nav>

        {{-- Hero --}}
        <section class="relative overflow-hidden rounded-2xl bg-surface-container-lowest shadow-sm p-space-lg lg:p-space-xl">
            <div class="absolute -right-20 -top-24 w-80 h-80 rounded-full bg-primary-fixed/30 blur-3xl pointer-events-none"></div>
            <div class="relative z-10 flex flex-col gap-space-md max-w-3xl">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-primary/10 text-primary font-label-sm text-label-sm font-semibold w-fit">
                    <span class="material-symbols-outlined text-[14px]">verified_user</span>
                    এন্ড-টু-এন্ড এনক্রিপ্টেড কমিউনিকেশন • জিরো-সেল প্রাইভেসি পলিসি
                </span>
                <h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">হীবা নাগরিক সুরক্ষা ও মর্যাদা কেন্দ্র</h1>
                <p class="font-title-sm text-title-sm text-primary-container font-semibold">Civic Safety &amp; Dignity Hub</p>
                <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
                    পারস্পরিক শ্রদ্ধা, অহিংস আদান-প্রদান এবং নিঃশর্ত নিরাপত্তার একটি সুরক্ষিত বলয়। যেকোনো অসঙ্গতি, হয়রানি বা বাণিজ্যিক বিক্রির অপচেষ্টার বিরুদ্ধে আমরা সর্বদাই আপসহীন।
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-space-sm">
                    @foreach([
                        ['visibility', '২৪/৭ নাগরিক নজরদারি সক্রিয়'],
                        ['pin', '৬-ডিজিট কোড প্রোটোকল'],
                        ['no_photography', 'ছবি তোলার কঠোর নিষেধাজ্ঞা'],
                    ] as [$icon, $label])
                        <div class="flex items-center gap-2 px-3 py-2 rounded-xl bg-surface-container-low">
                            <span class="material-symbols-outlined text-primary text-[18px] shrink-0">{{ $icon }}</span>
                            <span class="font-label-md text-label-md text-on-surface leading-tight">{{ $label }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Emergency + support --}}
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-space-md">
            <div class="lg:col-span-5 rounded-2xl bg-tertiary text-on-tertiary p-space-lg flex flex-col gap-space-sm">
                <p class="font-label-sm text-label-sm uppercase tracking-widest text-on-tertiary/80">জরুরি সহায়তা ও হেল্পলাইন</p>
                <div class="flex items-start gap-3">
                    <span class="w-11 h-11 rounded-xl bg-on-tertiary/15 flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined">e911_emergency</span>
                    </span>
                    <div class="min-w-0">
                        <p class="font-label-md text-label-md text-on-tertiary/85">জরুরি নাগরিক কল — টোল ফ্রি জাতীয় হটলাইন</p>
                        <p class="font-headline-lg text-headline-lg font-bold tracking-tight">১৬২৪৪</p>
                        <p class="font-bilingual-hint text-bilingual-hint text-on-tertiary/80">24/7 Civic Support (Toll-Free)</p>
                    </div>
                </div>
                <div class="flex flex-wrap gap-2 pt-space-xs">
                    <a href="tel:16244" class="inline-flex items-center gap-1.5 px-space-md py-2 rounded-lg bg-surface-container-lowest text-tertiary font-label-md text-label-md font-semibold">
                        <span class="material-symbols-outlined text-[16px]">call</span> কল দিন
                    </a>
                    <a href="{{ route('safety.report', ['target' => 'chat']) }}" class="inline-flex items-center gap-1.5 px-space-md py-2 rounded-lg bg-on-tertiary/15 text-on-tertiary font-label-md text-label-md">
                        <span class="material-symbols-outlined text-[16px]">chat</span> WhatsApp হেল্প
                    </a>
                </div>
            </div>

            <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-space-md">
                {{-- Safe hub finder --}}
                <a href="{{ route('hubs.map') }}" class="flex flex-col gap-2 p-space-md rounded-2xl bg-surface-container-lowest shadow-sm hover:shadow-md transition-all">
                    <span class="w-10 h-10 rounded-xl bg-primary-fixed text-on-primary-fixed flex items-center justify-center">
                        <span class="material-symbols-outlined text-[20px]">near_me</span>
                    </span>
                    <p class="font-title-sm text-title-sm text-on-surface font-bold">সেফ হাব খুঁজুন</p>
                    <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">
                        {{ $hubs->count() }}টি যাচাইকৃত দিনের আলোর হস্তান্তর পয়েন্ট — সিসিটিভি, বৃষ্টির ছাউনি ও টেবিল নম্বর সহ।
                    </p>
                    <span class="mt-auto inline-flex items-center gap-1 font-label-md text-label-md text-primary font-semibold">
                        ডিরেক্টরি দেখুন <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                    </span>
                </a>

                {{-- Report --}}
                <a href="{{ route('safety.report') }}" class="flex flex-col gap-2 p-space-md rounded-2xl bg-primary text-on-primary shadow-sm hover:shadow-md transition-all">
                    <span class="w-10 h-10 rounded-xl bg-on-primary/15 flex items-center justify-center">
                        <span class="material-symbols-outlined text-[20px]">flag</span>
                    </span>
                    <p class="font-title-sm text-title-sm font-bold">অভিযোগ বা অসঙ্গতি জানান</p>
                    <p class="font-bilingual-hint text-bilingual-hint text-on-primary/85">
                        সরাসরি কোনো উপহার, সদস্য বা কথোপকথন বেনামে ফ্ল্যাগ করুন। পূর্ণ হুইসেলব্লোয়ার গোপনীয়তা নিশ্চিত।
                    </p>
                    <span class="mt-auto inline-flex items-center gap-1 font-label-md text-label-md font-semibold">
                        রিপোর্ট করুন <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                    </span>
                </a>
            </div>
        </section>

        {{-- Safe hub directory --}}
        <section class="flex flex-col gap-space-sm">
            <h2 class="font-title-md text-title-md text-on-surface font-bold flex items-center gap-2">
                <span class="material-symbols-outlined text-primary">pin_drop</span> নিকটবর্তী নিরাপদ হস্তান্তর পয়েন্ট
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-space-md">
                @forelse($hubs as $hub)
                    <article class="flex flex-col gap-2 p-space-md rounded-2xl bg-surface-container-lowest shadow-sm">
                        <div class="flex items-start justify-between gap-2">
                            <p class="font-title-sm text-title-sm text-on-surface font-bold">{{ $hub->name_en }}</p>
                            @if($hub->has_cctv)
                                <span class="shrink-0 inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm">
                                    <span class="material-symbols-outlined text-[13px]">videocam</span> CCTV
                                </span>
                            @endif
                        </div>
                        <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">{{ $hub->name_bn ?? $hub->address }}</p>
                        <div class="flex flex-wrap gap-1.5 mt-auto pt-space-xs">
                            @if($hub->has_rain_canopy)
                                <span class="px-2 py-0.5 rounded-full bg-surface-container font-label-sm text-label-sm text-on-surface-variant">বৃষ্টির ছাউনি</span>
                            @endif
                            @if($hub->daylight_score)
                                <span class="px-2 py-0.5 rounded-full bg-surface-container font-label-sm text-label-sm text-on-surface-variant">দিনের আলো {{ $hub->daylight_score }}%</span>
                            @endif
                            <span class="px-2 py-0.5 rounded-full bg-surface-container font-label-sm text-label-sm text-on-surface-variant">মিডিয়েটর সহায়তা</span>
                        </div>
                    </article>
                @empty
                    <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">কোনো সেফ হাব এখনো নিবন্ধিত হয়নি।</p>
                @endforelse
            </div>
        </section>

        {{-- Report tracker --}}
        <section class="flex flex-col gap-space-sm">
            <div class="flex items-center justify-between gap-2 flex-wrap">
                <h2 class="font-title-md text-title-md text-on-surface font-bold flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary">fact_check</span> রিপোর্ট ট্র্যাকার
                </h2>
                <div class="flex items-center gap-2 font-label-sm text-label-sm">
                    <span class="px-2 py-0.5 rounded-full bg-secondary-fixed text-on-secondary-fixed">পর্যালোচনাধীন {{ $openCount }}টি</span>
                    <span class="px-2 py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed">সমাধান {{ $resolvedCount }}টি</span>
                </div>
            </div>

            @auth
                @if($myReports->isEmpty())
                    <div class="flex items-center gap-space-sm p-space-md rounded-2xl bg-surface-container-lowest shadow-sm">
                        <span class="w-10 h-10 rounded-xl bg-surface-container flex items-center justify-center text-primary shrink-0">
                            <span class="material-symbols-outlined text-[20px]">check_circle</span>
                        </span>
                        <div class="min-w-0">
                            <p class="font-label-lg text-label-lg text-on-surface font-semibold">আপনার কোনো রিপোর্ট নেই</p>
                            <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">
                                কোনো কিছু অস্বাভাবিক মনে হলে বেনামে রিপোর্ট করুন — আপনার পরিচয় কোথাও প্রকাশ পাবে না।
                            </p>
                        </div>
                    </div>
                @else
                    <ul class="flex flex-col gap-2">
                        @foreach($myReports as $report)
                            <li class="flex flex-wrap items-center gap-2 p-space-sm rounded-xl bg-surface-container-lowest shadow-sm">
                                <span class="px-2 py-0.5 rounded-full bg-surface-container font-mono text-[11px] text-on-surface-variant">{{ $report->reference }}</span>
                                <span class="font-label-md text-label-md text-on-surface min-w-0 flex-1 truncate">{{ $report->reason }}</span>
                                <span class="px-2 py-0.5 rounded-full font-label-sm text-label-sm {{ $report->status === 'resolved' ? 'bg-primary-fixed text-on-primary-fixed' : 'bg-secondary-fixed text-on-secondary-fixed' }}">
                                    {{ ucfirst($report->status) }}
                                </span>
                                <span class="font-label-sm text-label-sm text-on-surface-variant">{{ $report->created_at->diffForHumans(short: true) }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            @else
                <div class="flex flex-wrap items-center gap-space-sm p-space-md rounded-2xl bg-surface-container-lowest shadow-sm">
                    <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant flex-1 min-w-0">
                        রিপোর্ট ট্র্যাক করতে ও নিজের রিপোর্টের অবস্থা দেখতে সাইন-ইন করুন। রিপোর্ট জমা দিতে সাইন-ইন আবশ্যক নয়।
                    </p>
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 px-space-md py-2 rounded-lg bg-primary text-on-primary font-label-md text-label-md">
                        <span class="material-symbols-outlined text-[16px]">login</span> সাইন ইন
                    </a>
                </div>
            @endauth
        </section>

        {{-- Upcoming handovers --}}
        @auth
            @if($myHandovers->isNotEmpty())
                <section class="flex flex-col gap-space-sm">
                    <h2 class="font-title-md text-title-md text-on-surface font-bold flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary">qr_code_scanner</span> আপনার আসন্ন হস্তান্তর
                    </h2>
                    @foreach($myHandovers as $handover)
                        <a href="{{ route('handovers.pin', $handover) }}"
                           class="flex flex-wrap items-center gap-2 p-space-sm rounded-xl bg-surface-container-lowest shadow-sm hover:bg-surface-container-low transition-colors">
                            <span class="material-symbols-outlined text-primary text-[18px]">shield_person</span>
                            <span class="font-label-md text-label-md text-on-surface flex-1 min-w-0 truncate">{{ $handover->listing?->title ?? 'হস্তান্তর' }}</span>
                            <span class="px-2 py-0.5 rounded-full bg-surface-container font-label-sm text-label-sm text-on-surface-variant">{{ $handover->safeHub?->name_en ?? 'সেফ হাব' }}</span>
                            <span class="material-symbols-outlined text-[16px] text-on-surface-variant">arrow_forward</span>
                        </a>
                    @endforeach
                </section>
            @endif
        @endauth
    </div>
</div>
@endsection
