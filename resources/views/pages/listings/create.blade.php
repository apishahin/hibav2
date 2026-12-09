@extends('layouts.app')

@section('title', 'Post a Free Item · Hiba')

@section('content')
@php
    /*
     | ধাপ A6 — resume a draft.
     |
     | Old input wins: a form that was just rejected must come back exactly as it was typed, not
     | as it was saved an hour ago. Otherwise the draft fills the gaps — and only fields that are
     | still empty, so a draft can never overwrite what the member is looking at.
     */
    $draftPayload = $draft?->payload ?? [];
    $val = function (string $key, $fallback = null) use ($draftPayload) {
        $old = old($key);

        return $old !== null && $old !== '' ? $old : ($draftPayload[$key] ?? $fallback);
    };
    $resumeStep = old('_step') ? (int) old('_step') : (int) ($draft->step ?? 1);

    // ধাপ A6: the steward decides what this form asks. A field that is off is not drawn at all —
    // and not required either (the controller asks the same class before validating).
    $show = fn (string $field) => $form['fields'][$field]['on'] ?? true;
    $need = fn (string $field) => $form['fields'][$field]['required'] ?? false;

@endphp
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
<span>Three short steps. We protect your privacy — your exact house address and phone number are never made public.</span>
</p>
</div>
<!-- ধাপ A6 — the step indicator is the step machine: each chip names a real step, the current
     one is filled, and pressing a chip goes back to a step already reached. -->
<div class="bg-surface-container-lowest p-space-sm rounded-xl shadow-sm flex flex-wrap items-center gap-space-sm shrink-0 max-w-full" data-step-chips>
@php $stepNames = [1 => ['কী দিচ্ছেন', 'The gift'], 2 => ['কোথায় ও কীভাবে', 'Where & how'], 3 => ['নিশ্চিত করে প্রকাশ', 'Publish']]; @endphp
@foreach($stepNames as $n => [$bn, $en])
<button type="button" data-step-chip="{{ $n }}"
        class="flex items-center gap-space-xs px-space-sm py-space-xs rounded-lg font-label-sm text-label-sm transition-colors {{ $n === 1 ? 'bg-primary-container text-on-primary' : 'text-on-surface-variant hover:bg-surface-container' }}">
<span class="w-5 h-5 rounded-full flex items-center justify-center font-bold text-[11px] {{ $n === 1 ? 'bg-on-primary text-primary' : 'bg-surface-container-high text-on-surface-variant' }}" data-step-chip-num>{{ $n }}</span>
<span>{{ $bn }}</span>
<span class="font-bilingual-hint text-[10px] opacity-70 hidden sm:inline">{{ $en }}</span>
</button>
@if($n < 3)
<span class="material-symbols-outlined text-outline text-[16px]">chevron_right</span>
@endif
@endforeach
</div>
</section>
<!-- 2-Column Responsive Workspace Grid -->
<div class="max-w-[1280px] mx-auto px-margin py-space-xl w-full">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter items-start">
<!-- LEFT COLUMN: The 60-Second Smart Form (8 Cols) -->
<form class="lg:col-span-8 flex flex-col gap-space-xl pb-28 lg:pb-0" id="createListingForm"
      method="POST" action="{{ route('listings.store') }}" enctype="multipart/form-data"
      data-resume-step="{{ $resumeStep }}" data-photo-min="{{ $form['photo_min'] }}"
      data-draft-url="{{ $form['draft_on'] ? route('listings.draft.save') : '' }}">
@csrf

@if($draft && ! $errors->any())
{{-- A draft that exists is offered, not applied silently: the member decides whether this is the
     same gift they came back for. --}}
<div class="rounded-xl bg-secondary-fixed/40 px-space-lg py-space-md shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-space-sm" data-draft-banner>
<div class="flex items-start gap-space-sm">
<span class="material-symbols-outlined text-secondary text-[20px] shrink-0 mt-0.5">history</span>
<div class="flex flex-col">
<span class="font-label-lg text-label-lg text-on-surface font-semibold">আপনার একটি অসম্পূর্ণ খসড়া আছে</span>
<p class="font-body-sm text-body-sm text-on-surface-variant">
    {{ \App\Support\Lang::date($draft->updated_at, 'short') }} · {{ count($draftPayload) }}টি ঘর ভরা · ধাপ {{ \App\Support\Lang::number($draft->step) }} থেকে শুরু হবে
</p>
</div>
</div>
<button type="button" data-draft-discard="{{ route('listings.draft.discard') }}"
        class="shrink-0 font-label-md text-label-md text-on-surface-variant hover:text-error px-space-sm py-1.5 rounded-lg hover:bg-surface-container flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">delete</span>
নতুন করে শুরু
</button>
</div>
@endif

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
<!-- ═══════════ STEP 1 — কী দিচ্ছেন (the gift itself) ═══════════ -->
<div data-step-panel="1" class="flex flex-col gap-space-xl">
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
@if($show('photos')){{-- photos --}}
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
@endif{{-- /photos --}}
@if($show('title')){{-- title --}}
<!-- Item Title & Quick Bilingual Suggestion Chips -->
<div class="flex flex-col gap-space-xs">
<label class="font-label-lg text-label-lg text-on-surface flex items-center justify-between" for="itemTitleInput">
<span>Item Title (উপহারের নাম ও সংক্ষেপ){{ $need('title') ? ' *' : '' }}</span>
<span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant" id="titleCount" data-count-for="itemTitleInput" aria-live="polite">Be clear and descriptive</span>
</label>
<input class="w-full bg-surface-container-low rounded-lg px-space-md py-space-sm font-body-md text-body-md text-on-surface placeholder:text-outline focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-primary shadow-inner {{ $errors->has('title') ? 'ring-2 ring-error' : '' }}"
       id="itemTitleInput" name="title" oninput="syncPreviewTitle(this.value)" maxlength="120" required
       inputmode="text" autocomplete="off" spellcheck="true" dir="auto"
       placeholder="e.g. Warm Winter Jacket, Class 10 Textbook Set..." type="text" value="{{ $val('title') }}"/>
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
@endif{{-- /title --}}
@if($show('category')){{-- category --}}
<!-- Category Selection -->
<div class="flex flex-col gap-space-xs">
<label class="font-label-lg text-label-lg text-on-surface flex items-center justify-between">
<span>Category (উপহারের ধরন) *</span>
<span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">Select the closest match</span>
</label>
<div class="grid grid-cols-2 sm:grid-cols-3 gap-space-xs" id="categorySelector">
<!-- Warm Clothing &amp; Winter -->
<label class="category-btn flex items-center gap-space-xs p-space-sm rounded-xl text-left transition-all cursor-pointer { $errors->has('category') ? 'ring-2 ring-error' : '' } { $checked ? 'bg-primary-container text-on-primary shadow-sm' : 'bg-surface-container-low hover:bg-surface-container text-on-surface' }">
<input type="radio" name="category" value="winter_warmth" class="sr-only peer" {{ ($val('category') ?? 'winter_warmth') === 'winter_warmth' ? 'checked' : '' }} onchange="selectCategory(this)"/>
<span class="material-symbols-outlined text-primary text-[20px] peer-checked:text-on-primary">dry_cleaning</span>
<div class="flex flex-col min-w-0">
<span class="font-label-md text-label-md font-semibold truncate">Warm Clothing &amp; Winter</span>
<span class="font-bilingual-hint text-[11px] opacity-90 truncate">শীতবস্ত্র ও পোশাক</span>
</div>
</label>

<!-- Books &amp; Education -->
<label class="category-btn flex items-center gap-space-xs p-space-sm rounded-xl text-left transition-all cursor-pointer { $errors->has('category') ? 'ring-2 ring-error' : '' } { $checked ? 'bg-primary-container text-on-primary shadow-sm' : 'bg-surface-container-low hover:bg-surface-container text-on-surface' }">
<input type="radio" name="category" value="books_study" class="sr-only peer" {{ $val('category') === 'books_study' ? 'checked' : '' }} onchange="selectCategory(this)"/>
<span class="material-symbols-outlined text-primary text-[20px] peer-checked:text-on-primary">menu_book</span>
<div class="flex flex-col min-w-0">
<span class="font-label-md text-label-md font-semibold truncate">Books &amp; Education</span>
<span class="font-bilingual-hint text-[11px] opacity-90 truncate">বই ও শিক্ষা উপকরণ</span>
</div>
</label>

<!-- Baby &amp; Children -->
<label class="category-btn flex items-center gap-space-xs p-space-sm rounded-xl text-left transition-all cursor-pointer { $errors->has('category') ? 'ring-2 ring-error' : '' } { $checked ? 'bg-primary-container text-on-primary shadow-sm' : 'bg-surface-container-low hover:bg-surface-container text-on-surface' }">
<input type="radio" name="category" value="kids_baby" class="sr-only peer" {{ $val('category') === 'kids_baby' ? 'checked' : '' }} onchange="selectCategory(this)"/>
<span class="material-symbols-outlined text-primary text-[20px] peer-checked:text-on-primary">child_care</span>
<div class="flex flex-col min-w-0">
<span class="font-label-md text-label-md font-semibold truncate">Baby &amp; Children</span>
<span class="font-bilingual-hint text-[11px] opacity-90 truncate">শিশু ও মাতৃত্ব</span>
</div>
</label>

<!-- Healthcare &amp; Mobility -->
<label class="category-btn flex items-center gap-space-xs p-space-sm rounded-xl text-left transition-all cursor-pointer { $errors->has('category') ? 'ring-2 ring-error' : '' } { $checked ? 'bg-primary-container text-on-primary shadow-sm' : 'bg-surface-container-low hover:bg-surface-container text-on-surface' }">
<input type="radio" name="category" value="medical_mobility" class="sr-only peer" {{ $val('category') === 'medical_mobility' ? 'checked' : '' }} onchange="selectCategory(this)"/>
<span class="material-symbols-outlined text-primary text-[20px] peer-checked:text-on-primary">ecg_heart</span>
<div class="flex flex-col min-w-0">
<span class="font-label-md text-label-md font-semibold truncate">Healthcare &amp; Mobility</span>
<span class="font-bilingual-hint text-[11px] opacity-90 truncate">স্বাস্থ্য ও চিকিৎসা</span>
</div>
</label>

<!-- Home &amp; Kitchen -->
<label class="category-btn flex items-center gap-space-xs p-space-sm rounded-xl text-left transition-all cursor-pointer { $errors->has('category') ? 'ring-2 ring-error' : '' } { $checked ? 'bg-primary-container text-on-primary shadow-sm' : 'bg-surface-container-low hover:bg-surface-container text-on-surface' }">
<input type="radio" name="category" value="home_kitchen" class="sr-only peer" {{ $val('category') === 'home_kitchen' ? 'checked' : '' }} onchange="selectCategory(this)"/>
<span class="material-symbols-outlined text-primary text-[20px] peer-checked:text-on-primary">kitchen</span>
<div class="flex flex-col min-w-0">
<span class="font-label-md text-label-md font-semibold truncate">Home &amp; Kitchen</span>
<span class="font-bilingual-hint text-[11px] opacity-90 truncate">গৃহস্থালি সরঞ্জাম</span>
</div>
</label>

<!-- Electronics &amp; Study -->
<label class="category-btn flex items-center gap-space-xs p-space-sm rounded-xl text-left transition-all cursor-pointer { $errors->has('category') ? 'ring-2 ring-error' : '' } { $checked ? 'bg-primary-container text-on-primary shadow-sm' : 'bg-surface-container-low hover:bg-surface-container text-on-surface' }">
<input type="radio" name="category" value="electronics" class="sr-only peer" {{ $val('category') === 'electronics' ? 'checked' : '' }} onchange="selectCategory(this)"/>
<span class="material-symbols-outlined text-primary text-[20px] peer-checked:text-on-primary">devices</span>
<div class="flex flex-col min-w-0">
<span class="font-label-md text-label-md font-semibold truncate">Electronics &amp; Study</span>
<span class="font-bilingual-hint text-[11px] opacity-90 truncate">ডিজিটাল ডিভাইস</span>
</div>
</label>
</div>
</div>
</div>
@endif{{-- /category --}}
<!-- Condition & note — still about the item, so still step 1 -->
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
@if($show('condition')){{-- condition --}}
<label class="font-label-lg text-label-lg text-on-surface">Condition (উপহারের অবস্থা) @if($need('condition'))*@endif</label>
<div class="grid grid-cols-1 sm:grid-cols-3 gap-space-sm" id="conditionGroup">
<!-- Like New (Active) -->
<label class="condition-card cursor-pointer text-left p-space-md rounded-xl bg-primary-container text-on-primary shadow-sm transition-all flex flex-col justify-between">
<input type="radio" name="condition" value="new" class="sr-only peer" {{ ($val('condition') ?? 'new') === 'new' ? 'checked' : '' }} onchange="setCondition(this)"/>
<div class="flex items-center justify-between mb-space-xs">
<span class="font-title-sm text-title-sm font-semibold">Like-New</span>
<span class="material-symbols-outlined text-[18px]">verified</span>
</div>
<p class="font-bilingual-hint text-[12px] opacity-90 leading-tight">নতুনের মতো — Spotless, barely used, washed and immaculate.</p>
</label>
<!-- Gently Used -->
<label class="condition-card cursor-pointer text-left p-space-md rounded-xl bg-surface-container-low hover:bg-surface-container text-on-surface shadow-none transition-all flex flex-col justify-between">
<input type="radio" name="condition" value="gently-used" class="sr-only peer" {{ $val('condition') === 'gently-used' ? 'checked' : '' }} onchange="setCondition(this)"/>
<div class="flex items-center justify-between mb-space-xs">
<span class="font-title-sm text-title-sm font-semibold">Gently Used</span>
<span class="material-symbols-outlined text-outline text-[18px]">check_circle</span>
</div>
<p class="font-bilingual-hint text-[12px] text-on-surface-variant leading-tight">ভালো অবস্থা — Fully functional with honest minor signs of wear.</p>
</label>
<!-- Needs Minor TLC -->
<label class="condition-card cursor-pointer text-left p-space-md rounded-xl bg-surface-container-low hover:bg-surface-container text-on-surface shadow-none transition-all flex flex-col justify-between">
<input type="radio" name="condition" value="functional" class="sr-only peer" {{ $val('condition') === 'functional' ? 'checked' : '' }} onchange="setCondition(this)"/>
<div class="flex items-center justify-between mb-space-xs">
<span class="font-title-sm text-title-sm font-semibold">Needs Minor TLC</span>
<span class="material-symbols-outlined text-outline text-[18px]">handyman</span>
</div>
<p class="font-bilingual-hint text-[12px] text-on-surface-variant leading-tight">মেরামত উপযোগী — Usable, but benefits from quick stitching or battery.</p>
</label>
</div>
@endif{{-- /condition --}}
</div>
<!-- Description & Donor Backstory Note -->
@if($show('description')){{-- description --}}
<div class="flex flex-col gap-space-xs">
<div class="flex items-center justify-between">
<label class="font-label-lg text-label-lg text-on-surface" for="donorNoteInput">Gift Note &amp; Details (উপহারের বিবরণ ও বার্তা)</label>
<span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant" id="descCount" data-count-for="donorNoteInput" aria-live="polite">{{ $need('description') ? 'Required — উপহারের বিবরণ দিন' : 'Optional — ইচ্ছা হলে লিখুন' }}</span>
</div>
<textarea class="w-full bg-surface-container-low rounded-lg p-space-md font-body-md text-body-md text-on-surface placeholder:text-outline focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-primary shadow-inner resize-none {{ $errors->has('description') ? 'ring-2 ring-error' : '' }}"
          id="donorNoteInput" name="description" oninput="syncPreviewDesc(this.value)" maxlength="1000" required rows="3"
          autocomplete="off" spellcheck="true" dir="auto"
          placeholder="e.g. Size XL warm down jacket, freshly laundered, very warm for northern cold wave. All zips working perfectly. Giving with sincere dua.">{{ $val('description') }}</textarea>
@endif{{-- /description --}}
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
</div><!-- ═══════════ end STEP 1 ═══════════ -->

<!-- ═══════════ STEP 2 — কোথায় ও কীভাবে (where and how) ═══════════ -->
<div data-step-panel="2" class="hidden flex-col gap-space-xl">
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

<!-- Location tree (ধাপ B) — division → district → upazila → union/pourashava, plus
     auto-detect and a typed-name search. The free-text area trio that used to sit here
     was three dead selects (none had a name, so none of them posted). -->
@if($show('location'))
<div class="flex flex-col gap-space-sm">
<x-location-picker :chain="$chain" />
<p class="font-bilingual-hint text-[11px] text-on-surface-variant">
    এলাকা না মিললে হাতে বেছে নিন — আপনার সঠিক ঠিকানা বা বাসা নম্বর কখনো প্রকাশ করা হয় না।
</p>
</div>
@endif

<!-- Safe Hub (the handover PIN happens here, so the listing has to name one) -->
@if($show('safe_hub_id'))
<div class="flex flex-col gap-space-sm">
{{-- ধাপ B2: the hub follows the area above. Nearest first, pre-selected, changeable. --}}
<x-hub-picker :payload="$hubPayload" :selected="$val('safe_hub_id')" />
<p class="font-bilingual-hint text-[11px] text-on-surface-variant">সব হস্তান্তর দিনের আলোয় পাবলিক সেফ হাবে হবে।</p>
</div>
@endif

{{-- ধাপ C: the donor sets how long the gift stays public. Expiry is not silent:
     the button that brings it back lives on the gift's own manage screen. --}}
@if($show('visible_days'))
<div class="flex flex-col gap-space-xs">
<label class="flex flex-col gap-1">
    <span class="font-label-sm text-label-sm text-on-surface-variant">কত দিন তালিকায় থাকবে</span>
    <select name="visible_days" class="h-11 w-full rounded-lg bg-surface-container-low px-3 font-body-sm text-body-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary">
        @foreach([3, 7, 14, 30, 60] as $days)
            <option value="{{ $days }}" @selected((int) $val('visible_days', \App\Support\HandoverPolicy::expiryDays()) === $days)>
                {{ $days }} দিন{{ $days === \App\Support\HandoverPolicy::expiryDays() ? ' (স্টুয়ার্ডের ডিফল্ট)' : '' }}
            </option>
        @endforeach
    </select>
    <span class="font-bilingual-hint text-[11px] text-on-surface-variant">
        এর মধ্যে কেউ না নিলে তালিকা থেকে নিজে থেকেই সরে যাবে — পরে “সময় বাড়ান” দিয়ে আবার লাইভ করতে পারবেন।
    </span>
</label>
{{-- ধাপ C: the exact date, so "7 days" is not something the giver has to count on their fingers. --}}
<span class="font-label-sm text-label-sm text-primary flex items-center gap-1" data-expiry-note>
<span class="material-symbols-outlined text-[15px]">event</span>
<span data-expiry-date>{{ \App\Support\Lang::date(now()->addDays(\App\Support\HandoverPolicy::expiryDays()), 'long') }} পর্যন্ত তালিকায় থাকবে</span>
</span>
</div>
@endif

<!-- Handover Preferences -->
@if($show('handover_mode'))
<div class="flex flex-col gap-space-sm">
<span class="font-label-lg text-label-lg text-on-surface">Supported Handover Methods (হস্তান্তরের উপায়)</span>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-space-sm">
<!-- Method 1: Public Hub -->
<label class="flex items-start gap-space-sm p-space-md rounded-xl bg-surface-container-low hover:bg-surface-container cursor-pointer transition-colors">
<input type="radio" name="handover_mode" value="pickup" class="accent-primary rounded w-5 h-5 mt-0.5" {{ ($val('handover_mode') ?? 'pickup') === 'pickup' ? 'checked' : '' }}/>
<div class="flex flex-col">
<div class="flex items-center gap-1 font-label-md text-label-md text-on-surface font-semibold">
<span class="material-symbols-outlined text-[18px] text-primary">diversity_3</span>
<span>In-Person Public Hub Pickup</span>
</div>
<span class="font-bilingual-hint text-[11px] text-on-surface-variant mt-0.5">
                    প্রস্তাবিত পাবলিক স্পট — Daylight handoff at the safe hub, closed with a 6-digit PIN.
                  </span>
</div>
</label>
<!-- Method 2: Subsidized Civic Courier -->
<label class="flex items-start gap-space-sm p-space-md rounded-xl bg-surface-container-low hover:bg-surface-container cursor-pointer transition-colors">
<input type="radio" name="handover_mode" value="courier" class="accent-primary rounded w-5 h-5 mt-0.5" {{ $val('handover_mode') === 'courier' ? 'checked' : '' }}/>
<div class="flex flex-col">
<div class="flex items-center gap-1 font-label-md text-label-md text-on-surface font-semibold">
<span class="material-symbols-outlined text-[18px] text-primary">local_shipping</span>
<span>Civic Courier Allowed</span>
</div>
<span class="font-bilingual-hint text-[11px] text-on-surface-variant mt-0.5">
                    কুরিয়ার অনুমোদন — Recipient arranges or volunteer covers non-profit doorstep dispatch.
                  </span>
</div>
</label>
</div>
</div>
@endif

<!-- 6-Digit Handover Security Protocol Explainer -->
@if($show('pin_note'))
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
@endif
</div><!-- /handover card -->
</div><!-- ═══════════ end STEP 2 ═══════════ -->

<!-- ═══════════ STEP 3 — নিশ্চিত করে প্রকাশ (check, then publish) ═══════════ -->
<div data-step-panel="3" class="hidden flex-col gap-space-xl">
<div class="bg-surface-container-lowest rounded-2xl p-space-xl shadow-sm flex flex-col gap-space-lg">
<!-- Non-Commercial Pledge Checkbox -->
@if(! $show('consent'))
{{-- A steward hid the pledge: the promise still binds the listing, it just is not asked twice. --}}
<input type="hidden" name="consent" value="1"/>
@endif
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
<!-- ধাপ A6 — what will actually be published, read back before it is published.
     The old third step was a checkbox and a button: the first time a giver saw their own
     listing as a whole was after it was live. This panel is filled by the step machine from
     the real inputs, so it cannot drift from what is in the form. -->
<div id="reviewSummary" class="flex flex-col gap-space-sm"></div>

<!-- Buttons Group -->
<div class="flex flex-col-reverse sm:flex-row items-center justify-between gap-space-md pt-space-xs">
<a class="text-on-surface-variant hover:text-on-surface font-label-lg text-label-lg px-space-md py-space-sm transition-colors flex items-center gap-1" data-path="browse-items" href="{{ route('listings.index') }}">
<span class="material-symbols-outlined text-[18px]">arrow_back</span>
<span>Cancel &amp; Discard</span>
</a>
<div class="flex items-center gap-space-sm w-full sm:w-auto">

<button class="px-space-xl py-space-sm rounded-lg bg-primary hover:bg-primary-container text-on-primary font-label-lg text-label-lg shadow-md transition-all flex items-center justify-center gap-space-xs flex-1 sm:flex-initial"
        id="publishBtn" type="submit">
<span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">volunteer_activism</span>
<span>Publish Free Gift (উপহারটি প্রকাশ করুন)</span>
</button>
</div>
</div>
</div><!-- /publish card -->
</div><!-- ═══════════ end STEP 3 ═══════════ -->

{{-- The step bar: Back / Next, and a plain count of where you are. Sticky on phones so a giver
     never has to scroll to the bottom of an 8-screen form to move on. --}}
<div class="fixed lg:sticky inset-x-0 lg:inset-x-auto bottom-[calc(4rem+env(safe-area-inset-bottom,0px))] lg:bottom-0 z-40 lg:z-30 bg-surface/95 backdrop-blur-lg border-t border-outline-variant/40 lg:border-0 lg:bg-transparent px-margin lg:px-0 py-space-sm flex items-center justify-between gap-space-sm" data-step-bar>
<button type="button" class="inline-flex items-center gap-1 h-11 px-space-md rounded-lg bg-surface-container text-on-surface font-label-lg text-label-lg disabled:opacity-40" data-step-prev disabled>
<span class="material-symbols-outlined text-[18px]">arrow_back</span>
<span>আগের ধাপ</span>
</button>
@if($form['draft_on'])
{{-- Always reachable: a giver who gives up half-way keeps the work without hunting for a
     button that only exists on the last step. With drafts switched off in the panel this
     button is not drawn at all — a button that always says "not saved" is a lie with a label. --}}
<button type="button" class="inline-flex items-center gap-1 h-11 px-space-md rounded-lg bg-surface-container text-on-surface font-label-md text-label-md" data-save-draft data-draft-button>
<span class="material-symbols-outlined text-[18px]">save</span>
<span class="hidden sm:inline">খসড়া</span>
</button>
@endif
<span class="font-label-sm text-label-sm text-on-surface-variant" data-step-count>ধাপ ১ / ৩</span>
<button type="button" class="inline-flex items-center gap-1 h-11 px-space-lg rounded-lg bg-primary text-on-primary font-label-lg text-label-lg" data-step-next>
<span>পরের ধাপ</span>
<span class="material-symbols-outlined text-[18px]">arrow_forward</span>
</button>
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
<!-- Area Pill — ধাপ E: the preview card used to advertise "0.8 km away" next to a picker
     that had never measured anything. It now shows the area the member actually picked. -->
<div class="absolute bottom-3 right-3 bg-inverse-surface/85 backdrop-blur-md text-inverse-on-surface px-space-sm py-0.5 rounded-full font-label-sm text-[11px] flex items-center gap-1">
<span class="material-symbols-outlined text-[12px]">location_on</span>
<span id="previewLocation">এলাকা বাছুন · Area</span>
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
<span class="material-symbols-outlined text-[11px]">verified</span> {!! auth()->user()?->trustLine() ?? 'Hiba সদস্য' !!}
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
// The preview card follows the tree picker's deepest selection, so the card on the right
// shows the area that will actually be published.
function syncLocationPreview() {
    var out = document.getElementById('previewLocation');
    if (!out) return;
    var picker = document.querySelector('.location-picker');
    var chosen = picker ? picker.querySelector('select[data-lp]:not(:disabled)') : null;
    var labels = [];
    picker?.querySelectorAll('select[data-lp]').forEach(function (sel) {
        if (sel.value) {
            var opt = sel.options[sel.selectedIndex];
            labels.push(opt ? opt.textContent.replace(' ~', '') : '');
        }
    });
    out.textContent = labels.length ? labels[labels.length - 1] : 'Area shown to neighbours';
}
document.addEventListener('change', function (e) {
    if (e.target.closest && e.target.closest('.location-picker')) syncLocationPreview();
});
document.addEventListener('DOMContentLoaded', syncLocationPreview);

/* ═══════════════════════════ ধাপ A6 — the step machine ═══════════════════════════

   Three steps instead of one 8-screen scroll, and the promise the old form made but did not
   keep: nothing is lost if the phone locks or the tab closes.

   Rules this code holds to:
     · Next is refused, not silently swallowed, while a required field on this step is empty —
       and the reason is shown beside the field, not in a browser alert.
     · The review panel on step 3 is filled from the real inputs, so it cannot drift.
     · A draft saves on a pause in typing and when the tab is hidden; a failure is reported
       honestly ("synced" only after the server said so).
     · Without JavaScript the whole form still submits in one go (the panels are CSS-hidden,
       the fields are all in the DOM), which is what a slow phone deserves.
*/
(function () {
    var form = document.getElementById('createListingForm');
    if (!form) return;

    var panels = Array.prototype.slice.call(form.querySelectorAll('[data-step-panel]'));
    var chips = Array.prototype.slice.call(document.querySelectorAll('[data-step-chip]'));
    var prev = document.querySelector('[data-step-prev]');
    var next = document.querySelector('[data-step-next]');
    var counter = document.querySelector('[data-step-count]');
    var total = panels.length;
    var step = 1;

    var bnDigit = {1: '১', 2: '২', 3: '৩', 4: '৪', 5: '৫', 6: '৬'};

    function show(n) {
        step = Math.max(1, Math.min(total, n));
        panels.forEach(function (panel) {
            var on = Number(panel.dataset.stepPanel) === step;
            panel.classList.toggle('hidden', !on);
            panel.classList.toggle('flex', on);
        });

        chips.forEach(function (chip) {
            var active = Number(chip.dataset.stepChip) === step;
            var reached = Number(chip.dataset.stepChip) <= step;
            chip.classList.toggle('bg-primary-container', active);
            chip.classList.toggle('text-on-primary', active);
            chip.classList.toggle('text-on-surface-variant', !active);
            var num = chip.querySelector('[data-step-chip-num]');
            if (num) {
                num.classList.toggle('bg-on-primary', active);
                num.classList.toggle('text-primary', active);
                num.classList.toggle('bg-surface-container-high', !active);
                num.classList.toggle('text-on-surface-variant', !active);
            }
            chip.dataset.reached = reached ? '1' : '';
        });

        if (prev) prev.disabled = step === 1;
        if (next) {
            var last = step === total;
            next.classList.toggle('hidden', last);
        }
        if (counter) counter.textContent = 'ধাপ ' + (bnDigit[step] || step) + ' / ' + (bnDigit[total] || total);

        // The review panel is only worth filling when it is about to be read.
        if (step === total) buildReview();

        window.scrollTo({top: form.getBoundingClientRect().top + window.scrollY - 80, behavior: 'smooth'});
    }

    /* ---- what counts as "still missing" on this step ------------------------------------ */
    function requiredIn(panel) {
        return Array.prototype.slice.call(panel.querySelectorAll('[required]')).filter(function (el) {
            // a hidden file input is not something a person can fill in a hurry
            return el.type !== 'hidden';
        });
    }

    function problemWith(el) {
        if (el.type === 'radio') {
            var group = form.querySelectorAll('input[name="' + el.name + '"]');
            return Array.prototype.some.call ? !Array.prototype.some.call(group, function (r) { return r.checked; }) : false;
        }
        if (el.type === 'checkbox') return !el.checked;
        return !String(el.value || '').trim();
    }

    function clearNote(el) {
        var note = el.closest('label') && el.closest('label').querySelector('[data-field-note]');
        if (note) note.remove();
    }

    function showNote(el, message) {
        clearNote(el);
        var host = el.closest('label') || el.parentElement;
        if (!host) return;
        var note = document.createElement('span');
        note.dataset.fieldNote = '1';
        note.className = 'font-label-sm text-label-sm text-error flex items-center gap-1 mt-1';
        note.textContent = message;
        host.appendChild(note);
    }

    function stepIsComplete(panel) {
        var ok = true;
        var firstBad = null;

        requiredIn(panel).forEach(function (el) {
            if (problemWith(el)) {
                ok = false;
                if (!firstBad) firstBad = el;
            } else {
                clearNote(el);
            }
        });

        // A photo minimum the steward set is part of "this step is done".
        var photoInput = panel.querySelector('input[name="photos[]"]');
        var minPhotos = Number(form.dataset.photoMin || 0);
        if (photoInput && minPhotos > 0 && photoInput.files.length < minPhotos) {
            ok = false;
            showNote(photoInput, 'অন্তত ' + minPhotos + 'টি ছবি দরকার');
            if (!firstBad) firstBad = photoInput;
        }

        if (!ok && firstBad) {
            if (firstBad.type !== 'file' && firstBad.type !== 'radio') {
                showNote(firstBad, 'এই ঘরটি পূরণ করতে হবে');
            }
            firstBad.scrollIntoView({block: 'center', behavior: 'smooth'});
            if (firstBad.focus) firstBad.focus({preventScroll: true});
        }

        return ok;
    }

    /* ---- the review panel: read back what will be published ----------------------------- */
    /* The visible words of a choice, with the icon ligature and the screen-reader copy removed.
       Reading `label.textContent` gave "dry_cleaning" and "diversity_3" — the names of the icons. */
    function labelOf(input) {
        var lbl = input.closest('label');
        if (!lbl) return input.value;

        var copy = lbl.cloneNode(true);
        Array.prototype.forEach.call(copy.querySelectorAll('.material-symbols-outlined, .sr-only'), function (n) { n.remove(); });

        var text = copy.textContent.replace(/\s+/g, ' ').trim();
        return text || input.value;
    }

    function fieldValue(name) {
        var el = form.querySelector('[name="' + name + '"]');
        if (!el) return '';
        if (el.tagName === 'SELECT') {
            var opt = el.options[el.selectedIndex];
            return opt ? opt.textContent.trim() : '';
        }
        if (el.type === 'radio') {
            var checked = form.querySelector('[name="' + name + '"]:checked');
            if (!checked) return '';
            return labelOf(checked);
        }
        return el.value.trim();
    }

    function buildReview() {
        var host = document.getElementById('reviewSummary');
        if (!host) return;

        var title = fieldValue('title') || 'উপহারের নাম দেওয়া হয়নি';
        var cat = fieldValue('category');
        var cond = fieldValue('condition');
        var desc = fieldValue('description');
        var hub = fieldValue('safe_hub_id');
        var mode = fieldValue('handover_mode');
        var days = fieldValue('visible_days');
        var area = document.getElementById('previewLocation');
        var photo = document.getElementById('previewImage');

        var rows = [
            ['নাম', title],
            ['ক্যাটাগরি', cat],
            ['অবস্থা', cond],
            ['এলাকা', area ? area.textContent.trim() : ''],
            ['সেফ হাব', hub],
            ['হস্তান্তর', mode],
            ['তালিকায়', days || 'স্টুয়ার্ডের ডিফল্ট'],
        ].filter(function (r) { return r[1]; });

        host.innerHTML = '';

        var card = document.createElement('div');
        card.className = 'w-full rounded-xl bg-surface-container-low p-space-md flex gap-space-md items-start';

        if (photo && photo.getAttribute('src')) {
            var img = document.createElement('img');
            img.src = photo.getAttribute('src');
            img.alt = '';
            img.className = 'w-20 h-20 rounded-lg object-cover shrink-0 bg-surface-container';
            card.appendChild(img);
        }

        var body = document.createElement('div');
        body.className = 'min-w-0 flex-1 flex flex-col gap-1';

        // Label above value on a phone, side by side from sm — a two-word label and a whole
        // sentence do not share one narrow line without one of them being cut.
        rows.forEach(function (r) {
            var line = document.createElement('div');
            line.className = 'flex flex-col sm:flex-row sm:items-baseline gap-0 sm:gap-2 text-body-sm';

            var k = document.createElement('span');
            k.className = 'text-on-surface-variant shrink-0 font-label-sm text-label-sm sm:font-body-sm sm:text-body-sm';
            k.textContent = r[0] + ':';

            var v = document.createElement('span');
            v.className = 'text-on-surface font-medium break-words';
            v.textContent = r[1];

            line.appendChild(k);
            line.appendChild(v);
            body.appendChild(line);
        });

        if (desc) {
            var p = document.createElement('p');
            p.className = 'font-body-sm text-body-sm text-on-surface-variant mt-1 line-clamp-3';
            p.textContent = desc;
            body.appendChild(p);
        }

        card.appendChild(body);
        host.appendChild(card);
    }

    if (next) next.addEventListener('click', function () {
        var panel = panels[step - 1];
        if (panel && !stepIsComplete(panel)) return;
        show(step + 1);
    });

    if (prev) prev.addEventListener('click', function () { show(step - 1); });

    chips.forEach(function (chip) {
        chip.addEventListener('click', function () {
            var target = Number(chip.dataset.stepChip);
            // Forward only through completed steps: a chip is a shortcut, not a way past a check.
            if (target <= step) return show(target);
            for (var i = step; i < target; i++) {
                if (!stepIsComplete(panels[i - 1])) return show(i);
            }
            show(target);
        });
    });

    // "start again": a POST from here, because the page holds one CSRF token and one form.
    var discard = document.querySelector('[data-draft-discard]');
    if (discard) {
        discard.addEventListener('click', function () {
            var body = new FormData();
            body.append('_token', form.querySelector('input[name="_token"]').value);
            fetch(discard.dataset.draftDiscard, {method: 'POST', body: body})
                .then(function () { window.location.reload(); });
        });
    }

    // Server-side validation lands on step 1 by default; if the rejected field lives further
    // along, the member should land on the step that owns it, not hunt for it.
    var firstErrorEl = form.querySelector('.ring-error, [aria-invalid="true"]');
    if (firstErrorEl) {
        var owner = firstErrorEl.closest('[data-step-panel]');
        if (owner) show(Number(owner.dataset.stepPanel));
    } else {
        var resume = Number(form.dataset.resumeStep || 1);
        show(resume > 0 && resume <= total ? resume : 1);
    }

    /* ---- drafts ------------------------------------------------------------------------- */
    var saveBtns = Array.prototype.slice.call(document.querySelectorAll('[data-save-draft]'));
    var saveBtn = saveBtns[0] || null;
    var draftUrl = form.dataset.draftUrl;
    var status = null;

    function draftStatus(text, tone) {
        if (!saveBtn) return;
        if (!status) {
            status = document.createElement('span');
            status.dataset.draftStatus = '1';
            status.className = 'font-bilingual-hint text-[11px] text-on-surface-variant';
            (document.querySelector('[data-step-bar]') || saveBtn.parentElement).appendChild(status);
        }
        status.textContent = text;
        status.className = 'font-bilingual-hint text-[11px] ' + (tone === 'error' ? 'text-error' : 'text-on-surface-variant');
    }

    /* Send the *input's* value, not its label. The first draft this wrote stored
       "রবীন্দ্র সরোবর খ্যাভিলিয়ন · 0.3 km" as a hub id and "menu_book" as a category — the review
       panel wants the label, the database wants the value, and the two are not the same thing. */
    function inputValue(name) {
        var el = form.querySelector('[name="' + name + '"]');
        if (!el) return '';
        if (el.type === 'radio') {
            var checked = form.querySelector('[name="' + name + '"]:checked');
            return checked ? checked.value : '';
        }
        return String(el.value || '').trim();
    }

    function payload() {
        var out = {};
        ['title', 'description', 'category', 'condition', 'location_id', 'safe_hub_id', 'visible_days', 'handover_mode'].forEach(function (name) {
            var v = inputValue(name);
            if (v) out[name] = v;
        });
        return out;
    }

    function saveDraft(silent) {
        if (!draftUrl) return Promise.resolve();
        draftStatus('সংরক্ষণ হচ্ছে…');

        return fetch(draftUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': form.querySelector('input[name="_token"]').value,
                'Accept': 'application/json'
            },
            body: JSON.stringify({draft: payload(), step: step})
        }).then(function (r) {
            if (!r.ok) throw new Error('HTTP ' + r.status);
            return r.json();
        }).then(function (data) {
            draftStatus('খসড়া সংরক্ষিত · ' + (data.kept || 0) + 'টি ঘর');
        }).catch(function () {
            // Say what happened. A draft that silently failed is worse than no draft button.
            draftStatus('খসড়া সংরক্ষণ হয়নি — আবার চেষ্টা করুন', 'error');
        });
    }

    if (saveBtns.length) {
        saveBtns.forEach(function (btn) { btn.addEventListener('click', function () { saveDraft(false); }); });

        var timer = null;
        form.addEventListener('input', function () {
            clearTimeout(timer);
            timer = setTimeout(function () { saveDraft(true); }, 2500);
        });

        // Leaving the page (tab switch, app backgrounded) is exactly when a phone dies.
        document.addEventListener('visibilitychange', function () {
            if (document.visibilityState === 'hidden') saveDraft(true);
        });
    }
})();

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

/* A counter that tells you where you are, not one that scolds you.
   The hint text stays until you actually type; then it becomes "১২ / ১২০". */
(function () {
    var BN = ['০','১','২','৩','৪','৫','৬','৭','৮','৯'];
    function bn(n) { return String(n).replace(/[0-9]/g, function (d) { return BN[+d]; }); }
    document.querySelectorAll('[data-count-for]').forEach(function (hint) {
        var field = document.getElementById(hint.getAttribute('data-count-for'));
        if (!field) return;
        var start = hint.textContent.trim();
        function paint() {
            var n = field.value.length;
            if (n === 0) { hint.textContent = start; hint.classList.remove('text-error'); return; }
            var max = parseInt(field.getAttribute('maxlength') || '0', 10);
            hint.textContent = bn(n) + (max ? ' / ' + bn(max) : '');
            hint.classList.toggle('text-error', !!max && n >= max);
        }
        field.addEventListener('input', paint);
        paint();
    });
})();
</script>

</div>
@endsection
