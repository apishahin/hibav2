@extends('layouts.app')

@section('title', 'Handover Journey Map · Hiba')

@section('content')
@php
    $item = $handover->listing;
    $donor = $handover->donor;
    $recipient = $handover->recipient;
    $mediator = $handover->mediator;
    $weight = rtrim(rtrim(number_format((float) ($item?->item_weight_kg ?? 0), 1, '.', ''), '0'), '.');
    // Two words keep the hub on one line beside the category, as designed.
    $hubShort = \Illuminate\Support\Str::of($hub)->words(2, '');
    $mins = $handover->verified_at && $handover->scheduled_at
        ? max(1, (int) $handover->scheduled_at->diffInMinutes($handover->verified_at))
        : 24;
@endphp

<div class="flex flex-col w-full max-w-[480px] mx-auto pb-safe">

    <!-- Progress summary -->
    <section class="px-gutter-mobile pt-space-md">
        <div class="bg-surface-container-lowest rounded-xl shadow-sm p-space-md flex flex-col gap-space-md relative overflow-hidden">
            <div class="absolute -right-12 -top-12 w-36 h-36 bg-primary-fixed/20 rounded-full blur-2xl pointer-events-none"></div>

            <div class="flex items-start justify-between gap-space-sm relative z-10">
                <div class="flex flex-col min-w-0">
                    <div class="inline-flex items-center gap-space-xs self-start px-space-sm py-0.5 rounded-full bg-surface-container text-primary font-label-sm text-label-sm">
                        <span class="material-symbols-outlined text-[14px]">verified</span>
                        <span>{{ $ward }} Verified Exchange</span>
                    </div>
                    <h2 class="font-headline-sm text-headline-sm text-on-surface mt-space-xs truncate">{{ $item?->title ?? 'Listing removed' }}</h2>
                    <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant flex items-center gap-1.5 mt-0.5 min-w-0">
                        <span class="truncate">{{ $item?->categoryLabel() ?? 'Gift' }}</span>
                        <span class="w-1 h-1 rounded-full bg-outline-variant shrink-0"></span>
                        <span class="text-primary font-medium truncate">{{ $hubShort }} ({{ $spot }})</span>
                    </p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-surface-container-low shrink-0 overflow-hidden flex items-center justify-center shadow-sm">
                    <img class="w-full h-full object-cover" alt="" src="{{ $item?->primaryPhoto() }}"/>
                </div>
            </div>

            <!-- Participants -->
            <div class="bg-surface-container-low rounded-lg p-space-sm flex items-center justify-between gap-space-xs overflow-x-auto no-scrollbar">
                <div class="flex items-center gap-1.5 shrink-0">
                    <div class="w-6 h-6 rounded-full bg-primary text-on-primary font-label-sm text-label-sm flex items-center justify-center font-bold shrink-0">{{ $donor?->avatarGlyph() ?? 'দ' }}</div>
                    <div class="flex flex-col truncate">
                        <span class="font-label-sm text-label-sm text-on-surface font-semibold whitespace-nowrap">{{ $donor?->name ?? '—' }}</span>
                        <span class="font-bilingual-hint text-[10px] leading-tight text-on-surface-variant">দাতা (Donor)</span>
                    </div>
                </div>
                <span class="material-symbols-outlined text-[16px] text-primary shrink-0">arrow_forward</span>
                <div class="flex items-center gap-1.5 shrink-0">
                    <div class="w-6 h-6 rounded-full bg-secondary text-on-secondary font-label-sm text-label-sm flex items-center justify-center font-bold shrink-0">{{ $recipient?->avatarGlyph() ?? 'গ' }}</div>
                    <div class="flex flex-col truncate">
                        <span class="font-label-sm text-label-sm text-on-surface font-semibold whitespace-nowrap">{{ $recipient?->name ?? '—' }}</span>
                        <span class="font-bilingual-hint text-[10px] leading-tight text-on-surface-variant">গ্রহীতা (Recipient)</span>
                    </div>
                </div>
                @if($mediator)
                    <span class="material-symbols-outlined text-[16px] text-outline shrink-0">verified_user</span>
                    <div class="flex items-center gap-1.5 shrink-0">
                        <div class="w-6 h-6 rounded-full bg-surface-container-highest text-on-surface-variant font-label-sm text-label-sm flex items-center justify-center font-bold shrink-0">{{ $mediator->avatarGlyph() }}</div>
                        <div class="flex flex-col truncate">
                            <span class="font-label-sm text-label-sm text-on-surface whitespace-nowrap">{{ $mediator->name }}</span>
                            <span class="font-bilingual-hint text-[10px] leading-tight text-on-surface-variant">সেতুবন্ধনকারী</span>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Progress meter -->
            <div class="flex flex-col gap-1.5">
                <div class="flex items-center justify-between gap-2">
                    <span class="font-label-sm text-label-sm font-semibold text-primary flex items-center gap-1">
                        <span class="material-symbols-outlined text-[16px]">task_alt</span>
                        <span>{{ $completed }} of 7 stages completed</span>
                    </span>
                    <span class="font-label-sm text-label-sm font-bold text-primary shrink-0">{{ $progress }}%</span>
                </div>
                <div class="w-full h-2.5 bg-surface-container-high rounded-full overflow-hidden">
                    <div class="h-full bg-primary-container rounded-full transition-all duration-700" style="width: {{ $progress }}%"></div>
                </div>
            </div>

            <!-- Impact strip -->
            <div class="grid grid-cols-2 gap-space-xs pt-space-xs">
                @foreach([
                    ['currency_exchange', 'bg-primary-fixed text-on-primary-fixed', '৳0 Total', 'নিঃশর্ত বিনিময়'],
                    ['eco', 'bg-primary-fixed text-on-primary-fixed', $weight.' kg', 'বর্জ্য হ্রাস (Diverted)'],
                    ['phonelink_lock', 'bg-secondary-fixed text-on-secondary-fixed', '0 Number', 'সম্পূর্ণ গোপনীয়'],
                    ['schedule', 'bg-surface-container-highest text-on-surface', $mins.' mins', 'মোট সাক্ষাৎ সময়'],
                ] as [$icon, $tone, $value, $label])
                    <div class="bg-surface-container-low rounded-lg p-space-sm flex items-center gap-space-sm">
                        <div class="w-8 h-8 rounded-full {{ $tone }} flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[18px]">{{ $icon }}</span>
                        </div>
                        <div class="flex flex-col min-w-0">
                            <span class="font-title-sm text-title-sm text-on-surface font-bold">{{ $value }}</span>
                            <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant truncate">{{ $label }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Perspective switcher -->
    <section class="px-gutter-mobile pt-space-lg">
        <div class="flex flex-col gap-space-xs">
            <div class="flex items-center justify-between gap-2">
                <label class="font-label-lg text-label-lg text-on-surface font-bold">পরিক্রমা দৃষ্টিভঙ্গি (Perspective)</label>
                <span class="font-bilingual-hint text-bilingual-hint text-primary font-medium shrink-0">ভিন্ন চোখে দেখুন</span>
            </div>
            <div class="flex items-center gap-2 overflow-x-auto py-1 scrollbar-none" id="perspective-pills">
                @foreach([
                    ['all', 'hub', 'Unified Flow (সার্বজনীন)'],
                    ['donor', 'volunteer_activism', 'Donor '.($donor?->name ?? '')],
                    ['recipient', 'waving_hand', 'Recipient '.($recipient?->name ?? '')],
                    ['mediator', 'shield_person', 'Mediator '.($mediator?->name ?? '')],
                ] as [$key, $icon, $label])
                    <button type="button" data-perspective="{{ $key }}"
                            class="perspective-btn px-space-md py-1.5 rounded-full font-label-md text-label-md shrink-0 transition-all shadow-sm flex items-center gap-1.5 {{ $key === 'all' ? 'bg-primary-container text-on-primary' : 'bg-surface-container-lowest text-on-surface-variant' }}">
                        <span class="material-symbols-outlined text-[16px]">{{ $icon }}</span>
                        <span>{{ $label }}</span>
                    </button>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Seven stages -->
    <section class="px-gutter-mobile pt-space-lg flex flex-col gap-space-md">
        <div class="flex items-center justify-between gap-2">
            <h3 class="font-title-sm text-title-sm text-on-surface font-bold">৭টি ঐতিহাসিক ধাপ (Milestone Steps)</h3>
            <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant shrink-0">পর্যাপ্ত নিরাপত্তা নির্দেশিত</span>
        </div>

        <div class="relative pl-6 flex flex-col gap-space-lg">
            <div class="absolute left-3 top-4 bottom-8 w-0.5 bg-primary-container/30"></div>

            @foreach($stages as $stage)
                <div class="stage-card relative flex flex-col gap-space-xs" data-actor="{{ $stage['actor'] }}">
                    <div class="absolute -left-6 top-1 w-6 h-6 rounded-full {{ $stage['done'] ? 'bg-primary-container text-on-primary' : 'bg-surface-container-highest text-on-surface-variant' }} flex items-center justify-center shadow-sm">
                        <span class="material-symbols-outlined text-[14px]">{{ $stage['icon'] }}</span>
                    </div>

                    <div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex flex-col gap-space-xs">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-label-sm text-label-sm font-bold text-primary">Stage {{ $stage['number'] }} • ধাপ {{ $stage['number'] }}</span>
                            <span class="px-2 py-0.5 rounded-full {{ $stage['actor'] === 'recipient' ? 'bg-secondary-fixed text-on-secondary-fixed-variant' : ($stage['actor'] === 'mediator' ? 'bg-surface-container text-on-surface' : 'bg-primary-fixed text-on-primary-fixed-variant') }} font-label-sm text-[11px] font-semibold shrink-0">
                                {{ $stage['badge'] }}
                            </span>
                        </div>

                        <h4 class="font-title-sm text-title-sm text-on-surface font-bold">{{ $stage['title'] }}</h4>
                        <p class="font-body-sm text-body-sm text-on-surface-variant">{{ $stage['copy'] }}</p>

                        <div class="font-bilingual-hint text-bilingual-hint {{ $stage['done'] ? 'text-primary' : 'text-on-surface-variant' }} flex items-center gap-1 mt-0.5">
                            <span class="material-symbols-outlined text-[14px]">{{ $stage['done'] ? 'check_circle' : 'schedule' }}</span>
                            <span>{{ $stage['bn'] }}</span>
                        </div>

                        @if($stage['chips'])
                            <div class="flex flex-wrap gap-1.5 pt-space-xs">
                                @foreach($stage['chips'] as $chip)
                                    <span class="px-2 py-0.5 rounded bg-surface-container font-label-sm text-[11px] text-on-surface-variant">{{ $chip }}</span>
                                @endforeach
                            </div>
                        @endif

                        {{-- Three stages have a full inspector drawer; the rest
                             stay as the design draws them. --}}
                        @if(in_array($stage['number'], [2, 3, 6], true))
                            <a href="{{ route('handovers.stage', [$handover, $stage['number']]) }}"
                               class="self-start mt-space-xs font-label-sm text-[11px] font-semibold text-primary flex items-center gap-0.5 hover:underline">
                                <span>Open stage inspector</span>
                                <span class="material-symbols-outlined text-[13px]">chevron_right</span>
                            </a>
                        @endif

                        {{-- Stage 3 gets the hub thumbnail --}}
                        @if($stage['number'] === 3)
                            <div class="w-full h-32 rounded-lg mt-space-xs overflow-hidden relative bg-cover bg-center"
                                 style="background-image: url('/images/8ffe1cded48e.jpg')">
                                <div class="absolute inset-0 bg-gradient-to-t from-on-surface/70 via-transparent to-transparent"></div>
                                <div class="absolute bottom-2 left-2 right-2 flex items-center justify-between gap-2 text-on-primary">
                                    <span class="font-label-sm text-label-sm font-semibold flex items-center gap-1 min-w-0">
                                        <span class="material-symbols-outlined text-[14px] shrink-0">park</span>
                                        <span class="truncate">{{ $hub }} {{ $spot }}</span>
                                    </span>
                                    <span class="font-bilingual-hint text-[11px] bg-primary/90 px-2 py-0.5 rounded shrink-0">450m walking radius</span>
                                </div>
                            </div>
                        @endif

                        {{-- Stage 4 gets the PIN display. The donor is the only party
                             who may see the code; everyone else is told to ask. --}}
                        @if($stage['number'] === 4)
                            <div class="my-space-xs p-space-sm bg-surface-container-low rounded-lg flex flex-col items-center gap-1.5">
                                <span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Donor Handover Pass Code</span>
                                @if(auth()->id() === $handover->donor_id)
                                    <div class="flex items-center gap-1.5">
                                        @foreach(str_split((string) $handover->verification_pin) as $digit)
                                            <span class="w-8 h-10 rounded bg-surface-container-lowest flex items-center justify-center font-title-md text-title-md font-bold text-primary shadow-sm">{{ $digit }}</span>
                                        @endforeach
                                    </div>
                                    <span class="font-bilingual-hint text-[11px] text-on-surface-variant">
                                        মেয়াদ: {{ optional($handover->scheduled_at)->addHour()?->format('g:i A') ?? '—' }}
                                    </span>
                                @else
                                    <div class="flex items-center gap-1.5">
                                        @foreach(range(1, 6) as $i)
                                            <span class="w-8 h-10 rounded bg-surface-container-lowest flex items-center justify-center font-title-md text-title-md font-bold text-outline shadow-sm">•</span>
                                        @endforeach
                                    </div>
                                    <span class="font-bilingual-hint text-[11px] text-on-surface-variant text-center">
                                        Only the donor can see this code — ask them to read it aloud at the hub.
                                    </span>
                                @endif
                            </div>
                        @endif

                        {{-- Stage 6 gets the match timestamp once verified --}}
                        @if($stage['number'] === 6 && $handover->status === 'verified')
                            <div class="flex items-center gap-2 mt-space-xs p-2.5 rounded-lg bg-surface-container-low">
                                <span class="material-symbols-outlined text-primary text-[20px]">fingerprint</span>
                                <div class="flex flex-col min-w-0">
                                    <span class="font-label-sm text-label-sm text-on-surface font-semibold">Matched &amp; verified</span>
                                    <span class="font-bilingual-hint text-[10px] text-on-surface-variant">
                                        Timestamp: {{ $handover->verified_at?->format('h:i A') }} • {{ $ward }} Registry
                                    </span>
                                </div>
                            </div>
                        @endif

                        {{-- Stage 7 gets the gratitude note, when one was written --}}
                        @if($stage['number'] === 7 && $handover->gratitudeNote)
                            <div class="bg-surface-container-low rounded-lg p-space-sm flex flex-col gap-1 mt-space-xs">
                                <div class="flex items-center gap-2">
                                    <span class="text-lg">🪷</span>
                                    <span class="font-label-sm text-label-sm font-bold text-secondary">{{ $handover->gratitudeNote->kindness_label ?? 'Beli Flower Token of Gratitude' }}</span>
                                </div>
                                <p class="font-bilingual-hint text-bilingual-hint italic text-on-surface-variant">
                                    “{{ $handover->gratitudeNote->note_text }}”
                                </p>
                                <div class="flex items-center justify-between pt-1 gap-2">
                                    <span class="font-label-sm text-[11px] font-semibold text-primary">+25 Ward Karma Granted</span>
                                    <span class="font-label-sm text-[11px] text-on-surface-variant truncate">{{ $ward }} Wall</span>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- Dignity shield -->
    <section class="px-gutter-mobile pt-space-lg">
        <div class="bg-surface-container-low rounded-xl p-space-md flex flex-col gap-space-sm">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-full bg-primary-fixed flex items-center justify-center text-on-primary-fixed shrink-0">
                    <span class="material-symbols-outlined text-[18px]">verified_user</span>
                </div>
                <div class="flex flex-col">
                    <h3 class="font-title-sm text-title-sm text-on-surface font-bold">The Hiba Dignity Shield</h3>
                    <span class="font-bilingual-hint text-bilingual-hint text-primary font-semibold">মর্যাদা ও সুরক্ষা কবচ নীতি</span>
                </div>
            </div>

            <div class="flex flex-col gap-2.5 mt-space-xs">
                @foreach([
                    ['call_end', 'Zero Phone Exposure', 'All communications remain encrypted inside temporary proxy channels.'],
                    ['money_off', 'Strict No Cash Transactions', '100% unconditional peer generosity. Tips and cash surcharges are strictly banned.'],
                    ['supervised_user_circle', 'Ward Civic Stewards', 'Neutral neighborhood liaisons present at open public spots for total confidence.'],
                ] as [$icon, $title, $copy])
                    <div class="flex items-start gap-2.5">
                        <span class="material-symbols-outlined text-[18px] text-primary shrink-0 mt-0.5">{{ $icon }}</span>
                        <div class="flex flex-col">
                            <span class="font-label-sm text-label-sm font-bold text-on-surface">{{ $title }}</span>
                            <span class="font-body-sm text-body-sm text-on-surface-variant">{{ $copy }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Actions -->
    <section class="px-gutter-mobile pt-space-xl pb-space-lg flex flex-col gap-space-sm">
        {{-- The design's "Explore Step-by-Step Screens" is the real PIN / scan
             flow, so it points at whichever step the handover is on. --}}
        <a href="{{ $handover->status === 'verified' ? route('handovers.success', $handover) : route('handovers.pin', $handover) }}"
           class="w-full bg-primary-container text-on-primary font-label-lg text-label-lg py-3 rounded-lg shadow-sm flex items-center justify-center gap-2 active:scale-[0.99] transition-transform">
            <span class="material-symbols-outlined text-[20px]">visibility</span>
            <span>Explore Step-by-Step Screens (ধাপসমূহ দেখুন)</span>
        </a>

        <a href="{{ route('handovers.protocol', $handover) }}" target="_blank" rel="noopener"
           class="w-full bg-surface-container-high text-on-surface font-label-lg text-label-lg py-3 rounded-lg shadow-sm flex items-center justify-center gap-2 active:scale-[0.99] transition-transform">
            <span class="material-symbols-outlined text-[20px]">download</span>
            <span>Download Handover Protocol PDF (প্রটোকল গাইড)</span>
        </a>

        <div class="flex items-center justify-center pt-space-xs">
            <a href="{{ route('listings.index') }}" class="font-label-md text-label-md text-primary font-semibold flex items-center gap-1 hover:underline">
                <span class="material-symbols-outlined text-[16px]">sensors</span>
                <span>View Live {{ $ward }} Hub Activity (লাইভ হাব দেখুন)</span>
            </a>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
(function () {
    // Perspective filter: highlight the actor's stages, dim the rest. This
    // mirrors the design, where every card stays readable but the selected
    // perspective is emphasised rather than hidden.
    var buttons = document.querySelectorAll('[data-perspective]');
    var cards   = document.querySelectorAll('.stage-card');

    function highlight(actor) {
        buttons.forEach(function (btn) {
            var on = btn.dataset.perspective === actor;
            btn.classList.toggle('bg-primary-container', on);
            btn.classList.toggle('text-on-primary', on);
            btn.classList.toggle('bg-surface-container-lowest', !on);
            btn.classList.toggle('text-on-surface-variant', !on);
            btn.setAttribute('aria-pressed', on ? 'true' : 'false');
        });

        cards.forEach(function (card) {
            var mine = actor === 'all' || card.dataset.actor === actor;
            card.style.opacity = mine ? '1' : '0.45';
            card.style.transform = mine ? 'scale(1)' : 'scale(0.985)';
            card.style.transition = 'opacity 200ms ease, transform 200ms ease';
        });
    }

    buttons.forEach(function (btn) {
        btn.addEventListener('click', function () { highlight(btn.dataset.perspective); });
    });
})();
</script>
@endpush
