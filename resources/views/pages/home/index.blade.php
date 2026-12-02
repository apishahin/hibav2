@extends('layouts.app')

@section('title', 'Hiba (হীবা) · Give what you can, receive what you need with dignity')

@section('content')
<div class="flex flex-col w-full">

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
                    <span class="font-label-sm text-label-sm font-semibold tracking-wide uppercase text-primary">Civic Mutual Aid Network</span>
                    <span class="text-outline-variant">•</span>
                    <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant font-medium">বাংলাদেশ জুড়ে নিঃশর্ত উপহার প্ল্যাটফর্ম</span>
                </div>
                <div class="inline-flex items-center gap-space-xs bg-surface-container-high/80 backdrop-blur-md px-space-md py-space-xs rounded-full shadow-sm">
                    <span class="material-symbols-outlined text-[18px] text-secondary">location_on</span>
                    <span class="font-label-md text-label-md text-on-surface font-semibold">Active Hub: Dhaka City</span>
                    {{-- Count comes from the DB (HomeController $totalCount); the "1,240" in the
                 original screen was invented, so it is only used as a label when the
                 live figure is bigger than what the feed can show. --}}
                    <span class="font-label-sm text-label-sm text-on-surface-variant bg-surface-container-lowest px-2 py-0.5 rounded-full">{{ number_format($totalCount) }} gifts ready</span>
                </div>
            </div>

            <!-- Main Asymmetric Hero Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter items-center">

                <!-- Text Column -->
                <div class="lg:col-span-7 flex flex-col gap-space-md">
                    <div class="flex flex-col gap-space-xs">
                        <h1 class="font-display-lg text-display-lg text-on-surface font-bold tracking-tight">
                            Give what you can, <br class="hidden sm:inline"/>
                            <span class="text-primary font-extrabold">receive what you need</span> <br/>
                            with dignity.
                        </h1>
                        <p class="font-headline-sm text-headline-sm text-primary-container font-medium mt-space-xs">
                            সম্মান ও ভালোবাসায় মুক্ত উপহারের নাগরিক মেলবন্ধন
                        </p>
                    </div>

                    <p class="font-body-lg text-body-lg text-on-surface-variant max-w-xl leading-relaxed">
                        Hiba is a 100% free, neighbor-to-neighbor gifting network across Bangladesh. Zero platform fees, zero buying or selling, and no patronizing charity. Simply neighbors sharing abundance with respect.
                    </p>

                    <!-- Primary CTAs -->
                    <div class="flex flex-wrap items-center gap-space-md pt-space-xs">
                        <a class="inline-flex items-center justify-center gap-space-xs px-space-xl py-space-md rounded-xl bg-primary-container text-on-primary font-label-lg text-label-lg shadow-md hover:bg-primary hover:shadow-lg transition-all transform hover:-translate-y-0.5"
                           data-path="give-an-item" href="{{ route('listings.create') }}">
                            <span class="material-symbols-outlined text-[22px]">volunteer_activism</span>
                            <span>+ Give an Item <span class="font-bilingual-hint text-bilingual-hint opacity-95">/ উপহার দিন</span></span>
                        </a>
                        <a class="inline-flex items-center justify-center gap-space-xs px-space-xl py-space-md rounded-xl bg-surface-container-lowest text-on-surface font-label-lg text-label-lg shadow-sm hover:bg-surface-container-high transition-all" href="#discovery-feed">
                            <span class="material-symbols-outlined text-[20px] text-primary">search</span>
                            <span>Explore {{ number_format($totalCount) }}+ Free Items</span>
                        </a>
                    </div>

                    <!-- Quick Trust Badges Row -->
                    <div class="flex flex-wrap items-center gap-space-lg pt-space-sm text-on-surface-variant">
                        <div class="flex items-center gap-space-xs">
                            <span class="material-symbols-outlined text-primary text-[20px]">verified_user</span>
                            <span class="font-label-sm text-label-sm font-semibold">6-Digit Handover Pin</span>
                        </div>
                        <div class="flex items-center gap-space-xs">
                            <span class="material-symbols-outlined text-secondary text-[20px]">handshake</span>
                            <span class="font-label-sm text-label-sm font-semibold">Equal Dignity Guarantee</span>
                        </div>
                        <div class="flex items-center gap-space-xs">
                            <span class="material-symbols-outlined text-primary text-[20px]">money_off</span>
                            <span class="font-label-sm text-label-sm font-semibold">100% Free Forever</span>
                        </div>
                    </div>
                </div>

                <!-- Visual / Graphic Card Column -->
                <div class="lg:col-span-5 relative">
                    <div class="relative bg-surface-container-lowest p-space-lg rounded-2xl shadow-xl overflow-hidden">

                        <!-- Top Card Header -->
                        <div class="flex items-center justify-between pb-space-sm mb-space-sm bg-surface-container-low -mx-space-lg -mt-space-lg px-space-lg pt-space-md">
                            <div class="flex items-center gap-space-xs">
                                <span class="w-3 h-3 rounded-full bg-primary"></span>
                                <span class="font-label-md text-label-md text-on-surface font-bold uppercase tracking-wider">Live Gifting Flow</span>
                            </div>
                            <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant font-medium">ঢাকা • মিরপুর ১০</span>
                        </div>

                        <!-- Visual Snapshot with Gifting Story -->
                        <div class="relative rounded-xl overflow-hidden aspect-[16/10] mb-space-md shadow-inner">
                            <img class="w-full h-full object-cover"
                                 data-alt="Warm natural light photograph of a smiling young mother and student safely handing over a neatly folded clean winter blanket and school textbooks in Dhanmondi Dhaka."
                                 src="/images/{{ $heroPhoto }}"
                                 alt="Neighbors completing a dignified handover in Dhanmondi, Dhaka"/>
                            <div class="absolute top-3 left-3 bg-primary-container text-on-primary font-label-sm text-label-sm font-bold px-2 py-1 rounded-full shadow-md flex items-center gap-1">
                                <span class="material-symbols-outlined text-[14px]">check_circle</span>
                                <span>Just Completed</span>
                            </div>
                            <div class="absolute bottom-3 right-3 bg-surface-container-lowest/90 backdrop-blur-md text-on-surface font-label-sm text-label-sm px-2 py-1 rounded-lg font-semibold shadow-sm">
                                OTP Verified #841-923
                            </div>
                        </div>

                        <!-- Reciprocal Gratitude Note -->
                        <div class="bg-surface-container-low p-space-md rounded-xl flex items-start gap-space-sm">
                            <div class="w-9 h-9 rounded-full bg-secondary-container text-on-secondary flex items-center justify-center shrink-0 font-bold font-title-sm">
                                R
                            </div>
                            <div class="flex flex-col">
                                <div class="flex items-center gap-space-xs">
                                    <span class="font-label-md text-label-md font-bold text-on-surface">Rehana Akter</span>
                                    <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">• 12m ago</span>
                                </div>
                                <p class="font-body-sm text-body-sm text-on-surface-variant italic">
                                    "আমার সন্তানের জন্য ক্লাস ৯ এর সম্পূর্ণ বই পেয়ে গেলাম। ধন্যবাদ ভাইয়া আপনার সদিচ্ছার জন্য।"
                                </p>
                                <div class="flex items-center gap-space-xs mt-1 text-secondary font-label-sm text-label-sm font-medium">
                                    <span class="material-symbols-outlined text-[16px]">favorite</span>
                                    <span>14 neighbors sent blessings (দোয়া)</span>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <!-- Live Community Milestone Counters Banner -->
            <div class="mt-space-2xl grid grid-cols-2 lg:grid-cols-4 gap-gutter bg-surface-container-lowest p-space-lg rounded-2xl shadow-sm">
                @foreach($metrics as $metric)
                    <div class="flex flex-col items-start px-space-sm">
                        <div class="flex items-center gap-space-xs {{ $metric->tone === 'secondary' ? 'text-secondary' : 'text-primary' }} mb-1">
                            <span class="material-symbols-outlined text-[24px]">{{ $metric->icon }}</span>
                            <span class="font-label-sm text-label-sm uppercase font-bold tracking-wider text-on-surface-variant">{{ $metric->label }}</span>
                        </div>
                        <span class="font-display-lg text-display-lg {{ $metric->key === 'transaction_cost' ? 'text-primary' : 'text-on-surface' }} font-extrabold tracking-tight">{{ $metric->value }}</span>
                        <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">{{ $metric->caption_bn }}</span>
                    </div>
                @endforeach
            </div>

        </div>
    </section>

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
                            <div class="flex items-center gap-space-xs">
                                <span class="bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm font-bold px-2 py-0.5 rounded-full uppercase">{{ $featuredCampaign->eyebrow ?? 'Urgent Winter Aid' }}</span>
                                <span class="font-bilingual-hint text-bilingual-hint text-primary-fixed">{{ $featuredCampaign->eyebrow_bn ?? 'শীতবস্ত্র উপহার অভিযান ২০২৫' }}</span>
                            </div>
                            <h3 class="font-headline-sm text-headline-sm font-bold text-on-primary mt-0.5">
                                {{ $featuredCampaign->title ?? 'Winter Warmth Drive: Keep 3,000+ vulnerable neighbors warm' }}
                            </h3>
                            <p class="font-body-sm text-body-sm text-primary-fixed-dim max-w-xl">
                                {{ $featuredCampaign->summary ?? '' }}
                            </p>
                        </div>
                    </div>
                    <div class="flex items-center gap-space-sm shrink-0 w-full md:w-auto">
                        <a class="w-full md:w-auto inline-flex items-center justify-center gap-space-xs px-space-lg py-space-sm rounded-xl bg-secondary-container text-on-secondary font-label-lg text-label-lg shadow-sm hover:brightness-105 transition-all"
                           data-path="campaigns" href="{{ $featuredCampaign ? route('campaigns.show', $featuredCampaign) : route('campaigns.index') }}">
                            <span>{{ $featuredCampaign->cta_label ?? 'Donate Warm Clothes' }}</span>
                            <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- =================================== INTERACTIVE FILTER & DISCOVERY --}}
    @include('pages.home.partials.filters')

    {{-- ============================================ 8-CARD LISTING GRID --}}
    @include('pages.home.partials.grid')

    {{-- ================================================== HOW HIBA WORKS --}}
    @include('pages.home.partials.protocol')

    {{-- ============================================== GRATITUDE SNIPPETS --}}
    @include('pages.home.partials.stories')

    {{-- ===================================================== BOTTOM CTA --}}
    @include('pages.home.partials.cta')

</div>
@endsection
