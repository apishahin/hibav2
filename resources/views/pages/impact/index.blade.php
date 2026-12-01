@extends('layouts.app')

@section('title', 'Impact & Transparency · Hiba')

@section('content')
<div class="flex flex-col w-full">
<div class="w-full bg-gradient-to-b from-surface-container-high/40 via-surface to-surface pb-space-2xl">
<div class="max-w-[1280px] mx-auto px-margin">
<!-- Header Section -->
<section class="py-space-xl flex flex-col md:flex-row md:items-end justify-between gap-space-lg">
<div class="max-w-3xl flex flex-col gap-space-xs">
<div class="inline-flex items-center gap-space-xs px-space-sm py-0.5 rounded-full bg-primary/10 text-primary w-fit">
<span class="material-symbols-outlined text-[16px]">verified_user</span>
<span class="font-label-sm text-label-sm font-semibold tracking-wide uppercase">Open Civic Ledger · উন্মুক্ত নাগরিক খতিয়ান</span>
</div>
<h1 class="font-display-lg text-display-lg text-on-surface tracking-tight mt-space-xs">
            Public Impact & Radical Transparency
          </h1>
<p class="font-title-md text-title-md text-primary font-medium">
            সামাজিক প্রভাব ও স্বচ্ছতার উন্মুক্ত হিসাব
          </p>
<p class="font-body-lg text-body-lg text-on-surface-variant mt-space-xs leading-relaxed">
            Hiba is 100% free with zero transaction fees, zero advertising, and zero data selling. Built as non-profit civic infrastructure, here is our audited ledger, neighborhood metrics, and open sustainability ledger.
          </p>
</div>
<!-- Real-time Verification Badge -->
<div class="flex flex-col gap-space-xs items-start md:items-end shrink-0">
<div class="flex items-center gap-space-xs bg-surface-container-lowest shadow-sm rounded-full px-space-md py-space-xs">
<span class="relative flex h-2.5 w-2.5">
<span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-primary opacity-75"></span>
<span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-primary"></span>
</span>
<span class="font-label-sm text-label-sm text-on-surface-variant font-medium">Telemetry sync: <span class="text-on-surface font-semibold">4 mins ago</span></span>
</div>
<p class="font-bilingual-hint text-bilingual-hint text-outline">Cryptographically verifiable hashes</p>
</div>
</section>
<!-- Section 2: Live Real-Time Impact Counters -->
<section class="mt-space-md">
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-space-md">
<!-- Stat 1 -->
<div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm hover:shadow-md transition-shadow relative overflow-hidden flex flex-col justify-between">
<div class="absolute -right-3 -top-3 w-16 h-16 rounded-full bg-primary/5 flex items-center justify-center pointer-events-none">
<span class="material-symbols-outlined text-primary/20 text-[40px]">redeem</span>
</div>
<div>
<span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider font-semibold">Total Gifts Completed</span>
<div class="font-display-lg text-display-lg text-primary tracking-tight mt-space-xs">24,850<span class="text-secondary font-medium">+</span></div>
<p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant mt-0.5">সফলভাবে হস্তান্তরকৃত উপহার</p>
</div>
<div class="mt-space-md pt-space-xs flex items-center gap-1.5 text-primary font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[16px]">trending_up</span>
<span>+312 items this week</span>
</div>
</div>
<!-- Stat 2 -->
<div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm hover:shadow-md transition-shadow relative overflow-hidden flex flex-col justify-between">
<div class="absolute -right-3 -top-3 w-16 h-16 rounded-full bg-secondary/10 flex items-center justify-center pointer-events-none">
<span class="material-symbols-outlined text-secondary/30 text-[40px]">savings</span>
</div>
<div>
<span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider font-semibold">Community Wealth Preserved</span>
<div class="font-display-lg text-display-lg text-on-surface tracking-tight mt-space-xs">৳1.82 <span class="font-title-md text-title-md text-secondary">Cr</span></div>
<p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant mt-0.5">নাগরিক পরিবারের আর্থিক সাশ্রয়</p>
</div>
<div class="mt-space-md pt-space-xs flex items-center gap-1.5 text-secondary font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[16px]">account_balance_wallet</span>
<span>Based on verified market valuation</span>
</div>
</div>
<!-- Stat 3 -->
<div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm hover:shadow-md transition-shadow relative overflow-hidden flex flex-col justify-between">
<div class="absolute -right-3 -top-3 w-16 h-16 rounded-full bg-primary/5 flex items-center justify-center pointer-events-none">
<span class="material-symbols-outlined text-primary/20 text-[40px]">diversity_3</span>
</div>
<div>
<span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider font-semibold">Active Neighbors</span>
<div class="font-display-lg text-display-lg text-on-surface tracking-tight mt-space-xs">14,200<span class="text-primary font-medium">+</span></div>
<p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant mt-0.5">সক্রিয় প্রতিবেশী ও সহায়কবৃন্দ</p>
</div>
<div class="mt-space-md pt-space-xs flex items-center gap-1.5 text-on-surface-variant font-label-sm text-label-sm">
<span class="material-symbols-outlined text-primary text-[16px]">check_circle</span>
<span>100% Phone Verified (NID-Ready)</span>
</div>
</div>
<!-- Stat 4 -->
<div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm hover:shadow-md transition-shadow relative overflow-hidden flex flex-col justify-between">
<div class="absolute -right-3 -top-3 w-16 h-16 rounded-full bg-primary/5 flex items-center justify-center pointer-events-none">
<span class="material-symbols-outlined text-primary/20 text-[40px]">explore</span>
</div>
<div>
<span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider font-semibold">Districts Reached</span>
<div class="font-display-lg text-display-lg text-primary-container tracking-tight mt-space-xs">64 / 64</div>
<p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant mt-0.5">বাংলাদেশের সকল জেলা ও ৮ বিভাগ</p>
</div>
<div class="mt-space-md pt-space-xs flex items-center gap-1.5 text-on-surface-variant font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[16px] text-secondary">pin_drop</span>
<span>All 8 Administrative Divisions</span>
</div>
</div>
<!-- Stat 5 -->
<div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm hover:shadow-md transition-shadow relative overflow-hidden flex flex-col justify-between">
<div class="absolute -right-3 -top-3 w-16 h-16 rounded-full bg-primary/5 flex items-center justify-center pointer-events-none">
<span class="material-symbols-outlined text-primary/20 text-[40px]">shield</span>
</div>
<div>
<span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider font-semibold">Safe Handover Integrity</span>
<div class="font-display-lg text-display-lg text-primary tracking-tight mt-space-xs">99.6<span class="text-headline-sm font-semibold">%</span></div>
<p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant mt-0.5">নিরাপদ ও হয়রানিমুক্ত বিনিময় হার</p>
</div>
<div class="mt-space-md pt-space-xs flex items-center gap-1.5 text-primary font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[16px]">lock</span>
<span>Secured by 6-digit dynamic OTP</span>
</div>
</div>
</div>
</section>
<!-- Section 3: Visual Analytics - Categories & Environmental Savings -->
<section class="mt-space-xl grid grid-cols-1 lg:grid-cols-12 gap-space-lg">
<!-- Left: Material circular economy metric -->
<div class="lg:col-span-5 bg-surface-container-lowest rounded-xl p-space-xl shadow-sm flex flex-col justify-between">
<div>
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md text-primary font-semibold uppercase tracking-wider">Ecological Stewardship</span>
<span class="px-space-sm py-0.5 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm">Circular Impact</span>
</div>
<h2 class="font-headline-md text-headline-md text-on-surface mt-space-xs">
              38.4 Tons Waste Diverted
            </h2>
<p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">বর্জ্য হ্রাস ও বৃত্তাকার পুনর্ব্যবহার</p>
<p class="font-body-md text-body-md text-on-surface-variant mt-space-sm">
              Every gifted book, winter sweater, and functional laptop prevents municipal dumping and manufacturing emissions across Dhaka and Chattogram.
            </p>
</div>
<!-- Circular Chart Visualization -->
<div class="my-space-lg flex items-center justify-around gap-space-md">
<div class="relative w-36 h-36 flex items-center justify-center shrink-0">
<svg class="w-full h-full transform -rotate-90" viewbox="0 0 100 100">
<circle class="text-surface-container-high" cx="50" cy="50" fill="transparent" r="42" stroke="currentColor" stroke-width="12"></circle>
<circle class="text-primary" cx="50" cy="50" fill="transparent" r="42" stroke="currentColor" stroke-dasharray="264" stroke-dashoffset="65" stroke-linecap="round" stroke-width="12"></circle>
</svg>
<div class="absolute inset-0 flex flex-col items-center justify-center text-center">
<span class="font-headline-sm text-headline-sm text-on-surface font-bold">75.4%</span>
<span class="font-label-sm text-label-sm text-outline">Lifecycle ext.</span>
</div>
</div>
<div class="flex flex-col gap-space-sm">
<div class="flex items-center gap-space-xs">
<span class="w-3 h-3 rounded-full bg-primary shrink-0"></span>
<span class="font-body-sm text-body-sm text-on-surface font-medium">142,000 kg CO₂e offset</span>
</div>
<div class="flex items-center gap-space-xs">
<span class="w-3 h-3 rounded-full bg-secondary shrink-0"></span>
<span class="font-body-sm text-body-sm text-on-surface font-medium">9,400+ books preserved</span>
</div>
<div class="flex items-center gap-space-xs">
<span class="w-3 h-3 rounded-full bg-outline-variant shrink-0"></span>
<span class="font-body-sm text-body-sm text-on-surface font-medium">3,120 electronics salvaged</span>
</div>
</div>
</div>
<div class="p-space-md bg-surface-container rounded-lg flex items-center gap-space-sm">
<span class="material-symbols-outlined text-primary text-[24px]">compost</span>
<span class="font-body-sm text-body-sm text-on-surface">Calculated via Dhaka City North Corporation (DNCC) solid municipal baseline index.</span>
</div>
</div>
<!-- Right: Top Categories Gifted Breakdown -->
<div class="lg:col-span-7 bg-surface-container-lowest rounded-xl p-space-xl shadow-sm flex flex-col justify-between">
<div>
<div class="flex items-center justify-between">
<div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Distribution by Need & Care</h3>
<p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">সর্বাধিক বিনিময়কৃত শ্রেণিভিত্তিক উপাত্ত</p>
</div>
<span class="font-label-sm text-label-sm text-on-surface-variant bg-surface-container-high px-space-sm py-1 rounded-full">24,850 Verified Deliveries</span>
</div>
<!-- Horizontal Bars -->
<div class="mt-space-lg flex flex-col gap-space-md">
<!-- Item 1 -->
<div>
<div class="flex justify-between items-center mb-1">
<span class="font-label-lg text-label-lg text-on-surface flex items-center gap-space-xs">
<span class="material-symbols-outlined text-[18px] text-primary">checkroom</span>
                    Warm Clothing & Essentials <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">(শীতবস্ত্র ও পোশাক)</span>
</span>
<span class="font-title-sm text-title-sm text-primary font-semibold">38% <span class="text-on-surface-variant font-normal font-body-sm text-body-sm">(9,443)</span></span>
</div>
<div class="w-full bg-surface-container h-3 rounded-full overflow-hidden">
<div class="bg-primary h-full rounded-full transition-all duration-500" style="width: 38%"></div>
</div>
</div>
<!-- Item 2 -->
<div>
<div class="flex justify-between items-center mb-1">
<span class="font-label-lg text-label-lg text-on-surface flex items-center gap-space-xs">
<span class="material-symbols-outlined text-[18px] text-primary">menu_book</span>
                    Educational & Course Books <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">(পাঠ্যবই ও নোটস)</span>
</span>
<span class="font-title-sm text-title-sm text-primary font-semibold">24% <span class="text-on-surface-variant font-normal font-body-sm text-body-sm">(5,964)</span></span>
</div>
<div class="w-full bg-surface-container h-3 rounded-full overflow-hidden">
<div class="bg-primary-container h-full rounded-full transition-all duration-500" style="width: 24%"></div>
</div>
</div>
<!-- Item 3 -->
<div>
<div class="flex justify-between items-center mb-1">
<span class="font-label-lg text-label-lg text-on-surface flex items-center gap-space-xs">
<span class="material-symbols-outlined text-[18px] text-secondary">child_friendly</span>
                    Baby & Maternity Care <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">(শিশু ও মাতৃত্বকালীন সামগ্রী)</span>
</span>
<span class="font-title-sm text-title-sm text-secondary font-semibold">18% <span class="text-on-surface-variant font-normal font-body-sm text-body-sm">(4,473)</span></span>
</div>
<div class="w-full bg-surface-container h-3 rounded-full overflow-hidden">
<div class="bg-secondary h-full rounded-full transition-all duration-500" style="width: 18%"></div>
</div>
</div>
<!-- Item 4 -->
<div>
<div class="flex justify-between items-center mb-1">
<span class="font-label-lg text-label-lg text-on-surface flex items-center gap-space-xs">
<span class="material-symbols-outlined text-[18px] text-outline">devices</span>
                    Laptops, Phones & Peripherals <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">(ডিজিটাল যন্ত্রাংশ)</span>
</span>
<span class="font-title-sm text-title-sm text-on-surface font-semibold">12% <span class="text-on-surface-variant font-normal font-body-sm text-body-sm">(2,982)</span></span>
</div>
<div class="w-full bg-surface-container h-3 rounded-full overflow-hidden">
<div class="bg-outline h-full rounded-full transition-all duration-500" style="width: 12%"></div>
</div>
</div>
<!-- Item 5 -->
<div>
<div class="flex justify-between items-center mb-1">
<span class="font-label-lg text-label-lg text-on-surface flex items-center gap-space-xs">
<span class="material-symbols-outlined text-[18px] text-on-surface-variant">chair</span>
                    Household Goods & Appliances <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">(গৃহস্থালি সামগ্রী)</span>
</span>
<span class="font-title-sm text-title-sm text-on-surface font-semibold">8% <span class="text-on-surface-variant font-normal font-body-sm text-body-sm">(1,988)</span></span>
</div>
<div class="w-full bg-surface-container h-3 rounded-full overflow-hidden">
<div class="bg-outline-variant h-full rounded-full transition-all duration-500" style="width: 8%"></div>
</div>
</div>
</div>
</div>
<div class="mt-space-lg pt-space-md flex flex-wrap items-center justify-between gap-space-sm">
<span class="font-body-sm text-body-sm text-on-surface-variant">Filtered by completed handovers verified via 6-digit receiver validation.</span>
<a class="inline-flex items-center gap-1 font-label-sm text-label-sm text-primary hover:underline" href="#">
<span>Download Open CSV Ledger</span>
<span class="material-symbols-outlined text-[16px]">download</span>
</a>
</div>
</div>
</section>
<!-- Section 4: Privacy-First Community Champions Leaderboard -->
<section class="mt-space-xl">
<div class="bg-surface-container-lowest rounded-xl p-space-xl shadow-sm overflow-hidden min-w-0">
<div class="flex flex-col md:flex-row md:items-center justify-between gap-space-md pb-space-lg min-w-0">
<div>
<div class="inline-flex items-center gap-space-xs text-secondary font-label-md text-label-md font-semibold uppercase">
<span class="material-symbols-outlined text-[18px]">workspace_premium</span>
<span>Civic Stewardship · নাগরিক স্বীকৃতি</span>
</div>
<h2 class="font-headline-md text-headline-md text-on-surface mt-0.5">Top Neighborhood Givers</h2>
<p class="font-body-md text-body-md text-on-surface-variant">Recognizing neighbors who open-handedly share their belongings with local families.</p>
</div>
<!-- Privacy notice pill -->
<div class="flex items-center gap-space-xs bg-surface-container px-space-md py-space-sm rounded-lg max-w-sm">
<span class="material-symbols-outlined text-outline text-[18px] shrink-0">visibility_off</span>
<p class="font-label-sm text-label-sm text-on-surface-variant">
                Leaderboard inclusion is 100% opt-in. Full names & addresses are strictly redacted for recipient and giver privacy.
              </p>
</div>
</div>
<!-- Table Container -->
<div class="w-full overflow-x-auto">
<table class="w-full text-left">
<thead>
<tr class="bg-surface-container-low font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">
<th class="py-space-sm px-space-md rounded-l-lg">Rank & Honor</th>
<th class="py-space-sm px-space-md whitespace-nowrap">Neighbor</th>
<th class="py-space-sm px-space-md whitespace-nowrap">Area & Division</th>
<th class="py-space-sm px-space-md whitespace-nowrap">Gifts Completed</th>
<th class="py-space-sm px-space-md whitespace-nowrap">Dua & Gratitude</th>
<th class="py-space-sm px-space-md rounded-r-lg text-right">Badge Level</th>
</tr>
</thead>
<tbody class="divide-y divide-surface-container-low">
<!-- Row 1 -->
<tr class="hover:bg-surface/50 transition-colors">
<td class="py-space-md px-space-md">
<div class="flex items-center gap-space-sm">
<span class="w-7 h-7 rounded-full bg-secondary-fixed text-on-secondary-fixed font-title-sm text-title-sm font-bold flex items-center justify-center">1</span>
<span class="material-symbols-outlined text-secondary text-[20px]" style="font-variation-settings: 'FILL' 1;">star</span>
</div>
</td>
<td class="py-space-md px-space-md">
<div class="flex items-center gap-space-sm">
<div class="w-9 h-9 rounded-full bg-primary/10 text-primary flex items-center justify-center font-title-sm text-title-sm font-semibold">FA</div>
<div>
<div class="font-title-sm text-title-sm text-on-surface">Farhana A.</div>
<div class="font-bilingual-hint text-bilingual-hint text-outline">Member since Jan 2023</div>
</div>
</div>
</td>
<td class="py-space-md px-space-md">
<span class="font-body-md text-body-md text-on-surface">Mirpur-10, Dhaka</span>
</td>
<td class="py-space-md px-space-md">
<span class="font-title-sm text-title-sm text-primary font-bold">148 items</span>
</td>
<td class="py-space-md px-space-md">
<div class="inline-flex items-center gap-1 font-label-md text-label-md text-secondary bg-secondary-fixed/50 px-space-sm py-0.5 rounded-full">
<span class="material-symbols-outlined text-[15px]" style="font-variation-settings: 'FILL' 1;">volunteer_activism</span>
<span>132 Dua Notes</span>
</div>
</td>
<td class="py-space-md px-space-md text-right">
<span class="inline-flex items-center gap-1 bg-primary/10 text-primary px-space-sm py-1 rounded-full font-label-sm text-label-sm font-semibold">
<span class="material-symbols-outlined text-[14px]">military_tech</span>
                      Century Pillar (১০০+)
                    </span>
</td>
</tr>
<!-- Row 2 -->
<tr class="hover:bg-surface/50 transition-colors">
<td class="py-space-md px-space-md">
<div class="flex items-center gap-space-sm">
<span class="w-7 h-7 rounded-full bg-surface-container text-on-surface-variant font-title-sm text-title-sm font-bold flex items-center justify-center">2</span>
<span class="material-symbols-outlined text-outline text-[20px]">military_tech</span>
</div>
</td>
<td class="py-space-md px-space-md">
<div class="flex items-center gap-space-sm">
<div class="w-9 h-9 rounded-full bg-surface-container text-on-surface flex items-center justify-center font-title-sm text-title-sm font-semibold">KH</div>
<div>
<div class="font-title-sm text-title-sm text-on-surface">Kamrul H.</div>
<div class="font-bilingual-hint text-bilingual-hint text-outline">Member since Mar 2023</div>
</div>
</div>
</td>
<td class="py-space-md px-space-md">
<span class="font-body-md text-body-md text-on-surface">Dhanmondi 27, Dhaka</span>
</td>
<td class="py-space-md px-space-md">
<span class="font-title-sm text-title-sm text-primary font-bold">112 items</span>
</td>
<td class="py-space-md px-space-md">
<div class="inline-flex items-center gap-1 font-label-md text-label-md text-secondary bg-secondary-fixed/50 px-space-sm py-0.5 rounded-full">
<span class="material-symbols-outlined text-[15px]" style="font-variation-settings: 'FILL' 1;">volunteer_activism</span>
<span>98 Dua Notes</span>
</div>
</td>
<td class="py-space-md px-space-md text-right">
<span class="inline-flex items-center gap-1 bg-primary/10 text-primary px-space-sm py-1 rounded-full font-label-sm text-label-sm font-semibold">
<span class="material-symbols-outlined text-[14px]">military_tech</span>
                      Century Pillar (১০০+)
                    </span>
</td>
</tr>
<!-- Row 3 -->
<tr class="hover:bg-surface/50 transition-colors">
<td class="py-space-md px-space-md">
<div class="flex items-center gap-space-sm">
<span class="w-7 h-7 rounded-full bg-surface-container text-on-surface-variant font-title-sm text-title-sm font-bold flex items-center justify-center">3</span>
<span class="material-symbols-outlined text-outline text-[20px]">military_tech</span>
</div>
</td>
<td class="py-space-md px-space-md">
<div class="flex items-center gap-space-sm">
<div class="w-9 h-9 rounded-full bg-secondary/10 text-secondary flex items-center justify-center font-title-sm text-title-sm font-semibold">AG</div>
<div>
<div class="font-title-sm text-title-sm text-on-surface">Anonymous Giver</div>
<div class="font-bilingual-hint text-bilingual-hint text-outline">Verified Community Benefactor</div>
</div>
</div>
</td>
<td class="py-space-md px-space-md">
<span class="font-body-md text-body-md text-on-surface">Zindabazar, Sylhet</span>
</td>
<td class="py-space-md px-space-md">
<span class="font-title-sm text-title-sm text-primary font-bold">96 items</span>
</td>
<td class="py-space-md px-space-md">
<div class="inline-flex items-center gap-1 font-label-md text-label-md text-secondary bg-secondary-fixed/50 px-space-sm py-0.5 rounded-full">
<span class="material-symbols-outlined text-[15px]" style="font-variation-settings: 'FILL' 1;">volunteer_activism</span>
<span>89 Dua Notes</span>
</div>
</td>
<td class="py-space-md px-space-md text-right">
<span class="inline-flex items-center gap-1 bg-surface-container-high text-on-surface px-space-sm py-1 rounded-full font-label-sm text-label-sm font-semibold">
<span class="material-symbols-outlined text-[14px] text-secondary">verified</span>
                      Kindness Pillar
                    </span>
</td>
</tr>
<!-- Row 4 -->
<tr class="hover:bg-surface/50 transition-colors">
<td class="py-space-md px-space-md">
<div class="flex items-center gap-space-sm">
<span class="w-7 h-7 rounded-full bg-surface-container text-on-surface-variant font-title-sm text-title-sm font-bold flex items-center justify-center">4</span>
</div>
</td>
<td class="py-space-md px-space-md">
<div class="flex items-center gap-space-sm">
<div class="w-9 h-9 rounded-full bg-primary/10 text-primary flex items-center justify-center font-title-sm text-title-sm font-semibold">TN</div>
<div>
<div class="font-title-sm text-title-sm text-on-surface">Tariqul N.</div>
<div class="font-bilingual-hint text-bilingual-hint text-outline">Member since Jun 2023</div>
</div>
</div>
</td>
<td class="py-space-md px-space-md">
<span class="font-body-md text-body-md text-on-surface">GEC Circle, Chittagong</span>
</td>
<td class="py-space-md px-space-md">
<span class="font-title-sm text-title-sm text-primary font-bold">84 items</span>
</td>
<td class="py-space-md px-space-md">
<div class="inline-flex items-center gap-1 font-label-md text-label-md text-secondary bg-secondary-fixed/50 px-space-sm py-0.5 rounded-full">
<span class="material-symbols-outlined text-[15px]" style="font-variation-settings: 'FILL' 1;">volunteer_activism</span>
<span>76 Dua Notes</span>
</div>
</td>
<td class="py-space-md px-space-md text-right">
<span class="inline-flex items-center gap-1 bg-surface-container-high text-on-surface px-space-sm py-1 rounded-full font-label-sm text-label-sm font-semibold">
<span class="material-symbols-outlined text-[14px] text-secondary">verified</span>
                      Neighborhood Hero
                    </span>
</td>
</tr>
<!-- Row 5 -->
<tr class="hover:bg-surface/50 transition-colors">
<td class="py-space-md px-space-md">
<div class="flex items-center gap-space-sm">
<span class="w-7 h-7 rounded-full bg-surface-container text-on-surface-variant font-title-sm text-title-sm font-bold flex items-center justify-center">5</span>
</div>
</td>
<td class="py-space-md px-space-md">
<div class="flex items-center gap-space-sm">
<div class="w-9 h-9 rounded-full bg-surface-container text-on-surface flex items-center justify-center font-title-sm text-title-sm font-semibold">SR</div>
<div>
<div class="font-title-sm text-title-sm text-on-surface">Sadia R.</div>
<div class="font-bilingual-hint text-bilingual-hint text-outline">Member since Aug 2023</div>
</div>
</div>
</td>
<td class="py-space-md px-space-md">
<span class="font-body-md text-body-md text-on-surface">Uttara Sector 7, Dhaka</span>
</td>
<td class="py-space-md px-space-md">
<span class="font-title-sm text-title-sm text-primary font-bold">78 items</span>
</td>
<td class="py-space-md px-space-md">
<div class="inline-flex items-center gap-1 font-label-md text-label-md text-secondary bg-secondary-fixed/50 px-space-sm py-0.5 rounded-full">
<span class="material-symbols-outlined text-[15px]" style="font-variation-settings: 'FILL' 1;">volunteer_activism</span>
<span>71 Dua Notes</span>
</div>
</td>
<td class="py-space-md px-space-md text-right">
<span class="inline-flex items-center gap-1 bg-surface-container-high text-on-surface px-space-sm py-1 rounded-full font-label-sm text-label-sm font-semibold">
<span class="material-symbols-outlined text-[14px] text-secondary">verified</span>
                      Neighborhood Hero
                    </span>
</td>
</tr>
</tbody>
</table>
</div>
<!-- Bottom bar of leaderboard -->
<div class="mt-space-md pt-space-md flex flex-col sm:flex-row sm:items-center justify-between gap-space-sm">
<span class="font-body-sm text-body-sm text-on-surface-variant">Want to share gifts anonymously or publicly? You can toggle this setting in your profile.</span>
<a class="font-label-lg text-label-lg text-primary hover:underline flex items-center gap-1" href="#">
<span>View full all-time roll (Top 100)</span>
<span class="material-symbols-outlined text-[16px]">chevron_right</span>
</a>
</div>
</div>
</section>
<!-- Section 5: How Does Hiba Stay Free? (Voluntary Financial Ledger) -->
<section class="mt-space-xl">
<div class="bg-surface-container-lowest rounded-xl p-space-xl shadow-sm">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-xl">
<div class="lg:col-span-6 flex flex-col justify-between">
<div>
<div class="inline-flex items-center gap-space-xs text-primary font-label-md text-label-md font-semibold uppercase">
<span class="material-symbols-outlined text-[18px]">account_balance</span>
<span>Financial Transparency · আর্থিক স্বচ্ছতা</span>
</div>
<h2 class="font-headline-lg text-headline-lg text-on-surface mt-space-xs">
                  How Does Hiba Stay 100% Free?
                </h2>
<p class="font-title-sm text-title-sm text-primary font-medium mt-1">
                  কোনো ফি নেই, বিজ্ঞাপন নেই — তাহলে প্ল্যাটফর্ম চলে কীভাবে?
                </p>
<p class="font-body-md text-body-md text-on-surface-variant mt-space-md leading-relaxed">
                  Hiba operates under a strict non-profit civic charter. We refuse commercial advertising, never sell your browsing or location data, and enforce zero commission on shared gifts. The infrastructure is sustained entirely through modest, voluntary neighborhood contributions.
                </p>
<div class="mt-space-lg flex flex-col gap-space-sm">
<div class="flex items-start gap-space-sm">
<span class="material-symbols-outlined text-primary text-[20px] shrink-0 mt-0.5">verified</span>
<div>
<div class="font-title-sm text-title-sm text-on-surface">Audited Public Ledger</div>
<div class="font-body-sm text-body-sm text-on-surface-variant">Every Taka received and every server invoice paid is published openly every 30 days.</div>
</div>
</div>
<div class="flex items-start gap-space-sm">
<span class="material-symbols-outlined text-primary text-[20px] shrink-0 mt-0.5">lock_open</span>
<div>
<div class="font-title-sm text-title-sm text-on-surface">Open-Source Codebase</div>
<div class="font-body-sm text-body-sm text-on-surface-variant">Public repository maintained by volunteer Bangladeshi software engineers.</div>
</div>
</div>
</div>
</div>
<!-- Backer CTA -->
<div class="mt-space-xl pt-space-lg bg-surface-container-low rounded-xl p-space-lg flex flex-col sm:flex-row items-center justify-between gap-space-md">
<div>
<h4 class="font-title-sm text-title-sm text-on-surface">Become a Civic Backer</h4>
<p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">ঐচ্ছিক সার্ভার সহায়তা — ক্ষুদ্র অনুদানে স্বচ্ছ প্ল্যাটফর্ম</p>
</div>
<button class="px-space-lg py-space-sm bg-primary text-on-primary font-label-lg text-label-lg rounded-lg hover:bg-primary-container transition-all shadow-sm flex items-center gap-space-xs shrink-0" type="button">
<span class="material-symbols-outlined text-[18px]">favorite</span>
<span>Support Infrastructure</span>
</button>
</div>
</div>
<!-- Right Column: Operating Costs Breakdown -->
<div class="lg:col-span-6 bg-surface rounded-xl p-space-lg flex flex-col justify-between">
<div>
<div class="flex items-center justify-between pb-space-sm">
<span class="font-title-sm text-title-sm text-on-surface">Current Monthly Running Costs</span>
<span class="font-label-md text-label-md text-primary font-semibold">$500 / month (৳58,500)</span>
</div>
<!-- Financial Cards -->
<div class="flex flex-col gap-space-sm mt-space-sm">
<div class="bg-surface-container-lowest p-space-md rounded-lg flex items-center justify-between">
<div class="flex items-center gap-space-md">
<div class="w-10 h-10 rounded-lg bg-primary/10 text-primary flex items-center justify-center">
<span class="material-symbols-outlined text-[22px]">dns</span>
</div>
<div>
<div class="font-title-sm text-title-sm text-on-surface">Database & Cloud Servers</div>
<div class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">High-availability Singapore node, 99.98% uptime</div>
</div>
</div>
<div class="text-right">
<div class="font-title-sm text-title-sm text-on-surface font-semibold">$320</div>
<div class="font-bilingual-hint text-bilingual-hint text-outline">64.0% of total</div>
</div>
</div>
<div class="bg-surface-container-lowest p-space-md rounded-lg flex items-center justify-between">
<div class="flex items-center gap-space-md">
<div class="w-10 h-10 rounded-lg bg-secondary/10 text-secondary flex items-center justify-center">
<span class="material-symbols-outlined text-[22px]">sms</span>
</div>
<div>
<div class="font-title-sm text-title-sm text-on-surface">Bangladeshi SMS OTP Gateways</div>
<div class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">BTCL/Teletalk licensed OTPs for 6-digit codes</div>
</div>
</div>
<div class="text-right">
<div class="font-title-sm text-title-sm text-on-surface font-semibold">$140</div>
<div class="font-bilingual-hint text-bilingual-hint text-outline">28.0% of total</div>
</div>
</div>
<div class="bg-surface-container-lowest p-space-md rounded-lg flex items-center justify-between">
<div class="flex items-center gap-space-md">
<div class="w-10 h-10 rounded-lg bg-surface-container text-on-surface-variant flex items-center justify-center">
<span class="material-symbols-outlined text-[22px]">cloud_sync</span>
</div>
<div>
<div class="font-title-sm text-title-sm text-on-surface">SSL, Domain & Content CDN</div>
<div class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">Fast image caching & DDoS shielding</div>
</div>
</div>
<div class="text-right">
<div class="font-title-sm text-title-sm text-on-surface font-semibold">$40</div>
<div class="font-bilingual-hint text-bilingual-hint text-outline">8.0% of total</div>
</div>
</div>
</div>
<!-- Monthly Target Progress Bar -->
<div class="mt-space-lg bg-surface-container-lowest p-space-md rounded-lg">
<div class="flex justify-between items-center mb-2">
<span class="font-label-md text-label-md text-on-surface font-semibold">This Month's Funded Status (November 2024)</span>
<span class="font-label-md text-label-md text-primary font-bold">114% Funded ($570 / $500)</span>
</div>
<div class="w-full bg-surface-container h-3.5 rounded-full overflow-hidden">
<div class="bg-primary h-full rounded-full" style="width: 100%"></div>
</div>
<p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant mt-2">
                    Surplus funds ($70) automatically rolled into next month's SMS OTP pool. No founder salaries taken.
                  </p>
</div>
</div>
<div class="mt-space-md pt-space-sm flex items-center justify-between font-label-sm text-label-sm text-on-surface-variant">
<span>Audited by Community Advisory Board</span>
<a class="text-primary hover:underline flex items-center gap-1 font-medium" href="#">
<span>View Monthly Invoices</span>
<span class="material-symbols-outlined text-[14px]">open_in_new</span>
</a>
</div>
</div>
</div>
</div>
</section>
<!-- Section 6: Trust & Security Commitments -->
<section class="mt-space-xl">
<div class="text-center max-w-2xl mx-auto mb-space-lg">
<h2 class="font-headline-md text-headline-md text-on-surface">Civic Dignity, Trust & Safety Protocols</h2>
<p class="font-body-md text-body-md text-on-surface-variant mt-1">Built to foster neighborly affection while preserving physical security and personal privacy.</p>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-space-lg">
<!-- Pillar 1 -->
<div class="bg-surface-container-lowest rounded-xl p-space-xl shadow-sm hover:shadow-md transition-shadow flex flex-col justify-between">
<div>
<div class="w-12 h-12 rounded-xl bg-primary/10 text-primary flex items-center justify-center mb-space-md">
<span class="material-symbols-outlined text-[28px]">wrong_location</span>
</div>
<h3 class="font-title-md text-title-md text-on-surface">Fuzzy Neighborhood Geolocation</h3>
<p class="font-bilingual-hint text-bilingual-hint text-primary font-medium mt-0.5">গোপনীয়তা রক্ষা: কোনো সঠিক বাড়ি নম্বর প্রকাশ নয়</p>
<p class="font-body-md text-body-md text-on-surface-variant mt-space-sm">
                We never store or expose private addresses, apartment numbers, or precision GPS coordinates. Item listings only display neighborhood spheres (e.g., "Banani Block F" or "Chawkbazar").
              </p>
</div>
<div class="mt-space-md pt-space-sm">
<span class="inline-flex items-center gap-1 text-primary font-label-sm text-label-sm font-semibold">
<span class="material-symbols-outlined text-[16px]">check</span>
                Zero PII Data Leaks
              </span>
</div>
</div>
<!-- Pillar 2 -->
<div class="bg-surface-container-lowest rounded-xl p-space-xl shadow-sm hover:shadow-md transition-shadow flex flex-col justify-between">
<div>
<div class="w-12 h-12 rounded-xl bg-secondary-fixed text-on-secondary-fixed flex items-center justify-center mb-space-md">
<span class="material-symbols-outlined text-[28px]">pin</span>
</div>
<h3 class="font-title-md text-title-md text-on-surface">6-Digit Handover Verification</h3>
<p class="font-bilingual-hint text-bilingual-hint text-secondary font-medium mt-0.5">৬-সংখ্যার কোড নিশ্চিতকরণ প্রোটোকল</p>
<p class="font-body-md text-body-md text-on-surface-variant mt-space-sm">
                Items are transferred only after both sides exchange a generated 6-digit confirmation code. This prevents impersonation, curbs hoarders, and guarantees gift handovers remain 100% free.
              </p>
</div>
<div class="mt-space-md pt-space-sm">
<span class="inline-flex items-center gap-1 text-secondary font-label-sm text-label-sm font-semibold">
<span class="material-symbols-outlined text-[16px]">check</span>
                Anti-Reselling Safeguard
              </span>
</div>
</div>
<!-- Pillar 3 -->
<div class="bg-surface-container-lowest rounded-xl p-space-xl shadow-sm hover:shadow-md transition-shadow flex flex-col justify-between">
<div>
<div class="w-12 h-12 rounded-xl bg-surface-container text-on-surface flex items-center justify-center mb-space-md">
<span class="material-symbols-outlined text-[28px]">gavel</span>
</div>
<h3 class="font-title-md text-title-md text-on-surface">Zero-Monetization Civic Pledge</h3>
<p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant font-medium mt-0.5">ব্যবসায়িক মুনাফাহীন নাগরিক অঙ্গীকার</p>
<p class="font-body-md text-body-md text-on-surface-variant mt-space-sm">
                Our legal charter forbids corporate sale, venture-capital buyout, or paid monetization tiers. Hiba is designed to belong permanently to the communities of Bangladesh as shared public commons.
              </p>
</div>
<div class="mt-space-md pt-space-sm">
<span class="inline-flex items-center gap-1 text-on-surface-variant font-label-sm text-label-sm font-semibold">
<span class="material-symbols-outlined text-[16px]">check</span>
                Community Stewarded
              </span>
</div>
</div>
</div>
</section>
<!-- Transparency Download Box -->
<section class="mt-space-xl p-space-lg bg-surface-container-high rounded-xl flex flex-col sm:flex-row items-center justify-between gap-space-md">
<div class="flex items-center gap-space-md">
<div class="w-12 h-12 rounded-lg bg-surface-container-lowest flex items-center justify-center text-primary shrink-0 shadow-sm">
<span class="material-symbols-outlined text-[28px]">data_object</span>
</div>
<div>
<div class="font-title-sm text-title-sm text-on-surface font-semibold">Looking for raw demographic data or academic research?</div>
<div class="font-body-sm text-body-sm text-on-surface-variant">We provide anonymized open datasets for university researchers studying mutual aid and sustainable consumption in Bangladesh.</div>
</div>
</div>
<button class="px-space-md py-space-sm bg-surface-container-lowest text-on-surface hover:bg-surface-bright font-label-md text-label-md rounded-lg shadow-sm transition-all flex items-center gap-space-xs shrink-0" type="button">
<span class="material-symbols-outlined text-[18px] text-primary">terminal</span>
<span>Access Open API & JSON</span>
</button>
</section>
</div>
</div>
</div>
@endsection
