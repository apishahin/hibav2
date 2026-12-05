{{--
    Registration — composed from DESIGN.md field/button specs (see login.blade.php note).
--}}
@extends('layouts.app')

@section('title', 'Create your account · Hiba')

@section('content')
<div class="w-full bg-gradient-to-b from-surface-container-low via-surface to-background py-space-2xl min-h-[calc(100vh-80px)]">
    <div class="max-w-[1280px] mx-auto px-margin flex justify-center">
        <div class="w-full max-w-lg bg-surface-container-lowest rounded-2xl shadow-lg p-space-xl flex flex-col gap-space-md">

            <div class="flex flex-col gap-1">
                <div class="inline-flex items-center gap-1 text-primary font-label-sm text-label-sm font-semibold">
                    <span class="material-symbols-outlined text-[16px]">handshake</span>
                    <span>Equal Dignity Guarantee</span>
                </div>
                <h1 class="font-headline-sm text-headline-sm text-on-surface font-bold">Join the neighbor-to-neighbor network</h1>
                <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">প্রতিবেশী হিসাবে যোগ দিন · কোনো ফি নেই</p>
            </div>

            @if($errors->any())
                <div class="bg-error-container text-on-error-container rounded-xl p-space-md font-body-sm text-body-sm">
                    <ul class="list-disc pl-4">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register.store') }}" class="flex flex-col gap-space-md">
                @csrf

                <div class="flex flex-col gap-1">
                    <label class="font-label-lg text-label-lg text-on-surface" for="name">Full name</label>
                    <input id="name" name="name" type="text" required value="{{ old('name') }}"
                           class="h-11 w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-3 font-body-md text-body-md text-on-surface placeholder:text-outline focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/15"
                           placeholder="Nusrat Jahan"/>
                </div>

                <div class="flex flex-col gap-1">
                    <label class="font-label-lg text-label-lg text-on-surface" for="email">Email address</label>
                    <input id="email" name="email" type="email" required value="{{ old('email') }}"
                           class="h-11 w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-3 font-body-md text-body-md text-on-surface placeholder:text-outline focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/15"
                           placeholder="you@example.com"/>
                </div>

                <div class="flex flex-col gap-1">
                    <span class="font-label-lg text-label-lg text-on-surface">Neighborhood / area</span>
                    {{-- ধাপ B: pick from the tree, or let the browser suggest one. --}}
                    <x-location-picker :chain="\App\Support\LocationPicker::chainFor(null, null)" />
                    <input id="area" name="area" type="text" value="{{ old('area') }}"
                           class="h-11 w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-3 font-body-md text-body-md text-on-surface placeholder:text-outline focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/15"
                           placeholder="Dhanmondi 8A (optional)"/>
                    <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">আপনার এলাকা শুধু আনুমানিক দেখানো হবে। ফোন নম্বর কখনো প্রকাশ্যে আসবে না।</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-sm">
                    <div class="flex flex-col gap-1">
                        <label class="font-label-lg text-label-lg text-on-surface" for="password">Password</label>
                        <input id="password" name="password" type="password" required
                               class="h-11 w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-3 font-body-md text-body-md text-on-surface placeholder:text-outline focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/15"
                               placeholder="••••••••"/>
                        {{-- v2 screen 47: this line is generated from the policy the
                             steward saved, so it can never promise the wrong rule. --}}
                        <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">{{ \App\Support\AuthPolicy::passwordHint() }}</p>
                    </div>
                    <div class="flex flex-col gap-1">
                        <label class="font-label-lg text-label-lg text-on-surface" for="password_confirmation">Confirm password</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" required
                               class="h-11 w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-3 font-body-md text-body-md text-on-surface placeholder:text-outline focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/15"
                               placeholder="••••••••"/>
                    </div>
                </div>

                <button type="submit" class="inline-flex items-center justify-center gap-space-xs px-space-lg py-space-sm rounded-lg bg-primary text-on-primary font-label-lg text-label-lg hover:bg-primary-container transition-all shadow-sm">
                    <span class="material-symbols-outlined text-[18px]">person_add</span>
                    <span>Create free account</span>
                </button>

                <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant text-center">
                    আগে থেকেই অ্যাকাউন্ট আছে? <a href="{{ route('login') }}" class="text-primary font-semibold hover:underline">সাইন ইন করুন</a>
                </p>
            </form>

        </div>
    </div>
</div>
@endsection
