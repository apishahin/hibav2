@extends('layouts.app')

@section('title', 'Stories & Gratitude Wall · Hiba')

@section('content')
<div class="flex flex-col w-full">
<!-- Top Ambient Atmosphere & Hero Header -->
<section class="relative w-full bg-gradient-to-b from-surface-container-high/40 via-surface to-surface overflow-hidden pb-space-xl">
<div class="absolute -top-32 left-1/2 -translate-x-1/2 w-[720px] h-[340px] bg-primary-fixed/20 rounded-full blur-[100px] pointer-events-none"></div>
<div class="absolute top-20 right-10 w-64 h-64 bg-secondary-fixed/20 rounded-full blur-[80px] pointer-events-none"></div>
<div class="max-w-[1280px] mx-auto px-margin pt-space-xl relative z-10 flex flex-col gap-space-lg">
<!-- Overline & Breadcrumb Pill -->
<div class="flex flex-wrap items-center gap-space-sm">
<span class="inline-flex items-center gap-space-xs bg-surface-container-lowest px-space-md py-space-xs rounded-full shadow-sm text-primary font-label-sm">
<span class="material-symbols-outlined text-[16px] text-primary" style="font-variation-settings: 'FILL' 1;">favorite</span>
<span class="font-semibold tracking-wide uppercase">Peer-to-Peer Mutual Aid Chronicle</span>
</span>
<span class="text-outline-variant font-label-sm">•</span>
<span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant font-medium">প্রতিটি উপহারে মর্যাদাপূর্ণ ভালোবাসা ও দোয়া</span>
</div>
<!-- Main Title Block & Asymmetric Layout -->
<div class="flex flex-col lg:flex-row lg:items-end justify-between gap-space-lg">
<div class="max-w-2xl flex flex-col gap-space-xs">
<h1 class="font-display-lg text-display-lg text-on-surface tracking-tight">
            Stories of Kindness & Gratitude
            <span class="block font-headline-md text-headline-md text-primary mt-space-xs font-semibold">কৃতজ্ঞতা ও সহমর্মিতার গল্প</span>
</h1>
<p class="font-body-lg text-body-lg text-on-surface-variant mt-space-sm leading-relaxed">
            Real thank-you notes written by neighbors after completing verified, zero-cost handovers across Bangladesh. Every item tells a living story of civic dignity, untethered benevolence, and mutual resilience.
          </p>
</div>
<!-- Call to Action Buttons -->
<div class="flex flex-wrap items-center gap-space-sm shrink-0">
<a href="{{ route('requests.index') }}" class="inline-flex items-center gap-space-xs px-space-lg py-space-sm rounded-lg bg-primary-container text-on-primary font-label-lg text-label-lg hover:bg-primary transition-all shadow-md group">
<span class="material-symbols-outlined text-[20px] transition-transform group-hover:scale-110">edit_note</span>
<span>+ Share a Thank-You Note</span>
<span class="font-bilingual-hint text-bilingual-hint text-on-primary/80">/ কৃতজ্ঞতা জানান</span>
</button>
<a class="inline-flex items-center gap-space-xs px-space-md py-space-sm rounded-lg bg-secondary-fixed/40 text-on-secondary-fixed font-label-lg text-label-lg hover:bg-secondary-fixed/70 transition-all" href="#blessing-ticker">
<span class="material-symbols-outlined text-[18px] text-secondary">volunteer_activism</span>
<span>Send Warm Dua</span>
</a>
</div>
</div>
<!-- Community Stats Ribbon — real totals from the gratitude_notes table -->
<section class="w-full bg-surface py-space-sm">
<div class="max-w-[1280px] mx-auto px-margin grid grid-cols-2 lg:grid-cols-4 gap-space-sm">
@foreach([
    ['volunteer_activism', $stats['notes'], 'কৃতজ্ঞতার বার্তা · Thank-you notes shared', 'text-primary'],
    ['verified_user', $stats['handovers'], 'সম্পন্ন হস্তান্তর · Completed handovers', 'text-secondary'],
    ['handshake', $stats['givers'], 'উপহার দেওয়া সদস্য · Members who gave', 'text-primary'],
    ['currency_exchange', '৳0', 'কোনো লেনদেন হয়নি · Zero money exchanged', 'text-tertiary'],
] as [$icon, $value, $label, $tone])
    <div class="bg-surface-container-lowest rounded-xl shadow-sm px-space-sm py-space-xs flex items-center gap-space-sm min-w-0">
        <span class="material-symbols-outlined {{ $tone }} text-[22px] shrink-0">{{ $icon }}</span>
        <span class="flex flex-col min-w-0">
            <span class="font-title-sm text-title-sm text-on-surface font-bold">{{ $value }}</span>
            <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant truncate">{{ $label }}</span>
        </span>
    </div>
@endforeach
</div>
</section>
{{-- ক্রম: নতুন আগে। ছাঁকনির বদলে সত্যিকারের হিসাব দেখানো হয়, তাই কোনো অচল চিপ নেই। --}}
<!-- Main Content Canvas: Gratitude Wall Masonry + Sidebar Leaderboard -->
<section class="max-w-[1280px] mx-auto px-margin py-space-xl w-full">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter items-start">
<!-- Masonry Story Cards Stream (8 Cols) -->
<div class="lg:col-span-8 flex flex-col gap-space-lg" id="stories-feed">
            {{-- একটাই সত্যের উৎস: gratitude_notes টেবিল। প্রতিটি কার্ড একটি আসল হস্তান্তরের
                 কৃতজ্ঞতা; কোনো নকল প্রতিবেশী, নকল HB নম্বর বা নকল দুআ-সংখ্যা নেই। --}}
            @forelse($stories as $story)
                @php
                    $author = $story->author;
                    $recipientUser = $story->recipient;
                    $handover = $story->handover;
                    $listing = $handover?->listing;
                    $tokenEmoji = match ($story->kindness_token) {
                        'garland', 'beli_garland' => '🌸',
                        'tea' => '☕',
                        default => '🌱',
                    };
                @endphp
                <article class="bg-surface-container-lowest rounded-2xl shadow-sm p-space-lg flex flex-col gap-space-md hover:shadow-md transition-shadow relative overflow-hidden group"
                         data-id="{{ $story->id }}">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-primary-fixed/20 rounded-bl-full -mr-4 -mt-4 pointer-events-none transition-transform group-hover:scale-110"></div>

                    <div class="flex flex-wrap items-center justify-between gap-space-sm pb-space-xs border-b border-surface-container-high/40">
                        <div class="flex items-center gap-space-sm min-w-0">
                            <div class="w-10 h-10 rounded-full bg-primary-container text-on-primary flex items-center justify-center font-bold text-label-lg shadow-sm shrink-0">
                                {{ $author?->avatarGlyph() ?? 'হ' }}
                            </div>
                            <div class="flex flex-col min-w-0">
                                <div class="flex items-center gap-1.5 min-w-0">
                                    <span class="font-title-sm text-title-sm text-on-surface truncate">{{ $author?->name ?? 'Hiba সদস্য' }}</span>
                                    <span class="shrink-0 bg-surface-container-high text-on-surface-variant font-label-sm text-[10px] px-2 py-0.5 rounded-full">
                                        {{ $story->recipient_id === $author?->id ? 'গ্রহীতা' : 'দাতা' }}
                                    </span>
                                </div>
                                <div class="flex items-center gap-1 text-on-surface-variant font-body-sm text-body-sm min-w-0">
                                    <span class="truncate">{{ $author?->area ?? 'ঢাকা' }}</span>
                                    <span>•</span>
                                    <span class="shrink-0">{{ $story->created_at?->diffForHumans() }}</span>
                                </div>
                            </div>
                        </div>

                        @if($handover)
                            <span class="inline-flex items-center gap-1 bg-surface-container-high text-primary px-space-sm py-1 rounded-full text-label-sm font-label-sm shrink-0">
                                <span class="material-symbols-outlined text-[16px] text-primary" style="font-variation-settings: 'FILL' 1;">verified</span>
                                <span>#HB-{{ str_pad((string) $handover->id, 4, '0', STR_PAD_LEFT) }}</span>
                            </span>
                        @endif
                    </div>

                    @if($listing)
                        <div class="flex items-center justify-between flex-wrap gap-2">
                            <h3 class="font-headline-sm text-headline-sm text-on-surface font-semibold min-w-0">{{ $listing->title }}</h3>
                            <a href="{{ route('listings.show', $listing) }}"
                               class="shrink-0 inline-flex items-center gap-1.5 bg-secondary-fixed/30 text-on-secondary-fixed px-3 py-1 rounded-full font-label-sm hover:bg-secondary-fixed/50 transition-colors">
                                <span class="material-symbols-outlined text-[15px] text-secondary">handshake</span>
                                <span>উপহারটি দেখুন</span>
                            </a>
                        </div>
                    @endif

                    <blockquote class="bg-surface-container-low p-space-md rounded-xl text-on-surface flex flex-col gap-2">
                        <p class="font-body-md text-body-md text-on-surface">{{ $story->note_text }}</p>
                        @if($recipientUser && $recipientUser->id !== $author?->id)
                            <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">
                                {{-- Who thanks whom: the author is grateful to the recipient.
                                     The arrow was the other way round and read as if the donor
                                     were thanking the neighbour. --}}
                                <a href="{{ route('neighbours.show', $author) }}" class="hover:text-primary hover:underline">{{ $author->name }}</a>
                                →
                                <a href="{{ route('neighbours.show', $recipientUser) }}" class="hover:text-primary hover:underline">{{ $recipientUser->name }}</a>
                            </p>
                        @endif
                    </blockquote>

                    <div class="flex flex-wrap items-center justify-between gap-space-sm pt-space-xs">
                        <div class="flex items-center gap-2">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-surface-container text-on-surface text-label-md font-label-md">
                                <span>{{ $tokenEmoji }}</span>
                                <span>{{ $listing?->area ?? 'ঢাকা' }}</span>
                            </span>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-surface-container text-on-surface text-label-md font-label-md">
                                <span class="material-symbols-outlined text-[18px] text-tertiary">favorite</span>
                                <span>{{ $listing?->duas_count ?? 0 }}</span>
                            </span>
                        </div>
                        <span class="text-on-surface-variant font-label-sm text-label-sm">
                            {{ $handover?->safeHub?->name_en ? $handover->safeHub->name_en.'-এ সম্পন্ন' : 'Hiba-তে সম্পন্ন' }}
                        </span>
                    </div>
                </article>
            @empty
                <div class="bg-surface-container-lowest rounded-2xl shadow-sm p-space-lg flex flex-col sm:flex-row items-start sm:items-center gap-space-md">
                    <span class="w-14 h-14 shrink-0 rounded-2xl bg-surface-container text-secondary flex items-center justify-center">
                        <span class="material-symbols-outlined text-[30px]">format_quote</span>
                    </span>
                    <div class="max-w-xl flex flex-col gap-1">
                        <h2 class="font-title-md text-title-md text-on-surface font-bold">এখনও কোনো কৃতজ্ঞতা প্রকাশ্যে আসেনি</h2>
                        <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">
                            হস্তান্তর সম্পন্ন হলে দুই পক্ষই ওই পাতাতেই কৃতজ্ঞতা লিখতে পারেন — সেটি এখানে প্রথম কার্ড হয়ে দেখা দেবে।
                        </p>
                    </div>
                    <a href="{{ route('listings.index') }}"
                       class="sm:ml-auto shrink-0 inline-flex items-center justify-center gap-2 px-space-md py-space-sm rounded-lg bg-primary text-on-primary font-label-lg text-label-lg">
                        <span class="material-symbols-outlined text-[18px]">explore</span> উপহার ব্রাউজ করুন
                    </a>
                </div>
            @endforelse

            @if(method_exists($stories, 'links') && $stories->hasPages())
                <div class="pt-space-sm">{{ $stories->links() }}</div>
            @endif

<!-- Right Column Sidebar (4 Cols) — leaderboard and hotline are real rows/values -->
<aside class="lg:col-span-4 flex flex-col gap-space-lg lg:sticky lg:top-36">
<div class="bg-surface-container-lowest rounded-2xl shadow-sm p-space-md flex flex-col gap-space-sm">
<div class="flex items-center justify-between">
<span class="font-title-sm text-title-sm text-on-surface font-bold">সবচেয়ে বেশি দেওয়া প্রতিবেশী</span>
<span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">মোট উপহার অনুযায়ী</span>
</div>
<div class="flex flex-col gap-2">
@forelse($topGivers as $i => $giver)
    <div class="flex items-center justify-between p-2 rounded-xl bg-surface-container-low">
        <div class="flex items-center gap-2.5 min-w-0">
            <span class="w-6 h-6 rounded-full bg-primary text-on-primary font-label-sm text-label-sm flex items-center justify-center shrink-0">{{ $i + 1 }}</span>
            <span class="w-8 h-8 rounded-full bg-secondary-fixed-dim/60 text-on-secondary-fixed flex items-center justify-center font-label-md text-label-md shrink-0">{{ $giver->avatarGlyph() }}</span>
            <span class="flex flex-col min-w-0">
                <span class="font-label-md text-label-md text-on-surface font-semibold truncate">{{ $giver->name }}</span>
                <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant truncate">{!! $giver->trustLine() ?? $giver->area !!}</span>
            </span>
        </div>
        <span class="shrink-0 font-label-sm text-label-sm text-primary font-semibold">{{ $giver->gifts_given_count }}টি</span>
    </div>
@empty
    <p class="font-body-sm text-body-sm text-on-surface-variant">এখনও কোনো উপহার দেওয়ার হিসাব নেই।</p>
@endforelse
</div>
</div>

<div class="bg-surface-container-lowest rounded-2xl shadow-sm p-space-md flex flex-col gap-space-sm">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-primary text-[20px]">verified_user</span>
<span class="font-title-sm text-title-sm text-on-surface font-bold">কৃতজ্ঞতা কীভাবে উঠে আসে</span>
</div>
<ol class="flex flex-col gap-2 font-body-sm text-body-sm text-on-surface-variant">
<li class="flex gap-2"><span class="shrink-0 font-semibold text-primary">১.</span> হস্তান্তর শেষে দাতা ও গ্রহীতা ৬-সংখ্যার কোড মিলিয়ে সম্পন্ন করেন।</li>
<li class="flex gap-2"><span class="shrink-0 font-semibold text-primary">২.</span> ওই পাতাতেই দুই পক্ষ কৃতজ্ঞতা লিখতে পারেন — প্রকাশ্য বা ব্যক্তিগত।</li>
<li class="flex gap-2"><span class="shrink-0 font-semibold text-primary">৩.</span> প্রকাশ্য লেখাটি এই দেয়ালে আসে; কোনো টাকা বা ফি কোথাও নেই।</li>
</ol>
<a href="{{ route('listings.index') }}"
   class="w-full mt-1 py-2.5 rounded-lg bg-secondary-fixed/50 hover:bg-secondary-fixed text-on-secondary-fixed font-label-md text-label-md transition-colors font-semibold flex items-center justify-center gap-1.5">
    <span class="material-symbols-outlined text-[18px]">volunteer_activism</span> উপহার দিন, গল্প তৈরি করুন
</a>
</div>

<div class="bg-surface-container-low rounded-2xl p-space-md flex flex-col gap-2">
<span class="font-title-sm text-title-sm text-on-surface font-bold">নিরাপত্তা হেল্পলাইন</span>
<p class="font-body-sm text-body-sm text-on-surface-variant">হস্তান্তরে কোনো সমস্যা হলে স্টুয়ার্ডকে জানান — অভিযোগটি মডারেশন কিউতে যায়।</p>
<a href="{{ route('safety.report') }}" class="inline-flex items-center gap-1.5 text-error font-label-md text-label-md font-semibold hover:underline">
    <span class="material-symbols-outlined text-[16px]">flag</span> ঘটনা রিপোর্ট করুন
</a>
</div>

</aside>
</div>
</section>
<!-- Interactive Live Dua / Blessing Marquee Strip -->
<section class="w-full bg-surface-container-high/60 py-space-md border-y border-surface-container-highest overflow-hidden" id="blessing-ticker">
<div class="max-w-[1280px] mx-auto px-margin flex flex-col sm:flex-row items-center gap-space-md">
<div class="flex items-center gap-2 shrink-0">
<span class="w-3 h-3 rounded-full bg-primary"></span>
<span class="font-label-md text-label-md font-bold text-on-surface tracking-wider uppercase">সাম্প্রতিক কৃতজ্ঞতা</span>
<span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">তাজা দোয়া</span>
</div>
<div class="flex items-center gap-space-lg overflow-x-auto w-full no-scrollbar text-body-sm font-body-sm text-on-surface-variant">
{{-- Ticker = the five newest public notes actually in the table; nothing invented. --}}
@forelse($latestNotes as $tick)
    <div class="inline-flex items-center gap-2 shrink-0 bg-surface-container-lowest px-3 py-1 rounded-full shadow-sm">
        <span class="text-tertiary">❤️</span>
        <span class="min-w-0 truncate max-w-[280px]">
            <strong>{{ $tick->author?->name ?? 'প্রতিবেশী' }}</strong>
            {{ $tick->recipient ? '→ '.$tick->recipient->name : '' }}
            · {{ \Illuminate\Support\Str::limit($tick->note_text, 48) }}
        </span>
        <span class="text-outline text-label-sm shrink-0">{{ $tick->created_at?->diffForHumans() }}</span>
    </div>
@empty
    <div class="inline-flex items-center gap-2 shrink-0 bg-surface-container-lowest px-3 py-1 rounded-full shadow-sm">
        <span class="text-tertiary">❤️</span>
        <span>এখনও কোনো কৃতজ্ঞতা প্রকাশ্যে আসেনি — প্রথম বার্তাটি আপনার হতে পারে।</span>
    </div>
@endforelse
</div>
</section>
<!-- Client-side Interactive Filter & Dua Counter Logic -->
@endsection
