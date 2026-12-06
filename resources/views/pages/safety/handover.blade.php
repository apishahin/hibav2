@extends('layouts.app')

@section('title', 'হস্তান্তরের নিরাপত্তা ও পলিসি · Handover Safety · Hiba')

@section('content')
@php
    use App\Support\HandoverPolicy;

    $block = 'rounded-2xl bg-surface-container-lowest shadow-sm p-space-md lg:p-space-lg flex flex-col gap-space-md';
    $label = 'font-label-md text-label-md text-on-surface font-semibold';
    $hint = 'font-bilingual-hint text-[11px] text-on-surface-variant';

    $methodRows = [
        'direct'  => ['সরাসরি হাতে হাতে', 'Direct handover', 'handshake',
                      'দুই প্রতিবেশী নিজেরাই দেখা করেন — সময় ও জায়গা প্ল্যান স্ক্রিনে ঠিক হয়, কোড মিলিয়ে হস্তান্তর শেষ হয়।'],
        'courier' => ['কুরিয়ার/ডেলিভারি', 'Courier', 'local_shipping',
                      'হাবের ঠিকানায় ডেলিভারি — বাসার ঠিকানা বা ফোন নম্বর কাউকে দিতে হয় না।'],
        'hub'     => ['সেফ হাবে', 'At a safe hub', 'storefront',
                      'স্টুয়ার্ডের তত্ত্বাবধানে হাবের ভেতরে — মাইক্রো-স্পট (টেবিল/বেঞ্চ) পর্যন্ত ঠিক করা যায়।'],
    ];
    // The rule a member can rely on. These are sentences, not a settings dump — the numbers
    // still come from HandoverPolicy, so a steward changing the policy edits this page too.
    $rules = [
        ['কখন দেখা হবে', 'অন্তত '.HandoverPolicy::minNoticeHours().' ঘণ্টা পরে, সর্বোচ্চ '
            .HandoverPolicy::maxDaysAhead().' দিনের মধ্যে · '.HandoverPolicy::slotMinutes().'-মিনিটের স্লট', 'schedule'],
        ['কতবার সময় বদলানো যাবে', HandoverPolicy::rescheduleAllowed()
            ? 'একই হস্তান্তরে সর্বোচ্চ '.HandoverPolicy::maxReschedules().' বার'
            : 'স্টুয়ার্ড সময় বদলানো বন্ধ রেখেছেন', 'event_repeat'],
        ['না নিলে কী হবে', 'নির্ধারিত সময়ের '.HandoverPolicy::expiryDays()
            .' দিন পরে উপহারটি স্বয়ংক্রিয়ভাবে ফিরে যায় — দাতা চাইলে আবার লাইভ করতে পারেন', 'hourglass_bottom'],
        ['দাতার নিজের তারিখ', HandoverPolicy::dateRequired()
            ? 'দাতা তারিখ দিলে সেটিই আগে — এরমধ্যে কেউ না নিলে তালিকা থেকে সরে যায়'
            : 'তারিখ দেওয়া বাধ্যতামূলক নয়', 'event_available'],
        ['কী প্রকাশ পায় না', 'ফোন নম্বর, বাসার ঠিকানা, দুই পক্ষের আসল পরিচয় — কিছুই নয়', 'visibility_off'],
    ];
@endphp

<div class="mx-auto w-full max-w-3xl flex flex-col gap-space-lg py-space-md">

    {{-- ------------------------------------------------------------ header --}}
    <div class="flex flex-col gap-1">
        <nav class="flex items-center gap-1.5 {{ $hint }}">
            <a href="{{ route('safety.index') }}" class="hover:underline">সুরক্ষা</a>
            <span class="material-symbols-outlined text-[14px]">chevron_right</span>
            <span>হস্তান্তরের নিরাপত্তা</span>
        </nav>
        <h1 class="font-headline-sm text-headline-sm text-on-surface font-bold">
            হস্তান্তর কখন, কোথায়, কীভাবে — আর কে দেখছে
        </h1>
        <p class="font-body-sm text-body-sm text-on-surface-variant">
            পুরো প্রক্রিয়াটি এক জায়গায়, সৎভাবে। নিচের প্রতিটি সংখ্যা স্টুয়ার্ডের সেট করা পলিসি থেকে
            আসে — লুকানো নিয়ম নেই।
        </p>
    </div>

    {{-- ------------------------------------------------- the three methods --}}
    <div class="{{ $block }}">
        <div class="flex flex-col gap-1">
            <span class="{{ $label }}">তিনটি মাধ্যম</span>
            <p class="{{ $hint }}">স্টুয়ার্ড যেটি চালু রাখেন, শুধু সেটিই প্ল্যান স্ক্রিনে বাছা যায়।</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-space-sm">
            @foreach($methodRows as $key => [$bn, $en, $icon, $copy])
                @php $on = HandoverPolicy::allows($key); @endphp
                <div class="flex flex-col gap-1.5 p-space-sm rounded-xl {{ $on ? 'bg-surface-container-low' : 'bg-surface-container/40 opacity-70' }}">
                    <div class="flex items-center justify-between">
                        <span class="flex items-center gap-1.5 {{ $label }}">
                            <span class="material-symbols-outlined text-[18px] text-primary">{{ $icon }}</span>{{ $bn }}
                        </span>
                        <span class="px-2 py-0.5 rounded-full font-label-sm text-[10px] font-semibold {{ $on ? 'bg-primary-fixed text-on-primary-fixed' : 'bg-surface-container text-on-surface-variant' }}">
                            {{ $on ? 'চালু' : 'বন্ধ' }}
                        </span>
                    </div>
                    <span class="{{ $hint }}">{{ $en }}</span>
                    <span class="font-body-sm text-body-sm text-on-surface-variant">{{ $copy }}</span>
                </div>
            @endforeach
        </div>
    </div>

    {{-- ------------------------------------------------------ the rule table --}}
    <div class="{{ $block }}">
        <div class="flex flex-col gap-1">
            <span class="{{ $label }}">যে নিয়মগুলো মানা হয়</span>
            <p class="{{ $hint }}">এগুলোই সার্ভারে যাচাই হয় — পর্দায় নিষ্ক্রিয় বাটনের উপর ছাড়া কিছুই নেই।</p>
        </div>
        <div class="flex flex-col divide-y divide-outline-variant/40">
            @foreach($rules as [$title, $value, $icon])
                <div class="flex items-start gap-2.5 py-2.5">
                    <span class="material-symbols-outlined text-[18px] text-primary shrink-0 mt-0.5">{{ $icon }}</span>
                    <div class="min-w-0 flex flex-col">
                        <span class="font-label-md text-label-md text-on-surface">{{ $title }}</span>
                        <span class="font-body-sm text-body-sm text-on-surface-variant">{{ $value }}</span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- ------------------------------------------------------- what you hold --}}
    <div class="{{ $block }}">
        <div class="flex flex-col gap-1">
            <span class="{{ $label }}">আপনার হাতে কী থাকে</span>
            <p class="{{ $hint }}">পাস তৈরি হলে দুই পক্ষের কাছেই আলাদা করে যায় — কোড এক পক্ষ বলবেন, অন্য পক্ষ লিখবেন।</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-sm">
            <div class="rounded-xl bg-surface-container-low p-space-sm flex flex-col gap-1">
                <span class="flex items-center gap-1.5 {{ $label }}">
                    <span class="material-symbols-outlined text-[18px] text-primary">key</span> ৬-সংখ্যার পাস কোড
                </span>
                <span class="{{ $hint }}">স্ক্রিনে ছাপা হয় না — গিফট ধরে থাকা পক্ষ বলবেন, অন্যপক্ষ লিখবেন। মিললেই হস্তান্তর শেষ।</span>
            </div>
            <div class="rounded-xl bg-surface-container-low p-space-sm flex flex-col gap-1">
                <span class="flex items-center gap-1.5 {{ $label }}">
                    <span class="material-symbols-outlined text-[18px] text-primary">qr_code_2</span> QR পাস
                </span>
                <span class="{{ $hint }}">হাবের পর্দায় স্ক্যান হয়; স্ক্যান আর কোড — দুটোই লাগে, একটাই নয়।</span>
            </div>
            <div class="rounded-xl bg-surface-container-low p-space-sm flex flex-col gap-1">
                <span class="flex items-center gap-1.5 {{ $label }}">
                    <span class="material-symbols-outlined text-[18px] text-primary">forum</span> থ্রেড
                </span>
                <span class="{{ $hint }}">সব কথা অ্যাপের ভেতরে — নম্বর দেওয়া লাগে না, নিজের পাঠানো বার্তা ১৫ মিনিটে মুছে ফেলা যায়।</span>
            </div>
            <div class="rounded-xl bg-surface-container-low p-space-sm flex flex-col gap-1">
                <span class="flex items-center gap-1.5 {{ $label }}">
                    <span class="material-symbols-outlined text-[18px] text-primary">shield_person</span> মিডিয়েটর
                </span>
                <span class="{{ $hint }}">হাবের হস্তান্তরে স্টুয়ার্ড উপস্থিত থাকতে পারেন — কে আছেন, মিডিয়েটর ডেস্কে দেখা যায়।</span>
            </div>
        </div>
    </div>

    {{-- ------------------------------------------------------------ actions --}}
    <div class="flex flex-wrap items-center gap-space-sm">
        <a href="{{ route('requests.index') }}"
           class="inline-flex items-center gap-1.5 h-11 px-space-lg rounded-lg bg-primary text-on-primary font-label-lg text-label-lg">
            <span class="material-symbols-outlined text-[18px]">event_available</span>
            আমার হস্তান্তরগুলো
        </a>
        <a href="{{ route('safety.report') }}"
           class="inline-flex items-center gap-1.5 h-11 px-space-lg rounded-lg bg-surface-container text-on-surface font-label-lg text-label-lg">
            <span class="material-symbols-outlined text-[18px]">flag</span>
            কিছু ভুল মনে হচ্ছে?
        </a>
        <a href="{{ route('hubs.map') }}" class="inline-flex items-center h-11 px-space-lg rounded-lg bg-surface-container-low text-on-surface-variant font-label-lg text-label-lg">
            হাবের ম্যাপ
        </a>
    </div>
</div>
@endsection
