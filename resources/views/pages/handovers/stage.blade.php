@extends('layouts.app')

@section('title', 'Stage '.$stage.' · Handover Journey · Hiba')

@section('content')
@php
    $item = $handover->listing;
    $donor = $handover->donor;
    $recipient = $handover->recipient;
    $mediator = $handover->mediator;
    $hubName = $hub?->name_bn ?? 'কমিউনিটি হাব';
    $hubEn = $hub?->name_en ?? 'Community hub';
    $ward = $hub?->ward?->name_bn ?? 'ধানমন্ডি ১৫';
    $pinDigits = $isDonor ? str_split($code) : null;
    $spotPhoto = '/images/8ffe1cded48e.jpg';
    $meter = $handover->status === 'verified' ? '100%' : '57%';
@endphp

<div class="flex flex-col w-full max-w-[480px] mx-auto pb-safe">

    {{-- Drawer header --}}
    <div class="px-gutter-mobile pt-space-md">
        <div class="flex items-center gap-space-sm">
            <a href="{{ route('handovers.journey', $handover) }}"
               class="min-w-[44px] min-h-[44px] flex items-center justify-center rounded-full bg-surface-container-lowest text-on-surface-variant shadow-sm shrink-0"
               aria-label="Close stage inspector">
                <span class="material-symbols-outlined text-[22px]">close</span>
            </a>
            <div class="flex flex-col min-w-0">
                <h1 class="font-title-md text-title-md text-on-surface font-bold truncate">Stage Inspector</h1>
                <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant truncate">হীবা পর্যবেক্ষণ ও ট্র্যাকিং</span>
            </div>
            <span class="ml-auto px-2 py-0.5 rounded-full bg-surface-container text-on-surface-variant font-label-sm text-[11px] font-semibold shrink-0">
                {{ $stage }} / 7
            </span>
        </div>
    </div>

    {{-- Stepper --}}
    <div class="px-gutter-mobile pt-space-md">
        @if($stage === 6)
            <div class="flex flex-wrap gap-1.5">
                @foreach([1 => '60s Form', 3 => 'Safe Hub', 4 => '6-Digit Pass', 6 => 'Dual Verify', 7 => 'Gratitude Note'] as $n => $label)
                    <a href="{{ route('handovers.stage', [$handover, $n]) }}"
                       class="px-2.5 py-1 rounded-full font-label-sm text-[11px] font-semibold flex items-center gap-1 {{ $n === $stage ? 'bg-primary text-on-primary shadow-sm' : 'bg-surface-container-lowest text-on-surface-variant' }}">
                        @if($n === 6)<span class="material-symbols-outlined text-[13px]">star</span>@endif
                        <span>Stage {{ $n }}: {{ $label }}</span>
                    </a>
                @endforeach
            </div>
        @else
            <div class="bg-surface-container-lowest rounded-xl shadow-sm divide-y divide-outline-variant/40 overflow-hidden">
                @foreach([1 => 'Stage 1: 60s Form', 2 => 'Stage 2: Claim Link', 3 => 'Stage 3: Safe Hub', 4 => 'Stage 4: 6-Digit Pass', 6 => 'Stage 6: Dual Verify', 7 => 'Stage 7: Gratitude'] as $n => $label)
                    @php $active = $n === $stage; @endphp
                    <a href="{{ route('handovers.stage', [$handover, $n]) }}"
                       class="flex items-center gap-2 px-space-md py-2.5 {{ $active ? 'bg-primary-fixed/40' : '' }}">
                        <span class="w-6 h-6 rounded-full flex items-center justify-center shrink-0 font-label-sm text-[11px] font-bold {{ $active ? 'bg-primary text-on-primary' : 'bg-surface-container text-on-surface-variant' }}">{{ $n }}</span>
                        <span class="font-label-md text-label-md {{ $active ? 'text-primary font-bold' : 'text-on-surface' }} truncate flex-1">
                            {{ $label }}{{ $active ? ' (সক্রিয় ধাপ)' : '' }}
                        </span>
                        <span class="material-symbols-outlined text-[18px] text-outline shrink-0">{{ $active ? 'star' : 'chevron_right' }}</span>
                    </a>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Title card --}}
    <div class="px-gutter-mobile pt-space-md">
        <div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex flex-col gap-space-xs relative overflow-hidden">
            <div class="absolute -right-10 -top-10 w-28 h-28 bg-primary-fixed/25 rounded-full blur-2xl pointer-events-none"></div>
            <span class="font-label-sm text-[11px] tracking-wider font-bold text-primary relative z-10">
                STAGE {{ $stage }} OF 7 • {{ $stages[$stage]['bn'] }}
            </span>
            <h2 class="font-headline-sm text-headline-sm text-on-surface font-bold relative z-10">{{ $stages[$stage]['title'] }}</h2>
            <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant relative z-10">{{ $stages[$stage]['sub'] ?? $stages[$stage]['bn'] }}</p>
        </div>
    </div>

    @if($stage === 2)
        {{-- ================= STAGE 2: WhatsApp claim ================= --}}
        <div class="px-gutter-mobile pt-space-md flex flex-col gap-space-md">

            <div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex flex-col gap-space-sm">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2 min-w-0">
                        <div class="w-8 h-8 rounded-full bg-[#25D366]/20 flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[18px] text-[#128C7E]">chat</span>
                        </div>
                        <div class="flex flex-col min-w-0">
                            <span class="font-label-md text-label-md text-on-surface font-semibold truncate">Direct WhatsApp</span>
                            <span class="font-bilingual-hint text-[11px] text-on-surface-variant truncate">Channel • hiba.org/g/{{ $item?->slug }}</span>
                        </div>
                    </div>
                    <span class="px-2 py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed-variant font-label-sm text-[11px] font-semibold shrink-0 flex items-center gap-1">
                        <span class="material-symbols-outlined text-[13px]">lock</span>0 Phone Exposed
                    </span>
                </div>

                {{-- WhatsApp preview bubble --}}
                <div class="rounded-lg bg-[#DCF8C6]/40 border border-[#25D366]/30 p-space-sm flex flex-col gap-2">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-full bg-primary text-on-primary flex items-center justify-center font-label-sm text-[11px] font-bold shrink-0">{{ $donor?->avatarGlyph() ?? 'দ' }}</div>
                        <div class="flex flex-col min-w-0">
                            <span class="font-label-sm text-[11px] font-bold text-on-surface truncate">{{ $donor?->name ?? '—' }}</span>
                            <span class="font-bilingual-hint text-[10px] text-on-surface-variant">Dhanmondi Safe Proxy • Today {{ optional($handover->created_at)->format('g:i A') }}</span>
                        </div>
                    </div>
                    <p class="font-body-sm text-body-sm text-on-surface">
                        আসসালামু আলাইকুম! {{ $ward }}-এ আমাদের <span class="font-semibold">{{ $item?->title }}</span> হীবা অ্যাপে উপহার হিসেবে দিয়েছি।
                        আপনি কোনো ফোন নম্বর প্রকাশ ছাড়াই নিচের গোপন লিঙ্কে গিয়ে গ্রহণ করতে পারেন। সম্পূর্ণ নিখরচায়
                        {{ $hubEn }}-এ হস্তান্তর করা হবে।
                    </p>
                    <div class="rounded-md bg-surface-container-lowest p-2 flex items-center gap-2">
                        <span class="material-symbols-outlined text-[16px] text-primary shrink-0">redeem</span>
                        <div class="flex flex-col min-w-0">
                            <span class="font-label-sm text-[11px] font-bold text-on-surface truncate">100% Free Gift • {{ $ward }}</span>
                            <span class="font-bilingual-hint text-[10px] text-primary truncate">hiba.org/g/{{ $item?->slug }}</span>
                        </div>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <a href="{{ $item ? route('claims.show', $item) : '#' }}"
                           class="px-3 py-1.5 rounded-md bg-primary text-on-primary font-label-sm text-[11px] font-semibold flex items-center gap-1">
                            <span class="material-symbols-outlined text-[14px]">lock</span>Claim This Gift
                        </a>
                        <span class="font-bilingual-hint text-[10px] text-on-surface-variant flex items-center gap-1">
                            <span class="material-symbols-outlined text-[13px] text-primary">done_all</span>
                        </span>
                    </div>
                </div>

                {{-- Current status --}}
                <div class="rounded-lg bg-surface-container-low p-space-sm flex items-center justify-between gap-2">
                    <div class="flex flex-col min-w-0">
                        <span class="font-label-sm text-[11px] text-on-surface-variant">Current Status</span>
                        <span class="font-label-md text-label-md text-on-surface font-semibold truncate">
                            {{ $claimed ? 'Claim secured — proxy reservation locked' : 'Available for Direct Mutual Claim' }}
                        </span>
                    </div>
                    <span class="material-symbols-outlined text-[20px] {{ $claimed ? 'text-primary' : 'text-outline' }} shrink-0">
                        {{ $claimed ? 'check_circle' : 'schedule' }}
                    </span>
                </div>

                <div class="flex items-center gap-2 px-1">
                    <span class="material-symbols-outlined text-[16px] text-primary shrink-0">location_on</span>
                    <div class="flex flex-col min-w-0">
                        <span class="font-label-sm text-[11px] font-semibold text-on-surface truncate">{{ $hubEn }} (Table {{ $spot }})</span>
                        <span class="font-bilingual-hint text-[10px] text-on-surface-variant truncate">নিরাপদ প্রকাশ্য হাব • {{ $ward }}</span>
                    </div>
                </div>
            </div>

            {{-- Four dignity pillars --}}
            <div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex flex-col gap-space-sm">
                <span class="font-label-sm text-[11px] tracking-wider font-bold text-on-surface-variant">CIVIC PHILOSOPHY</span>
                <h3 class="font-title-sm text-title-sm text-on-surface font-bold -mt-1">৪টি মর্যাদা ও গোপনীয়তা স্তম্ভ</h3>
                <div class="flex flex-col gap-space-sm">
                    @foreach([
                        ['sentiment_satisfied', '1. No Poverty Declaration (দারিদ্র্য প্রমাণের অপমান নেই)', 'Eliminates humiliating income screening or sorrow stories. Gifts are shared peer-to-peer with pure neighborhood reciprocity and unconditional dignity.'],
                        ['phonelink_erase', '2. Zero Phone Exposure (ব্যক্তিগত ফোন নম্বর গোপন)', 'Recipient never reveals their personal WhatsApp or mobile number to the donor or community. All coordination happens via private encrypted bridge.'],
                        ['touch_app', '3. Direct One-Tap Claim (এক ক্লিকে উপহার বুকিং)', 'The first neighbor who needs the item claims it in real time, completely eliminating competitive bidding wars and social favouritism.'],
                        ['park', '4. No Door-to-Door Begging (বাসায় যাওয়ার বিরম্বনা মুক্ত)', 'Neutral public park rendezvous pre-selected, ensuring the recipient never feels vulnerable visiting a stranger\'s house.'],
                    ] as [$icon, $title, $copy])
                        <div class="flex items-start gap-2.5">
                            <div class="w-7 h-7 rounded-full bg-primary-fixed text-on-primary-fixed flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[16px]">{{ $icon }}</span>
                            </div>
                            <div class="flex flex-col min-w-0">
                                <span class="font-label-md text-[12px] leading-4 font-bold text-on-surface">{{ $title }}</span>
                                <span class="font-bilingual-hint text-[11px] leading-4 text-on-surface-variant mt-0.5">{{ $copy }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Lifecycle --}}
            <div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex flex-col gap-space-sm">
                <span class="font-label-sm text-[11px] tracking-wider font-bold text-on-surface-variant">PROTOCOL LIFECYCLE</span>
                <h3 class="font-title-sm text-title-sm text-on-surface font-bold -mt-1">গ্রহণ প্রক্রিয়ার ৪টি সুবিন্যস্ত ধাপ</h3>
                <ol class="flex flex-col gap-space-sm">
                    @foreach([
                        ['WhatsApp Link Received (লিঙ্ক প্রাপ্তি)', 'Recipient receives the private zero-exposure link via the ward group or a trusted contact.'],
                        ['Instant Anonymous Inspection (গোপন প্রিভিউ)', 'Checks photos, condition and the daylight meeting location without any login barrier.'],
                        ['Dignified Lock & OTP Reservation (এক ট্যাপে বুকিং)', 'One tap creates an encrypted proxy reservation without storing phone identifiers.'],
                        ['Stage 3 Transition: Hub Lock (নিরাপদ হাব নির্বাচন)', 'Automatically unlocks the daylight verification protocol at the safe hub.'],
                    ] as $i => [$title, $copy])
                        <li class="flex items-start gap-2.5">
                            <span class="w-6 h-6 rounded-full {{ $i < ($claimed ? 3 : 1) ? 'bg-primary text-on-primary' : 'bg-surface-container text-on-surface-variant' }} flex items-center justify-center font-label-sm text-[11px] font-bold shrink-0">{{ $i + 1 }}</span>
                            <div class="flex flex-col min-w-0">
                                <span class="font-label-md text-[12px] font-bold text-on-surface">{{ $title }}</span>
                                <span class="font-bilingual-hint text-[11px] leading-4 text-on-surface-variant mt-0.5">{{ $copy }}</span>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>

    @elseif($stage === 3)
        {{-- ================= STAGE 3: Safe hub ================= --}}
        <div class="px-gutter-mobile pt-space-md flex flex-col gap-space-md">

            <div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex flex-col gap-space-sm">
                <div class="flex items-center justify-between gap-2">
                    <span class="font-label-sm text-[11px] tracking-wider font-bold text-primary">Safe Physical Space Guarantee</span>
                    <span class="px-2 py-0.5 rounded-full bg-primary text-on-primary font-label-sm text-[11px] font-bold flex items-center gap-1 shrink-0">
                        <span class="material-symbols-outlined text-[12px]">verified_user</span>Verified
                    </span>
                </div>
                <div class="flex items-center gap-2 min-w-0">
                    <span class="material-symbols-outlined text-[16px] text-primary shrink-0">park</span>
                    <span class="font-label-sm text-[11px] text-on-surface-variant truncate">{{ $ward }} • {{ $hubName }}</span>
                </div>

                <div class="grid grid-cols-3 gap-space-xs">
                    <div class="bg-surface-container-low rounded-lg p-2 flex flex-col">
                        <span class="font-label-md text-label-md font-bold text-on-surface">{{ $spot }}</span>
                        <span class="font-bilingual-hint text-[10px] text-on-surface-variant">Micro-Spot</span>
                    </div>
                    <div class="bg-surface-container-low rounded-lg p-2 flex flex-col">
                        <span class="font-label-md text-label-md font-bold text-on-surface">{{ $hub?->daylight_score ?? 98 }}%</span>
                        <span class="font-bilingual-hint text-[10px] text-on-surface-variant">Daylight</span>
                    </div>
                    <div class="bg-surface-container-low rounded-lg p-2 flex flex-col">
                        <span class="font-label-md text-label-md font-bold text-on-surface">{{ $stewards }}</span>
                        <span class="font-bilingual-hint text-[10px] text-on-surface-variant">Stewards on-site</span>
                    </div>
                </div>

                {{-- Map + spot photo --}}
                <div class="relative w-full h-40 rounded-lg overflow-hidden bg-surface-variant">
                    <img src="{{ $spotPhoto }}" alt="{{ $hubEn }}" class="w-full h-full object-cover"/>
                    <div class="absolute inset-0 bg-gradient-to-t from-on-surface/75 via-on-surface/10 to-transparent"></div>

                    <div class="absolute top-2 left-2 flex items-center gap-1 px-2 py-0.5 rounded-full bg-surface-container-lowest/95 shadow-sm">
                        <span class="w-1.5 h-1.5 rounded-full bg-error animate-pulse"></span>
                        <span class="font-label-sm text-[10px] font-bold text-error">LIVE</span>
                    </div>
                    <div class="absolute top-2 right-2 flex flex-col gap-1">
                        <span class="w-7 h-7 rounded-md bg-surface-container-lowest/95 flex items-center justify-center shadow-sm">
                            <span class="material-symbols-outlined text-[16px] text-on-surface">add</span>
                        </span>
                        <span class="w-7 h-7 rounded-md bg-surface-container-lowest/95 flex items-center justify-center shadow-sm">
                            <span class="material-symbols-outlined text-[16px] text-on-surface">remove</span>
                        </span>
                        <span class="w-7 h-7 rounded-md bg-primary text-on-primary flex items-center justify-center shadow-sm">
                            <span class="material-symbols-outlined text-[16px]">my_location</span>
                        </span>
                    </div>

                    <div class="absolute bottom-2 left-2 right-2 flex items-end justify-between gap-2">
                        <div class="flex flex-col min-w-0">
                            <span class="font-label-sm text-[11px] font-bold text-on-primary flex items-center gap-1">
                                <span class="material-symbols-outlined text-[13px] shrink-0">table_restaurant</span>
                                <span class="truncate">Table {{ $spot }} Micro-Spot</span>
                            </span>
                            <span class="font-bilingual-hint text-[10px] text-on-primary/80 truncate">{{ $hubEn }} ({{ $hub?->gate_identifier ?? 'Gate 3' }})</span>
                        </div>
                        <span class="px-2 py-0.5 rounded bg-primary/90 font-label-sm text-[10px] font-semibold text-on-primary shrink-0">450m walk</span>
                    </div>
                </div>

                <div class="flex flex-wrap gap-1.5">
                    @foreach(array_filter([
                        $hub?->has_cctv ? 'videocam CCTV' : null,
                        'Open Communal Walkway',
                        'Well Lit Daylight Zone',
                        $hub?->has_rain_canopy ? 'Shaded Canopy '.$spot : null,
                    ]) as $chip)
                        <span class="px-2 py-0.5 rounded bg-surface-container font-label-sm text-[11px] text-on-surface-variant">{{ $chip }}</span>
                    @endforeach
                </div>

                <div class="rounded-lg bg-surface-container-low p-space-sm flex flex-col gap-1">
                    <span class="font-label-sm text-[11px] font-bold text-primary flex items-center gap-1">
                        <span class="material-symbols-outlined text-[14px]">check_circle</span>
                        Decal Verified: Spot {{ $spot }}
                    </span>
                    <span class="font-bilingual-hint text-[11px] text-on-surface-variant">
                        Look for the circular green Hiba civic medallion mounted on the table side.
                    </span>
                </div>
            </div>

            {{-- Four safety pillars --}}
            <div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex flex-col gap-space-sm">
                <h3 class="font-title-sm text-title-sm text-on-surface font-bold">4 Dignity &amp; Safety Pillars</h3>
                <span class="font-bilingual-hint text-bilingual-hint text-primary font-semibold -mt-2">৪টি নিরাপত্তা ও মর্যাদা নীতি</span>
                <div class="flex flex-col gap-space-sm">
                    @foreach([
                        ['door_front', '1. Zero Door-to-Door Policy', 'বাসাবাড়িতে যাওয়া সম্পূর্ণ নিষিদ্ধ', 'Eliminates intrusion, awkward domestic inspections and safety concerns by strictly mandating public civic grounds.'],
                        ['location_searching', '2. Micro-Spot Precision', 'সুনির্দিষ্ট বসার স্থান ও টেবিল নম্বর', 'Prevents wandering in crowded open spaces. The exact table number and recognizable decal are pre-assigned.'],
                        ['handshake', '3. Neutral Steward Presence', 'নিরপেক্ষ সেতুবন্ধনকারী ও সম্মান বজায় রাখা', 'A certified on-site mediator ensures no awkward power imbalance, no tipping expectations and a respectful handover.'],
                        ['umbrella', '4. Rain & Weather Resilience', 'বৃষ্টি ও রোদ সুরক্ষা ছাউনি', 'A permanent all-weather canopy keeps electronics, infant gear or fragile gifts safe from abrupt tropical showers.'],
                    ] as [$icon, $title, $bn, $copy])
                        <div class="flex items-start gap-2.5">
                            <div class="w-7 h-7 rounded-full bg-primary-fixed text-on-primary-fixed flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[16px]">{{ $icon }}</span>
                            </div>
                            <div class="flex flex-col min-w-0">
                                <span class="font-label-md text-[12px] font-bold text-on-surface">{{ $title }}</span>
                                <span class="font-bilingual-hint text-[11px] text-primary">{{ $bn }}</span>
                                <span class="font-bilingual-hint text-[11px] leading-4 text-on-surface-variant mt-0.5">{{ $copy }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Rendezvous sequence --}}
            <div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex flex-col gap-space-sm">
                <h3 class="font-title-sm text-title-sm text-on-surface font-bold">Rendezvous Sequence</h3>
                <span class="font-bilingual-hint text-bilingual-hint text-primary font-semibold -mt-2">ধাপভিত্তিক নিরাপদ হাব প্রটোকল</span>
                <ol class="flex flex-col gap-space-sm">
                    @foreach([
                        ['Mutual Micro-Spot Agreement', 'টেবিল '.$spot.' যৌথ নির্বাচন সম্পন্ন', 'The donor and recipient locked Table '.$spot.' at '.$hubEn.' via the private proxy chat.'],
                        ['Auto Steward Scheduled', 'স্বেচ্ছাসেবী দায়িত্বপ্রাপ্ত', ($mediator?->name ?? 'A ward steward').' confirmed for '.optional($handover->scheduled_at)->format('l g:i A').' with an on-site check-in badge.'],
                        ['Daylight Rendezvous & Beacon', 'দিনের আলোয় অবস্থান শনাক্তকরণ', 'Both participants trigger the low-power geofence handshake on entering the 20m pavilion radius.'],
                        ['Stage 4 Transition: 6-Digit Pass', '৬-সংখ্যার পিন যাচাইকরণ', 'The handoff is verified with the offline cryptographic 6-digit handover code.'],
                    ] as $i => [$title, $bn, $copy])
                        <li class="flex items-start gap-2.5">
                            <span class="w-6 h-6 rounded-full bg-primary text-on-primary flex items-center justify-center font-label-sm text-[11px] font-bold shrink-0">{{ $i + 1 }}</span>
                            <div class="flex flex-col min-w-0">
                                <span class="font-label-md text-[12px] font-bold text-on-surface">{{ $title }}</span>
                                <span class="font-bilingual-hint text-[11px] text-primary">{{ $bn }}</span>
                                <span class="font-bilingual-hint text-[11px] leading-4 text-on-surface-variant mt-0.5">{{ $copy }}</span>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>

    @else
        {{-- ================= STAGE 6: Dual verification ================= --}}
        <div class="px-gutter-mobile pt-space-md flex flex-col gap-space-md">

            {{-- Micro-location strip --}}
            <div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex flex-col gap-space-sm">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2 min-w-0">
                        <span class="material-symbols-outlined text-primary text-[18px] shrink-0">storefront</span>
                        <div class="flex flex-col min-w-0">
                            <span class="font-label-md text-label-md font-semibold text-on-surface truncate">Table {{ $spot }} • {{ $hub?->has_rain_canopy ? 'Rain Canopy' : 'Open Walkway' }}</span>
                            <span class="font-bilingual-hint text-[11px] text-on-surface-variant truncate">{{ $hubName }} • {{ $hubEn }}</span>
                        </div>
                    </div>
                    <span class="px-2 py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed-variant font-label-sm text-[10px] font-bold shrink-0 flex items-center gap-1">
                        <span class="material-symbols-outlined text-[12px]">wifi_off</span>Offline
                    </span>
                </div>

                <div class="flex items-center justify-between gap-2 pt-space-xs border-t border-outline-variant/40">
                    <span class="font-label-sm text-[11px] text-on-surface-variant flex items-center gap-1">
                        <span class="material-symbols-outlined text-[14px] text-primary">bolt</span>~90s Total Duration
                    </span>
                    <span class="font-bilingual-hint text-[11px] text-on-surface-variant">লোকাল হ্যাশ ম্যাচ ব্যাকআপ</span>
                </div>

                <div class="flex items-center gap-2">
                    <div class="w-7 h-7 rounded-full bg-secondary text-on-secondary flex items-center justify-center font-label-sm text-[11px] font-bold shrink-0">{{ $recipient?->avatarGlyph() ?? 'গ' }}</div>
                    <div class="w-7 h-7 rounded-full bg-primary text-on-primary flex items-center justify-center font-label-sm text-[11px] font-bold shrink-0 -ml-3 ring-2 ring-surface-container-lowest">{{ $donor?->avatarGlyph() ?? 'দ' }}</div>
                    <div class="flex flex-col min-w-0">
                        <span class="font-label-sm text-[11px] font-semibold text-on-surface truncate">{{ $recipient?->name }} (Recipient) • {{ $donor?->name }} (Donor)</span>
                        <span class="font-bilingual-hint text-[10px] text-on-surface-variant truncate">Mediator: {{ $mediator?->name ?? '—' }} (Certified Steward)</span>
                    </div>
                </div>
            </div>

            {{-- Live screen inspector --}}
            <div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex flex-col gap-space-sm">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-[18px] text-primary shrink-0">shield</span>
                    <div class="flex flex-col min-w-0">
                        <h3 class="font-title-sm text-title-sm text-on-surface font-bold truncate">Live Screen Inspector</h3>
                        <span class="font-bilingual-hint text-[11px] text-on-surface-variant">গ্রহীতার মোবাইল স্ক্রিন সিমুলেশন</span>
                    </div>
                </div>

                <div class="flex gap-1.5 p-1 bg-surface-container-low rounded-lg" role="tablist">
                    <button type="button" data-view="qr" role="tab"
                            class="inspector-tab flex-1 py-1.5 rounded-md font-label-sm text-[11px] font-semibold bg-surface-container-lowest text-primary shadow-sm flex items-center justify-center gap-1">
                        <span class="material-symbols-outlined text-[14px]">qr_code_scanner</span>QR Scan View
                    </button>
                    <button type="button" data-view="pin" role="tab"
                            class="inspector-tab flex-1 py-1.5 rounded-md font-label-sm text-[11px] font-semibold text-on-surface-variant flex items-center justify-center gap-1">
                        <span class="material-symbols-outlined text-[14px]">dialpad</span>PIN Keypad View
                    </button>
                </div>

                {{-- QR view --}}
                <div id="inspector-qr" class="flex flex-col gap-space-sm">
                    <div class="mx-auto w-full max-w-[240px] rounded-2xl bg-on-surface p-2.5 shadow-lg">
                        <div class="rounded-xl bg-surface-container-lowest px-3 pt-2.5 pb-3 flex flex-col gap-2">
                            <div class="flex items-center justify-between">
                                <span class="font-label-sm text-[9px] tracking-wider font-bold text-primary">HIBAPASS • SECURE HANDOVER</span>
                                <span class="material-symbols-outlined text-[12px] text-on-surface-variant">battery_full</span>
                            </div>
                            <div class="flex flex-col items-center gap-1.5">
                                <div class="w-20 h-20 rounded-lg bg-surface-container flex items-center justify-center relative overflow-hidden">
                                    <span class="material-symbols-outlined text-[46px] text-on-surface">qr_code_2</span>
                                    <span class="absolute inset-x-0 top-1/3 h-0.5 bg-primary/70 animate-pulse"></span>
                                </div>
                                <span class="font-label-sm text-[10px] text-on-surface-variant text-center leading-3">
                                    Hold scanner 15–20 cm above {{ $donor?->name ?? 'the donor' }}'s phone pass.
                                </span>
                            </div>
                            <div class="rounded-md bg-primary-fixed/60 px-2 py-1 flex items-center gap-1">
                                <span class="material-symbols-outlined text-[13px] text-primary">verified</span>
                                <span class="font-label-sm text-[10px] font-bold text-on-primary-fixed-variant">
                                    {{ $isDonor ? 'Matched Token: '.substr($code, 0, 3).'-'.substr($code, 3) : 'Awaiting donor pass' }}
                                </span>
                            </div>
                            <span class="font-bilingual-hint text-[9px] text-center text-on-surface-variant">{{ $isDonor ? 'তাৎক্ষণিক মিল' : 'দাতার পাসের জন্য অপেক্ষা' }}</span>
                        </div>
                    </div>

                    {{-- Recipient self-guided mode --}}
                    @if($isRecipient)
                        <a href="{{ route('handovers.scan', $handover) }}"
                           class="w-full py-2.5 rounded-lg bg-surface-container-high text-on-surface font-label-md text-label-md font-semibold flex items-center justify-center gap-1.5">
                            <span class="material-symbols-outlined text-[16px]">photo_camera_front</span>
                            Recipient Self-Guided Mode — Simulate Match
                        </a>
                    @endif
                </div>

                {{-- PIN keypad view --}}
                <div id="inspector-pin" class="hidden flex-col gap-space-sm">
                    <div class="mx-auto w-full max-w-[240px] rounded-2xl bg-on-surface p-2.5 shadow-lg">
                        <div class="rounded-xl bg-surface-container-lowest px-3 pt-2.5 pb-3 flex flex-col gap-2">
                            <span class="font-label-sm text-[9px] tracking-wider font-bold text-primary text-center">ENTER 6-DIGIT PASS</span>
                            <div class="flex items-center justify-center gap-1">
                                @foreach(range(1, 6) as $i)
                                    <span class="w-6 h-8 rounded bg-surface-container flex items-center justify-center font-label-md text-label-md font-bold text-primary">{{ $i <= 3 ? '•' : '' }}</span>
                                @endforeach
                            </div>
                            <div class="grid grid-cols-3 gap-1">
                                @foreach([1,2,3,4,5,6,7,8,9] as $d)
                                    <span class="py-1.5 rounded bg-surface-container-low text-center font-label-md text-label-md font-semibold text-on-surface">{{ $d }}</span>
                                @endforeach
                                <span class="py-1.5 rounded bg-surface-container-low text-center text-on-surface-variant">
                                    <span class="material-symbols-outlined text-[14px]">sms</span>
                                </span>
                                <span class="py-1.5 rounded bg-surface-container-low text-center font-label-md text-label-md font-semibold text-on-surface">0</span>
                                <span class="py-1.5 rounded bg-surface-container-low text-center text-on-surface-variant">
                                    <span class="material-symbols-outlined text-[14px]">backspace</span>
                                </span>
                            </div>
                            <div class="flex items-center justify-center gap-1 pt-0.5">
                                <span class="material-symbols-outlined text-[12px] text-primary">vibration</span>
                                <span class="font-label-sm text-[9px] text-on-surface-variant">Haptic Match Confirmed: Discrete chime sounded</span>
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('handovers.pin', $handover) }}"
                       class="w-full py-2.5 rounded-lg bg-primary text-on-primary font-label-md text-label-md font-semibold flex items-center justify-center gap-1.5">
                        <span class="material-symbols-outlined text-[16px]">dialpad</span>
                        Open the live keypad
                    </a>
                </div>
            </div>

            {{-- Security specs --}}
            <div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex flex-col gap-space-sm">
                <h3 class="font-title-sm text-title-sm text-on-surface font-bold">Stage 6 Security &amp; UX Specs</h3>
                <span class="font-bilingual-hint text-bilingual-hint text-primary font-semibold -mt-2">৪টি মৌলিক স্তম্ভ</span>
                @foreach([
                    ['visibility_off', 'Dignity & Privacy Shield', 'Zero-Exposure', 'Zero phone numbers revealed. No home addresses shared. Financial tipping strictly disabled to protect equal peer dignity.', 'ব্যক্তিগত ফোন নম্বর বা বাড়ির ঠিকানা সম্পূর্ণ গোপন রাখা হয়।'],
                    ['lock_reset', 'Offline-First SHA-256 Match', 'Self-Reliant', 'Locally verified encrypted token pair. If the lakeside network drops, verification completes offline and queues for cloud sync.', 'ইন্টারনেট সংযোগ না থাকলেও লোকাল হ্যাশ এনক্রিপশনে লেনদেন সম্পন্ন হয়।'],
                    ['fact_check', 'Physical Integrity Inspection', 'Steward Check', 'Item condition and safety verified in the mediator\'s presence before code entry. The recipient keeps a zero-penalty refusal right.', 'কোড প্রদানের পূর্বে জিনিসটি ঠিক আছে কিনা তা দেখে নেওয়ার পূর্ণ অধিকার রয়েছে।'],
                    ['spatial_audio_off', 'Discreet Chime & Gentle Haptics', 'Subtle Delight', 'Gentle vibration and a quiet confirmation note avoid drawing unwanted public attention in open communal spaces.', 'জনসমক্ষে অতিরিক্ত আওয়াজ ছাড়া নীরব এবং সম্মানজনক নিশ্চিতকরণ।'],
                ] as [$icon, $title, $tag, $copy, $bn])
                    <div class="flex items-start gap-2.5">
                        <div class="w-7 h-7 rounded-full bg-primary-fixed text-on-primary-fixed flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[16px]">{{ $icon }}</span>
                        </div>
                        <div class="flex flex-col min-w-0">
                            <div class="flex items-center gap-1.5 flex-wrap">
                                <span class="font-label-md text-[12px] font-bold text-on-surface">{{ $title }}</span>
                                <span class="px-1.5 py-0.5 rounded bg-surface-container font-label-sm text-[9px] font-semibold text-on-surface-variant">{{ $tag }}</span>
                            </div>
                            <span class="font-bilingual-hint text-[11px] leading-4 text-on-surface-variant mt-0.5">{{ $copy }}</span>
                            <span class="font-bilingual-hint text-[11px] leading-4 text-primary mt-0.5">{{ $bn }}</span>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Timeline --}}
            <div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex flex-col gap-space-sm">
                <h3 class="font-title-sm text-title-sm text-on-surface font-bold">Handover Timeline</h3>
                <span class="font-bilingual-hint text-bilingual-hint text-primary font-semibold -mt-2">৯০ সেকেন্ড প্রবাহ • কার কী ভূমিকা</span>
                <ol class="flex flex-col gap-space-sm">
                    @foreach([
                        ['Donor '.($donor?->name).' presents the pass', 'Displays the dynamic QR or reads the 6-digit code aloud at Table '.$spot.'.'],
                        ['Recipient '.($recipient?->name).' scans or keys the digits', 'Instant local validation triggers a tactile single pulse.'],
                        ['Mediator '.($mediator?->name ?? '—').' marks the handover', 'The steward holds the safe space, greets warmly and never patronizes.'],
                        ['Celebration & Stage 7 transition', 'Both screens unlock the gratitude and dua exchange screen.'],
                    ] as $i => [$title, $copy])
                        <li class="flex items-start gap-2.5">
                            <span class="w-6 h-6 rounded-full bg-primary text-on-primary flex items-center justify-center font-label-sm text-[11px] font-bold shrink-0">{{ $i + 1 }}</span>
                            <div class="flex flex-col min-w-0">
                                <span class="font-label-md text-[12px] font-bold text-on-surface">{{ $title }}</span>
                                <span class="font-bilingual-hint text-[11px] leading-4 text-on-surface-variant mt-0.5">{{ $copy }}</span>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>

            {{-- Stage 3 anchor --}}
            <div class="bg-surface-container-low rounded-xl p-space-md flex flex-col gap-space-xs">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-[16px] text-primary shrink-0">hub</span>
                    <span class="font-label-sm text-[11px] font-bold text-on-surface">Stage 3 Anchor: Safe Handover Hub</span>
                    <span class="ml-auto px-2 py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed-variant font-label-sm text-[10px] font-bold shrink-0">Verified</span>
                </div>
                <span class="font-label-md text-label-md font-semibold text-on-surface">{{ $hubEn }} ({{ $hub?->gate_identifier ?? 'Gate 3' }})</span>
                <span class="font-bilingual-hint text-[11px] text-on-surface-variant">CCTV monitored • open communal walkway • well lit</span>
                <p class="font-bilingual-hint text-[11px] leading-4 text-on-surface-variant">
                    Hiba prevents unsafe door-to-door handovers by routing every exchange into civic hubs pre-approved by trusted neighbourhood mediators.
                </p>
            </div>
        </div>
    @endif

    {{-- Actions --}}
    <div class="px-gutter-mobile pt-space-lg pb-space-lg flex flex-col gap-space-sm">
        @if($stage === 2)
            <form method="POST" action="{{ route('handovers.stage.advance', [$handover, 2]) }}">
                @csrf
                <button type="submit" class="w-full py-3 rounded-lg bg-primary-container text-on-primary font-label-lg text-label-lg shadow-sm flex items-center justify-center gap-2 active:scale-[0.99] transition-transform">
                    <span class="material-symbols-outlined text-[20px]">how_to_reg</span>
                    <span>Simulate Recipient Claim (উপহার গ্রহণ করুন)</span>
                </button>
            </form>
            <a href="{{ route('handovers.stage', [$handover, 3]) }}"
               class="w-full py-3 rounded-lg bg-surface-container-high text-on-surface font-label-lg text-label-lg shadow-sm flex items-center justify-center gap-2">
                <span class="material-symbols-outlined text-[20px]">location_on</span>
                <span>Advance to Stage 3: Safe Hub</span>
            </a>
        @elseif($stage === 3)
            <form method="POST" action="{{ route('handovers.stage.advance', [$handover, 3]) }}">
                @csrf
                <button type="submit" class="w-full py-3 rounded-lg bg-primary-container text-on-primary font-label-lg text-label-lg shadow-sm flex items-center justify-center gap-2 active:scale-[0.99] transition-transform">
                    <span class="material-symbols-outlined text-[20px]">check_circle</span>
                    <span>Confirm &amp; View Table {{ $spot }} Micro-Spot</span>
                </button>
            </form>
            <a href="{{ route('handovers.stage', [$handover, 6]) }}"
               class="w-full py-3 rounded-lg bg-surface-container-high text-on-surface font-label-lg text-label-lg shadow-sm flex items-center justify-center gap-2">
                <span class="material-symbols-outlined text-[20px]">arrow_forward</span>
                <span>Advance to Stage 6: Dual Verify</span>
            </a>
        @else
            <form method="POST" action="{{ route('handovers.stage.advance', [$handover, 6]) }}">
                @csrf
                <button type="submit" class="w-full py-3 rounded-lg bg-primary-container text-on-primary font-label-lg text-label-lg shadow-sm flex items-center justify-center gap-2 active:scale-[0.99] transition-transform">
                    <span class="material-symbols-outlined text-[20px]">play_circle</span>
                    <span>Simulate Recipient Verification (যাচাই সম্পন্ন)</span>
                </button>
            </form>
            <a href="{{ $handover->status === 'verified' ? route('handovers.success', $handover) : route('handovers.stage', [$handover, 7]) }}"
               class="w-full py-3 rounded-lg bg-surface-container-high text-on-surface font-label-lg text-label-lg shadow-sm flex items-center justify-center gap-2">
                <span class="material-symbols-outlined text-[20px]">arrow_forward</span>
                <span>Switch to Stage 7: Gratitude Wall</span>
            </a>
        @endif

        <a href="{{ route('handovers.protocol', $handover) }}" target="_blank" rel="noopener"
           class="w-full py-2.5 rounded-lg text-primary font-label-md text-label-md font-semibold flex items-center justify-center gap-1.5">
            <span class="material-symbols-outlined text-[16px]">menu_book</span>
            <span>View Full Architectural Protocol Spec</span>
        </a>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    // QR / PIN inspector toggle (stage 6 only).
    var tabs = document.querySelectorAll('.inspector-tab');
    if (!tabs.length) return;

    var panes = { qr: document.getElementById('inspector-qr'), pin: document.getElementById('inspector-pin') };

    tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            tabs.forEach(function (t) {
                var on = t === tab;
                t.classList.toggle('bg-surface-container-lowest', on);
                t.classList.toggle('shadow-sm', on);
                t.classList.toggle('text-primary', on);
                t.classList.toggle('text-on-surface-variant', !on);
                t.setAttribute('aria-selected', on ? 'true' : 'false');
            });

            Object.keys(panes).forEach(function (key) {
                var pane = panes[key];
                if (!pane) return;
                var active = key === tab.dataset.view;
                pane.classList.toggle('hidden', !active);
                pane.classList.toggle('flex', active);
            });
        });
    });
})();
</script>
@endpush
