{{--
    নাগরিক সুরক্ষা ও রিপোর্ট কেন্দ্র — member_safety_incident_report_flow_hiba.

    Protocol strip → the two report targets (listing / chat & behaviour) →
    type + severity → the confidential detail → the privacy assurance. The
    reference code is generated server-side; nothing a reporter types here is
    ever shown publicly.
--}}
@extends('layouts.app')

@section('title', 'নাগরিক সুরক্ষা ও রিপোর্ট কেন্দ্র · Incident Reporting · Hiba')

@section('content')
<div class="flex flex-col w-full">
    <div class="max-w-[1080px] w-full mx-auto px-gutter-mobile lg:px-margin py-space-xl flex flex-col gap-space-lg">

        {{-- Protocol strip --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-xs rounded-xl bg-surface-container-low px-space-md py-space-sm">
            <span class="inline-flex items-center gap-1.5 font-label-sm text-label-sm text-primary font-semibold">
                <span class="material-symbols-outlined text-[16px]">verified_user</span> Protocol 104-Dignity
            </span>
            <span class="font-label-sm text-label-sm text-on-surface-variant">
                Civic Stewardship Active Queue: <span class="text-on-surface font-semibold">Normal</span> (Avg. Response 42 mins)
            </span>
        </div>

        {{-- Hero --}}
        <section class="relative overflow-hidden rounded-2xl bg-surface-container-lowest shadow-sm p-space-lg lg:p-space-xl">
            <div class="absolute -left-16 -bottom-20 w-64 h-64 rounded-full bg-tertiary-fixed/40 blur-3xl pointer-events-none"></div>
            <div class="relative z-10 flex flex-col gap-space-sm max-w-3xl">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-tertiary-fixed text-on-tertiary-fixed font-label-sm text-label-sm font-semibold w-fit">
                    <span class="material-symbols-outlined text-[14px]">shield_person</span>
                    নাগরিক ন্যায়পাল ও আত্মমর্যাদা সেল • Whistleblower Trust Gate
                </span>
                <h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">নাগরিক সুরক্ষা ও রিপোর্ট কেন্দ্র</h1>
                <p class="font-title-sm text-title-sm text-primary-container font-semibold">Civic Trust &amp; Incident Reporting Portal</p>
                <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
                    হীবা কোনো বাণিজ্যিক বিক্রয়স্থল নয়—এটি পারস্পরিক মানবমর্যাদা ও নিখরচায় উপহার বিনিময়ের একটি সমবায়ী বলয়। কোনো অনুচিত দাবি, অনৈতিক চাপ বা নিয়মভঙ্গের বিরুদ্ধে আপনার তথ্য আমাদের মঞ্চকে স্বচ্ছ ও নিরাপদ রাখে।
                </p>
                <div class="flex flex-wrap gap-2 pt-space-xs">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm">
                        <span class="material-symbols-outlined text-[14px]">shield_lock</span> 100% সুরক্ষিত ও গোপনীয়
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-surface-container font-label-sm text-label-sm text-on-surface-variant">
                        <span class="material-symbols-outlined text-[14px]">check_circle</span> GDPR &amp; Civic Privacy Compliant
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-surface-container font-label-sm text-label-sm text-on-surface-variant">
                        কোনো পরিস্থিতিতেই পরিচয় প্রকাশ করা হয় না
                    </span>
                </div>
            </div>
        </section>

        @if($errors->any())
            <div class="flex items-start gap-2 p-space-sm rounded-xl bg-error-container text-on-error-container font-label-md text-label-md">
                <span class="material-symbols-outlined text-[18px] shrink-0">error</span>
                <div class="min-w-0">
                    <p class="font-semibold">ফর্মটি সম্পূর্ণ হয়নি</p>
                    <ul class="list-disc pl-4">
                        @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                </div>
            </div>
        @endif

        <form method="POST" action="{{ route('safety.report.store') }}" class="flex flex-col gap-space-md">
            @csrf

            {{-- Step 01: target --}}
            <section class="rounded-2xl bg-surface-container-lowest shadow-sm p-space-md lg:p-space-lg flex flex-col gap-space-sm">
                <div class="flex items-center gap-2">
                    <span class="px-2 py-0.5 rounded-full bg-primary/10 text-primary font-label-sm text-label-sm font-semibold">Step 01 / ধাপ ০১</span>
                    <h2 class="font-title-sm text-title-sm text-on-surface font-bold">রিপোর্টের লক্ষ্য ও ধরন নির্ধারণ</h2>
                </div>
                <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">
                    Select whether the violation occurred on a specific gift listing or inside personal chat
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-sm">
                    @foreach([
                        ['listing', 'inventory_2', 'লিস্টিং রিপোর্ট', 'কোনো নির্দিষ্ট উপহারের ছবি, বিবরণ বা দাবি নিয়ে'],
                        ['chat', 'forum', 'চ্যাট ও ব্যক্তি আচরণ', 'কথোপকথন, হয়রানি বা চাপ প্রয়োগের অভিযোগ'],
                    ] as [$value, $icon, $label, $hint])
                        <label class="cursor-pointer">
                            <input type="radio" name="target" value="{{ $value }}" class="peer sr-only" @checked(old('target', $target) === $value)/>
                            <span class="flex items-start gap-2.5 p-space-md rounded-xl border-2 border-outline-variant/50 peer-checked:border-primary peer-checked:bg-primary-fixed/25 transition-colors">
                                <span class="w-9 h-9 rounded-lg bg-surface-container flex items-center justify-center text-primary shrink-0">
                                    <span class="material-symbols-outlined text-[18px]">{{ $icon }}</span>
                                </span>
                                <span class="min-w-0">
                                    <span class="block font-label-lg text-label-lg text-on-surface font-semibold">{{ $label }}</span>
                                    <span class="block font-bilingual-hint text-[11px] text-on-surface-variant">{{ $hint }}</span>
                                </span>
                            </span>
                        </label>
                    @endforeach
                </div>

                @if($listing)
                    <label class="flex flex-col gap-1">
                        <span class="font-label-md text-label-md text-on-surface font-semibold">সংশ্লিষ্ট উপহার (ঐচ্ছিক)</span>
                        <div class="relative">
                            <select name="listing_id" class="w-full h-11 pl-3.5 pr-9 rounded-lg bg-surface-container-low text-on-surface text-body-md appearance-none focus:outline-none focus:ring-2 focus:ring-primary/25">
                                <option value="">কোনো নির্দিষ্ট উপহার নয়</option>
                                @foreach(\App\Models\Listing::orderByDesc('published_at')->limit(20)->get() as $option)
                                    <option value="{{ $option->id }}" @selected((int) old('listing_id', $listing->id) === $option->id)>
                                        #{{ str_pad((string) $option->id, 4, '0', STR_PAD_LEFT) }} — {{ \Illuminate\Support\Str::limit($option->title, 48) }} ({{ $option->area }})
                                    </option>
                                @endforeach
                            </select>
                            <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-on-surface-variant pointer-events-none text-[18px]">expand_more</span>
                        </div>
                    </label>
                @endif
            </section>

            {{-- Step 02: what happened --}}
            <section class="rounded-2xl bg-surface-container-lowest shadow-sm p-space-md lg:p-space-lg flex flex-col gap-space-sm">
                <div class="flex items-center gap-2">
                    <span class="px-2 py-0.5 rounded-full bg-primary/10 text-primary font-label-sm text-label-sm font-semibold">Step 02 / ধাপ ০২</span>
                    <h2 class="font-title-sm text-title-sm text-on-surface font-bold">ঘটনার ধরন ও গুরুত্ব</h2>
                </div>

                <div class="flex flex-col gap-1">
                    <label for="reason" class="font-label-md text-label-md text-on-surface font-semibold">অভিযোগের ধরন *</label>
                    <div class="relative">
                        <select id="reason" name="reason" required class="w-full h-11 pl-3.5 pr-9 rounded-lg bg-surface-container-low text-on-surface text-body-md appearance-none focus:outline-none focus:ring-2 focus:ring-primary/25">
                            @foreach([
                                'বাণিজ্যিক বিক্রয়ের অপচেষ্টা (Commercial Exploitation)',
                                'হয়রানি বা অসম্মানজনক আচরণ (Harassment)',
                                'ভুল বা মিথ্যা তথ্য (Misleading Listing)',
                                'সেফ হাবে অনুপস্থিতি (Safe Hub No-show)',
                                'অনুচিত দাবি বা অর্থ চাওয়া (Improper Demand)',
                                'অন্যান্য নিয়মভঙ্গ (Other Policy Breach)',
                            ] as $option)
                                <option value="{{ $option }}" @selected(old('reason') === $option)>{{ $option }}</option>
                            @endforeach
                        </select>
                        <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-on-surface-variant pointer-events-none text-[18px]">expand_more</span>
                    </div>
                </div>

                <div class="flex flex-col gap-1.5">
                    <span class="font-label-md text-label-md text-on-surface font-semibold">গুরুত্ব (Severity) *</span>
                    <div class="flex flex-wrap gap-2">
                        @foreach(['low' => 'কম (Low)', 'medium' => 'মাঝারি (Medium)', 'high' => 'উচ্চ (High)'] as $value => $label)
                            <label class="cursor-pointer">
                                <input type="radio" name="severity" value="{{ $value }}" class="peer sr-only" @checked(old('severity', 'medium') === $value)/>
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-surface-container text-on-surface-variant font-label-md text-label-md peer-checked:bg-primary peer-checked:text-on-primary transition-colors">
                                    <span class="material-symbols-outlined text-[15px]">flag</span> {{ $label }}
                                </span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="flex flex-col gap-1">
                    <label for="detail" class="font-label-md text-label-md text-on-surface font-semibold">কী ঘটেছে বিস্তারিত লিখুন *</label>
                    <textarea id="detail" name="detail" rows="5" required minlength="20" maxlength="2000"
                              class="w-full rounded-lg bg-surface-container-low text-on-surface text-body-md p-3 focus:outline-none focus:ring-2 focus:ring-primary/25 placeholder:text-outline"
                              placeholder="তারিখ, সময়, সেফ হাবের নাম এবং যা ঘটেছে তা লিখুন — কোনো ব্যক্তিগত তথ্য বা ফোন নম্বর লিখবেন না।">{{ old('detail') }}</textarea>
                    <p class="font-bilingual-hint text-[11px] text-on-surface-variant">কমপক্ষে ২০ অক্ষর • সর্বোচ্চ ২০০০ অক্ষর</p>
                </div>

                <div class="flex flex-col gap-1">
                    <label for="evidence_note" class="font-label-md text-label-md text-on-surface font-semibold">প্রমাণ বা সাক্ষীর উল্লেখ (ঐচ্ছিক)</label>
                    <input id="evidence_note" name="evidence_note" type="text" maxlength="300" value="{{ old('evidence_note') }}"
                           class="w-full h-11 px-3.5 rounded-lg bg-surface-container-low text-on-surface text-body-md focus:outline-none focus:ring-2 focus:ring-primary/25 placeholder:text-outline"
                           placeholder="যেমন: চ্যাট স্ক্রিনশট সংরক্ষিত আছে, টেবিল নং ৪-এর মিডিয়েটর উপস্থিত ছিলেন"/>
                </div>

                <label class="flex items-start gap-2.5 p-3 rounded-xl bg-surface-container-low cursor-pointer">
                    <input type="checkbox" name="contact_consent" value="1" class="mt-0.5 w-4 h-4 accent-[color:var(--color-primary)]" @checked(old('contact_consent'))/>
                    <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">
                        প্রয়োজনে তদন্ত দল আমার সাথে যোগাযোগ করতে পারবে। এটি ঐচ্ছিক —সম্মতি না দিলেও রিপোর্ট সম্পূর্ণ গোপনীয়ভাবে প্রক্রিয়া করা হবে।
                    </span>
                </label>
            </section>

            {{-- Step 03: privacy + submit --}}
            <section class="rounded-2xl bg-surface-container-lowest shadow-sm p-space-md lg:p-space-lg flex flex-col gap-space-sm">
                <div class="flex items-center gap-2">
                    <span class="px-2 py-0.5 rounded-full bg-primary/10 text-primary font-label-sm text-label-sm font-semibold">Step 03 / ধাপ ০৩</span>
                    <h2 class="font-title-sm text-title-sm text-on-surface font-bold">গোপনীয়তা নিশ্চিতকরণ</h2>
                </div>
                <ul class="flex flex-col gap-2">
                    @foreach([
                        ['visibility_off', 'আপনার নাম বা ফোন নম্বর কোথাও প্রকাশ করা হয় না — আপনি সাইন-ইন না করেও রিপোর্ট করতে পারেন।'],
                        ['schedule', 'গড় প্রতিক্রিয়া সময় ৪২ মিনিট; জরুরি ঘটনায় ২৪ ঘণ্টার মধ্যে সিদ্ধান্ত।'],
                        ['gavel', 'প্রতিটি সিদ্ধান্ত দুইজন স্টুয়ার্ডের যৌথ পর্যালোচনায় নেওয়া হয়।'],
                    ] as [$icon, $text])
                        <li class="flex items-start gap-2">
                            <span class="material-symbols-outlined text-primary text-[18px] shrink-0">{{ $icon }}</span>
                            <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">{{ $text }}</span>
                        </li>
                    @endforeach
                </ul>

                <div class="flex flex-col sm:flex-row gap-2 pt-space-xs">
                    <button type="submit" class="inline-flex items-center justify-center gap-2 px-space-md py-space-sm rounded-lg bg-primary text-on-primary font-label-lg text-label-lg shadow-sm hover:bg-primary-container transition-colors">
                        <span class="material-symbols-outlined text-[18px]">shield_lock</span> গোপনীয়ভাবে রিপোর্ট জমা দিন
                    </button>
                    <a href="{{ route('safety.centre') }}" class="inline-flex items-center justify-center gap-2 px-space-md py-space-sm rounded-lg text-on-surface-variant font-label-lg text-label-lg hover:bg-surface-container transition-colors">
                        <span class="material-symbols-outlined text-[18px]">arrow_back</span> রিপোর্ট না করে ফিরে যান
                    </a>
                </div>
            </section>
        </form>

        {{-- Last report receipt --}}
        @if($lastReport)
            <a href="{{ route('safety.report.received', $lastReport) }}"
               class="flex flex-wrap items-center gap-2 p-space-sm rounded-xl bg-surface-container-low hover:bg-surface-container transition-colors">
                <span class="material-symbols-outlined text-primary text-[18px]">receipt_long</span>
                <span class="font-label-md text-label-md text-on-surface flex-1 min-w-0 truncate">আপনার সর্বশেষ রিপোর্ট — {{ $lastReport->reference }}</span>
                <span class="px-2 py-0.5 rounded-full bg-surface-container-lowest font-label-sm text-label-sm text-on-surface-variant">{{ ucfirst($lastReport->status) }}</span>
                <span class="material-symbols-outlined text-[16px] text-on-surface-variant">arrow_forward</span>
            </a>
        @endif
    </div>
</div>
@endsection
