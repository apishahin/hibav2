{{--
    সংরক্ষিত উপহার ও পছন্দের তালিকা — saved_gifts_bookmarks_saved_hiba.

    Banner (counters + alert switch) → search / status / sort → category chips →
    the saved-gift grid. Every card is a real listing the member bookmarked, so
    the "open / handed over" counters are computed, never printed.
--}}
@extends('layouts.app')

@section('title', 'সংরক্ষিত উপহার ও পছন্দের তালিকা · Hiba')

@section('content')
<div class="flex flex-col w-full">
    <div class="max-w-[1280px] w-full mx-auto px-gutter-mobile lg:px-margin py-space-xl flex flex-col gap-space-md">

        {{-- Breadcrumb + privacy bar --}}
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-space-sm">
            <nav class="flex items-center gap-space-xs text-on-surface-variant font-label-md text-label-md min-w-0">
                <a class="hover:text-primary transition-colors flex items-center gap-1 shrink-0" href="{{ route('dashboard') }}">
                    <span class="material-symbols-outlined text-[16px]">grid_view</span>
                    <span>ড্যাশবোর্ড (Dashboard)</span>
                </a>
                <span class="material-symbols-outlined text-[14px] shrink-0">chevron_right</span>
                <span class="text-primary font-semibold truncate">সংরক্ষিত উপহারসমূহ (Saved Gifts)</span>
            </nav>
            <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-surface-container-low text-on-surface-variant text-label-sm font-label-sm self-start md:self-auto">
                <span class="material-symbols-outlined text-primary text-[16px]">lock</span>
                <span>১০০% ব্যক্তিগত তালিকা • অন্য কোনো ব্যবহারকারী দেখতে পাবেন না</span>
            </div>
        </div>

        {{-- Banner --}}
        <div class="relative overflow-hidden rounded-2xl bg-surface-container-lowest shadow-sm p-space-lg lg:p-space-xl">
            <div class="absolute -right-16 -top-16 w-64 h-64 rounded-full bg-primary-fixed/30 blur-3xl pointer-events-none"></div>
            <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-space-lg">
                <div class="max-w-2xl min-w-0">
                    <div class="flex items-center gap-space-xs mb-2 flex-wrap">
                        <span class="px-2.5 py-0.5 rounded-full bg-primary/10 text-primary font-label-sm text-label-sm font-semibold">নাগরিক সংহতি • Civic Trust Archive</span>
                        <span class="text-on-surface-variant text-label-sm">•</span>
                        <span class="text-on-surface-variant text-label-sm">রিয়েল-টাইম সিঙ্ক</span>
                    </div>
                    <h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight mb-2">সংরক্ষিত উপহার ও পছন্দের তালিকা</h1>
                    <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
                        আপনার সংরক্ষিত উপহারসমূহ এক নজরে দেখুন। কোনো উপহার অন্য কাউকে হস্তান্তরিত হওয়ার আগেই মর্যাদা সহকারে বিনামূল্যে আবেদন করুন—পারস্পরিক সহযোগিতাই হীবার মূল শক্তি।
                    </p>
                    <div class="flex flex-wrap items-center gap-space-xs mt-space-md">
                        <div class="flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container font-label-md text-label-md text-on-surface">
                            <span class="w-2 h-2 rounded-full bg-primary"></span>
                            <span>মোট সংরক্ষিত: <strong>{{ $stats['total'] }}টি</strong></span>
                        </div>
                        <div class="flex items-center gap-1.5 px-3 py-1 rounded-full bg-primary-fixed text-on-primary-fixed font-label-md text-label-md">
                            <span class="material-symbols-outlined text-[15px]">check_circle</span>
                            <span>এখনও উন্মুক্ত: <strong>{{ $stats['open'] }}টি</strong></span>
                        </div>
                        <div class="flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container-high text-on-surface-variant font-label-md text-label-md">
                            <span class="material-symbols-outlined text-[15px]">archive</span>
                            <span>হস্তান্তর সম্পন্ন: <strong>{{ $stats['handed_over'] }}টি</strong></span>
                        </div>
                    </div>
                </div>

                {{-- Alert preference --}}
                <div class="flex flex-col sm:flex-row lg:flex-col gap-space-sm p-space-md rounded-xl bg-surface-container-low shrink-0 lg:w-80">
                    <div class="flex items-start gap-3">
                        <div class="w-9 h-9 rounded-lg bg-surface-container-lowest flex items-center justify-center text-primary shrink-0 shadow-sm">
                            <span class="material-symbols-outlined text-[20px]">notifications_active</span>
                        </div>
                        <div class="min-w-0">
                            <p class="font-title-sm text-title-sm text-on-surface">উপহার নোটিফিকেশন অ্যালার্ট</p>
                            <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">পছন্দের আইটেমে স্ট্যাটাস বদলালে সাথে সাথে বার্তা পান</p>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('saved.alerts') }}" class="flex items-center justify-between pt-2">
                        @csrf
                        <span class="font-label-sm text-label-sm text-on-surface-variant">WhatsApp &amp; SMS অ্যালার্ট</span>
                        <button type="submit" role="switch" aria-checked="{{ $alertsOn ? 'true' : 'false' }}"
                                aria-label="WhatsApp & SMS অ্যালার্ট {{ $alertsOn ? 'বন্ধ করুন' : 'চালু করুন' }}"
                                class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-primary/40 {{ $alertsOn ? 'bg-primary' : 'bg-outline-variant' }}">
                            <span class="inline-block h-4 w-4 transform rounded-full bg-surface-container-lowest transition-transform {{ $alertsOn ? 'translate-x-6' : 'translate-x-1' }}"></span>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Filter / search --}}
        <form method="GET" action="{{ route('saved.index') }}" class="flex flex-col gap-space-md">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-space-sm">
                <div class="md:col-span-6 relative">
                    <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-on-surface-variant text-[20px]">search</span>
                    <input type="search" name="search" value="{{ $search }}"
                           class="w-full h-11 pl-11 pr-4 rounded-lg bg-surface-container-lowest text-on-surface placeholder:text-outline text-body-md shadow-sm focus:outline-none focus:ring-2 focus:ring-primary/20 transition-all"
                           placeholder="সংরক্ষিত আইটেম বা দাতার নাম খুঁজুন..."/>
                </div>
                <div class="md:col-span-3 relative">
                    <select name="status" onchange="this.form.submit()"
                            class="w-full h-11 pl-3.5 pr-8 rounded-lg bg-surface-container-lowest text-on-surface text-label-lg shadow-sm appearance-none focus:outline-none focus:ring-2 focus:ring-primary/20 cursor-pointer">
                        @foreach(['all' => 'সব অবস্থা (All Status)', 'available' => 'এখনই উন্মুক্ত (Available)', 'pending' => 'আলোচনাধীন (Pending Claim)', 'given' => 'হস্তান্তরিত (Handed Over)'] as $value => $label)
                            <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-on-surface-variant pointer-events-none text-[18px]">expand_more</span>
                </div>
                <div class="md:col-span-3 relative">
                    <select name="sort" onchange="this.form.submit()"
                            class="w-full h-11 pl-3.5 pr-8 rounded-lg bg-surface-container-lowest text-on-surface text-label-lg shadow-sm appearance-none focus:outline-none focus:ring-2 focus:ring-primary/20 cursor-pointer">
                        @foreach(['recent' => 'সম্প্রতি সংরক্ষিত (Recently Saved)', 'nearest' => 'নিকটতম সেফ হাব (Nearest Safe Hub)', 'urgent' => 'দ্রুত প্রয়োজন (High Urgency)'] as $value => $label)
                            <option value="{{ $value }}" @selected($sort === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-on-surface-variant pointer-events-none text-[18px]">sort</span>
                </div>
            </div>

            {{-- Category chips --}}
            <div class="flex items-center gap-space-xs overflow-x-auto pb-1 no-scrollbar">
                <a href="{{ route('saved.index', array_filter(['search' => $search, 'status' => $status, 'sort' => $sort])) }}"
                   class="px-4 py-1.5 rounded-full font-label-md text-label-md shadow-sm shrink-0 transition-all {{ $category === 'all' ? 'bg-primary text-on-primary' : 'bg-surface-container-lowest text-on-surface-variant hover:bg-surface-container' }}">
                    সকল সংরক্ষিত ({{ $stats['total'] }})
                </a>
                @foreach($chips as $chip)
                    <a href="{{ route('saved.index', array_filter(['search' => $search, 'status' => $status, 'sort' => $sort, 'category' => $chip['slug']])) }}"
                       class="px-4 py-1.5 rounded-full font-label-md text-label-md shadow-sm shrink-0 transition-all {{ $category === $chip['slug'] ? 'bg-primary text-on-primary' : 'bg-surface-container-lowest text-on-surface-variant hover:bg-surface-container' }}">
                        {{ $chip['label'] }} ({{ $chip['count'] }})
                    </a>
                @endforeach
            </div>
        </form>

        @if(session('status'))
            <div class="flex items-center gap-2 p-space-sm rounded-xl bg-primary-fixed/50 text-on-primary-fixed font-label-md text-label-md">
                <span class="material-symbols-outlined text-[18px]">check_circle</span> {{ session('status') }}
            </div>
        @endif

        {{-- Grid --}}
        @if($cards->isEmpty())
            <div class="flex flex-col items-center gap-space-md py-space-2xl text-center rounded-2xl bg-surface-container-lowest shadow-sm px-gutter-mobile">
                <span class="w-16 h-16 rounded-full bg-surface-container flex items-center justify-center text-primary">
                    <span class="material-symbols-outlined text-[30px]">bookmark_border</span>
                </span>
                <div class="max-w-md">
                    <h2 class="font-title-md text-title-md text-on-surface font-bold">এখনও কোনো উপহার সংরক্ষিত নেই</h2>
                    <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant mt-1">
                        পছন্দের উপহারের কার্ডে বুকমার্ক চিহ্নে চাপ দিলে সেটি এই ব্যক্তিগত তালিকায় যোগ হবে — হস্তান্তরের আগেই যেন আপনি আবেদন করতে পারেন।
                    </p>
                </div>
                <a href="{{ route('listings.index') }}"
                   class="inline-flex items-center gap-2 px-space-md py-space-sm rounded-lg bg-primary text-on-primary font-label-lg text-label-lg">
                    <span class="material-symbols-outlined text-[18px]">explore</span> উপহার ব্রাউজ করুন
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-space-lg">
                @foreach($cards as $save)
                    @php
                        $listing = $save->listing;
                        $open = $listing->isAvailable();
                        $statusLabel = $open ? 'উন্মুক্ত' : ($listing->claim_status === 'requested' ? 'আলোচনাধীন' : 'হস্তান্তরিত');
                        $statusTone = $open ? 'bg-primary-fixed text-on-primary-fixed' : 'bg-surface-container-high text-on-surface-variant';
                    @endphp
                    <article class="group flex flex-col rounded-2xl bg-surface-container-lowest shadow-sm hover:shadow-md transition-all duration-300 overflow-hidden">
                        <div class="relative aspect-[4/3] w-full overflow-hidden bg-surface-container">
                            <a href="{{ route('listings.show', $listing) }}" class="block w-full h-full">
                                <img alt="" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                     src="{{ $listing->primaryPhoto() }}" alt="{{ $listing->title }}"/>
                            </a>
                            <div class="absolute top-2.5 left-2.5 flex flex-col gap-1">
                                <span class="bg-primary text-on-primary font-label-sm text-label-sm font-bold px-2 py-0.5 rounded-full shadow-sm">100% FREE GIFT</span>
                                <span class="{{ $statusTone }} font-label-sm text-label-sm font-semibold px-2 py-0.5 rounded-full shadow-sm">{{ $statusLabel }}</span>
                            </div>
                            <form method="POST" action="{{ route('saved.destroy', $listing) }}" class="absolute top-2.5 right-2.5">
                                @csrf @method('DELETE')
                                <button type="submit" aria-label="{{ $listing->title }} সংরক্ষণ তালিকা থেকে সরান"
                                        class="w-8 h-8 rounded-full bg-surface-container-lowest/95 backdrop-blur-md text-primary flex items-center justify-center shadow-sm hover:bg-surface-container">
                                    <span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">bookmark</span>
                                </button>
                            </form>
                        </div>

                        <div class="p-space-md flex flex-col flex-1 justify-between gap-space-sm">
                            <div class="flex flex-col gap-1">
                                <div class="flex items-center justify-between gap-2 text-on-surface-variant font-label-sm text-label-sm">
                                    <span class="flex items-center gap-1 text-primary font-medium min-w-0">
                                        <span class="material-symbols-outlined text-[14px] shrink-0">location_on</span>
                                        @php $dist = \App\Support\Distance::toListing($listing); @endphp
                                        <span class="truncate">{{ $listing->area }}@if($dist) • {{ $dist['label'] }} দূরে@endif</span>
                                    </span>
                                    <span class="shrink-0">{{ $listing->listedAgo() }}</span>
                                </div>
                                <h3 class="font-title-sm text-title-sm text-on-surface font-bold line-clamp-2">
                                    <a href="{{ route('listings.show', $listing) }}" class="hover:text-primary transition-colors">{{ $listing->title }}</a>
                                </h3>
                                <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant line-clamp-2">{{ $listing->description }}</p>
                                <p class="flex items-center gap-1 font-label-sm text-label-sm text-on-surface-variant mt-0.5 min-w-0">
                                    <span class="material-symbols-outlined text-[14px] text-primary shrink-0">hub</span>
                                    <span class="truncate">{{ $listing->hubLine() }}</span>
                                </p>
                            </div>

                            <div class="flex items-center gap-2 pt-space-xs">
                                @if($open)
                                    <a href="{{ route('listings.show', $listing) }}#request"
                                       class="flex-1 inline-flex items-center justify-center gap-1.5 px-space-sm py-2 rounded-lg bg-primary text-on-primary font-label-md text-label-md">
                                        <span class="material-symbols-outlined text-[16px]">volunteer_activism</span> আবেদন করুন
                                    </a>
                                @else
                                    <span class="flex-1 inline-flex items-center justify-center gap-1.5 px-space-sm py-2 rounded-lg bg-surface-container text-on-surface-variant font-label-md text-label-md">
                                        <span class="material-symbols-outlined text-[16px]">hourglass_top</span> {{ $statusLabel }}
                                    </span>
                                @endif
                                <a href="{{ route('listings.show', $listing) }}"
                                   class="shrink-0 w-9 h-9 inline-flex items-center justify-center rounded-lg bg-surface-container text-on-surface-variant hover:bg-surface-container-high"
                                   aria-label="{{ $listing->title }} বিস্তারিত">
                                    <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
