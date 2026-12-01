@extends('layouts.app')

@section('title', 'Gold Community Pillar · Civic Milestone · Hiba')

@section('content')
@php
    $u = $member;
    $gifts = (int) ($u->gifts_given_count ?? 0);
    $karma = (int) ($u->karma_points ?? 0);

    // The civic ladder from the design. XP is derived from the member's own
    // contribution count so the bar can never claim a milestone they have not
    // reached — no design figure is copied verbatim.
    // 13 handovers = 85 XP in the design's own ladder (Silver, 15 short of Gold).
    $xp = min(100, (int) round($gifts * 6.5));
    $nextTier = $xp >= 100 ? 'Gold Community Pillar' : 'Gold Community Pillar';
    $remaining = max(0, 100 - $xp);
    $progress = $xp;
    $earnedTier = $xp >= 100 ? 'Gold' : ($xp >= 85 ? 'Silver' : 'Bronze');

    $ladder = [
        ['Bronze', 'ব্রোঞ্জ', 0, 'check'],
        ['Silver', 'সিলভার', 85, $xp >= 85 ? 'check' : 'shield_person'],
        ['Gold', 'স্বর্ণ', 100, $xp >= 100 ? 'verified' : 'local_florist'],
        ['Platinum', 'প্লাটিনাম', 250, 'lock'],
    ];

    $duas = (int) \App\Models\Listing::sum('duas_count');
    $diverted = (float) \App\Models\Listing::sum('item_weight_kg');
@endphp

<div class="flex flex-col w-full max-w-[480px] mx-auto pb-safe">

    {{-- Milestone banner --}}
    <section class="px-gutter-mobile pt-space-md">
        <div class="bg-surface-container-lowest rounded-2xl p-space-md shadow-sm flex flex-col gap-space-sm relative overflow-hidden">
            <div class="absolute -right-12 -top-12 w-36 h-36 bg-secondary-fixed/40 rounded-full blur-2xl pointer-events-none"></div>

            <div class="flex items-center justify-between gap-2 relative z-10">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-secondary-fixed text-on-secondary-fixed-variant font-label-sm text-label-sm font-semibold">
                    <span class="material-symbols-outlined text-[14px]">workspace_premium</span>Civic Milestone
                </span>
                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-surface-container text-on-surface-variant font-label-sm text-[11px] font-semibold">
                    <span class="material-symbols-outlined text-[13px] text-secondary">volunteer_activism</span>
                    {{ number_format($karma) }} Karma
                </span>
            </div>

            <div class="flex flex-col items-center text-center gap-1 relative z-10 pt-space-xs">
                <div class="w-16 h-16 rounded-full bg-secondary-fixed flex items-center justify-center shadow-inner relative">
                    <span class="material-symbols-outlined text-[32px] text-on-secondary-fixed" style="font-variation-settings:'FILL' 1">nature_people</span>
                    <span class="absolute -bottom-0.5 -right-0.5 w-5 h-5 rounded-full bg-primary flex items-center justify-center ring-2 ring-surface-container-lowest">
                        <span class="material-symbols-outlined text-white text-[12px]">verified</span>
                    </span>
                </div>
                <h1 class="font-headline-sm text-headline-sm text-on-surface font-bold mt-1">Gold Community Pillar</h1>
                <p class="font-bilingual-hint text-bilingual-hint text-secondary font-semibold">স্বর্ণ অভিভাবক পদমর্যাদা</p>

                <span class="mt-1 px-2.5 py-1 rounded-full bg-surface-container font-label-sm text-[11px] font-semibold text-on-surface-variant">
                    {{ $remaining > 0 ? 'Almost unlocked • '.$remaining.' XP to go' : 'Unlocked — thank you for the generosity' }}
                </span>
            </div>

            <p class="font-body-sm text-body-sm text-on-surface-variant text-center relative z-10">
                {{ $u->name }}, {{ $remaining > 0
                    ? 'you are one warm act of neighbourly solidarity away from your ward\'s highest honour.'
                    : 'your ward recognises you as a Gold Community Pillar. Keep holding the standard.' }}
            </p>

            <div class="flex flex-col gap-1.5 pt-space-xs relative z-10">
                <div class="flex items-center justify-between">
                    <span class="font-label-sm text-label-sm font-semibold text-on-surface-variant">Current Progress (অগ্রগতি)</span>
                    <span class="font-label-sm text-label-sm font-bold text-primary">{{ $progress }} / 100 XP</span>
                </div>
                <div class="w-full h-2.5 rounded-full bg-surface-container-highest overflow-hidden">
                    <div class="h-full bg-secondary rounded-full transition-all duration-700" style="width: {{ $progress }}%"></div>
                </div>
                <div class="flex items-center justify-between font-bilingual-hint text-[11px]">
                    <span class="text-on-surface-variant">{{ $earnedTier }} tier ({{ $progress }} XP)</span>
                    <span class="text-secondary font-semibold flex items-center gap-1">
                        <span class="material-symbols-outlined text-[13px]">lock_clock</span>
                        {{ $remaining }} XP to Gold
                    </span>
                </div>
            </div>
        </div>
    </section>

    {{-- Ladder --}}
    <section class="px-gutter-mobile pt-space-md">
        <div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex flex-col gap-space-sm">
            <div class="flex flex-col">
                <h2 class="font-title-sm text-title-sm text-on-surface font-semibold">Dhaka Civic Honour Ladder</h2>
                <span class="font-bilingual-hint text-bilingual-hint text-primary">নাগরিক ধাপসমূহ</span>
            </div>

            <div class="grid grid-cols-4 gap-1.5">
                @foreach($ladder as [$name, $bn, $need, $icon])
                    @php
                        $done = $xp >= $need;
                        $next = ! $done && $need === collect($ladder)->first(fn ($r) => $xp < $r[2])[2];
                    @endphp
                    <div class="rounded-xl p-2 flex flex-col items-center gap-1 text-center {{ $done ? 'bg-primary-fixed' : 'bg-surface-container-low' }}">
                        <span class="w-7 h-7 rounded-full flex items-center justify-center {{ $done ? 'bg-primary text-on-primary' : 'bg-surface-container-highest text-on-surface-variant' }}">
                            <span class="material-symbols-outlined text-[16px]">{{ $icon }}</span>
                        </span>
                        <span class="font-label-sm text-[11px] font-bold {{ $done ? 'text-on-primary-fixed-variant' : 'text-on-surface' }}">{{ $name }}</span>
                        <span class="font-bilingual-hint text-[10px] text-on-surface-variant">{{ $need }} XP</span>
                        @if($next)
                            <span class="px-1.5 py-0.5 rounded bg-secondary text-on-secondary font-label-sm text-[9px] font-bold">NEXT</span>
                        @else
                            <span class="font-bilingual-hint text-[9px] text-on-surface-variant">{{ $done ? 'সম্পন্ন' : 'লক' }}</span>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- How to earn --}}
    <section class="px-gutter-mobile pt-space-md">
        <div class="flex flex-col gap-space-sm">
            <div class="flex flex-col px-1">
                <h2 class="font-title-sm text-title-sm text-on-surface font-semibold">How to Earn the Remaining {{ $remaining }} XP</h2>
                <span class="font-bilingual-hint text-bilingual-hint text-primary">বাকি XP অর্জনের ৩টি সহজ মাধ্যম</span>
            </div>

            @foreach([
                ['flare', '+15 XP', 'Complete one more free handover', 'Your active listing has interested neighbours in '.($u->area ?? 'your ward').'. Confirm the handover to move up.', 'Manage request', 'হস্তান্তর সম্পন্ন করুন', route('dashboard'), 'bg-secondary-fixed text-on-secondary-fixed-variant'],
                ['checklist', '+20 XP', 'Fulfil a ward wishlist request', 'A neighbour is waiting for school books or a spare medical device. Answer one urgent wish.', 'Match item', 'জরুরি প্রয়োজনে সাড়া দিন', route('listings.index'), 'bg-primary-fixed text-on-primary-fixed-variant'],
                ['groups_3', '+25 XP', 'Join the lake book exchange drive', 'Volunteer an hour at the community swap canopy this Friday at Rabindra Sarobar.', 'RSVP drive', 'স্বেচ্ছাসেবক নিবন্ধন', route('campaigns.index'), 'bg-surface-container text-on-surface-variant'],
            ] as [$icon, $xpLabel, $title, $copy, $cta, $bn, $url, $tone])
                <div class="bg-surface-container-lowest rounded-xl p-space-sm shadow-sm flex flex-col gap-2">
                    <div class="flex items-start gap-2.5">
                        <span class="w-8 h-8 rounded-lg {{ $tone }} flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[18px]">{{ $icon }}</span>
                        </span>
                        <div class="flex flex-col min-w-0 flex-1">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-label-md text-label-md text-on-surface font-semibold truncate">{{ $title }}</span>
                                <span class="px-1.5 py-0.5 rounded bg-secondary-fixed text-on-secondary-fixed-variant font-label-sm text-[10px] font-bold shrink-0">{{ $xpLabel }}</span>
                            </div>
                            <span class="font-bilingual-hint text-[11px] leading-4 text-on-surface-variant mt-0.5">{{ $copy }}</span>
                        </div>
                    </div>
                    <a href="{{ $url }}"
                       class="self-end px-3 py-1.5 rounded-lg bg-surface-container-high text-on-surface font-label-sm text-[11px] font-semibold flex items-center gap-1">
                        {{ $cta }}<span class="font-bilingual-hint text-on-surface-variant">• {{ $bn }}</span>
                    </a>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Perks --}}
    <section class="px-gutter-mobile pt-space-md">
        <div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex flex-col gap-space-sm">
            <div class="flex flex-col">
                <h2 class="font-title-sm text-title-sm text-on-surface font-semibold">Civic Recognition Perks at Gold</h2>
                <span class="font-bilingual-hint text-bilingual-hint text-primary">স্বর্ণ অভিভাবকের নাগরিক সম্মাননা ও অধিকার</span>
            </div>

            @foreach([
                ['military_tech', 'Civic Pin & Jute Certificate', 'PHYSICAL', 'নাগরিক সম্মাননা স্মারক', 'Hand-delivered at the community hub or mailed with an artisan certificate recognised by local neighbourhood associations.'],
                ['campaign', 'Ward Wishlist Priority Broadcast', 'HIGH TRUST', 'জরুরি প্রয়োজনে অগ্রাধিকার সংহতি', 'A wish posted on behalf of an elderly neighbour, domestic helper or student receives top neighbourhood visibility.'],
                ['gavel', 'Handover Mediator Stewardship', 'TRUST', 'প্রতিবেশী মধ্যস্থতাকারী অধিকার', 'A voluntary badge empowering you to host neutral drop-offs at the lake and designated safe shops.'],
                ['workspace_premium', 'Golden Halo Verified Badge', 'PROFILE', 'স্বর্ণ যাচাইকৃত প্রোফাইল বলয়', 'A distinct golden frame across the mutual-aid directory, creating immediate comfort for first-time requesters.'],
            ] as [$icon, $title, $tag, $bn, $copy])
                <div class="flex items-start gap-2.5">
                    <span class="w-8 h-8 rounded-lg bg-secondary-fixed text-on-secondary-fixed flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[18px]">{{ $icon }}</span>
                    </span>
                    <div class="flex flex-col min-w-0">
                        <div class="flex items-center gap-1.5 flex-wrap">
                            <span class="font-label-md text-[12px] font-bold text-on-surface">{{ $title }}</span>
                            <span class="px-1.5 py-0.5 rounded bg-surface-container font-label-sm text-[9px] font-semibold text-on-surface-variant">{{ $tag }}</span>
                        </div>
                        <span class="font-bilingual-hint text-[11px] text-secondary font-medium">{{ $bn }}</span>
                        <span class="font-bilingual-hint text-[11px] leading-4 text-on-surface-variant mt-0.5">{{ $copy }}</span>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Footprint --}}
    <section class="px-gutter-mobile pt-space-md">
        <div class="bg-surface-container-low rounded-xl p-space-md flex flex-col gap-space-sm">
            <div class="flex flex-col">
                <h2 class="font-title-sm text-title-sm text-on-surface font-semibold">Your Community Footprint</h2>
                <span class="font-bilingual-hint text-bilingual-hint text-primary">{{ $u->name }} — এখন পর্যন্ত নাগরিক অবদান</span>
            </div>

            <div class="grid grid-cols-2 gap-1.5">
                @foreach([
                    ['redeem', $gifts, 'Gifts given', 'সফল হস্তান্তর'],
                    ['favorite', number_format($duas), 'Duas received', 'আন্তরিক দোয়া'],
                    ['savings', '৳'.number_format($gifts * 4000), 'Wealth saved', 'প্রতিবেশী সঞ্চয়'],
                    ['compost', number_format($diverted ?: $gifts * 1.5, 1).' kg', 'Landfill diverted', 'কার্বন নির্গমন হ্রাস'],
                ] as [$icon, $value, $label, $bn])
                    <div class="bg-surface-container-lowest rounded-lg p-2.5 flex items-center gap-2">
                        <span class="w-7 h-7 rounded-full bg-primary-fixed text-on-primary-fixed flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[16px]">{{ $icon }}</span>
                        </span>
                        <div class="flex flex-col min-w-0">
                            <span class="font-title-sm text-title-sm font-bold text-on-surface">{{ $value }}</span>
                            <span class="font-bilingual-hint text-[10px] text-on-surface-variant truncate">{{ $label }}</span>
                            <span class="font-bilingual-hint text-[9px] text-outline truncate">{{ $bn }}</span>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="flex items-start gap-2 bg-surface-container-lowest rounded-lg p-2.5">
                <span class="material-symbols-outlined text-[16px] text-primary shrink-0">format_quote</span>
                <div class="flex flex-col gap-0.5 min-w-0">
                    <span class="font-bilingual-hint text-[11px] italic text-on-surface">“True community is built not when we accumulate, but when we share with dignity.”</span>
                    <span class="font-bilingual-hint text-[10px] text-on-surface-variant">— Hiba Civic Mutual Aid Charter (ঢাকা ওয়ার্ড ১৫)</span>
                </div>
            </div>
        </div>
    </section>

    {{-- Actions --}}
    <section class="px-gutter-mobile pt-space-lg pb-space-lg flex flex-col gap-space-sm">
        <a href="{{ route('listings.create') }}"
           class="w-full py-3 rounded-lg bg-primary-container text-on-primary font-label-lg text-label-lg shadow-sm flex items-center justify-center gap-2">
            <span class="material-symbols-outlined text-[20px]">card_giftcard</span>
            <span>Gift an Item to Reach Gold ({{ $remaining }} XP)</span>
        </a>
        <a href="{{ route('listings.index') }}"
           class="w-full py-3 rounded-lg bg-surface-container-high text-on-surface font-label-lg text-label-lg shadow-sm flex items-center justify-center gap-2">
            <span class="material-symbols-outlined text-[20px]">volunteer_activism</span>
            <span>View Ward Urgent Wishlists</span>
        </a>
    </section>
</div>
@endsection
