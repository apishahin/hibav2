@extends('layouts.app')

@section('title', 'Civic Honors & Mediator Kit · Hiba')

@section('content')
@php
    $spotZones = $honors->safeZones();
    $isMediator = $honors->isMediator();
    $defaultHub = $member->ward?->safeHubs?->first();
    $tracking = $claim?->tracking_code;
@endphp

<div class="flex flex-col w-full max-w-[480px] mx-auto pb-8">

    {{-- Rounded sheet, as in the design --}}
    <div class="w-full bg-surface-container-low rounded-t-[28px] shadow-2xl flex flex-col overflow-hidden">

        <!-- Drag handle & modal header -->
        <div class="pt-3 pb-2 px-gutter-mobile flex flex-col items-center">
            <div class="w-12 h-1.5 rounded-full bg-outline-variant/60 mb-3"></div>

            <div class="w-full flex items-start justify-between gap-space-sm">
                <div class="flex flex-col">
                    <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-secondary-fixed text-on-secondary-fixed w-fit mb-1.5">
                        <span class="material-symbols-outlined text-[14px] text-secondary">workspace_premium</span>
                        <span class="font-label-sm text-label-sm font-semibold tracking-wide uppercase">{{ $honors->milestoneLabel() }}</span>
                    </div>
                    <h1 class="font-headline-lg-mobile text-headline-lg-mobile text-on-surface tracking-tight font-semibold">
                        Civic Honors &amp; Mediator Kit
                    </h1>
                    <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant font-medium mt-0.5">
                        নাগরিক সম্মাননা সনদ ও মধ্যস্থতাকারী কিট
                    </span>
                </div>
                <a href="{{ url()->previous() }}" aria-label="Close modal"
                   class="w-9 h-9 rounded-full bg-surface-container flex items-center justify-center text-on-surface-variant hover:text-on-surface transition-colors shrink-0">
                    <span class="material-symbols-outlined text-[20px]">close</span>
                </a>
            </div>

            <p class="font-body-sm text-body-sm text-on-surface-variant w-full mt-1.5">
                Handcrafted physical honors commemorating zero-waste solidarity &amp; trusted mediation in {{ $honors->wardLabel() }}.
            </p>
        </div>

        <!-- Segmented preview selector -->
        <div class="px-gutter-mobile pt-2 pb-3">
            <div class="w-full bg-surface-container p-1 rounded-xl flex items-center gap-1" role="tablist">
                <button aria-selected="true" id="tab-cert" data-preview="cert" role="tab" type="button"
                        class="flex-1 py-2 px-3 rounded-lg bg-surface-container-lowest text-primary shadow-sm font-label-lg text-label-lg font-semibold flex items-center justify-center gap-1.5 transition-all">
                    <span class="material-symbols-outlined text-[18px]">verified</span>
                    <span>Jute Certificate</span>
                    <span class="font-bilingual-hint text-bilingual-hint opacity-70">সনদ</span>
                </button>
                <button aria-selected="false" id="tab-card" data-preview="card" role="tab" type="button"
                        class="flex-1 py-2 px-3 rounded-lg text-on-surface-variant hover:text-on-surface font-label-lg text-label-lg font-medium flex items-center justify-center gap-1.5 transition-all">
                    <span class="material-symbols-outlined text-[18px]">badge</span>
                    <span>Mediator Card</span>
                    <span class="font-bilingual-hint text-bilingual-hint opacity-70">পরিচয়পত্র</span>
                </button>
            </div>
        </div>

        <!-- CERTIFICATE PREVIEW -->
        <div class="px-gutter-mobile flex flex-col transition-opacity duration-300" id="view-certificate">
            <div class="w-full bg-surface-container-lowest rounded-2xl p-4 shadow-sm flex flex-col relative overflow-hidden">
                <div class="absolute -top-12 -right-12 w-32 h-32 rounded-full bg-secondary-fixed/30 pointer-events-none blur-xl"></div>
                <div class="absolute -bottom-10 -left-10 w-28 h-28 rounded-full bg-primary-fixed/30 pointer-events-none blur-xl"></div>

                <!-- Jute texture panel -->
                <div class="w-full bg-[#fbf8f1] rounded-xl p-4 flex flex-col text-center relative overflow-hidden shadow-inner">
                    <div class="flex items-center justify-between pb-3">
                        <span class="font-label-sm text-label-sm font-semibold tracking-wider text-secondary uppercase">Dhaka Civic Charter</span>
                        <div class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-surface-container-highest text-on-surface-variant">
                            <span class="font-label-sm text-label-sm font-mono font-medium">{{ $claim?->reference ?? \App\Models\CivicClaim::nextReference() }}</span>
                        </div>
                    </div>

                    <div class="mx-auto w-14 h-14 rounded-full bg-secondary-container/20 flex items-center justify-center mb-2 shadow-sm">
                        <div class="w-11 h-11 rounded-full bg-secondary-container/90 flex items-center justify-center text-on-secondary-container shadow-inner">
                            <span class="material-symbols-outlined text-[24px]" style="font-variation-settings: 'FILL' 1;">nature_people</span>
                        </div>
                    </div>

                    <span class="font-label-sm text-label-sm font-semibold tracking-widest text-primary uppercase">
                        Hiba Civic Mutual Aid • হীবা নাগরিক সংহতি
                    </span>
                    <h2 class="font-headline-sm text-headline-sm text-on-surface font-semibold tracking-tight mt-0.5">
                        Certificate of Civic Honor
                    </h2>
                    <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">
                        বিশেষ নাগরিক সংহতি ও নিঃস্বার্থ উপহার সম্মাননা
                    </span>

                    <div class="my-3 py-2 px-3 rounded-lg bg-surface-container-lowest/80 mx-auto max-w-full">
                        <span class="font-label-sm text-label-sm text-on-surface-variant block uppercase tracking-wider">Conferred With Esteem Upon</span>
                        <p class="font-headline-md text-headline-md text-primary font-bold tracking-tight break-words" data-cert-name>
                            {{ $honors->displayName($nameFormat) }}
                        </p>
                        <span class="font-label-sm text-label-sm text-secondary font-semibold">{{ $honors->jurisdiction() }}</span>
                    </div>

                    <p class="font-body-sm text-body-sm text-on-surface leading-relaxed max-w-sm mx-auto">
                        “{{ $honors->citation() }}”
                    </p>

                    <div class="mt-4 pt-3 flex items-end justify-between text-left gap-2">
                        <div class="flex flex-col min-w-0">
                            <span class="font-label-sm text-label-sm font-semibold text-on-surface">Dr. A. Chowdhury</span>
                            <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">Registrar, Dhaka Civic Charter</span>
                        </div>
                        <div class="flex flex-col items-center shrink-0">
                            <div class="w-8 h-8 rounded-full bg-secondary flex items-center justify-center text-on-secondary shadow-md">
                                <span class="material-symbols-outlined text-[16px]">verified</span>
                            </div>
                            <span class="font-label-sm text-label-sm font-bold text-secondary mt-0.5">EST. {{ now()->format('Y') }}</span>
                        </div>
                        <div class="flex flex-col text-right min-w-0">
                            <span class="font-label-sm text-label-sm font-semibold text-on-surface">Tanvir Hasan</span>
                            <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">{{ $member->ward?->name_en ?? 'Dhaka' }} Hub</span>
                        </div>
                    </div>
                </div>

                <div class="mt-2.5 px-1 flex items-center justify-between gap-2">
                    <div class="flex items-center gap-1.5 text-on-surface-variant min-w-0">
                        <span class="material-symbols-outlined text-[16px] text-secondary shrink-0">eco</span>
                        <span class="font-label-sm text-label-sm truncate">100% Biodegradable Jute Paper • Local Dhaka Weave</span>
                    </div>
                    <span class="font-label-sm text-label-sm font-semibold text-primary shrink-0">A4 Framed Keepsake</span>
                </div>
            </div>
        </div>

        <!-- MEDIATOR CARD PREVIEW -->
        <div class="px-gutter-mobile hidden flex-col transition-opacity duration-300" id="view-card">
            <div class="w-full bg-surface-container-lowest rounded-2xl p-4 shadow-sm flex flex-col items-center">
                <div class="w-10 h-2 rounded-full bg-surface-container-highest mb-3 shadow-inner"></div>

                <div class="w-full max-w-[320px] bg-gradient-to-b from-primary to-primary-container text-on-primary rounded-xl p-4 shadow-md flex flex-col relative overflow-hidden">
                    <div class="absolute -right-6 -bottom-6 w-32 h-32 rounded-full bg-white/5 pointer-events-none"></div>

                    <div class="flex items-center justify-between pb-3">
                        <div class="flex items-center gap-1.5">
                            <span class="font-title-sm text-title-sm font-bold tracking-tight text-primary-fixed">Hiba</span>
                            <span class="font-label-sm text-label-sm text-primary-fixed/80">হীবা</span>
                        </div>
                        <span class="px-2 py-0.5 rounded-full bg-secondary text-on-secondary font-label-sm text-label-sm font-semibold uppercase tracking-wider">
                            Mediator Pass
                        </span>
                    </div>

                    <div class="flex items-center gap-3 mt-1">
                        <div class="relative shrink-0">
                            <div class="w-16 h-16 rounded-xl bg-primary-fixed text-on-primary-fixed flex items-center justify-center font-title-md text-title-md font-bold shadow-sm">
                                {{ $member->avatarGlyph() }}
                            </div>
                            @if($isMediator)
                                <div class="absolute -bottom-1 -right-1 w-5 h-5 rounded-full bg-secondary-fixed flex items-center justify-center text-on-secondary-fixed shadow">
                                    <span class="material-symbols-outlined text-[14px]">verified</span>
                                </div>
                            @endif
                        </div>
                        <div class="flex flex-col min-w-0">
                            <h3 class="font-title-sm text-title-sm font-semibold text-on-primary truncate" data-card-name>
                                {{ $honors->cardName($nameFormat) }}
                            </h3>
                            <span class="font-label-sm text-label-sm text-secondary-fixed font-medium mt-0.5">
                                {{ $isMediator ? 'Neutral Handover Mediator' : 'Verified Neighbor Trustee' }}
                            </span>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 bg-black/15 rounded-lg p-2.5 flex items-center justify-between gap-2">
                        <div class="flex flex-col text-left min-w-0">
                            <span class="font-label-sm text-label-sm text-primary-fixed font-semibold">Authorized Safe Zones:</span>
                            @foreach($spotZones as $zone)
                                <p class="font-body-sm text-body-sm text-on-primary/90 truncate">• {{ $zone }}</p>
                            @endforeach
                        </div>
                        <div class="w-14 h-14 bg-surface-container-lowest rounded-lg p-1 flex items-center justify-center shadow-sm shrink-0">
                            <svg class="w-full h-full text-on-surface" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M2 2h8v8H2V2zm2 2v4h4V4H4zm10-2h8v8h-8V2zm2 2v4h4V4h-4zM2 14h8v8H2v-8zm2 2v4h4v-4H4zm10 0h2v2h-2v-2zm4 0h4v2h-4v-2zm-4 4h2v4h-2v-4zm4 2h4v2h-4v-2zm-2-2h2v2h-2v-2z"/>
                            </svg>
                        </div>
                    </div>

                    <div class="mt-2.5 flex items-center justify-between text-primary-fixed/80 font-label-sm text-label-sm gap-2">
                        <span class="truncate">ID: {{ $member->mediator_license_id ?? 'DH-MED-'.str_pad((string) $member->id, 3, '0', STR_PAD_LEFT) }}</span>
                        <span class="shrink-0">Validity: Lifetime Pillar Access</span>
                    </div>
                </div>

                <span class="font-body-sm text-body-sm text-on-surface-variant mt-3 text-center">
                    Presents safe-point authentication for neutral handovers between verified neighbors.
                </span>
            </div>
        </div>

        <!-- Name representation -->
        <div class="px-gutter-mobile mt-4 flex flex-col">
            <div class="flex items-center justify-between mb-1.5 gap-2">
                <label class="font-label-lg text-label-lg font-semibold text-on-surface flex items-center gap-1.5 min-w-0">
                    <span class="material-symbols-outlined text-[18px] text-primary shrink-0">edit_note</span>
                    <span class="truncate">Name on Physical Keepsakes</span>
                </label>
                <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant shrink-0">নামের রূপরেখা</span>
            </div>

            <div class="grid grid-cols-3 gap-2">
                @foreach([['both', 'Both (উভয়)'], ['bn', 'বাংলা'], ['en', 'English']] as [$key, $label])
                    <button type="button" data-name-format="{{ $key }}"
                            class="py-2 px-2.5 rounded-lg font-label-md text-label-md font-medium text-center transition-colors {{ $nameFormat === $key ? 'bg-primary text-on-primary' : 'bg-surface-container text-on-surface-variant' }}">
                        {{ $label }}
                    </button>
                @endforeach
            </div>
        </div>

        <!-- Claim & fulfilment -->
        <form method="POST" action="{{ route('honors.claim') }}" id="claim-form">
            @csrf
            <input type="hidden" name="type" id="claim-type" value="certificate"/>
            <input type="hidden" name="name_format" id="claim-name-format" value="{{ $nameFormat }}"/>
            <input type="hidden" name="claim_method" id="claim-method" value="courier"/>

            <div class="px-gutter-mobile mt-5 flex flex-col">
                <h3 class="font-title-sm text-title-sm text-on-surface font-semibold mb-2 flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[18px] text-primary">local_shipping</span>
                    <span>Choose Honor Delivery Method</span>
                    <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant font-normal">প্রাপ্তির মাধ্যম</span>
                </h3>

                <div class="space-y-2.5">
                    <!-- Eco-courier -->
                    <label class="w-full bg-surface-container-lowest p-3.5 rounded-xl shadow-sm flex flex-col cursor-pointer transition-all" id="dispatch-courier-box">
                        <div class="flex items-start gap-3">
                            <input checked type="radio" name="method_pick" value="courier" data-method="courier"
                                   class="mt-1 w-4 h-4 text-primary accent-primary"/>
                            <div class="flex-1 flex flex-col min-w-0">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-label-lg text-label-lg font-semibold text-on-surface">Eco-Courier to Home Address</span>
                                    <span class="px-2 py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm font-semibold shrink-0">Zero Fee • 100% Free</span>
                                </div>
                                <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant mt-0.5">
                                    বাসায় ডেলিভারি • ৩–৪ কার্যদিবস
                                </span>

                                <div class="mt-2 p-2.5 rounded-lg bg-surface-container-low flex flex-col" id="address-field-block">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="font-label-sm text-label-sm font-semibold text-primary truncate">
                                            Registered {{ $address?->area ?? $member->area ?? 'Dhaka' }} Address
                                        </span>
                                        <a href="{{ route('profile.show') }}" class="font-label-sm text-label-sm text-secondary font-semibold hover:underline shrink-0">Edit</a>
                                    </div>
                                    <p class="font-body-sm text-body-sm text-on-surface mt-0.5">
                                        {{ $address?->oneLine() ?? 'No address saved yet — add one from your profile.' }}
                                    </p>
                                    <div class="mt-1.5 flex items-center gap-1 text-on-surface-variant">
                                        <span class="material-symbols-outlined text-[14px] text-primary shrink-0">inventory_2</span>
                                        <span class="font-label-sm text-label-sm">Recycled brown jute parcel with tamper-evident seal</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </label>

                    <!-- Hub pickup -->
                    <label class="w-full bg-surface-container-lowest p-3.5 rounded-xl shadow-sm flex flex-col cursor-pointer opacity-85 transition-all" id="dispatch-hub-box">
                        <div class="flex items-start gap-3">
                            <input type="radio" name="method_pick" value="hub" data-method="hub"
                                   class="mt-1 w-4 h-4 text-primary accent-primary"/>
                            <div class="flex-1 flex flex-col min-w-0">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-label-lg text-label-lg font-semibold text-on-surface">Collect at Hub Assembly</span>
                                    <span class="font-label-sm text-label-sm text-on-surface-variant font-medium shrink-0">Next Saturday</span>
                                </div>
                                <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant mt-0.5">
                                    কমিউনিটি হাব থেকে সংগ্রহ ও সংবর্ধনা
                                </span>
                                <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
                                    Receive directly at the {{ $defaultHub?->name_bn ?? 'community hub' }} during the 10:00 AM Neighbor Morning Tea.
                                </p>
                            </div>
                        </div>
                    </label>
                </div>
            </div>

            @error('claim')
                <div class="px-gutter-mobile mt-3">
                    <p class="font-body-sm text-body-sm text-error bg-error-container rounded-lg py-2 px-3">{{ $message }}</p>
                </div>
            @enderror

            <!-- Civic reassurance -->
            <div class="px-gutter-mobile mt-4">
                <div class="w-full bg-secondary-fixed/30 rounded-xl p-3 flex items-start gap-2.5">
                    <span class="material-symbols-outlined text-secondary text-[20px] mt-0.5 shrink-0" style="font-variation-settings: 'FILL' 1;">favorite</span>
                    <div class="flex flex-col">
                        <span class="font-label-md text-label-md font-semibold text-on-secondary-fixed">Grounded in Mutual Aid Stewardship</span>
                        <p class="font-body-sm text-body-sm text-on-secondary-fixed-variant mt-0.5 leading-snug">
                            This physical tribute is 100% funded by Dhaka neighborhood solidarity contributions. No renewal fees, subscription costs, or transactional requirements—now or ever.
                        </p>
                        <span class="font-bilingual-hint text-bilingual-hint text-on-secondary-fixed-variant/80 mt-0.5">
                            হীবা একটি অলাভজনক সামাজিক উদ্যোগ—নাগরিক মর্যাদা আমাদের অঙ্গীকার।
                        </span>
                    </div>
                </div>
            </div>

            <!-- Sticky action footer -->
            <div class="mt-5 px-gutter-mobile pt-3 pb-safe bg-surface-container-low flex flex-col gap-2.5">
                <button type="submit" id="main-claim-btn"
                        class="w-full py-3.5 px-space-md rounded-xl bg-primary text-on-primary font-label-lg text-label-lg font-semibold flex items-center justify-center gap-2 shadow-md hover:bg-primary/90 transition-all active:scale-[0.99]">
                    @if($claim)
                        <span class="material-symbols-outlined text-[20px]">check_circle</span>
                        <span>Claim Confirmed! Tracking: {{ $claim->tracking_code }}</span>
                    @else
                        <span class="material-symbols-outlined text-[20px]">send</span>
                        <span>Claim &amp; Dispatch Civic Kit</span>
                        <span class="opacity-80 font-normal">|</span>
                        <span class="font-bilingual-hint text-bilingual-hint font-medium">কিট গ্রহণ করুন</span>
                    @endif
                </button>

                <a href="{{ route('honors.certificate', ['name' => $nameFormat]) }}" target="_blank" rel="noopener"
                   class="w-full py-2.5 px-space-md rounded-xl bg-surface-container text-primary font-label-lg text-label-lg font-semibold flex items-center justify-center gap-2 hover:bg-surface-container-high transition-colors">
                    <span class="material-symbols-outlined text-[18px]">file_download</span>
                    <span>Download High-Res PDF (ডিজিটাল সনদ)</span>
                </a>

                <a href="{{ route('profile.show') }}"
                   class="py-1 text-center font-label-sm text-label-sm text-on-surface-variant hover:text-on-surface transition-colors mt-1">
                    Review later • পরবর্তীতে সিদ্ধান্ত নিন
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    var body = document.body;

    // ---- preview switcher (Jute Certificate <-> Mediator Card) ----------
    function switchPreview(mode) {
        var cert = document.getElementById('view-certificate');
        var card = document.getElementById('view-card');
        var tabCert = document.getElementById('tab-cert');
        var tabCard = document.getElementById('tab-card');

        var on  = ['bg-surface-container-lowest', 'text-primary', 'shadow-sm', 'font-semibold'];
        var off = ['text-on-surface-variant', 'font-medium'];

        var isCert = mode === 'cert';
        cert.classList.toggle('hidden', !isCert);
        card.classList.toggle('hidden', isCert);

        [[tabCert, isCert], [tabCard, !isCert]].forEach(function (pair) {
            var el = pair[0], active = pair[1];
            on.forEach(function (c)  { el.classList.toggle(c, active); });
            off.forEach(function (c) { el.classList.toggle(c, !active); });
            el.setAttribute('aria-selected', active ? 'true' : 'false');
        });

        // the claim form records which artefact is being requested
        var typeField = document.getElementById('claim-type');
        if (typeField) typeField.value = isCert ? 'certificate' : 'mediator_card';
    }

    document.querySelectorAll('[data-preview]').forEach(function (btn) {
        btn.addEventListener('click', function () { switchPreview(btn.dataset.preview); });
    });

    // ---- name format ---------------------------------------------------
    var NAME = {
        both: { cert: @json($honors->displayName('both')), card: @json($honors->cardName('both')) },
        bn:   { cert: @json($honors->displayName('bn')),   card: @json($honors->cardName('bn')) },
        en:   { cert: @json($honors->displayName('en')),   card: @json($honors->cardName('en')) }
    };

    function selectNameFormat(fmt) {
        document.querySelectorAll('[data-name-format]').forEach(function (btn) {
            var active = btn.dataset.nameFormat === fmt;
            btn.classList.toggle('bg-primary', active);
            btn.classList.toggle('text-on-primary', active);
            btn.classList.toggle('bg-surface-container', !active);
            btn.classList.toggle('text-on-surface-variant', !active);
        });
        var cert = document.querySelector('[data-cert-name]');
        var card = document.querySelector('[data-card-name]');
        if (cert && NAME[fmt]) cert.textContent = NAME[fmt].cert;
        if (card && NAME[fmt]) card.textContent = NAME[fmt].card;
        var field = document.getElementById('claim-name-format');
        if (field) field.value = fmt;
    }

    document.querySelectorAll('[data-name-format]').forEach(function (btn) {
        btn.addEventListener('click', function () { selectNameFormat(btn.dataset.nameFormat); });
    });

    // ---- delivery method ----------------------------------------------
    document.querySelectorAll('[data-method]').forEach(function (radio) {
        radio.addEventListener('change', function () {
            var method = radio.dataset.method;
            document.getElementById('claim-method').value = method;
            document.getElementById('dispatch-courier-box').style.opacity = method === 'courier' ? '1' : '0.85';
            document.getElementById('dispatch-hub-box').style.opacity = method === 'hub' ? '1' : '0.85';
            document.getElementById('address-field-block').style.display = method === 'courier' ? '' : 'none';
        });
    });

    // initial state from the server-rendered ?name= selection
    selectNameFormat(@json($nameFormat));
})();
</script>
@endpush
