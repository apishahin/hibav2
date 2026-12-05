@extends('layouts.app')

@section('title', 'হস্তান্তরের সময় বদল · ' . ($handover->listing?->title ?? '') . ' · Hiba')

@section('content')
@php
    $block = 'rounded-2xl bg-surface-container-lowest shadow-sm p-space-md lg:p-space-lg flex flex-col gap-space-md';
    $label = 'font-label-md text-label-md text-on-surface font-semibold';
    $hint = 'font-bilingual-hint text-[11px] text-on-surface-variant';
    $field = 'w-full h-11 px-3.5 rounded-lg bg-surface-container-low text-on-surface text-body-md focus:outline-none focus:ring-2 focus:ring-primary/25';
@endphp

<div class="mx-auto w-full max-w-2xl flex flex-col gap-space-lg py-space-md">

    <div class="flex flex-col gap-1">
        <nav class="flex items-center gap-1.5 font-bilingual-hint text-bilingual-hint text-on-surface-variant">
            <a href="{{ route('handovers.pin', $handover) }}" class="hover:underline">হস্তান্তর পাস</a>
            <span class="material-symbols-outlined text-[14px]">chevron_right</span>
            <span>সময় বদল</span>
        </nav>
        <h1 class="font-headline-sm text-headline-sm text-on-surface font-bold">নতুন সময় ঠিক করুন</h1>
        <p class="font-body-sm text-body-sm text-on-surface-variant">
            {{ $handover->listing?->title }} · এখন নির্ধারিত {{ $handover->scheduled_at?->format('d M Y, H:i') }}
        </p>
    </div>

    @if($errors->any())
        <div class="rounded-xl bg-error-container px-space-lg py-space-sm font-label-md text-label-md text-on-error-container">
            @foreach($errors->all() as $error)
                <div class="flex items-center gap-2"><span class="material-symbols-outlined text-[18px]">error</span>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('handovers.reschedule.store', $handover) }}" class="{{ $block }}">
        @csrf

        <div class="rounded-xl bg-surface-container-low p-space-sm flex flex-wrap items-center gap-2 {{ $hint }}">
            <span class="material-symbols-outlined text-[16px]">info</span>
            {{ $windowLabel }}
            <span class="ml-auto">
                বদলানো হয়েছে {{ $handover->reschedule_count }} / {{ $policy['max_reschedules'] }} বার
            </span>
        </div>

        <label class="flex flex-col gap-1">
            <span class="{{ $label }}">নতুন তারিখ ও সময় <span class="text-error">*</span></span>
            <input type="datetime-local" name="scheduled_at" required
                   value="{{ old('scheduled_at', $suggested->format('Y-m-d\TH:i')) }}"
                   min="{{ \App\Support\HandoverPolicy::earliest()->format('Y-m-d\TH:i') }}"
                   max="{{ \App\Support\HandoverPolicy::latest()->format('Y-m-d\TH:i') }}"
                   class="{{ $field }}"/>
            <span class="{{ $hint }}">
                @if($slots)
                    প্রস্তাবিত: {{ collect($slots)->take(3)->map(fn ($s) => $s->format('d M H:i'))->implode(' · ') }}
                @endif
            </span>
        </label>

        <label class="flex flex-col gap-1">
            <span class="{{ $label }}">কারণ বা নোট (দুই পক্ষ দেখবে)</span>
            <textarea name="note" rows="2" maxlength="400" class="{{ $field }} h-auto py-2"
                      placeholder="যেমন: অফিস থেকে ফিরতে দেরি হবে, পরদিন সন্ধ্যায় ঠিক আছে কি?">{{ old('note', $handover->note) }}</textarea>
        </label>

        <div class="flex flex-wrap items-center gap-space-sm pt-space-xs">
            <button type="submit" class="inline-flex items-center gap-1.5 h-11 px-space-lg rounded-lg bg-primary text-on-primary font-label-lg text-label-lg">
                <span class="material-symbols-outlined text-[18px]">update</span> সময় বদলান
            </button>
            <a href="{{ route('handovers.pin', $handover) }}" class="inline-flex items-center h-11 px-space-lg rounded-lg bg-surface-container text-on-surface-variant font-label-lg text-label-lg">
                বাতিল
            </a>
            <span class="ml-auto {{ $hint }}">নতুন সময়ে না হলে হস্তান্তরটি বাতিল হয়ে উপহারটি আবার তালিকায় ফিরবে।</span>
        </div>
    </form>
</div>
@endsection
