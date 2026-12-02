{{--
    Portal sign-in. NOTE: there is no sign-in screen in the original archive —
    this page is composed only from tokens in DESIGN.md (primary button spec,
    form field spec: 44px height, rounded-lg, 1px #CBD5E1, emerald focus ring,
    bilingual helper text). No new visual language was introduced.
--}}
@extends('layouts.app')

@section('title', 'Portal Sign In · Hiba')

@section('content')
<div class="w-full bg-gradient-to-b from-surface-container-low via-surface to-background py-space-2xl min-h-[calc(100vh-80px)]">
    <div class="max-w-[1280px] mx-auto px-margin">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter items-start">

            <div class="lg:col-span-5 flex flex-col gap-space-md">
                <div class="inline-flex items-center gap-space-xs bg-surface-container-lowest px-space-md py-space-xs rounded-full shadow-sm w-fit">
                    <span class="inline-block w-2.5 h-2.5 rounded-full bg-primary animate-pulse"></span>
                    <span class="font-label-sm text-label-sm font-semibold tracking-wide uppercase text-primary">Civic Mutual Aid Network</span>
                </div>
                <h1 class="font-display-lg text-display-lg text-on-surface font-bold tracking-tight">
                    Welcome back,<br/><span class="text-primary font-extrabold">neighbor.</span>
                </h1>
                <p class="font-headline-sm text-headline-sm text-primary-container font-medium">
                    আবার স্বাগতম, প্রতিবেশী।
                </p>
                <p class="font-body-md text-body-md text-on-surface-variant max-w-md leading-relaxed">
                    Sign in to manage your free gifts, reply to neighbor requests, and verify 6-digit handover PINs.
                </p>
            </div>

            <div class="lg:col-span-6 lg:col-start-7">
                <div class="bg-surface-container-lowest rounded-2xl shadow-lg p-space-xl flex flex-col gap-space-md">

                    <div class="flex flex-col gap-1">
                        <h2 class="font-headline-sm text-headline-sm text-on-surface font-bold">Sign in to your account</h2>
                        <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">আপনার অ্যাকাউন্টে প্রবেশ করুন</p>
                    </div>

                    @if($errors->any())
                        <div class="bg-error-container text-on-error-container rounded-xl p-space-md font-body-sm text-body-sm">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-space-md">
                        @csrf

                        <div class="flex flex-col gap-1">
                            <label class="font-label-lg text-label-lg text-on-surface" for="email">Email address</label>
                            <input id="email" name="email" type="email" required autofocus value="{{ old('email') }}"
                                   class="h-11 w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-3 font-body-md text-body-md text-on-surface placeholder:text-outline focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/15"
                                   placeholder="you@example.com"/>
                        </div>

                        <div class="flex flex-col gap-1">
                            <label class="font-label-lg text-label-lg text-on-surface" for="password">Password</label>
                            <input id="password" name="password" type="password" required
                                   class="h-11 w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-3 font-body-md text-body-md text-on-surface placeholder:text-outline focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/15"
                                   placeholder="••••••••"/>
                            <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">পাসওয়ার্ডে অন্তত ৪ অক্ষর ও একটি সংখ্যা থাকতে হবে।</span>
                        </div>

                        {{-- Every login can cost an SMS/OTP, so this is ticked by default. --}}
                        <label class="flex items-start gap-space-xs font-label-md text-label-md text-on-surface-variant">
                            <input type="checkbox" name="remember" value="1" @checked(old('remember', $staySignedIn ?? true))
                                   class="mt-1 rounded border-outline-variant text-primary focus:ring-primary/20"/>
                            <span>
                                <span class="block">Stay signed in on this device (মনে রাখুন)</span>
                                <span class="block font-bilingual-hint text-bilingual-hint text-on-surface-variant">
                                    No OTP will be sent again on this device while you stay signed in.
                                </span>
                            </span>
                        </label>

                        <button type="submit" class="inline-flex items-center justify-center gap-space-xs px-space-lg py-space-sm rounded-lg bg-primary text-on-primary font-label-lg text-label-lg hover:bg-primary-container transition-all shadow-sm">
                            <span class="material-symbols-outlined text-[18px]">login</span>
                            <span>Sign In</span>
                        </button>
                    </form>

                    <div class="flex items-center gap-space-sm">
                        <span class="h-px flex-1 bg-surface-container-high"></span>
                        <span class="font-label-sm text-label-sm text-on-surface-variant">or</span>
                        <span class="h-px flex-1 bg-surface-container-high"></span>
                    </div>

                    <a href="{{ route('register') }}" class="inline-flex items-center justify-center gap-space-xs px-space-lg py-space-sm rounded-lg bg-surface-container-low text-on-surface font-label-lg text-label-lg hover:bg-surface-container-high transition-colors">
                        <span class="material-symbols-outlined text-[18px] text-primary">person_add</span>
                        <span>Create a free neighbor account</span>
                    </a>

                    <div class="bg-surface-container-low rounded-xl p-space-md">
                        <p class="font-label-sm text-label-sm text-on-surface-variant font-semibold uppercase tracking-wide mb-1">Demo accounts</p>
                        <p class="font-body-sm text-body-sm text-on-surface-variant">member@hiba.org · steward@hiba.org</p>
                        <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">Password: <span class="font-mono">password</span></p>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection
