{{--
    ব্যক্তিগত তথ্য ও ছদ্মনাম (Civic Persona & Privacy) —
    user_profile_account_settings_responsive_hiba.

    Three numbered blocks on one responsive page:
      01 · Civic Identity      — display persona, ward + safe hub, privacy-safe phone
      02 · Reciprocal Ledger   — gifts given / received / wished, karma
      03 · Security            — password change
    Every figure comes from the member's own records.
--}}
@extends('layouts.app')

@section('title', 'ব্যক্তিগত তথ্য ও ছদ্মনাম · Civic Persona · Hiba')

@section('content')
@php
    $block = 'rounded-2xl bg-surface-container-lowest shadow-sm p-space-md lg:p-space-lg flex flex-col gap-space-sm';
    $label = 'font-label-md text-label-md text-on-surface font-semibold';
    $field = 'w-full h-11 px-3.5 rounded-lg bg-surface-container-low text-on-surface text-body-md focus:outline-none focus:ring-2 focus:ring-primary/25 placeholder:text-outline';
    $hint = 'font-bilingual-hint text-[11px] text-on-surface-variant';
    $maskedPhone = $member->phone
        ? substr($member->phone, 0, 6).'XXXXXX'
        : '+880 1712-XXXXXX';
@endphp

<div class="flex flex-col w-full">
    <div class="max-w-[1080px] w-full mx-auto px-gutter-mobile lg:px-margin py-space-xl flex flex-col gap-space-md">

        {{-- Breadcrumb --}}
        <nav class="flex items-center gap-space-xs text-on-surface-variant font-label-md text-label-md flex-wrap">
            <a class="hover:text-primary transition-colors flex items-center gap-1" href="{{ route('profile.show') }}">
                <span class="material-symbols-outlined text-[16px]">person</span> প্রোফাইল
            </a>
            <span class="material-symbols-outlined text-[14px]">chevron_right</span>
            <span class="text-primary font-semibold">ব্যক্তিগত তথ্য ও ছদ্মনাম (Civic Persona &amp; Privacy)</span>
        </nav>

        {{-- Identity card --}}
        <section class="relative overflow-hidden rounded-2xl bg-surface-container-lowest shadow-sm p-space-md lg:p-space-lg">
            <div class="absolute -right-12 -top-12 w-48 h-48 rounded-full bg-primary-fixed/30 blur-3xl pointer-events-none"></div>
            <div class="relative z-10 flex flex-col sm:flex-row sm:items-center gap-space-md">
                <div class="relative shrink-0">
                    <div class="w-16 h-16 rounded-full bg-primary-container text-on-primary flex items-center justify-center font-title-md text-title-md">
                        {{ $member->avatarGlyph() }}
                    </div>
                    <span class="absolute -bottom-1 -right-1 w-6 h-6 rounded-full bg-primary text-on-primary flex items-center justify-center ring-2 ring-surface-container-lowest">
                        <span class="material-symbols-outlined text-[14px]">verified</span>
                    </span>
                </div>
                <div class="min-w-0 flex-1">
                    <h1 class="font-title-md text-title-md text-on-surface font-bold truncate">{{ $member->name }}</h1>
                    <p class="font-label-sm text-label-sm text-on-surface-variant flex items-center gap-1 min-w-0">
                        <span class="material-symbols-outlined text-[14px] text-primary shrink-0">location_on</span>
                        <span class="truncate">{{ $member->area ?? 'ঢাকা' }}{{ $ward ? ' • '.$ward->name_en : '' }}</span>
                    </p>
                    {{-- The account screen is where a member checks who they are; the address they sign
                         in with belongs here too, read-only beside the phone (which is masked below
                         because it is shared, while this one never leaves the account). --}}
                    <p class="font-label-sm text-label-sm text-on-surface-variant flex items-center gap-1 min-w-0 mt-0.5" data-account-email>
                        <span class="material-symbols-outlined text-[14px] text-primary shrink-0">alternate_email</span>
                        <span class="truncate font-mono text-[12px]">{{ $member->email }}</span>
                    </p>
                    <div class="flex flex-wrap items-center gap-1.5 mt-1.5">
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm">
                            <span class="material-symbols-outlined text-[13px]">shield_lock</span> পরিচয় সুরক্ষিত (Anonymous Hash Active)
                        </span>
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-surface-container font-label-sm text-label-sm text-on-surface-variant">
                            <span class="material-symbols-outlined text-[13px] text-secondary">workspace_premium</span> Verified Neighbor
                        </span>
                    </div>
                </div>
                <div class="flex flex-col gap-2 sm:items-end shrink-0">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-surface-container-low font-label-sm text-label-sm text-on-surface">
                        <span class="material-symbols-outlined text-[14px] text-primary">eco</span> {{ $ledger['tier'] }}
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm font-semibold">
                        <span class="material-symbols-outlined text-[14px]">auto_awesome</span> {{ $ledger['karma'] }} Karma Points
                    </span>
                    <div class="flex gap-1.5">
                        <a href="{{ route('profile.show') }}" class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-primary text-on-primary font-label-sm text-label-sm">
                            <span class="material-symbols-outlined text-[14px]">edit</span> প্রোফাইল দেখুন
                        </a>
                        <a href="#security" class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-surface-container font-label-sm text-label-sm text-on-surface">
                            <span class="material-symbols-outlined text-[14px]">lock</span> পাসওয়ার্ড ও নিরাপত্তা
                        </a>
                    </div>
                </div>
            </div>
        </section>

        @if(session('status'))
            <div class="flex items-center gap-2 p-space-sm rounded-xl bg-primary-fixed/50 text-on-primary-fixed font-label-md text-label-md">
                <span class="material-symbols-outlined text-[18px]">check_circle</span> {{ session('status') }}
            </div>
        @endif

        @if($errors->any())
            <div class="flex items-start gap-2 p-space-sm rounded-xl bg-error-container text-on-error-container font-label-md text-label-md">
                <span class="material-symbols-outlined text-[18px] shrink-0">error</span>
                <ul class="list-disc pl-4">
                    @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </div>
        @endif

        {{-- 01 Civic identity --}}
        <section class="{{ $block }}">
            <div class="flex items-center gap-2">
                <span class="px-2 py-0.5 rounded-full bg-primary/10 text-primary font-label-sm text-label-sm font-semibold">01 • Civic Identity</span>
                <h2 class="font-title-sm text-title-sm text-on-surface font-bold">ব্যক্তিগত তথ্য ও ছদ্মনাম</h2>
            </div>
            <p class="{{ $hint }}">
                প্রতিবেশীদের সাথে নিরাপদ লেনদেনের জন্য আপনার ছদ্মনাম ও ওয়ার্ড নির্ধারণ করুন।
            </p>

            <form method="POST" action="{{ route('profile.account.save') }}" class="flex flex-col gap-space-sm">
                @csrf

                <div class="flex flex-col gap-1">
                    <label for="name" class="{{ $label }}">ছদ্মনাম নির্বাচন (Display Persona)</label>
                    <input id="name" name="name" list="persona-options" required maxlength="60"
                           value="{{ old('name', $member->name) }}" class="{{ $field }}"/>
                    <datalist id="persona-options">
                        @foreach($personaOptions as $persona)
                            <option value="{{ $persona }}"></option>
                        @endforeach
                    </datalist>
                    <div class="flex flex-wrap gap-1.5 pt-1">
                        @foreach($personaOptions as $persona)
                            <button type="button"
                                    onclick="document.getElementById('name').value = @js($persona)"
                                    class="px-2.5 py-1 rounded-full bg-surface-container font-label-sm text-label-sm text-on-surface-variant hover:bg-primary-fixed hover:text-on-primary-fixed transition-colors">
                                {{ $persona }}
                            </button>
                        @endforeach
                    </div>
                    <p class="{{ $hint }}">পাবলিক ফিডে আপনার আসল নামের বদলে এই ছদ্মনাম দেখাবে।</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-sm">
                    <div class="flex flex-col gap-1">
                        <label for="ward_id" class="{{ $label }}">ওয়ার্ড ও সেফ হাব (Ward &amp; Safe Hub)</label>
                        <div class="relative">
                            <select id="ward_id" name="ward_id" class="w-full h-11 pl-3.5 pr-9 rounded-lg bg-surface-container-low text-on-surface text-body-md appearance-none focus:outline-none focus:ring-2 focus:ring-primary/25">
                                <option value="">ওয়ার্ড নির্বাচন করুন</option>
                                @foreach($wards as $option)
                                    <option value="{{ $option->id }}" @selected((int) old('ward_id', $member->ward_id) === $option->id)>
                                        {{ $option->name_en }}{{ $option->safeHubs->first() ? ' • '.$option->safeHubs->first()->name_en : '' }}
                                    </option>
                                @endforeach
                            </select>
                            <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-on-surface-variant pointer-events-none text-[18px]">expand_more</span>
                        </div>
                        <p class="{{ $hint }}">উপহার হস্তান্তরের জন্য নিকটস্থ নিরাপদ হাব।</p>
                    </div>

                    <div class="flex flex-col gap-1">
                        <label for="phone" class="{{ $label }}">ফোন নম্বর (গোপনীয়)</label>
                        <input id="phone" name="phone" type="tel" maxlength="20"
                               value="{{ old('phone', $member->phone ?? '') }}"
                               placeholder="+880 1712-XXXXXX" class="{{ $field }}"/>
                        <p class="{{ $hint }}">কখনোই পাবলিকলি দেখানো হবে না • শুধুমাত্র ৬-ডিজিট OTP যাচাইয়ের জন্য ব্যবহৃত হয়।</p>
                    </div>
                </div>

                <div class="flex flex-col gap-1">
                    <span class="{{ $label }}">এলাকা (Neighbourhood)</span>
                    @if(! $member->location_id)
                        {{-- ধাপ E: the member's saved text has no node behind it, so nothing in the
                             app will claim a distance for them until they pick one here (or a
                             steward maps it from /admin/locations). --}}
                        <span class="inline-flex items-start gap-1.5 px-2.5 py-1.5 rounded-lg bg-tertiary-container/30 text-on-tertiary-container font-body-sm text-body-sm">
                            <span class="material-symbols-outlined text-[16px] shrink-0 mt-[1px]">help</span>
                            <span>আপনার লেখা এলাকা (“{{ $member->area ?: '—' }}”) কোনো এলাকার সাথে মেলেনি। নিচে একবার বেছে নিলেই দূরত্ব ও খোঁজা ঠিক হয়ে যাবে।</span>
                        </span>
                    @endif
                    {{-- ধাপ B: the same tree as the gift form. `area` still posts (a member may
                         keep a landmark name), but the tree node is what distances use. --}}
                    <x-location-picker :chain="\App\Support\LocationPicker::chainFor(null, $member)" />
                    <input id="area" name="area" type="text" maxlength="60" value="{{ old('area', $member->area) }}"
                           placeholder="ধানমন্ডি ২৭ (ঐচ্ছিক / optional)" class="{{ $field }}"/>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-2 pt-space-xs">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm">
                        <span class="material-symbols-outlined text-[14px]">lock</span> এনক্রিপ্টেড · {{ $maskedPhone }}
                    </span>
                    <button type="submit" class="inline-flex items-center gap-2 px-space-md py-space-sm rounded-lg bg-primary text-on-primary font-label-lg text-label-lg">
                        <span class="material-symbols-outlined text-[18px]">save</span> পরিবর্তন সংরক্ষণ করুন
                    </button>
                </div>
            </form>
        </section>

        {{-- 02 Reciprocal ledger --}}
        <section class="{{ $block }}">
            <div class="flex items-center gap-2">
                <span class="px-2 py-0.5 rounded-full bg-primary/10 text-primary font-label-sm text-label-sm font-semibold">02 • Reciprocal Ledger</span>
                <h2 class="font-title-sm text-title-sm text-on-surface font-bold">আমার উপহার ও উইশলিস্ট ইতিহাস</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-space-sm">
                <a href="{{ route('profile.show') }}" class="flex items-center gap-2.5 p-space-sm rounded-xl bg-surface-container-low hover:bg-surface-container transition-colors">
                    <span class="w-9 h-9 rounded-lg bg-surface-container-lowest flex items-center justify-center text-primary shrink-0">
                        <span class="material-symbols-outlined text-[18px]">volunteer_activism</span>
                    </span>
                    <span class="min-w-0">
                        <span class="block font-headline-sm text-headline-sm text-on-surface font-bold leading-none">{{ $ledger['given'] }}</span>
                        <span class="block font-label-sm text-label-sm text-on-surface-variant">প্রদত্ত উপহার</span>
                    </span>
                </a>
                <a href="{{ route('requests.index') }}" class="flex items-center gap-2.5 p-space-sm rounded-xl bg-surface-container-low hover:bg-surface-container transition-colors">
                    <span class="w-9 h-9 rounded-lg bg-surface-container-lowest flex items-center justify-center text-primary shrink-0">
                        <span class="material-symbols-outlined text-[18px]">redeem</span>
                    </span>
                    <span class="min-w-0">
                        <span class="block font-headline-sm text-headline-sm text-on-surface font-bold leading-none">{{ $ledger['received'] }}</span>
                        <span class="block font-label-sm text-label-sm text-on-surface-variant">গৃহীত উপহার</span>
                    </span>
                </a>
                <a href="{{ route('requests.index') }}" class="flex items-center gap-2.5 p-space-sm rounded-xl bg-surface-container-low hover:bg-surface-container transition-colors">
                    <span class="w-9 h-9 rounded-lg bg-surface-container-lowest flex items-center justify-center text-primary shrink-0">
                        <span class="material-symbols-outlined text-[18px]">favorite</span>
                    </span>
                    <span class="min-w-0">
                        <span class="block font-headline-sm text-headline-sm text-on-surface font-bold leading-none">{{ $ledger['wished'] }}</span>
                        <span class="block font-label-sm text-label-sm text-on-surface-variant">উইশ ও আবেদন</span>
                    </span>
                </a>
            </div>

            <div class="flex flex-wrap gap-2 pt-space-xs">
                <a href="{{ route('saved.index') }}" class="inline-flex items-center gap-1.5 px-space-sm py-2 rounded-lg bg-surface-container text-on-surface font-label-md text-label-md">
                    <span class="material-symbols-outlined text-[16px]">bookmark</span> সংরক্ষিত উপহার
                </a>
                <a href="{{ route('requests.index') }}" class="inline-flex items-center gap-1.5 px-space-sm py-2 rounded-lg bg-surface-container text-on-surface font-label-md text-label-md">
                    <span class="material-symbols-outlined text-[16px]">qr_code_2</span> Handover OTPs
                </a>
                <a href="{{ route('honors.show') }}" class="inline-flex items-center gap-1.5 px-space-sm py-2 rounded-lg bg-surface-container text-on-surface font-label-md text-label-md">
                    <span class="material-symbols-outlined text-[16px]">workspace_premium</span> Civic Honors
                </a>
            </div>
        </section>

        {{-- 03 Security --}}
        <section id="security" class="{{ $block }} scroll-mt-24">
            <div class="flex items-center gap-2">
                <span class="px-2 py-0.5 rounded-full bg-primary/10 text-primary font-label-sm text-label-sm font-semibold">03 • Security</span>
                <h2 class="font-title-sm text-title-sm text-on-surface font-bold">পাসওয়ার্ড ও নিরাপত্তা</h2>
            </div>
            <p class="{{ $hint }}">শক্তিশালী পাসওয়ার্ড দিয়ে আপনার হীবা অ্যাকাউন্ট ও উপহারের তথ্য নিরাপদ রাখুন।</p>

            <form method="POST" action="{{ route('profile.account.password') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-space-sm items-end">
                @csrf
                <div class="flex flex-col gap-1">
                    <label for="current_password" class="{{ $label }}">বর্তমান পাসওয়ার্ড</label>
                    <input id="current_password" name="current_password" type="password" required autocomplete="current-password" class="{{ $field }}"/>
                </div>
                <div class="flex flex-col gap-1">
                    <label for="password" class="{{ $label }}">নতুন পাসওয়ার্ড</label>
                    <input id="password" name="password" type="password" required minlength="8" autocomplete="new-password" class="{{ $field }}"/>
                </div>
                <div class="flex flex-col gap-1">
                    <label for="password_confirmation" class="{{ $label }}">পাসওয়ার্ড নিশ্চিত করুন</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required minlength="8" autocomplete="new-password" class="{{ $field }}"/>
                </div>
                <div class="sm:col-span-3 flex flex-wrap items-center justify-between gap-2">
                    <span class="inline-flex items-center gap-1.5 font-label-sm text-label-sm text-on-surface-variant">
                        <span class="material-symbols-outlined text-[15px] text-primary">info</span>
                        কমপক্ষে ৮ অক্ষর; সহজ শব্দ বা পুরনো পাসওয়ার্ড ব্যবহার করবেন না।
                    </span>
                    <button type="submit" class="inline-flex items-center gap-2 px-space-md py-space-sm rounded-lg bg-primary text-on-primary font-label-lg text-label-lg">
                        <span class="material-symbols-outlined text-[18px]">lock_reset</span> পাসওয়ার্ড পরিবর্তন করুন
                    </button>
                </div>
            </form>

            <div class="flex flex-col gap-1 pt-space-sm border-t border-outline-variant/40">
                <p class="{{ $label }}">নিরাপত্তা ও গোপনীয়তা</p>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('safety.centre') }}" class="inline-flex items-center gap-1.5 px-space-sm py-2 rounded-lg bg-surface-container text-on-surface font-label-md text-label-md">
                        <span class="material-symbols-outlined text-[16px]">shield</span> সেফটি সেন্টার
                    </a>
                    <a href="{{ route('safety.report') }}" class="inline-flex items-center gap-1.5 px-space-sm py-2 rounded-lg bg-surface-container text-on-surface font-label-md text-label-md">
                        <span class="material-symbols-outlined text-[16px]">flag</span> বেনামে রিপোর্ট
                    </a>
                    <a href="{{ route('saved.index') }}" class="inline-flex items-center gap-1.5 px-space-sm py-2 rounded-lg bg-surface-container text-on-surface font-label-md text-label-md">
                        <span class="material-symbols-outlined text-[16px]">notifications_active</span> অ্যালার্ট সেটিংস
                    </a>
                </div>
            </div>
        </section>
    </div>
</div>
@endsection
