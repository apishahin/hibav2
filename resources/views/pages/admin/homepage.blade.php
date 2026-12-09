@extends('layouts.admin')

@section('title', 'Home Page · Steward Portal')

@section('content')
@php
    $block = 'rounded-xl bg-surface-container-lowest shadow-sm p-space-lg flex flex-col gap-space-md';
    $label = 'font-label-md text-label-md text-on-surface font-semibold';
    $hint = 'font-bilingual-hint text-[11px] text-on-surface-variant';
    $field = 'w-full h-11 px-3.5 rounded-lg bg-surface-container-low text-on-surface text-body-md focus:outline-none focus:ring-2 focus:ring-primary/25';
    $area = 'w-full px-3.5 py-2.5 rounded-lg bg-surface-container-low text-on-surface text-body-md focus:outline-none focus:ring-2 focus:ring-primary/25';
@endphp

<div class="w-full px-gutter-mobile lg:px-space-xl py-space-lg flex flex-col gap-space-lg">

    {{-- Header written out rather than as the shared component: the public page must open in a new
         tab (a steward editing the hero wants the live page beside it, not instead of it), and the
         component has no action slot to hang that link on. --}}
    <div class="flex flex-col xl:flex-row xl:items-start justify-between gap-space-lg mb-space-xl">
        <div class="min-w-0">
            <div class="flex items-center gap-2 text-on-surface-variant font-label-sm text-label-sm mb-1.5 flex-wrap">
                <span>Steward</span>
                <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                <span>Overview</span>
                <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                <span class="text-primary font-semibold">Home Page</span>
            </div>
            <div class="flex items-baseline gap-space-sm flex-wrap">
                <h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">Home Page</h1>
                <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant hidden md:inline">হোম পেজ</span>
            </div>
            <p class="font-body-md text-body-md text-on-surface-variant max-w-3xl mt-1">
                What a first-time visitor sees: the heading, the two buttons, the numbers, and the order of everything below.
            </p>
        </div>
        <a href="{{ route('home') }}" target="_blank" rel="noopener"
           class="self-start inline-flex items-center gap-1.5 h-11 px-space-md rounded-lg bg-surface-container text-on-surface font-label-md text-label-md shrink-0">
            <span class="material-symbols-outlined text-[18px]">open_in_new</span>
            <span>হোম পেজ দেখুন</span>
            <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">Live page</span>
        </a>
    </div>

    {{-- --------------------------------------------------------------- HERO --}}
    <form method="POST" action="{{ route('admin.homepage.hero') }}" class="{{ $block }}">
        @csrf
        <div class="flex flex-col gap-1">
            <h2 class="font-title-md text-title-md text-on-surface font-bold">হিরো · The hero</h2>
            <p class="{{ $hint }}">
                বাঁদিকের লেখা আর ডানদিকের ছবি। কোনো ঘর খালি রাখলে আগের লেখাটাই ফিরে আসে — পেজে ফাঁকা জায়গা হবে না।
            </p>
        </div>

        @if($errors->any())
            <div class="rounded-lg bg-error-container px-space-md py-space-sm font-label-md text-label-md text-on-error-container">
                @foreach($errors->all() as $error)
                    <div class="flex items-center gap-2"><span class="material-symbols-outlined text-[16px]">error</span>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-space-md">
            <label class="flex flex-col gap-1">
                <span class="{{ $label }}">শিরোনাম (বাংলা) <span class="text-error">*</span></span>
                <input name="title_bn" value="{{ old('title_bn', $hero['title_bn']) }}" maxlength="140" required class="{{ $field }}"/>
                <span class="{{ $hint }}">এটাই সবচেয়ে বড় লেখা — বাঁকা ট্যাগ নেই, শুধু কথায়।</span>
            </label>
            <label class="flex flex-col gap-1">
                <span class="{{ $label }}">Heading (English) <span class="text-error">*</span></span>
                <input name="title_en" value="{{ old('title_en', $hero['title_en']) }}" maxlength="180" required class="{{ $field }}"/>
                <span class="{{ $hint }}">ছোট হিন্ট লাইনে দেখাবে, বাংলার নিচে।</span>
            </label>

            <label class="flex flex-col gap-1">
                <span class="{{ $label }}">উপ-শিরোনাম (বাংলা)</span>
                <input name="subtitle_bn" value="{{ old('subtitle_bn', $hero['subtitle_bn']) }}" maxlength="180" class="{{ $field }}"/>
            </label>
            <label class="flex flex-col gap-1">
                <span class="{{ $label }}">Subtitle (English)</span>
                <input name="subtitle_en" value="{{ old('subtitle_en', $hero['subtitle_en']) }}" maxlength="180" class="{{ $field }}"/>
            </label>

            <label class="flex flex-col gap-1">
                <span class="{{ $label }}">বর্ণনা (বাংলা)</span>
                <textarea name="body_bn" rows="3" maxlength="400" class="{{ $area }}">{{ old('body_bn', $hero['body_bn']) }}</textarea>
            </label>
            <label class="flex flex-col gap-1">
                <span class="{{ $label }}">Description (English)</span>
                <textarea name="body_en" rows="3" maxlength="400" class="{{ $area }}">{{ old('body_en', $hero['body_en']) }}</textarea>
            </label>

            <label class="flex flex-col gap-1">
                <span class="{{ $label }}">উপরের ছোট লেবেল (বাংলা)</span>
                <input name="eyebrow_bn" value="{{ old('eyebrow_bn', $hero['eyebrow_bn']) }}" maxlength="80" class="{{ $field }}"/>
            </label>
            <label class="flex flex-col gap-1">
                <span class="{{ $label }}">Eyebrow (English)</span>
                <input name="eyebrow_en" value="{{ old('eyebrow_en', $hero['eyebrow_en']) }}" maxlength="80" class="{{ $field }}"/>
            </label>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-space-md">
            <label class="flex flex-col gap-1">
                <span class="{{ $label }}">ছবির ফাইল <span class="text-error">*</span></span>
                <input name="photo" value="{{ old('photo', $hero['photo']) }}" required class="{{ $field }}"/>
                <span class="{{ $hint }}">শুধু ফাইলের নাম — ছবিটি <code>public/images/</code>-এ থাকতে হবে।</span>
            </label>
            <label class="flex flex-col gap-1">
                <span class="{{ $label }}">প্রধান বোতাম <span class="text-error">*</span></span>
                <select name="primary_button" class="{{ $field }}">
                    @foreach($buttons as $routeName => [$bn, $en])
                        <option value="{{ $routeName }}" @selected(old('primary_button', $hero['primary_button']) === $routeName)>{{ $bn }} · {{ $en }}</option>
                    @endforeach
                </select>
                <span class="{{ $hint }}">তালিকা থেকে বেছে নিন — বাইরের কোনো লিংক দেওয়ার সুযোগ নেই।</span>
            </label>
            <label class="flex flex-col gap-1">
                <span class="{{ $label }}">দ্বিতীয় বোতাম</span>
                <select name="secondary_button" class="{{ $field }}">
                    @foreach($buttons as $routeName => [$bn, $en])
                        <option value="{{ $routeName }}" @selected(old('secondary_button', $hero['secondary_button']) === $routeName)>{{ $bn }} · {{ $en }}</option>
                    @endforeach
                </select>
                <label class="inline-flex items-center gap-2 mt-1">
                    <input type="checkbox" name="secondary_on" value="1" @checked($hero['secondary_on']) class="w-4 h-4 rounded accent-primary"/>
                    <span class="{{ $hint }}">দ্বিতীয় বোতামটি দেখাও</span>
                </label>
            </label>
        </div>

        <div class="flex items-center gap-space-sm pt-space-xs">
            <button type="submit" class="inline-flex items-center gap-1.5 h-11 px-space-lg rounded-lg bg-primary text-on-primary font-label-lg text-label-lg">
                <span class="material-symbols-outlined text-[18px]">save</span>
                হিরো সংরক্ষণ করুন
            </button>
        </div>
    </form>

    {{-- ----------------------------------------------------------- COUNTERS --}}
    <form method="POST" action="{{ route('admin.homepage.counters') }}" class="{{ $block }}">
        @csrf
        <div class="flex flex-col gap-1">
            <h2 class="font-title-md text-title-md text-on-surface font-bold">সংখ্যার সারি · The counters</h2>
            <p class="{{ $hint }}">
                প্রতিটি টাইলে লেখা থাকবে সেটি <strong>লাইভ</strong> না <strong>প্রচারমূলক</strong>।
                লাইভ সংখ্যা ডেটাবেস থেকেই আসে — হাতে লেখা যায় না। প্রচারমূলক সংখ্যা আপনার নিজের দেওয়া,
                আর পেজে সেটা স্পষ্টভাবে প্রচারমূলক বলেই দেখায়।
            </p>
        </div>

        <div class="rounded-xl overflow-hidden border border-outline-variant/40">
            <div class="hidden md:grid grid-cols-12 gap-2 px-space-md py-2 bg-surface-container-low font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">
                <div class="col-span-1">চালু</div>
                <div class="col-span-4">টাইল ও লেবেল</div>
                <div class="col-span-2">ধরন</div>
                <div class="col-span-2">সংখ্যা</div>
                <div class="col-span-3">বাংলা নোট</div>
            </div>

            @foreach($counterDefinitions as $key)
                @php
                    // The tile the public page is showing right now — same source, so the numbers on
                    // this screen are the numbers on the page, not a second copy of them.
                    $tile = collect($counters)->firstWhere('key', $key) ?? ['key' => $key, 'label_bn' => $key, 'label_en' => '', 'live' => true, 'note_bn' => '', 'value' => 0];
                @endphp
                <div class="grid grid-cols-1 md:grid-cols-12 gap-2 px-space-md py-space-sm border-t border-outline-variant/40 items-center">
                    <div class="md:col-span-1">
                        <input type="checkbox" name="counters[{{ $key }}][on]" value="1"
                               @checked(old("counters.$key.on", true)) class="w-4 h-4 rounded accent-primary"/>
                    </div>
                    <div class="md:col-span-4 flex flex-col">
                        <input name="counters[{{ $key }}][label_bn]" value="{{ old("counters.$key.label_bn", $tile['label_bn']) }}"
                               maxlength="60" class="h-9 px-2 rounded-lg bg-surface-container-low font-label-md text-label-md text-on-surface"/>
                        <span class="{{ $hint }}">{{ $tile['label_en'] }} · ডেটাবেসে {{ $live[str_replace(['gifts','given','neighbours','hubs'], ['live_gifts','completed','members','hubs'], $key)] ?? '—' }}</span>
                    </div>
                    <div class="md:col-span-2">
                        <select name="counters[{{ $key }}][mode]" class="w-full h-9 px-2 rounded-lg bg-surface-container-low font-label-sm text-label-sm">
                            <option value="live" @selected(old("counters.$key.mode", $tile['live'] ? 'live' : 'promo') === 'live')>লাইভ</option>
                            <option value="promo" @selected(old("counters.$key.mode", $tile['live'] ? 'live' : 'promo') === 'promo')>প্রচারমূলক</option>
                        </select>
                    </div>
                    <div class="md:col-span-2">
                        <input type="number" min="0" max="9999999" name="counters[{{ $key }}][value]"
                               value="{{ old("counters.$key.value", $tile['value']) }}"
                               class="w-full h-9 px-2 rounded-lg bg-surface-container-low font-label-sm text-label-sm"/>
                        <span class="{{ $hint }}">{{ $tile['live'] ? 'ডেটাবেস থেকে আসছে' : 'আপনার দেওয়া সংখ্যা' }}</span>
                    </div>
                    <div class="md:col-span-3">
                        <input name="counters[{{ $key }}][note_bn]" value="{{ old("counters.$key.note_bn", $tile['note_bn']) }}"
                               maxlength="80" placeholder="যেমন: এখনই তালিকায় খোলা"
                               class="w-full h-9 px-2 rounded-lg bg-surface-container-low font-label-sm text-label-sm"/>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="flex items-center gap-space-sm">
            <button type="submit" class="inline-flex items-center gap-1.5 h-11 px-space-lg rounded-lg bg-primary text-on-primary font-label-lg text-label-lg">
                <span class="material-symbols-outlined text-[18px]">save</span>
                সংখ্যা সংরক্ষণ করুন
            </button>
            <span class="{{ $hint }}">
                এখন ডেটাবেসে: {{ $live['live_gifts'] }}টি উপহার · {{ $live['completed'] }}টি সম্পন্ন হস্তান্তর · {{ $live['members'] }} জন সদস্য · {{ $live['hubs'] }}টি হাব
            </span>
        </div>
    </form>

    {{-- ----------------------------------------------------------- SECTIONS --}}
    <form method="POST" action="{{ route('admin.homepage.sections') }}" class="{{ $block }}">
        @csrf
        <div class="flex flex-col gap-1">
            <h2 class="font-title-md text-title-md text-on-surface font-bold">সেকশনের ক্রম · Section order</h2>
            <p class="{{ $hint }}">
                তীর চেপে উপরে-নিচে সরান, আর যে সেকশন চাইছেন না সেটি বন্ধ করে দিন। হিরো বন্ধ করা যায় না —
                ফাঁকা হোম পেজ কোনো সেটিং নয়, সেটা একটা ত্রুটি। খালি সেকশন (যেমন কোনো গল্প না থাকলে গল্পের
                সেকশন) নিজে থেকেই বাদ পড়ে।
            </p>
        </div>

        <ol class="flex flex-col gap-2" data-section-list>
            @foreach($sections as $i => $section)
                <li class="flex items-center gap-space-sm p-space-sm rounded-xl bg-surface-container-low" data-section-row>
                    <input type="hidden" name="order[]" value="{{ $section['key'] }}" data-order-input/>
                    <span class="w-7 h-7 rounded-lg bg-surface-container-lowest flex items-center justify-center font-label-sm text-label-sm text-on-surface-variant shrink-0">{{ $i + 1 }}</span>
                    <span class="material-symbols-outlined text-[18px] text-primary shrink-0">{{ $section['icon'] }}</span>
                    <span class="min-w-0 flex flex-col">
                        <span class="font-label-md text-label-md text-on-surface truncate">{{ $section['bn'] }}</span>
                        <span class="{{ $hint }}">{{ $section['en'] }}</span>
                    </span>
                    <span class="ml-auto flex items-center gap-1 shrink-0">
                        <label class="inline-flex items-center gap-1.5 mr-2">
                            <input type="checkbox" name="off[]" value="{{ $section['key'] }}"
                                   @checked(! $section['on']) @disabled($section['required'])
                                   class="w-4 h-4 rounded accent-primary"/>
                            <span class="{{ $hint }}">{{ $section['required'] ? 'সবসময় চালু' : 'বন্ধ' }}</span>
                        </label>
                        <button type="button" data-move="up" aria-label="উপরে সরান"
                                class="w-8 h-8 rounded-lg bg-surface-container-lowest text-on-surface-variant hover:bg-surface-container-high">
                            <span class="material-symbols-outlined text-[18px]">arrow_upward</span>
                        </button>
                        <button type="button" data-move="down" aria-label="নিচে সরান"
                                class="w-8 h-8 rounded-lg bg-surface-container-lowest text-on-surface-variant hover:bg-surface-container-high">
                            <span class="material-symbols-outlined text-[18px]">arrow_downward</span>
                        </button>
                    </span>
                </li>
            @endforeach
        </ol>

        <div class="flex items-center gap-space-sm">
            <button type="submit" class="inline-flex items-center gap-1.5 h-11 px-space-lg rounded-lg bg-primary text-on-primary font-label-lg text-label-lg">
                <span class="material-symbols-outlined text-[18px]">save</span>
                ক্রম সংরক্ষণ করুন
            </button>
            <span class="{{ $hint }}">সংরক্ষণের পরেই পেজটা এই ক্রমে সাজবে।</span>
        </div>
    </form>

    {{-- ---------------------------------------------------------- CAMPAIGN --}}
    <div class="{{ $block }}">
        <h2 class="font-title-md text-title-md text-on-surface font-bold">ফিচার্ড ক্যাম্পেইন</h2>
        <p class="{{ $hint }}">
            ক্যাম্পেইন সেকশনটি দেখায় কেবল তখনই, যখন কোনো ক্যাম্পেইন "ফিচার্ড" করা থাকে। এখন:
            @if($featured)
                <strong>{{ $featured->title }}</strong>
            @else
                কোনো ক্যাম্পেইন ফিচার্ড নয় — তাই পেজে ওই স্ট্রিপটি আসবে না
            @endif
        </p>
        <a href="{{ route('admin.campaigns') }}" class="self-start inline-flex items-center gap-1.5 h-10 px-space-md rounded-lg bg-surface-container text-on-surface font-label-md text-label-md">
            <span class="material-symbols-outlined text-[18px]">volunteer_activism</span>
            ক্যাম্পেইন পরিচালনা করুন
        </a>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Section order, without a dependency. The arrows move a row and rewrite the hidden `order[]`
// inputs in the DOM order — so what the steward sees is exactly what the form posts.
(function () {
    const list = document.querySelector('[data-section-list]');
    if (!list) return;

    const renumber = () => {
        [...list.querySelectorAll('[data-section-row]')].forEach((row, i) => {
            const badge = row.querySelector('span');
            if (badge) badge.textContent = i + 1;
        });
    };

    list.addEventListener('click', (e) => {
        const btn = e.target.closest('[data-move]');
        if (!btn) return;
        const row = btn.closest('[data-section-row]');
        if (!row) return;

        if (btn.dataset.move === 'up' && row.previousElementSibling) {
            list.insertBefore(row, row.previousElementSibling);
        } else if (btn.dataset.move === 'down' && row.nextElementSibling) {
            list.insertBefore(row.nextElementSibling, row);
        }
        renumber();
    });
})();
</script>
@endpush
