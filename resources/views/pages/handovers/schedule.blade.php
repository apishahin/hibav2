@extends('layouts.app')

@section('title', 'হস্তান্তরের সময় ঠিক করুন · ' . $listing->title . ' · Hiba')

@section('content')
@php
    use App\Support\HandoverPolicy;

    $block = 'rounded-2xl bg-surface-container-lowest shadow-sm p-space-md lg:p-space-lg flex flex-col gap-space-md';
    $label = 'font-label-md text-label-md text-on-surface font-semibold';
    $hint = 'font-bilingual-hint text-[11px] text-on-surface-variant';
    $field = 'w-full h-11 px-3.5 rounded-lg bg-surface-container-low text-on-surface text-body-md focus:outline-none focus:ring-2 focus:ring-primary/25';

    // ধাপ E: this screen is the same promise as /requests/{id}/plan — mediator, time and spot —
    // so it now posts those exact fields. The old file was a picture of a picker with no <form>,
    // hard-coded hours ("9:30 AM"), a hard-coded micro-spot list and a PIN 7·2·4 printed as if it
    // were the member's own. Everything on the page comes from HandoverPolicy and the hub now.
    $slots = HandoverPolicy::slotsFor(today());
    $suggested = $slots[1] ?? ($slots[0] ?? HandoverPolicy::earliest());
    $spots = collect($listing->safeHub?->micro_spots ?? [])->filter(fn ($s) => ! empty($s['decal']));
    // Bangla weekday for the shortcut chips — the rest of this screen is bilingual, and
    // Carbon's translatedFormat needs a locale this install does not ship.
    $bnDay = ['Sunday' => 'রবি', 'Monday' => 'সোম', 'Tuesday' => 'মঙ্গল', 'Wednesday' => 'বুধ',
              'Thursday' => 'বৃহঃ', 'Friday' => 'শুক্র', 'Saturday' => 'শনি'];
    $dayLabel = function ($slot) use ($bnDay) {
        if ($slot->isToday()) { return 'আজ · '.$bnDay[$slot->format('l')]; }
        if ($slot->isTomorrow()) { return 'কাল · '.$bnDay[$slot->format('l')]; }
        return $bnDay[$slot->format('l')];
    };
    $chosenSpot = old('micro_spot_decal', $spots->first()['decal'] ?? '');
@endphp

<div class="mx-auto w-full max-w-3xl flex flex-col gap-space-lg py-space-md pb-32">

    {{-- ------------------------------------------------------------ header --}}
    <div class="flex flex-col gap-1">
        <nav class="flex items-center gap-1.5 font-bilingual-hint text-bilingual-hint text-on-surface-variant">
            <a href="{{ route('requests.index') }}" class="hover:underline">কার্যক্রম</a>
            <span class="material-symbols-outlined text-[14px]">chevron_right</span>
            <span>সময় ঠিক করা</span>
        </nav>
        <h1 class="font-headline-sm text-headline-sm text-on-surface font-bold">কখন, কোথায় দেখা হবে</h1>
        <p class="font-body-sm text-body-sm text-on-surface-variant">
            {{ \App\Support\HandoverPolicy::windowLabel() }} — সময় বেছে নিন; নিশ্চিত হলে দুই পক্ষের কাছেই ৬-ডিজিটের পাস চলে যাবে।
        </p>
    </div>

    @if($errors->any())
        <div class="rounded-xl bg-error-container px-space-lg py-space-sm font-label-md text-label-md text-on-error-container flex flex-col gap-1">
            @foreach($errors->all() as $error)
                <div class="flex items-center gap-2"><span class="material-symbols-outlined text-[18px]">error</span>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- ------------------------------------------------------- the gift card --}}
    <div class="rounded-2xl bg-surface-container-lowest shadow-sm p-space-md flex items-center gap-3">
        <img src="{{ $listing->primaryPhoto() }}" alt="" class="w-16 h-16 rounded-xl object-cover shrink-0"/>
        <div class="min-w-0">
            <p class="font-title-sm text-title-sm text-on-surface font-bold truncate">{{ $listing->title }}</p>
            <p class="{{ $hint }}">{{ $listing->area ?: ($listing->location?->name_bn ?? 'এলাকা দেওয়া হয়নি') }}</p>
        </div>
    </div>

    <form method="POST" action="{{ route('handovers.store', $listing) }}" class="flex flex-col gap-space-lg">
        @csrf

        {{-- ---------------------------------------------------------- the hub --}}
        <div class="{{ $block }}">
            <div class="flex items-start justify-between gap-space-sm">
                <div class="flex flex-col gap-1">
                    <span class="{{ $label }}">কোন সেফ হাবে <span class="text-error">*</span></span>
                    <p class="{{ $hint }}">হাবের ভেতরেই মাইক্রো-স্পট — ঠিকানা কাউকে দিতে হবে না।</p>
                </div>
                <span class="shrink-0 px-2.5 py-1 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm flex items-center gap-1">
                    <span class="material-symbols-outlined text-[14px]">lock</span> নিরাপদ
                </span>
            </div>
            <select name="safe_hub_id" required class="{{ $field }}">
                @foreach($hubs as $hub)
                    <option value="{{ $hub->id }}" @selected((int) old('safe_hub_id', $listing->safe_hub_id) === $hub->id)>
                        {{ $hub->name_bn }} — {{ $hub->name_en }}@if($hub->ward) · ওয়ার্ড {{ $hub->ward->number }}@endif
                    </option>
                @endforeach
            </select>
        </div>

        {{-- --------------------------------------------------------- the time --}}
        <div class="{{ $block }}">
            <div class="flex flex-col gap-1">
                <span class="{{ $label }}">তারিখ ও সময় <span class="text-error">*</span></span>
                <p class="{{ $hint }}">
                    কমপক্ষে {{ HandoverPolicy::minNoticeHours() }} ঘণ্টা পরে, সর্বোচ্চ {{ HandoverPolicy::maxDaysAhead() }} দিনের মধ্যে ·
                    {{ HandoverPolicy::slotMinutes() }}-মিনিটের স্লট।
                </p>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                @foreach(collect($slots)->take(4) as $slot)
                    <button type="button"
                            data-slot="{{ $slot->format('Y-m-d\TH:i') }}"
                            class="slot-chip flex flex-col items-center py-2 px-1 rounded-xl bg-surface-container-low text-on-surface text-center transition-all hover:bg-surface-container">
                        <span class="chip-sub {{ $hint }}">{{ $dayLabel($slot) }}</span>
                        <span class="font-title-sm text-title-sm font-semibold my-0.5">{{ $slot->format('d') }}</span>
                        <span class="chip-sub {{ $hint }}">{{ $slot->format('H:i') }}</span>
                    </button>
                @endforeach
            </div>

            <input type="datetime-local" name="scheduled_at" id="scheduledAt" required
                   value="{{ old('scheduled_at', $suggested->format('Y-m-d\TH:i')) }}"
                   min="{{ HandoverPolicy::earliest()->format('Y-m-d\TH:i') }}"
                   max="{{ HandoverPolicy::latest()->format('Y-m-d\TH:i') }}"
                   class="{{ $field }}"/>
        </div>

        {{-- ----------------------------------------------------- the micro-spot --}}
        <div class="{{ $block }}">
            <div class="flex flex-col gap-1">
                <span class="{{ $label }}">হাবের ভেতরে কোথায়</span>
                <p class="{{ $hint }}">
                    @if($spots->isEmpty())
                        এই হাবে এখনো মাইক্রো-স্পট লেখা হয়নি — খালি রাখলে মিডিয়েটর জায়গা ঠিক করে দেবেন।
                    @else
                        হাবের আসল ডেকাল — মিডিয়েটর এই নম্বর দেখে আপনাকে চিনবেন।
                    @endif
                </p>
            </div>

            @if($spots->isNotEmpty())
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                    @foreach($spots as $spot)
                        <label class="flex items-start gap-2.5 p-3 rounded-xl bg-surface-container-low hover:bg-surface-container cursor-pointer transition-colors">
                            <input type="radio" name="micro_spot_decal" value="{{ $spot['decal'] }}" class="accent-primary w-4 h-4 mt-1"
                                   @checked($chosenSpot === $spot['decal']) />
                            <span class="min-w-0 flex flex-col">
                                <span class="font-label-lg text-label-lg font-semibold text-on-surface">{{ $spot['name'] ?? $spot['decal'] }}</span>
                                <span class="{{ $hint }}">ডেকাল {{ $spot['decal'] }}</span>
                            </span>
                        </label>
                    @endforeach
                </div>
            @else
                <input type="hidden" name="micro_spot_decal" value=""/>
            @endif
        </div>

        {{-- ------------------------------------------------------------ privacy --}}
        <div class="rounded-xl bg-surface-container-low p-space-md flex items-start gap-space-sm">
            <span class="material-symbols-outlined text-primary text-[24px] shrink-0 mt-0.5">lock</span>
            <div class="flex flex-col min-w-0">
                <span class="{{ $label }}">ফোন নম্বর বা বাসার ঠিকানা প্রকাশ পাবে না</span>
                <span class="{{ $hint }} mt-0.5">
                    শুধু হাব, সময় আর ৬-ডিজিটের পাস। পাস তৈরি হবে নিশ্চিত করার পরেই — এখন দেখানোর মতো কোনো কোড নেই।
                </span>
            </div>
        </div>

        {{-- ------------------------------------------------- sticky action bar --}}
        <div class="fixed bottom-0 left-0 right-0 z-40 bg-surface/95 backdrop-blur-md px-gutter-mobile py-space-sm shadow-[0_-4px_16px_rgba(0,0,0,0.06)]">
            <div class="max-w-3xl mx-auto flex flex-col gap-2">
                <div class="flex items-center justify-between px-2 {{ $hint }}">
                    <span class="flex items-center gap-1 text-on-surface font-medium">
                        <span class="material-symbols-outlined text-primary text-[15px]" style="font-variation-settings: 'FILL' 1;">calendar_month</span>
                        <span id="slotSummary">{{ $suggested->format('D, d M') }} · {{ $suggested->format('H:i') }}</span>
                    </span>
                    <span class="text-primary font-medium">পাস তৈরি হবে</span>
                </div>
                <div class="flex items-center gap-space-sm">
                    <a href="{{ route('requests.index') }}"
                       class="w-12 h-11 rounded-lg bg-surface-container-low text-on-surface flex items-center justify-center shrink-0 hover:bg-surface-container transition-colors"
                       aria-label="কার্যক্রমে ফিরুন">
                        <span class="material-symbols-outlined text-[20px]">arrow_back</span>
                    </a>
                    <button type="submit"
                            class="flex-1 h-11 rounded-lg bg-primary hover:bg-primary-container text-on-primary font-label-lg text-label-lg font-semibold flex items-center justify-center gap-1.5 shadow-sm active:scale-[0.99] transition-all">
                        <span>সময় নিশ্চিত করুন</span>
                        <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
// The date chips are shortcuts for the one real input, so whatever the member taps ends up in
// `scheduled_at` — the only value the server reads.
(function () {
    const input = document.getElementById('scheduledAt');
    const summary = document.getElementById('slotSummary');
    if (!input) return;

    const paint = () => {
        document.querySelectorAll('.slot-chip').forEach(chip => {
            const on = chip.dataset.slot === input.value;
            chip.classList.toggle('bg-primary', on);
            chip.classList.toggle('text-on-primary', on);
            chip.classList.toggle('shadow-sm', on);
            chip.classList.toggle('bg-surface-container-low', !on);
        // the small labels keep their own colour class, so repaint them with the chip
        chip.querySelectorAll('.chip-sub').forEach(el => {
            el.classList.toggle('text-on-primary', on);
            el.classList.toggle('text-on-surface-variant', !on);
        });
        });
        if (summary) {
            summary.textContent = input.value ? input.value.replace('T', ' · ') : 'সময় বাছুন';
        }
    };

    document.querySelectorAll('.slot-chip').forEach(chip => {
        chip.addEventListener('click', () => { input.value = chip.dataset.slot; paint(); });
    });
    input.addEventListener('change', paint);
    paint();
})();
</script>
@endpush
