@extends('layouts.app')

@section('title', 'Live coordination · Handover confirmation · Hiba')
@section('app-shell', true)

@section('content')
@php
    $item = $listing;
    $donor = $handover->donor;
    $recipient = $handover->recipient;
    $mediator = $handover->mediator;
    $hubLabel = $hub?->name_en ?? 'Safe hub';
    $slotStart = $handover->scheduled_at;
    $slotEnd = $slotStart?->copy()->addMinutes(30);
    $me = auth()->user();
    $participants = collect([$donor, $recipient, $mediator])->filter();
    $passDigits = $visiblePin ? str_split($visiblePin) : null;
@endphp

<div class="w-full max-w-[1400px] mx-auto px-gutter-mobile md:px-margin py-space-md pb-24">

    {{-- ============ breadcrumb + support ============ --}}
    <div class="hidden lg:flex items-center justify-between gap-2 mb-space-md">
        <nav class="flex items-center gap-1.5 font-label-sm text-label-sm text-on-surface-variant min-w-0">
            <a href="{{ route('home') }}" class="hover:text-primary shrink-0">Hiba Community</a>
            <span class="material-symbols-outlined text-[14px] text-outline-variant shrink-0">chevron_right</span>
            <span class="text-on-surface font-semibold truncate">Mutual Aid Exchange</span>
        </nav>
        <span class="hidden sm:inline-flex items-center gap-1.5 font-label-sm text-label-sm text-primary font-medium shrink-0">
            <span class="material-symbols-outlined text-[16px]">verified_user</span>
            Dignified direct support
        </span>
    </div>

    {{-- ============ mobile shell (design #43) — phones only ============ --}}
    @include('pages.handovers._mediated_chat_pass')

    <div class="hidden lg:block w-full max-w-[1400px] mx-auto">

    {{-- ============ 1. exchange summary band ============ --}}
    <section class="hidden lg:block bg-surface-container-lowest rounded-2xl shadow-sm border border-outline-variant/30 p-space-md md:p-space-lg mb-space-lg">
        <div class="flex flex-wrap items-center justify-between gap-2 pb-space-sm border-b border-outline-variant/30">
            <span class="inline-flex items-center gap-1.5 font-label-sm text-label-sm font-semibold text-primary">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-primary opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-primary"></span>
                </span>
                Live coordination
            </span>
            <div class="flex items-center gap-space-sm flex-wrap">
                <span class="font-label-sm text-[11px] text-on-surface-variant">Wish ID: <strong class="text-on-surface font-mono">{{ $wishId }}</strong></span>
                <span class="inline-flex items-center gap-1 font-bilingual-hint text-[11px] text-on-surface-variant bg-surface-container-low px-2 py-0.5 rounded-full">
                    <span class="material-symbols-outlined text-[13px]">shield_lock</span>
                    Both names &amp; numbers guarded
                </span>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-md items-center pt-space-md">
            {{-- item --}}
            <div class="lg:col-span-5 flex items-start gap-space-md min-w-0">
                <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-xl overflow-hidden shrink-0 bg-surface-container">
                    <img alt="" src="{{ $item?->primaryPhoto() }}" alt="{{ $item?->title }}" class="w-full h-full object-cover"/>
                </div>
                <div class="flex flex-col gap-1 min-w-0">
                    <div class="flex flex-wrap items-center gap-1.5">
                        <span class="px-2 py-0.5 rounded bg-primary-fixed text-on-primary-fixed font-label-sm text-[10px] font-semibold">{{ $item?->categoryLabel() }}</span>
                        <span class="px-2 py-0.5 rounded bg-surface-container text-on-surface-variant font-label-sm text-[10px]">Claim accepted</span>
                        @if($item?->is_urgent)
                            <span class="px-2 py-0.5 rounded bg-tertiary-fixed text-on-tertiary-fixed font-label-sm text-[10px] font-semibold">Urgent</span>
                        @endif
                    </div>
                    <h1 class="font-title-md text-title-md text-on-surface font-bold sm:truncate">{{ $item?->title }}</h1>
                    <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant line-clamp-2 sm:line-clamp-1">{{ $item?->description }}</p>
                </div>
            </div>

            {{-- parties --}}
            <div class="lg:col-span-4 flex items-center justify-between sm:justify-start gap-space-md bg-surface-container-low rounded-xl py-space-xs px-space-sm">
                <div class="flex items-center gap-2 min-w-0">
                    <div class="w-9 h-9 rounded-full bg-primary text-on-primary flex items-center justify-center font-label-sm font-bold shrink-0">{{ $donor?->avatarGlyph() ?? 'দ' }}</div>
                    <div class="flex flex-col min-w-0">
                        <span class="font-label-sm text-label-sm font-semibold text-on-surface sm:truncate">{{ $donor?->name }}</span>
                        <span class="font-bilingual-hint text-[10px] text-secondary truncate">{{ $donor?->civic_tier }} giver • {{ $donor?->gifts_given_count }} gifts</span>
                    </div>
                </div>
                <span class="material-symbols-outlined text-primary text-[18px] shrink-0">sync_alt</span>
                <div class="flex items-center gap-2 min-w-0">
                    <div class="w-9 h-9 rounded-full bg-secondary text-on-secondary flex items-center justify-center font-label-sm font-bold shrink-0">{{ $recipient?->avatarGlyph() ?? 'গ' }}</div>
                    <div class="flex flex-col min-w-0">
                        <span class="font-label-sm text-label-sm font-semibold text-on-surface sm:truncate">{{ $recipient?->name }}</span>
                        <span class="font-bilingual-hint text-[10px] text-on-surface-variant truncate">Verified recipient</span>
                    </div>
                </div>
            </div>

            {{-- hub --}}
            <div class="lg:col-span-3 flex items-center lg:flex-col gap-2 lg:items-start p-space-sm rounded-xl bg-surface-container-lowest border border-outline-variant/30">
                <div class="flex items-center gap-1.5 min-w-0">
                    <span class="material-symbols-outlined text-primary text-[16px] shrink-0">storefront</span>
                    <span class="font-label-sm text-[11px] font-semibold text-on-surface truncate">Safe meet-up: {{ $spot === '—' ? 'spot not set' : 'Table '.$spot }}</span>
                </div>
                <span class="font-bilingual-hint text-[10px] text-on-surface-variant truncate">{{ $hubLabel }}@if($ward), {{ $ward->name_en }}@endif</span>
            </div>
        </div>
    </section>

    {{-- ============ 2. chat + schedule ============ --}}
    <div class="hidden lg:grid lg:grid-cols-12 gap-gutter items-start">

        {{-- ---------- chat panel (first on mobile, left on desktop) ---------- --}}
        <section class="order-1 lg:order-none lg:col-span-7 flex flex-col bg-surface-container-lowest rounded-2xl shadow-sm border border-outline-variant/30 overflow-hidden">

            <header class="flex items-start justify-between gap-2 p-space-sm sm:p-space-md border-b border-outline-variant/30">
                <div class="flex items-center gap-2 min-w-0">
                    <div class="w-9 h-9 rounded-lg bg-primary-fixed text-on-primary-fixed flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[18px]">forum</span>
                    </div>
                    <div class="flex flex-col min-w-0">
                        <h2 class="font-title-sm text-title-sm text-on-surface font-bold sm:truncate">Mutual coordination &amp; live chat</h2>
                        <span class="font-bilingual-hint text-[11px] text-on-surface-variant sm:truncate">A dignified civic space for both sides</span>
                    </div>
                </div>
                <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full bg-surface-container-low font-label-sm text-[10px] font-semibold text-on-surface-variant shrink-0">
                    <span class="material-symbols-outlined text-[13px]">lock</span>End-to-end
                </span>
            </header>

            @if($mediator)
                <div class="flex items-center justify-between gap-2 px-space-md py-2 bg-surface-container-low border-b border-outline-variant/30">
                    <div class="flex items-center gap-2 min-w-0">
                        <div class="w-7 h-7 rounded-full bg-primary text-on-primary flex items-center justify-center font-label-sm text-[10px] font-bold shrink-0">{{ $mediator->avatarGlyph() }}</div>
                        <div class="flex flex-col min-w-0">
                            <span class="font-label-sm text-[11px] font-semibold text-on-surface truncate">{{ $mediator->name }}</span>
                            <span class="font-bilingual-hint text-[10px] text-primary truncate">On-duty civic mediator</span>
                        </div>
                    </div>
                    <span class="flex items-center gap-1 font-label-sm text-[10px] text-primary font-semibold shrink-0">
                        <span class="w-1.5 h-1.5 rounded-full bg-primary"></span>on duty
                    </span>
                </div>
            @endif

            {{-- code of conduct --}}
            <div class="m-space-md p-space-sm rounded-xl bg-secondary-fixed/40 border border-secondary-fixed-dim/60 flex items-start gap-2">
                <span class="material-symbols-outlined text-[18px] text-secondary shrink-0">policy</span>
                <div class="flex flex-col gap-0.5 min-w-0">
                    <span class="font-label-sm text-[11px] font-bold text-on-secondary-fixed-variant">Civic code of conduct</span>
                    <span class="font-bilingual-hint text-[11px] leading-4 text-on-surface-variant">
                        Phone numbers, bKash/Nagad and any money talk are forbidden in this thread. The handover
                        completes at the public safe hub with OTP verification only.
                    </span>
                </div>
            </div>

            {{-- messages --}}
            <div class="px-space-md pb-space-md flex flex-col gap-space-md max-h-[560px] overflow-y-auto" id="exchange-thread">
                @if($messages->isEmpty())
                    <div class="self-center px-space-sm py-1 rounded-full bg-surface-container-low font-bilingual-hint text-[11px] text-on-surface-variant">
                        Slot agreed · {{ $slotStart?->format('g:i A') }} — {{ $slotEnd?->format('g:i A') }}
                    </div>
                @endif

                @foreach($messages as $message)
                    @php
                        $mine = $message->sender_id === $me->id;
                        $sender = $message->sender;
                        $isMediator = $mediator && $message->sender_id === $mediator->id;
                    @endphp

                    @if($isMediator)
                        <div class="flex items-start gap-2 max-w-[92%]">
                            <div class="w-7 h-7 rounded-full bg-primary-container text-on-primary flex items-center justify-center font-label-sm text-[10px] font-bold shrink-0">{{ $sender?->avatarGlyph() }}</div>
                            <div class="flex flex-col gap-1 min-w-0">
                                <div class="flex items-center gap-1.5 flex-wrap">
                                    <span class="font-label-sm text-[11px] font-bold text-on-surface truncate">{{ $sender?->name }}</span>
                                    <span class="px-1.5 py-0.5 rounded bg-primary-fixed text-on-primary-fixed font-label-sm text-[9px] font-semibold">Civic verifier</span>
                                    <span class="font-bilingual-hint text-[10px] text-outline">{{ $message->created_at->format('g:i A') }}</span>
                                </div>
                                <div class="rounded-2xl rounded-tl-sm bg-surface-container p-space-sm">
                                    <p class="font-body-sm text-body-sm text-on-surface">{{ $message->body }}</p>
                                </div>
                            </div>
                        </div>
                    @elseif($mine)
                        <div class="flex items-start gap-2 justify-end">
                            <div class="flex flex-col gap-1 items-end min-w-0 max-w-[92%]">
                                <div class="flex items-center gap-1.5 flex-wrap justify-end">
                                    <span class="font-bilingual-hint text-[10px] text-outline">{{ $message->created_at->format('g:i A') }}</span>
                                    <span class="px-1.5 py-0.5 rounded bg-secondary-fixed text-on-secondary-fixed-variant font-label-sm text-[9px] font-semibold">
                                        {{ $me->id === $handover->donor_id ? 'Donor' : 'Recipient' }}
                                    </span>
                                    <span class="font-label-sm text-[11px] font-bold text-on-surface truncate">{{ $sender?->name }} (you)</span>
                                </div>
                                <div class="rounded-2xl rounded-tr-sm bg-primary-container text-on-primary p-space-sm">
                                    <p class="font-body-sm text-body-sm">{{ $message->body }}</p>
                                </div>
                                <span class="flex items-center gap-1 font-bilingual-hint text-[10px] text-outline">
                                    Sent
                                    <span class="material-symbols-outlined text-[13px] text-primary">done_all</span>
                                </span>
                            </div>
                            <div class="w-7 h-7 rounded-full bg-secondary text-on-secondary flex items-center justify-center font-label-sm text-[10px] font-bold shrink-0">{{ $me->avatarGlyph() }}</div>
                        </div>
                    @else
                        <div class="flex items-start gap-2 max-w-[92%]">
                            <div class="w-7 h-7 rounded-full bg-secondary text-on-secondary flex items-center justify-center font-label-sm text-[10px] font-bold shrink-0">{{ $sender?->avatarGlyph() }}</div>
                            <div class="flex flex-col gap-1 min-w-0">
                                <div class="flex items-center gap-1.5 flex-wrap">
                                    <span class="font-label-sm text-[11px] font-bold text-on-surface truncate">{{ $sender?->name }}</span>
                                    <span class="font-bilingual-hint text-[10px] text-outline">{{ $message->created_at->format('g:i A') }}</span>
                                </div>
                                <div class="rounded-2xl rounded-tl-sm bg-surface-container p-space-sm">
                                    <p class="font-body-sm text-body-sm text-on-surface">{{ $message->body }}</p>
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>

            {{-- quick replies --}}
            <div class="px-space-md pb-space-sm">
                <div class="flex items-center gap-1.5 mb-1.5">
                    <span class="font-label-sm text-[11px] text-on-surface-variant">Quick replies:</span>
                    <span class="w-1 h-1 rounded-full bg-outline-variant"></span>
                    <span class="font-bilingual-hint text-[10px] text-outline">দ্রুত বার্তা</span>
                </div>
                <div class="flex items-center gap-1.5 overflow-x-auto no-scrollbar pb-1">
                    @foreach([
                        ['On my way', '🚶'],
                        ['Reached '.($spot === '—' ? 'the hub' : 'Table '.$spot), '📍'],
                        ['5 minutes late', '⏳'],
                        ['Need the mediator', '🙋'],
                    ] as [$text, $emoji])
                        @if($conversation)
                            <form method="POST" action="{{ route('handovers.exchange.quick', $handover) }}" class="shrink-0">
                                @csrf
                                <input type="hidden" name="body" value="{{ $emoji }} {{ $text }}"/>
                                <button type="submit"
                                        class="px-2.5 py-1 rounded-full bg-surface-container-low border border-outline-variant/50 font-label-sm text-[11px] text-on-surface hover:bg-surface-container transition-colors whitespace-nowrap">
                                    {{ $emoji }} {{ $text }}
                                </button>
                            </form>
                        @endif
                    @endforeach
                </div>
            </div>

            {{-- composer --}}
            <footer class="p-space-md border-t border-outline-variant/30 bg-surface-container-lowest">
                @if($conversation)
                    <form method="POST" action="{{ route('handovers.exchange.post', $handover) }}" class="flex items-center gap-2">
                        @csrf
                        <div class="flex-1 flex items-center gap-2 bg-surface-container-low rounded-xl px-space-sm">
                            <span class="material-symbols-outlined text-[18px] text-outline shrink-0">mic</span>
                            <input type="text" name="body" maxlength="1000" required
                                   placeholder="Write a respectful message (no money or numbers)…"
                                   class="w-full min-w-0 bg-transparent border-0 py-2.5 font-body-sm text-body-sm text-on-surface placeholder:text-outline focus:outline-none"/>
                        </div>
                        <button type="submit"
                                class="h-10 px-space-md rounded-xl bg-primary-container text-on-primary font-label-md text-label-md font-semibold flex items-center gap-1.5 shrink-0">
                            Send<span class="material-symbols-outlined text-[16px]">send</span>
                        </button>
                    </form>
                @else
                    <p class="font-bilingual-hint text-[11px] text-on-surface-variant">The coordination thread opens once both sides are matched.</p>
                @endif
            </footer>
        </section>

        {{-- ---------- schedule + pass (right on desktop, below chat on mobile) ---------- --}}
        <div class="order-2 lg:order-none lg:col-span-5 flex flex-col gap-space-md lg:sticky lg:top-24">

            {{-- schedule --}}
            <section class="bg-surface-container-lowest rounded-2xl p-space-md md:p-space-lg shadow-sm border border-outline-variant/30 flex flex-col gap-space-md">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2 min-w-0">
                        <span class="material-symbols-outlined text-primary text-[20px] shrink-0">event_available</span>
                        <h2 class="font-title-sm text-title-sm text-on-surface font-bold truncate">Handover slot &amp; venue</h2>
                    </div>
                    <span class="px-2 py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed font-label-sm text-[10px] font-bold shrink-0">Both agreed</span>
                </div>

                <div class="rounded-xl bg-surface-container-low p-space-sm flex items-center justify-between gap-space-sm">
                    <div class="flex flex-col min-w-0">
                        <span class="font-label-sm text-[11px] text-on-surface-variant">Scheduled slot</span>
                        <span class="font-title-sm text-title-sm text-on-surface font-bold">
                            {{ $slotStart?->format('g:i A') ?? '—' }} — {{ $slotEnd?->format('g:i A') ?? '—' }}
                        </span>
                        <span class="font-bilingual-hint text-[10px] text-on-surface-variant">{{ $slotStart?->format('j F, Y (l)') }}</span>
                    </div>
                    <div class="rounded-lg bg-primary text-on-primary px-2.5 py-1.5 flex flex-col items-center shrink-0">
                        <span class="flex items-center gap-1 font-label-sm text-[9px] font-semibold opacity-90">
                            <span class="material-symbols-outlined text-[11px]">schedule</span>Countdown
                        </span>
                        <span class="font-label-md text-label-md font-bold" id="countdown-label">{{ $countdown['label'] }}</span>
                    </div>
                </div>

                {{-- map --}}
                <div class="relative w-full h-36 rounded-xl overflow-hidden border border-outline-variant/30">
                    <img src="/images/8ffe1cded48e.jpg" alt="{{ $hubLabel }}" class="w-full h-full object-cover"/>
                    <div class="absolute inset-0 bg-gradient-to-t from-on-surface/70 via-transparent to-transparent"></div>
                    <div class="absolute top-2 right-2 px-2 py-0.5 rounded-full bg-surface-container-lowest/95 font-label-sm text-[10px] font-semibold text-on-surface">
                        {{ $item?->distance_km ? rtrim(rtrim(number_format((float) $item->distance_km, 1), '0'), '.').' km' : 'Nearby' }}
                    </div>
                    <div class="absolute bottom-2 left-2 right-2 flex items-center justify-between gap-2">
                        <div class="flex flex-col min-w-0">
                            <span class="font-label-sm text-[11px] font-bold text-on-primary flex items-center gap-1">
                                <span class="material-symbols-outlined text-[13px] shrink-0">location_on</span>
                                <span class="leading-4">{{ $hubLabel }} — {{ $spot === '—' ? 'spot not set' : 'Table '.$spot }}</span>
                            </span>
                            <span class="font-bilingual-hint text-[10px] text-on-primary/80 leading-3 line-clamp-2">{{ $hub?->address }}</span>
                        </div>
                        <a href="{{ route('hubs.map') }}"
                           class="shrink-0 px-2 py-1 rounded-md bg-primary text-on-primary font-label-sm text-[10px] font-semibold">Open map</a>
                    </div>
                </div>

                {{-- amenities --}}
                <div class="grid grid-cols-2 gap-2 font-label-sm text-[11px] text-on-surface">
                    @foreach(array_filter([
                        ['wb_sunny', 'Daylight check ('.($hub?->daylight_score ?? 98).'%)'],
                        $hub?->has_cctv ? ['videocam', 'CCTV coverage'] : null,
                        $hub?->has_rain_canopy ? ['umbrella', 'Rain canopy shade'] : null,
                        ['water_drop', 'Clean drinking water'],
                    ]) as [$icon, $label])
                        <div class="flex items-start gap-1.5 p-2 rounded-lg bg-surface-container-low min-w-0">
                            <span class="material-symbols-outlined text-[15px] text-primary shrink-0">{{ $icon }}</span>
                            <span class="leading-4">{{ $label }}</span>
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- OTP pass --}}
            <section class="bg-gradient-to-br from-surface-container-lowest to-surface-container-low rounded-2xl p-space-md md:p-space-lg shadow-sm border-2 border-primary/20 flex flex-col gap-space-md relative overflow-hidden">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex items-center gap-1.5 min-w-0">
                        <span class="material-symbols-outlined text-primary text-[18px] shrink-0">pin</span>
                        <h2 class="font-title-sm text-title-sm text-on-surface font-bold sm:truncate">Two-sided handover pass (OTP)</h2>
                    </div>
                    <a href="{{ route('handovers.scan', $handover) }}" title="Open the QR scanner"
                       class="p-1.5 rounded-lg bg-surface-container text-primary shrink-0">
                        <span class="material-symbols-outlined text-[18px]">qr_code_2</span>
                    </a>
                </div>

                <span class="font-bilingual-hint text-[11px] text-on-surface-variant -mt-2">Used to verify item receipt at the hub</span>

                <div class="rounded-xl bg-surface-container-lowest p-space-sm flex flex-col items-center gap-2">
                    <span class="font-label-sm text-[10px] uppercase tracking-wider text-on-surface-variant font-semibold">Your secure matching PIN</span>

                    @if($passDigits)
                        <div class="flex items-center gap-1.5">
                            @foreach($passDigits as $i => $digit)
                                @if($i === 3)<span class="text-outline font-title-md text-title-md">–</span>@endif
                                <span class="w-9 h-11 rounded-lg bg-surface-container flex items-center justify-center font-title-md text-title-md font-bold text-on-surface shadow-sm">{{ $digit }}</span>
                            @endforeach
                        </div>
                        <p class="font-bilingual-hint text-[10px] leading-4 text-center text-on-surface-variant px-2">
                            @if($isDonor)
                                Read these digits aloud to {{ $handover->recipient?->name }} in front of mediator
                                {{ $mediator?->name ?? 'the steward' }}{{ $spot === '—' ? '' : ' at Table '.$spot }} — the pass closes the gift.
                            @else
                                Show this PIN to {{ $donor?->name }} in front of mediator {{ $mediator?->name ?? 'the steward' }}
                                {{ $spot === '—' ? 'at the hub' : 'at Table '.$spot }} when you receive the item.
                            @endif
                        </p>
                    @else
                        <div class="flex items-center gap-1.5">
                            @foreach(range(1, 6) as $i)
                                @if($i === 4)<span class="text-outline font-title-md text-title-md">–</span>@endif
                                <span class="w-9 h-11 rounded-lg bg-surface-container flex items-center justify-center font-title-md text-title-md font-bold text-outline shadow-sm">•</span>
                            @endforeach
                        </div>
                        <p class="font-bilingual-hint text-[10px] leading-4 text-center text-on-surface-variant px-2">
                            Only the donor's pass prints the digits — ask them to read it aloud at the hub.
                        </p>
                    @endif
                </div>

                <div class="flex items-start gap-2 p-space-sm rounded-xl bg-primary-fixed/50">
                    <span class="material-symbols-outlined text-[16px] text-primary shrink-0">sentiment_satisfied</span>
                    <p class="font-bilingual-hint text-[11px] leading-4 text-on-surface-variant">
                        <strong class="text-on-surface">100% non-monetary, dignified exchange.</strong>
                        No cash, no tip and no donation may change hands. This is an unconditional gift between neighbours.
                    </p>
                </div>

                <div class="grid grid-cols-2 gap-space-sm">
                    <a href="{{ route('handovers.stage', [$handover, 3]) }}"
                       class="h-10 rounded-lg bg-surface-container-high text-on-surface font-label-sm text-[12px] font-semibold flex items-center justify-center gap-1.5">
                        <span class="material-symbols-outlined text-[16px]">edit_calendar</span>Reschedule
                    </a>
                    <a href="{{ route('hubs.map') }}"
                       class="h-10 rounded-lg bg-surface-container-high text-on-surface font-label-sm text-[12px] font-semibold flex items-center justify-center gap-1.5">
                        <span class="material-symbols-outlined text-[16px]">support_agent</span>Mediator desk
                    </a>
                </div>

                <div class="flex items-center justify-between gap-2 pt-1 border-t border-outline-variant/40">
                    <a href="{{ route('safety.index') }}" class="font-bilingual-hint text-[10px] text-on-surface-variant flex items-center gap-1">
                        <span class="material-symbols-outlined text-[12px]">cancel</span>Urgent cancellation rules
                    </a>
                    <a href="{{ route('honors.card.reverse') }}" class="font-bilingual-hint text-[10px] text-primary flex items-center gap-1">
                        <span class="material-symbols-outlined text-[12px]">gavel</span>Civic charter
                    </a>
                </div>
            </section>
        </div>
    </div>

    </div>{{-- /desktop composition --}}
</div>

{{-- QR sheet (design's QR modal, as a dialog) --}}
<dialog id="qr-sheet" class="rounded-2xl p-0 w-[min(340px,90vw)] backdrop:bg-on-surface/45">
    <div class="p-space-md flex flex-col gap-space-sm items-center relative">
        <button type="button" onclick="document.getElementById('qr-sheet').close()"
                class="absolute right-2 top-2 p-1 rounded-full text-on-surface-variant">
            <span class="material-symbols-outlined text-[20px]">close</span>
        </button>
        <div class="w-10 h-10 rounded-full bg-primary-fixed text-primary flex items-center justify-center">
            <span class="material-symbols-outlined text-[22px]">qr_code_scanner</span>
        </div>
        <h3 class="font-title-sm text-title-sm font-bold text-on-surface text-center">Handover QR code</h3>
        <p class="font-bilingual-hint text-[11px] text-center text-on-surface-variant">
            Let the mediator's device scan this at the {{ $hubLabel }} desk.
        </p>
        <div class="w-40 h-40 rounded-xl bg-surface-container flex items-center justify-center">
            <span class="material-symbols-outlined text-[96px] text-on-surface">qr_code_2</span>
        </div>
        <span class="font-mono font-title-md text-title-md font-bold text-primary">
            {{ $visiblePin ? $passId : '•••-•••' }}
        </span>
        <span class="font-label-sm text-[10px] text-on-surface-variant text-center">
            @if($visiblePin)
                Pass ID: {{ $wishId }}-VERIFIED
            @else
                Only the donor's device prints the scannable code — the mediator scans it at the hub.
            @endif
        </span>
    </div>
</dialog>
@endsection

@push('scripts')
<script>
(function () {
    // Keep the countdown honest in the browser, from the server's ISO slot.
    var at = @json($countdown['at']);
    var label = document.getElementById('countdown-label');
    if (!at || !label) return;

    var target = new Date(at).getTime();
    var tick = function () {
        var diff = target - Date.now();
        if (diff <= 0) { label.textContent = 'Slot passed'; return; }
        var mins = Math.floor(diff / 60000);
        var h = Math.floor(mins / 60);
        var m = mins % 60;
        label.textContent = (h > 0 ? h + ' hr ' : '') + (m > 0 ? m + ' min' : 'Any minute now');
    };
    tick();
    setInterval(tick, 30000);

    // Scroll the thread to the newest message.
    var thread = document.getElementById('exchange-thread');
    if (thread) thread.scrollTop = thread.scrollHeight;

    // ---- mobile shell: two views behind the segmented tabs (design #43) ----
    var stack = { chat: 'flex', pass: 'flex' };
    window.switchExchangeTab = function (tab) {
        var chat = document.getElementById('view-chat');
        var pass = document.getElementById('view-pass');
        if (!chat || !pass) return;

        chat.classList.toggle('hidden', tab !== 'chat');
        chat.classList.toggle('flex', tab === 'chat');
        pass.classList.toggle('hidden', tab !== 'pass');
        pass.classList.toggle('flex', tab === 'pass');

        var tabChat = document.getElementById('tab-chat');
        var tabPass = document.getElementById('tab-pass');
        var on = 'flex items-center justify-center gap-1.5 py-1.5 rounded-lg bg-surface-container-lowest text-on-surface font-label-lg text-[13px] font-semibold shadow-sm transition-all relative';
        var off = 'flex items-center justify-center gap-1.5 py-1.5 rounded-lg text-on-surface-variant font-label-lg text-[13px] font-semibold transition-all relative';

        if (tabChat && tabPass) {
            tabChat.className = tab === 'chat' ? on.replace(' relative', '') : off.replace(' relative', '');
            tabPass.className = tab === 'pass' ? on : off;
        }

        // The POST carries the tab so the dock comes back where the sender was.
        var tabField = document.querySelector('input[name=tab]');
        if (tabField) tabField.value = tab;

        window.scrollTo({ top: 0, behavior: 'smooth' });
    };

    window.showPassTab = function () { window.switchExchangeTab('pass'); };

    // Quick chips fill the composer instead of firing blind (design's insertQuickReply).
    window.quickReply = function (text) {
        var input = document.getElementById('chat-input');
        if (!input) return;
        if (window.switchExchangeTab) window.switchExchangeTab('chat');
        input.value = text.trim();
        input.focus();
    };

    window.toast = function (message) {
        var box = document.getElementById('dock-toast');
        var text = document.getElementById('dock-toast-text');
        if (!box || !text) return;
        text.textContent = message;
        box.classList.remove('opacity-0');
        box.classList.add('opacity-100');
        clearTimeout(window.__dockToast);
        window.__dockToast = setTimeout(function () {
            box.classList.add('opacity-0');
            box.classList.remove('opacity-100');
        }, 2400);
    };

    // The mobile shell opens on the tab the last POST came from.
    if (@json($tab) === 'pass') window.switchExchangeTab('pass');
})();
</script>
@endpush
