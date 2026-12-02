@extends('layouts.app')

@section('title', 'Post a Free Item · Hiba')

@section('content')
<div class="flex flex-col w-full">
<!-- Top Progress & Context Canvas -->
<section class="w-full bg-surface-container-low py-space-xl">
<div class="max-w-[1280px] mx-auto px-margin">
<!-- Breadcrumb -->
<nav aria-label="Breadcrumb" class="flex items-center gap-space-xs font-label-md text-label-md text-on-surface-variant mb-space-sm">
<a class="hover:text-primary transition-colors flex items-center gap-1" data-path="browse-items" href="{{ route('listings.index') }}">
<span class="material-symbols-outlined text-[16px]">home</span>
<span>Home</span>
</a>
<span class="text-outline">/</span>
<span class="text-on-surface font-semibold">Post a Free Item (একটি উপহার দিন)</span>
</nav>
<!-- Header Title & Badges -->
<div class="flex flex-col lg:flex-row lg:items-end justify-between gap-space-md min-w-0">
<div class="space-y-space-xs max-w-3xl">
<div class="inline-flex items-center gap-space-xs bg-primary-fixed text-on-primary-fixed px-space-md py-space-xs rounded-full font-label-sm text-label-sm font-semibold shadow-sm">
<span class="material-symbols-outlined text-[16px] text-primary" style="font-variation-settings: 'FILL' 1;">volunteer_activism</span>
<span>100% Free · Zero Fees · Zero Commercial Value (শতভাগ নিঃশর্ত উপহার)</span>
</div>
<h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">
            Give an Item to a Neighbor in Need
            <span class="block font-headline-sm text-headline-sm text-primary font-normal mt-space-xs">
              প্রতিবেশীকে উপহার দিন — নিঃস্বার্থ, মর্যাদাপূর্ণ ও সম্পূর্ণ উন্মুক্ত
            </span>
</h1>
<p class="font-body-md text-body-md text-on-surface-variant flex items-center gap-space-xs">
<span class="material-symbols-outlined text-primary text-[18px]">verified_user</span>
<span>Takes under 60 seconds. We protect your privacy — your exact house address and phone number are never made public.</span>
</p>
</div>
<!-- Quick 3-Step Wizard Indicator -->
<div class="bg-surface-container-lowest p-space-sm rounded-xl shadow-sm flex flex-wrap items-center gap-space-sm shrink-0 max-w-full">
<div class="flex items-center gap-space-xs px-space-sm py-space-xs rounded-lg bg-primary-container text-on-primary font-label-sm text-label-sm">
<span class="w-5 h-5 rounded-full bg-on-primary text-primary flex items-center justify-center font-bold text-[11px]">1</span>
<span>Details &amp; Photos</span>
</div>
<span class="material-symbols-outlined text-outline text-[16px]">chevron_right</span>
<div class="flex items-center gap-space-xs px-space-sm py-space-xs rounded-lg text-on-surface-variant font-label-sm text-label-sm">
<span class="w-5 h-5 rounded-full bg-surface-container-high text-on-surface-variant flex items-center justify-center font-medium text-[11px]">2</span>
<span>Pickup Hub</span>
</div>
<span class="material-symbols-outlined text-outline text-[16px]">chevron_right</span>
<div class="flex items-center gap-space-xs px-space-sm py-space-xs rounded-lg text-on-surface-variant font-label-sm text-label-sm">
<span class="w-5 h-5 rounded-full bg-surface-container-high text-on-surface-variant flex items-center justify-center font-medium text-[11px]">3</span>
<span>Publish</span>
</div>
</div>
</div>
</div>
</section>
<!-- 2-Column Responsive Workspace Grid -->
<div class="max-w-[1280px] mx-auto px-margin py-space-xl w-full">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter items-start">
<!-- LEFT COLUMN: The 60-Second Smart Form (8 Cols) -->
<form class="lg:col-span-8 flex flex-col gap-space-xl" id="createListingForm" onsubmit="event.preventDefault(); publishItemSuccess();">
<!-- Section 1: Photos & Identification -->
<div class="bg-surface-container-lowest rounded-2xl p-space-xl shadow-sm flex flex-col gap-space-lg">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-sm">
<span class="w-8 h-8 rounded-full bg-primary-fixed text-primary flex items-center justify-center font-bold font-title-sm text-title-sm">1</span>
<div>
<h2 class="font-title-md text-title-md text-on-surface">Photos &amp; Item Name</h2>
<p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">ছবির অ্যালবাম ও উপহারের স্পষ্ট শিরোনাম</p>
</div>
</div>
<span class="bg-surface-container text-on-surface-variant px-space-sm py-space-xs rounded-full font-label-sm text-label-sm flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">timer</span> ~30 sec
            </span>
</div>
<!-- Photo Gallery Uploader Block -->
<div class="flex flex-col gap-space-sm">
<label class="font-label-lg text-label-lg text-on-surface flex items-center justify-between">
<span>Item Photographs (ছবি সমূহ)</span>
<span class="font-label-sm text-label-sm text-primary font-medium">2 of 5 uploaded</span>
</label>
<div class="grid grid-cols-2 sm:grid-cols-4 gap-space-sm">
<!-- Uploaded Thumbnail 1: Primary Cover -->
<div class="relative group rounded-xl overflow-hidden shadow-sm aspect-square bg-surface-container">
<img alt="A clean thick navy blue down winter jacket folded neatly on a light wooden table, natural daylight, soft texture, dignified mutual aid clothing gift" class="w-full h-full object-cover" data-alt="A clean thick navy blue down winter jacket folded neatly on a light wooden table, natural daylight, soft texture, dignified mutual aid clothing gift" src="/images/188b6039859a.jpg"/>
<div class="absolute top-2 left-2 bg-primary text-on-primary px-2 py-0.5 rounded-full font-label-sm text-[10px] font-semibold flex items-center gap-1 shadow-sm">
<span class="material-symbols-outlined text-[12px]">star</span>
<span>Cover · প্রধান ছবি</span>
</div>
<div class="absolute inset-0 bg-on-surface/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-space-xs">
<button class="w-8 h-8 rounded-full bg-surface text-error hover:bg-error-container flex items-center justify-center shadow-md transition-colors" title="Delete photo" type="button">
<span class="material-symbols-outlined text-[18px]">delete</span>
</button>
<button class="w-8 h-8 rounded-full bg-surface text-on-surface flex items-center justify-center shadow-md hover:bg-surface-container transition-colors" title="Rotate/Crop" type="button">
<span class="material-symbols-outlined text-[18px]">crop_rotate</span>
</button>
</div>
</div>
<!-- Uploaded Thumbnail 2: Detail Angle -->
<div class="relative group rounded-xl overflow-hidden shadow-sm aspect-square bg-surface-container">
<img alt="Close up view of the inner warm fleece lining and sturdy zipper of a high quality winter coat, sharp focus, clean presentation" class="w-full h-full object-cover" data-alt="Close up view of the inner warm fleece lining and sturdy zipper of a high quality winter coat, sharp focus, clean presentation" src="/images/e3f9b01c06c0.jpg"/>
<div class="absolute bottom-2 left-2 bg-inverse-surface/80 text-inverse-on-surface px-2 py-0.5 rounded-md font-label-sm text-[10px]">
<span>Detail view</span>
</div>
<div class="absolute inset-0 bg-on-surface/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-space-xs">
<button class="w-8 h-8 rounded-full bg-surface text-error hover:bg-error-container flex items-center justify-center shadow-md transition-colors" title="Delete photo" type="button">
<span class="material-symbols-outlined text-[18px]">delete</span>
</button>
<button class="w-8 h-8 rounded-full bg-surface text-primary flex items-center justify-center shadow-md hover:bg-surface-container transition-colors" title="Set as primary cover" type="button">
<span class="material-symbols-outlined text-[18px]">stars</span>
</button>
</div>
</div>
<!-- Interactive Upload Placeholder Box -->
<label class="rounded-xl bg-surface-container-low hover:bg-surface-container transition-colors cursor-pointer aspect-square flex flex-col items-center justify-center p-space-sm text-center group">
<input accept="image/*" class="hidden" multiple="" type="file"/>
<div class="w-10 h-10 rounded-full bg-surface-container-high group-hover:bg-primary-fixed text-primary flex items-center justify-center mb-space-xs transition-colors">
<span class="material-symbols-outlined text-[22px]">add_a_photo</span>
</div>
<span class="font-label-md text-label-md text-on-surface font-semibold">+ Add Photo</span>
<span class="font-bilingual-hint text-[11px] text-on-surface-variant">আরও ছবি যোগ করুন</span>
</label>
<!-- Upload Guidelines Box -->
<div class="rounded-xl bg-surface-container-high p-space-sm flex flex-col justify-center gap-1 text-on-surface-variant font-bilingual-hint text-[11px]">
<div class="flex items-center gap-1 text-primary font-semibold">
<span class="material-symbols-outlined text-[14px]">auto_awesome</span>
<span>Photo Tip</span>
</div>
<p>Natural daylight, clear tags, and honest angles make community matching 3x faster.</p>
</div>
</div>
</div>
<!-- Item Title & Quick Bilingual Suggestion Chips -->
<div class="flex flex-col gap-space-xs">
<label class="font-label-lg text-label-lg text-on-surface flex items-center justify-between" for="itemTitleInput">
<span>Item Title (উপহারের নাম ও সংক্ষেপ) *</span>
<span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">Be clear and descriptive</span>
</label>
<input class="w-full bg-surface-container-low rounded-lg px-space-md py-space-sm font-body-md text-body-md text-on-surface placeholder:text-outline focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-primary shadow-inner" id="itemTitleInput" oninput="syncPreviewTitle(this.value)" placeholder="e.g. Warm Winter Jacket, Class 10 Textbook Set..." required="" type="text" value="Men's Warm Winter Down Jacket (Size XL)"/>
<!-- Quick Pill Suggestion Chips -->
<div class="flex flex-wrap items-center gap-space-xs mt-space-xs">
<span class="font-label-sm text-label-sm text-on-surface-variant">Quick suggestions:</span>
<button class="px-space-sm py-0.5 rounded-full bg-surface-container hover:bg-surface-container-high text-on-surface-variant font-label-sm text-label-sm transition-colors" onclick="setTitle('Warm Winter Quilt / লেপ')" type="button">
                Warm Quilt / লেপ
              </button>
<button class="px-space-sm py-0.5 rounded-full bg-surface-container hover:bg-surface-container-high text-on-surface-variant font-label-sm text-label-sm transition-colors" onclick="setTitle('HSC Science Academic Books')" type="button">
                HSC Science Books
              </button>
<button class="px-space-sm py-0.5 rounded-full bg-surface-container hover:bg-surface-container-high text-on-surface-variant font-label-sm text-label-sm transition-colors" onclick="setTitle('Baby Stroller &amp; Pram (0-3 yrs)')" type="button">
                Baby Stroller
              </button>
<button class="px-space-sm py-0.5 rounded-full bg-surface-container hover:bg-surface-container-high text-on-surface-variant font-label-sm text-label-sm transition-colors" onclick="setTitle('Digital BP Monitor &amp; Pulse Oximeter')" type="button">
                Digital BP Monitor
              </button>
</div>
</div>
<!-- Category Selection -->
<div class="flex flex-col gap-space-xs">
<label class="font-label-lg text-label-lg text-on-surface flex items-center justify-between">
<span>Category (উপহারের ধরন) *</span>
<span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">Select the closest match</span>
</label>
<div class="grid grid-cols-2 sm:grid-cols-3 gap-space-xs" id="categorySelector">
<!-- Category 1 (Selected) -->
<button class="category-btn flex items-center gap-space-xs p-space-sm rounded-xl text-left transition-all bg-primary-container text-on-primary shadow-sm" onclick="selectCategory(this, 'Clothing &amp; Winter')" type="button">
<span class="material-symbols-outlined text-[20px]">dry_cleaning</span>
<div class="flex flex-col min-w-0">
<span class="font-label-md text-label-md font-semibold truncate">Warm Clothing &amp; Winter</span>
<span class="font-bilingual-hint text-[11px] opacity-90 truncate">শীতবস্ত্র ও পোশাক</span>
</div>
</button>
<!-- Category 2 -->
<button class="category-btn flex items-center gap-space-xs p-space-sm rounded-xl text-left transition-all bg-surface-container-low hover:bg-surface-container text-on-surface" onclick="selectCategory(this, 'Books &amp; Education')" type="button">
<span class="material-symbols-outlined text-primary text-[20px]">menu_book</span>
<div class="flex flex-col min-w-0">
<span class="font-label-md text-label-md font-semibold truncate">Books &amp; Education</span>
<span class="font-bilingual-hint text-[11px] text-on-surface-variant truncate">বই ও শিক্ষা উপকরণ</span>
</div>
</button>
<!-- Category 3 -->
<button class="category-btn flex items-center gap-space-xs p-space-sm rounded-xl text-left transition-all bg-surface-container-low hover:bg-surface-container text-on-surface" onclick="selectCategory(this, 'Baby &amp; Children')" type="button">
<span class="material-symbols-outlined text-primary text-[20px]">child_care</span>
<div class="flex flex-col min-w-0">
<span class="font-label-md text-label-md font-semibold truncate">Baby &amp; Children</span>
<span class="font-bilingual-hint text-[11px] text-on-surface-variant truncate">শিশু ও মাতৃত্ব</span>
</div>
</button>
<!-- Category 4 -->
<button class="category-btn flex items-center gap-space-xs p-space-sm rounded-xl text-left transition-all bg-surface-container-low hover:bg-surface-container text-on-surface" onclick="selectCategory(this, 'Healthcare &amp; Mobility')" type="button">
<span class="material-symbols-outlined text-primary text-[20px]">ecg_heart</span>
<div class="flex flex-col min-w-0">
<span class="font-label-md text-label-md font-semibold truncate">Healthcare &amp; Mobility</span>
<span class="font-bilingual-hint text-[11px] text-on-surface-variant truncate">স্বাস্থ্য ও চিকিৎসা</span>
</div>
</button>
<!-- Category 5 -->
<button class="category-btn flex items-center gap-space-xs p-space-sm rounded-xl text-left transition-all bg-surface-container-low hover:bg-surface-container text-on-surface" onclick="selectCategory(this, 'Home &amp; Kitchen')" type="button">
<span class="material-symbols-outlined text-primary text-[20px]">kitchen</span>
<div class="flex flex-col min-w-0">
<span class="font-label-md text-label-md font-semibold truncate">Home &amp; Kitchen</span>
<span class="font-bilingual-hint text-[11px] text-on-surface-variant truncate">গৃহস্থালি সরঞ্জাম</span>
</div>
</button>
<!-- Category 6 -->
<button class="category-btn flex items-center gap-space-xs p-space-sm rounded-xl text-left transition-all bg-surface-container-low hover:bg-surface-container text-on-surface" onclick="selectCategory(this, 'Digital Devices')" type="button">
<span class="material-symbols-outlined text-primary text-[20px]">devices</span>
<div class="flex flex-col min-w-0">
<span class="font-label-md text-label-md font-semibold truncate">Electronics &amp; Study</span>
<span class="font-bilingual-hint text-[11px] text-on-surface-variant truncate">ডিজিটাল ডিভাইস</span>
</div>
</button>
</div>
</div>
</div>
<!-- Section 2: Condition & Generosity Details -->
<div class="bg-surface-container-lowest rounded-2xl p-space-xl shadow-sm flex flex-col gap-space-lg">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-sm">
<span class="w-8 h-8 rounded-full bg-primary-fixed text-primary flex items-center justify-center font-bold font-title-sm text-title-sm">2</span>
<div>
<h2 class="font-title-md text-title-md text-on-surface">Condition &amp; Donor Note</h2>
<p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">ব্যবহারের অবস্থা এবং প্রাপকের জন্য আন্তরিক বার্তা</p>
</div>
</div>
<span class="bg-surface-container text-on-surface-variant px-space-sm py-space-xs rounded-full font-label-sm text-label-sm flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">favorite</span> Dignified Aid
            </span>
</div>
<!-- Segmented Condition Selector Cards -->
<div class="flex flex-col gap-space-xs">
<label class="font-label-lg text-label-lg text-on-surface">Condition (উপহারের অবস্থা) *</label>
<div class="grid grid-cols-1 sm:grid-cols-3 gap-space-sm" id="conditionGroup">
<!-- Like New (Active) -->
<button class="condition-card text-left p-space-md rounded-xl bg-primary-container text-on-primary shadow-sm transition-all flex flex-col justify-between" onclick="setCondition(this, 'Like-New / নতুনের মতো')" type="button">
<div class="flex items-center justify-between mb-space-xs">
<span class="font-title-sm text-title-sm font-semibold">Like-New</span>
<span class="material-symbols-outlined text-[18px]">verified</span>
</div>
<p class="font-bilingual-hint text-[12px] opacity-90 leading-tight">নতুনের মতো — Spotless, barely used, washed and immaculate.</p>
</button>
<!-- Gently Used -->
<button class="condition-card text-left p-space-md rounded-xl bg-surface-container-low hover:bg-surface-container text-on-surface shadow-none transition-all flex flex-col justify-between" onclick="setCondition(this, 'Gently Used / ভালো অবস্থা')" type="button">
<div class="flex items-center justify-between mb-space-xs">
<span class="font-title-sm text-title-sm font-semibold">Gently Used</span>
<span class="material-symbols-outlined text-outline text-[18px]">check_circle</span>
</div>
<p class="font-bilingual-hint text-[12px] text-on-surface-variant leading-tight">ভালো অবস্থা — Fully functional with honest minor signs of wear.</p>
</button>
<!-- Needs Minor TLC -->
<button class="condition-card text-left p-space-md rounded-xl bg-surface-container-low hover:bg-surface-container text-on-surface shadow-none transition-all flex flex-col justify-between" onclick="setCondition(this, 'Needs TLC / মেরামত উপযোগী')" type="button">
<div class="flex items-center justify-between mb-space-xs">
<span class="font-title-sm text-title-sm font-semibold">Needs Minor TLC</span>
<span class="material-symbols-outlined text-outline text-[18px]">handyman</span>
</div>
<p class="font-bilingual-hint text-[12px] text-on-surface-variant leading-tight">মেরামত উপযোগী — Usable, but benefits from quick stitching or battery.</p>
</button>
</div>
</div>
<!-- Description & Donor Backstory Note -->
<div class="flex flex-col gap-space-xs">
<div class="flex items-center justify-between">
<label class="font-label-lg text-label-lg text-on-surface" for="donorNoteInput">Gift Note &amp; Details (উপহারের বিবরণ ও বার্তা)</label>
<span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">Optional, but deeply appreciated</span>
</div>
<textarea class="w-full bg-surface-container-low rounded-lg p-space-md font-body-md text-body-md text-on-surface placeholder:text-outline focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-primary shadow-inner resize-none" id="donorNoteInput" oninput="syncPreviewDesc(this.value)" placeholder="e.g. Size XL warm down jacket, freshly laundered, very warm for northern cold wave. All zips working perfectly. Giving with sincere dua." rows="3">Size XL down jacket, freshly washed &amp; sanitized. Has sturdy windproof lining, perfect for elderly relatives or cold-wave relief in northern districts. Giving with love!</textarea>
</div>
<!-- Urgency & Intended Beneficiary Tags -->
<div class="flex flex-col gap-space-xs">
<label class="font-label-lg text-label-lg text-on-surface">Community Priority Tags (অগ্রাধিকার ট্যাগ)</label>
<div class="flex flex-wrap items-center gap-space-xs">
<label class="inline-flex items-center gap-space-xs px-space-md py-space-xs rounded-full bg-surface-container-high hover:bg-surface-container cursor-pointer transition-colors">
<input checked="" class="accent-primary rounded w-4 h-4" onchange="toggleReliefTag(this.checked)" type="checkbox"/>
<span class="font-label-sm text-label-sm text-on-surface font-medium">❄️ Cold-Wave / Winter Relief</span>
</label>
<label class="inline-flex items-center gap-space-xs px-space-md py-space-xs rounded-full bg-surface-container-low hover:bg-surface-container cursor-pointer transition-colors">
<input class="accent-primary rounded w-4 h-4" type="checkbox"/>
<span class="font-label-sm text-label-sm text-on-surface font-medium">🎓 Priority for Students / SSC</span>
</label>
<label class="inline-flex items-center gap-space-xs px-space-md py-space-xs rounded-full bg-surface-container-low hover:bg-surface-container cursor-pointer transition-colors">
<input class="accent-primary rounded w-4 h-4" type="checkbox"/>
<span class="font-label-sm text-label-sm text-on-surface font-medium">🍼 Single Parents &amp; Infants</span>
</label>
</div>
</div>
</div>
<!-- Section 3: Safe Handover & Privacy Hub -->
<div class="bg-surface-container-lowest rounded-2xl p-space-xl shadow-sm flex flex-col gap-space-lg">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-sm">
<span class="w-8 h-8 rounded-full bg-primary-fixed text-primary flex items-center justify-center font-bold font-title-sm text-title-sm">3</span>
<div>
<h2 class="font-title-md text-title-md text-on-surface">Safe Handover &amp; Fuzzy Location</h2>
<p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">নিরাপদ এলাকা ও প্রাইভেসি রক্ষা পদ্ধতি</p>
</div>
</div>
<span class="bg-primary-fixed text-on-primary-fixed px-space-sm py-space-xs rounded-full font-label-sm text-label-sm flex items-center gap-1 font-semibold">
<span class="material-symbols-outlined text-[14px]">shield</span> Privacy Active
            </span>
</div>
<!-- Privacy Callout Banner -->
<div class="bg-surface-container-low p-space-md rounded-xl flex items-start gap-space-sm">
<span class="material-symbols-outlined text-primary text-[24px] shrink-0 mt-0.5">lock</span>
<div class="flex flex-col gap-0.5">
<span class="font-label-lg text-label-lg text-on-surface font-semibold">Hiba Neighborhood Privacy Shield is On</span>
<p class="font-body-sm text-body-sm text-on-surface-variant">
                We never ask or show your exact building number, apartment, or direct phone number. Only approximate landmark zones (e.g. Dhanmondi near Rabindra Sarobar) are visible to neighbors.
              </p>
</div>
</div>
<!-- Fuzzy Geolocation Selector Grid -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-space-md">
<!-- Division -->
<div class="flex flex-col gap-space-xs">
<label class="font-label-sm text-label-sm text-on-surface-variant" for="divSelect">Division (বিভাগ)</label>
<select class="w-full bg-surface-container-low rounded-lg px-space-md py-space-sm font-body-sm text-body-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary shadow-inner" id="divSelect">
<option selected="" value="Dhaka">Dhaka (ঢাকা)</option>
<option value="Chittagong">Chittagong (চট্টগ্রাম)</option>
<option value="Sylhet">Sylhet (সিলেট)</option>
<option value="Rajshahi">Rajshahi (রাজশাহী)</option>
<option value="Khulna">Khulna (খুলনা)</option>
</select>
</div>
<!-- Thana / Area -->
<div class="flex flex-col gap-space-xs">
<label class="font-label-sm text-label-sm text-on-surface-variant" for="areaSelect">Area / Thana (থানা / এলাকা)</label>
<select class="w-full bg-surface-container-low rounded-lg px-space-md py-space-sm font-body-sm text-body-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary shadow-inner" id="areaSelect" onchange="syncLocation(this.value)">
<option selected="" value="Dhanmondi, Dhaka">Dhanmondi (ধানমন্ডি)</option>
<option value="Mirpur, Dhaka">Mirpur (মিরপুর)</option>
<option value="Uttara, Dhaka">Uttara (উত্তরা)</option>
<option value="Mohammadpur, Dhaka">Mohammadpur (মোহাম্মদপুর)</option>
<option value="Banani, Dhaka">Banani (বনানী)</option>
<option value="Old Dhaka, Dhaka">Old Dhaka (পুরান ঢাকা)</option>
</select>
</div>
<!-- Landmark / Ward -->
<div class="flex flex-col gap-space-xs">
<label class="font-label-sm text-label-sm text-on-surface-variant" for="landmarkInput">Safe Daylight Landmark (পরিচিত স্থান)</label>
<input class="w-full bg-surface-container-low rounded-lg px-space-md py-space-sm font-body-sm text-body-sm text-on-surface placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary shadow-inner" id="landmarkInput" placeholder="e.g. Near Star Kabab, Dhanmondi 2" type="text" value="Near Bengal Shilpalay / 27"/>
</div>
</div>
<!-- Handover Preferences -->
<div class="flex flex-col gap-space-sm">
<span class="font-label-lg text-label-lg text-on-surface">Supported Handover Methods (হস্তান্তরের উপায়)</span>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-space-sm">
<!-- Method 1: Public Hub -->
<label class="flex items-start gap-space-sm p-space-md rounded-xl bg-surface-container-low hover:bg-surface-container cursor-pointer transition-colors">
<input checked="" class="accent-primary rounded w-5 h-5 mt-0.5" type="checkbox"/>
<div class="flex flex-col">
<div class="flex items-center gap-1 font-label-md text-label-md text-on-surface font-semibold">
<span class="material-symbols-outlined text-[18px] text-primary">diversity_3</span>
<span>In-Person Public Hub Pickup</span>
</div>
<span class="font-bilingual-hint text-[11px] text-on-surface-variant mt-0.5">
                    প্রস্তাবিত পাবলিক স্পট — Daylight handoff near Bengal Shilpalay verified via 6-digit OTP.
                  </span>
</div>
</label>
<!-- Method 2: Subsidized Civic Courier -->
<label class="flex items-start gap-space-sm p-space-md rounded-xl bg-surface-container-low hover:bg-surface-container cursor-pointer transition-colors">
<input checked="" class="accent-primary rounded w-5 h-5 mt-0.5" type="checkbox"/>
<div class="flex flex-col">
<div class="flex items-center gap-1 font-label-md text-label-md text-on-surface font-semibold">
<span class="material-symbols-outlined text-[18px] text-primary">local_shipping</span>
<span>Civic Courier Allowed</span>
</div>
<span class="font-bilingual-hint text-[11px] text-on-surface-variant mt-0.5">
                    কুরিয়ার অনুমোদন — Recipient arranges or volunteer covers non-profit doorstep dispatch.
                  </span>
</div>
</label>
</div>
</div>
<!-- 6-Digit Handover Security Protocol Explainer -->
<div class="rounded-xl bg-surface-container-high p-space-md flex items-center justify-between gap-space-md">
<div class="flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-full bg-primary-fixed text-primary flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[22px]">pin</span>
</div>
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface font-semibold">The 6-Digit Handover PIN Guarantee</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">
                  When you meet your neighbor, ask them for their 6-digit Hiba PIN on their screen before giving the item. It closes the transaction cleanly and automatically logs your civic impact.
                </span>
</div>
</div>
<!-- Monospace visual simulation -->
<div class="hidden md:flex items-center gap-1 shrink-0 font-title-sm text-title-sm tracking-widest text-primary font-mono bg-surface-container-lowest px-space-md py-space-xs rounded-lg shadow-inner">
<span>5</span><span>8</span><span>2</span><span>•</span><span>9</span><span>1</span>
</div>
</div>
</div>
<!-- Section 4: Civic Pledge & Publish Actions -->
<div class="bg-surface-container-lowest rounded-2xl p-space-xl shadow-sm flex flex-col gap-space-lg">
<!-- Non-Commercial Pledge Checkbox -->
<label class="flex items-start gap-space-md p-space-md rounded-xl bg-primary-fixed/20 cursor-pointer">
<input checked="" class="accent-primary rounded w-5 h-5 mt-1" required="" type="checkbox"/>
<div class="flex flex-col gap-0.5">
<span class="font-label-lg text-label-lg text-on-surface font-semibold">
                Hiba Civic Anti-Commercial Charter Affirmation (নাগরিক অঙ্গীকার) *
              </span>
<p class="font-body-sm text-body-sm text-on-surface-variant">
                I solemnly affirm this item is given <strong>100% free</strong> with sincere goodwill (নিঃস্বার্থ উপহার), completely free from any hidden costs, exchange demands, or resale intent, honoring the dignity of my neighbor.
              </p>
</div>
</label>
<!-- Buttons Group -->
<div class="flex flex-col sm:flex-row items-center justify-between gap-space-md pt-space-xs">
<a class="text-on-surface-variant hover:text-on-surface font-label-lg text-label-lg px-space-md py-space-sm transition-colors flex items-center gap-1" data-path="browse-items" href="{{ route('listings.index') }}">
<span class="material-symbols-outlined text-[18px]">arrow_back</span>
<span>Cancel &amp; Discard</span>
</a>
<div class="flex items-center gap-space-sm w-full sm:w-auto">
<button class="px-space-md py-space-sm rounded-lg bg-surface-container hover:bg-surface-container-high text-on-surface font-label-lg text-label-lg transition-colors flex-1 sm:flex-initial text-center" onclick="saveDraftNotification()" type="button">
                Save Draft
              </button>
<button class="px-space-xl py-space-sm rounded-lg bg-primary hover:bg-primary-container text-on-primary font-label-lg text-label-lg shadow-md transition-all flex items-center justify-center gap-space-xs flex-1 sm:flex-initial" id="publishBtn" type="submit">
<span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">volunteer_activism</span>
<span>Publish Free Gift in 60s (উপহারটি প্রকাশ করুন)</span>
</button>
</div>
</div>
</div>
</form>
<!-- RIGHT COLUMN: Sticky Live Feed Card Preview & Trust Shield (4 Cols) -->
<aside class="lg:col-span-4 flex flex-col gap-space-lg lg:sticky lg:top-24">
<!-- Interactive Live Feed Preview Card -->
<div class="bg-surface-container-lowest rounded-2xl p-space-md shadow-md flex flex-col gap-space-md">
<div class="flex items-center justify-between pb-space-xs">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-primary text-[18px]">visibility</span>
<span class="font-label-lg text-label-lg text-on-surface font-semibold">Live Feed Preview (প্রিভিউ)</span>
</div>
<span class="font-bilingual-hint text-[11px] text-on-surface-variant">Real-time sync</span>
</div>
<!-- Feed Tile Component Simulation -->
<div class="rounded-xl overflow-hidden bg-surface-container-lowest shadow-sm flex flex-col">
<!-- Image with Badges -->
<div class="relative aspect-[4/3] w-full bg-surface-container overflow-hidden">
<img alt="Men's warm winter down jacket on display, crisp lighting, dignified presentation for mutual aid free gift platform" class="w-full h-full object-cover" data-alt="Men's warm winter down jacket on display, crisp lighting, dignified presentation for mutual aid free gift platform" id="previewImage" src="/images/2084b386c053.jpg"/>
<!-- Free Tag -->
<div class="absolute top-3 left-3 flex flex-col gap-1">
<span class="bg-primary text-on-primary px-space-sm py-0.5 rounded-full font-label-sm text-[11px] font-bold shadow-sm flex items-center gap-1">
<span class="material-symbols-outlined text-[13px]" style="font-variation-settings: 'FILL' 1;">card_giftcard</span>
<span>100% Free · হীবা</span>
</span>
<span class="bg-secondary-fixed text-on-secondary-fixed px-space-sm py-0.5 rounded-full font-label-sm text-[10px] font-semibold shadow-sm flex items-center gap-1" id="previewReliefBadge">
<span>❄️ Winter Relief</span>
</span>
</div>
<!-- Distance Pill -->
<div class="absolute bottom-3 right-3 bg-inverse-surface/85 backdrop-blur-md text-inverse-on-surface px-space-sm py-0.5 rounded-full font-label-sm text-[11px] flex items-center gap-1">
<span class="material-symbols-outlined text-[12px]">near_me</span>
<span>0.8 km away</span>
</div>
</div>
<!-- Card Body -->
<div class="p-space-md flex flex-col gap-space-xs">
<div class="flex items-center justify-between text-outline text-[12px]">
<span class="font-label-sm font-medium text-primary" id="previewCategory">Warm Clothing &amp; Winter</span>
<span class="font-label-sm bg-surface-container px-2 py-0.5 rounded" id="previewCondition">Like-New</span>
</div>
<h3 class="font-title-sm text-title-sm text-on-surface font-semibold line-clamp-2 leading-snug" id="previewTitle">
                Men's Warm Winter Down Jacket (Size XL)
              </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-2" id="previewDesc">
                Size XL down jacket, freshly washed &amp; sanitized. Has sturdy windproof lining, perfect for northern cold wave relief. Giving with love!
              </p>
<!-- Neighborhood & Landmark -->
<div class="flex items-center gap-1 text-on-surface-variant font-label-sm text-label-sm pt-space-xs">
<span class="material-symbols-outlined text-[16px] text-primary">location_on</span>
<span id="previewLocation">Dhanmondi, Dhaka</span>
<span class="text-outline">•</span>
<span class="text-outline text-[11px]">Safe Public Hub</span>
</div>
<!-- Verified Giver Signature Footer -->
<div class="mt-space-sm pt-space-sm bg-surface-container-low -mx-space-md -mb-space-md px-space-md py-space-sm flex items-center justify-between">
<div class="flex items-center gap-space-xs">
<div class="w-7 h-7 rounded-full bg-primary text-on-primary font-bold text-xs flex items-center justify-center">
                    N
                  </div>
<div class="flex flex-col">
<span class="font-label-sm text-label-sm font-semibold text-on-surface">Nusrat Jahan</span>
<span class="font-bilingual-hint text-[10px] text-primary flex items-center gap-0.5">
<span class="material-symbols-outlined text-[11px]">verified</span> Verified Neighbor
                    </span>
</div>
</div>
<div class="flex items-center gap-1 font-label-sm text-[11px] text-secondary font-semibold bg-secondary-fixed/50 px-2 py-0.5 rounded-full">
<span class="material-symbols-outlined text-[13px]">volunteer_activism</span>
<span>19 gifts</span>
</div>
</div>
</div>
</div>
<p class="font-bilingual-hint text-[12px] text-on-surface-variant text-center px-space-sm">
            This is exactly how neighbors in Dhanmondi and greater Dhaka will see your listing.
          </p>
</div>
<!-- Dignified Gifting Principles Accordion / Pillars -->
<div class="bg-surface-container-lowest rounded-2xl p-space-xl shadow-sm flex flex-col gap-space-md">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-secondary text-[20px]" style="font-variation-settings: 'FILL' 1;">handshake</span>
<h3 class="font-title-sm text-title-sm text-on-surface">Why Gifting on Hiba is Dignified</h3>
</div>
<ul class="flex flex-col gap-space-sm font-body-sm text-body-sm text-on-surface-variant">
<li class="flex items-start gap-space-xs">
<span class="material-symbols-outlined text-primary text-[18px] shrink-0 mt-0.5">check_circle</span>
<div>
<strong class="text-on-surface font-semibold">Zero Begging or Scrutiny:</strong>
<span> Neighbors express need respectfully through the platform without public degradation.</span>
</div>
</li>
<li class="flex items-start gap-space-xs">
<span class="material-symbols-outlined text-primary text-[18px] shrink-0 mt-0.5">mobile_friendly</span>
<div>
<strong class="text-on-surface font-semibold">No Phone Spam or Harassment:</strong>
<span> In-app encrypted messaging protects your phone number completely.</span>
</div>
</li>
<li class="flex items-start gap-space-xs">
<span class="material-symbols-outlined text-primary text-[18px] shrink-0 mt-0.5">pin</span>
<div>
<strong class="text-on-surface font-semibold">6-Digit Code Closes the Loop:</strong>
<span> Safe face-to-face PIN verification eliminates fraud, resale, and misallocation.</span>
</div>
</li>
<li class="flex items-start gap-space-xs">
<span class="material-symbols-outlined text-primary text-[18px] shrink-0 mt-0.5">favorite</span>
<div>
<strong class="text-on-surface font-semibold">Reciprocal Dua &amp; Thanks:</strong>
<span> Receive genuine gratitude and community blessings directly on the Gratitude Wall.</span>
</div>
</li>
</ul>
<div class="bg-surface-container-low p-space-sm rounded-xl flex items-center justify-between">
<div class="flex items-center gap-space-xs text-on-surface-variant font-label-sm text-label-sm">
<span class="material-symbols-outlined text-primary text-[16px]">support_agent</span>
<span>Need help? Ask a Steward</span>
</div>
<a class="text-primary hover:underline font-label-sm text-label-sm font-semibold" data-path="admin-portal" href="#">
              Live Chat
            </a>
</div>
</div>
<!-- Neighborhood Pulse Mini Widget -->
<div class="bg-primary-container text-on-primary rounded-2xl p-space-lg shadow-sm flex flex-col gap-space-xs">
<div class="flex items-center justify-between">
<span class="font-label-sm text-label-sm opacity-90 uppercase tracking-wider">Dhaka Division Mutual Aid</span>
<span class="material-symbols-outlined text-[18px]">trending_up</span>
</div>
<span class="font-headline-sm text-headline-sm font-bold">1,420 Free Gifts Shared</span>
<p class="font-bilingual-hint text-[12px] opacity-90">
            Dhanmondi, Mirpur &amp; Uttara neighbors have gifted 248 warm blankets and clothing sets this week.
          </p>
</div>
</aside>
</div>
</div>
<!-- Success Modal Overlay (Hidden by Default) -->
<div class="fixed inset-0 z-50 bg-inverse-surface/60 backdrop-blur-sm hidden items-center justify-center p-margin" id="publishSuccessModal">
<div class="bg-surface-container-lowest max-w-md w-full rounded-2xl p-space-xl shadow-2xl flex flex-col items-center text-center gap-space-md animate-in fade-in zoom-in-95 duration-200">
<div class="w-16 h-16 rounded-full bg-primary-fixed text-primary flex items-center justify-center">
<span class="material-symbols-outlined text-[36px]" style="font-variation-settings: 'FILL' 1;">volunteer_activism</span>
</div>
<div class="space-y-1">
<h3 class="font-headline-sm text-headline-sm text-on-surface font-semibold">Your Free Gift is Live!</h3>
<p class="font-bilingual-hint text-bilingual-hint text-primary font-medium">উপহারটি সফলভাবে প্রকাশিত হয়েছে · জাযাকাল্লাহু খাইরান</p>
<p class="font-body-md text-body-md text-on-surface-variant pt-space-xs">
          Neighbors in Dhanmondi can now respectfully view and request your gift. You will receive an in-app ping with their 6-digit confirmation code.
        </p>
</div>
<div class="w-full bg-surface-container-low p-space-md rounded-xl flex items-center justify-between text-left">
<div>
<span class="font-label-sm text-label-sm text-on-surface-variant block">Listing ID</span>
<span class="font-title-sm text-title-sm font-mono text-primary font-bold">HIBA-DH-84920</span>
</div>
<span class="bg-primary text-on-primary px-space-sm py-1 rounded-full font-label-sm text-label-sm">Active Now</span>
</div>
<div class="flex flex-col sm:flex-row gap-space-sm w-full">
<a class="flex-1 px-space-md py-space-sm rounded-lg bg-primary hover:bg-primary-container text-on-primary font-label-lg text-label-lg transition-colors text-center" data-path="browse-items" href="{{ route('listings.index') }}">
          Go to Feed
        </a>
<button class="flex-1 px-space-md py-space-sm rounded-lg bg-surface-container hover:bg-surface-container-high text-on-surface font-label-lg text-label-lg transition-colors" onclick="closeModalAndReset()" type="button">
          Give Another
        </button>
</div>
</div>
</div>
<!-- Interactive Form Syncing & Micro-Interaction Scripts -->

</div>
@endsection
