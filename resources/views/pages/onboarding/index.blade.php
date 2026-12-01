{{--
    হীবাতে আপনাকে স্বাগতম — onboarding_dignity_orientation_flow_welcome_hiba.

    A three-step orientation: (১) মর্যাদা ও মূল ভিত্তি, (২) পাড়া ও ওয়ার্ড
    নির্বাচন, (৩) সংহতি শপথ ও প্রবেশ. The design's four "differences" cards are
    the body of step one. Steps are plain query-string state (?step=1..3) so the
    flow stays linkable and back-button friendly.
--}}
@extends('layouts.app')

@section('title', 'মর্যাদা ও নীতি ওরিয়েন্টেশন · Welcome to Hiba')

@section('content')
<div class="flex flex-col w-full">
    <div class="max-w-[1080px] w-full mx-auto px-gutter-mobile lg:px-margin py-space-xl flex flex-col gap-space-md">

        {{-- Orientation chrome --}}
        <div class="flex items-center justify-between gap-2">
            <div class="flex items-center gap-2 min-w-0">
                <span class="w-9 h-9 rounded-lg bg-primary text-on-primary flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[20px]">volunteer_activism</span>
                </span>
                <div class="min-w-0">
                    <p class="font-title-sm text-title-sm text-primary font-bold truncate">হীবা • Hiba</p>
                    <p class="font-bilingual-hint text-[11px] text-on-surface-variant truncate">পারস্পরিক সহায়তা ও মর্যাদা ওরিয়েন্টেশন</p>
                </div>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <span class="hidden sm:inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm">
                    <span class="material-symbols-outlined text-[14px]">verified</span> নাগরিক মর্যাদা সনদ ও ওরিয়েন্টেশন
                </span>
                <a href="{{ route('home') }}" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-surface-container font-label-sm text-label-sm text-on-surface-variant">
                    <span class="material-symbols-outlined text-[15px]">close</span> এড়িয়ে যান
                </a>
            </div>
        </div>

        {{-- Hero --}}
        <section class="relative overflow-hidden rounded-2xl bg-surface-container-lowest shadow-sm p-space-lg lg:p-space-xl">
            <div class="absolute -right-16 -top-20 w-64 h-64 rounded-full bg-primary-fixed/30 blur-3xl pointer-events-none"></div>
            <div class="relative z-10 flex flex-col gap-space-sm max-w-3xl">
                <span class="inline-flex items-center gap-1.5 font-label-sm text-label-sm text-primary font-semibold">
                    <span class="w-1.5 h-1.5 rounded-full bg-primary animate-pulse"></span>
                    সরাসরি সংযোগ: ঢাকা সেন্ট্রাল হাব সক্রিয়
                </span>
                <h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">হীবাতে আপনাকে স্বাগতম • Welcome to Hiba</h1>
                <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
                    এটি কোনো বেচাকেনার মার্কেটপ্লেস নয়, আবার কোনো চ্যারিটি বা করুণার প্রতিষ্ঠানও নয় — এটি পাড়া-প্রতিবেশীর মাঝে পারস্পরিক মর্যাদা ও নিঃশর্ত উপহার বিনিময়ের নিরাপদ নাগরিক বলয়।
                </p>
            </div>
        </section>

        {{-- Stepper --}}
        <ol class="grid grid-cols-1 sm:grid-cols-3 gap-space-sm">
            @foreach([
                1 => ['মর্যাদা ও মূল ভিত্তি', 'Civic Dignity & Values'],
                2 => ['পাড়া ও ওয়ার্ড নির্বাচন', 'Neighborhood Ward'],
                3 => ['সংহতি শপথ ও প্রবেশ', 'Pledge & Verification'],
            ] as $n => [$bn, $en])
                @php
                    $state = $step === $n ? 'active' : ($step > $n ? 'done' : 'idle');
                @endphp
                <li class="flex items-center gap-2.5 p-space-sm rounded-xl shadow-sm {{ $state === 'active' ? 'bg-primary text-on-primary' : ($state === 'done' ? 'bg-primary-fixed text-on-primary-fixed' : 'bg-surface-container-lowest text-on-surface-variant') }}">
                    <span class="w-8 h-8 rounded-full flex items-center justify-center font-label-lg text-label-lg shrink-0 {{ $state === 'active' ? 'bg-on-primary/20' : ($state === 'done' ? 'bg-primary text-on-primary' : 'bg-surface-container') }}">
                        @if($state === 'done')
                            <span class="material-symbols-outlined text-[18px]">check</span>
                        @else
                            {{ $n }}
                        @endif
                    </span>
                    <span class="min-w-0">
                        <span class="block font-label-lg text-label-lg font-semibold truncate">{{ $bn }}</span>
                        <span class="block font-bilingual-hint text-[11px] opacity-80 truncate">{{ $en }}</span>
                    </span>
                </li>
            @endforeach
        </ol>

        @if(session('status'))
            <div class="flex items-center gap-2 p-space-sm rounded-xl bg-primary-fixed/50 text-on-primary-fixed font-label-md text-label-md">
                <span class="material-symbols-outlined text-[18px]">check_circle</span> {{ session('status') }}
            </div>
        @endif

        @if($errors->any())
            <div class="flex items-start gap-2 p-space-sm rounded-xl bg-error-container text-on-error-container font-label-md text-label-md">
                <span class="material-symbols-outlined text-[18px] shrink-0">error</span>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        {{-- STEP 1: the four differences --}}
        @if($step === 1)
            <section class="flex flex-col gap-space-md">
                <div class="flex items-start gap-2.5">
                    <span class="w-10 h-10 rounded-xl bg-primary-fixed text-on-primary-fixed flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[20px]">balance</span>
                    </span>
                    <div class="min-w-0">
                        <h2 class="font-title-md text-title-md text-on-surface font-bold">আমাদের মৌলিক পার্থক্য</h2>
                        <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">
                            হীবা কেন অন্যান্য প্ল্যাটফর্ম থেকে আলাদা? — সম্মান ও নাগরিক স্বাধিকার বজায় রেখে উপহার আদান-প্রদানের ৪টি অলঙ্ঘনীয় মানদণ্ড।
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-space-md">
                    @foreach([
                        ['save_as', 'না কোনো বাণিজ্য', 'No Buying or Selling', 'কোনো টাকা, বিকাশ বা দরদাম নেই। শতভাগ নিঃশর্ত উপহার। পণ্য বিক্রি বা পরোক্ষ ব্যবসার কোনো সুযোগ এখানে রাখা হয়নি।', 'জিরো কমার্শিয়াল ফ্রিকশন'],
                        ['handshake', 'না কোনো কৃপাদৃষ্টি', 'Zero Paternalism', 'নেওয়া কিংবা দেওয়া উভয়েই সমান সম্মানের নাগরিক কাজ। প্রয়োজন প্রকাশ দুর্বলতা নয়, প্রতিবেশীর যৌথ সম্পদে সামাজিক অধিকার।', 'সমান মর্যাদা সনদ'],
                        ['shield_person', '১০০% পরিচয় সুরক্ষা', 'Guarded Privacy', 'কারো বাড়ির ঠিকানা বা ব্যক্তিগত ফোন নম্বর দেওয়া বাধ্যতামূলক নয়। যেকোনো নাগরিক ছদ্মনাম (Persona) নিয়ে আদান-প্রদান করতে পারেন।', 'এন্ড-টু-এন্ড এনক্রিপ্টেড টোকেন'],
                        ['pin_drop', 'পাবলিক সেফ হাব ও ওটিপি', 'Safe Hub & 6-Digit OTP', 'রবীন্দ্র সরোবর, পার্ক কিয়স্ক বা ওয়ার্ড সেন্টারে দিনের আলোয় ৬-সংখ্যার ওটিপিতে নির্ঝঞ্ঝাট লেনদেন। কোনো অস্বস্তিকর পরিস্থিতি নেই।', 'যাচাইকৃত কমিউনিটি কিয়স্ক'],
                    ] as [$icon, $title, $en, $body, $badge])
                        <article class="flex flex-col gap-2 p-space-md rounded-2xl bg-surface-container-lowest shadow-sm">
                            <div class="flex items-center gap-2">
                                <span class="w-9 h-9 rounded-lg bg-surface-container flex items-center justify-center text-primary shrink-0">
                                    <span class="material-symbols-outlined text-[18px]">{{ $icon }}</span>
                                </span>
                                <div class="min-w-0">
                                    <p class="font-title-sm text-title-sm text-on-surface font-bold truncate">{{ $title }}</p>
                                    <p class="font-bilingual-hint text-[11px] text-on-surface-variant truncate">{{ $en }}</p>
                                </div>
                            </div>
                            <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">{{ $body }}</p>
                            <span class="mt-auto inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm w-fit">
                                <span class="material-symbols-outlined text-[13px]">check</span> {{ $badge }}
                            </span>
                        </article>
                    @endforeach
                </div>

                <div class="flex items-center justify-between gap-2">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 font-label-md text-label-md text-on-surface-variant hover:text-primary">
                        <span class="material-symbols-outlined text-[16px]">arrow_back</span> এখনই দেখে নেব
                    </a>
                    <a href="{{ route('onboarding.index', ['step' => 2]) }}"
                       class="inline-flex items-center gap-2 px-space-md py-space-sm rounded-lg bg-primary text-on-primary font-label-lg text-label-lg">
                        পাড়া নির্বাচন করুন <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                    </a>
                </div>
            </section>
        @endif

        {{-- STEP 2: ward + safe hub --}}
        @if($step === 2)
            <section class="flex flex-col gap-space-md">
                <div class="flex items-start gap-2.5">
                    <span class="w-10 h-10 rounded-xl bg-primary-fixed text-on-primary-fixed flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[20px]">location_on</span>
                    </span>
                    <div class="min-w-0">
                        <h2 class="font-title-md text-title-md text-on-surface font-bold">পাড়া ও ওয়ার্ড নির্বাচন</h2>
                        <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">
                            আপনার নিকটবর্তী ওয়ার্ড ও সেফ হাব বেছে নিন — সব হস্তান্তর দিনের আলোয় সেই পয়েন্টেই হবে।
                        </p>
                    </div>
                </div>

                <form method="POST" action="{{ route('onboarding.ward') }}" class="flex flex-col gap-space-md">
                    @csrf
                    @auth
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-space-sm">
                            @foreach($wards as $ward)
                                <label class="cursor-pointer">
                                    <input type="radio" name="ward_id" value="{{ $ward->id }}" class="peer sr-only"
                                           @checked((int) old('ward_id', auth()->user()->ward_id) === $ward->id)/>
                                    <span class="flex flex-col gap-1 p-space-sm rounded-xl border-2 border-outline-variant/50 bg-surface-container-lowest peer-checked:border-primary peer-checked:bg-primary-fixed/25 transition-colors h-full">
                                        <span class="flex items-center justify-between gap-1">
                                            <span class="font-label-lg text-label-lg text-on-surface font-semibold truncate">{{ $ward->name_en }}</span>
                                            <span class="font-bilingual-hint text-[11px] text-on-surface-variant shrink-0">{{ $ward->division }}</span>
                                        </span>
                                        <span class="font-bilingual-hint text-[11px] text-on-surface-variant truncate">{{ $ward->name_bn }}</span>
                                        <span class="mt-auto pt-1 inline-flex items-center gap-1 font-label-sm text-label-sm text-primary">
                                            <span class="material-symbols-outlined text-[13px]">hub</span>
                                            {{ $ward->safeHubs->count() }} সেফ হাব
                                        </span>
                                    </span>
                                </label>
                            @endforeach
                        </div>

                        <label class="flex items-start gap-2.5 p-3 rounded-xl bg-surface-container-low cursor-pointer">
                            <input type="checkbox" name="pledge" value="1" required class="mt-0.5 w-4 h-4 accent-[color:var(--color-primary)]"/>
                            <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">
                                আমি অঙ্গীকার করছি — কোনো অর্থ, উপহারের বিনিময়ে বিক্রয় বা দরদাম করব না; প্রতিবেশীর প্রয়োজনে কৃপাদৃষ্টি নয়, সম্মান দেখাব; এবং সেফ হাবের ৬-ডিজিট ওটিপি ছাড়া কোনো হস্তান্তর সম্পন্ন করব না।
                            </span>
                        </label>

                        <div class="flex items-center justify-between gap-2">
                            <a href="{{ route('onboarding.index', ['step' => 1]) }}" class="inline-flex items-center gap-1.5 font-label-md text-label-md text-on-surface-variant hover:text-primary">
                                <span class="material-symbols-outlined text-[16px]">arrow_back</span> পূর্বের ধাপ
                            </a>
                            <button type="submit" class="inline-flex items-center gap-2 px-space-md py-space-sm rounded-lg bg-primary text-on-primary font-label-lg text-label-lg">
                                <span class="material-symbols-outlined text-[18px]">verified_user</span> ওয়ার্ড সংরক্ষণ করুন
                            </button>
                        </div>
                    @else
                        <div class="flex flex-col sm:flex-row sm:items-center gap-space-sm p-space-md rounded-2xl bg-surface-container-lowest shadow-sm">
                            <span class="w-10 h-10 rounded-xl bg-surface-container flex items-center justify-center text-primary shrink-0">
                                <span class="material-symbols-outlined text-[20px]">lock</span>
                            </span>
                            <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant flex-1 min-w-0">
                                ওয়ার্ড সংরক্ষণ করতে সাইন-ইন করুন। ওরিয়েন্টেশনটি আপনি সাইন-ইন ছাড়াও পড়ে নিতে পারেন।
                            </p>
                            <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 px-space-md py-2 rounded-lg bg-primary text-on-primary font-label-md text-label-md shrink-0">
                                <span class="material-symbols-outlined text-[16px]">login</span> সাইন ইন
                            </a>
                        </div>
                        <a href="{{ route('onboarding.index', ['step' => 3]) }}" class="inline-flex items-center gap-1.5 font-label-md text-label-md text-primary font-semibold">
                            শপথ পড়ে দেখুন <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                        </a>
                    @endauth
                </form>
            </section>
        @endif

        {{-- STEP 3: pledge --}}
        @if($step === 3)
            <section class="flex flex-col gap-space-md">
                <div class="flex items-start gap-2.5">
                    <span class="w-10 h-10 rounded-xl bg-primary-fixed text-on-primary-fixed flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[20px]">handshake</span>
                    </span>
                    <div class="min-w-0">
                        <h2 class="font-title-md text-title-md text-on-surface font-bold">সংহতি শপথ ও প্রবেশ</h2>
                        <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">
                            এই তিনটি বাক্যেই হীবার নাগরিক চুক্তি — গ্রহণ করুন এবং আপনার প্রথম উপহার বা চাহিদা পোস্ট করুন।
                        </p>
                    </div>
                </div>

                <ul class="flex flex-col gap-2">
                    @foreach([
                        'আমি কোনো উপহার বিক্রি করব না, কোনো অর্থ বা দরদাম চাইব না।',
                        'প্রয়োজন প্রকাশকারী প্রতিবেশীকে কৃপা নয় — সমান মর্যাদায় দেখব।',
                        'সব হস্তান্তর কেবল পাবলিক সেফ হাবে ৬-ডিজিট ওটিপিতে সম্পন্ন করব।',
                    ] as $i => $line)
                        <li class="flex items-start gap-2.5 p-space-sm rounded-xl bg-surface-container-lowest shadow-sm">
                            <span class="w-7 h-7 rounded-full bg-primary text-on-primary flex items-center justify-center font-label-md text-label-md shrink-0">{{ $i + 1 }}</span>
                            <p class="font-label-lg text-label-lg text-on-surface">{{ $line }}</p>
                        </li>
                    @endforeach
                </ul>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-space-sm">
                    <a href="{{ route('listings.index') }}" class="flex flex-col gap-1 p-space-md rounded-2xl bg-primary text-on-primary shadow-sm">
                        <span class="material-symbols-outlined">explore</span>
                        <span class="font-title-sm text-title-sm font-bold">উপহার ব্রাউজ করুন</span>
                        <span class="font-bilingual-hint text-[11px] text-on-primary/85">আজকের উন্মুক্ত উপহারসমূহ</span>
                    </a>
                    <a href="{{ route('listings.create') }}" class="flex flex-col gap-1 p-space-md rounded-2xl bg-surface-container-lowest shadow-sm">
                        <span class="material-symbols-outlined text-primary">add_circle</span>
                        <span class="font-title-sm text-title-sm text-on-surface font-bold">উপহার দিন</span>
                        <span class="font-bilingual-hint text-[11px] text-on-surface-variant">অব্যবহৃত জিনিস প্রতিবেশীর কাজে লাগুক</span>
                    </a>
                    <a href="{{ route('wishlist.index') }}" class="flex flex-col gap-1 p-space-md rounded-2xl bg-surface-container-lowest shadow-sm">
                        <span class="material-symbols-outlined text-primary">favorite</span>
                        <span class="font-title-sm text-title-sm text-on-surface font-bold">কমিউনিটি উইশলিস্ট</span>
                        <span class="font-bilingual-hint text-[11px] text-on-surface-variant">প্রতিবেশীদের চাহিদা দেখুন</span>
                    </a>
                </div>

                <div class="flex items-center justify-between gap-2">
                    <a href="{{ route('onboarding.index', ['step' => 2]) }}" class="inline-flex items-center gap-1.5 font-label-md text-label-md text-on-surface-variant hover:text-primary">
                        <span class="material-symbols-outlined text-[16px]">arrow_back</span> পূর্বের ধাপ
                    </a>
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-2 px-space-md py-space-sm rounded-lg bg-primary-container text-on-primary font-label-lg text-label-lg">
                        প্রবেশ সম্পন্ন করুন <span class="material-symbols-outlined text-[18px]">check</span>
                    </a>
                </div>
            </section>
        @endif
    </div>
</div>
@endsection
