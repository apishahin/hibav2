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
              NJ
            </div>
<div class="absolute -bottom-1 -right-1 w-7 h-7 rounded-full bg-secondary-fixed text-on-secondary-fixed flex items-center justify-center shadow-sm" title="Active Neighbor">
<span class="material-symbols-outlined text-[16px]">verified</span>
</div>
</div>
<div class="flex flex-col gap-space-xs min-w-0">
<div class="flex flex-wrap items-center gap-space-xs">
<h1 class="font-headline-md text-headline-md text-on-surface font-bold tracking-tight">{{ auth()->user()?->name ?? 'প্রতিবেশী' }}</h1>
<span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant font-medium">(নুসরাত জাহান)</span>
<span class="inline-flex items-center gap-space-xs px-space-xs py-0.5 rounded-full bg-surface-container-high text-on-surface font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[14px] text-primary">badge</span>
<span>NID Verified · জাতীয় পরিচয়পত্র যাচাইকৃত</span>
</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant flex flex-wrap items-center gap-x-space-sm gap-y-0.5">
<span class="flex items-center gap-1">
<span class="material-symbols-outlined text-[16px] text-primary">location_on</span>
                Dhanmondi Ward 15, Dhaka
              </span>
<span>•</span>
<span>Member since Feb 2024 (৮ মাস সক্রিয়)</span>
<span>•</span>
<span class="text-secondary font-medium">Neighbor Trust: 100% Dignified</span>
</p>
<!-- Tier Level Progress bar -->
<div class="mt-space-xs max-w-md w-full bg-surface-container-low rounded-lg p-space-xs"><div class="flex items-center justify-between font-label-sm text-label-sm text-on-surface-variant mb-1"><span class="font-semibold text-primary flex items-center gap-1"><span class="material-symbols-outlined text-[14px]">verified</span> Silver Neighborhood Steward (রৌপ্য স্টুয়ার্ড)</span><span class="font-medium text-on-surface">85 / 100 XP</span></div><div class="w-full h-2 rounded-full bg-surface-container-highest overflow-hidden"><div class="h-full bg-primary-container rounded-full transition-all duration-500" style="width: 85%;"></div></div><div class="flex items-center justify-between mt-1 font-bilingual-hint text-[11px]"><span class="text-on-surface-variant">15 XP to Gold Community Pillar (স্বর্ণ অভিভাবক)</span><span class="inline-flex items-center gap-0.5 text-secondary font-medium"><span class="material-symbols-outlined text-[12px]">volunteer_activism</span> 445 Karma (+25 freshly earned)</span></div></div>
</div>
</div>
<!-- Action CTAs -->
<div class="flex flex-wrap sm:flex-nowrap items-center gap-space-xs w-full lg:w-auto shrink-0">
<button class="flex-1 sm:flex-none inline-flex items-center justify-center gap-space-xs px-space-md py-space-sm rounded-lg bg-primary-container text-on-primary font-label-lg text-label-lg shadow-sm hover:bg-primary transition-all">
<span class="material-symbols-outlined text-[18px]">volunteer_activism</span>
<span>+ Give an Item <span class="opacity-90 font-bilingual-hint text-bilingual-hint">/ উপহার দিন</span></span>
</button>
<button class="flex-1 sm:flex-none inline-flex items-center justify-center gap-space-xs px-space-md py-space-sm rounded-lg bg-surface-container text-on-surface font-label-lg text-label-lg hover:bg-surface-container-high transition-colors">
<span class="material-symbols-outlined text-[18px]">account_circle</span>
<span>Public Profile</span>
</button>
<button class="flex-1 sm:flex-none inline-flex items-center justify-center gap-space-xs px-space-md py-space-sm rounded-lg bg-secondary-fixed text-on-secondary-fixed font-label-lg text-label-lg hover:bg-secondary-fixed-dim transition-colors" title="Neighborhood Wishlist Alerts">
<span class="material-symbols-outlined text-[18px]">notifications_active</span>
<span>Alerts (২)</span>
</button>
</div>
</div>
<!-- Quick Impact Metrics Strip -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-space-md pt-space-md border-t border-surface-container-high"><div class="p-space-md rounded-lg bg-surface-container-low flex flex-col gap-0.5"><div class="flex items-center justify-between text-on-surface-variant"><span class="font-label-md text-label-md">Items Shared</span><span class="material-symbols-outlined text-[18px] text-primary">redeem</span></div><span class="font-headline-md text-headline-md text-primary font-bold">13 <span class="font-title-sm text-title-sm font-normal text-on-surface-variant">টি</span></span><span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">১৩টি উপহার সফল হস্তান্তর</span></div><div class="p-space-md rounded-lg bg-surface-container-low flex flex-col gap-0.5"><div class="flex items-center justify-between text-on-surface-variant"><span class="font-label-md text-label-md">Dua &amp; Gratitude</span><span class="material-symbols-outlined text-[18px] text-secondary">favorite</span></div><span class="font-headline-md text-headline-md text-secondary font-bold">421 <span class="font-title-sm text-title-sm font-normal text-on-surface-variant">বার</span></span><span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">দোয়া ও ধন্যবাদ বার্তা গৃহীত</span></div><div class="p-space-md rounded-lg bg-surface-container-low flex flex-col gap-0.5"><div class="flex items-center justify-between text-on-surface-variant"><span class="font-label-md text-label-md">Community Wealth</span><span class="material-symbols-outlined text-[18px] text-primary">eco</span></div><span class="font-headline-md text-headline-md text-on-surface font-bold">৳৫২,০০০</span><span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">সংরক্ষিত আর্থিক মূল্য</span></div><div class="p-space-md rounded-lg bg-surface-container-low flex flex-col gap-0.5"><div class="flex items-center justify-between text-on-surface-variant"><span class="font-label-md text-label-md">Dignity Score</span><span class="material-symbols-outlined text-[18px] text-primary-container">handshake</span></div><div class="flex items-baseline gap-space-xs"><span class="font-headline-md text-headline-md text-primary-container font-bold">100%</span><span class="inline-flex items-center gap-0.5 px-1.5 py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed-variant text-[10px] font-semibold">19.5 kg CO₂ Offset</span></div><span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">নিরাপদ লেনদেন ও পরিবেশ রক্ষা</span></div></div>
</section>
<!-- Main Workspace Grid: Left Column for Active Operations (8 cols), Right Column for Honors & Chronicle (4 cols) -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-xl items-start">
<!-- LEFT COLUMN: Handover Management & Active Listings (8 Cols) -->
<div class="lg:col-span-8 flex flex-col gap-space-xl">
<!-- Tabs Navigation -->
<div class="bg-surface-container-lowest rounded-xl p-space-xs shadow-sm flex flex-wrap gap-space-xs" id="management-tabs"><button class="px-space-md py-space-xs rounded-lg font-label-lg text-label-lg bg-primary-container text-on-primary font-semibold shadow-sm flex items-center gap-space-xs transition-all"><span>Active Listings &amp; Requests</span><span class="px-1.5 py-0.5 rounded-full bg-on-primary/20 font-label-sm text-label-sm">১</span></button><button class="px-space-md py-space-xs rounded-lg font-label-lg text-label-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-all flex items-center gap-space-xs"><span>Handover In Progress</span><span class="px-1.5 py-0.5 rounded-full bg-surface-container-high font-label-sm text-label-sm">০</span></button><button class="px-space-md py-space-xs rounded-lg font-label-lg text-label-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-all flex items-center gap-space-xs"><span>Completed Gifts</span><span class="px-1.5 py-0.5 rounded-full bg-secondary-fixed font-label-sm text-label-sm text-on-secondary-fixed">১৩</span></button><button class="px-space-md py-space-xs rounded-lg font-label-lg text-label-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-all flex items-center gap-space-xs"><span>Saved Wishlists</span><span class="px-1.5 py-0.5 rounded-full bg-surface-container-high font-label-sm text-label-sm">২</span></button></div>
<!-- PRIORITY CARD: Confirmed Handover in Progress with 6-Digit OTP Protocol -->
<div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-md flex flex-col gap-space-md relative border-l-4 border-primary-container"><div class="flex flex-wrap items-center justify-between gap-space-xs pb-space-sm border-b border-surface-container-low"><div class="flex items-center gap-space-xs"><span class="flex h-3 w-3 relative"><span class="material-symbols-outlined text-primary text-[18px]">check_circle</span></span><span class="font-label-lg text-label-lg text-primary font-bold uppercase tracking-wide">Handover Completed · সফল সরাসরি হস্তান্তর সম্পন্ন</span></div><span class="inline-flex items-center gap-1 font-mono font-label-sm text-label-sm bg-surface-container px-2 py-0.5 rounded-md text-on-surface">Receipt #HB-842-910</span></div><div class="grid grid-cols-1 md:grid-cols-12 gap-space-md items-center"><div class="md:col-span-6 flex items-start gap-space-sm"><img alt="Men Winter Down Jacket" class="w-20 h-20 rounded-lg object-cover shrink-0 shadow-sm" src="/images/45a26fbc7d7a.jpg"/><div class="flex flex-col min-w-0 flex-1"><span class="font-label-sm text-label-sm text-secondary font-semibold">Winter Relief Item · সম্পন্ন</span><h3 class="font-title-sm text-title-sm text-on-surface font-semibold truncate">Men's Warm Winter Down Jacket (Size XL)</h3><p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-1">Gifted to Tariqul Islam for his elderly father</p><div class="mt-1 flex items-center gap-1 font-label-sm text-label-sm text-on-surface-variant"><span class="material-symbols-outlined text-[14px] text-primary">verified</span><span>Verified at Rabindra Sarobar Lake Gate, 5:08 PM with OTP 742-910</span></div></div></div><div class="md:col-span-6 flex flex-col md:items-end justify-center gap-space-xs bg-surface-container-low p-space-sm rounded-lg"><div class="flex items-center gap-space-xs"><span class="material-symbols-outlined text-secondary text-[20px]">stars</span><span class="font-label-lg text-label-lg font-bold text-on-surface">Karma &amp; Impact Awarded!</span></div><div class="flex items-center gap-space-xs font-label-sm text-label-sm text-on-surface-variant"><span>+25 Steward XP</span><span>•</span><span class="text-primary font-semibold">1.8 kg Textile Diverted</span></div><span class="font-bilingual-hint text-[11px] text-outline text-right">Handover ledger recorded on Civic Mutual Aid Ledger.</span></div></div></div>
<!-- Section: Active Listings & Inflow Requests -->
<div class="flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<h2 class="font-headline-sm text-headline-sm text-on-surface font-bold">Your Active Gifts &amp; Neighbor Requests</h2>
<span class="font-body-sm text-body-sm text-on-surface-variant">1 gift open for request</span>
</div>
<!-- Item 1: Down Jacket with 2 Neighbor Inquiries -->
<!-- Item 2: Baby Wooden Convertible Crib -->
<div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col sm:flex-row items-start sm:items-center justify-between gap-space-md">
<div class="flex items-start gap-space-md min-w-0 w-full">
<img alt="Baby Crib" class="w-20 h-20 rounded-lg object-cover shrink-0 shadow-sm" data-alt="Charming solid wood baby crib and toddler convertible cot with non-toxic finish and organic cotton mattress, bathed in gentle warm morning light in a serene room." src="/images/44860d2ec583.jpg"/>
<div class="flex flex-col min-w-0">
<div class="flex items-center gap-space-xs">
<span class="px-2 py-0.5 rounded-full bg-surface-container text-on-surface-variant font-label-sm text-label-sm">Active &amp; Listed</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">Infant &amp; Toddler · Dhanmondi 27</span>
</div>
<h3 class="font-title-md text-title-md text-on-surface font-semibold truncate min-w-0">Baby Wooden Convertible Crib with Mattress</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">Teak finish, sanitized, dismantled for easy transit. Ideal for expecting parents.</p>
<div class="mt-1 flex items-center gap-space-sm font-label-sm text-label-sm text-outline">
<span>14 neighbors viewed</span>
<span>•</span>
<span>Pickup: Ground floor building security desk</span>
</div>
</div>
</div>
<div class="flex items-center gap-space-xs shrink-0 self-end sm:self-center">
<button class="px-space-md py-space-xs rounded-lg bg-surface-container text-on-surface font-label-md text-label-md hover:bg-surface-container-high transition-colors">
                Manage Details
              </button>
<button class="px-space-md py-space-xs rounded-lg bg-secondary-fixed text-on-secondary-fixed font-label-md text-label-md hover:bg-secondary-fixed-dim transition-colors">
                Promote to Dhanmondi Feed
              </button>
</div>
</div>
</div>
<!-- Section: Neighborhood Needs & Wishlist Alerts (Hyperlocal Aid) -->
<div class="bg-surface-container-low rounded-xl p-space-lg flex flex-col gap-space-md shadow-sm">
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-xs">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-[22px] text-secondary">explore</span>
<h3 class="font-title-md text-title-md text-on-surface font-bold">Dhanmondi Urgent Mutual Aid Wishlists</h3>
</div>
<span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">Verified needs from within 1.5 km of your address</span>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-space-md">
<!-- Need Card 1 -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col justify-between gap-space-sm">
<div class="flex flex-col gap-1">
<div class="flex items-center justify-between">
<span class="font-label-sm text-label-sm text-secondary font-semibold">Health &amp; Mobility · স্বাস্থ্য</span>
<span class="font-label-sm text-[11px] text-on-surface-variant">0.6 km away</span>
</div>
<h4 class="font-title-sm text-title-sm text-on-surface font-semibold">Digital Blood Pressure Monitor (BP Machine)</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-2">
                  Needed for an elderly grandmother at Dhanmondi 8/A recovering from cardiac stroke. Urgent home tracking needed.
                </p>
</div>
<button class="w-full inline-flex items-center justify-center gap-space-xs px-space-md py-space-xs rounded-lg bg-primary-container text-on-primary font-label-md text-label-md hover:bg-primary transition-all">
<span class="material-symbols-outlined text-[16px]">volunteer_activism</span>
<span>I Have This to Gift (আমার কাছে আছে)</span>
</button>
</div>
<!-- Need Card 2 -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col justify-between gap-space-sm">
<div class="flex flex-col gap-1">
<div class="flex items-center justify-between">
<span class="font-label-sm text-label-sm text-primary font-semibold">Education · পাঠ্যবই</span>
<span class="font-label-sm text-[11px] text-on-surface-variant">1.1 km away</span>
</div>
<h4 class="font-title-sm text-title-sm text-on-surface font-semibold">Class 6 NCTB English For Today (2024 Edition)</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-2">
                  Seeking for orphan student studying in Shankar local community school. Any condition with intact pages accepted.
                </p>
</div>
<button class="w-full inline-flex items-center justify-center gap-space-xs px-space-md py-space-xs rounded-lg bg-primary-container text-on-primary font-label-md text-label-md hover:bg-primary transition-all">
<span class="material-symbols-outlined text-[16px]">volunteer_activism</span>
<span>I Have This to Gift (আমার কাছে আছে)</span>
</button>
</div>
</div>
</div>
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
<span class="font-label-sm text-label-sm text-on-surface-variant">5 Unlocked</span>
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
<span class="font-semibold text-on-surface">Century Pillar (শততম স্তম্ভ)</span>
<span class="text-primary font-bold">19/50</span>
</div>
<div class="w-full h-1.5 rounded-full bg-surface-container-highest mt-1">
<div class="h-full bg-secondary-container rounded-full" style="width: 38%;"></div>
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
<div class="flex flex-col gap-space-md"><div class="p-space-md rounded-xl bg-surface-container border border-primary/20 flex flex-col gap-space-xs relative shadow-sm"><div class="flex items-center justify-between"><div class="flex items-center gap-1"><span class="font-label-md text-label-md font-semibold text-on-surface">Verified Dhanmondi Neighbor</span><span class="font-bilingual-hint text-[11px] text-on-surface-variant">(Private / জ্যাকেট প্রাপক)</span></div><span class="font-label-sm text-[11px] text-primary font-semibold">Just Now</span></div><p class="font-body-sm text-body-sm text-on-surface-variant italic">"This jacket will keep my father warm this winter. Heartfelt thanks to Nusrat Apa for your sincere kindness! May Allah bless your family with sound health &amp; happiness."</p><div class="flex flex-wrap items-center justify-between gap-space-xs pt-0.5"><div class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-surface-container-high text-primary font-label-sm text-[11px] font-medium"><span class="material-symbols-outlined text-[13px]">mic</span><span>Voice Dua (দোয়া বার্তা) • 0:14</span></div><span class="font-mono font-label-sm text-[10px] text-outline">Token #HB-842-910</span></div></div>
<!-- Testimonial 1 -->
<div class="p-space-md rounded-xl bg-surface-container-low flex flex-col gap-space-xs relative">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md font-semibold text-on-surface">Fahim Ahmed</span>
<span class="font-label-sm text-[11px] text-outline">3 days ago</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant italic">
                "Nusrat aapa made the textbook handover so comforting. My younger sister was overjoyed to receive the pristine guidebooks with heartfelt study tips written on the bookmark."
              </p>
<div class="flex items-center gap-1 font-label-sm text-[11px] text-primary">
<span class="material-symbols-outlined text-[14px]">volunteer_activism</span>
<span>Received: NCTB Book Set</span>
</div>
</div>
<!-- Testimonial 2 -->
<div class="p-space-md rounded-xl bg-surface-container-low flex flex-col gap-space-xs">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md font-semibold text-on-surface">Meherun J.</span>
<span class="font-label-sm text-[11px] text-outline">2 weeks ago</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant italic">
                "The baby clothes were freshly washed and folded. May Allah bless your family with boundless barakah and health for your gentle generosity."
              </p>
<div class="flex items-center gap-1 font-label-sm text-[11px] text-secondary">
<span class="material-symbols-outlined text-[14px]">favorite</span>
<span>Sent Special Dua · বরকত দোয়া</span>
</div>
</div>
<!-- Testimonial 3 -->
<div class="p-space-md rounded-xl bg-surface-container-low flex flex-col gap-space-xs">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md font-semibold text-on-surface">Kamal Hossain</span>
<span class="font-label-sm text-[11px] text-outline">1 month ago</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant italic">
                "Collected the study desk smoothly with the 6-digit OTP code at Dhanmondi Lake park corner. Very respectful and seamless handover."
              </p>
</div>
</div>
<button class="w-full inline-flex items-center justify-center gap-space-xs py-space-sm rounded-lg bg-surface-container text-on-surface font-label-md text-label-md hover:bg-surface-container-high transition-colors">
<span>View Public Gratitude Wall</span>
<span class="material-symbols-outlined text-[16px]">arrow_outward</span>
</button>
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
@endsection
