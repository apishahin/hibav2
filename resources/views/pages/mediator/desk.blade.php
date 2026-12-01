{{--
    মিডিয়েটর ডেস্ক — mediator_desk_handover_control_hiba.

    On-duty steward console: desk header (hub, shift, license) → four live
    counters (OTP waiting / disputes / reciprocity / duas) → the quick OTP
    override → the handover queue table. Only members flagged as mediators (or
    admins) may open it; everyone else lands on the 403 screen, which is the
    design's own "restricted civic territory" copy.
--}}
@extends('layouts.app')

@section('title', 'মিডিয়েটর ডেস্ক · Handover Control · Hiba')

@section('content')
@php
    $me = auth()->user();
    $hub = $activeHub;
    $initials = Str::of($me->name)->explode(' ')->map(fn ($p) => mb_substr($p, 0, 1))->take(2)->implode('');
@endphp

<div class="flex flex-col w-full">
    <div class="max-w-[1280px] w-full mx-auto px-gutter-mobile lg:px-margin py-space-xl flex flex-col gap-space-lg">

        {{-- Desk header --}}
        <section class="relative overflow-hidden rounded-2xl bg-primary text-on-primary p-space-lg lg:p-space-xl">
            <div class="absolute -right-16 -top-20 w-72 h-72 rounded-full bg-on-primary/10 blur-3xl pointer-events-none"></div>
            <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-space-md">
                <div class="min-w-0">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-on-primary/15 font-label-sm text-label-sm">
                        <span class="w-1.5 h-1.5 rounded-full bg-primary-fixed animate-pulse"></span> Active Hub / Online
                    </span>
                    <h1 class="font-headline-md text-headline-md font-bold tracking-tight mt-1.5">মিডিয়েটর ডেস্ক · Mediator Desk</h1>
                    <p class="font-bilingual-hint text-bilingual-hint text-on-primary/85 mt-0.5">
                        {{ $hub?->name_en ?? 'Dhanmondi Ward 15' }} · সেক্টর সমন্বয়কারী
                    </p>
                    <div class="flex flex-wrap items-center gap-2 mt-space-sm">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-on-primary/15 font-label-sm text-label-sm">
                            <span class="material-symbols-outlined text-[14px]">location_on</span>
                            {{ $hub?->name_en ?? 'Dhanmondi Ward 15 Desk' }}
                        </span>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-on-primary/15 font-label-sm text-label-sm">
                            <span class="material-symbols-outlined text-[14px]">schedule</span>
                            Active Shift: 09:00 - 17:00
                        </span>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm font-semibold">
                            <span class="material-symbols-outlined text-[14px]">verified_user</span>
                            {{ $me->is_active_mediator ? 'Civic Steward · Tier II Mediator' : 'Civic Steward' }}
                        </span>
                    </div>
                </div>
                <div class="flex items-center gap-3 shrink-0">
                    <div class="flex items-center gap-2 px-3 py-2 rounded-xl bg-on-primary/10">
                        <span class="w-9 h-9 rounded-full bg-on-primary text-primary flex items-center justify-center font-bold text-sm shrink-0">{{ $initials }}</span>
                        <div class="min-w-0">
                            <p class="font-label-md text-label-md font-semibold truncate">{{ $me->name }}</p>
                            <p class="font-mono text-[11px] text-on-primary/80 truncate">{{ $me->mediator_license_id ?? '#MED-DHN-104' }}</p>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-surface-container-lowest text-primary font-label-md text-label-md font-semibold">
                            <span class="material-symbols-outlined text-[16px]">logout</span> End Shift
                        </button>
                    </form>
                </div>
            </div>
        </section>

        {{-- Counters --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-space-sm">
            @foreach([
                ['pin', 'পেন্ডিং ওটিপি যাচাই', $stats['otp'], 'জন অপেক্ষা করছেন', 'primary'],
                ['balance', 'সক্রিয় বিরোধ পর্যালোচনা', $stats['disputes'], 'টির সমাধান প্রয়োজন', 'tertiary'],
                ['favorite', 'রেসিপ্রোসিটি সন্তুষ্টি স্কোর', $stats['satisfaction'], 'ধানমন্ডি-১৫', 'secondary'],
                ['volunteer_activism', 'সম্পন্ন হস্তান্তর', $stats['completed'], 'সফল সহমর্মিতা', 'primary'],
            ] as [$icon, $label, $value, $note])
                <div class="flex flex-col gap-1 p-space-md rounded-xl bg-surface-container-lowest shadow-sm">
                    <div class="flex items-center justify-between">
                        <span class="material-symbols-outlined text-primary text-[20px]">{{ $icon }}</span>
                        <span class="font-headline-md text-headline-md font-bold text-on-surface">{{ $value }}</span>
                    </div>
                    <p class="font-label-md text-label-md text-on-surface font-semibold leading-tight">{{ $label }}</p>
                    <p class="font-bilingual-hint text-[11px] text-on-surface-variant">{{ $note }}</p>
                </div>
            @endforeach
        </div>

        {{-- Quick override + filters --}}
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-space-md">
            <form method="POST" action="{{ route('mediator.desk.verify') }}" class="lg:col-span-5 rounded-2xl bg-surface-container-lowest shadow-sm p-space-md flex flex-col gap-space-sm">
                @csrf
                <div class="flex items-center gap-2">
                    <span class="w-9 h-9 rounded-lg bg-primary-fixed text-on-primary-fixed flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[18px]">dialpad</span>
                    </span>
                    <div class="min-w-0">
                        <p class="font-title-sm text-title-sm text-on-surface font-bold">দ্রুত ওটিপি ওভাররাইড</p>
                        <p class="font-bilingual-hint text-[11px] text-on-surface-variant">Quick OTP override · দুই পক্ষের উপস্থিতিতে</p>
                    </div>
                </div>
                <div class="flex flex-col gap-1">
                    <label for="reference" class="font-label-md text-label-md text-on-surface font-semibold">হস্তান্তর রেফারেন্স বা OTP</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-on-surface-variant text-[18px]">search</span>
                        <input id="reference" name="reference" required maxlength="40"
                               placeholder="Lookup OTP / Recipient..."
                               class="w-full h-11 pl-11 pr-3.5 rounded-lg bg-surface-container-low text-on-surface text-body-md focus:outline-none focus:ring-2 focus:ring-primary/25 placeholder:text-outline"/>
                    </div>
                </div>
                <button type="submit" class="inline-flex items-center justify-center gap-2 px-space-md py-2.5 rounded-lg bg-primary text-on-primary font-label-md text-label-md">
                    <span class="material-symbols-outlined text-[18px]">verified</span> যাচাই করুন
                </button>
            </form>

            <div class="lg:col-span-7 rounded-2xl bg-surface-container-lowest shadow-sm p-space-md flex flex-col gap-space-sm">
                <div class="flex items-center justify-between gap-2 flex-wrap">
                    <h2 class="font-title-sm text-title-sm text-on-surface font-bold flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[18px] text-primary">table_restaurant</span> আসন্ন ও সক্রিয় হ্যান্ডওভার কিউ
                    </h2>
                    <a href="{{ route('mediator.desk') }}" class="inline-flex items-center gap-1 font-label-sm text-label-sm text-primary font-semibold">
                        <span class="material-symbols-outlined text-[15px]">refresh</span> রিফ্রেশ
                    </a>
                </div>
                <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">
                    রবীন্দ্র সরোবর প্যাভিলিয়নের ফিজিক্যাল ডেস্কসমূহে লাইভ কিউ মনিটরিং — টেবিল #১, #৪ এবং #৭ সক্রিয়।
                </p>
                <div class="flex flex-wrap gap-2">
                    @foreach([
                        ['all', 'সব টেবিল', $stats['queue']],
                        ['urgent', 'জরুরি চিকিৎসা', $stats['urgent']],
                        ['dispute', 'অভিযোগ ও সুরক্ষা', $stats['disputes']],
                    ] as [$key, $text, $count])
                        <a href="{{ route('mediator.desk', ['filter' => $key]) }}"
                           class="px-3 py-1.5 rounded-full font-label-md text-label-md {{ $filter === $key ? 'bg-primary text-on-primary' : 'bg-surface-container text-on-surface-variant' }}">
                            {{ $text }} ({{ $count }})
                        </a>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Queue --}}
        <section class="flex flex-col gap-space-sm">
            <h2 class="font-title-md text-title-md text-on-surface font-bold flex items-center gap-2">
                <span class="material-symbols-outlined text-primary">gavel</span> লাইভ হ্যান্ডওভার ট্র্যাকিং ও ডেস্ক টেবিল বরাদ্দ
            </h2>

            @forelse($handovers as $handover)
                @php
                    $spot = $handover->micro_spot_decal ? '#'.ltrim(ltrim($handover->micro_spot_decal, '#'), '0') : '#১';
                @endphp
                <article class="grid grid-cols-1 lg:grid-cols-12 gap-space-sm items-start p-space-md rounded-2xl bg-surface-container-lowest shadow-sm">
                    <div class="lg:col-span-2 flex flex-col gap-0.5">
                        <p class="font-title-sm text-title-sm text-on-surface font-bold">{{ $handover->micro_spot_decal ? 'টেবিল '.$spot : 'টেবিল নির্ধারিত হয়নি' }}</p>
                        <p class="font-label-sm text-label-sm text-on-surface-variant">{{ $handover->scheduled_at?->format('h:i A') ?? 'সময় নির্ধারিত হয়নি' }}</p>
                        <p class="font-bilingual-hint text-[11px] text-on-surface-variant">{{ $handover->safeHub?->name_en ?? 'ডেস্ক এরিয়া' }}</p>
                    </div>

                    <div class="lg:col-span-3 min-w-0">
                        <p class="font-label-lg text-label-lg text-on-surface font-semibold truncate">{{ $handover->listing?->title ?? 'হস্তান্তর' }}</p>
                        <p class="font-mono text-[11px] text-on-surface-variant">#HB-{{ str_pad((string) $handover->id, 4, '0', STR_PAD_LEFT) }}</p>
                        <div class="flex flex-wrap gap-1.5 mt-1.5">
                            @if($handover->listing?->is_urgent)
                                <span class="px-2 py-0.5 rounded-full bg-tertiary-fixed text-on-tertiary-fixed font-label-sm text-label-sm">জরুরি</span>
                            @endif
                            <span class="px-2 py-0.5 rounded-full bg-surface-container font-label-sm text-label-sm text-on-surface-variant">{{ $handover->listing?->categoryLabel() ?? 'উপহার' }}</span>
                        </div>
                    </div>

                    <div class="lg:col-span-4 grid grid-cols-2 gap-2 min-w-0">
                        <div class="flex flex-col gap-0.5 min-w-0">
                            <span class="font-label-sm text-[11px] text-on-surface-variant">দাতা / Giver</span>
                            <span class="font-label-md text-label-md text-on-surface font-semibold truncate">{{ $handover->donor?->name ?? '—' }}</span>
                            <span class="font-bilingual-hint text-[11px] text-primary truncate">{{ $handover->donor?->trust_label ?? 'Verified' }}</span>
                        </div>
                        <div class="flex flex-col gap-0.5 min-w-0">
                            <span class="font-label-sm text-[11px] text-on-surface-variant">গ্রহীতা / Recipient</span>
                            <span class="font-label-md text-label-md text-on-surface font-semibold truncate">{{ $handover->recipient?->name ?? '—' }}</span>
                            <span class="font-bilingual-hint text-[11px] text-secondary truncate">{{ $handover->recipient?->area ?? 'ঢাকা' }}</span>
                        </div>
                    </div>

                    <div class="lg:col-span-3 flex flex-col gap-2 items-start lg:items-end">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full font-label-sm text-label-sm font-semibold {{ $handover->status === 'verified' ? 'bg-primary-fixed text-on-primary-fixed' : 'bg-secondary-fixed text-on-secondary-fixed' }}">
                            <span class="material-symbols-outlined text-[13px]">{{ $handover->status === 'verified' ? 'task_alt' : 'pending' }}</span>
                            {{ $handover->status === 'verified' ? 'সম্পন্ন' : 'উভয়ে উপস্থিত' }}
                        </span>
                        <div class="flex gap-2">
                            <a href="{{ route('handovers.pin', $handover) }}"
                               class="inline-flex items-center gap-1.5 px-space-sm py-1.5 rounded-lg bg-primary text-on-primary font-label-md text-label-md">
                                <span class="material-symbols-outlined text-[15px]">verified</span> ওটিপি যাচাই
                            </a>
                            <a href="{{ route('messages.index') }}"
                               class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-surface-container text-on-surface-variant"
                               aria-label="সমন্বয় চ্যাট">
                                <span class="material-symbols-outlined text-[18px]">chat_bubble_outline</span>
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="flex items-center gap-space-sm p-space-md rounded-2xl bg-surface-container-lowest shadow-sm">
                    <span class="w-10 h-10 rounded-xl bg-surface-container flex items-center justify-center text-primary shrink-0">
                        <span class="material-symbols-outlined text-[20px]">table_restaurant</span>
                    </span>
                    <div class="min-w-0">
                        <p class="font-label-lg text-label-lg text-on-surface font-semibold">এই মুহূর্তে কিউ খালি</p>
                        <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">
                            নতুন হস্তান্তর নির্ধারিত হলে তা স্বয়ংক্রিয়ভাবে এই ডেস্কে দেখা যাবে।
                        </p>
                    </div>
                </div>
            @endforelse
        </section>
    </div>
</div>
@endsection
