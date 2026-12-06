@extends('layouts.app')

@section('title', 'Member Profile & Badges - Hiba')

@section('content')
{{-- Mobile-first card column; the design export only covers <=768px, so wider
     screens keep the same single column, centred, rather than inventing a
     desktop layout. --}}
<div class="flex flex-col w-full max-w-[480px] mx-auto px-gutter-mobile space-y-space-md pb-6">
<!-- 1. Member Profile Hero Card -->
<div class="relative bg-surface-container-lowest rounded-2xl p-space-md shadow-sm overflow-hidden">
<!-- Subtle Emerald Ambient Glow -->
<div class="absolute -top-12 -right-12 w-36 h-36 rounded-full bg-primary-fixed/30 blur-2xl pointer-events-none"></div>
<div class="relative flex items-start gap-space-md">
<!-- Avatar with Verification Check -->
<div class="relative shrink-0">
<div class="w-16 h-16 rounded-full bg-primary-container text-on-primary flex items-center justify-center font-title-md text-title-md shadow-inner">
{{ $member->avatarGlyph() }}
        </div>
<div class="absolute -bottom-1 -right-1 w-6 h-6 rounded-full bg-primary flex items-center justify-center text-on-primary shadow-sm ring-2 ring-surface-container-lowest">
<span class="material-symbols-outlined text-[15px]" style="font-variation-settings: 'FILL' 1;">verified</span>
</div>
</div>
<!-- Member Identification -->
<div class="flex-1 min-w-0">
<div class="flex items-center gap-1.5 flex-wrap">
<h2 class="font-title-md text-title-md text-on-surface font-bold truncate min-w-0">{{ $member->name }}</h2>

</div>
<!-- Verification pill: only what the database can prove. No NID column exists. -->
<div class="inline-flex items-center gap-1 px-2 py-0.5 mt-1 rounded-full bg-surface-container text-primary text-label-sm font-label-sm">
<span class="material-symbols-outlined text-[13px]">shield_person</span>
<span>{{ $member->email_verified_at ? 'Verified neighbour' : 'Verification pending' }}</span>
<span class="text-on-surface-variant/70 text-[10px]">• {{ $member->email_verified_at ? 'ইমেইল যাচাইকৃত' : 'যাচাই বাকি' }}</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1.5 flex items-center gap-1 min-w-0">
<span class="material-symbols-outlined text-[14px] text-primary shrink-0">location_on</span>
<span class="truncate">{{ $member->area }}{{ $ward ? ", ".$ward->name_en : "" }}</span>
</p>
</div>
</div>
<!-- Meta Details & Trust Score -->
<div class="mt-space-md pt-space-sm bg-surface-container-low rounded-xl p-3 flex items-center justify-between gap-2">
<div class="flex items-center gap-2 min-w-0">
<div class="w-8 h-8 rounded-full bg-primary-fixed flex items-center justify-center text-on-primary-fixed shrink-0">
<span class="material-symbols-outlined text-[18px]">verified_user</span>
</div>
<div class="min-w-0">
<div class="flex items-center gap-1">
<span class="font-label-lg text-label-lg text-primary font-bold">{{ $stats["dignity"] }}% Dignified</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">Score</span>
</div>
<p class="font-bilingual-hint text-[11px] text-on-surface-variant truncate">নিরাপদ ও সম্মানজনক আচরণ</p>
</div>
</div>
<span class="text-label-sm font-label-sm text-on-surface-variant bg-surface-container-lowest px-2.5 py-1 rounded-full shadow-xs shrink-0">
        Since {{ $member->created_at->format("M Y") }}
      </span>
</div>
<!-- Tier Milestone Progress -->
<div class="mt-3.5 space-y-1.5">
<div class="flex items-center justify-between text-label-sm font-label-sm">
<div class="flex items-center gap-1.5">
<span class="material-symbols-outlined text-[16px] text-secondary">workspace_premium</span>
<span class="font-semibold text-on-surface">Century Pillar • শততম স্তম্ভ (Tier II)</span>
</div>
<span class="text-primary font-bold">{{ $nextHonor["current"] ?? 25 }} / {{ $nextHonor["target"] ?? 25 }}</span>
</div>
<div class="w-full h-2 rounded-full bg-surface-container overflow-hidden">
<div class="h-full bg-primary-container rounded-full transition-all duration-500" style="width: {{ $nextHonor["percent"] ?? 100 }}%;"></div>
</div>
<p class="font-bilingual-hint text-[11px] text-on-surface-variant text-right">@if($nextHonor){{ $nextHonor["remaining"] }} more gifts to {{ $nextHonor["name"] }}@else All honors unlocked @endif</p>
</div>
</div>
<!-- 4. Quick Action Controls -->
<div class="grid grid-cols-2 gap-space-sm">
<a href="{{ route('listings.create') }}" class="flex items-center justify-center gap-1.5 py-2.5 px-2 rounded-xl bg-primary-container text-on-primary font-label-lg text-label-lg shadow-sm active:scale-[0.98] transition-all whitespace-nowrap">
<span class="material-symbols-outlined text-[20px]">add_circle</span>
<span>উপহার দিন</span>
</a>
{{-- "Public view" of a profile would be a preview of a page that does not exist yet; the
     honest second action is the one the member actually has: their own gifts. --}}
<button type="button" data-profile-tab="gifts" id="quick-my-gifts" aria-controls="tab-pane-gifts" class="flex items-center justify-center gap-1.5 py-2.5 px-2 rounded-xl bg-surface-container-high text-on-surface font-label-lg text-label-lg active:scale-[0.98] transition-all whitespace-nowrap">
<span class="material-symbols-outlined text-[19px] text-on-surface-variant">inventory_2</span>
<span>আমার উপহার</span>
</button>
</div>
<!-- 2. Mutual Aid Dignity Metrics (2x2 Grid) -->
<div class="space-y-2">
<div class="flex items-center justify-between px-1">
<h3 class="font-title-sm text-title-sm text-on-surface font-bold">Community Footprint</h3>
<span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">পারস্পরিক প্রভাব</span>
</div>
<div class="grid grid-cols-2 gap-2.5">
<!-- Card 1 -->
<div class="bg-surface-container-lowest rounded-2xl p-3.5 shadow-sm flex flex-col justify-between">
<div class="w-9 h-9 rounded-xl bg-primary-fixed/50 flex items-center justify-center text-primary mb-2">
<span class="material-symbols-outlined text-[20px]">featured_seasonal_and_gifts</span>
</div>
<div>
<div class="font-headline-sm text-headline-sm text-on-surface font-bold leading-tight">{{ $stats["gifts"] }}</div>
<p class="font-label-sm text-label-sm text-on-surface font-semibold mt-0.5">Gifts Shared</p>
<p class="font-bilingual-hint text-[11px] text-on-surface-variant leading-tight">সফল উপহার প্রদান</p>
</div>
</div>
<!-- Card 2 -->
<div class="bg-surface-container-lowest rounded-2xl p-3.5 shadow-sm flex flex-col justify-between">
<div class="w-9 h-9 rounded-xl bg-secondary-fixed flex items-center justify-center text-secondary mb-2">
<span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">favorite</span>
</div>
<div>
<div class="font-headline-sm text-headline-sm text-on-surface font-bold leading-tight">{{ $stats["duas"] }}</div>
<p class="font-label-sm text-label-sm text-on-surface font-semibold mt-0.5">Duas Received</p>
<p class="font-bilingual-hint text-[11px] text-on-surface-variant leading-tight">দোয়া ও কৃতজ্ঞতা বার্তা</p>
</div>
</div>
<!-- Card 3 -->
<div class="bg-surface-container-lowest rounded-2xl p-3.5 shadow-sm flex flex-col justify-between">
<div class="w-9 h-9 rounded-xl bg-surface-container flex items-center justify-center text-primary-container mb-2">
<span class="material-symbols-outlined text-[20px]">savings</span>
</div>
<div>
<div class="font-headline-sm text-headline-sm text-on-surface font-bold leading-tight">৳{{ number_format($stats["wealth"]) }}</div>
<p class="font-label-sm text-label-sm text-on-surface font-semibold mt-0.5">Wealth Preserved</p>
<p class="font-bilingual-hint text-[11px] text-on-surface-variant leading-tight">সংরক্ষিত আর্থিক মূল্য</p>
</div>
</div>
<!-- Card 4 -->
<div class="bg-surface-container-lowest rounded-2xl p-3.5 shadow-sm flex flex-col justify-between">
<div class="w-9 h-9 rounded-xl bg-primary-fixed-dim/40 flex items-center justify-center text-primary mb-2">
<span class="material-symbols-outlined text-[20px]">volunteer_activism</span>
</div>
<div>
<div class="font-headline-sm text-headline-sm text-on-surface font-bold leading-tight">{{ $stats["dignity"] }}%</div>
<p class="font-label-sm text-label-sm text-on-surface font-semibold mt-0.5">Dignity Rating</p>
<p class="font-bilingual-hint text-[11px] text-on-surface-variant leading-tight">সম্মান ও নিরাপদ বিনিময়</p>
</div>
</div>
</div>
</div>
<!-- 3. Civic Generosity Honors & Badges Carousel -->
<div class="space-y-2.5">
<div class="flex items-center justify-between px-1">
<div class="flex items-center gap-1.5">
<h3 class="font-title-sm text-title-sm text-on-surface font-bold">Civic Honors</h3>
<span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">(নাগরিক সম্মাননা)</span>
</div>
<a href="{{ route('honors.show') }}" class="px-2 py-0.5 rounded-full bg-secondary-fixed text-on-secondary-fixed-variant font-label-sm text-label-sm font-semibold flex items-center gap-0.5 hover:bg-secondary-fixed-dim transition-colors">
        {{ collect($honors)->where("unlocked", true)->count() }} Unlocked
        <span class="material-symbols-outlined text-[13px]">chevron_right</span>
      </a>
</div>
<!-- Horizontal Scrolling Honor Badges -->
<div class="flex gap-2.5 overflow-x-auto pb-1 -mx-gutter-mobile px-gutter-mobile no-scrollbar">
@foreach($honors as $honor)
<div class="min-w-[136px] max-w-[136px] bg-surface-container-lowest rounded-2xl p-3 shadow-sm flex flex-col items-center text-center shrink-0 {{ $honor['unlocked'] ? '' : 'opacity-60' }}">
<div class="w-12 h-12 rounded-full {{ $honor['tone'] }} flex items-center justify-center mb-2">
<span class="material-symbols-outlined text-[26px]">{{ $honor['icon'] }}</span>
</div>
<p class="font-label-sm text-label-sm text-on-surface font-bold leading-tight">{{ $honor['name'] }}</p>
<span class="font-bilingual-hint text-[10px] text-on-surface-variant">{{ $honor['bn'] }}</span>
<span class="mt-2 text-[10px] font-medium {{ $honor['unlocked'] ? 'text-primary bg-primary-fixed/40' : 'text-on-surface-variant bg-surface-container' }} px-1.5 py-0.5 rounded-md">
@if($honor['unlocked'])<span class="material-symbols-outlined text-[11px] align-middle">check</span> @endif{{ $honor['requirement'] }}
</span>
</div>
@endforeach
</div>
</div>
<!-- 5. Tabbed Activity & Management Section -->
<div class="space-y-space-sm pt-1" id="profile-tabs-container">
<!-- Tab Controls -->
<div class="flex items-center gap-1.5 p-1 bg-surface-container rounded-xl overflow-x-auto no-scrollbar">
<button type="button" data-profile-tab="gifts" class="flex-1 py-1.5 px-1.5 rounded-lg whitespace-nowrap text-center transition-all flex items-center justify-center gap-1 text-on-surface-variant font-medium hover:text-on-surface" data-tab-btn id="tab-btn-gifts">
<span>My Gifts</span>
<span class="text-xs px-1.5 py-0.2 rounded-full bg-primary-fixed text-on-primary-fixed">{{ $listings->count() }}</span>
</button>
<button type="button" data-profile-tab="duas" class="flex-1 py-1.5 px-1.5 rounded-lg whitespace-nowrap text-center transition-all flex items-center justify-center gap-1 text-on-surface-variant font-medium hover:text-on-surface" data-tab-btn id="tab-btn-duas">
<span>Dua Chronicle</span>
<span class="text-xs px-1.5 py-0.2 rounded-full bg-surface-container-highest text-on-surface-variant">{{ $duas->count() }}</span>
</button>
<button type="button" data-profile-tab="alerts" class="flex-1 py-1.5 px-1.5 rounded-lg whitespace-nowrap text-center transition-all flex items-center justify-center gap-1 text-on-surface-variant font-medium hover:text-on-surface" data-tab-btn id="tab-btn-wishlist">
<span>Alerts</span>
@if($handovers->where("status", "!=", "verified")->count())<span class="w-2 h-2 rounded-full bg-tertiary-container"></span>@endif
</button>
</div>
<!-- TAB PANE 1: My Gifts -->
<div class="space-y-2.5 {{ $tab === "gifts" ? "" : "hidden" }}" id="tab-pane-gifts">
@forelse($listings as $gift)
<div class="bg-surface-container-lowest rounded-2xl p-3 shadow-sm flex flex-col gap-2.5">
<div class="flex gap-3">
<div class="w-20 h-20 rounded-xl overflow-hidden bg-surface-container shrink-0">
<img class="w-full h-full object-cover" alt="{{ $gift->title }}" src="{{ $gift->primaryPhoto() }}"/>
</div>
<div class="flex-1 min-w-0">
<div class="flex items-center gap-1">
<span class="px-2 py-0.5 rounded-full {{ $gift->claim_status === 'available' ? 'bg-primary-fixed text-on-primary-fixed' : 'bg-secondary-fixed text-on-secondary-fixed-variant' }} text-[11px] font-semibold">
{{ $gift->claim_status === 'available' ? 'Active & Listed' : ucfirst($gift->claim_status) }}
</span>
</div>
<h4 class="font-title-sm text-title-sm text-on-surface font-semibold truncate mt-1">{{ $gift->title }}</h4>
<p class="font-bilingual-hint text-[11px] text-on-surface-variant mt-0.5">{{ $gift->categoryLabel() }} • {{ $gift->area }}</p>
<p class="font-label-sm text-[11px] text-outline mt-1 flex items-center gap-1">
<span class="material-symbols-outlined text-[13px]">schedule</span> Listed {{ $gift->created_at->diffForHumans() }}
</p>
</div>
</div>
<div class="flex items-center gap-2 pt-1">
<a href="{{ route('listings.show', $gift) }}" class="flex-1 py-2 px-3 rounded-xl bg-primary-container text-on-primary font-label-md text-label-md font-semibold flex items-center justify-center gap-1.5 shadow-xs active:scale-[0.98]">
<span class="material-symbols-outlined text-[16px]">visibility</span>
<span>View Item</span>
<span class="text-[11px] font-normal hidden min-[360px]:inline">(আইটেম দেখুন)</span>
</a>
<a href="{{ route('messages.index') }}" aria-label="Messages" class="w-9 h-9 rounded-xl bg-surface-container-high flex items-center justify-center text-on-surface-variant shrink-0">
<span class="material-symbols-outlined text-[18px]">chat_bubble</span>
</a>
</div>
</div>
@empty
<div class="bg-surface-container-lowest rounded-2xl p-6 shadow-sm text-center">
<span class="material-symbols-outlined text-outline text-[28px]">inventory_2</span>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">You have not shared an item yet.</p>
<a href="{{ route('listings.create') }}" class="mt-2 inline-flex items-center gap-1 py-2 px-4 rounded-xl bg-primary-container text-on-primary font-label-md text-label-md font-semibold">
<span class="material-symbols-outlined text-[16px]">add_circle</span> Give an Item
</a>
</div>
@endforelse
</div>
<!-- TAB PANE 2: Dua & Gratitude Chronicle (Initially Hidden via style) -->
<div class="space-y-2.5 {{ $tab === "duas" ? "" : "hidden" }}" id="tab-pane-duas">
@forelse($duas as $dua)
<div class="bg-surface-container-lowest rounded-2xl p-3 shadow-sm">
<div class="flex items-center gap-2 mb-1.5">
<div class="w-8 h-8 rounded-full bg-primary-container/20 text-primary flex items-center justify-center font-label-sm text-label-sm shrink-0">
{{ $dua->author?->avatarGlyph() ?? 'হ' }}
</div>
<div class="min-w-0 flex-1">
<p class="font-label-lg text-label-lg text-on-surface truncate">{{ $dua->author?->name ?? 'Anonymous' }}</p>
<p class="font-bilingual-hint text-[10px] text-on-surface-variant">{{ $dua->created_at->diffForHumans() }}</p>
</div>
<span class="material-symbols-outlined text-secondary text-[16px] shrink-0" style="font-variation-settings:'FILL' 1">favorite</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface">{{ $dua->note_text }}</p>
@if($dua->kindness_label)
<span class="mt-1.5 inline-block text-[10px] font-medium text-primary bg-primary-fixed/40 px-1.5 py-0.5 rounded-md">{{ $dua->kindness_label }}</span>
@endif
</div>
@empty
<div class="bg-surface-container-lowest rounded-2xl p-6 shadow-sm text-center">
<span class="material-symbols-outlined text-outline text-[28px]">favorite</span>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">No gratitude notes yet.</p>
</div>
@endforelse
</div>
<!-- TAB PANE 3: Wishlist & Neighborhood Alerts (Initially Hidden) -->
<div class="space-y-2.5 {{ $tab === "alerts" ? "" : "hidden" }}" id="tab-pane-wishlist">
<div class="bg-surface-container-lowest rounded-2xl p-3 shadow-sm">
<h4 class="font-title-sm text-title-sm text-on-surface font-semibold mb-2">Your Handovers</h4>
<div class="space-y-2">
@forelse($handovers as $handover)
<a href="{{ $handover->status === 'verified' ? route('handovers.success', $handover) : route('handovers.pin', $handover) }}" class="flex items-center justify-between gap-2 py-1.5 border-b border-outline-variant/30 last:border-0">
<div class="min-w-0">
<p class="font-label-lg text-label-lg text-on-surface truncate">{{ $handover->listing?->title ?? 'Listing removed' }}</p>
<p class="font-bilingual-hint text-[10px] text-on-surface-variant">OTP {{ $handover->status }}</p>
</div>
<span class="shrink-0 px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $handover->status === 'verified' ? 'bg-primary-fixed text-on-primary-fixed' : 'bg-secondary-fixed text-on-secondary-fixed-variant' }}">{{ ucfirst($handover->status) }}</span>
</a>
@empty
<p class="font-body-sm text-body-sm text-on-surface-variant">No handovers in progress.</p>
@endforelse
</div>
<a href="{{ route('notifications.index') }}" class="mt-3 py-2 px-3 rounded-xl bg-surface-container text-on-surface font-label-md text-label-md font-semibold flex items-center justify-center gap-1.5">
<span class="material-symbols-outlined text-[16px]">notifications</span> All Notifications
</a>
</div>
</div>
</div>
<!-- 6. Civic Safeguards & Settings Footer Card -->
<div class="bg-surface-container-lowest rounded-2xl p-space-md shadow-sm space-y-3">
<!-- Privacy Shield Banner -->
<div class="flex items-start gap-2.5 p-2.5 rounded-xl bg-primary-fixed/20 text-on-surface">
<span class="material-symbols-outlined text-primary text-[20px] shrink-0 mt-0.5">lock_person</span>
<div class="text-left">
<p class="font-label-md text-label-md font-bold text-primary">Neighborhood Privacy Shield Active</p>
<p class="font-bilingual-hint text-[11px] text-on-surface-variant leading-tight">
          Your precise house number, GPS coordinate, and mobile number remain masked until 6-digit mutual OTP verification.
        </p>
</div>
</div>
<!-- Quick Navigation List -->
<div class="space-y-1">
<a class="flex items-center justify-between py-2 px-1 text-on-surface hover:text-primary transition-colors" href="{{ route("notifications.index") }}">
<div class="flex items-center gap-2.5">
<span class="material-symbols-outlined text-[19px] text-on-surface-variant">tune</span>
<span class="font-label-lg text-label-lg font-medium">Notification &amp; Proximity Distance</span>
</div>
<span class="material-symbols-outlined text-[16px] text-outline">chevron_right</span>
</a>
<div class="flex items-center justify-between py-2 px-1 text-on-surface">
<div class="flex items-center gap-2.5">
<span class="material-symbols-outlined text-[19px] text-on-surface-variant">translate</span>
<span class="font-label-lg text-label-lg font-medium">Language • ভাষা</span>
</div>
<div class="flex items-center gap-1 bg-surface-container px-2 py-1 rounded-full text-label-sm font-label-sm">
<span class="text-primary font-bold">English</span>
<span class="text-outline">|</span>
<span class="text-on-surface-variant hover:text-primary">বাংলা</span>
</div>
</div>
<a class="flex items-center justify-between py-2 px-1 text-on-surface hover:text-primary transition-colors" href="{{ route("safety.index") }}">
<div class="flex items-center gap-2.5">
<span class="material-symbols-outlined text-[19px] text-on-surface-variant">verified_user</span>
<div>
<span class="font-label-lg text-label-lg font-medium">Anti-Reselling Community Charter</span>
<span class="block font-bilingual-hint text-[10px] text-on-surface-variant">জিরো-প্রাইস নীতি ও নিরাপত্তা নির্দেশিকা</span>
</div>
</div>
<span class="material-symbols-outlined text-[16px] text-outline">chevron_right</span>
</a>
<form method="POST" action="{{ route('logout') }}">
@csrf
<button type="submit" class="w-full flex items-center justify-between py-2 px-1 text-error text-left pt-2">
<div class="flex items-center gap-2.5">
<span class="material-symbols-outlined text-[19px]">logout</span>
<span class="font-label-lg text-label-lg font-medium">Log Out From Account</span>
</div>
<span class="font-bilingual-hint text-[11px] text-error/80">লগ আউট</span>
</button>
</form>
</div>
</div>
</div>
@push('scripts')
<script>
(function () {
    // Instant tab switching: no reload, no server round-trip.
    // Deep links still work — the active tab is mirrored into the URL hash so
    // /profile#duas can be shared, and ?tab= is still honoured on first paint.
    var ACTIVE   = ['bg-surface-container-lowest', 'text-primary', 'font-bold', 'shadow-xs'];
    var IDLE     = ['text-on-surface-variant', 'font-medium', 'hover:text-on-surface'];
    var buttons  = document.querySelectorAll('[data-tab-btn]');
    var panes    = {
        gifts:  document.getElementById('tab-pane-gifts'),
        duas:   document.getElementById('tab-pane-duas'),
        alerts: document.getElementById('tab-pane-wishlist')
    };

    function show(name) {
        if (!panes[name]) return;
        buttons.forEach(function (btn) {
            var on = btn.dataset.profileTab === name;
            ACTIVE.forEach(function (c) { btn.classList.toggle(c, on); });
            IDLE.forEach(function (c) { btn.classList.toggle(c, !on); });
            if (on) { btn.setAttribute('aria-selected', 'true'); }
            else { btn.removeAttribute('aria-selected'); }
        });
        Object.keys(panes).forEach(function (key) {
            if (!panes[key]) return;
            panes[key].classList.toggle('hidden', key !== name);
        });
        if (history.replaceState) { history.replaceState(null, '', '#' + name); }
    }

    buttons.forEach(function (btn) {
        btn.addEventListener('click', function () { show(btn.dataset.profileTab); });
    });

    var fromHash = (location.hash || '').replace('#', '');
    var initial  = panes[fromHash] ? fromHash : '{{ $tab }}';
    show(panes[initial] ? initial : 'gifts');
})();
</script>
@endpush

@push('scripts')
<script>
// The "আমার উপহার" quick action sits above the tab strip: tapping it opens the gifts pane,
// scrolls it into view and flashes it once, so the tap has a visible result on a phone too.
(function () {
    var quick = document.getElementById('quick-my-gifts');
    if (!quick) return;
    quick.addEventListener('click', function () {
        var pane = document.getElementById('tab-pane-gifts');
        if (!pane) return;
        pane.scrollIntoView({ behavior: 'smooth', block: 'start' });
        pane.classList.add('ring-2', 'ring-primary-container');
        setTimeout(function () { pane.classList.remove('ring-2', 'ring-primary-container'); }, 1200);
    });
})();
</script>
@endpush
@endsection
