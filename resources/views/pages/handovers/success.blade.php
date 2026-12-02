@extends('layouts.app')

@php
    /*
     * হস্তান্তর সম্পন্ন হওয়ার রসিদ + কৃতজ্ঞতা লেখার স্ক্রিন।
     * সব সংখ্যা handovers / listings / users থেকে; আগের ফাইলের "Baby Crib",
     * "Nusrat Jahan", "PIN 724916", "164 দুআ" সবই নকল ছিল।
     */
    $listing = $handover->listing;
    $donor = $handover->donor;
    $recipient = $handover->recipient;
    $hub = $handover->safeHub;
    $me = auth()->user();
    $isDonor = $me?->id === $handover->donor_id;
    $counterpart = $isDonor ? $recipient : $donor;
    $finished = in_array($handover->status, ['verified', 'completed'], true);

    $weight = (float) ($listing?->item_weight_kg ?? 0);
    $giverStats = $donor ? [
        'gifts' => $donor->gifts_given_count,
        'karma' => $donor->karma_points,
        'waste' => $donor->waste_diverted_kg,
    ] : null;
@endphp

@section('title', 'হস্তান্তর সম্পন্ন · ' . ($listing?->title ?? 'Hiba'))

@section('content')
<div class="mx-auto w-full max-w-[860px] px-gutter-mobile lg:px-margin pb-space-2xl flex flex-col gap-space-md">

    {{-- ── Celebration header ── --}}
    <section class="relative overflow-hidden bg-primary-container text-on-primary rounded-2xl p-space-lg mt-3 shadow-md flex flex-col items-center text-center">
        <div class="absolute -right-8 -top-8 w-32 h-32 rounded-full bg-on-primary-container/15 blur-2xl pointer-events-none"></div>
        <div class="w-16 h-16 rounded-full bg-on-primary-container/20 flex items-center justify-center shadow-sm">
            <span class="material-symbols-outlined text-[36px] text-on-primary-container" style="font-variation-settings: 'FILL' 1;">{{ $finished ? 'check_circle' : 'schedule' }}</span>
        </div>
        <h1 class="font-headline-sm lg:font-headline-md text-headline-sm lg:text-headline-md mt-space-xs">
            {{ $finished ? 'হস্তান্তর সম্পন্ন!' : 'হস্তান্তর এখনো বাকি' }}
        </h1>
        <span class="font-title-sm text-title-sm text-on-primary-container mt-1">
            {{ $finished ? 'দুই প্রতিবেশীর মধ্যে কোনো টাকা ছাড়াই উপহার পৌঁছেছে' : 'কোড মিললেই এই রসিদটি চূড়ান্ত হবে' }}
        </span>

        <div class="mt-space-sm flex flex-wrap items-center justify-center gap-2">
            <span class="inline-flex items-center gap-1 bg-on-primary/10 px-space-sm py-1 rounded-full font-label-sm">
                <span class="material-symbols-outlined text-[16px] text-on-primary-container">pin_drop</span>
                {{ $hub?->name_en ?? 'হাব নির্ধারিত হয়নি' }}
            </span>
            @if($handover->verified_at)
                <span class="inline-flex items-center gap-1 bg-on-primary/10 px-space-sm py-1 rounded-full font-label-sm">
                    <span class="material-symbols-outlined text-[14px]">schedule</span>
                    {{ $handover->verified_at->format('d M Y · g:i A') }}
                </span>
            @endif
            <span class="inline-flex items-center gap-1 bg-on-primary/10 px-space-sm py-1 rounded-full font-label-sm">
                <span class="material-symbols-outlined text-[14px]">receipt_long</span>
                HB-{{ str_pad((string) $handover->id, 4, '0', STR_PAD_LEFT) }}
            </span>
        </div>
    </section>

    {{-- ── Receipt: item, both sides, steward, verified PIN ── --}}
    <section class="bg-surface-container-lowest rounded-2xl p-space-md shadow-sm flex flex-col gap-space-md">
        <div class="flex items-center gap-space-sm bg-surface-container-low p-2.5 rounded-lg">
            <div class="w-14 h-14 rounded-lg bg-surface-container shrink-0 overflow-hidden">
                <img src="{{ $listing?->primaryPhoto() }}" alt="{{ $listing?->title }}" class="w-full h-full object-cover"/>
            </div>
            <div class="flex flex-col min-w-0">
                <span class="font-label-sm text-label-sm text-primary uppercase font-bold tracking-wider">উপহার</span>
                <h2 class="font-title-sm text-title-sm text-on-surface truncate">{{ $listing?->title ?? '—' }}</h2>
                <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant truncate">{{ $listing?->area }}{{ $weight ? ' · '.$weight.' kg' : '' }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-sm">
            <div class="flex flex-col p-space-sm rounded-lg bg-surface-container-low min-w-0">
                <span class="font-label-sm text-label-sm text-on-surface-variant flex items-center gap-1">
                    <span class="material-symbols-outlined text-[14px] text-primary">volunteer_activism</span> দাতা · Giver
                </span>
                <p class="font-title-sm text-title-sm text-on-surface truncate mt-1">{{ $donor?->name ?? '—' }}</p>
                <span class="font-bilingual-hint text-bilingual-hint text-secondary font-medium mt-0.5 truncate">{{ $donor?->trust_label ?? $donor?->area ?? 'Hiba সদস্য' }}</span>
            </div>
            <div class="flex flex-col p-space-sm rounded-lg bg-surface-container-low min-w-0">
                <span class="font-label-sm text-label-sm text-on-surface-variant flex items-center gap-1">
                    <span class="material-symbols-outlined text-[14px] text-primary">favorite</span> গ্রহীতা · Recipient
                </span>
                <p class="font-title-sm text-title-sm text-on-surface truncate mt-1">{{ $recipient?->name ?? '—' }}</p>
                <span class="font-bilingual-hint text-bilingual-hint text-primary font-medium mt-0.5 truncate">{{ $recipient?->trust_label ?? $recipient?->area ?? 'Hiba সদস্য' }}</span>
            </div>
        </div>

        <div class="bg-surface-container-high/60 rounded-lg p-2.5 flex items-center justify-between gap-2 flex-wrap">
            <div class="flex items-center gap-space-sm min-w-0">
                <div class="w-9 h-9 rounded-full bg-primary flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-on-primary text-[20px]" style="font-variation-settings: 'FILL' 1;">verified_user</span>
                </div>
                <div class="flex flex-col min-w-0">
                    <p class="font-label-md text-label-md text-on-surface font-semibold truncate">
                        {{ $handover->mediator?->name ? $handover->mediator->name.' যাচাই করেছেন' : 'স্টুয়ার্ড ছাড়াই সম্পন্ন' }}
                    </p>
                    <p class="font-label-sm text-label-sm text-on-surface-variant truncate">
                        {{ $handover->mediator?->mediator_license_id ?? 'কোড মিলে যাওয়ায় সিস্টেম নিজেই নিশ্চিত করেছে' }}
                    </p>
                </div>
            </div>
            <div class="bg-primary/10 text-primary px-2 py-0.5 rounded shrink-0">
                <span class="font-label-sm text-label-sm font-bold uppercase tracking-wide">PIN {{ $handover->verification_pin }}</span>
            </div>
        </div>
    </section>

    {{-- ── Impact: only numbers the database really holds ── --}}
    <section class="bg-surface-container-lowest rounded-2xl p-space-md shadow-sm flex flex-col gap-space-sm">
        <div class="flex items-center justify-between">
            <span class="font-title-sm text-title-sm text-on-surface">এই হস্তান্তরের প্রভাব</span>
            <span class="font-bilingual-hint text-bilingual-hint text-primary font-medium">Community impact</span>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-space-xs text-center">
            <div class="bg-surface-container-low rounded-lg p-space-sm flex flex-col items-center">
                <span class="material-symbols-outlined text-[20px] text-secondary">handshake</span>
                <span class="font-title-sm text-title-sm text-on-surface mt-1">৳0</span>
                <span class="font-label-sm text-label-sm text-on-surface-variant">কোনো লেনদেন হয়নি</span>
            </div>
            <div class="bg-surface-container-low rounded-lg p-space-sm flex flex-col items-center">
                <span class="material-symbols-outlined text-[20px] text-primary">eco</span>
                <span class="font-title-sm text-title-sm text-on-surface mt-1">{{ $weight ? rtrim(rtrim(number_format($weight, 2), '0'), '.').' kg' : '—' }}</span>
                <span class="font-label-sm text-label-sm text-on-surface-variant">পুনর্ব্যবহৃত ওজন</span>
            </div>
            <div class="bg-surface-container-low rounded-lg p-space-sm flex flex-col items-center">
                <span class="material-symbols-outlined text-[20px] text-secondary">stars</span>
                <span class="font-title-sm text-title-sm text-on-surface mt-1">{{ $donor?->karma_points ?? 0 }}</span>
                <span class="font-label-sm text-label-sm text-on-surface-variant">দাতার মোট কারমা</span>
            </div>
        </div>
        @if($giverStats)
            <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">
                {{ $donor->name }} এখন পর্যন্ত {{ $giverStats['gifts'] }}টি উপহার দিয়েছেন এবং মোট {{ rtrim(rtrim(number_format((float) $giverStats['waste'], 2), '0'), '.').' kg' }} পুনর্ব্যবহারে সাহায্য করেছেন।
            </p>
        @endif
        <div class="flex items-center gap-space-xs bg-surface-container-low text-on-surface-variant px-2.5 py-2 rounded-lg">
            <span class="material-symbols-outlined text-[16px] text-primary">shield</span>
            <span class="font-label-sm text-label-sm">ফোন নম্বর ও বাড়ির ঠিকানা কোথাও প্রকাশ করা হয়নি।</span>
        </div>
    </section>

    {{-- ── Gratitude composer: writes a real gratitude_notes row ── --}}
    @if($finished && $me && in_array($me->id, [$handover->donor_id, $handover->recipient_id], true))
        <section class="bg-surface-container-lowest rounded-2xl p-space-md shadow-sm flex flex-col gap-space-md">
            <div class="flex flex-col">
                <div class="flex items-center gap-space-xs">
                    <span class="material-symbols-outlined text-secondary text-[22px]">format_quote</span>
                    <h2 class="font-title-md text-title-md text-on-surface">
                        {{ $counterpart?->name ? $counterpart->name.'-কে কৃতজ্ঞতা জানান' : 'কৃতজ্ঞতা জানান' }}
                    </h2>
                </div>
                <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant mt-0.5">
                    লেখাটি কৃতজ্ঞতা দেয়ালে যাবে — প্রকাশ্যে অথবা শুধু তাঁর জন্য।
                </p>
            </div>

            @if($note)
                <div class="flex flex-col gap-1 bg-surface-container-low rounded-xl p-3">
                    <div class="flex items-center gap-1.5 text-primary font-label-sm text-label-sm font-semibold">
                        <span class="material-symbols-outlined text-[16px]">check_circle</span>
                        আপনি ইতিমধ্যে লিখেছেন
                        <span class="text-outline font-normal">· {{ $note->created_at?->diffForHumans() }}</span>
                    </div>
                    <blockquote class="font-body-sm text-body-sm text-on-surface italic">“{{ $note->note_text }}”</blockquote>
                    <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">
                        {{ $note->is_public ? 'কৃতজ্ঞতা দেয়ালে প্রকাশ্য' : 'শুধু গ্রহীতার জন্য ব্যক্তিগত' }}
                    </span>
                </div>
            @else
                <form method="POST" action="{{ route('handovers.gratitude', $handover) }}" class="flex flex-col gap-space-sm" id="gratitude-form">
                    @csrf

                    <div class="flex flex-wrap gap-1.5" id="tag-container">
                        @foreach([
                            ['সত্যিই দরকার ছিল', 'বাস্তবে কাজে লেগেছে, ভাগ করে নিতে ভালো লাগছে'],
                            ['যত্নে রাখা ছিল', 'পরিষ্কার, গোছানো অবস্থায় পেয়েছি'],
                            ['সময়নিষ্ঠ ও অমায়িক', 'সময়মতো এসেছেন, কথা বলেছেন ভদ্রভাবে'],
                            ['মর্যাদাপূর্ণ সহায়তা', 'কোনো টাকা বা বকশিশ চাওয়া হয়নি'],
                        ] as [$short, $full])
                            <button type="button" data-snippet="{{ $full }}"
                                    class="tag-chip inline-flex items-center gap-1 bg-surface-container text-on-surface px-space-sm py-1 rounded-full text-label-sm font-label-sm active:scale-95 transition-transform">
                                <span>+ {{ $short }}</span>
                            </button>
                        @endforeach
                    </div>

                    <div class="bg-surface-container-low rounded-lg p-space-sm focus-within:bg-surface-container-lowest focus-within:shadow-md transition-all">
                        <textarea name="note_text" id="gratitude-input" rows="4" maxlength="600" required
                                  class="w-full bg-transparent resize-none outline-none font-body-md text-body-md text-on-surface placeholder:text-outline @error('note_text') border-b border-error @enderror"
                                  placeholder="আপনার অনুভূতি লিখুন… (বাংলা বা ইংরেজি)">{{ old('note_text') }}</textarea>
                    </div>
                    @error('note_text')
                        <p class="font-body-sm text-body-sm text-error bg-error-container rounded-lg py-2 px-3">{{ $message }}</p>
                    @enderror
                    <div class="flex justify-between items-center px-1">
                        <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">বাংলা / English — দুটোই চলবে</span>
                        <span class="font-label-sm text-label-sm text-on-surface-variant" id="char-counter">0 / 600</span>
                    </div>

                    <div class="flex flex-col gap-space-xs">
                        <span class="font-label-sm text-label-sm text-on-surface-variant font-medium">উপহারের প্রতীক (ঐচ্ছিক)</span>
                        <div class="grid grid-cols-3 gap-space-xs">
                            @foreach([['sprout', '🌱', 'সবুজ চারা'], ['garland', '🌸', 'বেলি ফুল'], ['tea', '☕', 'মাটির চা']] as [$value, $emoji, $label])
                                <label class="cursor-pointer">
                                    <input type="radio" name="kindness_token" value="{{ $value }}" class="peer sr-only" @checked($loop->first)>
                                    <div class="peer-checked:bg-primary-container peer-checked:text-on-primary bg-surface-container-low text-on-surface p-space-xs rounded-lg flex flex-col items-center text-center transition-colors">
                                        <span class="text-[20px]">{{ $emoji }}</span>
                                        <span class="font-label-sm text-label-sm font-medium">{{ $label }}</span>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="flex flex-col gap-space-xs">
                        <label class="flex items-start gap-space-sm p-2.5 rounded-lg bg-surface-container-low cursor-pointer">
                            <input type="radio" name="is_public" value="1" checked class="mt-1 accent-primary">
                            <span class="flex flex-col">
                                <span class="font-label-md text-label-md text-on-surface font-semibold">কৃতজ্ঞতা দেয়ালে প্রকাশ করুন</span>
                                <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">আপনার নাম ও এলাকা দিয়ে সবার কাছে দেখা যাবে</span>
                            </span>
                        </label>
                        <label class="flex items-start gap-space-sm p-2.5 rounded-lg bg-surface-container-low cursor-pointer">
                            <input type="radio" name="is_public" value="0" class="mt-1 accent-primary">
                            <span class="flex flex-col">
                                <span class="font-label-md text-label-md text-on-surface font-semibold">শুধু {{ $counterpart?->name ?? 'তাঁর' }} দেখবেন</span>
                                <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">কৃতজ্ঞতা দেয়ালে যাবে না</span>
                            </span>
                        </label>
                    </div>

                    <button type="submit"
                            class="w-full bg-primary text-on-primary py-3 px-space-md rounded-xl font-label-lg text-label-lg shadow-md active:scale-[0.99] transition-transform flex items-center justify-center gap-space-xs">
                        <span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">favorite</span>
                        <span>প্রকাশ করুন · Publish gratitude</span>
                    </button>
                </form>
            @endif

            @if($counterpartNote)
                <div class="flex flex-col gap-1 border-t border-surface-container pt-space-sm">
                    <span class="font-label-sm text-label-sm text-on-surface-variant flex items-center gap-1">
                        <span class="material-symbols-outlined text-[14px] text-secondary">favorite</span>
                        {{ $counterpartNote->author?->name }} আপনার জন্য লিখেছেন ({{ $counterpartNote->created_at?->diffForHumans() }})
                    </span>
                    <blockquote class="font-body-sm text-body-sm text-on-surface italic">“{{ $counterpartNote->note_text }}”</blockquote>
                </div>
            @endif

            <div class="flex flex-col sm:flex-row gap-2">
                <a href="{{ route('stories.index') }}"
                   class="flex-1 bg-secondary-fixed text-on-secondary-fixed py-2.5 px-space-md rounded-xl font-label-lg text-label-lg flex items-center justify-center gap-space-xs">
                    <span class="material-symbols-outlined text-[20px]">explore</span>
                    কৃতজ্ঞতা দেয়াল দেখুন
                </a>
                <a href="{{ route('dashboard') }}"
                   class="flex-1 py-2.5 px-space-md rounded-xl bg-surface-container-high text-on-surface font-label-lg text-label-lg flex items-center justify-center">
                    ড্যাশবোর্ডে ফিরুন
                </a>
            </div>
        </section>
    @elseif(! $finished)
        <section class="bg-surface-container-lowest rounded-2xl p-space-md shadow-sm flex flex-col gap-1">
            <h2 class="font-title-sm text-title-sm text-on-surface">কৃতজ্ঞতা লেখা যাবে কোড মেলার পরে</h2>
            <p class="font-body-sm text-body-sm text-on-surface-variant">হস্তান্তর সম্পন্ন হলে এই পাতাতেই দুই পক্ষের জন্য লেখার ঘর খুলে যাবে।</p>
            <a href="{{ route('handovers.pin', $handover) }}" class="mt-1 self-start inline-flex items-center gap-1.5 px-space-md py-space-sm rounded-lg bg-primary text-on-primary font-label-lg text-label-lg">
                <span class="material-symbols-outlined text-[18px]">pin</span> কোডের পাতায় যান
            </a>
        </section>
    @endif
</div>

@push('scripts')
<script>
    (function () {
        var input = document.getElementById('gratitude-input');
        var counter = document.getElementById('char-counter');
        if (!input || !counter) return;

        function paint() { counter.textContent = input.value.length + ' / 600'; }
        input.addEventListener('input', paint);
        paint();

        document.querySelectorAll('.tag-chip').forEach(function (chip) {
            chip.addEventListener('click', function () {
                var add = chip.dataset.snippet || '';
                input.value = (input.value.trim() ? input.value.trim() + ' ' : '') + add;
                input.focus();
                paint();
            });
        });
    })();
</script>
@endpush
@endsection
