{{--
    ৪০৪ — error_404_hiba.

    The design paints its own full-height canvas (a warm "civic dignity" hero,
    a compassionate message, a search field, popular searches, alternative
    paths and a completed-handover feedback strip), so this page opts out of
    the shared header/footer with @section('immersive') and carries its own
    minimal chrome.
--}}
@extends('layouts.app')

@section('title', '৪০৪ · পৃষ্ঠাটি পাওয়া যায়নি · Hiba')

@section('immersive', true)

@section('content')
<div class="min-h-screen w-full bg-gradient-to-b from-surface-container-low via-surface to-background">

    {{-- Minimal immersive chrome --}}
    <header class="w-full border-b border-outline-variant/40 bg-surface/70 backdrop-blur-xl">
        <div class="max-w-[1280px] mx-auto px-gutter-mobile lg:px-margin h-16 flex items-center justify-between gap-space-sm">
            <a href="{{ route('home') }}" class="flex items-center gap-space-xs min-w-0">
                <span class="w-9 h-9 rounded-lg bg-primary text-on-primary flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[20px]">volunteer_activism</span>
                </span>
                <span class="flex flex-col min-w-0">
                    <span class="font-title-sm text-title-sm text-primary font-bold truncate">Hiba · হীবা</span>
                    <span class="font-bilingual-hint text-[11px] text-on-surface-variant truncate">নাগরিক সম্মান ও পারষ্পরিক আস্থা</span>
                </span>
            </a>
            <a href="{{ route('home') }}" class="shrink-0 inline-flex items-center gap-1.5 px-space-sm py-space-xs rounded-lg bg-primary-container text-on-primary font-label-md text-label-md">
                <span class="material-symbols-outlined text-[16px]">home</span>
                <span class="hidden sm:inline">হোম</span>
            </a>
        </div>
    </header>

    <main class="max-w-[1280px] mx-auto px-gutter-mobile lg:px-margin py-space-xl lg:py-space-2xl">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg">

            {{-- Left: the 404 itself --}}
            <section class="lg:col-span-7 flex flex-col gap-space-md">
                <div class="flex items-end gap-3">
                    <span class="font-display-lg text-[72px] lg:text-[96px] leading-none font-extrabold text-primary/15 select-none">৪০৪</span>
                    <span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-widest pb-3">/ 404 Error</span>
                </div>

                <h1 class="font-headline-lg text-headline-lg text-on-surface font-bold tracking-tight">
                    পৃষ্ঠাটি পাওয়া যায়নি বা উপহারটি ইতিপূর্বে হস্তান্তর হয়ে গেছে
                </h1>
                <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed max-w-2xl">
                    আপনি যে পৃষ্ঠা বা উপহারের সন্ধান করছেন তা হয়তো সরানো হয়েছে, নাম পরিবর্তিত হয়েছে অথবা অন্য কোনো প্রতিবেশী ইতিমধ্যে এটি সসম্মানে গ্রহণ করেছেন।
                </p>

                {{-- Compassionate note --}}
                <div class="flex items-start gap-space-sm p-space-md rounded-2xl bg-surface-container-lowest shadow-sm border border-outline-variant/40">
                    <span class="material-symbols-outlined text-primary shrink-0">mark_email_read</span>
                    <div class="min-w-0">
                        <p class="font-label-md text-label-md text-primary font-semibold">স্নেহশীল বার্তা</p>
                        <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">
                            “হয়তো উপহারটি তার নতুন ঠিকানায় পৌঁছে গেছে, অথবা লিংকটিতে কোনো ভুল রয়েছে।”
                        </p>
                    </div>
                </div>

                {{-- Search --}}
                <form method="GET" action="{{ route('listings.index') }}" role="search" class="flex flex-col gap-space-xs">
                    <div class="flex items-center gap-2 bg-surface-container-lowest rounded-xl shadow-sm p-1.5 focus-within:ring-2 focus-within:ring-primary/25">
                        <span class="material-symbols-outlined text-outline text-[20px] ml-1.5 shrink-0">search</span>
                        <input type="search" name="search" aria-label="অনুসন্ধান"
                               class="flex-1 min-w-0 bg-transparent border-0 font-body-md text-body-md text-on-surface placeholder:text-outline focus:outline-none"
                               placeholder="যা খুঁজছেন লিখুন — পাঠ্যবই, হুইলচেয়ার..."/>
                        <button type="submit" class="shrink-0 inline-flex items-center gap-1 px-space-md py-space-xs rounded-lg bg-primary text-on-primary font-label-md text-label-md">
                            অনুসন্ধান <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                        </button>
                    </div>
                    <div class="flex items-center gap-1.5 flex-wrap font-label-sm text-label-sm text-on-surface-variant">
                        <span>জনপ্রিয় অনুসন্ধান:</span>
                        @foreach(['শিশু পুষ্টি', 'অক্সিজেন সিলিন্ডার', 'এসএসসি পাঠ্যবই', 'হুইলচেয়ার'] as $term)
                            <a href="{{ route('listings.index', ['search' => $term]) }}"
                               class="px-2.5 py-0.5 rounded-full bg-surface-container text-on-surface hover:bg-primary-fixed transition-colors">{{ $term }}</a>
                        @endforeach
                    </div>
                </form>

                {{-- latest real handover instead of the design's sample strip --}}
                @php
                    $latest = \App\Models\Listing::with('safeHub')
                        ->where('claim_status', 'completed')
                        ->latest('updated_at')
                        ->first();
                @endphp
                @if($latest)
                    <a href="{{ route('listings.index') }}"
                       class="flex items-center gap-2.5 p-3 rounded-xl bg-primary-fixed/40 text-on-primary-fixed hover:bg-primary-fixed/60 transition-colors">
                        <span class="material-symbols-outlined text-[20px] shrink-0">handshake</span>
                        <div class="min-w-0">
                            <p class="font-label-md text-label-md font-semibold">উপহার হস্তান্তর সম্পন্ন</p>
                            <p class="font-label-sm text-label-sm opacity-80 truncate">
                                {{ $latest->safeHub?->name_en ?? $latest->area }} · {{ $latest->updated_at->diffForHumans(short: true) }}
                            </p>
                        </div>
                    </a>
                @endif
            </section>

            {{-- Right: alternative paths --}}
            <aside class="lg:col-span-5 flex flex-col gap-space-sm">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary text-[20px]">verified</span>
                    <div class="min-w-0">
                        <h2 class="font-title-sm text-title-sm text-on-surface font-bold">বিকল্প পথ</h2>
                        <p class="font-label-sm text-label-sm text-on-surface-variant">আপনি কোন দিকে অগ্রসর হতে চান?</p>
                    </div>
                </div>

                @foreach([
                    ['cottage', 'মূল প্ল্যাটফর্ম', 'মূল পাতায় ফিরে যান', 'আজকের নতুন প্রকাশিত শতাধিক সক্রিয় উপহার ও আশপাশের প্রতিবেশীদের তালিকা দেখুন।', 'হোমপেইজ দেখুন', route('home')],
                    ['format_list_bulleted_add', 'সহযোগিতার ডাক', 'কমিউনিটি উইশলিস্ট দেখুন', 'অন্যান্য প্রতিবেশীদের কী প্রয়োজন তা জানুন এবং নিজের অব্যবহৃত উপহার দিয়ে সরাসরি পাশে দাঁড়ান।', 'উইশলিস্ট অনুসন্ধান', route('wishlist.index')],
                    ['verified_user', 'সুরক্ষা ডেস্ক', 'ওয়ার্ড সেফ হাব ও মিডিয়েটর ডেস্ক', 'কোনো নির্দিষ্ট হস্তান্তরের অবস্থা বা ট্র্যাকিং কোড যাচাইয়ে স্থানীয় দায়িত্বপ্রাপ্ত ভলান্টিয়ারের সহায়তা নিন।', 'ডেস্কে যোগাযোগ করুন', route('safety.centre')],
                ] as [$icon, $kicker, $title, $body, $cta, $href])
                    <a href="{{ $href }}"
                       class="group flex flex-col gap-2 p-space-md rounded-2xl bg-surface-container-lowest shadow-sm hover:shadow-md transition-all border border-outline-variant/30">
                        <div class="flex items-center gap-2">
                            <span class="w-8 h-8 rounded-lg bg-surface-container flex items-center justify-center text-primary shrink-0">
                                <span class="material-symbols-outlined text-[18px]">{{ $icon }}</span>
                            </span>
                            <span class="font-label-sm text-label-sm text-on-surface-variant">{{ $kicker }}</span>
                        </div>
                        <p class="font-title-sm text-title-sm text-on-surface font-bold">{{ $title }}</p>
                        <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">{{ $body }}</p>
                        <span class="inline-flex items-center gap-1 font-label-md text-label-md text-primary font-semibold group-hover:gap-2 transition-all">
                            {{ $cta }} <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                        </span>
                    </a>
                @endforeach

                <div class="flex items-start gap-2 p-space-sm rounded-xl bg-surface-container-low">
                    <span class="material-symbols-outlined text-secondary text-[18px] shrink-0">favorite</span>
                    <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">
                        “উপহার কেবল বস্তু নয়, এটি প্রতিবেশীর প্রতি ভালোবাসার উন্মুক্ত প্রকাশ।”
                    </p>
                </div>
            </aside>
        </div>
    </main>
</div>
@endsection
