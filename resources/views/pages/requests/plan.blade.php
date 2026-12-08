@extends('layouts.app')

@section('title', 'হস্তান্তরের মাধ্যম ও সময় · ' . $listing->title . ' · Hiba')

@section('content')
@php
    $block = 'rounded-2xl bg-surface-container-lowest shadow-sm p-space-md lg:p-space-lg flex flex-col gap-space-md';
    $label = 'font-label-md text-label-md text-on-surface font-semibold';
    $hint = 'font-bilingual-hint text-[11px] text-on-surface-variant';
    $field = 'w-full h-11 px-3.5 rounded-lg bg-surface-container-low text-on-surface text-body-md focus:outline-none focus:ring-2 focus:ring-primary/25';
    // ধাপ A3: several may be offered. The old single `method` is still honoured on a re-plan,
    // and a method the steward has since switched off is dropped rather than silently kept.
    $offered = old('methods', $existing?->offers() ?: [$policy['default_method']]);
    $offered = array_values(array_intersect(
        array_map('strval', (array) $offered),
        $policy['methods'],
    ));
    if ($offered === []) {
        $offered = [$policy['default_method']];
    }
    $offersHub = in_array('hub', $offered, true);
    $settledAlready = $existing?->chosenMethod();
@endphp

<div class="mx-auto w-full max-w-3xl flex flex-col gap-space-lg py-space-md">

    {{-- ------------------------------------------------------------ header --}}
    <div class="flex flex-col gap-1">
        <nav class="flex items-center gap-1.5 font-bilingual-hint text-bilingual-hint text-on-surface-variant">
            <a href="{{ route('requests.index') }}" class="hover:underline">কার্যক্রম</a>
            <span class="material-symbols-outlined text-[14px]">chevron_right</span>
            <span>হস্তান্তরের পরিকল্পনা</span>
        </nav>
        <h1 class="font-headline-sm text-headline-sm text-on-surface font-bold">
            কীভাবে, কখন — আপনি ঠিক করবেন
        </h1>
        <p class="font-body-sm text-body-sm text-on-surface-variant">
            অনুরোধটি অনুমোদিত। এখন মাধ্যম, তারিখ ও জায়গা বেছে নিন — দুই পক্ষের কাছেই পাস চলে যাবে।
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
            <img src="{{ $listing->primaryPhoto() }}" alt="" class="w-16 h-16 rounded-xl object-cover shrink-0"/>
            <div class="min-w-0">
                <p class="font-title-sm text-title-sm text-on-surface font-bold truncate">{{ $listing->title }}</p>
                <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">
                    {{ $listing->area ?: ($listing->location?->name_bn ?? 'এলাকা দেওয়া হয়নি') }}
                    @if($suggestedHub) · নিকটস্থ হাব: {{ $suggestedHub->name_bn }} @endif
                </p>
            </div>
            <span class="ml-auto shrink-0 px-2.5 py-1 rounded-full bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm">
                অনুমোদিত
            </span>
        </div>

        @if($giftRequest->message)
            <p class="{{ $hint }} rounded-xl bg-surface-container-low p-space-sm">
                “{{ \Illuminate\Support\Str::limit($giftRequest->message, 200) }}”
            </p>
        @endif

        <div class="grid grid-cols-2 sm:grid-cols-3 gap-space-sm font-bilingual-hint text-bilingual-hint text-on-surface-variant">
            <span class="flex items-center gap-1.5"><span class="material-symbols-outlined text-[15px]">person</span> {{ $giftRequest->requester?->name ?? 'প্রতিবেশী' }}</span>
            <span class="flex items-center gap-1.5"><span class="material-symbols-outlined text-[15px]">schedule</span>
                {{ $giftRequest->preferred_at ? $giftRequest->preferred_at->format('d M, H:i').' চেয়েছিলেন' : 'কোনো সময় চাননি' }}
            </span>
            <span class="flex items-center gap-1.5"><span class="material-symbols-outlined text-[15px]">info</span> {{ $windowLabel }}</span>
        </div>
    </div>

    {{-- ------------------------------------------------------------- the form --}}
    <form method="POST" action="{{ route('requests.plan.store', $giftRequest) }}" class="{{ $block }}">
        @csrf

        <div class="flex flex-col gap-1">
            <span class="{{ $label }}">হস্তান্তরের মাধ্যম <span class="text-error">*</span></span>
            <p class="{{ $hint }}">
                একাধিক বেছে দিতে পারেন — আপনি যেগুলো নিশ্চিত করতে পারবেন, সবগুলোতে টিক দিন।
                এরপর প্রাপক নিজের সুবিধামত একটি বেছে নেবেন।
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-space-sm">
            @foreach($methods as $key => [$bn, $en, $icon])
                @php $on = in_array($key, $policy['methods'], true); @endphp
                <label class="flex items-start gap-2.5 p-space-sm rounded-xl transition-colors
                              {{ $on ? 'bg-surface-container-low hover:bg-surface-container cursor-pointer' : 'bg-surface-container/40 opacity-60 cursor-not-allowed' }}">
                    <input type="checkbox" name="methods[]" value="{{ $key }}" class="accent-primary w-4 h-4 mt-1 rounded"
                           @checked(in_array($key, $offered, true)) @disabled(! $on) />
                    <span class="min-w-0">
                        <span class="flex items-center gap-1.5 font-label-md text-label-md text-on-surface">
                            <span class="material-symbols-outlined text-[16px] text-primary">{{ $icon }}</span> {{ $bn }}
                        </span>
                        <span class="block {{ $hint }}">
                            {{ $en }}{{ $on ? '' : ' · স্টুয়ার্ড বন্ধ রেখেছেন' }}
                        </span>
                    </span>
                </label>
            @endforeach
        </div>

        <p data-plan-count class="hidden items-center gap-1.5 rounded-xl bg-primary-container/10 px-space-md py-space-sm font-label-sm text-label-sm text-primary">
            <span class="material-symbols-outlined text-[16px]">how_to_vote</span>
            <span data-plan-count-text></span>
        </p>

        {{-- The hub block: nearest first, changeable — the same component the publish form uses. --}}
        <div data-plan-hub class="{{ $offersHub ? '' : 'hidden' }} flex flex-col gap-1 pt-space-xs">
            <span class="{{ $label }}">কোন সেফ হাবে <span class="text-error">*</span></span>
            <x-hub-picker :payload="$hubPayload" :selected="$existing?->safe_hub_id" :node="$listing->location_id" />
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
            <label class="flex flex-col gap-1">
                <span class="{{ $label }}">তারিখ ও সময় <span class="text-error">*</span></span>
                <input type="datetime-local" name="scheduled_at" required
                       value="{{ old('scheduled_at', $suggested->format('Y-m-d\TH:i')) }}"
                       min="{{ \App\Support\HandoverPolicy::earliest()->format('Y-m-d\TH:i') }}"
                       max="{{ \App\Support\HandoverPolicy::latest()->format('Y-m-d\TH:i') }}"
                       class="{{ $field }}"/>
                <span class="{{ $hint }}">{{ $windowLabel }}</span>
                @if($slots)
                    <span class="{{ $hint }}">প্রস্তাবিত: {{ collect($slots)->take(3)->map(fn ($s) => $s->format('d M H:i'))->implode(' · ') }}</span>
                @endif
            </label>

            <label class="flex flex-col gap-1">
                <span class="{{ $label }}">মাইক্রো-স্পট (হাবের ভেতরে)</span>
                <input name="micro_spot_decal" list="plan-spots"
                       value="{{ old('micro_spot_decal', $existing?->micro_spot_decal ?? '#04') }}"
                       class="{{ $field }}"/>
                <datalist id="plan-spots">
                    @foreach(($existing?->safeHub?->micro_spots ?? $suggestedHub?->micro_spots ?? []) as $spot)
                        <option value="{{ $spot['decal'] ?? '#01' }}">{{ $spot['name'] ?? '' }}</option>
                    @endforeach
                </datalist>
                <span class="{{ $hint }}">হাবের ভেতরে কোন টেবিল/বেঞ্চ — মিডিয়েটরকে জানানোর জন্য।</span>
            </label>
        </div>

        <label class="flex flex-col gap-1">
            <span class="{{ $label }}">নোট (কুরিয়ার বা সাক্ষাতের জন্য)</span>
            <textarea name="note" rows="2" maxlength="400" class="{{ $field }} h-auto py-2"
                      placeholder="যেমন: মেট্রো গেট ২, বooth থেকে ফোন দেবেন — বাসা নম্বর নয়।">{{ old('note', $existing?->note) }}</textarea>
            <span class="{{ $hint }}">এটা শুধু দুই পক্ষ দেখবে — প্রকাশ্যে কোথাও যাবে না।</span>
        </label>

        @if($policy['date_required'] === false)
            <p class="{{ $hint }}">স্টুয়ার্ড তারিখ বাধ্যতামূলক রাখেননি, তবে সময় দিলে দুই পক্ষের জন্য সহজ হয়।</p>
        @endif

        <div class="flex flex-wrap items-center gap-space-sm pt-space-xs">
            <button type="submit" class="inline-flex items-center gap-1.5 h-11 px-space-lg rounded-lg bg-primary text-on-primary font-label-lg text-label-lg">
                <span class="material-symbols-outlined text-[18px]">event_available</span>
                {{ $existing ? 'সময় ও মাধ্যম হালনাগাদ করুন' : 'প্রস্তাব পাঠান' }}
            </button>
            <a href="{{ route('requests.index') }}" class="inline-flex items-center h-11 px-space-lg rounded-lg bg-surface-container text-on-surface-variant font-label-lg text-label-lg">
                পরে করব
            </a>
            <span class="ml-auto {{ $hint }}">
                একাধিক মাধ্যম দিলে প্রাপক একটি বেছে নিলে তখন ৬-ডিজিট পাস তৈরি হবে; একটি দিলে এখনই।
            </span>
        </div>
    </form>

    @if($existing)
        <div class="rounded-xl bg-surface-container px-space-md py-space-sm font-bilingual-hint text-bilingual-hint text-on-surface-variant flex flex-wrap items-center gap-2">
            <span class="material-symbols-outlined text-[16px]">event</span>
            এখন নির্ধারিত: {{ $existing->scheduled_at?->format('d M Y, H:i') }}
            · {{ $existing->hasChosenMethod()
                    ? $existing->methodLabel()
                    : 'প্রাপক এখনো মাধ্যম বেছে নেননি — ' . \App\Support\Handovers::offerLabel($existing) . ' খোলা আছে' }}
            @if($existing->hasChosenMethod() && $existing->safeHub) · {{ $existing->safeHub->name_bn }} @endif
            <a href="{{ route('handovers.pin', $existing) }}" class="text-primary hover:underline ml-auto">পাস দেখুন</a>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
// ধাপ A3 — several methods may be offered, so this can no longer be "is hub selected":
// the hub block shows when hub is among the ticked offers, and the counter says out loud
// what happens next (one offer = settled now; several = the recipient chooses).
(function () {
    const block = document.querySelector('[data-plan-hub]');
    const boxes = [...document.querySelectorAll('input[name="methods[]"]')].filter(b => !b.disabled);
    const counter = document.querySelector('[data-plan-count]');
    const counterText = document.querySelector('[data-plan-count-text]');
    if (!boxes.length) return;

    const sync = () => {
        const ticked = boxes.filter(b => b.checked).map(b => b.value);
        const hubOn = ticked.includes('hub');

        if (block) {
            block.classList.toggle('hidden', !hubOn);
            const select = block.querySelector('[data-hub-select]');
            if (select) select.required = hubOn;
        }

        if (counter && counterText) {
            if (ticked.length > 1) {
                counterText.textContent = ticked.length + 'টি মাধ্যম খোলা থাকবে — প্রাপক একটি বেছে নেবেন, তখনই পাস তৈরি হবে।';
                counter.classList.remove('hidden');
                counter.classList.add('flex');
            } else if (ticked.length === 1) {
                counterText.textContent = 'একটি মাধ্যম — এখনই নির্ধারিত হবে, পাস দুই পক্ষের কাছে চলে যাবে।';
                counter.classList.remove('hidden');
                counter.classList.add('flex');
            } else {
                counter.classList.add('hidden');
                counter.classList.remove('flex');
            }
        }
    };

    boxes.forEach(b => b.addEventListener('change', sync));
    sync();
})();
</script>
@endpush
