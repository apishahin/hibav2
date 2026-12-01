{{--
    রিপোর্ট গ্রহণ নিশ্চিতকরণ (whistleblower receipt).

    The design's "trust gate" confirmation: the reference code, the queue state,
    what happens next and the promise that no identity is ever published. A
    reporter can open this page again later from the Safety Centre.
--}}
@extends('layouts.app')

@section('title', 'রিপোর্ট গ্রহণ সম্পন্ন · ' . $report->reference . ' · Hiba')

@section('content')
<div class="flex flex-col w-full">
    <div class="max-w-[840px] w-full mx-auto px-gutter-mobile lg:px-margin py-space-xl flex flex-col gap-space-md">

        <div class="flex flex-col items-center text-center gap-space-sm rounded-2xl bg-surface-container-lowest shadow-sm p-space-lg lg:p-space-xl">
            <span class="w-16 h-16 rounded-full bg-primary-fixed text-on-primary-fixed flex items-center justify-center">
                <span class="material-symbols-outlined text-[32px]">verified_user</span>
            </span>
            <h1 class="font-headline-md text-headline-md text-on-surface font-bold tracking-tight">রিপোর্টটি সম্পূর্ণ গোপনীয়ভাবে গ্রহণ করা হয়েছে</h1>
            <p class="font-title-sm text-title-sm text-primary-container font-semibold">Civic Trust &amp; Incident Reporting Portal</p>
            <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant max-w-xl">
                আপনার তথ্য নাগরিক ন্যায়পাল সেলে পৌঁছেছে। এই রেফারেন্স কোডটি সংরক্ষণ করুন — পরবর্তীতে অবস্থা জানতে এটিই ব্যবহার হবে।
            </p>

            <div class="flex flex-col items-center gap-1 px-space-lg py-space-md rounded-2xl bg-surface-container-low mt-space-xs">
                <span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-widest">রিপোর্ট রেফারেন্স</span>
                <span class="font-headline-md text-headline-md font-bold text-primary font-mono tracking-wider">{{ $report->reference }}</span>
                <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm mt-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-secondary animate-pulse"></span> পর্যালোচনার অপেক্ষায় ({{ ucfirst($report->status) }})
                </span>
            </div>
        </div>

        {{-- What was filed --}}
        <section class="rounded-2xl bg-surface-container-lowest shadow-sm p-space-md lg:p-space-lg flex flex-col gap-space-sm">
            <h2 class="font-title-sm text-title-sm text-on-surface font-bold flex items-center gap-2">
                <span class="material-symbols-outlined text-primary">receipt_long</span> জমা দেওয়া তথ্যের সারসংক্ষেপ
            </h2>
            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-space-sm">
                <div class="flex flex-col gap-0.5">
                    <dt class="font-label-sm text-label-sm text-on-surface-variant">অভিযোগের ধরন</dt>
                    <dd class="font-label-lg text-label-lg text-on-surface font-semibold">{{ $report->reason }}</dd>
                </div>
                <div class="flex flex-col gap-0.5">
                    <dt class="font-label-sm text-label-sm text-on-surface-variant">গুরুত্ব</dt>
                    <dd class="font-label-lg text-label-lg text-on-surface font-semibold">{{ $report->severityLabel() }}</dd>
                </div>
                <div class="flex flex-col gap-0.5">
                    <dt class="font-label-sm text-label-sm text-on-surface-variant">সংশ্লিষ্ট উপহার</dt>
                    <dd class="font-label-lg text-label-lg text-on-surface font-semibold">{{ $report->listing?->title ?? 'নির্দিষ্ট উপহার নয়' }}</dd>
                </div>
                <div class="flex flex-col gap-0.5">
                    <dt class="font-label-sm text-label-sm text-on-surface-variant">জমা দেওয়ার সময়</dt>
                    <dd class="font-label-lg text-label-lg text-on-surface font-semibold">{{ $report->created_at->format('d M Y, h:i A') }}</dd>
                </div>
            </dl>
            <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant border-t border-outline-variant/40 pt-space-sm">
                {{ \Illuminate\Support\Str::limit($report->detail, 320) }}
            </p>
        </section>

        {{-- Next steps --}}
        <section class="rounded-2xl bg-surface-container-lowest shadow-sm p-space-md lg:p-space-lg flex flex-col gap-space-sm">
            <h2 class="font-title-sm text-title-sm text-on-surface font-bold flex items-center gap-2">
                <span class="material-symbols-outlined text-primary">timeline</span> এরপর কী হবে
            </h2>
            <ol class="flex flex-col gap-2.5">
                @foreach([
                    ['১', 'প্রাথমিক যাচাই', 'স্টুয়ার্ড দল ২৪ ঘণ্টার মধ্যে রিপোর্টটি যাচাই করে প্রমাণ ও সাক্ষীর তথ্য সংগ্রহ করবে।'],
                    ['২', 'নিরপেক্ষ পর্যালোচনা', 'দুইজন স্টুয়ার্ড স্বতন্ত্রভাবে ঘটনাটি পর্যালোচনা করবেন; প্রয়োজনে মিডিয়েটর ডেস্কের মতামত নেওয়া হবে।'],
                    ['৩', 'সিদ্ধান্ত ও নোটিশ', 'উপহার সাময়িকভাবে স্থগিত, সদস্য সতর্কীকরণ বা অ্যাকাউন্ট স্থগিত — যে সিদ্ধান্তই হোক, এই কোডে জানানো হবে।'],
                ] as [$n, $title, $body])
                    <li class="flex items-start gap-2.5">
                        <span class="w-7 h-7 rounded-full bg-primary text-on-primary flex items-center justify-center font-label-md text-label-md shrink-0">{{ $n }}</span>
                        <div class="min-w-0">
                            <p class="font-label-lg text-label-lg text-on-surface font-semibold">{{ $title }}</p>
                            <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">{{ $body }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
            <div class="flex items-center justify-between gap-2 p-space-sm rounded-xl bg-surface-container-low">
                <span class="font-label-sm text-label-sm text-on-surface-variant">বর্তমানে পর্যালোচনাধীন রিপোর্ট</span>
                <span class="font-label-lg text-label-lg text-on-surface font-bold">{{ $queue }}টি</span>
            </div>
        </section>

        <div class="flex flex-col sm:flex-row gap-2">
            <a href="{{ route('home') }}" class="inline-flex items-center justify-center gap-2 px-space-md py-space-sm rounded-lg bg-primary text-on-primary font-label-lg text-label-lg">
                <span class="material-symbols-outlined text-[18px]">home</span> হোমপেইজে ফিরে যান
            </a>
            <a href="{{ route('safety.centre') }}" class="inline-flex items-center justify-center gap-2 px-space-md py-space-sm rounded-lg bg-surface-container text-on-surface font-label-lg text-label-lg">
                <span class="material-symbols-outlined text-[18px]">shield</span> সেফটি সেন্টার
            </a>
            <a href="{{ route('safety.report') }}" class="inline-flex items-center justify-center gap-2 px-space-md py-space-sm rounded-lg text-on-surface-variant font-label-lg text-label-lg hover:bg-surface-container">
                <span class="material-symbols-outlined text-[18px]">add</span> আরেকটি রিপোর্ট
            </a>
        </div>

        <p class="text-center font-bilingual-hint text-bilingual-hint text-on-surface-variant">
            জরুরি বিপদে সরাসরি কল করুন <a href="tel:16244" class="text-tertiary font-semibold underline underline-offset-2">১৬২৪৪</a> — ২৪/৭ টোল-ফ্রি নাগরিক সহায়তা।
        </p>
    </div>
</div>
@endsection
