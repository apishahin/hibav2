@extends('layouts.app')

@section('title', ($listing?->title ?? 'Gift').' · Claim · Hiba')

@section('content')
@php
    $giver = $listing?->giver;
    $ward = $giver?->ward;
    $hub = $hub ?? null;
    // The listing slug already is the pass code the design prints (hb-842-910).
    $passCode = $listing?->slug ?? 'hb-000-000';
    // The claimed state is driven by the reservation, not by a one-shot flash —
    // a reload must not push the neighbour back to the claim form.
    $claimedNow = $claimedNow ?? ($existing || ($handover && ! $isGiver));
    $otp = $handover?->verification_pin;
@endphp

<div class="flex flex-col w-full max-w-[480px] mx-auto pb-safe">

    {{-- Shared-via-WhatsApp ribbon --}}
    <div class="w-full bg-surface-container-high px-gutter-mobile py-space-sm flex items-center justify-between gap-space-sm">
        <div class="flex items-center gap-space-sm min-w-0">
            <div class="w-7 h-7 rounded-full bg-[#25D366]/20 flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[17px] text-[#128C7E]">chat</span>
            </div>
            <div class="flex flex-col min-w-0">
                <span class="font-label-md text-label-md text-on-surface truncate">Shared with you via WhatsApp</span>
                <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant truncate">নিঃস্বার্থ উপহার • A neighbor's sincere gift</span>
            </div>
        </div>
        <span class="font-label-sm text-label-sm px-2 py-0.5 rounded-full bg-surface-container-lowest text-primary font-semibold shrink-0 font-mono">{{ $passCode }}</span>
    </div>

    <div class="flex flex-col px-gutter-mobile gap-space-md pt-space-md">

        {{-- Item spotlight --}}
        <div class="w-full bg-surface-container-lowest rounded-2xl overflow-hidden shadow-sm flex flex-col">
            <div class="relative w-full aspect-[4/3] bg-surface-variant overflow-hidden">
                <img class="w-full h-full object-cover" alt="{{ $listing?->title }}"
                     src="{{ $listing?->primaryPhoto() }}"/>

                <div class="absolute top-3 left-3 flex flex-col gap-1.5 items-start">
                    <div class="flex items-center gap-1.5 px-3 py-1 rounded-full bg-primary text-on-primary shadow-sm">
                        <span class="material-symbols-outlined text-[14px]">redeem</span>
                        <span class="font-label-sm text-label-sm font-semibold tracking-wide">100% Free • শূন্য মূল্য</span>
                    </div>
                    <div class="px-2.5 py-0.5 rounded-full bg-surface-container-lowest/90 text-on-surface text-[11px] font-medium shadow-sm">
                        {{ $listing?->conditionLabel() ?? 'Gently Used' }} Condition
                    </div>
                </div>

                <div class="absolute top-3 right-3 px-2.5 py-1 rounded-full bg-surface-container-lowest/95 text-on-surface shadow-sm flex items-center gap-1">
                    <span class="material-symbols-outlined text-[14px] text-primary">near_me</span>
                    <span class="font-label-sm text-label-sm font-medium">
                        {{-- ধাপ E: this chip used to fall back to "0.8 km (Dhanmondi)" — a distance and
                             an area that belonged to nobody. It now prints the gift's own area. --}}
                        {{ $listing?->area ?: 'এলাকা দেওয়া হয়নি' }}
                    </span>
                </div>

                <div class="absolute inset-x-0 bottom-0 h-16 bg-gradient-to-t from-black/45 to-transparent flex items-end px-3 py-2">
                    <span class="text-white text-[12px] font-medium flex items-center gap-1">
                        <span class="material-symbols-outlined text-[15px]">check_circle</span> Verified item inspection
                    </span>
                </div>
            </div>

            <div class="p-space-md flex flex-col gap-space-xs">
                <div class="flex items-center gap-2 flex-wrap">
                    <span class="px-2 py-0.5 rounded bg-surface-container text-primary font-label-sm text-label-sm font-medium">{{ $listing?->categoryLabel() ?? 'Gift' }}</span>
                    <span class="font-label-sm text-label-sm text-on-surface-variant">• {{ $listing?->conditionLabel() ?? '—' }}</span>
                </div>
                <h1 class="font-headline-sm text-headline-sm text-on-surface font-semibold pt-1">{{ $listing?->title ?? 'Gift' }}</h1>
                <p class="font-body-sm text-body-sm text-on-surface-variant">{{ $listing?->description }}</p>
            </div>
        </div>

        {{-- Donor blessing card --}}
        <div class="w-full bg-surface-container-lowest rounded-2xl p-space-md shadow-sm flex flex-col gap-space-sm">
            <div class="flex items-center justify-between gap-2">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="relative w-11 h-11 rounded-full bg-primary text-on-primary flex items-center justify-center font-title-sm text-title-sm font-bold shrink-0">
                        {{ $giver?->avatarGlyph() ?? 'দ' }}
                        <span class="absolute -bottom-0.5 -right-0.5 w-3.5 h-3.5 rounded-full bg-primary ring-2 ring-surface-container-lowest flex items-center justify-center">
                            <span class="material-symbols-outlined text-white text-[9px]">verified</span>
                        </span>
                    </div>
                    <div class="flex flex-col min-w-0">
                        <div class="flex items-center gap-1.5">
                            <span class="font-title-sm text-title-sm text-on-surface font-semibold truncate">{{ $giver?->name ?? 'A neighbour' }}</span>
                            <span class="material-symbols-outlined text-primary text-[16px] shrink-0">verified</span>
                        </div>
                        <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant truncate">
                            {{ $giver?->gifts_given_count ?? 12 }} gifts given • {{ $giver?->area ?? 'Dhanmondi' }}
                        </span>
                    </div>
                </div>
                <span class="px-2 py-0.5 rounded-full bg-surface-container text-on-surface-variant font-label-sm text-[11px] font-semibold flex items-center gap-1 shrink-0">
                    <span class="material-symbols-outlined text-[13px]">handshake</span>Giver
                </span>
            </div>

            <div class="rounded-lg bg-surface-container-low p-space-sm flex items-start gap-2">
                <span class="material-symbols-outlined text-[18px] text-primary shrink-0">format_quote</span>
                <div class="flex flex-col gap-1 min-w-0">
                    <span class="font-body-sm text-body-sm text-on-surface italic">
                        “May this bring warmth, comfort and good health to you and your loved ones.”
                    </span>
                    <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">
                        এই উপহারটি আপনার কাজে লাগুক — সুস্থতা ও শান্তি কামনা করি।
                    </span>
                </div>
            </div>
        </div>

        @if($isGiver)
            {{-- The donor must not claim their own gift. --}}
            <div class="bg-surface-container-lowest rounded-2xl p-space-md shadow-sm flex items-start gap-2.5">
                <span class="material-symbols-outlined text-[20px] text-primary shrink-0">info</span>
                <div class="flex flex-col gap-1">
                    <span class="font-title-sm text-title-sm text-on-surface font-semibold">This is your own gift</span>
                    <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">
                        আপনি এই লিঙ্কটি প্রতিবেশীর কাছে শেয়ার করতে পারেন — গ্রহণ করতে পারবেন না।
                    </span>
                    <button type="button" data-copy="{{ $claimUrl ?? url()->current() }}"
                            class="mt-1 self-start px-3 py-1.5 rounded-lg bg-primary text-on-primary font-label-sm text-label-sm font-semibold flex items-center gap-1">
                        <span class="material-symbols-outlined text-[14px]">share</span>Copy pass link
                    </button>
                </div>
            </div>
        @elseif($claimedNow)
            {{-- Claimed state --}}
            <div class="bg-surface-container-lowest rounded-2xl p-space-md shadow-sm flex flex-col gap-space-sm">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-[22px] text-primary">favorite</span>
                    <div class="flex flex-col min-w-0">
                        <h2 class="font-title-sm text-title-sm text-on-surface font-bold">You've Claimed This Gift!</h2>
                        <span class="font-bilingual-hint text-bilingual-hint text-primary font-semibold">উপহারটি সফলভাবে সংরক্ষিত হয়েছে</span>
                    </div>
                </div>

                <p class="font-body-sm text-body-sm text-on-surface-variant">
                    {{ $giver?->name ?? 'The donor' }} has been notified and the item is reserved exclusively for you.
                    No phone number was shared — coordination stays inside Hiba.
                </p>

                @if($otp)
                    <div class="rounded-lg bg-surface-container-low p-space-sm flex flex-col items-center gap-1.5">
                        <span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Your Handover Verification Code</span>
                        <div class="flex items-center gap-1.5">
                            @foreach(str_split((string) $otp) as $digit)
                                <span class="w-8 h-10 rounded bg-surface-container-lowest flex items-center justify-center font-title-md text-title-md font-bold text-primary shadow-sm">{{ $digit }}</span>
                            @endforeach
                        </div>
                        <span class="font-bilingual-hint text-[11px] text-on-surface-variant">হস্তান্তরের সময় এই কোডটি দেখাবেন</span>
                    </div>
                @else
                    <div class="rounded-lg bg-surface-container-low p-space-sm flex items-center gap-2">
                        <span class="material-symbols-outlined text-[18px] text-primary">schedule</span>
                        <span class="font-bilingual-hint text-[11px] text-on-surface-variant">
                            আপনার হস্তান্তর কোড তৈরি হচ্ছে — সময় নির্ধারিত হলে এখানেই দেখা যাবে।
                        </span>
                    </div>
                @endif

                <div class="flex flex-col gap-2">
                    <a href="{{ route('dashboard') }}"
                       class="w-full py-2.5 rounded-lg bg-primary text-on-primary font-label-md text-label-md font-semibold flex items-center justify-center gap-1.5">
                        <span class="material-symbols-outlined text-[16px]">chat_bubble</span>Open Chat with {{ $giver?->name ?? 'the donor' }}
                    </a>
                    <a href="{{ route('dashboard') }}"
                       class="w-full py-2.5 rounded-lg bg-surface-container-high text-on-surface font-label-md text-label-md font-semibold flex items-center justify-center gap-1.5">
                        <span class="material-symbols-outlined text-[16px]">inventory_2</span>View in My Claims
                    </a>
                </div>
            </div>
        @else
            {{-- Claim form --}}
            <div class="bg-surface-container-lowest rounded-2xl p-space-md shadow-sm flex flex-col gap-space-sm">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-[20px] text-primary shrink-0">diversity_1</span>
                    <div class="flex flex-col min-w-0">
                        <h2 class="font-title-sm text-title-sm text-on-surface font-bold">Claim with Dignity &amp; Ease</h2>
                        <span class="font-bilingual-hint text-bilingual-hint text-primary font-semibold">সহজ ও সম্মানজনক গ্রহণ</span>
                    </div>
                </div>

                <p class="font-body-sm text-body-sm text-on-surface-variant">
                    No income proofs, zero paperwork and no judgment. Gifting on Hiba is an honourable act of
                    neighbourly solidarity. If you can make good use of this, it belongs to you.
                </p>

                <form method="POST" action="{{ route('claims.store', $listing) }}" class="flex flex-col gap-space-sm">
                    @csrf

                    @if($errors->any())
                        <div class="rounded-lg bg-error-container px-3 py-2">
                            <span class="font-label-sm text-label-sm text-on-error-container">{{ $errors->first() }}</span>
                        </div>
                    @endif

                    <div class="flex flex-col gap-1.5">
                        <label class="font-label-sm text-label-sm text-on-surface-variant">Intended use (Optional)</label>
                        <div class="grid grid-cols-3 gap-1.5">
                            @foreach([['self', 'person', 'For myself'], ['elderly', 'elderly', 'For elderly'], ['student', 'school', 'For a student']] as [$value, $icon, $label])
                                <label class="claim-use cursor-pointer rounded-lg border border-outline-variant/60 px-2 py-2 flex flex-col items-center gap-1 text-center">
                                    <input type="radio" name="intended_use" value="{{ $value }}" class="sr-only peer"/>
                                    <span class="material-symbols-outlined text-[18px] text-on-surface-variant">{{ $icon }}</span>
                                    <span class="font-label-sm text-[10px] leading-3 text-on-surface-variant">{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="message" class="font-label-sm text-label-sm text-on-surface-variant">
                            Short greeting or Dua for {{ $giver?->name ?? 'the donor' }} (Optional)
                        </label>
                        <textarea id="message" name="message" rows="2" maxlength="400"
                                  placeholder="ধন্যবাদ ও শুভকামনা..."
                                  class="w-full rounded-lg bg-surface-container-low px-3 py-2 font-body-sm text-body-sm text-on-surface placeholder:text-on-surface-variant/60 border-0 focus:ring-2 focus:ring-primary/40"></textarea>
                    </div>

                    <button type="submit"
                            class="w-full py-3 rounded-lg bg-primary-container text-on-primary font-label-lg text-label-lg shadow-sm flex items-center justify-center gap-2 active:scale-[0.99] transition-transform">
                        <span class="material-symbols-outlined text-[20px]">volunteer_activism</span>
                        <span>Claim This Gift • উপহারটি গ্রহণ করুন</span>
                    </button>
                </form>

                <div class="flex items-center justify-center gap-2 pt-1">
                    <a href="{{ route('safety.index') }}" class="font-label-sm text-[11px] text-primary font-semibold flex items-center gap-1">
                        <span class="material-symbols-outlined text-[14px]">help_outline</span>
                        <span>Ask {{ $giver?->name ?? 'the donor' }} a question</span>
                    </a>
                    <span class="w-1 h-1 rounded-full bg-outline-variant"></span>
                    <button type="button" data-copy="{{ $claimUrl ?? url()->current() }}"
                            class="font-label-sm text-[11px] text-primary font-semibold flex items-center gap-1">
                        <span class="material-symbols-outlined text-[14px]">share</span>
                        <span>Pass link to someone</span>
                    </button>
                </div>
            </div>
        @endif

        {{-- Handover coordination --}}
        <div class="bg-surface-container-lowest rounded-2xl p-space-md shadow-sm flex flex-col gap-space-sm">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px] text-primary shrink-0">verified_user</span>
                <h3 class="font-title-sm text-title-sm text-on-surface font-bold">Safe Public Handover Coordination</h3>
            </div>

            <div class="flex items-start gap-2.5">
                <span class="material-symbols-outlined text-[16px] text-primary shrink-0 mt-0.5">place</span>
                <div class="flex flex-col min-w-0">
                    <span class="font-label-md text-label-md font-semibold text-on-surface">
                        {{ $hub?->name_en ?? 'Rabindra Sarobar Main Gate' }}
                    </span>
                    <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">
                        {{ $hub?->address ?? 'Lake Road 27, Rabindra Sarobar' }}
                    </span>
                    <span class="font-bilingual-hint text-[11px] text-primary">
                        {{ $hub?->name_bn ?? 'রবীন্দ্র সরোবর প্রধান গেট' }} • Well-lit public community spot
                    </span>
                </div>
            </div>

            <div class="flex items-start gap-2.5">
                <span class="material-symbols-outlined text-[16px] text-primary shrink-0 mt-0.5">schedule</span>
                <div class="flex flex-col min-w-0">
                    <span class="font-label-md text-label-md font-semibold text-on-surface">
                        {{ $handover?->scheduled_at?->format('D, j M • g:i A') ?? 'Today or tomorrow, daylight hours' }}
                    </span>
                    <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">10:00 AM – 5:30 PM (flexible upon claim acceptance)</span>
                </div>
            </div>

            <div class="flex items-start gap-2.5">
                <span class="material-symbols-outlined text-[16px] text-primary shrink-0 mt-0.5">lock</span>
                <div class="flex flex-col min-w-0">
                    <span class="font-label-md text-label-md font-semibold text-on-surface">100% Recipient Anonymity</span>
                    <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">
                        Your personal phone number and location stay hidden. The handover is finalised with an in-app
                        6-digit exchange code when you meet.
                    </span>
                </div>
            </div>
        </div>

        {{-- Philosophy --}}
        <div class="bg-surface-container-low rounded-2xl p-space-md flex items-start gap-2.5">
            <span class="material-symbols-outlined text-[18px] text-primary shrink-0">spa</span>
            <div class="flex flex-col gap-1 min-w-0">
                <span class="font-label-md text-label-md font-semibold text-on-surface">Dignified Neighbor Exchange</span>
                <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">
                    হীবা কোনো দাতব্য সংস্থা নয়, এটি প্রতিবেশীদের পারস্পরিক সম্মান ও ভালোবাসার আদান-প্রদান।
                </span>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    // "Intended use" chips double as radio buttons without a second control.
    document.querySelectorAll('.claim-use').forEach(function (label) {
        var input = label.querySelector('input');
        var mark = function () {
            document.querySelectorAll('.claim-use').forEach(function (other) {
                other.classList.remove('border-primary', 'bg-primary-fixed/40');
            });
            if (input.checked) label.classList.add('border-primary', 'bg-primary-fixed/40');
        };
        input.addEventListener('change', mark);
        mark();
    });

    // Copy the pass link so a neighbour can forward it onward.
    document.querySelectorAll('[data-copy]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var text = btn.dataset.copy;
            var done = function () {
                var previous = btn.innerHTML;
                btn.innerHTML = '<span class="material-symbols-outlined text-[14px]">check</span><span>Link copied</span>';
                setTimeout(function () { btn.innerHTML = previous; }, 1600);
            };
            if (navigator.clipboard) {
                navigator.clipboard.writeText(text).then(done).catch(done);
            } else {
                done();
            }
        });
    });
})();
</script>
@endpush
