@extends('layouts.app')

@section('title', 'Grade 9-10 NCTB Textbooks · Hiba')

@section('content')
<div class="flex flex-col w-full">
<!-- Interactive View State Controller Logic -->

<!-- Top Hero Notification Ribbon & Breadcrumbs -->
<div class="w-full bg-surface-container-low py-space-sm px-margin border-b border-outline-variant/10">
<div class="max-w-[1280px] mx-auto flex flex-wrap items-center justify-between gap-space-sm">
<nav class="flex items-center gap-space-xs font-body-sm text-body-sm text-on-surface-variant overflow-x-auto whitespace-nowrap py-1">
<a class="hover:text-primary transition-colors flex items-center gap-1" href="#">
<span class="material-symbols-outlined text-[16px]">home</span>
<span>Home</span>
</a>
<span class="text-outline text-xs">/</span>
<a class="hover:text-primary transition-colors" href="#">Browse Items</a>
<span class="text-outline text-xs">/</span>
<a class="hover:text-primary transition-colors" href="#">Books &amp; Study (বই ও শিক্ষা)</a>
<span class="text-outline text-xs">/</span>
<span class="text-on-surface font-medium truncate max-w-xs md:max-w-md">Grade 9-10 NCTB Textbooks &amp; Guidebooks</span>
</nav>
<div class="flex items-center gap-space-sm shrink-0">
<span class="inline-flex items-center gap-1.5 px-space-sm py-0.5 rounded-full bg-surface-container-high font-label-sm text-label-sm text-on-surface">
<span class="w-2 h-2 rounded-full bg-primary-container animate-pulse"></span>
<span>Session: <strong>Handover Node Live</strong></span>
</span>
<span class="hidden sm:inline text-outline-variant">|</span>
<span class="hidden sm:inline font-bilingual-hint text-bilingual-hint text-primary font-medium" id="active-role-indicator">
          Viewing as Donor (Nusrat Jahan)
        </span>
</div>
</div>
</div>
<!-- Primary Stage Container -->
<div class="max-w-[1280px] w-full mx-auto px-margin py-space-lg flex flex-col gap-space-xl">
<!-- Item Header & Civic Trust Metadata -->
<header class="flex flex-col gap-space-md">
<!-- Status Badges Bar -->
<div class="flex flex-wrap items-center gap-space-xs">
<span class="inline-flex items-center gap-1 px-space-md py-1 rounded-full bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm font-semibold tracking-wide shadow-sm">
<span class="material-symbols-outlined text-[16px]">redeem</span>
          100% FREE CIVIC GIFT (মুক্ত উপহার)
        </span>
<span class="inline-flex items-center gap-1.5 px-space-md py-1 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm font-semibold shadow-sm">
<span class="material-symbols-outlined text-[16px] text-secondary">sync</span>
          Status: Handover in Progress (হস্তান্তর প্রক্রিয়াধীন)
        </span>
<span class="inline-flex items-center gap-1 px-space-sm py-1 rounded-full bg-surface-container-high text-on-surface-variant font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[15px] text-primary">verified_user</span>
          HIB-841923
        </span>
<span class="inline-flex items-center gap-1 px-space-sm py-1 rounded-full bg-surface-container-lowest text-outline text-label-sm font-label-sm shadow-sm">
<span class="material-symbols-outlined text-[15px]">shield</span>
          Phone-Number Concealed Protocol
        </span>
</div>
<!-- Listing Title & Action Bar -->
<div class="flex flex-col lg:flex-row lg:items-end justify-between gap-space-lg">
<div class="flex flex-col gap-space-xs max-w-3xl">
<h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight leading-snug">
            Full Set Grade 9-10 NCTB Textbooks &amp; Science Guidebooks
            <span class="block font-headline-md text-headline-md text-primary mt-1 font-semibold">
              নবম-দশম শ্রেণির পাঠ্যবই ও নোট
            </span>
</h1>
<div class="flex flex-wrap items-center gap-y-1 gap-x-space-md font-body-sm text-body-sm text-on-surface-variant mt-space-xs">
<span class="flex items-center gap-1 text-on-surface font-medium">
<span class="material-symbols-outlined text-[18px] text-primary">person_check</span>
              Nusrat Jahan (নুসরাত জাহান)
            </span>
<span class="flex items-center gap-1">
<span class="material-symbols-outlined text-[18px] text-secondary">location_on</span>
              Dhanmondi, Dhaka (ধানমন্ডি) • <strong class="text-on-surface">2.8 km away</strong>
</span>
<span class="flex items-center gap-1">
<span class="material-symbols-outlined text-[18px] text-outline">schedule</span>
              5 hrs ago
            </span>
<span class="flex items-center gap-1">
<span class="material-symbols-outlined text-[18px] text-outline">visibility</span>
              24 views
            </span>
<span class="flex items-center gap-1 font-semibold text-primary">
<span class="material-symbols-outlined text-[18px]">volunteer_activism</span>
              4 neighbors requested
            </span>
</div>
</div>
<!-- Social Share & Privacy Friendly Actions -->
<div class="flex items-center gap-space-xs self-start lg:self-end bg-surface-container-lowest p-1.5 rounded-xl shadow-sm">
<button class="p-2 rounded-lg hover:bg-surface-container-high text-on-surface-variant hover:text-primary transition-all flex items-center justify-center" title="Share on WhatsApp" type="button">
<span class="material-symbols-outlined text-[20px]">chat</span>
</button>
<button class="p-2 rounded-lg hover:bg-surface-container-high text-on-surface-variant hover:text-primary transition-all flex items-center justify-center" title="Share to Facebook Neighborhood Group" type="button">
<span class="material-symbols-outlined text-[20px]">share</span>
</button>
<button class="inline-flex items-center gap-1.5 px-space-md py-1.5 rounded-lg bg-surface-container-low hover:bg-surface-container text-on-surface font-label-md text-label-md transition-colors" onclick="navigator.clipboard.writeText(window.location.href); alert('Sanitized Link copied to clipboard. No personal information included.');" type="button">
<span class="material-symbols-outlined text-[18px]">link</span>
<span>Copy Clean Link</span>
</button>
@auth
<form method="POST" action="{{ route(\App\Models\SavedGift::where('listing_id', $listing->id)->where('user_id', auth()->id())->exists() ? 'saved.destroy' : 'saved.store', $listing) }}">
    @csrf
    @if(\App\Models\SavedGift::where('listing_id', $listing->id)->where('user_id', auth()->id())->exists()) @method('DELETE') @endif
    <button class="p-2 rounded-lg hover:bg-surface-container-high text-on-surface-variant hover:text-tertiary transition-all flex items-center justify-center" title="Bookmark Gift" type="submit">
        <span class="material-symbols-outlined text-[20px]">{{ \App\Models\SavedGift::where('listing_id', $listing->id)->where('user_id', auth()->id())->exists() ? 'favorite' : 'favorite_border' }}</span>
    </button>
</form>
@else
<a class="p-2 rounded-lg hover:bg-surface-container-high text-on-surface-variant hover:text-tertiary transition-all flex items-center justify-center" title="Bookmark Gift" href="{{ route('login') }}">
    <span class="material-symbols-outlined text-[20px]">favorite_border</span>
</a>
@endauth
</div>
</div>
</header>
<!-- Main Asymmetric 2-Column Transactional Grid -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter items-start">
<!-- LEFT COLUMN: Item Context, Verification Story, and Safety Standards (7 Cols) -->
<section class="lg:col-span-7 flex flex-col gap-space-xl">
<!-- Image Gallery Showcase -->
<div class="flex flex-col gap-space-sm bg-surface-container-lowest p-space-md rounded-2xl shadow-sm">
<div class="relative w-full aspect-[4/3] rounded-xl overflow-hidden bg-surface-container">
<img alt="A clean, flat-lay arrangement of Bangladesh NCTB secondary school textbooks for Grade 9 and 10, including Physics, Chemistry, Higher Mathematics, and Bengali literature books with " class="w-full h-full object-cover" data-alt="A clean, flat-lay arrangement of Bangladesh NCTB secondary school textbooks for Grade 9 and 10, including Physics, Chemistry, Higher Mathematics, and Bengali literature books with colorful illustrated covers, accompanied by an open geometric compass set and two tidy spiral notebooks. Natural morning sunlight illuminates the scene on a warm wooden desk, warm emerald and honey amber highlights, candid documentary style, crisp and dignified." src="/images/dd974edb5cec.jpg"/>
<div class="absolute top-space-sm left-space-sm">
<span class="px-space-md py-1 rounded-full bg-primary-container/95 text-on-primary backdrop-blur-md font-label-sm text-label-sm font-semibold flex items-center gap-1 shadow-md">
<span class="material-symbols-outlined text-[14px]">auto_stories</span>
                Complete Curriculum Kit (সম্পূর্ণ সেট)
              </span>
</div>
<div class="absolute bottom-space-sm right-space-sm bg-inverse-surface/85 backdrop-blur-sm text-inverse-on-surface px-space-sm py-0.5 rounded-md font-label-sm text-label-sm">
              1 of 4 Photos
            </div>
</div>
<!-- Thumbnail Row -->
<div class="grid grid-cols-4 gap-space-sm">
<div class="relative aspect-[4/3] rounded-lg overflow-hidden bg-surface-container ring-2 ring-primary cursor-pointer">
<img alt="Close-up detail of crisp paper pages of a science textbook with immaculate binding, NCTB logo visible, no markings or pen scribbles, bright natural indoor daylight." class="w-full h-full object-cover" data-alt="Close-up detail of crisp paper pages of a science textbook with immaculate binding, NCTB logo visible, no markings or pen scribbles, bright natural indoor daylight." src="/images/5c6e474d17a2.jpg"/>
</div>
<div class="relative aspect-[4/3] rounded-lg overflow-hidden bg-surface-container opacity-80 hover:opacity-100 transition-opacity cursor-pointer">
<img alt="Secondary school Higher Mathematics and Biology guidebooks stacked neatly showing uncreased spine corners and clean edges, warm sunlight." class="w-full h-full object-cover" data-alt="Secondary school Higher Mathematics and Biology guidebooks stacked neatly showing uncreased spine corners and clean edges, warm sunlight." src="/images/d216878d40db.jpg"/>
</div>
<div class="relative aspect-[4/3] rounded-lg overflow-hidden bg-surface-container opacity-80 hover:opacity-100 transition-opacity cursor-pointer">
<img alt="Included supplementary items: stainless steel math geometry box with protractor, ruler, and two unused ruled lecture notebooks." class="w-full h-full object-cover" data-alt="Included supplementary items: stainless steel math geometry box with protractor, ruler, and two unused ruled lecture notebooks." src="/images/96e3dca26625.jpg"/>
</div>
<div class="relative aspect-[4/3] rounded-lg overflow-hidden bg-surface-container opacity-80 hover:opacity-100 transition-opacity cursor-pointer">
<img alt="Donor packaging: books carefully wrapped in an eco-friendly beige cotton tote bag with a handwritten motivational blessing note in Bengali on top." class="w-full h-full object-cover" data-alt="Donor packaging: books carefully wrapped in an eco-friendly beige cotton tote bag with a handwritten motivational blessing note in Bengali on top." src="/images/3f7b628903d6.jpg"/>
</div>
</div>
</div>
<!-- Condition & Specifications Card -->
<div class="bg-surface-container-lowest p-space-lg rounded-2xl shadow-sm flex flex-col gap-space-md">
<div class="flex items-center justify-between border-b border-surface-container pb-space-sm">
<h2 class="font-title-md text-title-md text-on-surface flex items-center gap-space-xs">
<span class="material-symbols-outlined text-primary">fact_check</span>
              Item Specifics &amp; Condition Details
            </h2>
<span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant font-medium">
              পণ্যের বিস্তারিত ও অবস্থা
            </span>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
<div class="flex items-start gap-space-sm p-space-sm rounded-xl bg-surface-container-low">
<div class="w-10 h-10 rounded-lg bg-primary-fixed flex items-center justify-center shrink-0 text-primary">
<span class="material-symbols-outlined text-[22px]">verified</span>
</div>
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-on-surface-variant">Condition Grade</span>
<span class="font-title-sm text-title-sm text-on-surface font-semibold">Like-New (খুবই ভালো)</span>
<span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">No torn pages, unmarked text</span>
</div>
</div>
<div class="flex items-start gap-space-sm p-space-sm rounded-xl bg-surface-container-low">
<div class="w-10 h-10 rounded-lg bg-surface-container-high flex items-center justify-center shrink-0 text-on-surface">
<span class="material-symbols-outlined text-[22px]">translate</span>
</div>
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-on-surface-variant">Medium / Version</span>
<span class="font-title-sm text-title-sm text-on-surface font-semibold">Bangla Version (বাংলা)</span>
<span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">Standard NCTB Curriculum</span>
</div>
</div>
<div class="flex items-start gap-space-sm p-space-sm rounded-xl bg-surface-container-low">
<div class="w-10 h-10 rounded-lg bg-secondary-fixed flex items-center justify-center shrink-0 text-secondary">
<span class="material-symbols-outlined text-[22px]">inventory_2</span>
</div>
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-on-surface-variant">Quantity &amp; Set</span>
<span class="font-title-sm text-title-sm text-on-surface font-semibold">8 Books + 2 Notebooks</span>
<span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">Includes Geometry Set</span>
</div>
</div>
<div class="flex items-start gap-space-sm p-space-sm rounded-xl bg-surface-container-low">
<div class="w-10 h-10 rounded-lg bg-tertiary-fixed flex items-center justify-center shrink-0 text-tertiary">
<span class="material-symbols-outlined text-[22px]">school</span>
</div>
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-on-surface-variant">Intended Beneficiary</span>
<span class="font-title-sm text-title-sm text-on-surface font-semibold">SSC 2025/2026 Student</span>
<span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">Secondary school science cohort</span>
</div>
</div>
</div>
</div>
<!-- Donor Story & Communal Context -->
<div class="bg-surface-container-lowest p-space-lg rounded-2xl shadow-sm flex flex-col gap-space-md">
<div class="flex items-center gap-space-sm">
<div class="w-12 h-12 rounded-full bg-primary-fixed flex items-center justify-center text-primary font-headline-sm font-semibold">
              NJ
            </div>
<div class="flex flex-col">
<div class="flex items-center gap-space-xs">
<h3 class="font-title-md text-title-md text-on-surface">Nusrat Jahan’s Gift Note</h3>
<span class="px-space-xs py-0.5 rounded bg-primary-fixed text-on-primary-fixed font-label-sm text-[10px] font-semibold">
                  Donor
                </span>
</div>
<p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">
                দাতার ব্যক্তিগত শুভেচ্ছা বার্তা ও পটভূমি
              </p>
</div>
</div>
<blockquote class="bg-surface-container-low p-space-md rounded-xl font-body-md text-body-md text-on-surface leading-relaxed italic border-l-4 border-primary">
            “My daughter finished her SSC examinations this summer with GPA 5.0 in the science group. We preserved every single book carefully so another passionate student could use them without spending hard-earned family money on new prints. All pages are clean and binding is sturdy. I hope whoever receives these finds joy in learning and excels in their board exams. Best prayers (দোয়া) for your journey!”
          </blockquote>
<div class="flex items-center justify-between text-on-surface-variant font-label-sm text-label-sm pt-space-xs">
<span class="flex items-center gap-1">
<span class="material-symbols-outlined text-[16px] text-primary">volunteer_activism</span>
              Gifted without monetary exchange or expectation
            </span>
<span class="text-outline">Dhanmondi Ward 15</span>
</div>
</div>
<!-- Public Pickup & Safe Zone Recommendation Map Visualizer -->
<div class="bg-surface-container-lowest p-space-lg rounded-2xl shadow-sm flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<div class="flex flex-col">
<h3 class="font-title-md text-title-md text-on-surface flex items-center gap-space-xs">
<span class="material-symbols-outlined text-secondary">share_location</span>
                Recommended Public Handover Hubs
              </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
                Safe neutral public zones. Neither party is asked to visit private residences.
              </p>
</div>
<span class="px-space-sm py-1 rounded-full bg-surface-container font-label-sm text-label-sm text-on-surface">
              Safe Zone Protocol
            </span>
</div>
<!-- Location Map Visual -->
<div class="w-full h-52 bg-surface-container rounded-xl relative overflow-hidden bg-cover bg-center flex items-end p-space-md" data-location="Rabindra Sarobar, Dhanmondi 8/A, Dhaka" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuC3jBzM9edNRj1XeREpZH-MetXnR5BBCqZ--tdEIA7J-5W_hfzrvn5HHDvpS2Pl5xPRAo5Dq3cBBdzF7GsZy8YdDi289dNm1JPqJM44AbMlCYzPsNH2nvHTfz1nc7Km4_WFe0E4PBzgpWcdnX564FcK5D5_mlHW7ggpJu1DkWbfGczZ_aVMpg7wTao4hnwgRkynbd3NQXUU_zdJLQsctG1ebsTXL5SQmmuv3wc6k46_')">
<div class="bg-surface/95 backdrop-blur-md p-space-sm rounded-lg shadow-md max-w-sm flex items-center gap-space-sm">
<span class="material-symbols-outlined text-primary text-[24px]">pin_drop</span>
<div class="flex flex-col">
<span class="font-label-lg text-label-lg text-on-surface">Selected: Rabindra Sarobar Pavilion Gate</span>
<span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">Dhanmondi Lake Walkway • Open, well-lit public spot</span>
</div>
</div>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-space-sm">
<div class="p-space-sm rounded-lg bg-surface-container-low flex items-start gap-space-xs">
<span class="material-symbols-outlined text-primary text-[18px] shrink-0 mt-0.5">check_circle</span>
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface font-semibold">Option A: Dhanmondi 27 Hub</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">In front of Bengal Shilpalay (5 mins from coaching strip)</span>
</div>
</div>
<div class="p-space-sm rounded-lg bg-surface-container-low flex items-start gap-space-xs">
<span class="material-symbols-outlined text-primary text-[18px] shrink-0 mt-0.5">check_circle</span>
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface font-semibold">Option B: Dhanmondi Lake 8/A</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Next to pedestrian crossing • Active security booth</span>
</div>
</div>
</div>
</div>
<!-- Non-Commercial Civic Guarantee Banner -->
<div class="p-space-md rounded-2xl bg-surface-container-high/60 flex items-start gap-space-md">
<div class="w-10 h-10 rounded-full bg-secondary text-on-secondary flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[20px]">policy</span>
</div>
<div class="flex flex-col gap-1">
<h4 class="font-title-sm text-title-sm text-on-surface">
              Civic Non-Commercial Pledge • বাণিজ্যিকীকরণ নিষিদ্ধ
            </h4>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
              Items on Hiba are mutual aid offerings, not commercial commodities. Reselling this gifted set online or in paper markets is strictly prohibited and leads to irrevocable account suspension. Respect the trust of your neighbor.
            </p>
<div class="flex items-center gap-space-md mt-space-xs font-label-sm text-label-sm">
<a class="text-primary hover:underline flex items-center gap-0.5" href="#">
                Read Peer Charter <span class="material-symbols-outlined text-[14px]">arrow_forward</span>
</a>
<a href="{{ route('safety.report', ['target' => 'listing', 'listing' => $listing->id]) }}"
   class="text-outline hover:text-error transition-colors flex items-center gap-0.5">
<span class="material-symbols-outlined text-[14px]">flag</span>
                Report Suspicious Request
              </a>
</div>
</div>
</div>
</section>
<!-- RIGHT COLUMN: Interactive 6-Digit Handover Engine & Coordinator Drawer (5 Cols) -->
<section class="lg:col-span-5 flex flex-col gap-space-lg lg:sticky lg:top-24">
<!-- Interactive Handover Verification Box -->
<div class="bg-surface-container-lowest rounded-2xl shadow-xl p-space-lg flex flex-col gap-space-md relative overflow-hidden">
<!-- Background Subtle Gradient Accent -->
<div class="absolute -top-12 -right-12 w-48 h-48 bg-primary/5 rounded-full blur-2xl pointer-events-none"></div>
<!-- Step Progression Header -->
<div class="flex items-center justify-between border-b border-surface-container pb-space-sm">
<div class="flex items-center gap-space-xs">
<span class="w-7 h-7 rounded-full bg-primary-container text-on-primary font-label-md text-label-md flex items-center justify-center font-bold">
                3
              </span>
<span class="font-label-lg text-label-lg text-on-surface">Step 3 of 4: Physical Handover</span>
</div>
<span class="font-label-sm text-label-sm text-primary font-semibold">Active Window (36h)</span>
</div>
<!-- Participant Mutual Identity Card -->
<div class="flex items-center justify-between p-space-sm rounded-xl bg-surface-container-low">
<div class="flex items-center gap-space-xs">
<div class="w-10 h-10 rounded-full bg-primary text-on-primary flex items-center justify-center font-semibold text-body-sm shadow-sm">
                NJ
              </div>
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-on-surface-variant">Giver / দাতা</span>
<span class="font-title-sm text-title-sm text-on-surface font-semibold leading-tight">Nusrat Jahan</span>
<span class="font-bilingual-hint text-bilingual-hint text-primary font-medium">19 Gifts Shared</span>
</div>
</div>
<div class="flex items-center text-outline-variant">
<span class="material-symbols-outlined text-[20px]">swap_horiz</span>
</div>
<div class="flex items-center gap-space-xs text-right">
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-on-surface-variant">Recipient / গ্রহীতা</span>
<span class="font-title-sm text-title-sm text-on-surface font-semibold leading-tight">Fahim Ahmed</span>
<span class="font-bilingual-hint text-bilingual-hint text-secondary font-medium">SSC Aspirant</span>
</div>
<div class="w-10 h-10 rounded-full bg-secondary text-on-secondary flex items-center justify-center font-semibold text-body-sm shadow-sm">
                FA
              </div>
</div>
</div>
<!-- Role Switcher Segmented Control (Interactive Simulator) -->
<div class="flex flex-col gap-1.5">
<label class="font-label-sm text-label-sm text-on-surface-variant flex items-center justify-between">
<span>Interactive Verification Simulator</span>
<span class="text-outline text-xs">Switch actor viewpoint:</span>
</label>
<div class="grid grid-cols-2 p-1 rounded-xl bg-surface-container-high gap-1">
<button class="py-1.5 px-space-sm rounded-lg font-label-md text-label-md bg-primary-container text-on-primary transition-all shadow-sm" id="role-tab-donor" onclick="switchRoleView('donor')" type="button">
                Donor View (Show Code)
              </button>
<button class="py-1.5 px-space-sm rounded-lg font-label-md text-label-md bg-transparent text-on-surface-variant transition-all hover:text-on-surface" id="role-tab-recipient" onclick="switchRoleView('recipient')" type="button">
                Recipient View (Enter Code)
              </button>
</div>
</div>
{{-- Dignified request CTA — the only path that actually files a request.
     Own gift → manage link, already requested → status, otherwise the modal. --}}
@php
    $viewer = auth()->user();
    $isOwner = $viewer && $listing->user_id === $viewer->id;
    $myRequest = $viewer ? \App\Models\Request::where('listing_id', $listing->id)->where('requester_id', $viewer->id)->first() : null;
    $isSaved = $viewer ? \App\Models\SavedGift::where('listing_id', $listing->id)->where('user_id', $viewer->id)->exists() : false;
    $requestCount = \App\Models\Request::where('listing_id', $listing->id)->whereIn('status', ['pending', 'approved'])->count();
@endphp
<div class="flex flex-col gap-space-sm p-space-md rounded-xl bg-surface-container-low">
    <div class="flex items-center justify-between gap-2 flex-wrap">
        <p class="font-label-md text-label-md text-on-surface font-semibold flex items-center gap-1.5">
            <span class="material-symbols-outlined text-[18px] text-primary">volunteer_activism</span>
            {{ $requestCount }} neighbors requested
        </p>
        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm">
            <span class="material-symbols-outlined text-[13px]">lock</span> ৬-ডিজিট OTP হস্তান্তর
        </span>
    </div>

    @if($isOwner)
        <a href="{{ route('requests.index') }}"
           class="w-full inline-flex items-center justify-center gap-2 px-space-md py-space-sm rounded-lg bg-primary text-on-primary font-label-lg text-label-lg">
            <span class="material-symbols-outlined text-[18px]">inbox</span> এই উপহারের আবেদনসমূহ দেখুন
        </a>
    @elseif($myRequest)
        <a href="{{ route('requests.index') }}"
           class="w-full inline-flex items-center justify-center gap-2 px-space-md py-space-sm rounded-lg bg-surface-container-high text-on-surface font-label-lg text-label-lg">
            <span class="material-symbols-outlined text-[18px]">hourglass_top</span>
            আপনার আবেদন {{ $myRequest->status === 'approved' ? 'অনুমোদিত — হস্তান্তর নির্ধারিত' : ucfirst($myRequest->status) }}
        </a>
    @elseif($listing->isAvailable())
        <button type="button"
                onclick="openRequestModal({{ $listing->id }}, @js($listing->title), @js($listing->giver?->name ?? 'প্রতিবেশী'), @js($listing->area))"
                class="w-full inline-flex items-center justify-center gap-2 px-space-md py-space-sm rounded-lg bg-primary-container text-on-primary font-label-lg text-label-lg font-semibold hover:bg-primary transition-all shadow-md">
            <span class="material-symbols-outlined text-[18px]">handshake</span>
            মর্যাদাপূর্ণ আবেদন করুন (Request this gift)
        </button>
    @else
        <p class="w-full text-center px-space-md py-space-sm rounded-lg bg-surface-container-high text-on-surface-variant font-label-lg text-label-lg">
            এই উপহারটি ইতিমধ্যে অন্য একজন প্রতিবেশী গ্রহণ করেছেন
        </p>
    @endif

    @auth
        <form method="POST" action="{{ route($isSaved ? 'saved.destroy' : 'saved.store', $listing) }}" class="w-full">
            @csrf
            @if($isSaved) @method('DELETE') @endif
            <button type="submit" class="w-full inline-flex items-center justify-center gap-1.5 px-space-sm py-2 rounded-lg bg-surface-container-lowest text-primary font-label-md text-label-md shadow-sm">
                <span class="material-symbols-outlined text-[16px]">{{ $isSaved ? 'bookmark' : 'bookmark_border' }}</span>
                {{ $isSaved ? 'সংরক্ষিত তালিকা থেকে সরান' : 'সংরক্ষিত উপহারে যোগ করুন' }}
            </button>
        </form>
    @endauth
</div>

<!-- VIEW A: DONOR PERSPECTIVE (Displays the 6-Digit Cryptographic OTP) -->
<div class="flex flex-col gap-space-md transition-all duration-300" id="donor-otp-panel">
<div class="flex flex-col items-center text-center p-space-md rounded-xl bg-surface-container-low gap-space-sm">
<div class="flex items-center gap-1.5 text-primary font-label-sm text-label-sm font-semibold">
<span class="material-symbols-outlined text-[16px]">lock</span>
                Handover Verification Code (ওটিপি কোড)
              </div>
<!-- 6 Digits Display Grid -->
<div class="flex items-center justify-center gap-space-xs py-space-xs">
<span class="w-11 h-14 rounded-xl bg-surface-container-lowest shadow-md flex items-center justify-center font-headline-md text-headline-md text-primary font-mono font-bold tracking-wider">7</span>
<span class="w-11 h-14 rounded-xl bg-surface-container-lowest shadow-md flex items-center justify-center font-headline-md text-headline-md text-primary font-mono font-bold tracking-wider">4</span>
<span class="w-11 h-14 rounded-xl bg-surface-container-lowest shadow-md flex items-center justify-center font-headline-md text-headline-md text-primary font-mono font-bold tracking-wider">2</span>
<span class="w-2 text-outline-variant font-bold text-center">-</span>
<span class="w-11 h-14 rounded-xl bg-surface-container-lowest shadow-md flex items-center justify-center font-headline-md text-headline-md text-primary font-mono font-bold tracking-wider">9</span>
<span class="w-11 h-14 rounded-xl bg-surface-container-lowest shadow-md flex items-center justify-center font-headline-md text-headline-md text-primary font-mono font-bold tracking-wider">1</span>
<span class="w-11 h-14 rounded-xl bg-surface-container-lowest shadow-md flex items-center justify-center font-headline-md text-headline-md text-primary font-mono font-bold tracking-wider">0</span>
</div>
<div class="flex items-center gap-space-sm mt-1">
<button class="px-space-md py-1.5 rounded-lg bg-surface-container-lowest hover:bg-surface-container text-on-surface font-label-md text-label-md shadow-sm transition-colors flex items-center gap-1" id="copy-otp-btn" onclick="copyOtpCode()" type="button">
<span class="material-symbols-outlined text-[16px]">content_copy</span>
                  Copy Code
                </button>
<span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">
                  Never shares your phone number
                </span>
</div>
</div>
<div class="p-space-sm rounded-lg bg-primary-fixed/30 flex items-start gap-space-xs text-on-primary-fixed-variant">
<span class="material-symbols-outlined text-[18px] shrink-0 mt-0.5">info</span>
<p class="font-body-sm text-body-sm leading-snug">
<strong>Donor Instruction:</strong> Meet Fahim at the agreed public location. Once the books are handed over, ask Fahim to input or speak this 6-digit code to conclude the transfer on the community ledger.
              </p>
</div>
</div>
<!-- VIEW B: RECIPIENT PERSPECTIVE (Input Box to Submit the OTP) -->
<div class="hidden flex flex-col gap-space-md transition-all duration-300" id="recipient-otp-panel">
<div class="flex flex-col gap-space-sm p-space-md rounded-xl bg-surface-container-low">
<label class="font-label-md text-label-md text-on-surface font-semibold flex items-center justify-between" for="input-otp">
<span>Enter 6-Digit Code from Nusrat</span>
<span class="font-bilingual-hint text-bilingual-hint text-primary font-normal">কোডটি এখানে লিখুন</span>
</label>
<div class="flex items-center gap-space-xs">
<input class="w-full h-12 bg-surface-container-lowest rounded-lg px-space-md font-headline-sm text-headline-sm text-primary tracking-widest text-center focus:outline-none shadow-sm font-mono" id="input-otp" maxlength="6" placeholder="e.g. 742910" type="text" value="742910"/>
</div>
<p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant text-center">
                Check the 6 numbers shown on Nusrat’s phone screen when you meet.
              </p>
</div>
<button class="w-full py-space-sm px-space-md rounded-lg bg-primary-container text-on-primary font-label-lg text-label-lg font-semibold hover:bg-primary transition-all shadow-md flex items-center justify-center gap-space-xs" onclick="triggerHandoverSuccess()" type="button">
<span class="material-symbols-outlined text-[20px]">check_circle</span>
<span>Confirm Physical Handover (হস্তান্তর নিশ্চিত করুন)</span>
</button>
</div>
<!-- Alternate Zero-Margin Civic Courier Dispatch Option -->
<div class="p-space-sm rounded-xl bg-surface-container-low flex flex-col gap-space-xs">
<div class="flex items-center justify-between">
<div class="flex items-center gap-1.5 font-label-md text-label-md text-on-surface font-semibold">
<span class="material-symbols-outlined text-[18px] text-secondary">local_shipping</span>
<span>Alternative: Civic Parcel Dispatch</span>
</div>
<span class="px-space-xs py-0.5 rounded bg-secondary-fixed text-on-secondary-fixed font-label-sm text-[10px] font-bold">
                PAPERFLY PARTNER
              </span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Unable to walk to Dhanmondi Lake? Zero-margin community runner available.
            </p>
<div class="flex items-center justify-between font-label-sm text-label-sm pt-1">
<span class="text-on-surface font-mono">Waybill: #HB-POST-552</span>
<span class="text-primary font-medium flex items-center gap-1">
<span class="w-1.5 h-1.5 rounded-full bg-primary"></span>
                Rider Standby (৳45 subsidized)
              </span>
</div>
</div>
<!-- Gratitude Wall Teaser Post Handover -->
<div class="border-t border-surface-container pt-space-sm flex items-start gap-space-xs text-on-surface-variant">
<span class="material-symbols-outlined text-[18px] text-secondary shrink-0 mt-0.5">favorite</span>
<p class="font-body-sm text-body-sm">
              Upon successful PIN confirmation, both neighbors will be prompted to exchange a civic dua on Hiba’s open Gratitude Wall.
            </p>
</div>
</div>
<!-- Dignified In-App Coordinator Chat Drawer -->
<div class="bg-surface-container-lowest rounded-2xl shadow-sm p-space-md flex flex-col gap-space-sm">
<div class="flex items-center justify-between border-b border-surface-container pb-space-xs">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-primary text-[20px]">forum</span>
<h3 class="font-title-sm text-title-sm text-on-surface font-semibold">
                Handover Coordination (সমন্বয় বার্তা)
              </h3>
</div>
<span class="inline-flex items-center gap-1 px-space-xs py-0.5 rounded bg-surface-container text-on-surface font-label-sm text-[10px]">
              Encrypted In-App
            </span>
</div>
<!-- Message Thread List -->
<div class="flex flex-col gap-space-sm max-h-56 overflow-y-auto pr-1 py-1">
<!-- Recipient Message -->
<div class="flex flex-col items-start gap-1 max-w-[85%]">
<div class="bg-surface-container-low p-space-sm rounded-2xl rounded-tl-none font-body-sm text-body-sm text-on-surface leading-snug">
                Salam Aapa! Thank you so much for selecting my request. I will be near Dhanmondi 27 around 4:30 PM right after my coaching class at UCC.
              </div>
<span class="font-label-sm text-[10px] text-outline ml-2">Fahim • 2:15 PM</span>
</div>
<!-- Donor Message -->
<div class="flex flex-col items-end gap-1 max-w-[85%] self-end">
<div class="bg-primary text-on-primary p-space-sm rounded-2xl rounded-tr-none font-body-sm text-body-sm leading-snug">
                Wa Alaikum Assalam Fahim, that works wonderfully. I have packed all 8 books and notes in a beige tote bag. I will stand near the Bengal Shilpalay gate at 4:30 PM.
              </div>
<span class="font-label-sm text-[10px] text-outline mr-2">Nusrat (You) • 2:22 PM</span>
</div>
<!-- Recipient Confirmation -->
<div class="flex flex-col items-start gap-1 max-w-[85%]">
<div class="bg-surface-container-low p-space-sm rounded-2xl rounded-tl-none font-body-sm text-body-sm text-on-surface leading-snug">
                Perfect Aapa. I will wear a navy blue backpack. Looking forward to meeting and reciting the 6-digit PIN.
              </div>
<span class="font-label-sm text-[10px] text-outline ml-2">Fahim • 2:25 PM</span>
</div>
</div>
<!-- Chat Input Bar -->
<div class="flex items-center gap-space-xs pt-space-xs border-t border-surface-container">
<input class="flex-1 bg-surface-container-low rounded-lg px-space-sm py-2 font-body-sm text-body-sm text-on-surface placeholder:text-outline focus:outline-none" placeholder="Write a message to Fahim... (বার্তা লিখুন)" type="text"/>
<button class="w-9 h-9 rounded-lg bg-primary-container text-on-primary flex items-center justify-center hover:bg-primary transition-colors shrink-0" type="button">
<span class="material-symbols-outlined text-[18px]">send</span>
</button>
</div>
<p class="font-bilingual-hint text-[11px] text-outline text-center">
            Private phone numbers and bank credentials are automatically filtered for your safety.
          </p>
</div>
<!-- Community Moderation & Safety Prompt -->
<div class="flex items-center justify-between px-space-md py-space-sm rounded-xl bg-surface-container-low">
<div class="flex items-center gap-space-xs text-on-surface-variant font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[16px] text-outline">help_outline</span>
<span>Need a mediator or having trouble reaching Fahim?</span>
</div>
<button class="text-primary hover:underline font-label-sm text-label-sm font-semibold" type="button">
            Contact Steward
          </button>
</div>
</section>
</div>
</div>
<!-- Physical Handover Success Modal Overlay -->
<div class="hidden fixed inset-0 z-50 bg-inverse-surface/60 backdrop-blur-sm items-center justify-center p-margin" id="success-handover-modal">
<div class="bg-surface-container-lowest max-w-lg w-full rounded-3xl p-space-xl shadow-2xl flex flex-col items-center text-center gap-space-md relative overflow-hidden animate-in fade-in duration-200">
<!-- Top Celebration Graphic -->
<div class="w-20 h-20 rounded-full bg-primary-fixed flex items-center justify-center text-primary mb-space-xs">
<span class="material-symbols-outlined text-[40px]">handshake</span>
</div>
<div class="flex flex-col gap-1">
<span class="px-space-md py-0.5 rounded-full bg-primary-fixed font-label-sm text-label-sm text-on-primary-fixed font-bold self-center">
          TRANSACTION VERIFIED • হীবা সম্পন্ন
        </span>
<h3 class="font-headline-md text-headline-md text-on-surface font-semibold mt-2">
          Handover Confirmed!
        </h3>
<p class="font-body-md text-body-md text-on-surface-variant max-w-sm">
          The Grade 9-10 Textbook Set has officially transitioned from <strong>Nusrat Jahan</strong> to <strong>Fahim Ahmed</strong>.
        </p>
</div>
<!-- Dua & Gratitude Input Prompt -->
<div class="w-full bg-surface-container-low p-space-md rounded-2xl flex flex-col gap-space-sm text-left">
<label class="font-label-md text-label-md text-on-surface font-semibold flex items-center justify-between">
<span>Leave a Thank-You Dua for Nusrat</span>
<span class="text-secondary font-medium">Community Wall</span>
</label>
<textarea class="w-full bg-surface-container-lowest p-space-sm rounded-xl font-body-sm text-body-sm text-on-surface placeholder:text-outline focus:outline-none" placeholder="Write your prayers or appreciation... (e.g. আল্লাহ আপার পরিবারকে বরকত দিন, বইগুলো পেয়ে আমার পড়ালেখার অনেক বড় উপকার হলো...)" rows="3"></textarea>
<div class="flex items-center justify-between text-xs text-outline">
<span>Will appear anonymously or with first name</span>
<span>Max 200 chars</span>
</div>
</div>
<!-- Action Buttons -->
<div class="flex flex-col sm:flex-row gap-space-sm w-full">
<button class="flex-1 py-space-sm px-space-md rounded-xl bg-primary-container text-on-primary font-label-lg text-label-lg font-semibold hover:bg-primary transition-all shadow-md flex items-center justify-center gap-1" onclick="closeSuccessModal(); alert('Your dua has been posted to the Gratitude Wall!');" type="button">
<span class="material-symbols-outlined text-[18px]">favorite</span>
          Publish to Gratitude Wall
        </button>
<button class="py-space-sm px-space-md rounded-xl bg-surface-container-high text-on-surface font-label-lg text-label-lg hover:bg-surface-container transition-colors" onclick="closeSuccessModal()" type="button">
          Done
        </button>
</div>
</div>
</div>
</div>
@endsection
