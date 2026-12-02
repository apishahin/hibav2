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
<form class="lg:col-span-8 flex flex-col gap-space-xl" id="createListingForm"
      method="POST" action="{{ route('listings.store') }}" enctype="multipart/form-data">
@csrf

{{-- A rejected form must say why — otherwise Publish looks like it did nothing. --}}
@if($errors->any())
<div class="rounded-xl bg-error-container px-space-lg py-space-md shadow-sm">
<p class="font-label-lg text-label-lg font-semibold text-on-error-container flex items-center gap-1.5">
<span class="material-symbols-outlined text-[18px]">error</span>
উপহারটি প্রকাশ করা যায়নি — {{ $errors->count() }}টি তথ্য ঠিক করতে হবে
</p>
<ul class="mt-1 list-disc pl-5 font-body-sm text-body-sm text-on-error-container">
@foreach($errors->all() as $message)
<li>{{ $message }}</li>
@endforeach
</ul>
</div>
@endif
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
<span class="font-label-sm text-label-sm text-primary font-medium" id="photoCount">0 of 6 photos</span>
</label>
<div class="grid grid-cols-2 sm:grid-cols-4 gap-space-sm">
<!-- v2 screens 20 + 49: the design's two sample thumbnails were decorative; this is the real
     uploader. Photos are compressed on the server (resized, metadata stripped, WebP) before they
     are stored, so a 9 MB phone photo lands as a few hundred KB. -->
<!-- Browser-side preview of the chosen files (nothing uploaded yet) -->
<div id="photoPreview" class="contents"></div>
<label class="rounded-xl bg-surface-container-low hover:bg-surface-container transition-colors cursor-pointer aspect-square flex flex-col items-center justify-center p-space-sm text-center group border-2 border-dashed border-outline-variant/60">
<input name="photos[]" type="file" accept="image/jpeg,image/png,image/webp" multiple class="hidden" id="photosInput" onchange="syncPhotoPreview(this)"/>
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
<input class="w-full bg-surface-container-low rounded-lg px-space-md py-space-sm font-body-md text-body-md text-on-surface placeholder:text-outline focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-primary shadow-inner {{ $errors->has('title') ? 'ring-2 ring-error' : '' }}"
       id="itemTitleInput" name="title" oninput="syncPreviewTitle(this.value)" maxlength="120" required
       placeholder="e.g. Warm Winter Jacket, Class 10 Textbook Set..." type="text" value="{{ old('title') }}"/>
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
<!-- Warm Clothing &amp; Winter -->
<label class="category-btn flex items-center gap-space-xs p-space-sm rounded-xl text-left transition-all cursor-pointer { $errors->has('category') ? 'ring-2 ring-error' : '' } { $checked ? 'bg-primary-container text-on-primary shadow-sm' : 'bg-surface-container-low hover:bg-surface-container text-on-surface' }">
<input type="radio" name="category" value="winter_warmth" class="sr-only peer" {{ old('category', 'winter_warmth') === 'winter_warmth' ? 'checked' : '' }} onchange="selectCategory(this)"/>
<span class="material-symbols-outlined text-primary text-[20px] peer-checked:text-on-primary">dry_cleaning</span>
<div class="flex flex-col min-w-0">
<span class="font-label-md text-label-md font-semibold truncate">Warm Clothing &amp; Winter</span>
<span class="font-bilingual-hint text-[11px] opacity-90 truncate">শীতবস্ত্র ও পোশাক</span>
</div>
</label>

<!-- Books &amp; Education -->
<label class="category-btn flex items-center gap-space-xs p-space-sm rounded-xl text-left transition-all cursor-pointer { $errors->has('category') ? 'ring-2 ring-error' : '' } { $checked ? 'bg-primary-container text-on-primary shadow-sm' : 'bg-surface-container-low hover:bg-surface-container text-on-surface' }">
<input type="radio" name="category" value="books_study" class="sr-only peer" {{ old('category', 'winter_warmth') === 'books_study' ? 'checked' : '' }} onchange="selectCategory(this)"/>
<span class="material-symbols-outlined text-primary text-[20px] peer-checked:text-on-primary">menu_book</span>
<div class="flex flex-col min-w-0">
<span class="font-label-md text-label-md font-semibold truncate">Books &amp; Education</span>
<span class="font-bilingual-hint text-[11px] opacity-90 truncate">বই ও শিক্ষা উপকরণ</span>
</div>
</label>

<!-- Baby &amp; Children -->
<label class="category-btn flex items-center gap-space-xs p-space-sm rounded-xl text-left transition-all cursor-pointer { $errors->has('category') ? 'ring-2 ring-error' : '' } { $checked ? 'bg-primary-container text-on-primary shadow-sm' : 'bg-surface-container-low hover:bg-surface-container text-on-surface' }">
<input type="radio" name="category" value="kids_baby" class="sr-only peer" {{ old('category', 'winter_warmth') === 'kids_baby' ? 'checked' : '' }} onchange="selectCategory(this)"/>
<span class="material-symbols-outlined text-primary text-[20px] peer-checked:text-on-primary">child_care</span>
<div class="flex flex-col min-w-0">
<span class="font-label-md text-label-md font-semibold truncate">Baby &amp; Children</span>
<span class="font-bilingual-hint text-[11px] opacity-90 truncate">শিশু ও মাতৃত্ব</span>
</div>
</label>

<!-- Healthcare &amp; Mobility -->
<label class="category-btn flex items-center gap-space-xs p-space-sm rounded-xl text-left transition-all cursor-pointer { $errors->has('category') ? 'ring-2 ring-error' : '' } { $checked ? 'bg-primary-container text-on-primary shadow-sm' : 'bg-surface-container-low hover:bg-surface-container text-on-surface' }">
<input type="radio" name="category" value="medical_mobility" class="sr-only peer" {{ old('category', 'winter_warmth') === 'medical_mobility' ? 'checked' : '' }} onchange="selectCategory(this)"/>
<span class="material-symbols-outlined text-primary text-[20px] peer-checked:text-on-primary">ecg_heart</span>
<div class="flex flex-col min-w-0">
<span class="font-label-md text-label-md font-semibold truncate">Healthcare &amp; Mobility</span>
<span class="font-bilingual-hint text-[11px] opacity-90 truncate">স্বাস্থ্য ও চিকিৎসা</span>
</div>
</label>

<!-- Home &amp; Kitchen -->
<label class="category-btn flex items-center gap-space-xs p-space-sm rounded-xl text-left transition-all cursor-pointer { $errors->has('category') ? 'ring-2 ring-error' : '' } { $checked ? 'bg-primary-container text-on-primary shadow-sm' : 'bg-surface-container-low hover:bg-surface-container text-on-surface' }">
<input type="radio" name="category" value="home_kitchen" class="sr-only peer" {{ old('category', 'winter_warmth') === 'home_kitchen' ? 'checked' : '' }} onchange="selectCategory(this)"/>
<span class="material-symbols-outlined text-primary text-[20px] peer-checked:text-on-primary">kitchen</span>
<div class="flex flex-col min-w-0">
<span class="font-label-md text-label-md font-semibold truncate">Home &amp; Kitchen</span>
<span class="font-bilingual-hint text-[11px] opacity-90 truncate">গৃহস্থালি সরঞ্জাম</span>
</div>
</label>

<!-- Electronics &amp; Study -->
<label class="category-btn flex items-center gap-space-xs p-space-sm rounded-xl text-left transition-all cursor-pointer { $errors->has('category') ? 'ring-2 ring-error' : '' } { $checked ? 'bg-primary-container text-on-primary shadow-sm' : 'bg-surface-container-low hover:bg-surface-container text-on-surface' }">
<input type="radio" name="category" value="electronics" class="sr-only peer" {{ old('category', 'winter_warmth') === 'electronics' ? 'checked' : '' }} onchange="selectCategory(this)"/>
<span class="material-symbols-outlined text-primary text-[20px] peer-checked:text-on-primary">devices</span>
<div class="flex flex-col min-w-0">
<span class="font-label-md text-label-md font-semibold truncate">Electronics &amp; Study</span>
<span class="font-bilingual-hint text-[11px] opacity-90 truncate">ডিজিটাল ডিভাইস</span>
</div>
</label>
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
<label class="condition-card cursor-pointer text-left p-space-md rounded-xl bg-primary-container text-on-primary shadow-sm transition-all flex flex-col justify-between">
<input type="radio" name="condition" value="new" class="sr-only peer" {{ old('condition', 'new') === 'new' ? 'checked' : '' }} onchange="setCondition(this)"/>
<div class="flex items-center justify-between mb-space-xs">
<span class="font-title-sm text-title-sm font-semibold">Like-New</span>
<span class="material-symbols-outlined text-[18px]">verified</span>
</div>
<p class="font-bilingual-hint text-[12px] opacity-90 leading-tight">নতুনের মতো — Spotless, barely used, washed and immaculate.</p>
</label>
<!-- Gently Used -->
<label class="condition-card cursor-pointer text-left p-space-md rounded-xl bg-surface-container-low hover:bg-surface-container text-on-surface shadow-none transition-all flex flex-col justify-between">
<input type="radio" name="condition" value="gently-used" class="sr-only peer" {{ old('condition') === 'gently-used' ? 'checked' : '' }} onchange="setCondition(this)"/>
<div class="flex items-center justify-between mb-space-xs">
<span class="font-title-sm text-title-sm font-semibold">Gently Used</span>
<span class="material-symbols-outlined text-outline text-[18px]">check_circle</span>
</div>
<p class="font-bilingual-hint text-[12px] text-on-surface-variant leading-tight">ভালো অবস্থা — Fully functional with honest minor signs of wear.</p>
</label>
<!-- Needs Minor TLC -->
<label class="condition-card cursor-pointer text-left p-space-md rounded-xl bg-surface-container-low hover:bg-surface-container text-on-surface shadow-none transition-all flex flex-col justify-between">
<input type="radio" name="condition" value="functional" class="sr-only peer" {{ old('condition') === 'functional' ? 'checked' : '' }} onchange="setCondition(this)"/>
<div class="flex items-center justify-between mb-space-xs">
<span class="font-title-sm text-title-sm font-semibold">Needs Minor TLC</span>
<span class="material-symbols-outlined text-outline text-[18px]">handyman</span>
</div>
<p class="font-bilingual-hint text-[12px] text-on-surface-variant leading-tight">মেরামত উপযোগী — Usable, but benefits from quick stitching or battery.</p>
</label>
</div>
</div>
<!-- Description & Donor Backstory Note -->
<div class="flex flex-col gap-space-xs">
<div class="flex items-center justify-between">
<label class="font-label-lg text-label-lg text-on-surface" for="donorNoteInput">Gift Note &amp; Details (উপহারের বিবরণ ও বার্তা)</label>
<span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">Required — উপহারের বিবরণ দিন</span>
</div>
<textarea class="w-full bg-surface-container-low rounded-lg p-space-md font-body-md text-body-md text-on-surface placeholder:text-outline focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-primary shadow-inner resize-none {{ $errors->has('description') ? 'ring-2 ring-error' : '' }}"
          id="donorNoteInput" name="description" oninput="syncPreviewDesc(this.value)" maxlength="1000" required rows="3"
          placeholder="e.g. Size XL warm down jacket, freshly laundered, very warm for northern cold wave. All zips working perfectly. Giving with sincere dua.">{{ old('description') }}</textarea>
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
<select name="area" required id="areaSelect" onchange="syncLocation(this.value)"
        class="w-full bg-surface-container-low rounded-lg px-space-md py-space-sm font-body-sm text-body-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary shadow-inner {{ $errors->has('area') ? 'ring-2 ring-error' : '' }}">
<option value="Dhanmondi 27" @selected(old('area') === 'Dhanmondi 27')>Dhanmondi (ধানমন্ডি)</option>
<option value="Mirpur 10" @selected(old('area') === 'Mirpur 10')>Mirpur (মিরপুর)</option>
<option value="Uttara Sector 7" @selected(old('area') === 'Uttara Sector 7')>Uttara (উত্তরা)</option>
<option value="Mohammadpur" @selected(old('area') === 'Mohammadpur')>Mohammadpur (মোহাম্মদপুর)</option>
<option value="Banani" @selected(old('area') === 'Banani')>Banani (বনানী)</option>
<option value="Old Dhaka" @selected(old('area') === 'Old Dhaka')>Old Dhaka (পুরান ঢাকা)</option>
</select>
</div>
<!-- Landmark / Ward -->
<div class="flex flex-col gap-space-xs">
<label class="font-label-sm text-label-sm text-on-surface-variant" for="landmarkInput">Safe Daylight Landmark (পরিচিত স্থান)</label>
<input class="w-full bg-surface-container-low rounded-lg px-space-md py-space-sm font-body-sm text-body-sm text-on-surface placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary shadow-inner" id="landmarkInput" placeholder="e.g. Near Star Kabab, Dhanmondi 2" type="text" value="Near Bengal Shilpalay / 27"/>
</div>
</div>
<!-- Safe Hub (the handover PIN happens here, so the listing has to name one) -->
<div class="flex flex-col gap-space-xs">
<label class="font-label-sm text-label-sm text-on-surface-variant" for="safe_hub_id">Safe Hub for handover (নিরাপদ হাব) *</label>
<select name="safe_hub_id" id="safe_hub_id" required
        class="w-full bg-surface-container-low rounded-lg px-space-md py-space-sm font-body-sm text-body-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary shadow-inner {{ $errors->has('safe_hub_id') ? 'ring-2 ring-error' : '' }}">
@foreach($hubs as $hub)
<option value="{{ $hub->id }}" @selected((int) old('safe_hub_id') === $hub->id)>{{ $hub->name_en }}{{ $hub->ward ? ' • '.$hub->ward->name_en : '' }}</option>
@endforeach
</select>
<p class="font-bilingual-hint text-[11px] text-on-surface-variant">সব হস্তান্তর দিনের আলোয় পাবলিক সেফ হাবে হবে।</p>
</div>
<!-- Handover Preferences -->
<div class="flex flex-col gap-space-sm">
<span class="font-label-lg text-label-lg text-on-surface">Supported Handover Methods (হস্তান্তরের উপায়)</span>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-space-sm">
<!-- Method 1: Public Hub -->
<label class="flex items-start gap-space-sm p-space-md rounded-xl bg-surface-container-low hover:bg-surface-container cursor-pointer transition-colors">
<input type="radio" name="handover_mode" value="pickup" class="accent-primary rounded w-5 h-5 mt-0.5" {{ old('handover_mode', 'pickup') === 'pickup' ? 'checked' : '' }}/>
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
<input type="radio" name="handover_mode" value="courier" class="accent-primary rounded w-5 h-5 mt-0.5" {{ old('handover_mode') === 'courier' ? 'checked' : '' }}/>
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
<input name="consent" value="1" {{ old('consent', '1') ? 'checked' : '' }} class="accent-primary rounded w-5 h-5 mt-1" required type="checkbox"/>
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
<button class="px-space-xl py-space-sm rounded-lg bg-primary hover:bg-primary-container text-on-primary font-label-lg text-label-lg shadow-md transition-all flex items-center justify-center gap-space-xs flex-1 sm:flex-initial"
        id="publishBtn" type="submit">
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
                    {{ auth()->user()?->avatarGlyph() ?? 'হ' }}
                  </div>
<div class="flex flex-col">
<span class="font-label-sm text-label-sm font-semibold text-on-surface">{{ auth()->user()?->name ?? 'প্রতিবেশী' }}</span>
<span class="font-bilingual-hint text-[10px] text-primary flex items-center gap-0.5">
<span class="material-symbols-outlined text-[11px]">verified</span> {{ auth()->user()?->trust_label ?? (auth()->user()?->area ?? 'Hiba সদস্য') }}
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
<a class="text-primary hover:underline font-label-sm text-label-sm font-semibold" href="{{ route('messages.index') }}">
              স্টুয়ার্ডকে বার্তা
            </a>
</div>
</div>
<!-- Neighborhood Pulse Mini Widget -->
<div class="bg-primary-container text-on-primary rounded-2xl p-space-lg shadow-sm flex flex-col gap-space-xs">
<div class="flex items-center justify-between">
<span class="font-label-sm text-label-sm opacity-90 uppercase tracking-wider">Dhaka Division Mutual Aid</span>
<span class="material-symbols-outlined text-[18px]">trending_up</span>
</div>
{{-- Counted from listings, not a slogan: the old card claimed 1,420 gifts and 248 blankets. --}}
          <span class="font-headline-sm text-headline-sm font-bold">{{ $pulse['open'] }} {{ $pulse['open'] === 1 ? 'Gift' : 'Gifts' }} Open Now</span>
          <p class="font-bilingual-hint text-[12px] opacity-90">
            {{ $pulse['givers'] }} {{ $pulse['givers'] === 1 ? 'neighbour has' : 'neighbours have' }} listed something here · {{ $pulse['handed'] }} handed over so far.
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
<a href="{{ route('listings.create') }}" class="flex-1 px-space-md py-space-sm rounded-lg bg-surface-container hover:bg-surface-container-high text-on-surface font-label-lg text-label-lg transition-colors text-center">
          আরেকটি উপহার দিন
        </a>
</div>
</div>
</div>
@if(session('status'))
{{-- Confirmation card: shown only after a real POST succeeded, never on a click. --}}
<meta name="listing-published" content="{{ session('status') }}"/>
@endif
<!-- Interactive Form Syncing & Micro-Interaction Scripts -->
<script>
// Category / condition buttons: the real value lives in a hidden radio, so the server
// receives what the member actually clicked.
function paintGroup(root, activeClass, idleClass) {
    root.querySelectorAll('.category-btn, .condition-card').forEach(function (el) {
        var on = el.querySelector('input:checked');
        el.classList.toggle('bg-primary-container', !!on);
        el.classList.toggle('text-on-primary', !!on);
        el.classList.toggle('shadow-sm', !!on);
        el.classList.toggle('bg-surface-container-low', !on);
        el.classList.toggle('text-on-surface', !on);
    });
}
function selectCategory(input) { paintGroup(document.getElementById('createListingForm')); }
function setCondition(input) { paintGroup(document.getElementById('createListingForm')); }

function setTitle(value) {
    var field = document.getElementById('itemTitleInput');
    field.value = value;
    syncPreviewTitle(value);
}
function syncPreviewTitle(value) {
    var out = document.getElementById('previewTitle');
    if (out) out.textContent = value || 'Your gift title appears here';
}
function syncPreviewDesc(value) {
    var out = document.getElementById('previewDesc');
    if (out) out.textContent = value || 'Your note to neighbours appears here.';
}
function syncLocation(value) {
    var out = document.getElementById('previewLocation');
    if (out) out.textContent = value || 'Area shown to neighbours';
}

// Local preview of the chosen photos — nothing has been uploaded at this point.
function syncPhotoPreview(input) {
    var grid = document.getElementById('photoPreview');
    var counter = document.getElementById('photoCount');
    grid.innerHTML = '';
    var files = Array.prototype.slice.call(input.files || []).slice(0, 6);
    if (files.length > 6) {
        alert('Up to 6 photos per listing — the first 6 will be sent.');
    }
    files.forEach(function (file, i) {
        var wrap = document.createElement('div');
        wrap.className = 'relative rounded-xl overflow-hidden shadow-sm aspect-square bg-surface-container';
        var img = document.createElement('img');
        img.className = 'w-full h-full object-cover';
        img.alt = 'Selected photo ' + (i + 1);
        img.src = URL.createObjectURL(file);
        var tag = document.createElement('div');
        tag.className = 'absolute top-2 left-2 bg-primary text-on-primary px-2 py-0.5 rounded-full font-label-sm text-[10px] font-semibold';
        tag.textContent = i === 0 ? 'Cover · প্রধান ছবি' : 'Photo ' + (i + 1);
        wrap.appendChild(img);
        wrap.appendChild(tag);
        grid.appendChild(wrap);
    });
    // the live feed preview card should show the member's own cover photo
    var cover = document.getElementById('previewImage');
    if (cover && files[0]) { cover.src = URL.createObjectURL(files[0]); }
    counter.textContent = files.length + ' of 6 photos';
    if (files.length >= 6) { input.value = ''; }  // keep room for exactly six
}
function saveDraftNotification() {
    alert('Drafts are not stored in this build — press Publish to post the gift, or Cancel to leave.');
}
</script>

</div>
@endsection
