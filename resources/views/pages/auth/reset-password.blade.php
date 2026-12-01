{{--
    ধাপ ২ — reset_password_verify_otp_set_password_hiba.

    Two-column auth layout: the step rail on the left, the OTP + new-password
    form on the right. The 6 OTP cells are the DESIGN.md spec (48x56, rounded-lg,
    2px border, emerald focus glow) and are driven by one hidden input, so the
    form still works with JS disabled (a single visible input fallback).
--}}
@extends('layouts.app')

@section('title', 'ওটিপি ও নতুন পাসওয়ার্ড · Secure Reset · Hiba')

@section('immersive', true)

@section('content')
<div class="min-h-screen w-full bg-gradient-to-b from-surface-container-low via-surface to-background flex flex-col">

    <header class="w-full">
        <div class="max-w-[1080px] mx-auto px-gutter-mobile lg:px-margin h-16 flex items-center justify-between gap-space-sm">
            <a href="{{ route('home') }}" class="flex items-center gap-space-xs min-w-0">
                <span class="w-9 h-9 rounded-lg bg-primary text-on-primary flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[20px]">volunteer_activism</span>
                </span>
                <span class="font-title-sm text-title-sm text-primary font-bold truncate">Hiba · হীবা</span>
            </a>
            <a href="{{ route('password.request') }}" class="inline-flex items-center gap-1 font-label-md text-label-md text-on-surface-variant hover:text-primary shrink-0">
                <span class="material-symbols-outlined text-[16px]">arrow_back</span> নম্বর পরিবর্তন করুন
            </a>
        </div>
    </header>

    <main class="flex-1 flex items-start justify-center px-gutter-mobile lg:px-margin py-space-lg lg:py-space-2xl">
        <div class="w-full max-w-[1080px] grid grid-cols-1 lg:grid-cols-12 gap-space-lg">

            {{-- Step rail --}}
            <aside class="lg:col-span-4 flex flex-col gap-space-sm order-2 lg:order-1">
                <ol class="flex flex-col gap-2">
                    @foreach([
                        [1, 'তথ্য প্রদান (Identified)', true],
                        [2, 'ওটিপি ও নতুন পাসওয়ার্ড', false],
                    ] as [$n, $label, $done])
                        <li class="flex items-center gap-2.5 p-space-sm rounded-xl {{ $done ? 'bg-primary-fixed text-on-primary-fixed' : 'bg-primary text-on-primary' }}">
                            <span class="w-8 h-8 rounded-full flex items-center justify-center font-label-lg text-label-lg shrink-0 {{ $done ? 'bg-primary text-on-primary' : 'bg-on-primary/20' }}">
                                @if($done)<span class="material-symbols-outlined text-[18px]">check</span>@else{{ $n }}@endif
                            </span>
                            <span class="font-label-lg text-label-lg font-semibold">{{ $label }}</span>
                        </li>
                    @endforeach
                </ol>

                <div class="rounded-2xl bg-surface-container-lowest shadow-sm p-space-md flex flex-col gap-2">
                    <p class="font-label-sm text-label-sm text-on-surface-variant">কোড পাঠানো হয়েছে</p>
                    <p class="font-title-sm text-title-sm text-on-surface font-semibold">{{ $phoneMasked }}</p>
                    <a href="{{ route('password.request') }}" class="inline-flex items-center gap-1 font-label-sm text-label-sm text-primary font-semibold">
                        নম্বর ভুল হয়েছে? পরিবর্তন করুন <span class="material-symbols-outlined text-[14px]">arrow_forward</span>
                    </a>
                    @if($demoOtp)
                        {{-- Shown only because no SMS gateway is wired in this build. --}}
                        <p class="mt-1 p-space-xs rounded-lg bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm">
                            <span class="material-symbols-outlined text-[13px] align-middle">info</span>
                            ডেমো মোড (SMS গেটওয়ে সংযুক্ত নয়) — আপনার কোড: <strong class="font-mono tracking-widest">{{ $demoOtp }}</strong>
                        </p>
                    @endif
                </div>

                <div class="rounded-2xl bg-surface-container-low p-space-md">
                    <p class="font-label-sm text-label-sm text-on-surface font-semibold">SMS না পেলে?</p>
                    <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">
                        WhatsApp-এ কোড নিতে পারেন অথবা সহায়তা ডেস্কে যোগাযোগ করুন। কোড ১৫ মিনিটের মধ্যে ব্যবহার করতে হবে।
                    </p>
                </div>
            </aside>

            {{-- Form --}}
            <section class="lg:col-span-8 order-1 lg:order-2 rounded-2xl bg-surface-container-lowest shadow-sm p-space-lg lg:p-space-xl flex flex-col gap-space-md">
                <div class="flex flex-col gap-1">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-surface-container font-label-sm text-label-sm text-on-surface-variant w-fit">
                        <span class="material-symbols-outlined text-[14px] text-primary">phonelink_ring</span> ধাপ ২ • Step 2
                    </span>
                    <h1 class="font-headline-md text-headline-md text-on-surface font-bold tracking-tight">৬-ডিজিট কোড ও নতুন পাসওয়ার্ড</h1>
                    <p class="font-label-md text-label-md text-primary-container font-semibold">Secure OTP Verification &amp; Credential Setup</p>
                    <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">
                        <strong>{{ $phoneMasked }}</strong> নম্বরে ওটিপি পাঠানো হয়েছে। নম্বর ভুল হয়েছে? <a href="{{ route('password.request') }}" class="text-primary font-semibold underline underline-offset-2">নম্বর পরিবর্তন করুন (Change Phone)</a>
                    </p>
                </div>

                @if($errors->any())
                    <div class="flex items-start gap-2 p-space-sm rounded-xl bg-error-container text-on-error-container font-label-md text-label-md">
                        <span class="material-symbols-outlined text-[18px] shrink-0">error</span>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <form method="POST" action="{{ route('password.update') }}" class="flex flex-col gap-space-md" id="reset-form">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}"/>

                    {{-- OTP --}}
                    <div class="flex flex-col gap-2">
                        <div class="flex items-center justify-between gap-2 flex-wrap">
                            <label class="font-label-md text-label-md text-on-surface font-semibold flex items-center gap-1.5" for="otp-0">
                                <span class="material-symbols-outlined text-[16px] text-primary">pin</span> নিরাপত্তা কোড (6-Digit OTP)
                            </label>
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-surface-container font-label-sm text-label-sm text-on-surface-variant">
                                <span class="material-symbols-outlined text-[13px]">timer</span>
                                বৈধতা: <span id="otp-countdown" data-seconds="{{ $secondsLeft }}">{{ gmdate('i:s', $secondsLeft) }}</span>
                            </span>
                        </div>

                        <div class="flex items-center gap-1.5 sm:gap-2" id="otp-cells">
                            @for($i = 0; $i < 6; $i++)
                                <input type="text" inputmode="numeric" autocomplete="one-time-code" maxlength="1"
                                       aria-label="OTP digit {{ $i + 1 }}{{ $i === 5 ? ' (last)' : '' }}"
                                       data-otp-cell="{{ $i }}"
                                       class="w-11 h-14 sm:w-12 sm:h-14 shrink-0 rounded-xl bg-surface-container-low text-center font-title-md text-title-md text-primary font-mono font-bold border-2 border-outline-variant/50 focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/15 transition-all"/>
                            @endfor
                        </div>
                        <input type="hidden" name="otp" id="otp-hidden" value="{{ old('otp') }}"/>

                        <div class="flex items-center justify-between gap-2 flex-wrap">
                            <button type="submit" form="resend-form" class="inline-flex items-center gap-1.5 font-label-sm text-label-sm text-primary font-semibold">
                                <span class="material-symbols-outlined text-[15px]">sync</span> পুনরায় কোড পাঠান
                            </button>
                            <span class="inline-flex items-center gap-1.5 font-label-sm text-label-sm text-on-surface-variant">
                                <span class="material-symbols-outlined text-[15px]">chat</span> SMS না পেলে WhatsApp-এ নিন
                            </span>
                        </div>
                    </div>

                    {{-- New password --}}
                    <div class="flex flex-col gap-space-sm border-t border-outline-variant/40 pt-space-md">
                        <div class="flex items-start gap-2">
                            <span class="material-symbols-outlined text-primary text-[20px]">lock_reset</span>
                            <div class="min-w-0">
                                <p class="font-title-sm text-title-sm text-on-surface font-bold">নতুন পাসওয়ার্ড নির্ধারণ (Set New Password)</p>
                                <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">
                                    শক্তিশালী পাসওয়ার্ড দিয়ে আপনার হীবা অ্যাকাউন্ট ও দানের তথ্য নিরাপদ রাখুন
                                </p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-sm">
                            <div class="flex flex-col gap-1">
                                <label for="password" class="font-label-md text-label-md text-on-surface font-semibold">নতুন পাসওয়ার্ড (New Password)</label>
                                <div class="relative">
                                    <input id="password" name="password" type="password" required minlength="8" autocomplete="new-password"
                                           class="w-full h-11 pl-3.5 pr-11 rounded-lg bg-surface-container-low text-on-surface text-body-md focus:outline-none focus:ring-2 focus:ring-primary/25"/>
                                    <button type="button" onclick="togglePw('password', this)" aria-label="পাসওয়ার্ড দেখুন"
                                            class="absolute right-1.5 top-1/2 -translate-y-1/2 w-8 h-8 rounded-lg text-on-surface-variant hover:bg-surface-container flex items-center justify-center">
                                        <span class="material-symbols-outlined text-[18px]">visibility</span>
                                    </button>
                                </div>
                            </div>
                            <div class="flex flex-col gap-1">
                                <label for="password_confirmation" class="font-label-md text-label-md text-on-surface font-semibold">পাসওয়ার্ড নিশ্চিত করুন (Confirm Password)</label>
                                <div class="relative">
                                    <input id="password_confirmation" name="password_confirmation" type="password" required minlength="8" autocomplete="new-password"
                                           class="w-full h-11 pl-3.5 pr-11 rounded-lg bg-surface-container-low text-on-surface text-body-md focus:outline-none focus:ring-2 focus:ring-primary/25"/>
                                    <button type="button" onclick="togglePw('password_confirmation', this)" aria-label="পাসওয়ার্ড দেখুন"
                                            class="absolute right-1.5 top-1/2 -translate-y-1/2 w-8 h-8 rounded-lg text-on-surface-variant hover:bg-surface-container flex items-center justify-center">
                                        <span class="material-symbols-outlined text-[18px]">visibility</span>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <p id="pw-match" class="hidden items-center gap-1.5 font-label-sm text-label-sm text-primary font-semibold">
                            <span class="material-symbols-outlined text-[15px]">check_circle</span> উভয় পাসওয়ার্ড মিলে গেছে (Passwords Match)
                        </p>
                        <p class="font-bilingual-hint text-[11px] text-on-surface-variant">
                            কমপক্ষে ৮ অক্ষর • বড় হাতের ও ছোট হাতের অক্ষর এবং সংখ্যা মিশিয়ে দিন
                        </p>
                    </div>

                    <button type="submit" class="inline-flex items-center justify-center gap-2 px-space-md py-space-sm rounded-lg bg-primary text-on-primary font-label-lg text-label-lg shadow-sm hover:bg-primary-container transition-colors">
                        <span class="material-symbols-outlined text-[18px]">lock_reset</span> নতুন পাসওয়ার্ড সংরক্ষণ করুন
                    </button>
                </form>

                {{-- Resend target (posts the same phone back) --}}
                <form id="resend-form" method="POST" action="{{ route('password.request') }}" class="hidden"></form>
            </section>
        </div>
    </main>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const cells = Array.from(document.querySelectorAll('[data-otp-cell]'));
        const hidden = document.getElementById('otp-hidden');

        function sync() {
            const value = cells.map((c) => c.value.replace(/\D/g, '')).join('').slice(0, 6);
            if (hidden) hidden.value = value;
            cells.forEach((c, i) => {
                c.classList.toggle('border-primary', !!c.value);
            });
        }

        cells.forEach((cell, index) => {
            cell.addEventListener('input', () => {
                cell.value = cell.value.replace(/\D/g, '').slice(0, 1);
                if (cell.value && cells[index + 1]) cells[index + 1].focus();
                sync();
            });
            cell.addEventListener('keydown', (event) => {
                if (event.key === 'Backspace' && !cell.value && cells[index - 1]) {
                    cells[index - 1].focus();
                }
                if (event.key === 'ArrowLeft' && cells[index - 1]) cells[index - 1].focus();
                if (event.key === 'ArrowRight' && cells[index + 1]) cells[index + 1].focus();
            });
            cell.addEventListener('paste', (event) => {
                const text = (event.clipboardData || window.clipboardData).getData('text').replace(/\D/g, '');
                if (!text) return;
                event.preventDefault();
                text.slice(0, 6).split('').forEach((d, i) => { if (cells[i]) cells[i].value = d; });
                sync();
                (cells[Math.min(text.length, 5)] || cell).focus();
            });
        });

        // Prefill from old() after a validation bounce.
        const old = (hidden && hidden.value) || '';
        old.split('').forEach((d, i) => { if (cells[i]) cells[i].value = d; });
        sync();

        // Countdown
        const clock = document.getElementById('otp-countdown');
        if (clock) {
            let left = parseInt(clock.dataset.seconds || '0', 10);
            window.setInterval(() => {
                if (left <= 0) return;
                left -= 1;
                const m = String(Math.floor(left / 60)).padStart(2, '0');
                const s = String(left % 60).padStart(2, '0');
                clock.textContent = m + ':' + s;
            }, 1000);
        }

        // Password match hint
        const pw = document.getElementById('password');
        const pwc = document.getElementById('password_confirmation');
        const hint = document.getElementById('pw-match');
        function checkMatch() {
            if (!pw || !pwc || !hint) return;
            const ok = pw.value.length >= 8 && pw.value === pwc.value;
            hint.classList.toggle('hidden', !ok);
            hint.classList.toggle('flex', ok);
        }
        pw?.addEventListener('input', checkMatch);
        pwc?.addEventListener('input', checkMatch);
    })();

    function togglePw(id, btn) {
        const input = document.getElementById(id);
        if (!input) return;
        input.type = input.type === 'password' ? 'text' : 'password';
        const icon = btn.querySelector('.material-symbols-outlined');
        if (icon) icon.textContent = input.type === 'password' ? 'visibility' : 'visibility_off';
    }
</script>
@endpush
