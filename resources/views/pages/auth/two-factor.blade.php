@extends('layouts.app')

@section('title', 'Two-factor check · Hiba')

@section('content')
<div class="w-full max-w-lg mx-auto px-gutter-mobile lg:px-0 py-space-xl">
    <div class="rounded-2xl bg-surface-container-lowest shadow-sm p-space-lg">
        <span class="material-symbols-outlined text-primary text-[28px]">shield_lock</span>
        <h1 class="font-headline-sm text-headline-sm text-on-surface font-bold mt-2">Two-factor check required</h1>
        <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">অ্যাডমিন ও মেডিয়েটর অ্যাকাউন্টের জন্য অতিরিক্ত যাচাইকরণ বাধ্যতামূলক</p>

        <div class="mt-space-md rounded-xl bg-surface-container-low p-space-md">
            <p class="font-body-sm text-body-sm text-on-surface">
                A steward turned on <strong>mandatory two-factor authentication</strong> for
                {{ $user->role === 'member' ? 'mediator' : $user->role }} accounts.
            </p>
            <p class="font-body-sm text-body-sm text-on-surface-variant mt-2">
                This installation has <strong>no OTP transport wired</strong>, so no code has been sent
                — a {{ $otpLength }}-digit code with a {{ $otpTtl }}-minute life is configured, but
                nothing can deliver it yet.
            </p>
        </div>

        <div class="mt-space-md flex items-start gap-2 rounded-xl bg-error-container/70 p-space-md">
            <span class="material-symbols-outlined text-on-error-container text-[20px]">info</span>
            <div class="font-body-sm text-body-sm text-on-error-container">
                <p class="font-label-md text-label-md font-semibold">You cannot pass this screen yet</p>
                <p class="mt-1">
                    The verifier accepts nothing rather than accepting any code. To get back in, a
                    platform owner can sign in from a session that was already open, or turn
                    mandatory 2FA off under
                    <span class="font-mono text-[12px]">Admin → System Settings → Login &amp; authentication</span>.
                </p>
            </div>
        </div>

        <form method="POST" action="{{ route('2fa.verify') }}" class="mt-space-md flex flex-col gap-space-sm">
            @csrf
            <label for="code" class="font-label-md text-label-md text-on-surface font-semibold">Authentication code</label>
            <input id="code" name="code" inputmode="numeric" maxlength="{{ $otpLength }}" placeholder="{{ str_repeat('•', $otpLength) }}"
                   class="h-11 px-3 rounded-lg bg-surface-container-low font-mono tracking-[0.4em] text-body-md focus:outline-none focus:ring-2 focus:ring-primary/30"/>
            @error('code')<p class="font-label-sm text-label-sm text-error">{{ $message }}</p>@enderror

            <div class="flex items-center gap-2">
                <button class="flex-1 h-11 rounded-lg bg-primary text-on-primary font-label-lg text-label-lg">Verify</button>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="h-11 px-space-md rounded-lg bg-surface-container text-on-surface-variant font-label-lg text-label-lg">Sign out</button>
                </form>
            </div>
        </form>
    </div>
</div>
@endsection
