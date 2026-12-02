@extends('layouts.app')

@section('title', 'Notifications · Hiba')

@section('content')
<div class="flex flex-col w-full pb-8">
<!-- Interactive Feedback Pill (Micro-toast placeholder) -->
<div class="fixed top-20 inset-x-4 z-50 transform -translate-y-16 opacity-0 pointer-events-none transition-all duration-300 flex items-center justify-between gap-3 px-4 py-3 rounded-xl bg-inverse-surface text-inverse-on-surface shadow-xl" id="toast-banner">
<div class="flex items-center gap-2.5 min-w-0">
<span class="material-symbols-outlined text-inverse-primary text-[20px] shrink-0" style="font-variation-settings: 'FILL' 1;">check_circle</span>
<span class="font-body-sm text-body-sm truncate" id="toast-text">Notifications marked as read</span>
</div>
<button class="shrink-0 p-1 text-inverse-on-surface/80 hover:text-inverse-on-surface" onclick="dismissToast()">
<span class="material-symbols-outlined text-[18px]">close</span>
</button>
</div>
<!-- Screen Sub-Header & Controls -->
<section class="px-gutter-mobile pt-3 pb-2 flex flex-col gap-3">
<div class="flex items-center justify-between gap-2">
<div class="flex flex-col">
<div class="flex items-center gap-1.5 min-w-0">
<span class="font-headline-sm text-headline-sm text-on-surface font-semibold tracking-tight">Alerts &amp; Civic Feed</span>
<span class="px-2 py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm font-semibold">{{ $unread }} New</span>
</div>
<span class="font-bilingual-hint text-bilingual-hint text-primary-container font-medium mt-0.5">বিজ্ঞপ্তি ও পারস্পরিক বার্তা</span>
</div>
<!-- Mark all as read button -->
<form method="POST" action="{{ route('notifications.clear') }}" id="mark-read-form">@csrf
<button class="flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-surface-container hover:bg-surface-container-high text-on-surface-variant transition-colors active:scale-95 text-left" id="mark-read-btn" type="submit">
<span class="material-symbols-outlined text-[16px] text-primary">done_all</span>
<span class="font-label-sm text-label-sm font-medium">Clear Unread</span>
</button>
</form>
</div>
<!-- Filter Chips Horizontal Scroll -->
<div class="flex items-center gap-2 overflow-x-auto no-scrollbar w-full max-w-full py-1">
<!-- Active Pill -->
<button class="filter-chip shrink-0 h-9 px-4 rounded-full bg-primary-container text-on-primary font-label-md text-label-md flex items-center gap-1.5 shadow-sm transition-all duration-150" onclick="filterFeed('all', this)">
<span>All</span>
<span class="font-bilingual-hint text-bilingual-hint opacity-80 font-normal">সব</span>
<span class="ml-1 w-5 h-5 rounded-full bg-on-primary-container text-on-primary-fixed flex items-center justify-center font-label-sm text-label-sm font-bold">5</span>
</button>
<!-- Handover Pill with pulse indicator -->
<button class="filter-chip shrink-0 h-9 px-3.5 rounded-full bg-surface-container-lowest text-on-surface-variant hover:text-on-surface font-label-md text-label-md flex items-center gap-1.5 shadow-sm transition-all duration-150" onclick="filterFeed('handover', this)">
<span class="relative flex h-2 w-2">
<span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-secondary-container opacity-75"></span>
<span class="relative inline-flex rounded-full h-2 w-2 bg-secondary-container"></span>
</span>
<span>Handover</span>
<span class="font-bilingual-hint text-bilingual-hint text-outline font-normal">হস্তান্তর</span>
<span class="w-4 h-4 rounded-full bg-surface-container text-on-surface font-label-sm text-[10px] flex items-center justify-center">1</span>
</button>
<!-- Requests Pill -->
<button class="filter-chip shrink-0 h-9 px-3.5 rounded-full bg-surface-container-lowest text-on-surface-variant hover:text-on-surface font-label-md text-label-md flex items-center gap-1.5 shadow-sm transition-all duration-150" onclick="filterFeed('requests', this)">
<span class="material-symbols-outlined text-[16px] text-primary">handshake</span>
<span>Requests</span>
<span class="font-bilingual-hint text-bilingual-hint text-outline font-normal">অনুরোধ</span>
<span class="w-4 h-4 rounded-full bg-surface-container text-on-surface font-label-sm text-[10px] flex items-center justify-center">2</span>
</button>
<!-- Duas & Thanks Pill -->
<button class="filter-chip shrink-0 h-9 px-3.5 rounded-full bg-surface-container-lowest text-on-surface-variant hover:text-on-surface font-label-md text-label-md flex items-center gap-1.5 shadow-sm transition-all duration-150" onclick="filterFeed('duas', this)">
<span class="material-symbols-outlined text-[16px] text-secondary">favorite</span>
<span>Duas</span>
<span class="font-bilingual-hint text-bilingual-hint text-outline font-normal">দোয়া</span>
<span class="w-4 h-4 rounded-full bg-surface-container text-on-surface font-label-sm text-[10px] flex items-center justify-center">2</span>
</button>
<!-- Local Needs Pill -->
<button class="filter-chip shrink-0 h-9 px-3.5 rounded-full bg-surface-container-lowest text-on-surface-variant hover:text-on-surface font-label-md text-label-md flex items-center gap-1.5 shadow-sm transition-all duration-150" onclick="filterFeed('needs', this)">
<span class="material-symbols-outlined text-[16px] text-tertiary">emergency_home</span>
<span>Local Needs</span>
<span class="font-bilingual-hint text-bilingual-hint text-outline font-normal">জরুরি</span>
<span class="w-4 h-4 rounded-full bg-surface-container text-on-surface font-label-sm text-[10px] flex items-center justify-center">1</span>
</button>
</div>
</section>
<!-- Section: Critical / Live Action Banner (Urgent Handover in 35m) -->
<div class="px-gutter-mobile pt-2 pb-3" data-feed-item="handover">
<div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-primary-container via-[#0f5e4d] to-[#094336] text-on-primary p-4 shadow-md">
<!-- Ambient Decorative Rings -->
<div class="absolute -right-10 -bottom-10 w-44 h-44 rounded-full bg-on-primary/5 pointer-events-none"></div>
<div class="absolute -right-4 top-2 w-24 h-24 rounded-full bg-secondary-container/10 pointer-events-none"></div>
<!-- Live badge & time -->
<div class="flex items-center justify-between gap-2 relative z-10">
<div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-on-primary/15 backdrop-blur-md">
<span class="relative flex h-2 w-2">
<span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-secondary-fixed opacity-75"></span>
<span class="relative inline-flex rounded-full h-2 w-2 bg-secondary-container"></span>
</span>
<span class="font-label-sm text-label-sm font-semibold tracking-wide uppercase text-secondary-fixed">Live Handover</span>
<span class="text-on-primary/60 text-[10px]">•</span>
<span class="font-label-sm text-label-sm text-on-primary">In 35 mins</span>
</div>
<span class="font-bilingual-hint text-bilingual-hint text-primary-fixed opacity-90">আসন্ন বিনিময়</span>
</div>
<!-- Item & Partner Details -->
<div class="mt-3 relative z-10 flex items-start gap-3">
<div class="w-12 h-12 rounded-xl bg-on-primary/10 flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-primary-fixed text-[26px]">menu_book</span>
</div>
<div class="flex flex-col min-w-0">
<h2 class="font-title-sm text-title-sm font-bold text-on-primary leading-tight truncate">
            Grade 9-10 NCTB Textbooks Set
          </h2>
<div class="flex items-center gap-1.5 mt-1 text-on-primary/90">
<span class="material-symbols-outlined text-[16px] text-secondary-fixed shrink-0">person_pin</span>
<span class="font-body-sm text-body-sm font-medium truncate">Fahim Ahmed</span>
<span class="text-on-primary/60 text-[11px]">(Student Requester)</span>
</div>
<div class="flex items-center gap-1 mt-0.5 text-on-primary/80">
<span class="material-symbols-outlined text-[14px] text-primary-fixed shrink-0">pin_drop</span>
<span class="font-bilingual-hint text-bilingual-hint truncate">Rabindra Sarobar Main Gate, Dhanmondi 8/A</span>
</div>
</div>
</div>
<!-- Handover OTP Reveal Block & Coordination Buttons -->
<div class="mt-4 pt-3.5 bg-black/15 rounded-xl p-3 flex flex-col gap-2.5 relative z-10">
<div class="flex items-center justify-between">
<div class="flex items-center gap-1.5 min-w-0">
<span class="material-symbols-outlined text-[16px] text-secondary-fixed">pin</span>
<span class="font-label-sm text-label-sm text-on-primary/90 font-medium">Handover OTP Safeguard</span>
</div>
<span class="font-bilingual-hint text-bilingual-hint text-on-primary/70">হস্তান্তর কোড</span>
</div>
<!-- 6-Digit Display Blocks -->
<div class="flex items-center justify-between gap-1.5 max-w-[280px]">
<div class="flex-1 h-11 rounded-lg bg-surface-container-lowest text-on-surface font-title-sm text-title-sm font-bold flex items-center justify-center shadow-inner">7</div>
<div class="flex-1 h-11 rounded-lg bg-surface-container-lowest text-on-surface font-title-sm text-title-sm font-bold flex items-center justify-center shadow-inner">4</div>
<div class="flex-1 h-11 rounded-lg bg-surface-container-lowest text-on-surface font-title-sm text-title-sm font-bold flex items-center justify-center shadow-inner">2</div>
<span class="text-on-primary/40 font-bold px-0.5">•</span>
<div class="flex-1 h-11 rounded-lg bg-surface-container-lowest text-on-surface font-title-sm text-title-sm font-bold flex items-center justify-center shadow-inner">9</div>
<div class="flex-1 h-11 rounded-lg bg-surface-container-lowest text-on-surface font-title-sm text-title-sm font-bold flex items-center justify-center shadow-inner">1</div>
<div class="flex-1 h-11 rounded-lg bg-surface-container-lowest text-on-surface font-title-sm text-title-sm font-bold flex items-center justify-center shadow-inner">0</div>
</div>
<p class="font-bilingual-hint text-bilingual-hint text-on-primary/80 leading-tight">
          Exchange only after meeting Fahim in daylight and verifying item condition.
        </p>
<!-- Quick CTAs inside banner -->
<div class="grid grid-cols-2 gap-2 mt-1">
<button class="h-10 px-3 rounded-lg bg-on-primary text-primary font-label-md text-label-md font-semibold flex items-center justify-center gap-1.5 active:scale-95 transition-transform shadow-sm" onclick="triggerToast('Opening secure pickup chat with Fahim...')">
<span class="material-symbols-outlined text-[18px]">chat</span>
<span>Chat (Fahim)</span>
</button>
<button class="h-10 px-3 rounded-lg bg-on-primary/20 hover:bg-on-primary/30 text-on-primary font-label-md text-label-md font-semibold flex items-center justify-center gap-1.5 active:scale-95 transition-transform" onclick="triggerToast('Directions loaded in map view')">
<span class="material-symbols-outlined text-[18px]">near_me</span>
<span>Directions</span>
</button>
</div>
</div>
</div>
</div>
<!-- Feed Section: Today -->
<section class="px-gutter-mobile pt-2 flex flex-col gap-3">
<!-- Section Header -->
<div class="flex items-center justify-between py-1">
<div class="flex items-baseline gap-2">
<h3 class="font-title-sm text-title-sm font-bold text-on-surface">Today</h3>
<span class="font-bilingual-hint text-bilingual-hint text-outline font-medium">আজকের বার্তা</span>
</div>
<span class="font-label-sm text-label-sm text-outline">3 alerts</span>
</div>
<!-- Notification 1: New Dignified Request (Unread) -->
<article class="feed-card relative bg-surface-container-lowest rounded-2xl p-4 shadow-sm flex flex-col gap-3 transition-all duration-200" data-feed-item="requests">
<!-- Unread indicator bar -->
<div class="absolute left-0 inset-y-4 w-1 bg-primary rounded-r-full"></div>
<div class="flex items-start gap-3 pl-1">
<!-- User Avatar with Verified Micro-badge -->
<div class="relative shrink-0">
<img alt="Warm photographic portrait of Tariqul Islam, a middle-aged dignified Bangladeshi man wearing an off-white cotton Punjabi, looking kindly at the camera with soft natural daylight." class="w-11 h-11 rounded-full object-cover shadow-sm" data-alt="Warm photographic portrait of Tariqul Islam, a middle-aged dignified Bangladeshi man wearing an off-white cotton Punjabi, looking kindly at the camera with soft natural daylight." src="/images/37dee2dc833f.jpg"/>
<span class="absolute -bottom-1 -right-1 w-5 h-5 rounded-full bg-primary flex items-center justify-center text-on-primary ring-2 ring-surface-container-lowest" title="NID Verified Neighbor">
<span class="material-symbols-outlined text-[12px]" style="font-variation-settings: 'FILL' 1;">verified_user</span>
</span>
</div>
<!-- Content Column -->
<div class="flex-1 min-w-0">
<div class="flex items-center justify-between gap-1 flex-wrap min-w-0">
<div class="flex items-center gap-1.5 min-w-0">
<span class="font-title-sm text-title-sm font-semibold text-on-surface truncate">Tariqul Islam</span>
<span class="w-2 h-2 rounded-full bg-secondary-container"></span>
</div>
<span class="font-label-sm text-label-sm text-outline shrink-0 ml-auto">45m ago</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">
            Requested your gift <span class="font-semibold text-on-surface">Men's Warm Winter Down Jacket (XL)</span>
</p>
<!-- Courteous note snippet -->
<div class="mt-2 p-2.5 rounded-xl bg-surface-container-low text-on-surface-variant flex items-start gap-2">
<span class="material-symbols-outlined text-[16px] text-primary shrink-0 mt-0.5">format_quote</span>
<p class="font-body-sm text-body-sm italic leading-snug">
              "Seeking warm jacket for elderly father who suffers with severe asthma during chilly Dhanmondi mornings..."
            </p>
</div>
<div class="flex items-center gap-2 mt-2 font-bilingual-hint text-bilingual-hint text-outline">
<span class="flex items-center gap-0.5">
<span class="material-symbols-outlined text-[13px] text-primary">location_on</span>
              Dhanmondi 12/A (0.6 km)
            </span>
<span>•</span>
<span class="text-primary-container font-medium">9 handovers completed</span>
</div>
</div>
</div>
<!-- Action Buttons Row -->
<div class="grid grid-cols-2 gap-2 pt-1 pl-1">
<button class="h-10 px-3 rounded-lg bg-primary text-on-primary font-label-md text-label-md font-semibold flex items-center justify-center gap-1.5 active:scale-95 transition-transform shadow-sm" onclick="triggerToast('Request opened for dignified review')">
<span class="material-symbols-outlined text-[18px]">fact_check</span>
<span>Review Request</span>
</button>
<button class="h-10 px-3 rounded-lg bg-surface-container hover:bg-surface-container-high text-on-surface-variant font-label-md text-label-md font-semibold flex items-center justify-center gap-1 active:scale-95 transition-colors" onclick="triggerToast('Decline note with gentle blessings recorded')">
<span class="material-symbols-outlined text-[16px] text-secondary">sentiment_satisfied</span>
<span>Decline with Dua</span>
</button>
</div>
</article>
<!-- Notification 2: Coordination Message (Unread) -->
<article class="feed-card relative bg-surface-container-lowest rounded-2xl p-4 shadow-sm flex flex-col gap-2 transition-all duration-200" data-feed-item="handover">
<div class="absolute left-0 inset-y-4 w-1 bg-secondary-container rounded-r-full"></div>
<div class="flex items-start gap-3 pl-1">
<div class="w-10 h-10 rounded-full bg-secondary-fixed text-on-secondary-fixed flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">sms</span>
</div>
<div class="flex-1 min-w-0">
<div class="flex items-center justify-between gap-1 flex-wrap min-w-0">
<div class="flex items-center gap-1.5 min-w-0">
<span class="font-title-sm text-title-sm font-semibold text-on-surface truncate">Coordination Chat</span>
<span class="px-1.5 py-0.2 rounded bg-surface-container text-on-surface-variant font-label-sm text-[10px]">Active Handover</span>
</div>
<span class="font-label-sm text-label-sm text-outline shrink-0 ml-auto">15m ago</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface mt-1 leading-snug">
<span class="font-semibold">Fahim Ahmed:</span> "Salam Aapa! I have reached near the tea stalls by the gate in a blue sweater."
          </p>
<div class="flex items-center justify-between mt-2.5">
<span class="font-bilingual-hint text-bilingual-hint text-primary font-medium">রবীন্দ্র সরোবর গেট</span>
<button class="flex items-center gap-1 font-label-sm text-label-sm font-semibold text-primary hover:text-primary-container" onclick="triggerToast('Opening pickup chat...')">
<span>Open Chat Thread</span>
<span class="material-symbols-outlined text-[14px]">arrow_forward</span>
</button>
</div>
</div>
</div>
</article>
<!-- Notification 3: Heartfelt Dua & Gratitude (Warm & Touching) -->
<article class="feed-card bg-surface-container-lowest rounded-2xl p-4 shadow-sm flex flex-col gap-3 transition-all duration-200" data-feed-item="duas">
<div class="flex items-start gap-3">
<!-- Generosity Dua Token Icon -->
<div class="w-10 h-10 rounded-full bg-secondary-fixed-dim text-on-secondary-fixed-variant flex items-center justify-center shrink-0 shadow-sm">
<span class="material-symbols-outlined text-[22px]" style="font-variation-settings: 'FILL' 1;">favorite</span>
</div>
<div class="flex-1 min-w-0">
<div class="flex items-center justify-between gap-1 flex-wrap min-w-0">
<div class="flex items-center gap-1.5 truncate">
<span class="font-title-sm text-title-sm font-semibold text-on-surface truncate">Meherun J. sent a Dua</span>
<span class="text-[14px]">🤲</span>
</div>
<span class="font-label-sm text-label-sm text-outline shrink-0">2h ago</span>
</div>
<p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant mt-0.5">
            For gift: <span class="font-medium text-on-surface">Baby Convertible Wooden Crib</span>
</p>
<!-- Quote Block in warm amber tones -->
<div class="mt-2.5 p-3 rounded-xl bg-surface-container-low text-on-surface flex flex-col gap-1.5 shadow-inner">
<p class="font-body-sm text-body-sm italic text-on-surface-variant leading-relaxed">
              “May Allah bless your family with boundless barakah and health for your gentle generosity. Our newborn daughter is sleeping peacefully in the crib tonight.”
            </p>
<span class="font-bilingual-hint text-bilingual-hint text-secondary font-medium">“আল্লাহ আপনার পরিবারকে অফুরন্ত বরকত দান করুন।”</span>
</div>
<!-- Dual Response CTAs -->
<div class="flex items-center justify-between gap-2 mt-3 pt-1">
<button class="h-9 px-3.5 rounded-full bg-secondary-fixed text-on-secondary-fixed-variant font-label-md text-label-md font-semibold flex items-center gap-1.5 active:scale-95 transition-transform" onclick="triggerToast('Warm Amin (আমীন) sent to Meherun ❤️')">
<span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;">volunteer_activism</span>
<span>Send Amin (আমীন)</span>
</button>
<button class="font-label-sm text-label-sm text-outline hover:text-on-surface flex items-center gap-1" onclick="triggerToast('Loading Dhanmondi Gratitude Wall...')">
<span>Wall of Thanks</span>
<span class="material-symbols-outlined text-[14px]">north_east</span>
</button>
</div>
</div>
</div>
</article>
</section>
<!-- Feed Section: Earlier This Week -->
<section class="px-gutter-mobile pt-4 flex flex-col gap-3">
<!-- Section Header -->
<div class="flex items-center justify-between py-1">
<div class="flex items-baseline gap-2">
<h3 class="font-title-sm text-title-sm font-bold text-on-surface">Earlier This Week</h3>
<span class="font-bilingual-hint text-bilingual-hint text-outline font-medium">পূর্ববর্তী বিজ্ঞপ্তি</span>
</div>
<span class="font-label-sm text-label-sm text-outline">2 updates</span>
</div>
<!-- Notification 4: Hyper-Local Urgent Wishlist Match -->
<article class="feed-card bg-surface-container-lowest rounded-2xl p-4 shadow-sm flex flex-col gap-3 transition-all duration-200" data-feed-item="needs">
<div class="flex items-start gap-3">
<!-- Medical/Urgent Beacon Icon -->
<div class="w-10 h-10 rounded-full bg-error-container text-on-error-container flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">emergency</span>
</div>
<div class="flex-1 min-w-0">
<div class="flex items-center justify-between gap-1 flex-wrap min-w-0">
<div class="flex items-center gap-1.5 min-w-0">
<span class="px-2 py-0.5 rounded bg-error text-on-error font-label-sm text-[10px] font-bold uppercase tracking-wider">Urgent Need</span>
<span class="font-label-sm text-label-sm text-outline">1.2 km away</span>
</div>
<span class="font-label-sm text-label-sm text-outline shrink-0">Yesterday</span>
</div>
<h4 class="font-title-sm text-title-sm font-semibold text-on-surface mt-1 leading-snug">
            Digital Blood Pressure Monitor Needed
          </h4>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1 leading-snug">
            Dhanmondi Ward 6 Community Health Post verified a request for an 82-year-old retired schoolteacher under home care.
          </p>
<div class="flex items-center gap-2 mt-1.5 font-bilingual-hint text-bilingual-hint text-outline">
<span>Posted by Volunteer Dr. Nabila</span>
<span>•</span>
<span class="text-tertiary font-medium">Ward Health Unit Verified</span>
</div>
<!-- Gift Action Button -->
<div class="mt-3">
<button class="w-full h-10 rounded-lg bg-primary-container text-on-primary font-label-md text-label-md font-semibold flex items-center justify-center gap-1.5 active:scale-95 transition-transform shadow-sm" onclick="triggerToast('Opening listing assistant to gift this item...')">
<span class="material-symbols-outlined text-[18px]">volunteer_activism</span>
<span>I Have This to Gift (আমার কাছে আছে)</span>
</button>
</div>
</div>
</div>
</article>
<!-- Notification 5: Milestone / Dignified Civic Badge Unlocked -->
<article class="feed-card bg-surface-container-lowest rounded-2xl p-4 shadow-sm flex flex-col gap-3 transition-all duration-200" data-feed-item="duas">
<div class="flex items-start gap-3">
<!-- Badge Unlocked Icon -->
<div class="w-10 h-10 rounded-full bg-primary-fixed text-on-primary-fixed flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[22px]" style="font-variation-settings: 'FILL' 1;">military_tech</span>
</div>
<div class="flex-1 min-w-0">
<div class="flex items-center justify-between gap-1 flex-wrap min-w-0">
<span class="font-label-sm text-label-sm font-semibold text-primary">Civic Honor Milestone</span>
<span class="font-label-sm text-label-sm text-outline shrink-0">2d ago</span>
</div>
<h4 class="font-title-sm text-title-sm font-bold text-on-surface mt-0.5 flex items-center gap-1.5">
<span>Winter Guardian</span>
<span class="font-bilingual-hint text-bilingual-hint text-primary-container font-medium">(শীতবস্ত্র অভিভাবক)</span>
</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1 leading-snug">
            You completed 4 dignified cold-relief handovers this winter. Your community trust score is now <span class="font-semibold text-primary">100% Dignified Neighbor</span>.
          </p>
<!-- Interactive Badge Footprint Preview -->
<div class="mt-2.5 p-2.5 rounded-xl bg-surface-container flex items-center justify-between">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-primary text-[18px]" style="font-variation-settings: 'FILL' 1;">eco</span>
<span class="font-body-sm text-body-sm text-on-surface font-medium">18.4 kg textiles recirculated</span>
</div>
<button class="font-label-sm text-label-sm font-semibold text-primary flex items-center gap-0.5" onclick="triggerToast('Opening badges &amp; civic footprint page...')">
<span>View</span>
<span class="material-symbols-outlined text-[14px]">chevron_right</span>
</button>
</div>
</div>
</div>
</article>
</section>
<!-- Section: Notification Quiet Hours & Neighborhood Privacy Card -->
<section class="px-gutter-mobile pt-5">
<div class="rounded-2xl bg-surface-container p-4 flex flex-col gap-3">
<div class="flex items-center justify-between">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-primary text-[20px]">tune</span>
<span class="font-title-sm text-title-sm font-semibold text-on-surface">Alert Scope &amp; Radius</span>
</div>
<span class="font-bilingual-hint text-bilingual-hint text-outline">বিজ্ঞপ্তি সেটিংস</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-snug">
        Alerts tuned to <strong class="text-on-surface">3 km radius</strong> around Dhanmondi, Kalabagan &amp; Rayer Bazar.
      </p>
<!-- Trust & Notification Toggles Summary -->
<div class="flex flex-col gap-1.5 text-on-surface-variant font-bilingual-hint text-bilingual-hint">
<div class="flex items-center justify-between py-0.5">
<span class="flex items-center gap-1.5">
<span class="material-symbols-outlined text-[14px] text-primary">check_circle</span>
            Urgent Medical &amp; Baby Wishlists
          </span>
<span class="font-semibold text-primary">Immediate</span>
</div>
<div class="flex items-center justify-between py-0.5">
<span class="flex items-center gap-1.5">
<span class="material-symbols-outlined text-[14px] text-primary">check_circle</span>
            Quiet Hours (Tahajjud &amp; Sleep)
          </span>
<span class="font-semibold text-on-surface">11:00 PM – 6:30 AM</span>
</div>
<div class="flex items-center justify-between py-0.5">
<span class="flex items-center gap-1.5">
<span class="material-symbols-outlined text-[14px] text-primary">check_circle</span>
            SMS Fallback for Handover OTPs
          </span>
<span class="font-semibold text-primary">Active</span>
</div>
</div>
<!-- Action Footer -->
<div class="pt-2 flex items-center justify-between border-t border-transparent">
<button class="font-label-sm text-label-sm font-semibold text-primary-container hover:underline flex items-center gap-1" onclick="triggerToast('Navigating to full Alert &amp; Quiet Hours Preferences')">
<span>Customize Neighborhood Bounds</span>
<span class="material-symbols-outlined text-[14px]">tune</span>
</button>
<span class="font-bilingual-hint text-bilingual-hint text-outline">হীবা নিরাপত্তা নীতি</span>
</div>
</div>
</section>
</div>
@endsection
