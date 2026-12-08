@extends('layouts.app')

@section('title', 'কীভাবে উপহারটি নেবেন · ' . ($handover->listing?->title ?? 'Hiba'))

@section('content')
@php
    $block = 'rounded-2xl bg-surface-container-lowest shadow-sm p-space-md lg:p-space-lg flex flex-col gap-space-md';
    $label = 'font-label-md text-label-md text-on-surface font-semibold';
    $hint = 'font-bilingual-hint text-[11px] text-on-surface-variant';
    $listing = $handover->listing;
    // The same rule the server enforces (recipientCanChoose). Shown, not relied on — the POST
    // checks it again, because a hidden form is not a permission.
    $canChoose = $handover->recipientCanChoose(auth()->id());
@endphp

<div class="mx-auto w-full max-w-3xl flex flex-col gap-space-lg py-space-md">

    {{-- ------------------------------------------------------------ header --}}
    <div class="flex flex-col gap-1">
        <nav class="flex items-center gap-1.5 {{ $hint }} text-on-surface-variant">
            <a href="{{ route('requests.index') }}" class="hover:underline">কার্যক্রম</a>
            <span class="material-symbols-outlined text-[14px]">chevron_right</span>
            <a href="{{ route('handovers.pin', $handover) }}" class="hover:underline">পাস</a>
            <span class="material-symbols-outlined text-[14px]">chevron_right</span>
            <span>মাধ্যম বাছাই</span>
        </nav>
        <h1 class="font-headline-sm text-headline-sm text-on-surface font-bold">
            উপহারটি আপনি কীভাবে নিতে চান
        </h1>
        <p class="font-body-sm text-body-sm text-on-surface-variant">
            দাতা একাধিক পথ খোলা রেখেছেন — যেটি আপনার জন্য সহজ, সেটি বেছে নিন।
            বেছে নেওয়ার সাথে সাথেই দুই পক্ষের কাছে ৬-ডিজিট পাস চলে যাবে।
        </p>
    </div>

    @if($errors->any())
        <div class="rounded-xl bg-error-container px-space-lg py-space-sm font-label-md text-label-md text-on-error-container">
            @foreach($errors->all() as $error)
                <div class="flex items-center gap-2"><span class="material-symbols-outlined text-[18px]">error</span>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- ------------------------------------------------------- the gift card --}}
    <div class="{{ $block }}">
        <div class="flex items-center gap-3">
            <img src="{{ $listing?->primaryPhoto() }}" alt="" class="w-16 h-16 rounded-xl object-cover shrink-0"/>
            <div class="min-w-0">
                <p class="font-title-sm text-title-sm text-on-surface font-bold truncate">{{ $listing?->title }}</p>
                <p class="{{ $hint }}">
                    দাতা: {{ $handover->donor?->name ?? 'প্রতিবেশী' }}
                    · {{ $handover->scheduled_at?->format('d M Y, H:i') }}
                </p>
            </div>
            <span class="ml-auto shrink-0 px-2.5 py-1 rounded-full bg-secondary-fixed/60 text-on-secondary-fixed font-label-sm text-label-sm">
                {{ count($offers) }}টি পথ খোলা
            </span>
        </div>
    </div>

    {{-- -------------------------------------------------------- the choice --}}
    @if($canChoose)
        <form method="POST" action="{{ route('handovers.method.store', $handover) }}" class="{{ $block }}">
            @csrf

            <div class="flex flex-col gap-1">
                <span class="{{ $label }}">একটি বেছে নিন <span class="text-error">*</span></span>
                <p class="{{ $hint }}">
                    প্রতিটির পাশে যা লেখা আছে, সেটিই বেছে নেওয়ার পর আপনার পাসে দেখাবে — কোথায়, কী নিয়ে যেতে হবে।
                </p>
            </div>

            <div class="flex flex-col gap-space-sm">
                @foreach($offers as $offer)
                    @php $old = old('method'); @endphp
                    <label class="flex items-start gap-3 p-space-md rounded-xl bg-surface-container-low hover:bg-surface-container transition-colors cursor-pointer">
                        <input type="radio" name="method" value="{{ $offer['key'] }}" class="accent-primary w-4 h-4 mt-1"
                               @checked($old === $offer['key']) required/>
                        <span class="min-w-0 flex flex-col gap-1">
                            <span class="flex items-center gap-1.5 font-label-lg text-label-lg text-on-surface">
                                <span class="material-symbols-outlined text-[18px] text-primary">{{ $offer['icon'] }}</span>
                                {{ $offer['bn'] }}
                                <span class="{{ $hint }}">{{ $offer['en'] }}</span>
                            </span>

                            @if($offer['key'] === 'hub')
                                <span class="{{ $hint }}">
                                    {{-- Named here, not "a hub": the recipient agrees to a place, not to an idea. --}}
                                    @if($hub)
                                        {{ $hub->name_bn }}{{ $hub->gate_identifier ? ' · '.$hub->gate_identifier : '' }}
                                        {{ $hub->address ? ' · '.$hub->address : '' }}
                                        · স্টুয়ার্ডের তত্ত্বাবধানে, মাইক্রো-স্পট পর্যন্ত ঠিক করা যায়
                                    @else
                                        নিকটস্থ সেফ হাব — দাতা ঠিক করে দেবেন
                                    @endif
                                </span>
                            @elseif($offer['key'] === 'courier')
                                <span class="{{ $hint }}">
                                    হাবের ঠিকানায় পৌঁছে দেওয়া হবে — বাসার ঠিকানা বা ফোন নম্বর কাউকে দিতে হবে না।
                                </span>
                            @elseif($offer['key'] === 'direct')
                                <span class="{{ $hint }}">
                                    দাতার সাথে সরাসরি — {{ $handover->scheduled_at?->format('d M, H:i') }}
                                    @if($handover->note) · {{ $handover->note }} @endif
                                </span>
                            @endif
                        </span>
                    </label>
                @endforeach
            </div>

            <div class="flex flex-wrap items-center gap-space-sm pt-space-xs">
                <button type="submit" class="inline-flex items-center gap-1.5 h-11 px-space-lg rounded-lg bg-primary text-on-primary font-label-lg text-label-lg">
                    <span class="material-symbols-outlined text-[18px]">task_alt</span>
                    এইভাবেই নেব
                </button>
                <a href="{{ route('handovers.pin', $handover) }}" class="inline-flex items-center h-11 px-space-lg rounded-lg bg-surface-container text-on-surface-variant font-label-lg text-label-lg">
                    পরে ঠিক করব
                </a>
                <span class="ml-auto {{ $hint }}">
                    না বেছে নিলেও পাস কাজ করে; তবে জায়গাটা তখনো অচূড়ান্ত থাকবে।
                </span>
            </div>
        </form>
    @else
        <div class="{{ $block }} items-start">
            <p class="font-label-lg text-label-lg text-on-surface flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[18px] text-primary">info</span>
                @if($handover->hasChosenMethod())
                    মাধ্যম ইতিমধ্যে বেছে নেওয়া হয়েছে
                @else
                    এই বাছাইটি প্রাপকের
                @endif
            </p>
            <p class="{{ $hint }}">
                @if($handover->hasChosenMethod())
                    {{ $handover->methodLabel() }} — চারপাশে যা কিছু জানার, পাসের পর্দায় আছে।
                @else
                    দাতা {{ count($offers) }}টি পথ খোলা রেখেছেন; কোনটি নেবেন সেটি {{ $handover->recipient?->name ?? 'প্রাপক' }} ঠিক করবেন।
                @endif
            </p>
            <a href="{{ route('handovers.pin', $handover) }}" class="self-start inline-flex items-center gap-1.5 h-10 px-space-md rounded-lg bg-primary text-on-primary font-label-md text-label-md">
                <span class="material-symbols-outlined text-[16px]">key</span>
                পাসে যান
            </a>
        </div>
    @endif
</div>
@endsection
