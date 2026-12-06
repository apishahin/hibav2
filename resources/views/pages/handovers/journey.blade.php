@extends('layouts.app')

@section('title', 'হস্তান্তর যাত্রা · ' . ($handover->listing?->title ?? 'Handover') . ' · Hiba')

@section('content')
@php
    use App\Support\HandoverPolicy;

    $item = $handover->listing;
    $donor = $handover->donor;
    $recipient = $handover->recipient;
    $mediator = $handover->mediator;

    $card = 'rounded-2xl bg-surface-container-lowest shadow-sm p-space-md lg:p-space-lg flex flex-col gap-space-md';
    $label = 'font-label-md text-label-md text-on-surface font-semibold';
    $hint = 'font-bilingual-hint text-[11px] text-on-surface-variant';

    $weight = rtrim(rtrim(number_format((float) ($item?->item_weight_kg ?? 0), 1, '.', ''), '0'), '.');
    $mins = $handover->verified_at && $handover->scheduled_at
        ? max(1, (int) $handover->scheduled_at->diffInMinutes($handover->verified_at))
        : null;

    $actors = [
        'donor' => ['দাতা', 'bg-primary text-on-primary', $donor?->name ?? '—', 'volunteer_activism'],
        'recipient' => ['গ্রহীতা', 'bg-secondary text-on-secondary', $recipient?->name ?? '—', 'waving_hand'],
        'mediator' => ['মিডিয়েটর', 'bg-surface-container-highest text-on-surface', $mediator?->name ?? 'নেই', 'shield_person'],
    ];

    $progress = (int) ($progress ?? 0);
    $done = (int) ($completed ?? 0);
@endphp

<div class="mx-auto w-full max-w-[1180px] px-gutter-mobile lg:px-margin py-space-lg flex flex-col gap-space-lg">

    {{-- ------------------------------------------------------------ head --}}
    <div class="flex flex-col gap-1">
        <nav class="flex items-center gap-1.5 {{ $hint }}">
            <a href="{{ route('requests.index') }}" class="hover:underline">কার্যক্রম</a>
            <span class="material-symbols-outlined text-[14px]">chevron_right</span>
            <span>হস্তান্তর যাত্রা</span>
        </nav>
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-2">
            <div class="min-w-0">
                <h1 class="font-headline-sm text-headline-sm text-on-surface font-bold">
                    {{ $item?->title ?? 'উপহারটি আর নেই' }}
                </h1>
                <p class="{{ $hint }} mt-0.5">
                    {{ $item?->categoryLabel() ?? 'উপহার' }} · {{ $hub }}{{ $spot && $spot !== '—' ? ' · '.$spot : '' }}
                    @if($handover->scheduled_at)
                        · নির্ধারিত {{ $handover->scheduled_at->format('d M, H:i') }}
                    @endif
                </p>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('handovers.protocol', $handover) }}" target="_blank" rel="noopener"
                   class="inline-flex items-center gap-1.5 h-10 px-3 rounded-lg bg-surface-container text-on-surface font-label-md text-label-md">
                    <span class="material-symbols-outlined text-[18px]">download</span>
                    প্রটোকল
                </a>
                <a href="{{ route('handovers.pin', $handover) }}"
                   class="inline-flex items-center gap-1.5 h-10 px-3 rounded-lg bg-primary text-on-primary font-label-md text-label-md">
                    <span class="material-symbols-outlined text-[18px]">pin</span>
                    পাস দেখুন
                </a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-space-lg items-start">

        {{-- ================================================= where it stands --}}
        <div class="lg:col-span-2 flex flex-col gap-space-lg">

            {{-- progress + people, one compact card --}}
            <section class="{{ $card }}">
                <div class="flex items-start gap-3">
                    <div class="w-16 h-16 rounded-xl overflow-hidden bg-surface-container shrink-0">
                        <img src="{{ $item?->primaryPhoto() }}" alt="" class="w-full h-full object-cover"/>
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center justify-between gap-2">
                            <div class="flex items-center gap-1.5 font-label-sm text-label-sm text-primary font-semibold">
                                <span class="material-symbols-outlined text-[16px]">task_alt</span>
                                {{ $done }} / ৭ ধাপ সম্পন্ন
                            </div>
                            <span class="font-title-sm text-title-sm font-bold text-primary">{{ $progress }}%</span>
                        </div>
                        <div class="w-full h-2 bg-surface-container-high rounded-full overflow-hidden mt-1.5">
                            <div class="h-full bg-primary rounded-full transition-all duration-700" style="width: {{ $progress }}%"></div>
                        </div>
                        <p class="{{ $hint }} mt-1.5">
                            @if($handover->status === 'verified')
                                হস্তান্তর সম্পন্ন — রসিদ ও ধন্যবাদ দেখতে পারবেন।
                            @elseif($handover->status === 'in_progress')
                                এখন হস্তান্তর চলছে — হাবে দেখা করে ৬-সংখ্যার কোড মিলিয়ে শেষ করুন।
                            @elseif($handover->status === 'cancelled')
                                হস্তান্তরটি বাতিল হয়েছে।
                            @else
                                পরবর্তী ধাপ: {{ $handover->scheduled_at ? $handover->scheduled_at->format('d M, H:i').' — '.$hub : 'সময় ঠিক করুন' }}
                            @endif
                        </p>
                    </div>
                </div>

                {{-- three actors in a row on any screen width --}}
                <div class="grid grid-cols-3 gap-2">
                    @foreach($actors as $key => [$role, $tone, $name, $icon])
                        <div class="rounded-xl bg-surface-container-low p-2.5 flex flex-col gap-1 min-w-0">
                            <div class="flex items-center gap-1.5">
                                @php
                                    // Bangla initial via the model, so a multi-byte name is never
                                    // cut in half (Str::substr on bytes printed garbage here).
                                    $who = $key === 'donor' ? $donor : ($key === 'recipient' ? $recipient : $mediator);
                                @endphp
                                <span class="w-6 h-6 rounded-full {{ $tone }} font-label-sm text-[10px] font-bold flex items-center justify-center shrink-0">
                                    {{ $who?->avatarGlyph() ?? '—' }}
                                </span>
                                <span class="font-label-sm text-[11px] text-on-surface-variant truncate">{{ $role }}</span>
                            </div>
                            {{-- every party, the mediator included, has a public page --}}
                            @if($who)
                                <a href="{{ route('neighbours.show', $who) }}"
                                   class="font-label-md text-label-md text-on-surface font-semibold truncate hover:text-primary hover:underline"
                                   title="{{ $name }}-এর দেওয়া উপহারগুলো">{{ $name }}</a>
                            @else
                                <span class="font-label-md text-label-md text-on-surface-variant truncate" title="{{ $name }}">{{ $name }}</span>
                            @endif
                        </div>
                    @endforeach
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                    @foreach([
                        ['currency_exchange', '৳0', 'নিঃশর্ত বিনিময়'],
                        ['eco', ($weight ?: '0').' kg', 'বাঁচানো জিনিস'],
                        ['visibility_off', '০ নম্বর', 'শেয়ার হয়নি'],
                        ['timer', $mins ? $mins.' মিনিট' : '—', 'হস্তান্তরে সময়'],
                    ] as [$icon, $value, $note])
                        <div class="rounded-xl bg-surface-container-low p-2.5 flex flex-col gap-0.5">
                            <span class="material-symbols-outlined text-[18px] text-primary">{{ $icon }}</span>
                            <span class="font-label-lg text-label-lg font-bold text-on-surface">{{ $value }}</span>
                            <span class="{{ $hint }}">{{ $note }}</span>
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- the stages: a real timeline, readable on a wide screen --}}
            <section class="{{ $card }}">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div class="flex flex-col">
                        <h2 class="font-title-sm text-title-sm text-on-surface font-bold">কোন ধাপে কী হচ্ছে</h2>
                        <p class="{{ $hint }}">উপরে থেকে নিচে — প্রথম সাতটি ধাপই এই হস্তান্তরের পুরো গল্প।</p>
                    </div>
                    <div class="flex items-center gap-1.5 overflow-x-auto no-scrollbar py-1" id="perspective-pills">
                        @foreach([
                            ['all', 'apps', 'সব'],
                            ['donor', 'volunteer_activism', 'দাতা'],
                            ['recipient', 'waving_hand', 'গ্রহীতা'],
                            ['mediator', 'shield_person', 'মিডিয়েটর'],
                        ] as [$key, $icon, $text])
                            <button type="button" data-perspective="{{ $key }}"
                                    class="perspective-btn px-3 py-1.5 rounded-full font-label-sm text-label-sm shrink-0 transition-all flex items-center gap-1
                                           {{ $key === 'all' ? 'bg-primary text-on-primary' : 'bg-surface-container-low text-on-surface-variant' }}">
                                <span class="material-symbols-outlined text-[15px]">{{ $icon }}</span>{{ $text }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <ol class="flex flex-col">
                    @foreach($stages as $stage)
                        @php
                            $isDone = $stage['number'] <= $done;
                            $isNow = $stage['number'] === $done + 1;
                        @endphp
                        <li class="stage-card flex gap-3 pb-3 last:pb-0" data-actor="{{ $stage['actor'] }}">
                            <div class="flex flex-col items-center shrink-0">
                                <span class="w-8 h-8 rounded-full flex items-center justify-center font-label-sm text-label-sm font-bold
                                    {{ $isDone ? 'bg-primary text-on-primary' : ($isNow ? 'bg-secondary-fixed text-on-secondary-fixed ring-2 ring-secondary/40' : 'bg-surface-container-high text-on-surface-variant') }}">
                                    @if($isDone)
                                        <span class="material-symbols-outlined text-[16px]">check</span>
                                    @else
                                        {{ $stage['number'] }}
                                    @endif
                                </span>
                                @unless($loop->last)
                                    <span class="w-0.5 flex-1 {{ $isDone ? 'bg-primary/50' : 'bg-outline-variant/50' }} my-1"></span>
                                @endunless
                            </div>

                            <div class="min-w-0 flex-1 rounded-xl px-3 py-2 {{ $isNow ? 'bg-secondary-fixed/25 ring-1 ring-secondary/30' : 'bg-surface-container-low' }}">
                                <div class="flex flex-wrap items-center gap-x-2 gap-y-0.5">
                                    <span class="font-label-md text-label-md text-on-surface font-semibold">
                                        {{ $stage['title'] }}
                                    </span>
                                    <span class="px-1.5 py-0.5 rounded bg-surface-container text-on-surface-variant font-label-sm text-[10px]">
                                        {{ $actors[$stage['actor']][0] ?? $stage['actor'] }}
                                    </span>
                                    @if($isNow)
                                        <span class="px-1.5 py-0.5 rounded bg-secondary text-on-secondary font-label-sm text-[10px] font-semibold">এখন এখানে</span>
                                    @endif
                                </div>
                                <p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5 leading-relaxed">{{ $stage['copy'] }}</p>


                                {{-- stage 4: the six digits, only for the party who holds them --}}
                                @if($stage['number'] === 4)
                                    <div class="mt-2 rounded-lg bg-surface-container-lowest px-2.5 py-2 flex items-center gap-2 flex-wrap">
                                        <span class="material-symbols-outlined text-[16px] text-primary">key</span>
                                        @if(auth()->id() === $handover->donor_id)
                                            <span class="flex items-center gap-1 font-title-sm text-title-sm tracking-[0.2em] text-primary font-bold">
                                                {{ implode(' ', str_split((string) $handover->verification_pin)) }}
                                            </span>
                                            <span class="{{ $hint }}">— এই ছয়টি সংখ্যা গ্রহীতাকে বলুন</span>
                                        @else
                                            <span class="font-title-sm text-title-sm tracking-[0.2em] text-on-surface-variant">{{ implode(' ', array_fill(0, 6, '•')) }}</span>
                                            <span class="{{ $hint }}">— দাতা বলবেন, আপনি লিখবেন</span>
                                        @endif
                                    </div>
                                @endif

                                @if($stage['number'] === 6 && $handover->status === 'verified')
                                    <a href="{{ route('handovers.success', $handover) }}" class="mt-2 inline-flex items-center gap-1 font-label-sm text-label-sm text-primary font-semibold hover:underline">
                                        রসিদ ও ধন্যবাদ দেখুন <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                                    </a>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ol>
            </section>
        </div>

        {{-- ================================================= sticky side rail --}}
        <div class="flex flex-col gap-space-lg lg:sticky lg:top-24">

            <section class="{{ $card }}">
                <h2 class="{{ $label }}">কোথায়, কখন</h2>
                <div class="flex flex-col gap-2">
                    <div class="flex items-start gap-2">
                        <span class="material-symbols-outlined text-[18px] text-primary shrink-0">storefront</span>
                        <div class="min-w-0">
                            <p class="{{ $label }}">{{ $hub }}</p>
                            <p class="{{ $hint }}">{{ $spot && $spot !== '—' ? 'মাইক্রো-স্পট '.$spot : 'মাইক্রো-স্পট নির্ধারিত নয়' }}</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-2">
                        <span class="material-symbols-outlined text-[18px] text-primary shrink-0">event</span>
                        <div class="min-w-0">
                            <p class="{{ $label }}">{{ $handover->scheduled_at?->format('d M Y, H:i') ?? 'সময় ঠিক করা হয়নি' }}</p>
                            <p class="{{ $hint }}">{{ HandoverPolicy::windowLabel() }}</p>
                        </div>
                    </div>
                    @if($handover->deadline_at)
                        <div class="flex items-start gap-2">
                            <span class="material-symbols-outlined text-[18px] text-primary shrink-0">hourglass_bottom</span>
                            <div class="min-w-0">
                                <p class="{{ $label }}">শেষ সময় {{ $handover->deadline_at->format('d M, H:i') }}</p>
                                <p class="{{ $hint }}">এর পরে উপহারটি ফিরে যাবে</p>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="flex flex-col gap-2">
                    <a href="{{ route('handovers.pin', $handover) }}"
                       class="w-full h-11 rounded-lg bg-primary text-on-primary font-label-lg text-label-lg font-semibold flex items-center justify-center gap-1.5">
                        <span class="material-symbols-outlined text-[18px]">dialpad</span> পাস / কোড
                    </a>
                    <div class="grid grid-cols-2 gap-2">
                        <a href="{{ route('handovers.exchange', ['handover' => $handover, 'tab' => 'chat']) }}"
                           class="h-10 rounded-lg bg-surface-container text-on-surface font-label-md text-label-md flex items-center justify-center gap-1">
                            <span class="material-symbols-outlined text-[16px]">forum</span> কথা
                        </a>
                        <a href="{{ route('handovers.reschedule', $handover) }}"
                           class="h-10 rounded-lg bg-surface-container text-on-surface font-label-md text-label-md flex items-center justify-center gap-1">
                            <span class="material-symbols-outlined text-[16px]">event_repeat</span> সময়
                        </a>
                    </div>
                </div>
            </section>

            <section class="{{ $card }}">
                <h2 class="{{ $label }}">নিরাপত্তা</h2>
                <ul class="flex flex-col gap-2">
                    @foreach([
                        ['visibility_off', 'ফোন নম্বর কেউ দেখে না'],
                        ['lock', 'বাসার ঠিকানা প্রকাশ পায় না'],
                        ['pin', '৬-সংখ্যার কোড ছাড়া হস্তান্তর শেষ হয় না'],
                        ['shield_person', $mediator ? $mediator->name.' উপস্থিত থাকবেন' : 'মিডিয়েটর এখনো নির্ধারিত হননি'],
                    ] as [$icon, $text])
                        <li class="flex items-start gap-2 font-body-sm text-body-sm text-on-surface-variant">
                            <span class="material-symbols-outlined text-[16px] text-primary shrink-0">{{ $icon }}</span>
                            <span>{{ $text }}</span>
                        </li>
                    @endforeach
                </ul>
                <a href="{{ route('safety.handover') }}" class="font-label-md text-label-md text-primary font-semibold hover:underline">পুরো নিয়মগুলো পড়ুন →</a>
            </section>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Perspective: emphasise the chosen actor's stages, keep the rest readable.
(function () {
    const buttons = document.querySelectorAll('[data-perspective]');
    const cards = document.querySelectorAll('.stage-card');

    function highlight(actor) {
        buttons.forEach(btn => {
            const on = btn.dataset.perspective === actor;
            btn.classList.toggle('bg-primary', on);
            btn.classList.toggle('text-on-primary', on);
            btn.classList.toggle('bg-surface-container-low', !on);
            btn.classList.toggle('text-on-surface-variant', !on);
            btn.setAttribute('aria-pressed', on ? 'true' : 'false');
        });
        cards.forEach(card => {
            const mine = actor === 'all' || card.dataset.actor === actor;
            card.style.opacity = mine ? '1' : '0.45';
            card.style.transition = 'opacity 200ms ease';
        });
    }

    buttons.forEach(btn => btn.addEventListener('click', () => highlight(btn.dataset.perspective)));
})();
</script>
@endpush
