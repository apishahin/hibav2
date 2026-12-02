@extends('layouts.app')

@section('title', 'Community Campaigns · Hiba')

@section('content')
<div class="flex flex-col w-full">
<!-- Subtle ambient decorative glow strictly contained -->
<div class="relative w-full max-w-[1280px] mx-auto px-margin">
<!-- 1. Hero Introduction Header (Without repeating app brand) -->
<section class="relative pt-space-xl pb-space-lg flex flex-col gap-space-md">
<div class="inline-flex items-center gap-space-xs px-space-md py-space-xs rounded-full bg-surface-container-high w-fit">
<span class="material-symbols-outlined text-[18px] text-primary" style="font-variation-settings: 'FILL' 1;">volunteer_activism</span>
<span class="font-label-sm text-label-sm text-primary uppercase tracking-wider font-semibold">Civic Solidarity Drives · সামষ্টিক উদ্যোগ</span>
</div>
<div class="flex flex-col lg:flex-row lg:items-end justify-between gap-space-lg">
<div class="max-w-3xl flex flex-col gap-space-xs">
<h1 class="font-display-lg text-display-lg text-on-surface tracking-tight leading-tight">
            Community Drives & Mutual Aid Campaigns
          </h1>
<p class="font-headline-sm text-headline-sm text-primary font-medium">
            সামষ্টিক অনুদান ও মৌসুমী উপহার অভিযান
          </p>
<p class="font-body-lg text-body-lg text-on-surface-variant mt-space-xs max-w-2xl">
            Organized collective drives to mobilize free essential items for communities during harsh winters, back-to-school transitions, natural disasters, and Ramadan.
          </p>
</div>
<!-- Metric pill badge group -->
<div class="flex flex-wrap items-center gap-space-sm bg-surface-container-lowest p-space-sm rounded-xl shadow-sm self-start lg:self-auto">
<div class="flex items-center gap-space-xs px-space-md py-space-xs rounded-lg bg-surface-container-low">
<span class="w-2.5 h-2.5 rounded-full bg-primary animate-pulse"></span>
<span class="font-title-sm text-title-sm text-on-surface">3</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Active Drives</span>
</div>
<div class="flex items-center gap-space-xs px-space-md py-space-xs rounded-lg bg-surface-container-low">
<span class="material-symbols-outlined text-[18px] text-primary">inventory_2</span>
<span class="font-title-sm text-title-sm text-on-surface">4,520</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Items Collected</span>
</div>
<div class="flex items-center gap-space-xs px-space-md py-space-xs rounded-lg bg-surface-container-low">
<span class="material-symbols-outlined text-[18px] text-secondary">hub</span>
<span class="font-title-sm text-title-sm text-on-surface">12</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Partner Hubs in BD</span>
</div>
</div>
</div>
</section>
<!-- 2. Featured Spotlight Campaign: Winter Warmth Drive 2025 -->
<section class="mt-space-lg mb-space-2xl">
<div class="bg-surface-container-lowest rounded-2xl overflow-hidden shadow-md transition-shadow hover:shadow-xl">
<div class="grid grid-cols-1 lg:grid-cols-12">
<!-- Image showcase with high contextual narrative -->
<div class="lg:col-span-6 relative min-h-[340px] lg:min-h-full">
<img alt="Warm Bengali community gathering in rural Kurigram, where volunteers sort handmade quilts, wool blankets, and winter sweaters in a warmly lit open courtyard during cool evening twi" class="w-full h-full object-cover" data-alt="Warm Bengali community gathering in rural Kurigram, where volunteers sort handmade quilts, wool blankets, and winter sweaters in a warmly lit open courtyard during cool evening twilight. Candid, dignified photojournalism with soft natural lighting and warm emerald tones." src="/images/40b5448adb11.jpg"/>
<div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/25 to-transparent flex flex-col justify-between p-space-lg">
<div class="flex items-center justify-between">
<span class="inline-flex items-center gap-space-xs bg-error-container text-on-error-container font-label-md text-label-md px-space-md py-space-xs rounded-full font-semibold shadow-sm">
<span class="material-symbols-outlined text-[16px]">local_fire_department</span>
                  Urgent Priority · তীব্র শৈত্যপ্রবাহ
                </span>
<span class="inline-flex items-center gap-space-xs bg-surface-container-lowest/90 backdrop-blur-md text-on-surface font-label-sm text-label-sm px-space-md py-space-xs rounded-full">
<span class="material-symbols-outlined text-[16px] text-secondary">schedule</span>
                  12 Days Left
                </span>
</div>
<div class="text-white">
<p class="font-label-md text-label-md text-primary-fixed uppercase tracking-wider">Spotlight Campaign 2025</p>
<p class="font-headline-md text-headline-md font-bold drop-shadow-sm">Northern Districts Freeze Relief</p>
</div>
</div>
</div>
<!-- Campaign Details & Handover Callouts -->
<div class="lg:col-span-6 p-space-lg lg:p-space-xl flex flex-col justify-between gap-space-lg bg-surface-container-lowest">
<div>
<div class="flex flex-wrap items-center gap-space-xs text-on-surface-variant font-label-sm text-label-sm mb-space-xs">
<span class="bg-surface-container px-space-sm py-space-xs rounded-full">Seasonal Mutual Aid</span>
<span>•</span>
<span class="flex items-center gap-1"><span class="material-symbols-outlined text-[14px]">pin_drop</span> Kurigram, Rangpur, Sylhet & Dhaka Hubs</span>
</div>
<h2 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">
                Winter Warmth Drive 2025
              </h2>
<p class="font-title-md text-title-md text-primary mt-0.5">
                শীতবস্ত্র ও কম্বল উপহার অভিযান
              </p>
<p class="font-body-md text-body-md text-on-surface-variant mt-space-sm">
                Collecting freshly cleaned adult & child heavy jackets, woven blankets, kanthas, and thermal innerwear for distribution through local student collectives in northern cold-wave regions.
              </p>
<!-- Progress bar visualization -->
<div class="mt-space-lg p-space-md rounded-xl bg-surface-container-low flex flex-col gap-space-xs">
<div class="flex items-baseline justify-between">
<div class="flex items-baseline gap-space-xs">
<span class="font-display-lg text-display-lg text-primary font-bold">3,410</span>
<span class="font-body-md text-body-md text-on-surface-variant">/ 4,000 Collected</span>
</div>
<span class="font-title-sm text-title-sm text-primary font-bold">85% Fulfilled</span>
</div>
<!-- Progress Line -->
<div class="w-full bg-surface-container-highest h-3 rounded-full overflow-hidden">
<div class="bg-primary-container h-full rounded-full transition-all duration-700 ease-out" style="width: 85%;"></div>
</div>
<div class="flex items-center justify-between font-label-sm text-label-sm text-on-surface-variant mt-1">
<span>590 blankets needed to reach goal</span>
<span class="text-secondary font-medium">890 families reached so far</span>
</div>
</div>
<!-- Designated Hubs Breakdown -->
<div class="mt-space-md">
<p class="font-label-sm text-label-sm uppercase tracking-wider text-outline font-semibold mb-space-xs">
                  Active Regional Collection Centers (ড্রপ-অফ কেন্দ্রসমূহ):
                </p>
<div class="grid grid-cols-2 gap-space-xs font-body-sm text-body-sm text-on-surface">
<div class="flex items-center gap-space-xs bg-surface p-space-xs rounded-lg">
<span class="w-2 h-2 rounded-full bg-primary"></span>
<span class="truncate">Dhaka: Dhanmondi 27 Hub</span>
</div>
<div class="flex items-center gap-space-xs bg-surface p-space-xs rounded-lg">
<span class="w-2 h-2 rounded-full bg-primary"></span>
<span class="truncate">Kurigram: Central Stadium Hub</span>
</div>
<div class="flex items-center gap-space-xs bg-surface p-space-xs rounded-lg">
<span class="w-2 h-2 rounded-full bg-primary"></span>
<span class="truncate">Rangpur: Medical Mor Center</span>
</div>
<div class="flex items-center gap-space-xs bg-surface p-space-xs rounded-lg">
<span class="w-2 h-2 rounded-full bg-primary"></span>
<span class="truncate">Sylhet: Zindabazar Library Hub</span>
</div>
</div>
</div>
</div>
<!-- CTAs with Bengali dignity text -->
<div class="pt-space-md flex flex-col sm:flex-row items-stretch sm:items-center gap-space-sm">
<button class="flex-1 inline-flex items-center justify-center gap-space-xs bg-primary text-on-primary px-space-lg py-space-sm rounded-lg font-label-lg text-label-lg shadow-sm hover:bg-primary-container transition-all" type="button">
<span class="material-symbols-outlined text-[20px]">add_circle</span>
<span>+ Give Items to this Campaign <span class="font-bilingual-hint text-bilingual-hint block sm:inline opacity-80">(এই অভিযানে উপহার দিন)</span></span>
</button>
<button class="inline-flex items-center justify-center gap-space-xs bg-surface-container-high text-on-surface px-space-md py-space-sm rounded-lg font-label-lg text-label-lg hover:bg-surface-variant transition-colors" type="button">
<span class="material-symbols-outlined text-[18px]">support</span>
<span>Request Campaign Aid <span class="font-bilingual-hint text-bilingual-hint opacity-80">(সহায়তা আবেদন)</span></span>
</button>
</div>
</div>
</div>
</div>
</section>
<!-- 3. Grid of Active & Upcoming Campaigns -->
<section class="mb-space-2xl">
<div class="flex items-end justify-between mb-space-lg">
<div>
<h3 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">Active & Seasonal Drives</h3>
<p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">চলমান ও আসন্ন উপহার উদ্যোগসমূহ</p>
</div>
<div class="hidden sm:flex items-center gap-space-xs">
<button class="px-space-md py-space-xs rounded-full bg-primary text-on-primary font-label-sm text-label-sm">All Campaigns</button>
<button class="px-space-md py-space-xs rounded-full bg-surface-container-low text-on-surface font-label-sm text-label-sm hover:bg-surface-container-high transition-colors">Education</button>
<button class="px-space-md py-space-xs rounded-full bg-surface-container-low text-on-surface font-label-sm text-label-sm hover:bg-surface-container-high transition-colors">Healthcare</button>
<button class="px-space-md py-space-xs rounded-full bg-surface-container-low text-on-surface font-label-sm text-label-sm hover:bg-surface-container-high transition-colors">Nutrition</button>
</div>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter">
<!-- Campaign Card 2: Back to School -->
<article class="bg-surface-container-lowest rounded-2xl overflow-hidden shadow-sm hover:shadow-lg transition-all flex flex-col justify-between">
<div>
<div class="relative h-48 w-full overflow-hidden">
<img alt="Young primary school pupils in colorful uniforms sharing neatly stacked textbooks, geometric sets, and notebooks in a bright rural classroom in Bangladesh. Natural light, joyful sm" class="w-full h-full object-cover" data-alt="Young primary school pupils in colorful uniforms sharing neatly stacked textbooks, geometric sets, and notebooks in a bright rural classroom in Bangladesh. Natural light, joyful smiles, clean composition highlighting educational dignity." src="/images/e09985d9b2a2.jpg"/>
<div class="absolute top-space-sm left-space-sm bg-primary-fixed text-on-primary-fixed px-space-sm py-space-xs rounded-full font-label-sm text-label-sm font-semibold shadow-sm flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">school</span>
                Active Drive
              </div>
<div class="absolute top-space-sm right-space-sm bg-surface-container-lowest/90 backdrop-blur-sm text-on-surface px-space-sm py-space-xs rounded-full font-label-sm text-label-sm">
                Ends Jan 31
              </div>
</div>
<div class="p-space-lg flex flex-col gap-space-xs">
<p class="font-bilingual-hint text-bilingual-hint text-primary font-medium">নতুন শিক্ষাবর্ষের বই ও খাতা অভিযান</p>
<h4 class="font-title-md text-title-md text-on-surface font-bold leading-snug">
                Back to School Book & Uniform Exchange
              </h4>
<p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-2 mt-1">
                Targeting primary and secondary students across rural Char and Haor regions. Collecting NCTB syllabus textbooks, unwritten notebooks, and school bags.
              </p>
<!-- Progress bar -->
<div class="mt-space-md bg-surface-container-low p-space-sm rounded-xl">
<div class="flex items-center justify-between text-body-sm">
<span class="font-title-sm text-title-sm text-on-surface font-bold">1,890 / 2,500</span>
<span class="font-label-sm text-label-sm text-primary font-semibold">75% Collected</span>
</div>
<div class="w-full bg-surface-container-highest h-2 rounded-full overflow-hidden mt-1.5">
<div class="bg-primary-container h-full rounded-full" style="width: 75%;"></div>
</div>
<p class="font-label-sm text-label-sm text-outline mt-1">Target: Primary & High Schoolers in Gaibandha & Sunamganj</p>
</div>
<!-- Item tags requested -->
<div class="flex flex-wrap gap-1 mt-space-sm">
<span class="bg-surface-container text-on-surface font-label-sm text-label-sm px-2 py-0.5 rounded">Textbooks</span>
<span class="bg-surface-container text-on-surface font-label-sm text-label-sm px-2 py-0.5 rounded">Stationery sets</span>
<span class="bg-surface-container text-on-surface font-label-sm text-label-sm px-2 py-0.5 rounded">Backpacks</span>
<span class="bg-surface-container text-on-surface font-label-sm text-label-sm px-2 py-0.5 rounded">Geometry boxes</span>
</div>
</div>
</div>
<div class="p-space-lg pt-0">
<button class="w-full inline-flex items-center justify-center gap-space-xs bg-primary text-on-primary py-space-sm px-space-md rounded-lg font-label-lg text-label-lg hover:bg-primary-container transition-colors" type="button">
<span class="material-symbols-outlined text-[18px]">add_circle</span>
<span>Donate Books or Bags</span>
</button>
</div>
</article>
<!-- Campaign Card 3: Medical Mobility Devices -->
<article class="bg-surface-container-lowest rounded-2xl overflow-hidden shadow-sm hover:shadow-lg transition-all flex flex-col justify-between">
<div>
<div class="relative h-48 w-full overflow-hidden">
<img alt="Gently used aluminum wheelchairs, crutches, and healthcare mobility gear arranged meticulously in a spotless Dhaka community clinic. Clean documentary photograph symbolizing restor" class="w-full h-full object-cover" data-alt="Gently used aluminum wheelchairs, crutches, and healthcare mobility gear arranged meticulously in a spotless Dhaka community clinic. Clean documentary photograph symbolizing restorative mutual care and respectful assistance." src="/images/5a6555cc27d8.jpg"/>
<div class="absolute top-space-sm left-space-sm bg-secondary-fixed text-on-secondary-fixed px-space-sm py-space-xs rounded-full font-label-sm text-label-sm font-semibold shadow-sm flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">accessible</span>
                High Need
              </div>
<div class="absolute top-space-sm right-space-sm bg-surface-container-lowest/90 backdrop-blur-sm text-on-surface px-space-sm py-space-xs rounded-full font-label-sm text-label-sm">
                Ongoing Drive
              </div>
</div>
<div class="p-space-lg flex flex-col gap-space-xs">
<p class="font-bilingual-hint text-bilingual-hint text-primary font-medium">সহায়ক চিকিৎসা সামগ্রী সংগ্রহ</p>
<h4 class="font-title-md text-title-md text-on-surface font-bold leading-snug">
                Medical Mobility & Assistive Devices Drive
              </h4>
<p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-2 mt-1">
                Recirculating idle medical equipment back into homes of seniors and disabled neighbors. Tested and sanitized by volunteer physical therapists.
              </p>
<!-- Progress bar -->
<div class="mt-space-md bg-surface-container-low p-space-sm rounded-xl">
<div class="flex items-center justify-between text-body-sm">
<span class="font-title-sm text-title-sm text-on-surface font-bold">82 / 100</span>
<span class="font-label-sm text-label-sm text-secondary font-semibold">82% Devices</span>
</div>
<div class="w-full bg-surface-container-highest h-2 rounded-full overflow-hidden mt-1.5">
<div class="bg-secondary-container h-full rounded-full" style="width: 82%;"></div>
</div>
<p class="font-label-sm text-label-sm text-outline mt-1">18 devices needed for waiting list</p>
</div>
<!-- Urgent needs list -->
<div class="mt-space-sm bg-surface-container-high/40 p-space-xs rounded-lg">
<p class="font-label-sm text-label-sm text-tertiary font-semibold flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">emergency</span>
                  Urgent needs:
                </p>
<p class="font-body-sm text-body-sm text-on-surface font-medium">
                  Nebulizers, Walking sticks, Adult crutches, Digital BP monitors.
                </p>
</div>
</div>
</div>
<div class="p-space-lg pt-0">
<button class="w-full inline-flex items-center justify-center gap-space-xs bg-primary text-on-primary py-space-sm px-space-md rounded-lg font-label-lg text-label-lg hover:bg-primary-container transition-colors" type="button">
<span class="material-symbols-outlined text-[18px]">medical_services</span>
<span>List Assistive Device</span>
</button>
</div>
</article>
<!-- Campaign Card 4: Ramadan Food & Pantry -->
<article class="bg-surface-container-lowest rounded-2xl overflow-hidden shadow-sm hover:shadow-lg transition-all flex flex-col justify-between">
<div>
<div class="relative h-48 w-full overflow-hidden">
<img alt="Burlap sacks of chickpeas, dates, lentils, and mustard oil arranged traditionally in a clean storehouse in Chittagong. Soft morning light showcasing staple grains and pantry staple" class="w-full h-full object-cover" data-alt="Burlap sacks of chickpeas, dates, lentils, and mustard oil arranged traditionally in a clean storehouse in Chittagong. Soft morning light showcasing staple grains and pantry staples ready for community allocation." src="/images/0a0712842c62.jpg"/>
<div class="absolute top-space-sm left-space-sm bg-surface-container-highest text-on-surface px-space-sm py-space-xs rounded-full font-label-sm text-label-sm font-semibold shadow-sm flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">event</span>
                Upcoming Drive
              </div>
<div class="absolute top-space-sm right-space-sm bg-surface-container-lowest/90 backdrop-blur-sm text-on-surface px-space-sm py-space-xs rounded-full font-label-sm text-label-sm">
                Starts in 24 Days
              </div>
</div>
<div class="p-space-lg flex flex-col gap-space-xs">
<p class="font-bilingual-hint text-bilingual-hint text-primary font-medium">আসন্ন রমজানের খাদ্য উপহার প্রস্তুতি</p>
<h4 class="font-title-md text-title-md text-on-surface font-bold leading-snug">
                Ramadan Food & Pantry Solidarity
              </h4>
<p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-2 mt-1">
                Mobilizing pre-packaged dry rations (Dates, Chola, Lentils, Puffed Rice, Mustard Oil) for wage laborers and elder households ahead of the holy month.
              </p>
<!-- Readiness block -->
<div class="mt-space-md bg-surface-container-low p-space-sm rounded-xl">
<div class="flex items-center justify-between text-body-sm">
<span class="font-title-sm text-title-sm text-on-surface font-bold">14 Partner Kitchens</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">Registration Open</span>
</div>
<div class="w-full bg-surface-container-highest h-2 rounded-full overflow-hidden mt-1.5">
<div class="bg-outline h-full rounded-full" style="width: 28%;"></div>
</div>
<p class="font-label-sm text-label-sm text-outline mt-1">Early donor signups & packing hub signups</p>
</div>
<!-- Subscription helper -->
<p class="font-body-sm text-body-sm text-on-surface-variant mt-space-sm">
                Get notified the exact day collection bins unlock in your neighborhood.
              </p>
</div>
</div>
<div class="p-space-lg pt-0">
<button class="w-full inline-flex items-center justify-center gap-space-xs bg-surface-container-high text-on-surface py-space-sm px-space-md rounded-lg font-label-lg text-label-lg hover:bg-surface-variant transition-colors" type="button">
<span class="material-symbols-outlined text-[18px]">notifications_active</span>
<span>Remind Me When Drive Opens</span>
</button>
</div>
</article>
</div>
</section>
<!-- 4. How Campaigns Work for Individuals & Organizations -->
<section class="mb-space-2xl bg-surface-container-low p-space-lg lg:p-space-xl rounded-2xl">
<div class="max-w-3xl mb-space-xl">
<span class="font-label-sm text-label-sm text-primary uppercase tracking-wider font-semibold">Decentralized & Non-Monetary Flow</span>
<h3 class="font-headline-lg text-headline-lg text-on-surface tracking-tight mt-1">
          How Mutual Aid Drives Work on Hiba
        </h3>
<p class="font-body-md text-body-md text-on-surface-variant mt-space-xs">
          Hiba connects local neighborhood generosity directly with vetted needs. Every step is verifiable, dignity-centered, and operates on strict physical transparency.
        </p>
</div>
<!-- 3 Steps Grid -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-gutter mb-space-xl">
<!-- Step 1 -->
<div class="bg-surface-container-lowest p-space-lg rounded-xl flex flex-col gap-space-sm relative">
<div class="w-10 h-10 rounded-full bg-primary-fixed text-on-primary-fixed font-title-sm text-title-sm flex items-center justify-center font-bold">
            1
          </div>
<h4 class="font-title-md text-title-md text-on-surface">Community Submits Need</h4>
<p class="font-bilingual-hint text-bilingual-hint text-primary font-medium">চাহিদা বা প্রয়োজন যাচাইকরণ</p>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
            Neighborhood youth clubs, teachers, or clinics submit an aggregated item request with exact headcounts. No cash is ever requested or handled.
          </p>
</div>
<!-- Step 2 -->
<div class="bg-surface-container-lowest p-space-lg rounded-xl flex flex-col gap-space-sm relative">
<div class="w-10 h-10 rounded-full bg-primary-fixed text-on-primary-fixed font-title-sm text-title-sm flex items-center justify-center font-bold">
            2
          </div>
<h4 class="font-title-md text-title-md text-on-surface">Verified Drop-Off & Courier</h4>
<p class="font-bilingual-hint text-bilingual-hint text-primary font-medium">নির্ধারিত হাবে উপহার প্রদান</p>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
            Givers deliver clean, sorted items to verified neighborhood collection hubs or schedule zero-margin volunteer courier pickups using a 6-digit confirmation pin.
          </p>
</div>
<!-- Step 3 -->
<div class="bg-surface-container-lowest p-space-lg rounded-xl flex flex-col gap-space-sm relative">
<div class="w-10 h-10 rounded-full bg-primary-fixed text-on-primary-fixed font-title-sm text-title-sm flex items-center justify-center font-bold">
            3
          </div>
<h4 class="font-title-md text-title-md text-on-surface">Direct Delivery & Photos</h4>
<p class="font-bilingual-hint text-bilingual-hint text-primary font-medium">সরাসরি হস্তান্তর ও স্বচ্ছতা প্রতিবেদন</p>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
            Items are distributed directly with complete photographic logs and recipient receipt logs uploaded to the open community transparency ledger.
          </p>
</div>
</div>
<!-- Transparent Accountability Pledge Banner -->
<div class="bg-surface-container-lowest p-space-lg rounded-xl flex flex-col lg:flex-row items-center justify-between gap-space-lg shadow-sm">
<div class="flex items-start gap-space-md">
<div class="w-12 h-12 rounded-full bg-primary-container text-on-primary flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[24px]">verified_user</span>
</div>
<div class="flex flex-col gap-1">
<h5 class="font-title-md text-title-md text-on-surface font-bold">
              The Pure Non-Monetary Gifting Pledge (শতভাগ অর্থমুক্ত প্রতিশ্রুতি)
            </h5>
<p class="font-body-sm text-body-sm text-on-surface-variant max-w-2xl">
              Hiba never charges transaction fees, never accepts cash donations, and never monetizes community generosity. We only facilitate the respectful exchange of tangible physical goods and unconditional mutual aid.
            </p>
</div>
</div>
<div class="shrink-0 flex items-center gap-space-sm w-full lg:w-auto">
<button class="w-full lg:w-auto inline-flex items-center justify-center gap-space-xs bg-surface-container-high px-space-md py-space-sm rounded-lg font-label-lg text-label-lg text-on-surface hover:bg-surface-variant transition-colors" type="button">
<span class="material-symbols-outlined text-[18px]">receipt_long</span>
<span>View Public Audit Ledger</span>
</button>
<button class="w-full lg:w-auto inline-flex items-center justify-center gap-space-xs bg-primary text-on-primary px-space-md py-space-sm rounded-lg font-label-lg text-label-lg hover:bg-primary-container transition-colors" type="button">
<span>Register as a Hub</span>
</button>
</div>
</div>
</section>
</div>
</div>
@endsection
