@extends('layouts.app')

@section('title', 'ক্যাম্পেইন · Community Campaigns · Hiba')

@php
    /*
     * Every number on this page is counted, not typed.
     *
     * The design it replaces quoted 4,520 items, 12 partner hubs, four collection centres
     * named after places Hiba has no hub in, and three campaigns that did not exist. What
     * follows reads campaigns, categories, gifts and hubs from the database, so a drive with
     * nothing collected says zero, and the "needs" list is what neighbours actually asked for.
     */
    $drives = $campaigns ?? collect();
    $featured = $featured ?? null;

    // Categories that have a public gift needing a home right now.
    $needs = $categories
        ->filter(fn ($c) => $c->slug !== 'all')
        ->map(fn ($c) => [
            'slug' => $c->slug,
            'label' => $c->label,
            'glyph' => $c->glyph,
            'count' => $needsByCategory[$c->slug] ?? 0,
        ])
        ->sortByDesc('count')
        ->values();

    $totalGifts = $needsByCategory->sum();
    $hubCount = $hubs->count();
@endphp

@section('content')
<div class="w-full max-w-[1280px] mx-auto px-margin py-space-lg flex flex-col gap-space-xl">

    {{-- ───────────────────────────── header ───────────────────────────── --}}
    <header class="flex flex-col lg:flex-row lg:items-end justify-between gap-space-lg">
        <div class="max-w-3xl flex flex-col gap-space-xs">
            <span class="inline-flex items-center gap-space-xs px-space-sm py-[3px] rounded-full bg-surface-container-high w-fit">
                <span class="material-symbols-outlined text-[16px] text-primary">volunteer_activism</span>
                <span class="font-label-sm text-label-sm text-primary uppercase tracking-wider font-semibold">সামষ্টিক উদ্যোগ · Community Drives</span>
            </span>
            <h1 class="font-headline-md lg:font-display-lg text-headline-md lg:text-display-lg text-on-surface tracking-tight leading-tight">
                ক্যাম্পেইন ও সম্মিলিত উপহার অভিযান
            </h1>
            <p class="font-body-md text-body-md text-on-surface-variant">
                শীত, নতুন শিক্ষাবর্ষ বা রমজানের মতো সময়ে প্রতিবেশীরা একসাথে উপহার জোগাড় করেন। নিচের সংখ্যাগুলো
                সাইটের আসল হিসাব — কতগুলো উপহার এখনো কারও কাছে যায়নি, আর কোন এলাকায় সবচেয়ে বেশি দরকার।
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-space-sm bg-surface-container-lowest p-space-sm rounded-xl shadow-sm">
            <div class="flex items-center gap-space-xs px-space-md py-space-xs rounded-lg bg-surface-container-low">
                <span class="w-2.5 h-2.5 rounded-full bg-primary"></span>
                <span class="font-title-sm text-title-sm text-on-surface">{{ $drives->total() }}</span>
                <span class="font-body-sm text-body-sm text-on-surface-variant">চলমান ড্রাইভ</span>
            </div>
            <a href="{{ route('listings.index') }}" class="flex items-center gap-space-xs px-space-md py-space-xs rounded-lg bg-surface-container-low hover:bg-surface-container-high">
                <span class="material-symbols-outlined text-[18px] text-primary">inventory_2</span>
                <span class="font-title-sm text-title-sm text-on-surface">{{ number_format($totalGifts) }}</span>
                <span class="font-body-sm text-body-sm text-on-surface-variant">উপহার অপেক্ষমাণ</span>
            </a>
            <a href="{{ route('hubs.map') }}" class="flex items-center gap-space-xs px-space-md py-space-xs rounded-lg bg-surface-container-low hover:bg-surface-container-high">
                <span class="material-symbols-outlined text-[18px] text-secondary">hub</span>
                <span class="font-title-sm text-title-sm text-on-surface">{{ $hubCount }}</span>
                <span class="font-body-sm text-body-sm text-on-surface-variant">সক্রিয় সেফ হাব</span>
            </a>
        </div>
    </header>

    {{-- ───────────────────────────── the featured drive, if there is one ───────────────────────────── --}}
    @if($featured)
        @php
            $goal = max(1, (int) $featured->goal_count);
            $raised = (int) $featured->raised_count;
            $pct = min(100, (int) round($raised / $goal * 100));
        @endphp
        <section class="bg-surface-container-lowest rounded-2xl overflow-hidden shadow-md">
            <div class="grid grid-cols-1 lg:grid-cols-12">
                <div class="lg:col-span-5 relative min-h-[220px]">
                    <img src="/images/40b5448adb11.jpg" alt="" class="absolute inset-0 w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent flex items-end p-space-lg">
                        <div class="text-white">
                            <p class="font-label-sm text-label-sm uppercase tracking-wider text-primary-fixed">{{ $featured->eyebrow ?: 'Spotlight' }}</p>
                            <p class="font-headline-sm text-headline-sm font-bold">{{ $featured->title }}</p>
                        </div>
                    </div>
                </div>
                <div class="lg:col-span-7 p-space-lg flex flex-col gap-space-sm justify-between">
                    <div class="flex flex-col gap-space-xs">
                        <h2 class="font-headline-md text-headline-md text-on-surface">{{ $featured->title }}</h2>
                        @if($featured->eyebrow_bn)
                            <p class="font-title-sm text-title-sm text-primary">{{ $featured->eyebrow_bn }}</p>
                        @endif
                        <p class="font-body-sm text-body-sm text-on-surface-variant">{{ $featured->summary }}</p>
                    </div>

                    <div class="p-space-md rounded-xl bg-surface-container-low flex flex-col gap-space-xs">
                        <div class="flex items-baseline justify-between">
                            <div class="flex items-baseline gap-space-xs">
                                <span class="font-headline-md text-headline-md text-primary font-bold">{{ number_format($raised) }}</span>
                                <span class="font-body-sm text-body-sm text-on-surface-variant">/ {{ number_format($goal) }} জমা পড়েছে</span>
                            </div>
                            <span class="font-title-sm text-title-sm text-primary font-bold">{{ $pct }}%</span>
                        </div>
                        <div class="w-full bg-surface-container-highest h-3 rounded-full overflow-hidden">
                            <div class="bg-primary h-full rounded-full transition-all" style="width: {{ $pct }}%"></div>
                        </div>
                        <p class="font-label-sm text-label-sm text-on-surface-variant">
                            {{ number_format(max(0, $goal - $raised)) }}টি বাকি — আপনার একটি উপহারই হিসাবটা বদলে দিতে পারে।
                        </p>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-space-sm">
                        <a href="{{ route('listings.create', ['campaign' => $featured->slug]) }}"
                           class="flex-1 inline-flex items-center justify-center gap-space-xs bg-primary hover:bg-primary-container text-on-primary px-space-lg py-space-sm rounded-lg font-label-lg text-label-lg">
                            <span class="material-symbols-outlined text-[18px]">add_circle</span> এই অভিযানে উপহার দিন
                        </a>
                        <a href="{{ route('campaigns.show', $featured) }}"
                           class="inline-flex items-center justify-center gap-space-xs bg-surface-container-high hover:bg-surface-variant text-on-surface px-space-md py-space-sm rounded-lg font-label-lg text-label-lg">
                            বিস্তারিত <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                        </a>
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- ───────────────────────────── what neighbours asked for ───────────────────────────── --}}
    <section class="flex flex-col gap-space-md">
        <div class="flex items-end justify-between gap-space-sm">
            <div>
                <h2 class="font-headline-sm text-headline-sm text-on-surface tracking-tight">এখন সবচেয়ে বেশি দরকার</h2>
                <p class="font-body-sm text-body-sm text-on-surface-variant">পাবলিক তালিকায় অপেক্ষমাণ উপহার, ক্যাটাগরি অনুযায়ী — ছোঁয়ালে সেই তালিকায় যাবেন।</p>
            </div>
            <a href="{{ route('listings.index') }}" class="hidden sm:inline-flex font-label-md text-label-md text-primary hover:underline items-center gap-1">
                সব উপহার <span class="material-symbols-outlined text-[14px]">arrow_forward</span>
            </a>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-space-sm">
            @forelse($needs as $need)
                <a href="{{ route('listings.index', ['category' => $need['slug']]) }}"
                   class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm hover:shadow-md transition-shadow flex flex-col gap-space-xs {{ $need['count'] === 0 ? 'opacity-60' : '' }}">
                    {{-- Categories store an emoji; the page draws the Material symbol instead so
                         it looks the same on every device (see App\Support\Glyphs). --}}
                    <span class="material-symbols-outlined text-[22px] text-primary">{{ \App\Support\Glyphs::forCategory($need['slug']) }}</span>
                    <span class="font-label-lg text-label-lg text-on-surface">{{ $need['label'] }}</span>
                    <span class="font-body-sm text-body-sm text-on-surface-variant">
                        {{ $need['count'] ? $need['count'].'টি উপহার অপেক্ষমাণ' : 'এখন কিছু নেই — আপনি দিতে পারেন' }}
                    </span>
                </a>
            @empty
                <p class="col-span-2 md:col-span-4 font-body-sm text-body-sm text-on-surface-variant">ক্যাটাগরি এখনো যোগ করা হয়নি।</p>
            @endforelse
        </div>
    </section>

    {{-- ───────────────────────────── the drives ───────────────────────────── --}}
    <section class="flex flex-col gap-space-md">
        <div class="flex items-end justify-between gap-space-sm">
            <div>
                <h2 class="font-headline-sm text-headline-sm text-on-surface tracking-tight">চলমান ও আসন্ন ড্রাইভ</h2>
                <p class="font-body-sm text-body-sm text-on-surface-variant">প্রতিটি অগ্রগতি ডেটাবেস থেকে — কেউ জমা দিলে সাথে সাথে বাড়ে।</p>
            </div>
        </div>

        @if($drives->isEmpty())
            <div class="bg-surface-container-lowest rounded-xl p-space-lg text-center shadow-sm flex flex-col items-center gap-space-sm">
                <span class="material-symbols-outlined text-[32px] text-outline">campaign</span>
                <p class="font-body-md text-body-md text-on-surface">এখন কোনো ড্রাইভ চালু নেই।</p>
                <p class="font-body-sm text-body-sm text-on-surface-variant">স্টুয়ার্ড নতুন ড্রাইভ খুললে এখানে দেখা যাবে। ততক্ষণ সাধারণ উপহার তালিকা দেখুন।</p>
                <a href="{{ route('listings.index') }}" class="mt-space-xs inline-flex items-center gap-space-xs bg-primary text-on-primary px-space-md py-space-sm rounded-lg font-label-lg text-label-lg">
                    উপহার দেখুন <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter">
                @foreach($drives as $drive)
                    @php
                        $g = max(1, (int) $drive->goal_count);
                        $r = (int) $drive->raised_count;
                        $p = min(100, (int) round($r / $g * 100));
                    @endphp
                    <article class="bg-surface-container-lowest rounded-2xl overflow-hidden shadow-sm hover:shadow-lg transition-shadow flex flex-col">
                        <div class="p-space-lg flex flex-col gap-space-xs flex-1">
                            <div class="flex items-center gap-space-xs">
                                <span class="w-9 h-9 rounded-lg bg-primary-fixed text-on-primary-fixed flex items-center justify-center">
                                    <span class="material-symbols-outlined text-[18px]">{{ $drive->icon ?: 'volunteer_activism' }}</span>
                                </span>
                                <span class="font-label-sm text-label-sm text-on-surface-variant">{{ $drive->eyebrow }}</span>
                            </div>
                            <h3 class="font-title-md text-title-md text-on-surface font-bold leading-snug">{{ $drive->title }}</h3>
                            @if($drive->eyebrow_bn)<p class="font-body-sm text-body-sm text-primary">{{ $drive->eyebrow_bn }}</p>@endif
                            <p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-3">{{ $drive->summary }}</p>

                            <div class="mt-space-sm bg-surface-container-low p-space-sm rounded-xl">
                                <div class="flex items-center justify-between">
                                    <span class="font-title-sm text-title-sm text-on-surface font-bold">{{ number_format($r) }} / {{ number_format($g) }}</span>
                                    <span class="font-label-sm text-label-sm text-primary font-semibold">{{ $p }}%</span>
                                </div>
                                <div class="w-full bg-surface-container-highest h-2 rounded-full overflow-hidden mt-1.5">
                                    <div class="bg-primary h-full rounded-full" style="width: {{ $p }}%"></div>
                                </div>
                            </div>
                        </div>
                        <div class="p-space-lg pt-0">
                            <a href="{{ route('listings.create', ['campaign' => $drive->slug]) }}"
                               class="w-full inline-flex items-center justify-center gap-space-xs bg-primary hover:bg-primary-container text-on-primary py-space-sm px-space-md rounded-lg font-label-lg text-label-lg">
                                <span class="material-symbols-outlined text-[18px]">add_circle</span> এই অভিযানে দিন
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            @if($drives->hasPages())
                <div class="pt-space-sm">{{ $drives->links() }}</div>
            @endif
        @endif
    </section>

    {{-- ───────────────────────────── how it works ───────────────────────────── --}}
    <section class="bg-surface-container-low p-space-lg rounded-2xl flex flex-col gap-space-lg">
        <div class="max-w-3xl">
            <span class="font-label-sm text-label-sm text-primary uppercase tracking-wider font-semibold">কীভাবে কাজ করে</span>
            <h2 class="font-headline-sm text-headline-sm text-on-surface tracking-tight mt-1">হিবাতে সম্মিলিত উপহার কীভাবে চলে</h2>
            <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">কোনো টাকা নেই, কোনো ফি নেই — শুধু জিনিস আর মানুষের সময়।</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">
            @foreach([
                ['1', 'চাহিদা জানানো', 'দরকার যেটা, সেটাই তালিকায় আসে — কেউ উপহার চাইলে অনুরোধ পাঠায়, লুকানো কিছু নেই।'],
                ['2', 'দাতা সিদ্ধান্ত নেন', 'দাতা দেখেন কে চেয়েছে, তারপর মাধ্যম (সরাসরি / কুরিয়ার / হাব) আর সময় ঠিক করেন।'],
                ['3', 'যাচাই করে হস্তান্তর', 'ছয় ডিজিটের কোড মিললেই হস্তান্তর সম্পন্ন — দুজনের সম্মতি ছাড়া বন্ধ হয় না।'],
            ] as [$n, $title, $body])
                <div class="bg-surface-container-lowest p-space-lg rounded-xl flex flex-col gap-space-xs shadow-sm">
                    <span class="w-9 h-9 rounded-full bg-primary-fixed text-on-primary-fixed font-title-sm text-title-sm flex items-center justify-center font-bold">{{ $n }}</span>
                    <h3 class="font-title-sm text-title-sm text-on-surface">{{ $title }}</h3>
                    <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">{{ $body }}</p>
                </div>
            @endforeach
        </div>

        <div class="bg-surface-container-lowest p-space-lg rounded-xl flex flex-col lg:flex-row lg:items-center justify-between gap-space-md shadow-sm">
            <div class="flex items-start gap-space-md">
                <span class="w-11 h-11 rounded-full bg-primary-container text-on-primary flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[22px]">verified_user</span>
                </span>
                <div class="flex flex-col gap-1">
                    <h3 class="font-title-md text-title-md text-on-surface font-bold">শতভাগ অর্থমুক্ত প্রতিশ্রুতি</h3>
                    <p class="font-body-sm text-body-sm text-on-surface-variant max-w-2xl">হিবা কোনো লেনদেনের ফি নেয় না, অনুদানও নেয় না। এখানে শুধু জিনিস বদলায় — ভালোবাসা আর বিশ্বাসের সাথে।</p>
                </div>
            </div>
            <div class="flex flex-col sm:flex-row gap-space-sm shrink-0">
                <a href="{{ route('impact.index') }}" class="inline-flex items-center justify-center gap-space-xs bg-surface-container-high hover:bg-surface-variant text-on-surface px-space-md py-space-sm rounded-lg font-label-lg text-label-lg">
                    <span class="material-symbols-outlined text-[18px]">receipt_long</span> স্বচ্ছতার খতিয়ান
                </a>
                <a href="{{ route('hubs.map') }}" class="inline-flex items-center justify-center gap-space-xs bg-primary hover:bg-primary-container text-on-primary px-space-md py-space-sm rounded-lg font-label-lg text-label-lg">
                    নিকটস্থ হাব দেখুন
                </a>
            </div>
        </div>
    </section>
</div>
@endsection
