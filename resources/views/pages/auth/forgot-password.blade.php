{{--
    অ্যাকাউন্ট পুনরুদ্ধার — forgot_reset_password_request_hiba.

    Immersive chrome (the design's auth screens carry their own header, no site
    nav). Left: the recovery card with the mobile-OTP / email switch. Right: the
    privacy assurances and the "back to login" rail.
--}}
@extends('layouts.app')

@section('title', 'অ্যাকাউন্ট পুনরুদ্ধার · Recover Account · Hiba')

@section('immersive', true)

@section('content')
<div class="min-h-screen w-full bg-gradient-to-b from-surface-container-low via-surface to-background flex flex-col">

    <header class="w-full">
        <div class="max-w-[1080px] mx-auto px-gutter-mobile lg:px-margin h-16 flex items-center justify-between gap-space-sm">
            <a href="{{ route('home') }}" class="flex items-center gap-space-xs min-w-0">
                <span class="w-9 h-9 rounded-lg bg-primary text-on-primary flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[20px]">volunteer_activism</span>
                </span>
                <span class="flex flex-col min-w-0">
                    <span class="font-title-sm text-title-sm text-primary font-bold truncate">Hiba · হীবা</span>
                    <span class="font-bilingual-hint text-[11px] text-on-surface-variant truncate">Civic Free-Giving Trust</span>
                </span>
            </a>
            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('login') }}" class="inline-flex items-center gap-1 font-label-md text-label-md text-on-surface-variant hover:text-primary">
                    <span class="material-symbols-outlined text-[16px]">arrow_back</span> লগইনে ফিরে যান (Back to Login)
                </a>
            </div>
        </div>
    </header>

    <main class="flex-1 flex items-start justify-center px-gutter-mobile lg:px-margin py-space-lg lg:py-space-2xl">
        <div class="w-full max-w-[1080px] grid grid-cols-1 lg:grid-cols-12 gap-space-lg">

            {{-- Recovery card --}}
            <section class="lg:col-span-7 rounded-2xl bg-surface-container-lowest shadow-sm p-space-lg lg:p-space-xl flex flex-col gap-space-md">
                <div class="flex flex-col gap-1">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-surface-container font-label-sm text-label-sm text-on-surface-variant w-fit">
                        <span class="material-symbols-outlined text-[14px] text-primary">security</span> নিরাপদ সেশন • Secure 256-bit
                    </span>
                    <h1 class="font-headline-md text-headline-md text-on-surface font-bold tracking-tight">অ্যাকাউন্ট পুনরুদ্ধার করুন</h1>
                    <p class="font-label-md text-label-md text-primary-container font-semibold">Recover Account</p>
                    <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">
                        আপনার নিবন্ধিত মোবাইল নম্বর বা ইমেইল দিয়ে দ্রুত অ্যাকাউন্ট অ্যাক্সেস ফিরে পান। হীবা-তে আপনার কোনো ব্যক্তিগত তথ্য বা পাসওয়ার্ড কখনোই উন্মুক্ত থাকে না।
                    </p>
                </div>

                @if(session('status'))
                    <div class="flex items-start gap-2 p-space-sm rounded-xl bg-primary-fixed/50 text-on-primary-fixed font-label-md text-label-md">
                        <span class="material-symbols-outlined text-[18px] shrink-0">check_circle</span>
                        <span>{{ session('status') }}</span>
                    </div>
                @endif
                @if($errors->any())
                    <div class="flex items-start gap-2 p-space-sm rounded-xl bg-error-container text-on-error-container font-label-md text-label-md">
                        <span class="material-symbols-outlined text-[18px] shrink-0">error</span>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                {{-- Channel chips --}}
                <div class="grid grid-cols-2 gap-2">
                    <a href="{{ route('password.request', ['mode' => 'phone']) }}"
                       class="flex flex-col items-start gap-0.5 px-space-sm py-2.5 rounded-xl border-2 transition-colors {{ $mode === 'phone' ? 'border-primary bg-primary-fixed/25' : 'border-outline-variant/50 bg-surface-container-lowest' }}">
                        <span class="inline-flex items-center gap-1.5 font-label-lg text-label-lg text-on-surface font-semibold">
                            <span class="material-symbols-outlined text-[18px] text-primary">smartphone</span> মোবাইল নম্বর ও OTP
                        </span>
                        <span class="font-label-sm text-label-sm text-primary font-medium">প্রস্তাবিত</span>
                    </a>
                    <a href="{{ route('password.request', ['mode' => 'email']) }}"
                       class="flex flex-col items-start gap-0.5 px-space-sm py-2.5 rounded-xl border-2 transition-colors {{ $mode === 'email' ? 'border-primary bg-primary-fixed/25' : 'border-outline-variant/50 bg-surface-container-lowest' }}">
                        <span class="inline-flex items-center gap-1.5 font-label-lg text-label-lg text-on-surface font-semibold">
                            <span class="material-symbols-outlined text-[18px] text-primary">mail</span> ইমেইল অ্যাড্রেস
                        </span>
                        <span class="font-label-sm text-label-sm text-on-surface-variant">লিংক ভেরিফিকেশন</span>
                    </a>
                </div>

                {{-- Phone form --}}
                @if($mode !== 'email')
                    <form method="POST" action="{{ route('password.otp') }}" class="flex flex-col gap-space-sm">
                        @csrf
                        <div class="flex flex-col gap-1">
                            <label for="phone" class="font-label-md text-label-md text-on-surface font-semibold">নিবন্ধিত মোবাইল ফোন নম্বর *</label>
                            <div class="flex items-center gap-2">
                                <span class="inline-flex items-center gap-1 h-11 px-3 rounded-lg bg-surface-container text-on-surface font-label-md text-label-md shrink-0">
                                    <span class="material-symbols-outlined text-[16px] text-primary">call</span> +৮৮০
                                </span>
                                <input id="phone" name="phone" type="tel" inputmode="tel" required maxlength="20"
                                       value="{{ old('phone') }}" placeholder="১৭১২-XXXXXX"
                                       class="flex-1 min-w-0 h-11 px-3.5 rounded-lg bg-surface-container-low text-on-surface text-body-md focus:outline-none focus:ring-2 focus:ring-primary/25 placeholder:text-outline"/>
                            </div>
                            <p class="flex items-start gap-1.5 font-bilingual-hint text-[11px] text-on-surface-variant mt-1">
                                <span class="material-symbols-outlined text-[14px] text-primary shrink-0">verified_user</span>
                                আপনার নম্বরটি শুধুমাত্র ওয়ান-টাইম সিকিউরিটি কোডের জন্য ব্যবহৃত হবে। পাবলিক প্রোফাইল বা প্ল্যাটফর্মে কখনোই দৃশ্যমান হবে না।
                            </p>
                        </div>
                        <button type="submit" class="inline-flex items-center justify-center gap-2 px-space-md py-space-sm rounded-lg bg-primary text-on-primary font-label-lg text-label-lg shadow-sm hover:bg-primary-container transition-colors">
                            <span class="material-symbols-outlined text-[18px]">sms</span> ৬-ডিজিটের ওটিপি কোড পাঠান (Send 6-Digit OTP)
                            <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                        </button>
                    </form>
                @endif

                {{-- Email form --}}
                @if($mode === 'email')
                    <form method="POST" action="{{ route('password.email') }}" class="flex flex-col gap-space-sm">
                        @csrf
                        <div class="flex flex-col gap-1">
                            <label for="email" class="font-label-md text-label-md text-on-surface font-semibold">নিবন্ধিত ইমেইল ঠিকানা *</label>
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-on-surface-variant text-[18px]">alternate_email</span>
                                <input id="email" name="email" type="email" required maxlength="120" value="{{ old('email') }}"
                                       placeholder="you@example.com"
                                       class="w-full h-11 pl-11 pr-3.5 rounded-lg bg-surface-container-low text-on-surface text-body-md focus:outline-none focus:ring-2 focus:ring-primary/25 placeholder:text-outline"/>
                            </div>
                            <p class="flex items-start gap-1.5 font-bilingual-hint text-[11px] text-on-surface-variant mt-1">
                                <span class="material-symbols-outlined text-[14px] text-primary shrink-0">mark_email_read</span>
                                আমরা আপনাকে ১৫ মিনিট মেয়াদের একটি একক-ব্যবহার্য গোপন পাসওয়ার্ড রিসেট লিংক পাঠাবো।
                            </p>
                        </div>
                        <button type="submit" class="inline-flex items-center justify-center gap-2 px-space-md py-space-sm rounded-lg bg-primary text-on-primary font-label-lg text-label-lg shadow-sm hover:bg-primary-container transition-colors">
                            <span class="material-symbols-outlined text-[18px]">mail</span> পাসওয়ার্ড রিসেট লিংক পাঠান
                        </button>
                    </form>
                @endif

                <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant border-t border-outline-variant/40 pt-space-sm">
                    অ্যাকাউন্ট নেই? <a href="{{ route('register') }}" class="text-primary font-semibold underline underline-offset-2">প্রতিবেশী হিসেবে যোগ দিন</a> — কোনো টাকা বা ফি নেই।
                </p>
            </section>

            {{-- Assurance rail --}}
            <aside class="lg:col-span-5 flex flex-col gap-space-sm">
                <div class="rounded-2xl bg-primary text-on-primary p-space-lg flex flex-col gap-space-sm">
                    <span class="material-symbols-outlined">shield_person</span>
                    <p class="font-title-sm text-title-sm font-bold">আপনার তথ্য কেবল আপনার</p>
                    <ul class="flex flex-col gap-1.5 font-bilingual-hint text-bilingual-hint text-on-primary/90">
                        <li class="flex items-start gap-1.5"><span class="material-symbols-outlined text-[15px]">check_circle</span> ফোন নম্বর কখনো পাবলিক প্রোফাইলে দেখা যায় না</li>
                        <li class="flex items-start gap-1.5"><span class="material-symbols-outlined text-[15px]">check_circle</span> ওটিপি কেবল ১৫ মিনিটের জন্য বৈধ, একবারই ব্যবহারযোগ্য</li>
                        <li class="flex items-start gap-1.5"><span class="material-symbols-outlined text-[15px]">check_circle</span> পাসওয়ার্ড রিসেট করলে পুরনো সেশন স্বয়ংক্রিয়ভাবে বন্ধ হয়</li>
                    </ul>
                </div>
                <div class="rounded-2xl bg-surface-container-lowest shadow-sm p-space-md flex flex-col gap-1.5">
                    <p class="font-label-md text-label-md text-on-surface font-semibold">সাহায্য দরকার?</p>
                    <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">
                        নম্বর বা ইমেইল হারিয়ে গেলে ওয়ার্ড স্টুয়ার্ডের সাথে কথা বলুন — পরিচয় যাচাই করে অ্যাকাউন্ট পুনরুদ্ধারে সহায়তা করা হবে।
                    </p>
                    <a href="{{ route('safety.centre') }}" class="inline-flex items-center gap-1 font-label-md text-label-md text-primary font-semibold">
                        সহায়তা ডেস্ক <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                    </a>
                </div>
            </aside>
        </div>
    </main>
</div>
@endsection
