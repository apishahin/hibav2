@extends('layouts.app')

@section('title', 'নেট নেই · Offline · হীবা')

@section('content')
    {{--
        ধাপ P — the offline screen.

        This page is cached by the service worker at install time, so it must not depend on
        anything the network provides: no member data, no counts, no images from the media disk.
        The logo is the shipped file in public/images, which is part of the shell.
    --}}
    <section class="max-w-3xl mx-auto px-gutter-mobile md:px-gutter-desktop py-space-xl flex flex-col items-center text-center gap-space-md">

        <span class="w-20 h-20 rounded-full bg-surface-container flex items-center justify-center text-primary">
            <span class="material-symbols-outlined text-[38px]">wifi_off</span>
        </span>

        <h1 class="font-headline-lg text-headline-lg text-on-surface">
            ইন্টারনেট সংযোগ নেই
            <span class="block font-title-sm text-title-sm text-on-surface-variant mt-1">You are offline</span>
        </h1>

        <p class="font-body-md text-body-md text-on-surface-variant max-w-xl leading-relaxed">
            আপনার ফোনে নেট নেই — তাই নতুন পাতা আনা যাচ্ছে না।
            <span class="block mt-1 font-bilingual-hint text-bilingual-hint">
                No connection, so new pages cannot be fetched right now.
            </span>
        </p>

        {{-- Honest about the limit: what this app can and cannot do with no network. --}}
        <div class="w-full grid sm:grid-cols-2 gap-space-sm mt-space-sm text-left">
            <div class="p-space-md rounded-xl bg-surface-container-low">
                <p class="font-title-sm text-title-sm text-on-surface font-semibold flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary text-[18px]">check_circle</span>
                    যা এখনো কাজ করে
                </p>
                <ul class="mt-2 flex flex-col gap-1 font-bilingual-hint text-bilingual-hint text-on-surface-variant">
                    <li>· এই অ্যাপটি খোলা যায়, মেনু ও লেখা দেখা যায়</li>
                    <li>· আগে যে পাতাটি দেখেছেন, সেটি আবার খুলবে</li>
                    <li class="bilingual-hint">· The app opens and pages you already read still show</li>
                </ul>
            </div>
            <div class="p-space-md rounded-xl bg-surface-container-low">
                <p class="font-title-sm text-title-sm text-on-surface font-semibold flex items-center gap-2">
                    <span class="material-symbols-outlined text-secondary text-[18px]">hourglass_empty</span>
                    যা নেট এলে হবে
                </p>
                <ul class="mt-2 flex flex-col gap-1 font-bilingual-hint text-bilingual-hint text-on-surface-variant">
                    <li>· উপহার দেওয়া, অনুরোধ পাঠানো, বার্তা লেখা</li>
                    <li>· নতুন উপহার দেখা, সার্চ করা</li>
                    <li class="bilingual-hint">· Giving, asking, messaging and searching wait for the network</li>
                </ul>
            </div>
        </div>

        <div class="flex flex-col sm:flex-row items-center gap-2 mt-space-sm">
            <a href="{{ url()->current() }}"
               class="inline-flex items-center gap-2 h-11 px-5 rounded-xl bg-primary text-on-primary font-label-md text-label-md">
                <span class="material-symbols-outlined text-[18px]">refresh</span>
                আবার চেষ্টা করুন
            </a>
            <a href="{{ route('home') }}"
               class="inline-flex items-center gap-2 h-11 px-5 rounded-xl bg-surface-container-high text-on-surface font-label-md text-label-md">
                <span class="material-symbols-outlined text-[18px]">home</span>
                হোমে ফিরে যান
            </a>
        </div>

        <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant mt-space-sm">
            নেট ফিরে এলে এই পাতাটি নিজেই সরে যাবে — কিছু করতে হবে না।
            <span class="block">This page reloads itself as soon as the connection returns.</span>
        </p>
    </section>

    @push('scripts')
    <script>
        // Come back on our own the moment the network does. `online` fires on the window as soon
        // as the device regains connectivity — no polling, no timer.
        window.addEventListener('online', function () {
            window.location.reload();
        });
    </script>
    @endpush
@endsection
