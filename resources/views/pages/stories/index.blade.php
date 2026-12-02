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
<button class="inline-flex items-center gap-space-xs px-space-lg py-space-sm rounded-lg bg-primary-container text-on-primary font-label-lg text-label-lg hover:bg-primary transition-all shadow-md group" id="open-note-modal">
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
<!-- Community Stats Ribbon with Warm Accents -->
<div class="w-full bg-surface-container-lowest rounded-xl shadow-sm p-space-md grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-space-md">
<div class="flex items-center gap-space-md p-space-xs">
<div class="w-12 h-12 rounded-xl bg-primary-fixed/50 flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-primary text-[26px]" style="font-variation-settings: 'FILL' 1;">volunteer_activism</span>
</div>
<div class="flex flex-col min-w-0">
<div class="flex items-baseline gap-space-xs">
<span class="font-headline-sm text-headline-sm text-on-surface font-bold">4,912</span>
<span class="font-label-sm text-label-sm text-primary font-semibold">+18 today</span>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant truncate">Thank-You Notes Shared</span>
<span class="font-bilingual-hint text-bilingual-hint text-outline">লিখিত কৃতজ্ঞতাপত্র</span>
</div>
</div>
<div class="flex items-center gap-space-md p-space-xs">
<div class="w-12 h-12 rounded-xl bg-secondary-fixed/60 flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-secondary text-[26px]">celebration</span>
</div>
<div class="flex flex-col min-w-0">
<div class="flex items-baseline gap-space-xs">
<span class="font-headline-sm text-headline-sm text-on-surface font-bold">1,230</span>
<span class="font-label-sm text-label-sm text-secondary font-semibold">New</span>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant truncate">First-Time Givers Celebrated</span>
<span class="font-bilingual-hint text-bilingual-hint text-outline">প্রথমবারের দাতা সদস্য</span>
</div>
</div>
<div class="flex items-center gap-space-md p-space-xs">
<div class="w-12 h-12 rounded-xl bg-surface-container-high flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-primary-container text-[26px]">verified_user</span>
</div>
<div class="flex flex-col min-w-0">
<div class="flex items-baseline gap-space-xs">
<span class="font-headline-sm text-headline-sm text-on-surface font-bold">100%</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">Validated</span>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant truncate">6-Digit OTP Handover</span>
<span class="font-bilingual-hint text-bilingual-hint text-outline">সম্পূর্ণ নিরাপদ হস্তান্তর</span>
</div>
</div>
<div class="flex items-center gap-space-md p-space-xs">
<div class="w-12 h-12 rounded-xl bg-primary/10 flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-primary text-[26px]">currency_exchange</span>
</div>
<div class="flex flex-col min-w-0">
<div class="flex items-baseline gap-space-xs">
<span class="font-headline-sm text-headline-sm text-primary font-bold">0.00 ৳</span>
<span class="font-label-sm text-label-sm text-on-surface-variant font-medium">Free</span>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant truncate">Commercial-Free & Pure Aid</span>
<span class="font-bilingual-hint text-bilingual-hint text-outline">কোনো ফি বা বাণিজ্য নেই</span>
</div>
</div>
</div>
</div>
</section>
<!-- Filter, Search, and Category Bar -->
<section class="w-full bg-surface py-space-sm sticky top-20 z-40 backdrop-blur-md bg-surface/90 border-b border-surface-container-high/60">
<div class="max-w-[1280px] mx-auto px-margin flex flex-col md:flex-row items-center justify-between gap-space-md">
<!-- Horizontal Scrollable Tag Pills -->
<div class="flex items-center gap-space-xs overflow-x-auto w-full md:w-auto py-1 no-scrollbar" id="category-pills">
<button class="filter-btn active-filter px-space-md py-1.5 rounded-full font-label-md text-label-md bg-primary text-on-primary shadow-sm shrink-0 transition-all flex items-center gap-1.5" data-filter="all">
<span class="material-symbols-outlined text-[16px]">stars</span>
<span>All Stories (সকল গল্প)</span>
</button>
<button class="filter-btn px-space-md py-1.5 rounded-full font-label-md text-label-md bg-surface-container-lowest text-on-surface-variant hover:bg-surface-container-high transition-all shrink-0 flex items-center gap-1.5" data-filter="winter">
<span class="material-symbols-outlined text-[16px] text-primary">ac_unit</span>
<span>Winter Warmth (শীতবস্ত্র)</span>
</button>
<button class="filter-btn px-space-md py-1.5 rounded-full font-label-md text-label-md bg-surface-container-lowest text-on-surface-variant hover:bg-surface-container-high transition-all shrink-0 flex items-center gap-1.5" data-filter="education">
<span class="material-symbols-outlined text-[16px] text-primary">menu_book</span>
<span>Education & Books (বই ও শিক্ষা)</span>
</button>
<button class="filter-btn px-space-md py-1.5 rounded-full font-label-md text-label-md bg-surface-container-lowest text-on-surface-variant hover:bg-surface-container-high transition-all shrink-0 flex items-center gap-1.5" data-filter="baby">
<span class="material-symbols-outlined text-[16px] text-primary">child_friendly</span>
<span>Baby & Children (শিশু যত্ন)</span>
</button>
<button class="filter-btn px-space-md py-1.5 rounded-full font-label-md text-label-md bg-surface-container-lowest text-on-surface-variant hover:bg-surface-container-high transition-all shrink-0 flex items-center gap-1.5" data-filter="medical">
<span class="material-symbols-outlined text-[16px] text-primary">accessible</span>
<span>Medical Aid (চিকিৎসা সরঞ্জাম)</span>
</button>
<button class="filter-btn px-space-md py-1.5 rounded-full font-label-md text-label-md bg-surface-container-lowest text-on-surface-variant hover:bg-surface-container-high transition-all shrink-0 flex items-center gap-1.5" data-filter="skills">
<span class="material-symbols-outlined text-[16px] text-primary">workspaces</span>
<span>Skills & Livelihood</span>
</button>
</div>
<!-- Location Search & Quick Dropdown -->
<div class="flex items-center gap-space-sm w-full md:w-auto shrink-0 justify-end">
<div class="relative w-full sm:w-64">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[18px]">location_on</span>
<input class="w-full bg-surface-container-lowest pl-9 pr-3 py-1.5 rounded-full text-body-sm font-body-sm text-on-surface placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary/20 shadow-sm" id="area-search" placeholder="Search area (e.g. Dhanmondi, Sylhet)..." type="text"/>
</div>
<button class="hidden sm:flex items-center gap-1 px-space-md py-1.5 rounded-full bg-surface-container-lowest text-on-surface font-label-sm text-label-sm shadow-sm hover:bg-surface-container-high transition-colors">
<span class="material-symbols-outlined text-[16px] text-primary">tune</span>
<span>Filter</span>
</button>
</div>
</div>
</section>
<!-- Main Content Canvas: Gratitude Wall Masonry + Sidebar Leaderboard -->
<section class="max-w-[1280px] mx-auto px-margin py-space-xl w-full">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter items-start">
<!-- Masonry Story Cards Stream (8 Cols) -->
<div class="lg:col-span-8 flex flex-col gap-space-lg" id="stories-feed">
<!-- Story 1: Winter Warmth (Mirpur Dormitory) -->
<article class="bg-surface-container-lowest rounded-2xl shadow-sm p-space-lg flex flex-col gap-space-md hover:shadow-md transition-shadow relative overflow-hidden group" data-category="winter" data-location="mirpur dhaka">
<div class="absolute top-0 right-0 w-24 h-24 bg-primary-fixed/20 rounded-bl-full -mr-4 -mt-4 pointer-events-none transition-transform group-hover:scale-110"></div>
<!-- Header: Recipient & Giver Connection Meta -->
<div class="flex flex-wrap items-center justify-between gap-space-sm pb-space-xs border-b border-surface-container-high/40">
<div class="flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-full bg-primary-container text-on-primary flex items-center justify-center font-bold text-label-lg shadow-sm">
                SR
              </div>
<div class="flex flex-col">
<div class="flex items-center gap-1.5">
<span class="font-title-sm text-title-sm text-on-surface">Sister Razia Sultana</span>
<span class="bg-surface-container-high text-on-surface-variant font-label-sm text-[10px] px-2 py-0.5 rounded-full">Recipient / গৃহীতা</span>
</div>
<div class="flex items-center gap-1 text-on-surface-variant font-body-sm text-body-sm">
<span>Mirpur-12, Dhaka (মিরপুর)</span>
<span>•</span>
<span>Yesterday at 4:20 PM</span>
</div>
</div>
</div>
<!-- Handover Badge -->
<div class="inline-flex items-center gap-1 bg-surface-container-high text-primary px-space-sm py-1 rounded-full text-label-sm font-label-sm">
<span class="material-symbols-outlined text-[16px] text-primary" style="font-variation-settings: 'FILL' 1;">verified</span>
<span>Code Handover #HB-9140</span>
</div>
</div>
<!-- Item Title & Donor Acknowledgement -->
<div class="flex items-center justify-between flex-wrap gap-2">
<h3 class="font-headline-sm text-headline-sm text-on-surface font-semibold">
              Warm blankets for our girls' orphanage dormitory
            </h3>
<div class="inline-flex items-center gap-1.5 bg-secondary-fixed/30 text-on-secondary-fixed px-3 py-1 rounded-full font-label-sm">
<span class="material-symbols-outlined text-[15px] text-secondary">handshake</span>
<span>Gifted by <strong>Tanvir R. & Family</strong></span>
</div>
</div>
<!-- Heartfelt Bilingual Quote Block -->
<blockquote class="bg-surface-container-low p-space-md rounded-xl text-on-surface flex flex-col gap-2 relative">
<span class="material-symbols-outlined text-outline-variant text-[28px] absolute right-3 bottom-2 opacity-30 select-none">format_quote</span>
<p class="font-body-md text-body-md italic text-on-surface">
              "The winter breeze in Mirpur has been harsh for our dormitory girls. Brother Tanvir personally brought six pristine, freshly dry-cleaned heavy quilts with zero hesitation. When we tried to offer travel cost, he gently refused and said, 'This is our collective family duty.' May Allah bestow immense barakah upon his home."
            </p>
<p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">
              "কনকনে শীতে আমাদের মাদ্রাসার ছোট বাচ্চা মেয়েগুলোর খুব কষ্ট হচ্ছিল। ভাইয়া নিজে এসে এত যত্ন করে কম্বলগুলো পৌঁছে দিয়েছেন। আল্লাহ তাদের উত্তম প্রতিদান দিন।"
            </p>
</blockquote>
<!-- Rich Visual Proof Photo -->
<div class="relative w-full h-64 rounded-xl overflow-hidden shadow-inner group/img">
<img alt="A warm, candid photo of six neatly wrapped, colorful cozy winter blankets stacked cleanly inside a bright, clean room with soft natural sunlight streaming through a window. Natural" class="w-full h-full object-cover transition-transform duration-500 group-hover/img:scale-105" data-alt="A warm, candid photo of six neatly wrapped, colorful cozy winter blankets stacked cleanly inside a bright, clean room with soft natural sunlight streaming through a window. Natural documentary style, warm tones of emerald green and ivory." src="/images/b02fc44a1924.jpg"/>
<div class="absolute bottom-3 left-3 bg-inverse-surface/80 text-inverse-on-surface backdrop-blur-md px-3 py-1 rounded-md text-label-sm flex items-center gap-1.5">
<span class="material-symbols-outlined text-[16px] text-primary-fixed">photo_camera</span>
<span>Verified Photo from Handover</span>
</div>
<div class="absolute top-3 right-3 bg-surface-container-lowest/90 backdrop-blur-md text-primary font-label-sm px-2.5 py-1 rounded-full shadow-sm flex items-center gap-1 font-semibold">
<span class="material-symbols-outlined text-[15px] text-secondary" style="font-variation-settings: 'FILL' 1;">workspace_premium</span>
<span>+50 Warmth Points Earned</span>
</div>
</div>
<!-- Interaction Footer & Blessings Counter -->
<div class="flex flex-wrap items-center justify-between gap-space-sm pt-space-xs">
<div class="flex items-center gap-2">
<button class="dua-btn inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-surface-container text-on-surface hover:bg-secondary-fixed/40 hover:text-on-secondary-fixed transition-all text-label-md font-label-md" data-count="142">
<span class="material-symbols-outlined text-[18px] text-tertiary">favorite</span>
<span>Send Dua</span>
<span class="count font-bold ml-0.5">142</span>
</button>
<button class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-surface-container text-on-surface hover:bg-primary-fixed/40 transition-all text-label-md font-label-md">
<span class="material-symbols-outlined text-[18px] text-primary">volunteer_activism</span>
<span>89 Warmth</span>
</button>
<button class="inline-flex items-center gap-1 text-on-surface-variant hover:text-primary text-label-sm font-label-sm px-2 py-1 rounded-md transition-colors">
<span class="material-symbols-outlined text-[16px]">share</span>
<span class="hidden sm:inline">Share Story</span>
</button>
</div>
<span class="text-on-surface-variant font-label-sm text-label-sm flex items-center gap-1">
<span class="material-symbols-outlined text-[15px] text-primary">security</span>
<span>Hiba Handover Protocol Validated</span>
</span>
</div>
</article>
<!-- Story 2: Education & Books (Chittagong) -->
<article class="bg-surface-container-lowest rounded-2xl shadow-sm p-space-lg flex flex-col gap-space-md hover:shadow-md transition-shadow relative overflow-hidden group" data-category="education" data-location="chittagong ctg">
<div class="flex flex-wrap items-center justify-between gap-space-sm pb-space-xs border-b border-surface-container-high/40">
<div class="flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-full bg-surface-container-high text-primary flex items-center justify-center font-bold text-label-lg shadow-sm">
                FH
              </div>
<div class="flex flex-col">
<div class="flex items-center gap-1.5">
<span class="font-title-sm text-title-sm text-on-surface">Fahim Hasan</span>
<span class="bg-surface-container-high text-on-surface-variant font-label-sm text-[10px] px-2 py-0.5 rounded-full">College Student / শিক্ষার্থী</span>
</div>
<div class="flex items-center gap-1 text-on-surface-variant font-body-sm text-body-sm">
<span>Panchlaish, Chittagong (পাঁচলাইশ, চট্টগ্রাম)</span>
<span>•</span>
<span>3 days ago</span>
</div>
</div>
</div>
<div class="inline-flex items-center gap-1 bg-surface-container-high text-primary px-space-sm py-1 rounded-full text-label-sm font-label-sm">
<span class="material-symbols-outlined text-[16px] text-primary" style="font-variation-settings: 'FILL' 1;">verified</span>
<span>Code Handover #HB-7721</span>
</div>
</div>
<div class="flex items-center justify-between flex-wrap gap-2">
<h3 class="font-headline-sm text-headline-sm text-on-surface font-semibold">
              Complete HSC Science Guidebooks & Scientific Calculator
            </h3>
<div class="inline-flex items-center gap-1.5 bg-secondary-fixed/30 text-on-secondary-fixed px-3 py-1 rounded-full font-label-sm">
<span class="material-symbols-outlined text-[15px] text-secondary">handshake</span>
<span>Gifted by <strong>Dr. Anisul Haque</strong></span>
</div>
</div>
<blockquote class="bg-surface-container-low p-space-md rounded-xl text-on-surface flex flex-col gap-2 relative">
<p class="font-body-md text-body-md italic text-on-surface">
              "I couldn't afford the Physics & Higher Math supplementary test papers this semester. Dr. Anisul uncle not only handed over entire sets of fresh books, but also his nephew's Casio fx-991EX calculator in pristine working order. I can now attend my college prep exams with dignity and peace of mind."
            </p>
<p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">
              "টেস্ট পরীক্ষার জন্য বই কেনার সামর্থ্য ছিল না। আঙ্কেল ক্যালকুলেটরসহ সম্পূর্ণ বই সেট উপহার দিয়েছেন। আমি দোয়া করি উনি যেন সবসময় সুস্থ থাকেন।"
            </p>
</blockquote>
<div class="grid grid-cols-2 gap-space-sm h-52 rounded-xl overflow-hidden">
<img alt="A desk photo showcasing neatly lined-up college science textbooks including physics and calculus guidebooks in Bengali and English next to a clean scientific calculator. Bright war" class="w-full h-full object-cover" data-alt="A desk photo showcasing neatly lined-up college science textbooks including physics and calculus guidebooks in Bengali and English next to a clean scientific calculator. Bright warm ambient student room lighting." src="/images/76e87f894893.jpg"/>
<img alt="Close up view of clean academic books tied with a friendly handmade note saying 'Best wishes for your exam - Keep going' in neat handwritten Bengali script." class="w-full h-full object-cover" data-alt="Close up view of clean academic books tied with a friendly handmade note saying 'Best wishes for your exam - Keep going' in neat handwritten Bengali script." src="/images/7bac95622514.jpg"/>
</div>
<div class="flex flex-wrap items-center justify-between gap-space-sm pt-space-xs">
<div class="flex items-center gap-2">
<button class="dua-btn inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-surface-container text-on-surface hover:bg-secondary-fixed/40 transition-all text-label-md font-label-md" data-count="98">
<span class="material-symbols-outlined text-[18px] text-tertiary">favorite</span>
<span>Send Dua</span>
<span class="count font-bold ml-0.5">98</span>
</button>
<button class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-surface-container text-on-surface hover:bg-primary-fixed/40 transition-all text-label-md font-label-md">
<span class="material-symbols-outlined text-[18px] text-primary">school</span>
<span>110 Study Support</span>
</button>
</div>
<span class="text-on-surface-variant font-label-sm text-label-sm flex items-center gap-1">
<span class="material-symbols-outlined text-[15px] text-outline">schedule</span>
<span>Pickup verified via 6-digit PIN</span>
</span>
</div>
</article>
<!-- Story 3: Medical Aid & Elderly Care (Uttara) -->
<article class="bg-surface-container-lowest rounded-2xl shadow-sm p-space-lg flex flex-col gap-space-md hover:shadow-md transition-shadow relative overflow-hidden group" data-category="medical" data-location="uttara dhaka">
<div class="flex flex-wrap items-center justify-between gap-space-sm pb-space-xs border-b border-surface-container-high/40">
<div class="flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-full bg-primary text-on-primary flex items-center justify-center font-bold text-label-lg shadow-sm">
                SK
              </div>
<div class="flex flex-col">
<div class="flex items-center gap-1.5">
<span class="font-title-sm text-title-sm text-on-surface">Sumaiya Khandaker</span>
<span class="bg-surface-container-high text-on-surface-variant font-label-sm text-[10px] px-2 py-0.5 rounded-full">Caregiver Daughter</span>
</div>
<div class="flex items-center gap-1 text-on-surface-variant font-body-sm text-body-sm">
<span>Sector 7, Uttara, Dhaka (উত্তরা)</span>
<span>•</span>
<span>5 days ago</span>
</div>
</div>
</div>
<div class="inline-flex items-center gap-1 bg-surface-container-high text-primary px-space-sm py-1 rounded-full text-label-sm font-label-sm">
<span class="material-symbols-outlined text-[16px] text-primary" style="font-variation-settings: 'FILL' 1;">verified</span>
<span>Code Handover #HB-8492</span>
</div>
</div>
<div class="flex items-center justify-between flex-wrap gap-2">
<h3 class="font-headline-sm text-headline-sm text-on-surface font-semibold">
              Foldable Chrome Wheelchair for my 84-year-old grandmother
            </h3>
<div class="inline-flex items-center gap-1.5 bg-secondary-fixed/30 text-on-secondary-fixed px-3 py-1 rounded-full font-label-sm">
<span class="material-symbols-outlined text-[15px] text-secondary">handshake</span>
<span>Gifted by <strong>Engr. M. Rafiqul Alam</strong></span>
</div>
</div>
<blockquote class="bg-surface-container-low p-space-md rounded-xl text-on-surface flex flex-col gap-2 relative">
<p class="font-body-md text-body-md italic text-on-surface">
              "My nani had been bed-bound for four months following a femur fracture. Renting a medical wheelchair was exhausting our savings. Engr. Rafiqul bhai responded within 2 hours on Hiba. The wheelchair had new tyres and smooth brakes. Today my grandmother spent 45 minutes on our sunny balcony smiling. Words fall short."
            </p>
<p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">
              "নানু চার মাস পর আজ বারান্দায় রোদ দেখতে পারলেন। আপনার এই নিঃস্বার্থ উপকারের ঋণ কখনো শোধ হবার নয় ভাইয়া।"
            </p>
</blockquote>
<div class="relative w-full h-64 rounded-xl overflow-hidden shadow-inner">
<img alt="A clean, polished lightweight chrome medical wheelchair resting on a warm sunlit apartment balcony filled with potted green plants and marigolds in Dhaka. Respectful, uplifting and" class="w-full h-full object-cover" data-alt="A clean, polished lightweight chrome medical wheelchair resting on a warm sunlit apartment balcony filled with potted green plants and marigolds in Dhaka. Respectful, uplifting and peaceful atmosphere." src="/images/735418aeb504.jpg"/>
<div class="absolute bottom-3 left-3 bg-inverse-surface/80 text-inverse-on-surface backdrop-blur-md px-3 py-1 rounded-md text-label-sm flex items-center gap-1.5">
<span class="material-symbols-outlined text-[16px] text-primary-fixed">check_circle</span>
<span>Safety & Sanitization Inspected</span>
</div>
</div>
<div class="flex flex-wrap items-center justify-between gap-space-sm pt-space-xs">
<div class="flex items-center gap-2">
<button class="dua-btn inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-surface-container text-on-surface hover:bg-secondary-fixed/40 transition-all text-label-md font-label-md" data-count="235">
<span class="material-symbols-outlined text-[18px] text-tertiary">favorite</span>
<span>Send Dua</span>
<span class="count font-bold ml-0.5">235</span>
</button>
<button class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-surface-container text-on-surface hover:bg-primary-fixed/40 transition-all text-label-md font-label-md">
<span class="material-symbols-outlined text-[18px] text-primary">health_and_safety</span>
<span>Elderly Dignity</span>
</button>
</div>
<span class="text-on-surface-variant font-label-sm text-label-sm">
              Verified Donor with 14 Free Gifts
            </span>
</div>
</article>
<!-- Story 4: Baby & Children (Dhanmondi) -->
<article class="bg-surface-container-lowest rounded-2xl shadow-sm p-space-lg flex flex-col gap-space-md hover:shadow-md transition-shadow relative overflow-hidden group" data-category="baby" data-location="dhanmondi dhaka">
<div class="flex flex-wrap items-center justify-between gap-space-sm pb-space-xs border-b border-surface-container-high/40">
<div class="flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-full bg-secondary-container text-on-secondary flex items-center justify-center font-bold text-label-lg shadow-sm">
                MJ
              </div>
<div class="flex flex-col">
<div class="flex items-center gap-1.5">
<span class="font-title-sm text-title-sm text-on-surface">Meherun J.</span>
<span class="bg-surface-container-high text-on-surface-variant font-label-sm text-[10px] px-2 py-0.5 rounded-full">New Mother / মা</span>
</div>
<div class="flex items-center gap-1 text-on-surface-variant font-body-sm text-body-sm">
<span>Road 8/A, Dhanmondi (ধানমন্ডি)</span>
<span>•</span>
<span>1 week ago</span>
</div>
</div>
</div>
<div class="inline-flex items-center gap-1 bg-surface-container-high text-primary px-space-sm py-1 rounded-full text-label-sm font-label-sm">
<span class="material-symbols-outlined text-[16px] text-primary" style="font-variation-settings: 'FILL' 1;">verified</span>
<span>Code Handover #HB-6639</span>
</div>
</div>
<div class="flex items-center justify-between flex-wrap gap-2">
<h3 class="font-headline-sm text-headline-sm text-on-surface font-semibold">
              Baby Stroller, Wooden Convertible Crib & Playmat
            </h3>
<div class="inline-flex items-center gap-1.5 bg-secondary-fixed/30 text-on-secondary-fixed px-3 py-1 rounded-full font-label-sm">
<span class="material-symbols-outlined text-[15px] text-secondary">handshake</span>
<span>Gifted by <strong>Nusrat & Family</strong></span>
</div>
</div>
<blockquote class="bg-surface-container-low p-space-md rounded-xl text-on-surface flex flex-col gap-2 relative">
<p class="font-body-md text-body-md italic text-on-surface">
              "As first-time parents during difficult inflation, purchasing baby essentials had become stressful. Aapa handed over this gorgeous wooden crib and stroller whose own toddler had outgrown them. She even packed clean rattles and sterilized cloth bibs. Our baby sleeps so peacefully now."
            </p>
<p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">
              "বাচ্চার সুন্দর খাট আর ট্রলারটি পেয়ে কী যে উপকার হলো বলে বোঝাতে পারব না। আপা খেলনা পর্যন্ত সাজিয়ে দিয়েছেন।"
            </p>
</blockquote>
<div class="relative w-full h-56 rounded-xl overflow-hidden shadow-inner">
<img alt="A modern, high-quality wooden infant crib and clean folded baby stroller inside a cozy nursery corner with soft warm lighting and pastel colors. Tidy and serene family setting in D" class="w-full h-full object-cover" data-alt="A modern, high-quality wooden infant crib and clean folded baby stroller inside a cozy nursery corner with soft warm lighting and pastel colors. Tidy and serene family setting in Dhaka." src="/images/7605c3618e30.jpg"/>
</div>
<div class="flex flex-wrap items-center justify-between gap-space-sm pt-space-xs">
<div class="flex items-center gap-2">
<button class="dua-btn inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-surface-container text-on-surface hover:bg-secondary-fixed/40 transition-all text-label-md font-label-md" data-count="164">
<span class="material-symbols-outlined text-[18px] text-tertiary">favorite</span>
<span>Send Dua</span>
<span class="count font-bold ml-0.5">164</span>
</button>
<button class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-surface-container text-on-surface hover:bg-primary-fixed/40 transition-all text-label-md font-label-md">
<span class="material-symbols-outlined text-[18px] text-primary">child_care</span>
<span>Family Care</span>
</button>
</div>
<span class="text-on-surface-variant font-label-sm text-label-sm">
              Completed Handover via Dhanmondi Hub
            </span>
</div>
</article>
<!-- Story 5: Skills & Livelihood (Sylhet) -->
<article class="bg-surface-container-lowest rounded-2xl shadow-sm p-space-lg flex flex-col gap-space-md hover:shadow-md transition-shadow relative overflow-hidden group" data-category="skills" data-location="sylhet">
<div class="flex flex-wrap items-center justify-between gap-space-sm pb-space-xs border-b border-surface-container-high/40">
<div class="flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-full bg-primary-fixed text-on-primary-fixed flex items-center justify-center font-bold text-label-lg shadow-sm">
                ZC
              </div>
<div class="flex flex-col">
<div class="flex items-center gap-1.5">
<span class="font-title-sm text-title-sm text-on-surface">Zubaida Khatun</span>
<span class="bg-surface-container-high text-on-surface-variant font-label-sm text-[10px] px-2 py-0.5 rounded-full">Community Workshop Lead</span>
</div>
<div class="flex items-center gap-1 text-on-surface-variant font-body-sm text-body-sm">
<span>Amberkhana, Sylhet (আম্বরখানা, সিলেট)</span>
<span>•</span>
<span>1 week ago</span>
</div>
</div>
</div>
<div class="inline-flex items-center gap-1 bg-surface-container-high text-primary px-space-sm py-1 rounded-full text-label-sm font-label-sm">
<span class="material-symbols-outlined text-[16px] text-primary" style="font-variation-settings: 'FILL' 1;">verified</span>
<span>Code Handover #HB-5520</span>
</div>
</div>
<div class="flex items-center justify-between flex-wrap gap-2">
<h3 class="font-headline-sm text-headline-sm text-on-surface font-semibold">
              Butterfly Sewing Machine for Women's Vocational Training Center
            </h3>
<div class="inline-flex items-center gap-1.5 bg-secondary-fixed/30 text-on-secondary-fixed px-3 py-1 rounded-full font-label-sm">
<span class="material-symbols-outlined text-[15px] text-secondary">handshake</span>
<span>Gifted by <strong>Kabir Ahmed</strong></span>
</div>
</div>
<blockquote class="bg-surface-container-low p-space-md rounded-xl text-on-surface flex flex-col gap-2 relative">
<p class="font-body-md text-body-md italic text-on-surface">
              "Our community center trains 18 young women in basic tailoring so they can sustain their households independently. Kabir bhai gave his late mother's heavy duty cast-iron Butterfly sewing machine, fully oiled and running like silk. Three trainees are already creating bespoke apparel."
            </p>
<p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">
              "এই সেলাই মেশিনটির মাধ্যমে তিনটি পরিবারের স্বাবলম্বী হওয়ার সুযোগ তৈরি হয়েছে। কবির ভাইয়ের মায়ের আত্মার মাগফিরাত কামনা করি।"
            </p>
</blockquote>
<div class="relative w-full h-56 rounded-xl overflow-hidden shadow-inner">
<img alt="A vintage classic black Butterfly manual pedal sewing machine on a neat wooden workbench surrounded by colorful spools of cotton thread and measuring tapes inside a sunlit craft ro" class="w-full h-full object-cover" data-alt="A vintage classic black Butterfly manual pedal sewing machine on a neat wooden workbench surrounded by colorful spools of cotton thread and measuring tapes inside a sunlit craft room in Sylhet." src="/images/24b7202a143e.jpg"/>
</div>
<div class="flex flex-wrap items-center justify-between gap-space-sm pt-space-xs">
<div class="flex items-center gap-2">
<button class="dua-btn inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-surface-container text-on-surface hover:bg-secondary-fixed/40 transition-all text-label-md font-label-md" data-count="310">
<span class="material-symbols-outlined text-[18px] text-tertiary">favorite</span>
<span>Send Dua</span>
<span class="count font-bold ml-0.5">310</span>
</button>
<button class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-surface-container text-on-surface hover:bg-primary-fixed/40 transition-all text-label-md font-label-md">
<span class="material-symbols-outlined text-[18px] text-primary">precision_manufacturing</span>
<span>Livelihood Aid</span>
</button>
</div>
<span class="text-on-surface-variant font-label-sm text-label-sm">
              Sylhet Mutual Aid Circle
            </span>
</div>
</article>
<!-- Story 6: Digital Empowerment (Rajshahi) -->
<article class="bg-surface-container-lowest rounded-2xl shadow-sm p-space-lg flex flex-col gap-space-md hover:shadow-md transition-shadow relative overflow-hidden group" data-category="skills" data-location="rajshahi">
<div class="flex flex-wrap items-center justify-between gap-space-sm pb-space-xs border-b border-surface-container-high/40">
<div class="flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-full bg-surface-variant text-on-surface flex items-center justify-center font-bold text-label-lg shadow-sm">
                SN
              </div>
<div class="flex flex-col">
<div class="flex items-center gap-1.5">
<span class="font-title-sm text-title-sm text-on-surface">Shakib N.</span>
<span class="bg-surface-container-high text-on-surface-variant font-label-sm text-[10px] px-2 py-0.5 rounded-full">University Student</span>
</div>
<div class="flex items-center gap-1 text-on-surface-variant font-body-sm text-body-sm">
<span>Kazla, Rajshahi (কাজেলা, রাজশাহী)</span>
<span>•</span>
<span>2 weeks ago</span>
</div>
</div>
</div>
<div class="inline-flex items-center gap-1 bg-surface-container-high text-primary px-space-sm py-1 rounded-full text-label-sm font-label-sm">
<span class="material-symbols-outlined text-[16px] text-primary" style="font-variation-settings: 'FILL' 1;">verified</span>
<span>Code Handover #HB-4318</span>
</div>
</div>
<div class="flex items-center justify-between flex-wrap gap-2">
<h3 class="font-headline-sm text-headline-sm text-on-surface font-semibold">
              Core i5 ThinkPad Laptop for Remote Freelancing Training
            </h3>
<div class="inline-flex items-center gap-1.5 bg-secondary-fixed/30 text-on-secondary-fixed px-3 py-1 rounded-full font-label-sm">
<span class="material-symbols-outlined text-[15px] text-secondary">handshake</span>
<span>Gifted by <strong>Tariqul I. (Software Engr)</strong></span>
</div>
</div>
<blockquote class="bg-surface-container-low p-space-md rounded-xl text-on-surface flex flex-col gap-2 relative">
<p class="font-body-md text-body-md italic text-on-surface">
              "I had qualified for a web accessibility apprenticeship but had no computer of my own. Tariqul bhai upgraded his machine and passed forward his sturdy ThinkPad with fresh Linux installed. Last week I landed my first small QA testing contract. Hiba transformed my future."
            </p>
<p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">
              "ল্যাপটপটি পেয়ে আমি আমার ফ্রিল্যান্সিং ক্যারিয়ার শুরু করতে পেরেছি। এই উপহার আমার জীবনের মোড় ঘুরিয়ে দিয়েছে।"
            </p>
</blockquote>
<div class="relative w-full h-56 rounded-xl overflow-hidden shadow-inner">
<img alt="A durable business laptop sitting open on an organized wooden study desk in Rajshahi, showing a code editor screen with warm desk lamp lighting and a cup of tea beside it." class="w-full h-full object-cover" data-alt="A durable business laptop sitting open on an organized wooden study desk in Rajshahi, showing a code editor screen with warm desk lamp lighting and a cup of tea beside it." src="/images/8ef41aa6f3f3.jpg"/>
</div>
<div class="flex flex-wrap items-center justify-between gap-space-sm pt-space-xs">
<div class="flex items-center gap-2">
<button class="dua-btn inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-surface-container text-on-surface hover:bg-secondary-fixed/40 transition-all text-label-md font-label-md" data-count="420">
<span class="material-symbols-outlined text-[18px] text-tertiary">favorite</span>
<span>Send Dua</span>
<span class="count font-bold ml-0.5">420</span>
</button>
<button class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-surface-container text-on-surface hover:bg-primary-fixed/40 transition-all text-label-md font-label-md">
<span class="material-symbols-outlined text-[18px] text-primary">terminal</span>
<span>Tech Access</span>
</button>
</div>
<span class="text-on-surface-variant font-label-sm text-label-sm">
              Handover Verified at Rajshahi University Gate
            </span>
</div>
</article>
<!-- Pagination / Load More Stream Button -->
<div class="w-full flex flex-col items-center justify-center gap-2 pt-space-md">
<button class="inline-flex items-center gap-2 px-space-xl py-space-sm rounded-full bg-surface-container-lowest text-primary font-label-lg text-label-lg shadow-sm hover:bg-surface-container transition-all">
<span class="material-symbols-outlined text-[20px]">refresh</span>
<span>Load More Community Stories (আরো গল্প দেখুন)</span>
</button>
<span class="font-bilingual-hint text-bilingual-hint text-outline">Showing 6 of 4,912 verified thank-you entries</span>
</div>
</div>
<!-- Right Column Sidebar: Leaderboards, Trust Pillars, and Community Dignity (4 Cols) -->
<aside class="lg:col-span-4 flex flex-col gap-space-lg sticky top-36">
<!-- Gratitude Leaderboard Box: Dignified Neighbors of the Month -->
<div class="w-full bg-surface-container-lowest rounded-2xl p-space-lg shadow-sm flex flex-col gap-space-md relative overflow-hidden">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-secondary text-[22px]" style="font-variation-settings: 'FILL' 1;">military_tech</span>
<h2 class="font-title-md text-title-md text-on-surface">Community Pillars</h2>
</div>
<span class="font-label-sm text-label-sm text-primary font-semibold">March 2024</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">
            Honoring individuals who gave freely with immense respect, zero commercial interest, and steadfast warmth.
          </p>
<!-- Leaderboard List -->
<div class="flex flex-col gap-space-sm pt-space-xs">
<!-- Leader 1 -->
<div class="flex items-center justify-between p-space-sm rounded-xl bg-surface-container-low hover:bg-surface-container transition-colors">
<div class="flex items-center gap-space-sm min-w-0">
<div class="relative shrink-0">
<div class="w-10 h-10 rounded-full bg-primary-container text-on-primary flex items-center justify-center font-bold text-label-md">
                    AR
                  </div>
<span class="absolute -top-1 -right-1 w-5 h-5 bg-secondary text-on-secondary rounded-full flex items-center justify-center text-[10px] font-bold shadow-sm">1</span>
</div>
<div class="flex flex-col min-w-0">
<span class="font-title-sm text-title-sm text-on-surface truncate">Dr. Anisul Haque</span>
<span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant truncate">Chittagong • 28 Gifts Shared</span>
</div>
</div>
<div class="flex flex-col items-end shrink-0 pl-2">
<span class="font-label-sm text-label-sm font-bold text-primary">1,480 Duas</span>
<span class="text-[10px] text-outline">Dignified Steward</span>
</div>
</div>
<!-- Leader 2 -->
<div class="flex items-center justify-between p-space-sm rounded-xl bg-surface-container-low hover:bg-surface-container transition-colors">
<div class="flex items-center gap-space-sm min-w-0">
<div class="relative shrink-0">
<div class="w-10 h-10 rounded-full bg-secondary-fixed text-on-secondary-fixed flex items-center justify-center font-bold text-label-md">
                    NF
                  </div>
<span class="absolute -top-1 -right-1 w-5 h-5 bg-outline text-on-primary rounded-full flex items-center justify-center text-[10px] font-bold shadow-sm">2</span>
</div>
<div class="flex flex-col min-w-0">
<span class="font-title-sm text-title-sm text-on-surface truncate">Nusrat Jahan & Family</span>
<span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant truncate">Dhanmondi, Dhaka • 21 Gifts</span>
</div>
</div>
<div class="flex flex-col items-end shrink-0 pl-2">
<span class="font-label-sm text-label-sm font-bold text-primary">1,120 Duas</span>
<span class="text-[10px] text-outline">Active Neighbor</span>
</div>
</div>
<!-- Leader 3 -->
<div class="flex items-center justify-between p-space-sm rounded-xl bg-surface-container-low hover:bg-surface-container transition-colors">
<div class="flex items-center gap-space-sm min-w-0">
<div class="relative shrink-0">
<div class="w-10 h-10 rounded-full bg-surface-container-highest text-primary flex items-center justify-center font-bold text-label-md">
                    KA
                  </div>
<span class="absolute -top-1 -right-1 w-5 h-5 bg-outline-variant text-on-surface rounded-full flex items-center justify-center text-[10px] font-bold shadow-sm">3</span>
</div>
<div class="flex flex-col min-w-0">
<span class="font-title-sm text-title-sm text-on-surface truncate">Kabir Ahmed</span>
<span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant truncate">Amberkhana, Sylhet • 16 Gifts</span>
</div>
</div>
<div class="flex flex-col items-end shrink-0 pl-2">
<span class="font-label-sm text-label-sm font-bold text-primary">940 Duas</span>
<span class="text-[10px] text-outline">Pillar</span>
</div>
</div>
<!-- Leader 4 -->
<div class="flex items-center justify-between p-space-sm rounded-xl bg-surface-container-low hover:bg-surface-container transition-colors">
<div class="flex items-center gap-space-sm min-w-0">
<div class="relative shrink-0">
<div class="w-10 h-10 rounded-full bg-surface-variant text-on-surface flex items-center justify-center font-bold text-label-md">
                    RA
                  </div>
<span class="absolute -top-1 -right-1 w-5 h-5 bg-outline-variant text-on-surface rounded-full flex items-center justify-center text-[10px] font-bold shadow-sm">4</span>
</div>
<div class="flex flex-col min-w-0">
<span class="font-title-sm text-title-sm text-on-surface truncate">Engr. Rafiqul Alam</span>
<span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant truncate">Uttara, Dhaka • 14 Gifts</span>
</div>
</div>
<div class="flex flex-col items-end shrink-0 pl-2">
<span class="font-label-sm text-label-sm font-bold text-primary">810 Duas</span>
<span class="text-[10px] text-outline">Pillar</span>
</div>
</div>
</div>
<div class="pt-space-xs">
<a class="w-full py-2 rounded-lg bg-surface-container hover:bg-surface-container-high transition-colors font-label-md text-label-md text-primary text-center block font-semibold" data-path="impact-and-transparency" href="{{ route('impact.index') }}">
              View All 420 Verified Donors →
            </a>
</div>
</div>
<!-- How Handover Dignity Works -->
<div class="w-full bg-gradient-to-br from-primary-fixed/30 to-surface-container-low rounded-2xl p-space-lg flex flex-col gap-space-sm shadow-sm">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-primary text-[24px]">verified</span>
<h3 class="font-title-sm text-title-sm text-on-surface">The 6-Digit Verification Protocol</h3>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
            Every story here originates from an authenticated transaction. Recipient and giver verify each other in daylight using our one-time safety OTP code to eliminate scams, maintain safety, and protect recipient dignity.
          </p>
<!-- Monospace Sample Code Mockup -->
<div class="flex items-center justify-between gap-1 py-space-sm px-space-xs bg-surface-container-lowest/80 rounded-xl mt-1">
<span class="w-8 h-10 rounded-md bg-surface flex items-center justify-center font-bold text-title-sm text-primary shadow-xs">8</span>
<span class="w-8 h-10 rounded-md bg-surface flex items-center justify-center font-bold text-title-sm text-primary shadow-xs">4</span>
<span class="w-8 h-10 rounded-md bg-surface flex items-center justify-center font-bold text-title-sm text-primary shadow-xs">9</span>
<span class="w-8 h-10 rounded-md bg-surface flex items-center justify-center font-bold text-title-sm text-primary shadow-xs">2</span>
<span class="w-8 h-10 rounded-md bg-surface flex items-center justify-center font-bold text-title-sm text-primary shadow-xs">1</span>
<span class="w-8 h-10 rounded-md bg-surface flex items-center justify-center font-bold text-title-sm text-primary shadow-xs">6</span>
</div>
<div class="flex items-center justify-between text-[11px] text-on-surface-variant font-medium pt-1">
<span>Verified in Person</span>
<span class="text-primary font-semibold">No Cash • No Commercials</span>
</div>
</div>
<!-- Community Spirit Card & Hotline -->
<div class="w-full bg-surface-container-lowest rounded-2xl p-space-lg shadow-sm flex flex-col gap-space-sm">
<div class="flex items-center gap-space-xs text-secondary">
<span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">favorite</span>
<h4 class="font-title-sm text-title-sm text-on-surface">Say JazakAllah / Dua</h4>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">
            Did a neighbor help you quietly during an emergency? Let the neighborhood celebrate their unconditional gesture.
          </p>
<button class="w-full py-2.5 rounded-lg bg-secondary-fixed/50 hover:bg-secondary-fixed text-on-secondary-fixed font-label-md text-label-md transition-colors font-semibold flex items-center justify-center gap-1.5" id="open-note-modal-sidebar">
<span class="material-symbols-outlined text-[18px]">add_circle</span>
<span>Post a Community Story</span>
</button>
</div>
</aside>
</div>
</section>
<!-- Interactive Live Dua / Blessing Marquee Strip -->
<section class="w-full bg-surface-container-high/60 py-space-md border-y border-surface-container-highest overflow-hidden" id="blessing-ticker">
<div class="max-w-[1280px] mx-auto px-margin flex flex-col sm:flex-row items-center gap-space-md">
<div class="flex items-center gap-2 shrink-0">
<span class="w-3 h-3 rounded-full bg-primary animate-ping"></span>
<span class="font-label-md text-label-md font-bold text-on-surface tracking-wider uppercase">Live Community Warmth</span>
<span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">তাজা দোয়া</span>
</div>
<div class="flex items-center gap-space-lg overflow-x-auto w-full no-scrollbar text-body-sm font-body-sm text-on-surface-variant">
<div class="inline-flex items-center gap-2 shrink-0 bg-surface-container-lowest px-3 py-1 rounded-full shadow-xs">
<span class="text-tertiary">❤️</span>
<span><strong>Nabil</strong> sent Dua to <strong>Sister Razia</strong></span>
<span class="text-outline text-label-sm">2m ago</span>
</div>
<div class="inline-flex items-center gap-2 shrink-0 bg-surface-container-lowest px-3 py-1 rounded-full shadow-xs">
<span class="text-secondary">✨</span>
<span><strong>Farhana (Gulshan)</strong> offered reciprocal tutoring</span>
<span class="text-outline text-label-sm">7m ago</span>
</div>
<div class="inline-flex items-center gap-2 shrink-0 bg-surface-container-lowest px-3 py-1 rounded-full shadow-xs">
<span class="text-tertiary">❤️</span>
<span><strong>Kamal (Khulna)</strong> said JazakAllah Khair to <strong>Dr. Anisul</strong></span>
<span class="text-outline text-label-sm">12m ago</span>
</div>
<div class="inline-flex items-center gap-2 shrink-0 bg-surface-container-lowest px-3 py-1 rounded-full shadow-xs">
<span class="text-primary">🌿</span>
<span><strong>Ayesha</strong> thanked for warm woolen sweaters</span>
<span class="text-outline text-label-sm">15m ago</span>
</div>
</div>
</div>
</section>
<!-- Interactive Modal Dialog: Share a Thank-You Note (Hidden by default) -->
<div class="fixed inset-0 z-50 bg-inverse-surface/50 backdrop-blur-sm hidden items-center justify-center p-4" id="note-modal">
<div class="bg-surface-container-lowest rounded-2xl max-w-lg w-full p-space-xl shadow-xl flex flex-col gap-space-md relative max-h-[921px] overflow-y-auto">
<!-- Close Button -->
<button class="absolute top-4 right-4 w-8 h-8 rounded-full bg-surface-container flex items-center justify-center text-on-surface hover:bg-surface-container-high transition-colors" id="close-note-modal">
<span class="material-symbols-outlined text-[18px]">close</span>
</button>
<!-- Modal Header -->
<div class="flex flex-col gap-1 pr-6">
<div class="inline-flex items-center gap-1.5 text-primary font-label-sm">
<span class="material-symbols-outlined text-[16px]">favorite</span>
<span>Pay it Forward with Sincere Words</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold">
          Share a Thank-You Note
        </h3>
<p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">
          আপনার পাওয়া উপহারের জন্য দাতার প্রতি আন্তরিক ধন্যবাদ ও কৃতজ্ঞতা প্রকাশ করুন।
        </p>
</div>
<!-- Form Inputs -->
<form class="flex flex-col gap-space-md" id="gratitude-form" onsubmit="event.preventDefault(); window.submitGratitudeNote();">
<div class="flex flex-col gap-1">
<label class="font-label-sm text-label-sm text-on-surface font-semibold">Your Handover Reference ID / ওটিপি কোড</label>
<input class="w-full h-11 px-3 rounded-lg bg-surface border border-outline-variant text-body-sm font-body-sm focus:border-primary focus:outline-none" placeholder="e.g. HB-9140 or 6-digit PIN" required="" type="text"/>
<span class="text-outline text-[11px]">Validates this note against a completed handover.</span>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-space-sm">
<div class="flex flex-col gap-1">
<label class="font-label-sm text-label-sm text-on-surface font-semibold">Your Name / নাম</label>
<input class="w-full h-11 px-3 rounded-lg bg-surface border border-outline-variant text-body-sm font-body-sm focus:border-primary focus:outline-none" placeholder="e.g. Tanima Rahman" required="" type="text"/>
</div>
<div class="flex flex-col gap-1">
<label class="font-label-sm text-label-sm text-on-surface font-semibold">Area / এলাকা</label>
<input class="w-full h-11 px-3 rounded-lg bg-surface border border-outline-variant text-body-sm font-body-sm focus:border-primary focus:outline-none" placeholder="e.g. Dhanmondi, Dhaka" required="" type="text"/>
</div>
</div>
<div class="flex flex-col gap-1">
<label class="font-label-sm text-label-sm text-on-surface font-semibold">Giver's Name / যিনি দিয়েছেন</label>
<input class="w-full h-11 px-3 rounded-lg bg-surface border border-outline-variant text-body-sm font-body-sm focus:border-primary focus:outline-none" placeholder="e.g. Tanvir R. & Family" required="" type="text"/>
</div>
<div class="flex flex-col gap-1">
<label class="font-label-sm text-label-sm text-on-surface font-semibold">Your Heartfelt Note (English or বাংলা)</label>
<textarea class="w-full p-3 rounded-lg bg-surface border border-outline-variant text-body-sm font-body-sm focus:border-primary focus:outline-none resize-none" placeholder="Describe how the gift helped you or your family. Dignified, warm, and genuine..." required="" rows="4"></textarea>
</div>
<div class="flex flex-col gap-1">
<label class="font-label-sm text-label-sm text-on-surface font-semibold">Attach Item Photo (Optional)</label>
<div class="w-full border-2 border-dashed border-outline-variant rounded-xl p-4 flex flex-col items-center justify-center gap-1 bg-surface-container-low cursor-pointer hover:bg-surface-container transition-colors">
<span class="material-symbols-outlined text-[28px] text-outline">add_photo_alternate</span>
<span class="font-label-sm text-label-sm text-on-surface">Click to upload photo of the gift</span>
<span class="text-[11px] text-outline">JPG, PNG up to 5MB</span>
</div>
</div>
<div class="flex items-center justify-end gap-space-sm pt-space-xs">
<button class="px-space-md py-2 rounded-lg bg-surface-container text-on-surface hover:bg-surface-container-high transition-colors font-label-md text-label-md" id="cancel-note-modal" type="button">
            Cancel
          </button>
<button class="px-space-lg py-2 rounded-lg bg-primary-container text-on-primary hover:bg-primary transition-all font-label-md text-label-md shadow-sm" type="submit">
            Publish Thank-You Note (প্রকাশ করুন)
          </button>
</div>
</form>
</div>
</div>
</div>
<!-- Client-side Interactive Filter & Dua Counter Logic -->
@endsection
