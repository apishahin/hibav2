@extends('layouts.admin')

@section('title', 'Give-an-item form · Steward Portal')

@section('content')
@php
    $block = 'rounded-xl bg-surface-container-lowest shadow-sm p-space-lg flex flex-col gap-space-md';
    $hint = 'font-bilingual-hint text-[11px] text-on-surface-variant';
    $label = 'font-label-md text-label-md text-on-surface font-semibold';
@endphp

<div class="w-full px-gutter-mobile lg:px-space-xl py-space-lg flex flex-col gap-space-lg">

    <div class="flex flex-col xl:flex-row xl:items-start justify-between gap-space-lg mb-space-md">
        <div class="min-w-0">
            <div class="flex items-center gap-2 text-on-surface-variant font-label-sm text-label-sm mb-1.5 flex-wrap">
                <span>Steward</span>
                <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                <span>Community &amp; Growth</span>
                <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                <span class="text-primary font-semibold">Give-an-item form</span>
            </div>
            <div class="flex items-baseline gap-space-sm flex-wrap">
                <h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">Give-an-item form</h1>
                <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant hidden md:inline">উপহার দেওয়ার ফর্ম</span>
            </div>
            <p class="font-body-md text-body-md text-on-surface-variant max-w-3xl mt-1">
                Which fields a member sees when they post a gift, which of them they cannot skip, and
                whether the form is three steps and keeps a draft.
            </p>
        </div>
        <div class="flex items-center gap-space-sm shrink-0">
            <a href="{{ route('listings.create') }}" target="_blank" rel="noopener"
               class="self-start inline-flex items-center gap-1.5 h-11 px-space-md rounded-lg bg-surface-container text-on-surface font-label-md text-label-md">
                <span class="material-symbols-outlined text-[18px]">open_in_new</span>
                <span>ফর্ম দেখুন</span>
                <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">Live</span>
            </a>
            <form method="POST" action="{{ route('admin.donation.reset') }}">
                @csrf
                <button type="submit" class="inline-flex items-center gap-1.5 h-11 px-space-md rounded-lg bg-surface-container-low text-on-surface-variant font-label-md text-label-md hover:text-error">
                    <span class="material-symbols-outlined text-[18px]">restart_alt</span>
                    রিসেট
                </button>
            </form>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.donation.save') }}" class="flex flex-col gap-space-lg">
        @csrf

        {{-- ------------------------------------------------------- the two big switches --}}
        <div class="{{ $block }}">
            <h2 class="font-title-md text-title-md text-on-surface font-bold">ফর্মের ধরন</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-space-md">
                <label class="flex items-start gap-space-sm p-space-md rounded-lg bg-surface-container-low cursor-pointer">
                    <input type="checkbox" name="steps_on" value="1" @checked($settings['steps_on']) class="w-5 h-5 rounded accent-primary mt-0.5"/>
                    <span class="flex flex-col">
                        <span class="{{ $label }}">ধাপে ধাপে (তিন ধাপ)</span>
                        <span class="{{ $hint }}">
                            বন্ধ করলে পুরো ফর্ম এক পাতায় — যে সদস্য স্ক্রল করে একবারে সব দেখতে চান।
                            মোবাইলে ফর্মটি ৮ পর্দা লম্বা হয়, তাই ডিফল্ট চালু।
                        </span>
                    </span>
                </label>
                <label class="flex items-start gap-space-sm p-space-md rounded-lg bg-surface-container-low cursor-pointer">
                    <input type="checkbox" name="draft_on" value="1" @checked($settings['draft_on']) class="w-5 h-5 rounded accent-primary mt-0.5"/>
                    <span class="flex flex-col">
                        <span class="{{ $label }}">খসড়া সংরক্ষণ</span>
                        <span class="{{ $hint }}">
                            অর্ধেক ভরা ফর্ম সদস্যের নিজের অ্যাকাউন্টে থেকে যায়; ফোন বন্ধ হলেও ফিরে এসে
                            যেখানে ছিলেন সেখান থেকেই শুরু করতে পারেন।
                        </span>
                    </span>
                </label>
            </div>
        </div>

        {{-- --------------------------------------------------------------- the fields --}}
        @foreach($steps as $stepKey => [$stepBn, $stepEn, $icon])
            <div class="{{ $block }}">
                <div class="flex items-center gap-space-sm">
                    <span class="material-symbols-outlined text-[20px] text-primary">{{ $icon }}</span>
                    <div class="flex flex-col">
                        <h2 class="font-title-md text-title-md text-on-surface font-bold">{{ $stepBn }}</h2>
                        <span class="{{ $hint }}">{{ $stepEn }}</span>
                    </div>
                </div>

                <div class="rounded-xl overflow-hidden border border-outline-variant/40">
                    <div class="hidden md:grid grid-cols-12 gap-2 px-space-md py-2 bg-surface-container-low font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">
                        <div class="col-span-1">দেখাবে</div>
                        <div class="col-span-7">ঘর</div>
                        <div class="col-span-4">বাধ্যতামূলক</div>
                    </div>

                    @foreach($fields as $key => $meta)
                        @continue($meta['step'] !== $stepKey)
                        @php
                            $on = $settings['fields'][$key]['on'];
                            $required = $settings['fields'][$key]['required'];
                            $pinned = $key === 'consent';
                            $locked = in_array($key, $structural, true) || $pinned;
                        @endphp
                        <div class="grid grid-cols-1 md:grid-cols-12 gap-2 px-space-md py-space-sm border-t border-outline-variant/40 items-center">
                            <div class="md:col-span-1">
                                <input type="checkbox" name="fields[{{ $key }}][on]" value="1"
                                       @checked($on) @disabled($pinned)
                                       class="w-4 h-4 rounded accent-primary"/>
                            </div>
                            <div class="md:col-span-7 flex flex-col">
                                <span class="{{ $label }}">{{ $meta['bn'] }}
                                    @if($locked)
                                        <span class="font-bilingual-hint text-[10px] text-primary">· সবসময় চালু</span>
                                    @endif
                                </span>
                                <span class="{{ $hint }}">{{ $meta['en'] }}</span>
                            </div>
                            <div class="md:col-span-4">
                                <label class="inline-flex items-center gap-2">
                                    <input type="checkbox" name="fields[{{ $key }}][required]" value="1"
                                           @checked($required) @disabled(! $on || $pinned)
                                           class="w-4 h-4 rounded accent-primary"/>
                                    <span class="{{ $hint }}">না দিলে প্রকাশ হবে না</span>
                                </label>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if($stepKey === 'item')
                    <label class="flex flex-col gap-1 max-w-xs">
                        <span class="{{ $label }}">সর্বনিম্ন কতটি ছবি</span>
                        <select name="photo_min" class="h-11 px-3 rounded-lg bg-surface-container-low text-on-surface font-body-md">
                            @for($i = 0; $i <= $photoMax; $i++)
                                <option value="{{ $i }}" @selected((int) $settings['photo_min'] === $i)>
                                    {{ $i === 0 ? 'ছবি বাধ্যতামূলক নয়' : $i.'টি ছবি লাগবে' }}
                                </option>
                            @endfor
                        </select>
                        <span class="{{ $hint }}">
                            ছবি বন্ধ করে দিলে এই সংখ্যা নিজে থেকেই শূন্য হয়ে যায় — যে ঘর নেই, সেটা দাবি করা যায় না।
                        </span>
                    </label>
                @endif
            </div>
        @endforeach

        <div class="flex items-center gap-space-sm">
            <button type="submit" class="inline-flex items-center gap-1.5 h-11 px-space-lg rounded-lg bg-primary text-on-primary font-label-lg text-label-lg">
                <span class="material-symbols-outlined text-[18px]">save</span>
                সংরক্ষণ করুন
            </button>
            <span class="{{ $hint }}">সংরক্ষণের পরেই সদস্যদের ফর্মটা এই রূপে সাজবে।</span>
        </div>
    </form>

    <div class="{{ $block }}">
        <h2 class="font-title-md text-title-md text-on-surface font-bold">যেগুলো বন্ধ করা যায় না</h2>
        <ul class="flex flex-col gap-1 font-body-sm text-body-sm text-on-surface-variant">
            <li class="flex items-start gap-2">
                <span class="material-symbols-outlined text-[16px] text-primary mt-0.5">info</span>
                <span><strong class="text-on-surface">উপহারের নাম, বিবরণ, ক্যাটাগরি, অবস্থা</strong> — এই চারটি ছাড়া
                    তালিকা তৈরি হয় না; কার্ড, ফিল্টার আর API সবই এগুলো পড়ে। এগুলো <em>বাধ্যতামূলক</em> বন্ধ
                    করা যায়, ঘরটা সরানো যায় না।</span>
            </li>
            <li class="flex items-start gap-2">
                <span class="material-symbols-outlined text-[16px] text-primary mt-0.5">info</span>
                <span><strong class="text-on-surface">নাগরিক অঙ্গীকার</strong> — এই ঘরটা সবসময় থাকবে। যে তালিকা
                    এই প্রতিশ্রুতি ছাড়া প্রকাশ পায়, সেটা উপহার নয় — সেটা অচেনা এক বেচাকেনা।</span>
            </li>
        </ul>
    </div>
</div>
@endsection
