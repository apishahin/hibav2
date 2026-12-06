@extends('layouts.app')

{{--
    A 404 should not look like a server falling over. The design export already has a
    "শূন্য" (zero) empty state with a positive way out, so 404 borrows it: the brand mark,
    a plain explanation, a search box that really searches, and three honest ways back.
    Works while logged out too — most wrong links arrive that way.
--}}

@section('title', 'পাতাটি পাওয়া যায়নি · Page not found · Hiba')

@section('content')
@php
    $hint = 'font-bilingual-hint text-[11px] text-on-surface-variant';
@endphp

<div class="mx-auto w-full max-w-[1180px] px-gutter-mobile lg:px-margin py-space-xl">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-space-lg items-start">

        <div class="lg:col-span-2 flex flex-col gap-space-md">
            <div>
                <p class="font-headline-lg text-[64px] leading-none font-bold text-primary/15 select-none">404</p>
                <h1 class="font-headline-sm text-headline-sm text-on-surface font-bold mt-1">
                    পৃষ্ঠাটি পাওয়া যায় নি
                </h1>
                <p class="font-body-md text-body-md text-on-surface-variant mt-2 max-w-[52ch]">
                    আপনি যে পৃষ্ঠা বা উপহারের সন্ধান করছেন তা হয়তো সরানো হয়েছে, নাম বদলে গেছে,
                    অথবা কোনো প্রতিবেশী এটি ইতিমধ্যে হস্তান্তর করে দিয়েছেন। নিচের যেকোনো একটি পথ ধরে এগোতে পারেন।
                </p>
            </div>

            {{-- a search box that goes where the site's own search goes --}}
            <form method="GET" action="{{ route('catalog.index') }}"
                  class="rounded-xl bg-surface-container-lowest shadow-sm p-space-sm flex flex-col sm:flex-row gap-2">
                <label class="flex-1 flex items-center gap-2 px-3 h-11 rounded-lg bg-surface-container-low">
                    <span class="material-symbols-outlined text-[18px] text-on-surface-variant">search</span>
                    <span class="sr-only">যা খুঁজছেন</span>
                    <input type="search" name="q" placeholder="যা খুঁজছেন লিখুন — কম্বল, বই, চেয়ার…"
                           class="w-full bg-transparent font-body-sm text-body-sm text-on-surface focus:outline-none"/>
                </label>
                <button class="h-11 px-space-md rounded-lg bg-primary text-on-primary font-label-lg text-label-lg shrink-0">
                    খুঁজুন
                </button>
            </form>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-space-sm">
                @foreach([
                    ['home', 'মূল পাতায় ফিরুন', 'আজকের নতুন প্রকাশিত উপহার ও আশপাশের প্রতিবেশীদের তালিকা।', route('home')],
                    ['volunteer_activism', 'উপহার দেখুন', 'এখন হাতবদলের জন্য প্রস্তুত সব উপহার এক জায়গায়।', route('listings.index')],
                    ['explore', 'কমিউনিটি উইশলিস্ট', 'কার কী দরকার — সেটাও প্রকাশ্যে দেখা যায়।', route('wishlist.index')],
                ] as [$icon, $title, $note, $href])
                    <a href="{{ $href }}"
                       class="rounded-xl bg-surface-container-lowest shadow-sm p-space-sm flex flex-col gap-1.5 hover:shadow-md transition-shadow">
                        <span class="material-symbols-outlined text-primary text-[22px]">{{ $icon }}</span>
                        <span class="font-label-lg text-label-lg text-on-surface">{{ $title }}</span>
                        <span class="{{ $hint }} leading-relaxed">{{ $note }}</span>
                    </a>
                @endforeach
            </div>

            <p class="{{ $hint }}">
                কোনো উপহারের লিংক পুরনো হয়ে গেলে — অনুসন্ধানের শেষে “হস্তান্তর সম্পন্ন” দেখে খুঁজে নিতে পারেন।
            </p>
        </div>

        <aside class="flex flex-col gap-space-sm">
            <div class="rounded-xl bg-surface-container-lowest shadow-sm p-space-md flex flex-col gap-2">
                <p class="font-label-lg text-label-lg text-on-surface">এখানেও খুঁজতে পারেন</p>
                @foreach([
                    ['সাহায্য ও সুরক্ষা', route('safety.index')],
                    ['হস্তান্তরের নিয়ম', route('safety.handover')],
                    ['কৃতজ্ঞতার দেয়াল', route('stories.index')],
                    ['আমাদের প্রভাব', route('impact.index')],
                ] as [$label, $url])
                    <a href="{{ $url }}" class="flex items-center justify-between gap-2 py-1.5 border-b border-outline-variant/40 last:border-0 text-on-surface-variant hover:text-primary">
                        <span class="font-body-sm text-body-sm">{{ $label }}</span>
                        <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                    </a>
                @endforeach
            </div>

            @guest
                <div class="rounded-xl bg-primary-container/10 p-space-md flex flex-col gap-2">
                    <p class="font-label-lg text-label-lg text-on-surface">নতুন প্রতিবেশী?</p>
                    <p class="{{ $hint }}">বিনামূল্যে অ্যাকাউন্ট খুলুন — কোনো ফি নেই, কোনো লজ্জাও নেই।</p>
                    <a href="{{ route('login') }}" class="h-10 rounded-lg bg-primary text-on-primary font-label-md text-label-md inline-flex items-center justify-center">
                        প্রবেশ করুন
                    </a>
                </div>
            @endguest
        </aside>
    </div>
</div>
@endsection
