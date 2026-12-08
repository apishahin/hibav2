@extends('layouts.app')

@php
    /*
     * হস্তান্তর PIN পেজ (recipient_handover_pin_verification) — v1 এর চেহারা, কিন্তু
     * ডেটা handovers / listings / users / safe_hubs থেকে। আগের ফাইলে পণ্য ছিল "Baby
     * Wooden Crib", দাতা "Nusrat Jahan", স্টুয়ার্ড "Tanvir Hasan" — যা দেখানো那人ই
     * আসল হ্যান্ডওভারের সাথে মিলত না। এখন সব আসল।
     */
    $donor = $handover->donor;
    $recipient = $handover->recipient;
    $mediator = $handover->mediator;
    $listing = $handover->listing;
    $hub = $handover->safeHub;
    $viewerIsDonor = auth()->id() === $handover->donor_id;
    $done = in_array($handover->status, ['completed', 'verified'], true);
    $microSpots = is_string($hub?->micro_spots) ? json_decode($hub->micro_spots, true) : (array) ($hub?->micro_spots ?? []);
@endphp

@section('title', 'হস্তান্তর যাচাই · ' . ($listing?->title ?? 'Hiba'))

@section('content')
<div class="mx-auto w-full max-w-[720px] px-gutter-mobile lg:px-margin pb-space-2xl flex flex-col gap-space-md">

    {{-- ── Hub / time banner ── --}}
    <section class="bg-surface-container-low rounded-xl p-space-md shadow-sm flex flex-col gap-space-xs mt-3">
        <div class="flex items-center justify-between gap-2 flex-wrap">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-primary-container/15 text-primary">
                <span class="w-2 h-2 rounded-full bg-primary {{ $done ? '' : 'animate-pulse' }}"></span>
                <span class="font-label-md text-label-md font-semibold tracking-wide uppercase">
                    {{ $done ? 'সম্পন্ন · Handover complete' : 'নির্ধারিত · Scheduled' }}
                </span>
            </span>
            @if($handover->scheduled_at)
                <span class="font-label-sm text-label-sm text-secondary font-medium bg-secondary-fixed/50 px-2 py-0.5 rounded-full flex items-center gap-1">
                    <span class="material-symbols-outlined text-[14px]">schedule</span>
                    {{ $handover->scheduled_at->format('d M, g:i A') }}
                </span>
            @endif
        </div>
        @php
            // ধাপ C: a handover is not always at a hub. Name the method the donor chose, and
            // print the hub only when a hub is actually the meeting place.
            $methodKey = $handover->chosenMethod();
            $methodLabel = $handover->hasChosenMethod()
                ? $handover->methodLabel()
                : 'মাধ্যম এখনো বেছে নেওয়া হয়নি';
            $atHub = $methodKey === 'hub';
        @endphp
        <div>
            <p class="font-label-sm text-label-sm text-on-surface-variant">{{ $methodLabel }}</p>
            <h1 class="font-title-md text-title-md text-on-surface">
                {{ $atHub ? ($hub?->name_en ?? 'হাব নির্ধারিত হয়নি') : ($handover->listing?->title ?? 'উপহার') }}
            </h1>
            {{-- ধাপ A3: several ways offered and none chosen yet — the place is genuinely open,
                 and the person who can close it is the recipient. --}}
            @if(! $handover->hasChosenMethod() && count($handover->offers()) > 1)
                <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant mt-0.5">
                    দাতা খোলা রেখেছেন: {{ \App\Support\Handovers::offerLabel($handover) }}
                </p>
                @if(auth()->id() === $handover->recipient_id && in_array($handover->status, ['scheduled', 'in_progress'], true))
                    <a href="{{ route('handovers.method', $handover) }}"
                       class="mt-2 inline-flex items-center gap-1.5 px-space-md py-2 rounded-lg bg-primary text-on-primary font-label-md text-label-md">
                        <span class="material-symbols-outlined text-[16px]">how_to_vote</span>
                        কোনভাবে নেবেন — বেছে নিন
                    </a>
                @endif
            @endif
            @if($atHub)
                <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant mt-0.5">
                    {{ $hub?->name_bn }}{{ $hub?->gate_identifier ? ' · '.$hub->gate_identifier : '' }}{{ $hub?->address ? ' · '.$hub->address : '' }}
                </p>
            @elseif($handover->note)
                <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant mt-0.5">{{ $handover->note }}</p>
            @endif
        </div>

        {{-- Either side can move the date; the policy counts how many times. --}}
        @if(($handover->status ?? '') === 'scheduled')
            <a href="{{ route('handovers.reschedule', $handover) }}"
               class="mt-1 inline-flex items-center gap-1.5 self-start px-space-sm py-1.5 rounded-lg bg-surface-container text-on-surface-variant font-label-sm text-label-sm hover:bg-surface-container-high">
                <span class="material-symbols-outlined text-[16px]">update</span>
                সময় বদলান@if($handover->reschedule_count) ({{ $handover->reschedule_count }})@endif
            </a>
        @endif
        {{-- Only when a hub is the meeting place. A courier delivery does not have a table: the
             screenshot that caught this showed "কুরিয়ার" above a walkway table number, which is
             exactly the sort of detail that makes two neighbours wait in different places. --}}
        @if($atHub && count($microSpots))
            <div class="flex flex-wrap gap-1.5 pt-1">
                @foreach($microSpots as $spot)
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-surface-container-lowest text-on-surface-variant font-label-sm text-label-sm">
                        <span class="material-symbols-outlined text-[13px] text-primary">table_restaurant</span>
                        {{ $spot['name'] ?? 'Table' }} {{ ! empty($spot['decal']) ? '('.$spot['decal'].')' : '' }}
                    </span>
                @endforeach
            </div>
        @endif
    </section>

    {{-- ── The item being handed over ── --}}
    <section class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex items-start gap-space-sm">
        <div class="w-20 h-20 rounded-lg overflow-hidden shrink-0 bg-surface-container">
            <img src="{{ $listing?->primaryPhoto() }}" alt="{{ $listing?->title }}" class="w-full h-full object-cover"/>
        </div>
        <div class="flex-1 min-w-0 flex flex-col">
            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-primary-fixed/60 text-on-primary-fixed-variant font-label-sm text-label-sm font-semibold self-start">
                <span class="material-symbols-outlined text-[13px]">volunteer_activism</span>
                ৳0 উপহার
            </span>
            <h2 class="font-title-sm text-title-sm text-on-surface truncate mt-1">{{ $listing?->title ?? 'উপহার' }}</h2>
            <p class="font-body-sm text-body-sm text-on-surface-variant truncate">{{ $listing?->area }}</p>
            @if($listing?->item_weight_kg)
                <p class="font-bilingual-hint text-bilingual-hint text-outline">{{ $listing->item_weight_kg }} kg</p>
            @endif
        </div>
    </section>

    {{-- ── People involved: the rows that really exist ── --}}
    <section class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex flex-col gap-space-xs">
        @foreach([['দাতা · Giver', $donor, 'volunteer_activism', 'bg-secondary-fixed-dim/60 text-on-secondary-fixed'], ['গ্রহীতা · Recipient', $recipient, 'shopping_bag', 'bg-primary-fixed/80 text-on-primary-fixed']] as [$label, $person, $icon, $tone])
            @if($person)
                <div class="flex items-center justify-between gap-2 bg-surface-container-low/70 rounded-lg px-3 py-2">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="w-9 h-9 rounded-full {{ $tone }} flex items-center justify-center font-title-sm text-title-sm font-semibold shrink-0">{{ $person->avatarGlyph() }}</div>
                        <div class="flex flex-col min-w-0">
                            <span class="font-label-lg text-label-lg font-semibold text-on-surface truncate">{{ $person->name }}</span>
                            <span class="font-label-sm text-label-sm text-on-surface-variant truncate">{!! $person->trustLine() ?? 'Hiba সদস্য' !!}</span>
                        </div>
                    </div>
                    <span class="shrink-0 font-label-sm text-label-sm text-on-surface-variant">{{ $label }}</span>
                </div>
            @endif
        @endforeach

        <div class="flex items-center justify-between gap-2 bg-surface-container-low/70 rounded-lg px-3 py-2">
            <div class="flex items-center gap-2.5 min-w-0">
                <div class="w-9 h-9 rounded-full bg-primary-fixed/80 text-on-primary-fixed flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[18px]">verified_user</span>
                </div>
                <div class="flex flex-col min-w-0">
                    <span class="font-label-lg text-label-lg font-semibold text-on-surface truncate">{{ $mediator?->name ?? 'স্টুয়ার্ড নির্ধারিত হয়নি' }}</span>
                    <span class="font-label-sm text-label-sm text-on-surface-variant truncate">{{ $mediator?->mediator_license_id ?? 'যোগাযোগের আগে হাবেই স্টুয়ার্ড খুঁজে নিন' }}</span>
                </div>
            </div>
            <span class="shrink-0 font-label-sm text-label-sm text-primary font-medium">স্টুয়ার্ড</span>
        </div>
    </section>

    @if($done)
        <section class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex flex-col gap-2 items-center text-center">
            <span class="material-symbols-outlined text-secondary text-[36px]">task_alt</span>
            <h2 class="font-title-md text-title-md text-on-surface">এই হস্তান্তর সম্পন্ন হয়েছে</h2>
            <p class="font-body-sm text-body-sm text-on-surface-variant">
                {{ $handover->verified_at ? $handover->verified_at->format('d M Y, g:i A') : '' }} — কোডটি মিলে যাওয়ার পর উভয় পক্ষের কাছে রসিদ সংরক্ষিত হয়েছে।
            </p>
            <a href="{{ route('handovers.success', $handover) }}"
               class="mt-1 inline-flex items-center gap-1.5 px-space-md py-space-sm rounded-lg bg-primary text-on-primary font-label-lg text-label-lg">
                <span class="material-symbols-outlined text-[18px]">receipt_long</span> রসিদ দেখুন
            </a>
        </section>
    @else
        {{-- ── Inspection checklist ── --}}
        <section class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex flex-col gap-space-sm">
            <div class="flex items-center justify-between gap-2">
                <h3 class="font-title-sm text-title-sm text-on-surface flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[18px] text-primary">fact_check</span>
                    দেখে নেওয়ার তালিকা
                </h3>
                <span class="font-label-sm text-label-sm text-on-surface-variant">{{ $listing?->condition === 'new' ? 'নতুন' : 'ব্যবহৃত' }}</span>
            </div>
            <div class="flex flex-col gap-2">
                @foreach([
                    ['পণ্যটি ঠিক আছে কিনা চোখে দেখুন', 'Inspect the item together before entering the code'],
                    ['কোনো টাকা বা বকশিশ চাওয়া হচ্ছে না', 'Nobody may ask for money, tips or delivery fees'],
                    ['প্রয়োজনে স্টুয়ার্ড ডাকুন', 'Ask the steward at the hub if anything feels wrong'],
                ] as [$bn, $en])
                    <div class="flex items-start gap-2.5 p-2.5 rounded-lg bg-surface-container-low">
                        <span class="material-symbols-outlined text-primary text-[20px] shrink-0 mt-0.5">check_box</span>
                        <div class="flex flex-col min-w-0">
                            <span class="font-label-md text-label-md text-on-surface font-semibold">{{ $bn }}</span>
                            <span class="font-body-sm text-body-sm text-on-surface-variant">{{ $en }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- ── PIN entry: only the recipient (or steward) types it; the donor sees it ── --}}
        <section class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex flex-col gap-space-sm">
            <div class="flex items-start justify-between gap-2">
                <div class="min-w-0">
                    <h3 class="font-title-sm text-title-sm text-on-surface">৬-সংখ্যার কোড</h3>
                    <p class="font-label-sm text-label-sm text-on-surface-variant">
                        {{ $viewerIsDonor ? 'কোডটি দেখিয়ে দিন — অন্য পক্ষ লিখবে' : 'দাতার পাস দেখে কোডটি লিখুন' }}
                    </p>
                </div>
                @if($viewerIsDonor)
                    <div class="flex items-center gap-1 shrink-0">
                        <span class="sr-only">কোড: {{ $handover->verification_pin }}</span>
                        @foreach(str_split((string) $handover->verification_pin) as $digit)
                            <span aria-hidden="true" class="w-7 h-9 rounded-md bg-surface-container-low flex items-center justify-center font-title-sm text-title-sm font-mono font-bold text-primary">{{ $digit }}</span>
                        @endforeach
                    </div>
                @endif
            </div>

            @if($viewerIsDonor)
                <p class="font-body-sm text-body-sm text-on-surface-variant bg-surface-container-low rounded-lg px-3 py-2">
                    আপনি দাতা, তাই এই স্ক্রিনে কোডটি দেখা যাচ্ছে। {{ $recipient?->name ?? 'গ্রহীতা' }} মিলিয়ে দেখার পর কোডটি লিখলে হস্তান্তর সম্পন্ন হবে।
                </p>
            @else
                <form method="POST" action="{{ route('handovers.verify', $handover) }}" id="pin-form" class="flex flex-col gap-space-sm">
                    @csrf
                    <div class="grid grid-cols-6 gap-2" id="pin-display-group">
                        @for($i = 0; $i < 6; $i++)
                            <div class="pin-slot h-14 rounded-lg bg-surface-container-low flex items-center justify-center font-headline-md text-headline-md font-bold text-primary transition-all duration-150" data-index="{{ $i }}">
                                <span class="pin-cursor w-2.5 h-6 rounded-full bg-primary animate-pulse {{ $i === 0 ? '' : 'hidden' }}"></span>
                            </div>
                        @endfor
                    </div>
                    <input type="hidden" name="pin" id="pin-value" value=""/>
                    @error('pin')
                        <p class="font-body-sm text-body-sm text-error text-center bg-error-container rounded-lg py-2 px-3">{{ $message }}</p>
                    @enderror

                    <div class="grid grid-cols-3 gap-2 pt-1 select-none" id="keypad">
                        @foreach(['1', '2', '3', '4', '5', '6', '7', '8', '9', 'qr', '0', 'backspace'] as $key)
                            <button type="button" data-key="{{ $key }}"
                                    class="key-btn h-12 rounded-xl bg-surface-container-low active:bg-surface-container-highest transition flex items-center justify-center">
                                @if($key === 'qr')
                                    <span class="material-symbols-outlined text-[22px] text-on-surface-variant">photo_camera</span>
                                @elseif($key === 'backspace')
                                    <span class="material-symbols-outlined text-[22px] text-on-surface-variant">backspace</span>
                                @else
                                    <span class="font-title-md text-title-md text-on-surface leading-none">{{ $key }}</span>
                                @endif
                            </button>
                        @endforeach
                    </div>

                    <button type="submit" id="complete-handover-btn"
                            class="w-full py-3.5 px-4 rounded-xl bg-primary text-on-primary font-title-sm text-title-sm flex items-center justify-center gap-2 shadow-md hover:bg-primary-container active:scale-[0.99] transition-all">
                        <span>কোড মিলিয়ে হস্তান্তর সম্পন্ন করুন</span>
                        <span class="material-symbols-outlined text-[20px]">arrow_forward</span>
                    </button>

                    <div class="flex flex-col gap-1.5 pt-1">
                        <a href="{{ route('messages.index') }}" class="inline-flex items-center gap-1.5 text-primary font-label-md text-label-md font-semibold hover:underline">
                            <span class="material-symbols-outlined text-[16px]">forum</span> {{ $donor?->name ?? 'দাতা' }}-কে বার্তা পাঠান
                        </a>
                        <a href="{{ route('safety.report', ['target' => 'handover', 'handover' => $handover->id]) }}" class="inline-flex items-center gap-1.5 text-on-surface-variant font-label-sm text-label-sm hover:text-error">
                            <span class="material-symbols-outlined text-[16px]">flag</span> কিছু ভুল মনে হলে রিপোর্ট করুন
                        </a>
                    </div>
                </form>
            @endif
        </section>
    @endif
</div>

@push('scripts')
@if(! $done && ! $viewerIsDonor)
<script>
    (function () {
        var input = document.getElementById('pin-value');
        var slots = Array.prototype.slice.call(document.querySelectorAll('.pin-slot'));
        var form = document.getElementById('pin-form');
        var confirm = document.getElementById('complete-handover-btn');
        if (!input || !slots.length) return;
        var value = '';

        function paint() {
            slots.forEach(function (slot, i) {
                slot.textContent = '';
                if (value[i]) {
                    var span = document.createElement('span');
                    span.textContent = value[i];
                    slot.appendChild(span);
                    slot.classList.add('bg-surface-container-high', 'shadow-sm');
                } else {
                    slot.classList.remove('bg-surface-container-high', 'shadow-sm');
                    if (i === value.length) {
                        var cur = document.createElement('span');
                        cur.className = 'pin-cursor w-2.5 h-6 rounded-full bg-primary animate-pulse';
                        slot.appendChild(cur);
                    }
                }
            });
            input.value = value;
            confirm.classList.toggle('opacity-50', value.length !== 6);
        }

        function push(d) { if (value.length < 6) { value += d; paint(); } }
        function pop() { value = value.slice(0, -1); paint(); }

        document.querySelectorAll('.key-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var key = btn.dataset.key;
                if (key === 'backspace') return pop();
                if (key === 'qr') { window.location.href = '{{ route('handovers.scan', $handover) }}'; return; }
                if (/^[0-9]$/.test(key || '')) push(key);
            });
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Backspace') { pop(); e.preventDefault(); }
            else if (/^[0-9]$/.test(e.key)) push(e.key);
            else if (e.key === 'Enter' && value.length === 6) form.requestSubmit();
        });

        form.addEventListener('submit', function (e) { if (value.length !== 6) e.preventDefault(); });
        paint();
    })();
</script>
@endif
@endpush
@endsection
