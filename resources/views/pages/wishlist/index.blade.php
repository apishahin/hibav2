{{--
    মর্যাদাপূর্ণ নাগরিক চাহিদা ও উইশলিস্ট — community_wishlist_requests_hiba.

    Hero with the live wish tracker → ward + urgency filters → the wish cards
    (each carrying its dignity/privacy promise) → the "how gifting works"
    panel. A wish here is a real pending request; the counters are counted.
--}}
@extends('layouts.app')

@section('title', 'কমিউনিটি উইশলিস্ট · Community Wishlist · Hiba')

@section('content')
<div class="flex flex-col w-full">
    <div class="max-w-[1280px] w-full mx-auto px-gutter-mobile lg:px-margin py-space-xl flex flex-col gap-space-lg">

        {{-- Hero --}}
        <section class="relative overflow-hidden rounded-2xl bg-surface-container-lowest shadow-sm p-space-lg lg:p-space-xl">
            <div class="absolute -left-24 -top-24 w-72 h-72 rounded-full bg-primary-fixed/30 blur-3xl pointer-events-none"></div>
            <div class="relative z-10 flex flex-col lg:flex-row lg:items-start justify-between gap-space-lg">
                <div class="max-w-2xl min-w-0">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-primary/10 text-primary font-label-sm text-label-sm font-semibold">
                        <span class="material-symbols-outlined text-[14px]">favorite</span> মর্যাদাপূর্ণ নাগরিক চাহিদা ও উইশলিস্ট | DIGNIFIED MUTUAL AID
                    </span>
                    <h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight mt-2">
                        প্রয়োজন প্রকাশে কোনো লজ্জা নেই — <span class="text-primary">প্রতিবেশীই প্রতিবেশীর সবচেয়ে বড় ভরসা</span>
                    </h1>
                    <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed mt-2">
                        সম্পূর্ণ পরিচয় সুরক্ষিত ও ১০০% মর্যাদাপূর্ণ ব্যবস্থা। আপনার ঘরে বা সন্তানের জন্য যা প্রয়োজন তা নিঃসঙ্কোচে জানান; পাড়ার সহমর্মী প্রতিবেশীরা তা উপহার ও পারস্পরিক সহযোগিতার মাধ্যমে পৌঁছে দেবেন। কোনো দান নয়, এটি আমাদের নাগরিক অধিকার ও ভ্রাতৃত্ব।
                    </p>
                    <div class="flex flex-wrap gap-2 mt-space-md">
                        <a href="{{ route('listings.create') }}"
                           class="inline-flex items-center gap-1.5 px-space-md py-2 rounded-lg bg-primary text-on-primary font-label-md text-label-md">
                            <span class="material-symbols-outlined text-[16px]">add_circle</span> + নতুন উইশলিস্ট / চাহিদা পোস্ট করুন
                        </a>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-2 rounded-full bg-surface-container font-label-sm text-label-sm text-on-surface-variant">
                            <span class="material-symbols-outlined text-[14px]">schedule</span> ৬০ সেকেন্ড ফর্ম
                        </span>
                    </div>
                </div>

                {{-- Live tracker --}}
                <div class="shrink-0 w-full lg:w-80 flex flex-col gap-2 p-space-md rounded-xl bg-surface-container-low">
                    <p class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-widest">লাইভ উইশ ট্র্যাকার</p>
                    <div class="flex items-end justify-between gap-2">
                        <div>
                            <p class="font-headline-md text-headline-md text-on-surface font-bold leading-none">{{ $stats['open'] }}টি</p>
                            <p class="font-label-sm text-label-sm text-on-surface-variant mt-1">সক্রিয় চাহিদা অপেক্ষা করছে</p>
                        </div>
                        <span class="px-2 py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm">
                            {{ $stats['urgent'] }}টি জরুরি
                        </span>
                    </div>
                    <div class="h-1.5 w-full rounded-full bg-surface-container-high overflow-hidden">
                        @php $pct = $stats['open'] + $stats['fulfilled'] > 0 ? round($stats['fulfilled'] / max(1, $stats['open'] + $stats['fulfilled']) * 100) : 0; @endphp
                        <div class="h-full bg-primary rounded-full" style="width: {{ $pct }}%"></div>
                    </div>
                    <p class="font-bilingual-hint text-[11px] text-on-surface-variant">
                        {{ $pct }}% উইশ পূরণ হয়েছে • {{ $stats['available'] }}টি উপহার এখনই উন্মুক্ত
                    </p>
                    <span class="inline-flex items-center gap-1.5 font-label-sm text-label-sm text-primary font-semibold">
                        <span class="material-symbols-outlined text-[14px]">verified_user</span> নিরাপদ হাব হস্তান্তর • ০ টাকা ও নিঃশর্ত উপহার
                    </span>
                </div>
            </div>
        </section>

        {{-- Filters --}}
        <form method="GET" action="{{ route('wishlist.index') }}" class="flex flex-col gap-space-sm">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-space-sm">
                <div class="md:col-span-6 relative">
                    <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-on-surface-variant text-[20px]">search</span>
                    <input type="search" name="search" value="{{ $search }}"
                           class="w-full h-11 pl-11 pr-4 rounded-lg bg-surface-container-lowest text-on-surface placeholder:text-outline text-body-md shadow-sm focus:outline-none focus:ring-2 focus:ring-primary/20"
                           placeholder="উইশ বা এলাকা খুঁজুন..."/>
                </div>
                <div class="md:col-span-4 relative">
                    <select name="ward" onchange="this.form.submit()"
                            class="w-full h-11 pl-10 pr-8 rounded-lg bg-surface-container-lowest text-on-surface text-label-lg shadow-sm appearance-none focus:outline-none focus:ring-2 focus:ring-primary/20">
                        <option value="all">সব এলাকা (All wards)</option>
                        @foreach($wards as $option)
                            <option value="{{ $option->id }}" @selected((string) $ward === (string) $option->id)>{{ $option->name_en }}</option>
                        @endforeach
                    </select>
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-primary text-[18px] pointer-events-none">location_on</span>
                    <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-on-surface-variant pointer-events-none text-[18px]">expand_more</span>
                </div>
                <div class="md:col-span-2">
                    <label class="flex items-center justify-center gap-2 h-11 rounded-lg bg-surface-container-lowest shadow-sm cursor-pointer font-label-md text-label-md text-on-surface">
                        <input type="checkbox" name="urgent" value="1" onchange="this.form.submit()" @checked($urgentOnly)
                               class="w-4 h-4 accent-[color:var(--color-primary)]"/>
                        <span class="material-symbols-outlined text-[16px] text-tertiary">emergency</span> জরুরি
                    </label>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('wishlist.index', ['urgent' => 1]) }}" class="px-3 py-1.5 rounded-full bg-surface-container-lowest shadow-sm font-label-md text-label-md text-tertiary">জরুরি চাহিদা (২৪ ঘণ্টা)</a>
                <a href="{{ route('wishlist.index') }}" class="px-3 py-1.5 rounded-full bg-primary text-on-primary shadow-sm font-label-md text-label-md">সব চাহিদা ({{ $stats['open'] }})</a>
                <a href="{{ route('listings.index') }}" class="px-3 py-1.5 rounded-full bg-surface-container-lowest shadow-sm font-label-md text-label-md text-on-surface-variant">উন্মুক্ত উপহার ({{ $stats['available'] }})</a>
            </div>
        </form>

        {{-- Wish cards --}}
        <section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-space-md">
            @forelse($wishes as $wish)
                @php
                    $listing = $wish->listing;
                    $urgent = (bool) ($listing->is_urgent ?? false);
                    $code = '#WSH-'.str_pad((string) $wish->id, 4, '0', STR_PAD_LEFT);
                @endphp
                <article class="flex flex-col rounded-2xl bg-surface-container-lowest shadow-sm overflow-hidden">
                    <div class="flex items-center justify-between gap-2 px-space-md py-space-sm border-b border-outline-variant/40">
                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full font-label-sm text-label-sm font-semibold {{ $urgent ? 'bg-tertiary-fixed text-on-tertiary-fixed' : 'bg-secondary-fixed text-on-secondary-fixed' }}">
                            <span class="material-symbols-outlined text-[13px]">{{ $urgent ? 'emergency' : 'schedule' }}</span>
                            {{ $urgent ? 'অতি জরুরি' : 'নমনীয়' }}
                        </span>
                        <span class="font-label-sm text-label-sm text-on-surface-variant">{{ $wish->created_at->diffForHumans(short: true) }}</span>
                    </div>

                    <div class="flex flex-col gap-2 p-space-md flex-1">
                        <p class="font-label-sm text-label-sm text-on-surface-variant font-mono">{{ $code }}</p>
                        <h2 class="font-title-sm text-title-sm text-on-surface font-bold leading-snug">
                            {{ $listing?->title ?? \Illuminate\Support\Str::limit($wish->message, 60) }}
                        </h2>
                        <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant line-clamp-3">
                            {{ \Illuminate\Support\Str::limit($wish->message, 180) }}
                        </p>
                        <p class="flex items-center gap-1 font-label-sm text-label-sm text-on-surface-variant min-w-0">
                            <span class="material-symbols-outlined text-[14px] text-primary shrink-0">location_on</span>
                            <span class="truncate">{{ $listing?->area ?? $wish->requester?->area ?? 'ঢাকা' }}{{ $listing?->safeHub ? ' • '.$listing->safeHub->name_en : '' }}</span>
                        </p>

                        <div class="mt-auto pt-space-xs flex items-center gap-2">
                            @if($listing)
                                <a href="{{ route('listings.show', $listing) }}"
                                   class="flex-1 inline-flex items-center justify-center gap-1.5 px-space-sm py-2 rounded-lg bg-primary text-on-primary font-label-md text-label-md">
                                    <span class="material-symbols-outlined text-[16px]">volunteer_activism</span> আমি দিতে চাই
                                </a>
                            @else
                                <a href="{{ route('listings.create') }}"
                                   class="flex-1 inline-flex items-center justify-center gap-1.5 px-space-sm py-2 rounded-lg bg-primary text-on-primary font-label-md text-label-md">
                                    <span class="material-symbols-outlined text-[16px]">add_circle</span> উপহার দিন
                                </a>
                            @endif
                            <span class="shrink-0 inline-flex items-center gap-1 px-2 py-2 rounded-lg bg-surface-container font-label-sm text-label-sm text-on-surface-variant">
                                <span class="material-symbols-outlined text-[14px]">lock</span> গোপন
                            </span>
                        </div>
                    </div>
                </article>
            @empty
                <div class="md:col-span-2 lg:col-span-3 flex flex-col items-center gap-space-sm py-space-2xl text-center rounded-2xl bg-surface-container-lowest shadow-sm px-gutter-mobile">
                    <span class="w-16 h-16 rounded-full bg-surface-container flex items-center justify-center text-primary">
                        <span class="material-symbols-outlined text-[30px]">favorite</span>
                    </span>
                    <h2 class="font-title-md text-title-md text-on-surface font-bold">এই মুহূর্তে কোনো খোলা চাহিদা নেই</h2>
                    <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant max-w-md">
                        আপনার নিজের প্রয়োজন থাকলে নির্দ্বিধায় জানান — পরিচয় সম্পূর্ণ গোপন থাকবে, আর উপহার মিলে গেলে সেফ হাবে ওটিপিতে হস্তান্তর হবে।
                    </p>
                    <a href="{{ route('listings.create') }}" class="inline-flex items-center gap-2 px-space-md py-space-sm rounded-lg bg-primary text-on-primary font-label-lg text-label-lg">
                        <span class="material-symbols-outlined text-[18px]">add_circle</span> চাহিদা পোস্ট করুন
                    </a>
                </div>
            @endforelse
        </section>

        {{-- How it works --}}
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-space-md">
            <div class="lg:col-span-7 rounded-2xl bg-surface-container-lowest shadow-sm p-space-md lg:p-space-lg flex flex-col gap-space-sm">
                <h2 class="font-title-md text-title-md text-on-surface font-bold flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary">handshake</span> আমি কীভাবে উপহার দিয়ে উইশ পূরণ করব?
                </h2>
                <ol class="flex flex-col gap-2.5">
                    @foreach([
                        ['১', 'চাহিদাটি পড়ুন', 'প্রতিটি উইশে প্রয়োজন ও এলাকা লেখা থাকে — পরিচয় নয়, শুধু প্রয়োজন।'],
                        ['২', 'উপহার হিসেবে দিন', 'আপনার কাছে থাকা সামগ্রী দিয়ে উপহার পোস্ট করুন বা সরাসরি উইশের সাথে মিলিয়ে দিন।'],
                        ['৩', 'সেফ হাবে হস্তান্তর', 'দিনের আলোয় নির্বাচিত সেফ হাবে ৬-ডিজিট ওটিপি মিলিয়ে হস্তান্তর সম্পন্ন হবে।'],
                    ] as [$n, $t, $b])
                        <li class="flex items-start gap-2.5">
                            <span class="w-7 h-7 rounded-full bg-primary text-on-primary flex items-center justify-center font-label-md text-label-md shrink-0">{{ $n }}</span>
                            <div class="min-w-0">
                                <p class="font-label-lg text-label-lg text-on-surface font-semibold">{{ $t }}</p>
                                <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">{{ $b }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>

            <div class="lg:col-span-5 rounded-2xl bg-primary text-on-primary p-space-md lg:p-space-lg flex flex-col gap-space-sm">
                <span class="inline-flex items-center gap-1.5 font-label-sm text-label-sm text-on-primary/80">
                    <span class="material-symbols-outlined text-[15px]">shield</span> ১০০% পরিচয় ও সম্মান সুরক্ষিত
                </span>
                <p class="font-title-sm text-title-sm font-bold">প্রয়োজন প্রকাশ করা নাগরিক অধিকার</p>
                <ul class="flex flex-col gap-1.5 font-bilingual-hint text-bilingual-hint text-on-primary/90">
                    <li class="flex items-start gap-1.5"><span class="material-symbols-outlined text-[15px]">check_circle</span> নাম ও ফোন নম্বর পাবলিক পেজে যায় না</li>
                    <li class="flex items-start gap-1.5"><span class="material-symbols-outlined text-[15px]">check_circle</span> কোনো টাকা, বিকাশ বা দরদাম নেই</li>
                    <li class="flex items-start gap-1.5"><span class="material-symbols-outlined text-[15px]">check_circle</span> ব্যবহার শেষে উপহার ফিরিয়ে দিয়ে অন্যকে সাহায্য</li>
                </ul>
                @if($myWishes->isNotEmpty())
                    <div class="mt-auto pt-space-sm border-t border-on-primary/20">
                        <p class="font-label-sm text-label-sm text-on-primary/80 mb-1.5">আপনার সাম্প্রতিক চাহিদা</p>
                        @foreach($myWishes as $mine)
                            <p class="font-label-sm text-label-sm text-on-primary/90 truncate">• {{ \Illuminate\Support\Str::limit($mine->listing?->title ?? $mine->message, 48) }} <span class="text-on-primary/60">({{ $mine->status }})</span></p>
                        @endforeach
                    </div>
                @endif
                <a href="{{ route('requests.index') }}" class="mt-space-xs inline-flex items-center justify-center gap-1.5 px-space-sm py-2 rounded-lg bg-surface-container-lowest text-primary font-label-md text-label-md">
                    <span class="material-symbols-outlined text-[16px]">inbox</span> আমার আবেদনসমূহ
                </a>
            </div>
        </section>
    </div>
</div>
@endsection
