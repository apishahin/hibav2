@extends('layouts.app')

@section('title', 'Handover Verification · Hiba')

@section('content')
<div class="flex flex-col w-full pb-6 space-y-space-md">
<!-- Hub & Rendezvous Status Banner -->
<section class="bg-surface-container-low rounded-xl p-space-md shadow-sm space-y-space-xs">
<div class="flex items-center justify-between gap-space-xs">
<div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-primary-container/15 text-primary">
<span class="w-2 h-2 rounded-full bg-primary animate-pulse"></span>
<span class="font-label-md text-label-md font-semibold tracking-wide uppercase">LIVE AT HUB • টেবিল ৪ রবীন্দ্র সরোবর</span>
</div>
<span class="font-label-sm text-label-sm text-secondary font-medium bg-secondary-fixed/50 px-2 py-0.5 rounded-full flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">schedule</span> 18m left
      </span>
</div>
<div class="pt-1">
<h2 class="font-title-sm text-title-sm text-on-surface flex items-center gap-1.5">
        Handover Active • Table #4
      </h2>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5 leading-snug">
        Inspect the item together with Nusrat Jahan, then enter the 6-digit confirmation code displayed on her Hiba pass.
      </p>
</div>
</section>
<!-- Item & Donor Snapshot Card -->
<section class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm space-y-space-sm">
<div class="flex items-start gap-space-sm">
<div class="w-20 h-20 rounded-lg overflow-hidden flex-shrink-0 bg-surface-container">
<img alt="A warm natural light photograph of a handcrafted solid baby wooden convertible crib resting gently on a clean minimal floor, warm emerald and honey amber highlights, peaceful domes" class="w-full h-full object-cover" data-alt="A warm natural light photograph of a handcrafted solid baby wooden convertible crib resting gently on a clean minimal floor, warm emerald and honey amber highlights, peaceful domestic mutual aid aesthetic." src="/images/48138a217221.jpg"/>
</div>
<div class="flex-1 min-w-0">
<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-primary-fixed/60 text-on-primary-fixed-variant font-label-sm text-label-sm font-semibold mb-1">
<span class="material-symbols-outlined text-[13px]">volunteer_activism</span>
          ৳0 Zero-Money Gift • নাগরিক উপহার
        </span>
<h3 class="font-title-sm text-title-sm text-on-surface truncate">
          Baby Wooden Convertible Crib
        </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant truncate">
          শিশুর কাঠের সুন্দর দোলনা ও খাট
        </p>
</div>
</div>
<!-- People Involved: Donor & Mediator -->
<div class="space-y-space-xs pt-1">
<!-- Donor -->
<div class="flex items-center justify-between bg-surface-container-low/70 rounded-lg px-3 py-2">
<div class="flex items-center gap-2.5 min-w-0">
<div class="w-8 h-8 rounded-full bg-secondary-fixed-dim/60 text-on-secondary-fixed flex items-center justify-center font-title-sm text-title-sm font-semibold flex-shrink-0">
            NJ
          </div>
<div class="flex flex-col min-w-0">
<div class="flex items-center gap-1">
<span class="font-label-lg text-label-lg font-semibold text-on-surface truncate">Nusrat Jahan</span>
<span class="material-symbols-outlined text-[16px] text-primary" title="Verified Giver">check_circle</span>
</div>
<span class="font-label-sm text-label-sm text-on-surface-variant">Ward 15 Trustee • 42 gifts shared</span>
</div>
</div>
<span class="font-label-sm text-label-sm px-2 py-0.5 rounded-full bg-secondary-fixed/50 text-secondary font-medium">Giver</span>
</div>
<!-- Mediator -->
<div class="flex items-center justify-between bg-surface-container-low/70 rounded-lg px-3 py-2">
<div class="flex items-center gap-2.5 min-w-0">
<div class="w-8 h-8 rounded-full bg-primary-fixed/80 text-on-primary-fixed flex items-center justify-center flex-shrink-0">
<span class="material-symbols-outlined text-[18px]">verified_user</span>
</div>
<div class="flex flex-col min-w-0">
<span class="font-label-lg text-label-lg font-semibold text-on-surface truncate">Tanvir Hasan</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">On-Site Steward • #HIB-MED-204</span>
</div>
</div>
<span class="font-label-sm text-label-sm px-2 py-0.5 rounded-full bg-primary-container/10 text-primary font-medium">At Table #4</span>
</div>
</div>
</section>
<!-- Dignified Physical Inspection Checklist -->
<section class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm space-y-space-sm">
<div class="flex items-center justify-between">
<h3 class="font-title-sm text-title-sm text-on-surface flex items-center gap-1.5">
<span class="material-symbols-outlined text-[18px] text-primary">fact_check</span>
        Physical Dignity &amp; Condition Check
      </h3>
<span class="font-label-sm text-label-sm text-primary font-medium">2 of 2 Verified</span>
</div>
<div class="space-y-2">
<div class="flex items-start gap-2.5 p-2.5 rounded-lg bg-surface-container-low">
<span class="material-symbols-outlined text-primary text-[20px] flex-shrink-0 mt-0.5">check_box</span>
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface font-semibold">Hardware &amp; Wooden Parts Inspected</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">নাট-বল্টু ও কাঠের অবস্থা স্বচক্ষে পরীক্ষা করা হয়েছে</span>
</div>
</div>
<div class="flex items-start gap-2.5 p-2.5 rounded-lg bg-surface-container-low">
<span class="material-symbols-outlined text-primary text-[20px] flex-shrink-0 mt-0.5">check_box</span>
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface font-semibold">100% Free Mutual Aid • No Tips Requested</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">কোনো আর্থিক লেনদেন বা বকশিশের দাবি নেই</span>
</div>
</div>
</div>
<p class="font-label-sm text-label-sm text-on-surface-variant bg-surface-container/50 px-3 py-2 rounded-lg leading-relaxed flex items-center gap-1.5">
<span class="material-symbols-outlined text-[16px] text-primary flex-shrink-0">spa</span>
<span>Hiba guarantees unconditional dignity. Please inspect without feeling pressured or rushed.</span>
</p>
</section>
<!-- 6-Digit PIN Display & Camera Action -->
<section class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm space-y-space-md">
<div class="flex items-center justify-between">
<div>
<h3 class="font-title-sm text-title-sm text-on-surface">Enter Handover PIN</h3>
<p class="font-label-sm text-label-sm text-on-surface-variant">৬-ডিজিটের কোড দিন • Ask Nusrat for code</p>
</div>
<button class="flex items-center gap-1 px-3 py-1.5 rounded-full bg-surface-container text-on-surface-variant hover:bg-surface-container-high transition-colors text-label-sm font-label-sm" id="qr-scan-btn" type="button">
<span class="material-symbols-outlined text-[16px] text-primary">qr_code_scanner</span>
<span>Scan QR</span>
</button>
</div>
<!-- 6 Input Monospace Slots -->
<div class="grid grid-cols-6 gap-2 pt-1" id="pin-display-group">
@for($i = 0; $i < 6; $i++)
    <div class="pin-slot h-14 rounded-lg bg-surface-container-low flex items-center justify-center font-headline-md text-headline-md font-bold text-primary transition-all duration-150" data-index="{{ $i }}">
        <span class="pin-cursor w-2.5 h-6 rounded-full bg-primary animate-pulse {{ $i === 0 ? '' : 'hidden' }}"></span>
    </div>
@endfor
</div>
<input type="hidden" name="pin" id="pin-value" value="" form="pin-form"/>
<p class="font-bilingual-hint text-bilingual-hint text-center text-on-surface-variant">
    কোডটি দাতার হাতের পাস দেখে নিন • Ask the donor to read it aloud
</p>
@error('pin')
    <p class="font-body-sm text-body-sm text-error text-center bg-error-container rounded-lg py-2 px-3">{{ $message }}</p>
@enderror
<form method="POST" action="{{ route('handovers.verify', $handover) }}" id="pin-form" class="flex flex-col gap-space-md">
@csrf
<!-- Custom Numeric Keypad -->
<div class="grid grid-cols-3 gap-2 pt-2 select-none" id="keypad">
<button class="key-btn h-12 rounded-xl bg-surface-container-low active:bg-surface-container-highest transition flex flex-col items-center justify-center" data-key="1" type="button">
<span class="font-title-md text-title-md text-on-surface leading-none">1</span>
<span class="font-label-sm text-[10px] text-on-surface-variant opacity-60 leading-none mt-0.5"> </span>
</button>
<button class="key-btn h-12 rounded-xl bg-surface-container-low active:bg-surface-container-highest transition flex flex-col items-center justify-center" data-key="2" type="button">
<span class="font-title-md text-title-md text-on-surface leading-none">2</span>
<span class="font-label-sm text-[10px] text-on-surface-variant leading-none mt-0.5">ABC</span>
</button>
<button class="key-btn h-12 rounded-xl bg-surface-container-low active:bg-surface-container-highest transition flex flex-col items-center justify-center" data-key="3" type="button">
<span class="font-title-md text-title-md text-on-surface leading-none">3</span>
<span class="font-label-sm text-[10px] text-on-surface-variant leading-none mt-0.5">DEF</span>
</button>
<button class="key-btn h-12 rounded-xl bg-surface-container-low active:bg-surface-container-highest transition flex flex-col items-center justify-center" data-key="4" type="button">
<span class="font-title-md text-title-md text-on-surface leading-none">4</span>
<span class="font-label-sm text-[10px] text-on-surface-variant leading-none mt-0.5">GHI</span>
</button>
<button class="key-btn h-12 rounded-xl bg-surface-container-low active:bg-surface-container-highest transition flex flex-col items-center justify-center" data-key="5" type="button">
<span class="font-title-md text-title-md text-on-surface leading-none">5</span>
<span class="font-label-sm text-[10px] text-on-surface-variant leading-none mt-0.5">JKL</span>
</button>
<button class="key-btn h-12 rounded-xl bg-surface-container-low active:bg-surface-container-highest transition flex flex-col items-center justify-center" data-key="6" type="button">
<span class="font-title-md text-title-md text-on-surface leading-none">6</span>
<span class="font-label-sm text-[10px] text-on-surface-variant leading-none mt-0.5">MNO</span>
</button>
<button class="key-btn h-12 rounded-xl bg-surface-container-low active:bg-surface-container-highest transition flex flex-col items-center justify-center" data-key="7" type="button">
<span class="font-title-md text-title-md text-on-surface leading-none">7</span>
<span class="font-label-sm text-[10px] text-on-surface-variant leading-none mt-0.5">PQRS</span>
</button>
<button class="key-btn h-12 rounded-xl bg-surface-container-low active:bg-surface-container-highest transition flex flex-col items-center justify-center" data-key="8" type="button">
<span class="font-title-md text-title-md text-on-surface leading-none">8</span>
<span class="font-label-sm text-[10px] text-on-surface-variant leading-none mt-0.5">TUV</span>
</button>
<button class="key-btn h-12 rounded-xl bg-surface-container-low active:bg-surface-container-highest transition flex flex-col items-center justify-center" data-key="9" type="button">
<span class="font-title-md text-title-md text-on-surface leading-none">9</span>
<span class="font-label-sm text-[10px] text-on-surface-variant leading-none mt-0.5">WXYZ</span>
</button>
<button class="key-btn h-12 rounded-xl bg-surface-container-low active:bg-surface-container-highest transition flex items-center justify-center text-on-surface-variant" data-key="qr" type="button">
<span class="material-symbols-outlined text-[22px]">photo_camera</span>
</button>
<button class="key-btn h-12 rounded-xl bg-surface-container-low active:bg-surface-container-highest transition flex flex-col items-center justify-center" data-key="0" type="button">
<span class="font-title-md text-title-md text-on-surface leading-none">0</span>
<span class="font-label-sm text-[10px] text-on-surface-variant leading-none mt-0.5">+</span>
</button>
<button class="key-btn h-12 rounded-xl bg-surface-container-low active:bg-surface-container-highest transition flex items-center justify-center text-on-surface-variant" data-key="backspace" type="button">
<span class="material-symbols-outlined text-[22px]">backspace</span>
</button>
</div>
</section>
<!-- Mediator Offline Fallback Support -->
<section class="bg-surface-container-low rounded-xl p-space-md space-y-space-xs">
<div class="flex items-start gap-2.5">
<div class="w-8 h-8 rounded-full bg-surface-container flex items-center justify-center flex-shrink-0 text-on-surface-variant">
<span class="material-symbols-outlined text-[18px]">wifi_off</span>
</div>
<div class="flex-1 min-w-0">
<h4 class="font-title-sm text-title-sm text-on-surface">Weak signal by the lake? (নেটওয়ার্ক সমস্যা?)</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">
          Mediator Tanvir can stamp your handover via offline SMS verification token.
        </p>
<button class="mt-2 text-primary font-label-md text-label-md font-semibold flex items-center gap-1 hover:underline" type="button">
<span>Request Mediator Assistance</span>
<span class="material-symbols-outlined text-[16px]">support_agent</span>
</button>
</div>
</div>
</section>
<!-- Sticky Handover Confirmation CTA -->
<section class="sticky bottom-0 bg-surface/95 backdrop-blur-md pt-2 pb-1 space-y-2">
<button class="w-full py-3.5 px-4 rounded-xl bg-primary text-on-primary font-title-sm text-title-sm flex items-center justify-center gap-2 shadow-md hover:bg-primary-container active:scale-[0.99] transition-all" id="complete-handover-btn" type="submit">
<span>Verify PIN &amp; Complete Handover</span>
<span class="material-symbols-outlined text-[20px]">arrow_forward</span>
</button>
</form>
<div class="flex items-center justify-center gap-1 text-on-surface-variant">
<span class="material-symbols-outlined text-[14px]">lock</span>
<p class="font-label-sm text-label-sm text-center">
        Personal contact numbers &amp; home addresses remain strictly private.
      </p>
</div>
</section>
</div>
@push('scripts')
<script>
(function () {
    var input  = document.getElementById('pin-value');
    var slots  = Array.prototype.slice.call(document.querySelectorAll('.pin-slot'));
    var form   = document.getElementById('pin-form');
    var confirm= document.getElementById('complete-handover-btn');
    var qrBtn  = document.getElementById('qr-scan-btn');
    var value  = '';

    function paint() {
        slots.forEach(function (slot, i) {
            var digit = value[i];
            slot.textContent = '';
            if (digit) {
                var span = document.createElement('span');
                span.textContent = digit;
                slot.appendChild(span);
                slot.classList.add('bg-surface-container-high', 'shadow-sm');
            } else {
                slot.classList.remove('bg-surface-container-high', 'shadow-sm');
                // blinking cursor only on the next empty slot
                if (i === value.length) {
                    var cur = document.createElement('span');
                    cur.className = 'pin-cursor w-2.5 h-6 rounded-full bg-primary animate-pulse';
                    slot.appendChild(cur);
                }
            }
        });
        input.value = value;
        var ready = value.length === 6;
        confirm.className = confirm.className
            .replace(ready ? ' opacity-50 cursor-not-allowed' : '', '')
            .trim();
        if (!ready) confirm.classList.add('opacity-50', 'cursor-not-allowed');
        else confirm.classList.remove('opacity-50', 'cursor-not-allowed');
    }

    function push(d) { if (value.length < 6) { value += d; paint(); } }
    function pop()   { value = value.slice(0, -1); paint(); }

    Array.prototype.forEach.call(document.querySelectorAll('.key-btn'), function (btn) {
        btn.addEventListener('click', function () {
            var key = btn.dataset.key;
            if (key === 'backspace') { pop(); return; }
            if (key === 'qr') {
                // the photo_camera key on the keypad mirrors the "Scan QR" action
                window.location.href = '{{ route('handovers.scan', $handover) }}';
                return;
            }
            if (/^[0-9]$/.test(key || '')) { push(key); }
        });
    });

    if (qrBtn) {
        qrBtn.addEventListener('click', function () {
            window.location.href = '{{ route('handovers.scan', $handover) }}';
        });
    }

    // physical keyboard support
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Backspace') { pop(); e.preventDefault(); }
        else if (/^[0-9]$/.test(e.key)) { push(e.key); }
        else if (e.key === 'Enter' && value.length === 6) { form.requestSubmit(); }
    });

    form.addEventListener('submit', function (e) {
        if (value.length !== 6) { e.preventDefault(); }
    });

    paint();
})();
</script>
@endpush
@endsection
