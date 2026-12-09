@extends('layouts.app')

@section('title', 'Hiba (হীবা) · Give what you can, receive what you need with dignity')

@section('content')
@php
    /*
     | ধাপ A4 — the page is composed from `$sections`, which the steward arranges on
     | /admin/homepage. Nothing below decides its own order: it looks itself up here and draws
     | only if it is present, so switching a section off in the panel removes it from the page
     | without a template edit.
     |
     | The hero reads its words from `$hero` (HomeLayout::hero()), which falls back to the shipped
     | Bangla/English pair for any field a steward has cleared — an empty box must not leave a hole.
     */
    $has = fn (string $key) => array_key_exists($key, $sections);
    $buttons = \App\Support\HomeLayout::HERO_BUTTONS;
    $primaryLabel = $buttons[$hero['primary_button']] ?? ['উপহার দিন', 'Give an item'];
    $secondaryLabel = $buttons[$hero['secondary_button']] ?? ['উপহার দেখুন', 'Browse gifts'];
@endphp

<div class="flex flex-col w-full">

@if($has('hero'))
    {{-- ============================================================ HERO --}}
    <section class="relative w-full overflow-hidden bg-gradient-to-b from-surface-container-low via-surface to-background pb-space-2xl pt-space-xl">
        <!-- Ambient organic gradient accents -->
        <div class="absolute -top-32 -left-20 w-96 h-96 rounded-full bg-primary-fixed/30 blur-3xl pointer-events-none"></div>
        <div class="absolute top-20 right-[-5%] w-[32rem] h-[32rem] rounded-full bg-secondary-fixed/25 blur-3xl pointer-events-none"></div>

        <div class="max-w-[1280px] mx-auto px-margin relative z-10">

            <!-- Hyper-local Dignity Status Ribbon -->
            <div class="flex flex-wrap items-center justify-between gap-space-sm mb-space-lg">
                <div class="inline-flex items-center gap-space-xs bg-surface-container-lowest px-space-md py-space-xs rounded-full shadow-sm text-on-surface">
                    <span class="inline-block w-2.5 h-2.5 rounded-full bg-primary animate-pulse"></span>
                    <span class="font-label-sm text-label-sm font-semibold tracking-wide uppercase text-primary">{{ $hero['eyebrow_bn'] }}</span>
                    <span class="text-outline-variant hidden sm:inline">•</span>
                    <span class="hidden sm:inline font-bilingual-hint text-bilingual-hint text-on-surface-variant font-medium">{{ $hero['eyebrow_en'] }}</span>
                </div>
                <div class="inline-flex items-center gap-space-xs bg-surface-container-high/80 backdrop-blur-md px-space-md py-space-xs rounded-full shadow-sm">
                    <span class="material-symbols-outlined text-[18px] text-secondary">location_on</span>
                    <span class="font-label-md text-label-md text-on-surface font-semibold">সক্রিয় হাব</span>
                    {{-- The count is the live one (ImpactNumbers), the same figure the counters
                         strip shows — the old seeded figure was marketing copy in a database column,
                         not something anyone had counted. --}}
                    <span class="font-label-sm text-label-sm text-on-surface-variant bg-surface-container-lowest px-2 py-0.5 rounded-full">
                        {{ \App\Support\Lang::number($totalCount) }} উপহার প্রস্তুত
                    </span>
                </div>
            </div>

            <!-- Main Asymmetric Hero Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter items-center">

                <!-- Text Column -->
                <div class="lg:col-span-7 flex flex-col gap-space-md">
                    <div class="flex flex-col gap-space-xs">
                        @php
                            // The reader's language leads, the other one is the small hint — the same
                            // rule as everywhere else on the site. Bangla leads for a Bangla reader;
                            // an English reader gets the English line first and the Bangla beneath.
                            $heroTitle = \App\Support\Lang::pair($hero['title_en'], $hero['title_bn']);
                            $heroSub = \App\Support\Lang::pair($hero['subtitle_en'], $hero['subtitle_bn']);
                            $heroBody = \App\Support\Lang::pair($hero['body_en'], $hero['body_bn']);
                            $heroEyebrow = \App\Support\Lang::pair($hero['eyebrow_en'], $hero['eyebrow_bn']);
                        @endphp
                        {{-- An eyebrow is a Bangla label at heart: translating it is optional, and a
                             screen the reader is already reading in Bangla says it in Bangla. --}}
                        @php
                            $eyebrow = \App\Support\Lang::isBangla()
                                ? $heroEyebrow['primary']
                                : ($heroEyebrow['primary'] ?? $heroEyebrow['hint']);
                        @endphp
                        @if($eyebrow)
                            <span class="font-label-sm text-label-sm uppercase tracking-wider text-primary font-bold">{{ $eyebrow }}</span>
                        @endif
                        <h1 class="font-display-lg text-display-lg text-on-surface font-bold tracking-tight" lang="{{ $heroTitle['lang'] }}">
                            {{ $heroTitle['primary'] }}
                        </h1>
                        @if($heroTitle['hint'])
                            <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant" lang="{{ $heroTitle['hintLang'] }}">{{ $heroTitle['hint'] }}</p>
                        @endif
                        @if($heroSub['primary'])
                            <p class="font-headline-sm text-headline-sm text-primary-container font-medium mt-space-xs" lang="{{ $heroSub['lang'] }}">
                                {{ $heroSub['primary'] }}
                                @if($heroSub['hint'])
                                    <span class="block font-bilingual-hint text-bilingual-hint text-on-surface-variant" lang="{{ $heroSub['hintLang'] }}">{{ $heroSub['hint'] }}</span>
                                @endif
                            </p>
                        @endif
                    </div>

                    @if($heroBody['primary'])
                        <p class="font-body-lg text-body-lg text-on-surface-variant max-w-xl leading-relaxed" lang="{{ $heroBody['lang'] }}">
                            {{ $heroBody['primary'] }}
                            @if($heroBody['hint'])
                                <span class="block font-bilingual-hint text-bilingual-hint text-outline mt-1" lang="{{ $heroBody['hintLang'] }}">{{ $heroBody['hint'] }}</span>
                            @endif
                        </p>
                    @endif

                    <!-- Primary CTAs: the routes come from the panel's whitelist, never from a
                         free-text URL — a public button is not a place to paste a link. -->
                    <div class="flex flex-wrap items-center gap-space-md pt-space-xs">
                        <a class="inline-flex items-center justify-center gap-space-xs px-space-xl py-space-md rounded-xl bg-primary-container text-on-primary font-label-lg text-label-lg shadow-md hover:bg-primary hover:shadow-lg transition-all transform hover:-translate-y-0.5"
                           href="{{ route($hero['primary_button']) }}">
                            <span class="material-symbols-outlined text-[22px]">volunteer_activism</span>
                            <span>{{ $primaryLabel[0] }}</span>
                        </a>
                        @if($hero['secondary_on'])
                            <a class="inline-flex items-center justify-center gap-space-xs px-space-xl py-space-md rounded-xl bg-surface-container-lowest text-on-surface font-label-lg text-label-lg shadow-sm hover:bg-surface-container-high transition-all"
                               data-hero-secondary
                               href="{{ route($hero['secondary_button']) }}">
                                <span class="material-symbols-outlined text-[20px] text-primary">search</span>
                                <span>{{ $secondaryLabel[0] }}</span>
                            </a>
                        @endif
                    </div>

                    <!-- Quick Trust Badges Row -->
                    <div class="flex flex-wrap items-center gap-space-lg pt-space-sm text-on-surface-variant">
                        <div class="flex items-center gap-space-xs">
                            <span class="material-symbols-outlined text-primary text-[20px]">verified_user</span>
                            <span class="font-label-sm text-label-sm font-semibold">৬-সংখ্যার হস্তান্তর পিন</span>
                        </div>
                        <div class="flex items-center gap-space-xs">
                            <span class="material-symbols-outlined text-secondary text-[20px]">handshake</span>
                            <span class="font-label-sm text-label-sm font-semibold">সমান মর্যাদার নিশ্চয়তা</span>
                        </div>
                        <div class="flex items-center gap-space-xs">
                            <span class="material-symbols-outlined text-primary text-[20px]">money_off</span>
                            <span class="font-label-sm text-label-sm font-semibold">শতভাগ বিনামূল্যে</span>
                        </div>
                    </div>
                </div>

                <!-- Visual / Graphic Card Column -->
                <div class="lg:col-span-5 relative">
                    <div class="relative bg-surface-container-lowest p-space-lg rounded-2xl shadow-xl overflow-hidden">

                        <!-- Top Card Header -->
                        <div class="flex items-center justify-between pb-space-sm mb-space-sm bg-surface-container-low -mx-space-lg -mt-lg px-space-lg pt-space-md">
                            <div class="flex items-center gap-space-xs">
                                <span class="w-3 h-3 rounded-full bg-primary"></span>
                                <span class="font-label-md text-label-md text-on-surface font-bold uppercase tracking-wider">লাইভ উপহার প্রবাহ</span>
                            </div>
                            <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant font-medium">ঢাকা</span>
                        </div>

                        <div class="relative rounded-xl overflow-hidden aspect-[16/10] mb-space-md shadow-inner">
                            <img class="w-full h-full object-cover"
                                 src="/images/{{ $heroPhoto }}"
                                 alt="{{ $hero['title_bn'] }}" loading="eager"/>
                            <div class="absolute top-3 left-3 bg-primary-container text-on-primary font-label-sm text-label-sm font-bold px-2 py-1 rounded-full shadow-md flex items-center gap-1">
                                <span class="material-symbols-outlined text-[14px]">check_circle</span>
                                <span>হস্তান্তর সম্পন্ন</span>
                            </div>
                        </div>

                        {{-- The newest public gratitude note, if there is one. The old card showed a
                             fixed quote from a fixed neighbour — true of nobody, on every visit. --}}
                        @php $heroNote = $stories->first(); @endphp
                        @if($heroNote)
                            <div class="bg-surface-container-low p-space-md rounded-xl flex items-start gap-space-sm">
                                <div class="w-9 h-9 rounded-full bg-secondary-container text-on-secondary flex items-center justify-center shrink-0 font-bold font-title-sm">
                                    {{ mb_substr($heroNote->author?->name ?? 'হ', 0, 1) }}
                                </div>
                                <div class="flex flex-col min-w-0">
                                    <div class="flex items-center gap-space-xs">
                                        <span class="font-label-md text-label-md font-bold text-on-surface truncate">{{ $heroNote->author?->name }}</span>
                                        <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">• {{ $heroNote->created_at?->diffForHumans() }}</span>
                                    </div>
                                    <p class="font-body-sm text-body-sm text-on-surface-variant italic line-clamp-3">
                                        “{{ \Illuminate\Support\Str::limit($heroNote->body, 160) }}”
                                    </p>
                                    <a href="{{ route('stories.index') }}" class="mt-1 font-label-sm text-label-sm text-primary font-medium hover:underline">
                                        সব গল্প দেখুন
                                    </a>
                                </div>
                            </div>
                        @endif

                    </div>
                </div>
            </div>
        </div>
    </section>
@endif

@if($has('counters'))
    {{-- ============================================== LIVE COUNTER STRIP --}}
    {{-- Every tile says whether its number is live or promotional. The steward decides which
         tiles appear and what a promotional tile says; a live tile can only ever show what the
         database holds. Silently mixing the two is how a platform ends up "trusted" by numbers
         nobody can reproduce. --}}
    <section class="w-full bg-surface-container-lowest py-space-lg border-y border-outline-variant/30">
        <div class="max-w-[1280px] mx-auto px-margin">
            {{-- Static class map, not `lg:grid-cols-{{ n }}`: the prebuilt CSS only carries the
                 classes it was compiled with, so an interpolated count would silently not exist. --}}
            @php $counterGrid = [1 => 'lg:grid-cols-1', 2 => 'lg:grid-cols-2', 3 => 'lg:grid-cols-3'][count($counters)] ?? 'lg:grid-cols-4'; @endphp
            <div class="grid grid-cols-2 {{ $counterGrid }} gap-gutter">
                @foreach($counters as $tile)
                    <div class="flex flex-col items-start px-space-sm">
                        <span class="font-label-sm text-label-sm uppercase font-bold tracking-wider text-on-surface-variant">
                            {{ $tile['label_bn'] }}
                        </span>
                        <span class="font-display-lg text-display-lg text-on-surface font-extrabold tracking-tight">
                            {{ \App\Support\Lang::number($tile['value']) }}
                        </span>
                        <span class="flex items-center gap-1 font-bilingual-hint text-bilingual-hint {{ $tile['live'] ? 'text-primary' : 'text-outline' }}">
                            <span class="material-symbols-outlined text-[13px]">{{ $tile['live'] ? 'bolt' : 'campaign' }}</span>
                            {{ $tile['live'] ? 'লাইভ' : 'প্রচারমূলক' }} · {{ $tile['note_bn'] }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif

@if($has('campaign'))
    {{-- ================================================ FEATURED CAMPAIGN --}}
    <section class="w-full bg-surface py-space-md">
        <div class="max-w-[1280px] mx-auto px-margin">
            <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-primary-container via-primary to-on-surface text-on-primary p-space-lg shadow-md">
                <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-space-lg">
                    <div class="flex items-center gap-space-md">
                        <div class="w-14 h-14 rounded-2xl bg-surface-container-lowest/15 backdrop-blur-md flex items-center justify-center shrink-0 text-on-primary">
                            <span class="material-symbols-outlined text-[32px] text-secondary-fixed">{{ $featuredCampaign->icon ?? 'ac_unit' }}</span>
                        </div>
                        <div class="flex flex-col">
                            <div class="flex items-center gap-space-xs flex-wrap">
                                <span class="bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm font-bold px-2 py-0.5 rounded-full">{{ $featuredCampaign->eyebrow ?? 'চলমান অভিযান' }}</span>
                                <span class="font-bilingual-hint text-bilingual-hint text-primary-fixed">{{ $featuredCampaign->eyebrow_bn ?? '' }}</span>
                            </div>
                            <h2 class="font-headline-sm text-headline-sm font-bold text-on-primary mt-0.5">
                                {{ $featuredCampaign->title }}
                            </h2>
                            <p class="font-body-sm text-body-sm text-primary-fixed-dim max-w-xl">
                                {{ $featuredCampaign->summary ?? '' }}
                            </p>
                        </div>
                    </div>
                    <div class="flex items-center gap-space-sm shrink-0 w-full md:w-auto">
                        <a class="w-full md:w-auto inline-flex items-center justify-center gap-space-xs px-space-lg py-space-sm rounded-xl bg-secondary-container text-on-secondary font-label-lg text-label-lg shadow-sm hover:brightness-105 transition-all"
                           href="{{ route('campaigns.show', $featuredCampaign) }}">
                            <span>{{ $featuredCampaign->cta_label ?? 'এগিয়ে আসুন' }}</span>
                            <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif

{{-- The five section partials, drawn in the steward's order. Each `@include` is guarded by the
     same `$has()` the branches above use, so the order in the panel is the order on the page. --}}
@foreach(array_keys($sections) as $key)
    @switch($key)
        @case('filters')
            @include('pages.home.partials.filters')
            @break
        @case('grid')
            @include('pages.home.partials.grid')
            @break
        @case('protocol')
            @include('pages.home.partials.protocol')
            @break
        @case('stories')
            @include('pages.home.partials.stories')
            @break
        @case('cta')
            @include('pages.home.partials.cta')
            @break
    @endswitch
@endforeach

</div>
@endsection
