{{--
    Design #43 · "Mediated Chat & Pass" — the phone shell of the claim-accepted
    exchange (uploads/code-3.html, archived as mediated_chat_pass_mobile_hiba).

    Shown below 1024px only; the desktop screen keeps its two-column layout.
    Structure, in the design's order: slim app bar → sticky item/hub card +
    segmented tabs → quick-reply chips + composer dock (fixed, bottom) →
    [chat tab] countdown banner → conduct pill → thread
    [pass tab]  OTP card → hub card with CCTV note → pledge → actions
    plus the QR sheet, and a toast for the three JS-only affordances.
--}}
@php
    $thread = $messages;
    $donorName = $handover->donor?->name;
    $recipientName = $handover->recipient?->name;
    $roleTag = fn ($m) => $m->sender_id === $handover->donor_id ? 'Donor'
        : ($m->sender_id === $handover->mediator_id ? 'Mediator' : 'Recipient');
@endphp

<div class="lg:hidden fixed inset-x-0 top-20 bottom-0 z-30 flex flex-col bg-surface">

    {{-- ================= app bar ================= --}}
    <header class="shrink-0 bg-surface/95 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)] border-b border-outline-variant/20">
        <div class="h-14 px-gutter-mobile flex items-center gap-1.5">
            <a href="{{ route('messages.index') }}" aria-label="Go back"
               class="w-9 h-9 -ml-1.5 flex items-center justify-center rounded-full text-on-surface shrink-0">
                <span class="material-symbols-outlined text-[22px]">arrow_back</span>
            </a>
            <div class="flex flex-col min-w-0">
                <div class="flex items-center gap-1.5 min-w-0">
                    <h1 class="font-title-sm text-[15px] font-semibold text-on-surface truncate">Mediated Chat &amp; Pass</h1>
                    <span class="max-[359px]:hidden inline-flex items-center gap-0.5 px-1.5 py-0.5 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-sm text-[10px] font-semibold shrink-0">
                        <span class="material-symbols-outlined text-[12px]">verified_user</span>Mediated
                    </span>
                </div>
                <div class="flex items-center gap-1 font-label-sm text-[9.5px] leading-none text-on-surface-variant min-w-0">
                    <span class="w-1.5 h-1.5 rounded-full bg-primary-container shrink-0"></span>
                    <span class="truncate">Active Volunteer Mediation</span>
                    <span class="flex items-center gap-0.5 text-primary shrink-0">
                        <span class="material-symbols-outlined" style="font-size:11px;line-height:1">lock</span>
                        <span class="whitespace-nowrap">OTP Encrypted</span>
                    </span>
                </div>
            </div>
            <div class="ml-auto w-8 h-8 rounded-full bg-secondary text-on-secondary flex items-center justify-center font-label-sm text-[10px] font-bold shrink-0">
                {{ $me->avatarGlyph() }}
            </div>
        </div>
    </header>

    {{-- ================= sticky context + tabs ================= --}}
    <div class="shrink-0 bg-surface/95 px-gutter-mobile pt-space-xs pb-space-sm shadow-[0_4px_12px_rgba(15,23,42,0.03)]">
        <div class="w-full bg-surface-container-lowest rounded-xl p-space-sm flex items-center justify-between gap-2 shadow-sm border border-outline-variant/25">
            <div class="flex items-center gap-2 min-w-0">
                <div class="relative w-12 h-12 rounded-lg overflow-hidden shrink-0 bg-surface-container">
                    <img alt="" src="{{ $listing?->primaryPhoto() }}" alt="{{ $listing?->title }}" class="w-full h-full object-cover"/>
                    <span class="absolute bottom-0 right-0 px-1 rounded-tl bg-primary-container font-label-sm text-[9px] font-bold text-on-primary">
                        {{ str_replace('#WSH-00', '#', $wishId) }}
                    </span>
                </div>
                <div class="flex flex-col min-w-0">
                    <div class="flex items-center gap-1.5">
                        <h2 class="font-title-sm text-[14px] font-semibold text-on-surface max-[359px]:line-clamp-2 min-[360px]:truncate">{{ $listing?->title }}</h2>
                        <span class="max-[359px]:hidden px-1.5 py-0.5 rounded bg-primary/10 text-primary font-label-sm text-[9px] font-semibold shrink-0">
                            {{ $donor?->civic_tier ?? 'Verified' }} donor
                        </span>
                    </div>
                    <span class="flex items-center gap-1 text-on-surface-variant font-bilingual-hint text-[11px]">
                        <span class="material-symbols-outlined text-[13px] text-secondary shrink-0">location_on</span>
                        <span class="truncate">{{ $hubLabel }} (Table {{ $spot }})</span>
                    </span>
                </div>
            </div>
            <button type="button" onclick="showPassTab()"
                    class="h-8 px-2 bg-surface-container-low text-primary rounded-lg flex items-center gap-1 shrink-0 font-label-sm text-[11px] font-semibold">
                <span class="material-symbols-outlined text-[15px]">qr_code_2</span>Pass code
            </button>
        </div>

        <div class="grid grid-cols-2 gap-space-xs mt-space-xs p-1 bg-surface-container rounded-xl">
            <button type="button" id="tab-chat" onclick="switchExchangeTab('chat')"
                    class="flex items-center justify-center gap-1.5 py-1.5 rounded-lg font-label-lg text-[13px] font-semibold transition-all">
                <span class="material-symbols-outlined text-[17px]">chat_bubble</span>Live chat
            </button>
            <button type="button" id="tab-pass" onclick="switchExchangeTab('pass')"
                    class="relative flex items-center justify-center gap-1.5 py-1.5 rounded-lg font-label-lg text-[13px] font-semibold transition-all">
                <span class="material-symbols-outlined text-[17px]">confirmation_number</span>Handover pass
                <span class="absolute top-1.5 right-3 flex h-2 w-2">
                    <span class="absolute inline-flex h-full w-full rounded-full bg-secondary-container opacity-75 animate-ping"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-secondary"></span>
                </span>
            </button>
        </div>
    </div>

    {{-- ================= CHAT ================= --}}
    <div id="view-chat" class="flex-1 min-h-0 overflow-y-auto flex-col px-gutter-mobile pt-space-xs pb-space-md">
        {{-- countdown micro banner --}}
        <button type="button" onclick="showPassTab()"
                class="w-full text-left mb-space-sm p-space-sm bg-gradient-to-r from-surface-container-low via-surface-container-lowest to-surface-container-low rounded-xl flex items-center justify-between gap-2 shadow-sm">
            <div class="flex items-center gap-2.5 min-w-0">
                <span class="w-8 h-8 rounded-full bg-secondary/15 text-secondary flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[17px]">timer</span>
                </span>
                <div class="flex flex-col min-w-0">
                    <span class="font-label-sm text-[11px] font-semibold text-secondary whitespace-nowrap">
                        {{ $slotStart?->format('g:i A') }} — {{ $slotEnd?->format('g:i A') }}
                    </span>
                    <span class="font-bilingual-hint text-[11px] leading-4 text-on-surface-variant">
                        Countdown: <span id="countdown-label">{{ $countdown['label'] }}</span> to go
                    </span>
                </div>
            </div>
            <span class="flex items-center gap-1 font-label-sm text-[11px] bg-surface-container-high px-2 py-1 rounded-lg text-on-surface shrink-0">
                <span class="font-mono tracking-wider text-primary font-bold">{{ $isDonor || $handover->status === 'verified' ? $passId : '•••-•••' }}</span>
                <span class="material-symbols-outlined text-[13px]">arrow_forward</span>
            </span>
        </button>

        {{-- conduct pill --}}
        <div class="w-full py-1.5 px-3 mb-space-md bg-surface-container-lowest rounded-full flex items-center justify-center gap-1.5 shadow-sm border border-outline-variant/25 text-center">
            <span class="material-symbols-outlined text-[14px] text-secondary shrink-0">verified</span>
            <p class="font-label-sm text-[11px] text-on-surface-variant leading-4">
                Dignity first: phone numbers and cash talk are forbidden.
            </p>
        </div>

        {{-- system pill --}}
        <div class="flex items-center justify-center my-space-xs">
            <span class="px-3 py-1 bg-surface-container-high text-on-surface-variant font-label-sm text-[10px] rounded-full shadow-sm text-center">
                {{ $conversation?->status_label ?? 'Match complete & wish accepted' }} · {{ $slotStart?->format('g:i A') }}
            </span>
        </div>

        {{-- thread --}}
        <div class="flex flex-col">
            @forelse($thread as $message)
                @php
                    $sender = $message->sender;
                    $mineMsg = $message->sender_id === $me->id;
                    $fromMediator = $message->sender_id === $handover->mediator_id;
                @endphp

                @if($fromMediator)
                    <div class="my-space-sm mx-auto w-full max-w-[96%]">
                        <div class="rounded-2xl p-space-md bg-secondary-fixed/30 shadow-sm">
                            <div class="flex items-start justify-between gap-2 mb-1.5">
                                <div class="flex items-center gap-2 min-w-0">
                                    <span class="w-7 h-7 rounded-full bg-secondary-container text-on-secondary-fixed flex items-center justify-center shrink-0">
                                        <span class="material-symbols-outlined text-[15px]">shield_person</span>
                                    </span>
                                    <div class="min-w-0">
                                        <span class="font-title-sm text-[13px] font-semibold text-on-surface truncate">{{ $sender?->name }}</span>
                                        <span class="font-label-sm text-[10px] text-on-secondary-fixed-variant font-medium">
                                            · On-duty civic mediator
                                        </span>
                                    </div>
                                </div>
                                <span class="font-label-sm text-[10px] text-on-surface-variant shrink-0">{{ $message->created_at->format('g:i A') }}</span>
                            </div>
                            <p class="font-body-sm text-[13px] text-on-surface leading-5 pl-9">{{ $message->body }}</p>
                            <div class="mt-2 pl-9 flex items-center gap-1.5 text-on-surface-variant font-label-sm text-[10px]">
                                <span class="flex items-center gap-1 text-primary whitespace-nowrap shrink-0">
                                    <span class="material-symbols-outlined text-[13px]">videocam</span>CCTV area
                                </span>
                                <span class="max-[400px]:hidden shrink-0">•</span>
                                <span class="truncate">{{ $hubLabel }}</span>
                            </div>
                        </div>
                    </div>
                @elseif($mineMsg)
                    <div class="flex flex-col items-end gap-1 my-space-sm max-w-[90%] ml-auto">
                        <div class="flex items-center gap-2">
                            <span class="font-label-sm text-[10px] text-on-surface-variant">{{ $message->created_at->format('g:i A') }}</span>
                            <span class="font-title-sm text-[13px] font-semibold text-on-surface">You</span>
                        </div>
                        <div class="bg-primary text-on-primary p-space-md rounded-2xl rounded-tr-sm shadow-sm">
                            <p class="font-body-sm text-[14px] leading-relaxed">{{ $message->body }}</p>
                        </div>
                        <div class="flex items-center gap-1 text-primary font-label-sm text-[10px]">
                            <span class="material-symbols-outlined text-[14px]">done_all</span>
                            <span>Delivered &amp; read</span>
                        </div>
                    </div>
                @else
                    <div class="flex items-start gap-2.5 my-space-sm max-w-[92%]">
                        <span class="w-9 h-9 rounded-full bg-primary-container text-on-primary flex items-center justify-center shrink-0 shadow-sm">
                            <span class="material-symbols-outlined text-[19px]">volunteer_activism</span>
                        </span>
                        <div class="flex flex-col gap-1 min-w-0">
                            <div class="flex items-center gap-1.5 flex-wrap">
                                <span class="font-title-sm text-[13px] font-semibold text-on-surface truncate">{{ $sender?->name }}</span>
                                <span class="bg-primary-fixed text-on-primary-fixed font-label-sm text-[9px] font-semibold px-1.5 py-0.5 rounded-full">{{ $roleTag($message) }}</span>
                                <span class="font-label-sm text-[10px] text-on-surface-variant">{{ $message->created_at->format('g:i A') }}</span>
                            </div>
                            <div class="bg-surface-container-lowest p-space-md rounded-2xl rounded-tl-sm text-on-surface shadow-sm">
                                <p class="font-body-sm text-[14px] leading-relaxed">{{ $message->body }}</p>
                            </div>
                        </div>
                    </div>
                @endif
            @empty
                <div class="flex items-center justify-center my-space-sm">
                    <span class="px-3 py-1 bg-surface-container-high text-on-surface-variant font-label-sm text-[10px] rounded-full">
                        The thread opens with the mediator's introduction.
                    </span>
                </div>
            @endforelse
        </div>
    </div>

    {{-- ================= PASS ================= --}}
    <div id="view-pass" class="hidden flex-1 min-h-0 overflow-y-auto flex-col px-gutter-mobile pt-space-xs pb-space-md">
        <div class="w-full bg-surface-container-lowest rounded-2xl p-space-md shadow-sm border border-outline-variant/30 flex flex-col items-center text-center">
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-primary/10 text-primary font-label-sm text-[10px] font-semibold mb-space-sm">
                <span class="material-symbols-outlined text-[14px]">verified_user</span>Handover verification code
            </span>
            <p class="font-bilingual-hint text-[11px] text-on-surface-variant mb-space-sm">
                Show this 6-digit OTP to the donor and the mediator at the handover.
            </p>

            @if($passDigits)
                <div class="flex items-center justify-center gap-1.5 my-space-xs">
                    @foreach($passDigits as $i => $digit)
                        @if($i === 3)<span class="text-on-surface-variant font-bold text-base">–</span>@endif
                        <span class="w-10 h-14 rounded-xl bg-surface-container-low flex items-center justify-center font-title-md text-[19px] font-bold text-primary shadow-sm">{{ $digit }}</span>
                    @endforeach
                </div>
            @else
                <div class="flex items-center justify-center gap-1.5 my-space-xs">
                    @foreach(range(1, 6) as $i)
                        @if($i === 4)<span class="text-on-surface-variant font-bold text-base">–</span>@endif
                        <span class="w-10 h-14 rounded-xl bg-surface-container-low flex items-center justify-center font-title-md text-[19px] font-bold text-outline shadow-sm">•</span>
                    @endforeach
                </div>
                <p class="font-label-sm text-[10px] text-on-surface-variant">Only the donor's device prints the digits.</p>
            @endif

            <div class="flex items-center gap-2 mt-space-md text-on-surface-variant font-label-sm text-[11px] text-center">
                <span class="material-symbols-outlined text-[17px] text-secondary shrink-0">schedule</span>
                <span>
                    Handover window: {{ $slotStart?->format('g:i A') }} — {{ $slotEnd?->format('g:i A') }}
                    (<span class="countdown-label">{{ $countdown['label'] }}</span> to go)
                </span>
            </div>

            <button type="button" onclick="document.getElementById('qr-sheet').showModal()"
                    class="w-full mt-space-md py-2.5 px-3 bg-surface-container-low text-on-surface rounded-xl flex items-center justify-center gap-2 font-title-sm text-[13px] font-semibold">
                <span class="material-symbols-outlined text-[19px] text-primary">qr_code_scanner</span>
                Show the digital QR code
            </button>
        </div>

        <div class="w-full mt-space-md bg-surface-container-lowest rounded-2xl p-space-md shadow-sm border border-outline-variant/30">
            <div class="flex items-start justify-between gap-2 mb-space-xs">
                <div class="flex items-center gap-2 min-w-0">
                    <span class="w-8 h-8 rounded-full bg-secondary-fixed text-on-secondary-fixed flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[17px]">location_on</span>
                    </span>
                    <div class="min-w-0">
                        <h3 class="font-title-sm text-[13px] font-semibold text-on-surface truncate">{{ $hubLabel }}</h3>
                        <span class="font-label-sm text-[10px] text-on-surface-variant">
                            {{ $hub?->address ?? 'Public civic zone' }}
                            <span class="whitespace-nowrap">• Table {{ $spot }}</span>
                        </span>
                    </div>
                </div>
                <span class="bg-primary-fixed text-on-primary-fixed px-2 py-0.5 rounded-full font-label-sm text-[10px] font-semibold shrink-0">
                    {{-- Same rule as everywhere else in E: a distance only when one was measured. --}}
                    @php $measured = \App\Support\Distance::labelFor($listing); @endphp
                    {{ $measured ?: ($listing?->area ?: 'Nearby') }}
                </span>
            </div>

            <div class="relative w-full h-32 rounded-xl overflow-hidden my-space-xs bg-surface-container">
                <img src="/images/8ffe1cded48e.jpg" alt="{{ $hubLabel }}" class="w-full h-full object-cover"/>
                <div class="absolute inset-0 bg-gradient-to-t from-inverse-surface/65 via-transparent to-transparent"></div>
                <span class="absolute bottom-2 left-2 right-2 flex items-start gap-1.5 bg-surface-container-lowest/92 px-2 py-1 rounded-md text-on-surface font-bilingual-hint text-[10px]">
                    <span class="material-symbols-outlined text-[13px] text-primary shrink-0">videocam</span>
                    <span>
                        CCTV coverage {{ $hub?->daylight_score ?? 98 }}% • open civic zone at all hours
                    </span>
                </span>
            </div>

            <div class="p-2.5 bg-surface-container-low rounded-xl flex items-start gap-2 text-on-surface-variant font-bilingual-hint text-[11px]">
                <span class="material-symbols-outlined text-[17px] text-primary shrink-0">volunteer_activism</span>
                <span>
                    100% unconditional gift and mutual aid. Cash, a delivery fee or a tip — given or taken —
                    is against the civic charter.
                </span>
            </div>

            <div class="grid grid-cols-2 gap-space-xs mt-space-md">
                <a href="{{ route('handovers.stage', [$handover, 3]) }}"
                   class="py-2.5 px-2 bg-surface-container text-on-surface rounded-xl flex items-center justify-center gap-1 font-label-md text-[11px] font-semibold">
                    <span class="material-symbols-outlined text-[15px]">edit_calendar</span>Reschedule
                </a>
                <a href="{{ route('hubs.map') }}"
                   class="py-2.5 px-2 bg-primary text-on-primary rounded-xl flex items-center justify-center gap-1 font-label-md text-[11px] font-semibold shadow-sm">
                    <span class="material-symbols-outlined text-[15px]">support_agent</span>Mediator desk
                </a>
            </div>
        </div>
    </div>

    {{-- ================= fixed dock: chips + composer ================= --}}
    <div class="shrink-0 w-full bg-surface/95 backdrop-blur-xl shadow-[0_-4px_16px_rgba(0,0,0,0.06)] pb-[env(safe-area-inset-bottom,0px)]">
        <div class="w-full px-gutter-mobile pt-2 pb-1 overflow-x-auto no-scrollbar flex items-center gap-2">
            @foreach([
                ['🚶 ', 'On my way'],
                ['📍 ', 'Reached Table '.$spot],
                ['⏳ ', '5 minutes late'],
            ] as [$emoji, $text])
                <button type="button" onclick="quickReply('{{ $emoji.$text }}')"
                        class="px-3 py-1.5 bg-surface-container-lowest text-on-surface font-label-sm text-[11px] rounded-full whitespace-nowrap shadow-sm border border-outline-variant/25">
                    {{ $emoji }}{{ $text }}
                </button>
            @endforeach
            <button type="button" onclick="quickReply('🙋 Mediator desk, a little help please')"
                    class="px-3 py-1.5 bg-secondary-fixed text-on-secondary-fixed font-label-sm text-[11px] rounded-full whitespace-nowrap shadow-sm">
                🙋 Mediator help
            </button>
        </div>

        @if($conversation)
            <form method="POST" action="{{ route('handovers.exchange.post', $handover) }}"
                  class="px-gutter-mobile py-2 flex items-center gap-2">
                @csrf
                <input type="hidden" name="tab" value="{{ $tab }}"/>
                <button type="button" onclick="toast('Voice notes arrive with the next media release.')"
                        class="w-10 h-10 rounded-full bg-surface-container text-on-surface flex items-center justify-center shrink-0"
                        title="Voice note">
                    <span class="material-symbols-outlined text-[19px]">mic</span>
                </button>
                <div class="relative flex-1 min-w-0">
                    <input type="text" name="body" id="chat-input" maxlength="1000" required
                           placeholder="Write a respectful message…"
                           class="w-full h-10 pl-3.5 pr-9 bg-surface-container-lowest text-on-surface placeholder:text-outline font-body-md text-[13px] rounded-full shadow-sm border border-outline-variant/25 focus:outline-none focus:ring-2 focus:ring-primary/25"/>
                    <button type="button" onclick="toast('For safety, only real-time photos of the package are accepted.')"
                            class="absolute right-2.5 top-1/2 -translate-y-1/2 text-outline-variant">
                        <span class="material-symbols-outlined text-[19px]">add_photo_alternate</span>
                    </button>
                </div>
                <button type="submit"
                        class="w-10 h-10 rounded-full bg-primary text-on-primary flex items-center justify-center shrink-0 shadow-sm"
                        id="send-btn">
                    <span class="material-symbols-outlined text-[19px]">send</span>
                </button>
            </form>
        @else
            <p class="px-gutter-mobile py-3 font-bilingual-hint text-[11px] text-on-surface-variant">
                The coordination thread opens once both sides are matched.
            </p>
        @endif
    </div>

    {{-- toast (design's JS-only confirmations) --}}
    <div id="dock-toast"
         class="fixed top-32 left-1/2 -translate-x-1/2 z-50 bg-inverse-surface text-inverse-on-surface px-4 py-2 rounded-full font-label-md text-[11px] shadow-lg opacity-0 pointer-events-none transition-all duration-300 flex items-center gap-1.5">
        <span class="material-symbols-outlined text-[15px] text-inverse-primary">check_circle</span>
        <span id="dock-toast-text"></span>
    </div>
</div>
