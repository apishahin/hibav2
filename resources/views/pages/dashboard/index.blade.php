@extends('layouts.app')

@section('title', 'Member Dashboard · Hiba')

@section('content')
<div class="flex flex-col w-full">
<div class="max-w-[1280px] mx-auto px-margin py-space-xl w-full flex flex-col gap-space-xl">
<!-- Top Breadcrumb & Status Ribbon -->
<div class="flex flex-wrap items-center justify-between gap-space-sm">
<div class="flex items-center gap-space-xs font-label-md text-label-md text-on-surface-variant">
<span>Home</span>
<span class="material-symbols-outlined text-[14px]">chevron_right</span>
<span>Dhaka Hub</span>
<span class="material-symbols-outlined text-[14px]">chevron_right</span>
<span class="text-primary font-semibold">Member Dashboard · ধানমন্ডি ১৫</span>
</div>
<div class="inline-flex items-center gap-space-xs px-space-md py-space-xs rounded-full bg-surface-container-high text-on-surface font-label-sm text-label-sm shadow-sm">
<span class="w-2 h-2 rounded-full bg-primary animate-pulse"></span>
{{-- A number a reader can check: open gifts, counted now. --}}
<span>Live Civic Pulse: {{ $civicPulse ?? 0 }} {{ ($civicPulse ?? 0) === 1 ? 'gift' : 'gifts' }} waiting for a neighbour in Dhaka now</span>
</div>
</div>
<!-- Section 1: Member Profile & Impact Summary Header -->
<section class="w-full bg-surface-container-lowest rounded-xl p-space-lg md:p-space-xl shadow-md flex flex-col gap-space-lg relative overflow-hidden">
<!-- Decorative Emerald Ambient Tint -->
<div class="absolute -top-24 -right-24 w-80 h-80 rounded-full bg-gradient-to-br from-primary-fixed/20 via-primary-container/10 to-transparent blur-3xl pointer-events-none"></div>
<div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-space-lg relative z-10">
<!-- User Info Group -->
<div class="flex items-start sm:items-center gap-space-md min-w-0">
<div class="relative shrink-0">
<div class="w-20 h-20 sm:w-24 sm:h-24 rounded-full bg-primary-container text-on-primary font-headline-md text-headline-md flex items-center justify-center font-bold shadow-md">
              {{ $user->avatarGlyph() }}
            </div>
<div class="absolute -bottom-1 -right-1 w-7 h-7 rounded-full bg-secondary-fixed text-on-secondary-fixed flex items-center justify-center shadow-sm" title="Active Neighbor">
<span class="material-symbols-outlined text-[16px]">verified</span>
</div>
</div>
<div class="flex flex-col gap-space-xs min-w-0">
<div class="flex flex-wrap items-center gap-space-xs">
<h1 class="font-headline-md text-headline-md text-on-surface font-bold tracking-tight">{{ $user->name }}</h1>
<span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant font-medium">({{ $user->name_bn ?? $user->area }})</span>
<span class="inline-flex items-center gap-space-xs px-space-xs py-0.5 rounded-full bg-surface-container-high text-on-surface font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[14px] text-primary">badge</span>
<span>{{ $user->email_verified_at ? 'Email যাচাইকৃত' : 'যাচাই বাকি' }}</span>
</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant flex flex-wrap items-center gap-x-space-sm gap-y-0.5">
<span class="flex items-center gap-1">
<span class="material-symbols-outlined text-[16px] text-primary">location_on</span>
                {{ $user->area }}@if($user->ward) · {{ $user->ward->name_en }}@endif
              </span>
<span>•</span>
<span>সদস্য {{ $user->created_at?->format('M Y') }} থেকে</span>
<span>•</span>
<span class="text-secondary font-medium">{{ $user->trust_label ?? 'Verified neighbour' }}</span>
</p>
<!-- Tier Level Progress bar -->
<div class="mt-space-xs max-w-md w-full bg-surface-container-low rounded-lg p-space-xs"><div class="flex items-center justify-between font-label-sm text-label-sm text-on-surface-variant mb-1"><span class="font-semibold text-primary flex items-center gap-1"><span class="material-symbols-outlined text-[14px]">verified</span> Silver Neighborhood Steward (রৌপ্য স্টুয়ার্ড)</span><span class="font-medium text-on-surface">85 / 100 XP</span></div><div class="w-full h-2 rounded-full bg-surface-container-highest overflow-hidden"><div class="h-full bg-primary-container rounded-full transition-all duration-500" style="width: 85%;"></div></div><div class="flex items-center justify-between mt-1 font-bilingual-hint text-[11px]"><span class="text-on-surface-variant">15 XP to Gold Community Pillar (স্বর্ণ অভিভাবক)</span><span class="inline-flex items-center gap-0.5 text-secondary font-medium"><span class="material-symbols-outlined text-[12px]">volunteer_activism</span> 445 Karma (+25 freshly earned)</span></div></div>
</div>
</div>
<!-- Action CTAs -->
<div class="flex flex-wrap sm:flex-nowrap items-center gap-space-xs w-full lg:w-auto shrink-0">
<a href="{{ route('listings.create') }}" class="flex-1 sm:flex-none inline-flex items-center justify-center gap-space-xs px-space-md py-space-sm rounded-lg bg-primary-container text-on-primary font-label-lg text-label-lg shadow-sm hover:bg-primary transition-all">
<span class="material-symbols-outlined text-[18px]">volunteer_activism</span>
<span>+ Give an Item <span class="opacity-90 font-bilingual-hint text-bilingual-hint">/ উপহার দিন</span></span>
</a>
<a href="{{ route('profile.show') }}" class="flex-1 sm:flex-none inline-flex items-center justify-center gap-space-xs px-space-md py-space-sm rounded-lg bg-surface-container text-on-surface font-label-lg text-label-lg hover:bg-surface-container-high transition-colors">
<span class="material-symbols-outlined text-[18px]">account_circle</span>
<span>Public Profile</span>
</a>
<a href="{{ route('notifications.index') }}" class="flex-1 sm:flex-none inline-flex items-center justify-center gap-space-xs px-space-md py-space-sm rounded-lg bg-secondary-fixed text-on-secondary-fixed font-label-lg text-label-lg hover:bg-secondary-fixed-dim transition-colors" title="Neighborhood Wishlist Alerts">
<span class="material-symbols-outlined text-[18px]">notifications_active</span>
<span>Alerts ({{ $unreadAlerts }})</span>
</a>
</div>
</div>
<!-- Quick Impact Metrics Strip -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-space-md pt-space-md border-t border-surface-container-high"><div class="p-space-md rounded-lg bg-surface-container-low flex flex-col gap-0.5"><span class="font-label-md text-label-md">Items Shared</span><span class="font-headline-md text-headline-md text-primary font-bold">{{ $stats['shared'] }} <span class="font-title-sm text-title-sm font-normal text-on-surface-variant">টি</span></span></div><div class="p-space-md rounded-lg bg-surface-container-low flex flex-col gap-0.5"><span class="font-label-md text-label-md">Dua &amp; Gratitude</span><span class="font-headline-md text-headline-md text-secondary font-bold">{{ $stats['duas'] }} <span class="font-title-sm text-title-sm font-normal text-on-surface-variant">বার</span></span></div><div class="p-space-md rounded-lg bg-surface-container-low flex flex-col gap-0.5"><span class="font-label-md text-label-md">Handed Over</span><span class="font-headline-md text-headline-md text-on-surface font-bold">{{ $stats['handed'] }} <span class="font-title-sm text-title-sm font-normal text-on-surface-variant">টি</span></span></div><div class="p-space-md rounded-lg bg-surface-container-low flex flex-col gap-0.5"><span class="font-label-md text-label-md">Dignity Score</span><span class="font-headline-md text-headline-md text-primary-container font-bold">{{ $stats['dignity'] }}%</span></div></div></section>
<!-- Main Workspace Grid: Left Column for Active Operations (8 cols), Right Column for Honors & Chronicle (4 cols) -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-xl items-start">
<!-- LEFT COLUMN: Handover Management & Active Listings (8 Cols) -->
<div class="lg:col-span-8 flex flex-col gap-space-xl">
<!-- Tabs Navigation -->
<div class="bg-surface-container-lowest rounded-xl p-space-xs shadow-sm flex flex-wrap gap-space-xs" id="management-tabs">
    {{-- Four chips over one list: each one shows the rows it counts. The numbers are the
         member's own (open gifts, live handovers, completed, saved), not four slogan badges. --}}
    @foreach([
        ['listings', 'Active Listings &amp; Requests', $managementCounts['listings'], 'bg-primary-container text-on-primary', 'bg-on-primary/20'],
        ['handovers', 'Handover In Progress', $managementCounts['handovers'], 'bg-primary-container text-on-primary', 'bg-on-primary/20'],
        ['completed', 'Completed Gifts', $managementCounts['completed'], 'bg-primary-container text-on-primary', 'bg-on-primary/20'],
        ['saved', 'Saved Wishlists', $managementCounts['saved'], 'bg-primary-container text-on-primary', 'bg-on-primary/20'],
    ] as $i => [$key, $label, $count, $onCls, $badgeOn])
        <button type="button" data-mgmt="{{ $key }}"
                class="mgmt-tab px-space-md py-space-xs rounded-lg font-label-lg text-label-lg flex items-center gap-space-xs transition-all {{ $i === 0 ? 'bg-primary-container text-on-primary font-semibold shadow-sm' : 'text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface' }}">
            <span>{!! $label !!}</span>
            <span class="px-1.5 py-0.5 rounded-full font-label-sm text-label-sm {{ $i === 0 ? 'bg-on-primary/20' : 'bg-surface-container-high' }}">{{ \App\Support\Bengali::digits($count) }}</span>
        </button>
    @endforeach
</div>

<!-- PRIORITY CARD: the first open handover of the signed-in member, or nothing at all -->
@php $openHandover = $openHandovers->first(); @endphp
@if($openHandover)
<div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-md flex flex-col gap-space-md relative border-l-4 border-primary-container">
<div class="flex flex-wrap items-center justify-between gap-space-xs pb-space-sm border-b border-surface-container-low">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-primary text-[18px]">check_circle</span>
<span class="font-label-lg text-label-lg text-primary font-bold uppercase tracking-wide">Handover in progress · চলমান হস্তান্তর</span>
</div>
<span class="inline-flex items-center gap-1 font-mono font-label-sm text-label-sm bg-surface-container px-2 py-0.5 rounded-md text-on-surface">{{ $openHandover->listing?->slug ? '#'.strtoupper($openHandover->listing->slug) : '#HO-'.$openHandover->id }}</span>
</div>
<div class="grid grid-cols-1 md:grid-cols-12 gap-space-md items-center">
<div class="md:col-span-6 flex items-start gap-space-sm">
<img alt="{{ $openHandover->listing?->title }}" class="w-20 h-20 rounded-lg object-cover shrink-0 shadow-sm" src="{{ $openHandover->listing?->primaryPhoto() ?? '/images/logo.png' }}"/>
<div class="flex flex-col min-w-0 flex-1">
<span class="font-label-sm text-label-sm text-secondary font-semibold">{{ $openHandover->listing?->title }}</span>
<p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-1">
{{ $openHandover->donor_id === $user->id ? 'আপনি দিচ্ছেন' : ($openHandover->donor?->name.' দিচ্ছেন') }}
→ {{ $openHandover->recipient?->name }}
</p>
<div class="mt-1 flex items-center gap-1 font-label-sm text-label-sm text-on-surface-variant">
<span class="material-symbols-outlined text-[14px] text-primary">schedule</span>
<span>{{ $openHandover->scheduled_at?->format('d M, g:i A') ?? 'সময় নির্ধারিত হয়নি' }}@if($openHandover->safeHub) · {{ $openHandover->safeHub->name_en }}@endif</span>
</div>
</div>
</div>
<div class="md:col-span-6 flex flex-col md:items-end justify-center gap-space-xs bg-surface-container-low p-space-sm rounded-lg">
<a href="{{ route('handovers.journey', $openHandover) }}" class="inline-flex items-center gap-1.5 px-space-md py-space-xs rounded-lg bg-primary text-on-primary font-label-md text-label-md font-semibold">
<span class="material-symbols-outlined text-[16px]">route</span> হস্তান্তর পথ দেখুন
</a>
@if(in_array($user->id, [$openHandover->donor_id, $openHandover->recipient_id], true))
<a href="{{ route('handovers.pin', $openHandover) }}" class="font-label-sm text-label-sm text-primary hover:underline">৬-সংখ্যার কোড দেখুন</a>
@else
<span class="font-bilingual-hint text-[11px] text-on-surface-variant text-right">কোডটি শুধু দাতা ও গ্রহীতা দেখেন</span>
@endif
</div>
</div>
</div>
@endif
<!-- Section: Active Listings & Inflow Requests -->
<div class="flex flex-col gap-space-md" data-mgmt-pane="listings">
<div class="flex items-center justify-between">
<h2 class="font-headline-sm text-headline-sm text-on-surface font-bold">Your Active Gifts &amp; Neighbor Requests</h2>
<span class="font-body-sm text-body-sm text-on-surface-variant">{{ $myOpenGifts }} {{ $myOpenGifts === 1 ? 'gift' : 'gifts' }} open for request</span>
</div>

@forelse($myListings as $gift)
<div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col sm:flex-row items-start sm:items-center justify-between gap-space-sm">
<div class="flex items-start gap-space-md min-w-0 w-full">
<img alt="{{ $gift->title }}" class="w-20 h-20 rounded-lg object-cover shrink-0 shadow-sm" src="{{ $gift->primaryPhoto() }}"/>
<div class="flex flex-col min-w-0">
<div class="flex items-center gap-space-xs flex-wrap">
<span class="px-2 py-0.5 rounded-full bg-surface-container text-on-surface-variant font-label-sm text-label-sm">{{ $gift->isAvailable() ? 'Active & Listed' : ($gift->claim_status === 'requested' ? 'Reserved' : 'Handed over') }}</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">{{ $gift->categoryLabel() }} · {{ $gift->area }}</span>
</div>
<h3 class="font-title-md text-title-md text-on-surface font-semibold truncate min-w-0">{{ $gift->title }}</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-2">{{ \Illuminate\Support\Str::limit($gift->description, 120) }}</p>
<div class="mt-1 flex items-center gap-space-sm font-label-sm text-label-sm text-outline">
<span>{{ $gift->requests()->count() }} {{ \Illuminate\Support\Str::plural('request', $gift->requests()->count()) }}</span>
<span>•</span>
<span>{{ $gift->listedAgo() }}</span>
</div>
</div>
</div>
<div class="flex items-center gap-space-xs shrink-0 self-end sm:self-center">
<a href="{{ route('listings.edit', $gift) }}" class="px-space-md py-space-xs rounded-lg bg-surface-container text-on-surface font-label-md text-label-md hover:bg-surface-container-high transition-colors">Manage Details</a>
<a href="{{ route('requests.index') }}" class="px-space-md py-space-xs rounded-lg bg-secondary-fixed text-on-secondary-fixed font-label-md text-label-md hover:bg-secondary-fixed-dim transition-colors">Requests</a>
</div>
</div>
@empty
<p class="bg-surface-container-lowest rounded-xl p-space-lg font-body-sm text-body-sm text-on-surface-variant">
এখনো কোনো উপহার দেননি — <a class="text-primary font-semibold hover:underline" href="{{ route('listings.create') }}">প্রথম উপহারটি দিন</a>।
</p>
@endforelse

@if($myRequests->isNotEmpty())
<div class="bg-surface-container-low rounded-xl p-space-lg flex flex-col gap-space-md shadow-sm">
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-xs">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-[22px] text-secondary">assignment</span>
<h3 class="font-title-md text-title-md text-on-surface font-bold">Your open requests · আপনার অনুরোধ</h3>
</div>
<a href="{{ route('requests.index') }}" class="font-label-sm text-label-sm text-primary font-semibold hover:underline">সব দেখুন</a>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-space-md">
@foreach($myRequests as $req)
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col justify-between gap-space-sm">
<div class="flex flex-col gap-1">
<div class="flex items-center justify-between gap-2">
<span class="font-label-sm text-label-sm text-secondary font-semibold truncate">{{ $req->listing?->title ?? 'উপহার' }}</span>
<span class="font-label-sm text-[11px] text-on-surface-variant shrink-0">{{ ['pending' => 'অপেক্ষমাণ', 'approved' => 'অনুমোদিত', 'declined' => 'প্রত্যাখ্যাত', 'withdrawn' => 'প্রত্যাহৃত'][$req->status] ?? $req->status }}</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-2">{{ \Illuminate\Support\Str::limit($req->message, 110) }}</p>
</div>
<a href="{{ route('listings.show', $req->listing_id) }}" class="w-full inline-flex items-center justify-center gap-space-xs px-space-md py-space-xs rounded-lg bg-surface-container text-on-surface font-label-md text-label-md">
<span class="material-symbols-outlined text-[16px]">visibility</span> উপহারটি দেখুন
</a>
</div>
@endforeach
</div>
</div>
@endif
</div>

{{-- ── pane 2: live handovers (the rows the chip counts) ── --}}
<div class="flex flex-col gap-space-md hidden" data-mgmt-pane="handovers">
    <h2 class="font-headline-sm text-headline-sm text-on-surface font-bold">চলমান হস্তান্তর</h2>
    @forelse($openHandovers as $ho)
        <div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-space-sm">
            <div class="min-w-0">
                <p class="font-title-sm text-title-sm text-on-surface truncate">{{ $ho->listing?->title }}</p>
                <p class="font-body-sm text-body-sm text-on-surface-variant">
                    {{ \App\Support\HandoverPolicy::METHODS[$ho->method][0] ?? $ho->method }}
                    · {{ $ho->scheduled_at?->format('d M, g:i A') }}
                    · {{ $ho->donor?->name }} ↔ {{ $ho->recipient?->name }}
                </p>
            </div>
            <div class="flex items-center gap-space-xs shrink-0">
                <a href="{{ route('handovers.pin', $ho) }}" class="px-space-md py-space-xs rounded-lg bg-primary text-on-primary font-label-md text-label-md">কোড দেখুন</a>
                <a href="{{ route('handovers.reschedule', $ho) }}" class="px-space-md py-space-xs rounded-lg bg-surface-container text-on-surface font-label-md text-label-md">সময় বদলান</a>
            </div>
        </div>
    @empty
        <p class="bg-surface-container-lowest rounded-xl p-space-lg font-body-sm text-body-sm text-on-surface-variant">এখন কোনো হস্তান্তর চলছে না।</p>
    @endforelse
</div>

{{-- ── pane 3: what has actually been handed over ── --}}
<div class="flex flex-col gap-space-md hidden" data-mgmt-pane="completed">
    <h2 class="font-headline-sm text-headline-sm text-on-surface font-bold">সম্পন্ন হস্তান্তর</h2>
    @forelse($completedHandovers as $ho)
        <div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex items-center justify-between gap-space-sm">
            <div class="min-w-0">
                <p class="font-title-sm text-title-sm text-on-surface truncate">{{ $ho->listing?->title }}</p>
                <p class="font-body-sm text-body-sm text-on-surface-variant">{{ $ho->verified_at?->format('d M Y') ?? $ho->scheduled_at?->format('d M Y') }} · {{ $ho->recipient?->name }}</p>
            </div>
            <a href="{{ route('handovers.success', $ho) }}" class="px-space-md py-space-xs rounded-lg bg-surface-container text-on-surface font-label-md text-label-md shrink-0">রসিদ</a>
        </div>
    @empty
        <p class="bg-surface-container-lowest rounded-xl p-space-lg font-body-sm text-body-sm text-on-surface-variant">এখনো কিছু হস্তান্তর সম্পন্ন হয়নি।</p>
    @endforelse
</div>

{{-- ── pane 4: the member's saved gifts ── --}}
<div class="flex flex-col gap-space-md hidden" data-mgmt-pane="saved">
    <h2 class="font-headline-sm text-headline-sm text-on-surface font-bold">সংরক্ষিত উপহার</h2>
    @forelse($savedListings as $gift)
        <div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex items-center gap-space-md">
            <img src="{{ $gift->primaryPhoto() }}" alt="" class="w-14 h-14 rounded-lg object-cover shrink-0">
            <div class="min-w-0 flex-1">
                <p class="font-title-sm text-title-sm text-on-surface truncate">{{ $gift->title }}</p>
                <p class="font-body-sm text-body-sm text-on-surface-variant truncate">{{ $gift->area }} · {{ $gift->claim_status }}</p>
            </div>
            <a href="{{ route('listings.show', $gift) }}" class="px-space-md py-space-xs rounded-lg bg-surface-container text-on-surface font-label-md text-label-md shrink-0">দেখুন</a>
        </div>
    @empty
        <p class="bg-surface-container-lowest rounded-xl p-space-lg font-body-sm text-body-sm text-on-surface-variant">কোনো উপহার সংরক্ষিত নেই — কোনো উপহারে বুকমার্ক চাপলে এখানে জমা হবে।</p>
    @endforelse
</div>

<!-- RIGHT COLUMN: Generosity Badges & Gratitude Chronicle (4 Cols) -->
<div class="lg:col-span-4 flex flex-col gap-space-xl">
<!-- Generosity Badges & Civic Honors Card -->
<div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-md flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-[22px] text-secondary">military_tech</span>
<h3 class="font-title-md text-title-md text-on-surface font-bold">Generosity Honors</h3>
</div>
<span class="font-label-sm text-label-sm text-on-surface-variant">{{ $badgeCount }} Unlocked</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">
            Civic honors earned through unconditional neighborly gifting, quick responses, and mutual aid stewardship.
          </p>
<!-- Badges Showcase Grid -->
<div class="grid grid-cols-2 gap-space-sm"><div class="p-space-sm rounded-lg bg-surface-container-high border border-primary/20 flex flex-col items-center text-center gap-1 shadow-sm"><div class="w-12 h-12 rounded-full bg-primary-container text-on-primary flex items-center justify-center shadow-sm"><span class="material-symbols-outlined text-[24px]">military_tech</span></div><span class="font-label-md text-label-md text-on-surface font-semibold mt-1">Silver Steward</span><span class="font-bilingual-hint text-[10px] text-primary font-semibold">রৌপ্য স্টুয়ার্ড (New)</span><span class="font-label-sm text-[10px] text-primary font-medium">Unlocked Just Now!</span></div><div class="p-space-sm rounded-lg bg-surface-container-low flex flex-col items-center text-center gap-1 hover:bg-surface-container transition-colors"><div class="w-12 h-12 rounded-full bg-secondary-fixed text-on-secondary-fixed flex items-center justify-center shadow-sm"><span class="material-symbols-outlined text-[24px]">favorite</span></div><span class="font-label-md text-label-md text-on-surface font-semibold mt-1">Kindness Pioneer</span><span class="font-bilingual-hint text-[10px] text-on-surface-variant">সদয় অগ্রদূত</span><span class="font-label-sm text-[10px] text-secondary font-medium">10+ handovers</span></div><div class="p-space-sm rounded-lg bg-surface-container-low flex flex-col items-center text-center gap-1 hover:bg-surface-container transition-colors"><div class="w-12 h-12 rounded-full bg-primary-fixed text-on-primary-fixed-variant flex items-center justify-center shadow-sm"><span class="material-symbols-outlined text-[24px]">ac_unit</span></div><span class="font-label-md text-label-md text-on-surface font-semibold mt-1">Winter Guardian</span><span class="font-bilingual-hint text-[10px] text-on-surface-variant">শীতবস্ত্র অভিভাবক</span><span class="font-label-sm text-[10px] text-primary font-medium">4 winter gifts (Active)</span></div><div class="p-space-sm rounded-lg bg-surface-container-low flex flex-col items-center text-center gap-1 hover:bg-surface-container transition-colors"><div class="w-12 h-12 rounded-full bg-surface-container-high text-primary flex items-center justify-center shadow-sm"><span class="material-symbols-outlined text-[24px]">recycling</span></div><span class="font-label-md text-label-md text-on-surface font-semibold mt-1">Zero-Waste Hero</span><span class="font-bilingual-hint text-[10px] text-on-surface-variant">বর্জ্যমুক্ত ভবিষ্যৎ</span><span class="font-label-sm text-[10px] text-primary font-medium">28kg diverted</span></div></div>
<!-- In Progress Badge Banner -->
<div class="p-space-md rounded-xl bg-surface-container flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-full bg-surface-container-highest text-on-surface-variant flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[20px]">workspace_premium</span>
</div>
<div class="flex flex-col min-w-0 w-full">
<div class="flex items-center justify-between font-label-sm text-label-sm">
<span class="font-semibold text-on-surface">{{ $nextBadge['label'] }}</span>
<span class="text-primary font-bold">{{ $nextBadge['have'] }}/{{ $nextBadge['need'] }}</span>
</div>
<div class="w-full h-1.5 rounded-full bg-surface-container-highest mt-1">
<div class="h-full bg-secondary-container rounded-full" style="width: {{ $nextBadge['pct'] }}%;"></div>
</div>
<span class="font-bilingual-hint text-[11px] text-on-surface-variant mt-1">31 more gifts to reach the ultimate Dhaka civic honor</span>
</div>
</div>
</div>
<!-- Gratitude Chronicle & Dua Feed (Mini-Feed) -->
<div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-md flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-[22px] text-primary">format_quote</span>
<h3 class="font-title-md text-title-md text-on-surface font-bold">Gratitude Chronicle</h3>
</div>
<span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">সাম্প্রতিক দোয়া ও বার্তা</span>
</div>
<div class="flex flex-col gap-space-md">
@forelse($gratitude as $note)
<div class="p-space-md rounded-xl bg-surface-container-low flex flex-col gap-space-xs">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md font-semibold text-on-surface">{{ $note->author?->name ?? 'প্রতিবেশী' }}</span>
<span class="font-label-sm text-[11px] text-outline">{{ $note->created_at?->diffForHumans() }}</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant italic">"{{ \Illuminate\Support\Str::limit($note->note_text, 160) }}"</p>
<div class="flex items-center gap-1 font-label-sm text-[11px] text-primary">
<span class="material-symbols-outlined text-[14px]">volunteer_activism</span>
<span>{{ $note->handover?->listing?->title ? 'For: '.$note->handover->listing->title : 'কৃতজ্ঞতার বার্তা' }}</span>
</div>
</div>
@empty
<p class="font-body-sm text-body-sm text-on-surface-variant">আপনার জন্য এখনো কোনো কৃতজ্ঞতার বার্তা লেখা হয়নি।</p>
@endforelse
<a href="{{ route('stories.index') }}" class="w-full inline-flex items-center justify-center gap-space-xs py-space-sm rounded-lg bg-surface-container text-on-surface font-label-md text-label-md hover:bg-surface-container-high transition-colors">
<span>View Public Gratitude Wall</span>
<span class="material-symbols-outlined text-[16px]">arrow_outward</span>
</a>
</div>
<!-- Mutual Aid Community Pledge Banner -->
<div class="p-space-md rounded-xl bg-surface-container-high text-on-surface flex items-start gap-space-sm">
<span class="material-symbols-outlined text-[24px] text-primary shrink-0">verified_user</span>
<div class="flex flex-col gap-0.5">
<span class="font-label-md text-label-md font-semibold">Non-Monetary Guarantee</span>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Every item on Hiba is given with zero money, zero fees, and pure mutual dignity. Never accept or request cash for delivery or packaging.
            </p>
</div>
</div>
</div>
</div>
</div>
</div>

@push('scripts')
<script>
// The four chips over the member's own workspace: each one shows the pane it counts.
(function () {
  var tabs = document.querySelectorAll('.mgmt-tab');
  var panes = document.querySelectorAll('[data-mgmt-pane]');
  if (!tabs.length || !panes.length) return;

  var on = ['bg-primary-container', 'text-on-primary', 'font-semibold', 'shadow-sm'];
  var off = ['text-on-surface-variant', 'hover:bg-surface-container-high', 'hover:text-on-surface'];

  function show(key) {
    panes.forEach(function (pane) { pane.classList.toggle('hidden', pane.dataset.mgmtPane !== key); });
    tabs.forEach(function (tab) {
      var active = tab.dataset.mgmt === key;
      on.forEach(function (c) { tab.classList.toggle(c, active); });
      off.forEach(function (c) { tab.classList.toggle(c, !active); });
      tab.setAttribute('aria-selected', active ? 'true' : 'false');
    });
  }

  tabs.forEach(function (tab) { tab.addEventListener('click', function () { show(tab.dataset.mgmt); }); });
})();
</script>
@endpush
@endsection
