@extends('layouts.app')

@section('title', ($member->name ?? 'প্রতিবেশী') . ' · দানের খাতা · Hiba')

@section('content')
@php
    $card = 'rounded-2xl bg-surface-container-lowest shadow-sm p-space-md lg:p-space-lg flex flex-col gap-space-md';
    $label = 'font-label-md text-label-md text-on-surface font-semibold';
    $hint = 'font-bilingual-hint text-[11px] text-on-surface-variant';
    $status = [
        'available' => ['পাওয়া যাচ্ছে', 'bg-primary-fixed text-on-primary-fixed'],
        'requested' => ['সংরক্ষিত', 'bg-secondary-fixed text-on-secondary-fixed'],
        'scheduled' => ['হস্তান্তর নির্ধারিত', 'bg-secondary-fixed text-on-secondary-fixed'],
        'claimed' => ['নেওয়া হয়েছে', 'bg-surface-container text-on-surface-variant'],
        'completed' => ['সম্পন্ন', 'bg-surface-container text-on-surface-variant'],
    ];
@endphp

<div class="mx-auto w-full max-w-[1080px] px-gutter-mobile lg:px-margin py-space-lg flex flex-col gap-space-lg">

    {{-- ------------------------------------------------------------- header --}}
    <section class="relative overflow-hidden rounded-2xl bg-surface-container-lowest shadow-sm p-space-lg lg:p-space-xl">
        <div class="absolute -right-16 -top-16 w-56 h-56 rounded-full bg-primary-fixed/25 blur-3xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col gap-space-md">
            <nav class="flex items-center gap-1.5 {{ $hint }}">
                <a href="{{ route('listings.index') }}" class="hover:underline">উপহার খুঁজুন</a>
                <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                <span>প্রতিবেশীর দানের খাতা</span>
            </nav>

            <div class="flex flex-col sm:flex-row sm:items-center gap-space-md">
                <div class="w-16 h-16 lg:w-20 lg:h-20 rounded-2xl bg-primary text-on-primary flex items-center justify-center font-headline-sm text-headline-sm font-bold shrink-0">
                    {{ $member->avatarGlyph() }}
                </div>

                <div class="min-w-0 flex-1">
                    <h1 class="font-headline-sm text-headline-sm text-on-surface font-bold truncate">{{ $member->name }}</h1>
                    <p class="{{ $hint }} flex flex-wrap items-center gap-1.5 mt-0.5">
                        <span>{!! $member->trustLine() !!}</span>
                        <span class="w-1 h-1 rounded-full bg-outline-variant"></span>
                        <span class="inline-flex items-center gap-1">
                            <span class="material-symbols-outlined text-[13px]">location_on</span>
                            {{ $member->area ?: ($member->location?->name_bn ?? 'এলাকা দেওয়া হয়নি') }}
                        </span>
                        @if($stats['since'])
                            <span class="w-1 h-1 rounded-full bg-outline-variant"></span>
                            <span>{{ $stats['since']->translatedFormat('M Y') }} থেকে সদস্য</span>
                        @endif
                    </p>

                    <div class="flex flex-wrap items-center gap-1.5 mt-2">
                        @foreach(collect($honors)->where('unlocked', true)->take(3) as $honor)
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-sm text-[11px]">
                                <span class="material-symbols-outlined text-[13px]">{{ $honor['icon'] ?? 'workspace_premium' }}</span>
                                {{ $honor['bn'] ?? $honor['name'] ?? 'স্বীকৃতি' }}
                            </span>
                        @endforeach
                    </div>
                </div>

                @if($isSelf)
                    <a href="{{ route('profile.show') }}"
                       class="shrink-0 inline-flex items-center gap-1.5 h-11 px-space-lg rounded-lg bg-primary text-on-primary font-label-lg text-label-lg">
                        <span class="material-symbols-outlined text-[18px]">edit</span>
                        আমার প্রোফাইল
                    </a>
                @endif
            </div>

            {{-- the four numbers a visitor actually cares about --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-space-sm">
                @foreach([
                    ['inventory_2', 'মোট দান', $stats['gifts'].'টি', 'প্রকাশিত উপহার', null],
                    ['handshake', 'সম্পন্ন হস্তান্তর', $stats['completed'].'টি', 'হাতে হাতে পৌঁছেছে', null],
                    ['volunteer_activism', 'পাওয়া কৃতজ্ঞতা', $stats['duas'].'টি', 'প্রতিবেশীর দোয়া', null],
                    ['eco', 'বাঁচানো জিনিস', rtrim(rtrim(number_format($stats['waste'], 1, '.', ''), '0'), '.').' kg', 'নতুন কেনা লাগেনি',
                        $handedOverKg > 0 ? rtrim(rtrim(number_format($handedOverKg, 1, '.', ''), '0'), '.').' kg হাতবদল হয়েছে' : null],
                ] as [$icon, $name, $value, $note, $secondary])
                    <div class="rounded-xl bg-surface-container-low p-space-sm flex flex-col gap-1">
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary text-[20px] shrink-0">{{ $icon }}</span>
                            <span class="font-title-sm text-title-sm font-bold text-on-surface whitespace-nowrap">{{ $value }}</span>
                        </div>
                        <p class="{{ $label }} leading-tight">{{ $name }}</p>
                        <p class="{{ $hint }}">{{ $note }}</p>
                        {{-- the honest split: how much of that weight has actually changed hands --}}
                        @if(!empty($secondary))
                            <p class="font-label-sm text-[10px] text-primary">{{ $secondary }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-space-lg items-start">

        {{-- ------------------------------------------------------- the ledger --}}
        <div class="lg:col-span-2 flex flex-col gap-space-lg">

            <section class="{{ $card }}">
                <div class="flex items-center justify-between gap-2 flex-wrap">
                    <div class="flex flex-col">
                        <h2 class="{{ $label }} text-title-sm">যা যা তিনি দিয়েছেন</h2>
                        <p class="{{ $hint }}">নতুন আগে — উপহারটি এখনো পাওয়া যাচ্ছে কিনা সেটাও লেখা আছে।</p>
                    </div>
                    <span class="px-2.5 py-0.5 rounded-full bg-surface-container font-label-sm text-[11px] text-on-surface-variant">
                        {{ $given->count() }}টি
                    </span>
                </div>

                @if($given->isEmpty())
                    <div class="flex flex-col items-center gap-2 py-space-lg text-center">
                        <span class="w-12 h-12 rounded-full bg-surface-container flex items-center justify-center text-primary">
                            <span class="material-symbols-outlined">volunteer_activism</span>
                        </span>
                        <p class="{{ $label }}">এখনো কোনো উপহার প্রকাশ করা হয়নি</p>
                        <p class="{{ $hint }} max-w-sm">প্রথম উপহার দিলেই এখানে দেখা যাবে — প্রতিটি দান এই খাতায় যায়।</p>
                    </div>
                @else
                    <div class="flex flex-col divide-y divide-outline-variant/30">
                        @foreach($given as $gift)
                            @php [$statusBn, $statusClass] = $status[$gift->claim_status] ?? [$gift->claim_status, 'bg-surface-container text-on-surface-variant']; @endphp
                            <a href="{{ route('listings.show', $gift) }}"
                               class="flex items-center gap-3 py-2.5 group">
                                <img src="{{ $gift->primaryPhoto() }}" alt=""
                                     class="w-14 h-14 rounded-xl object-cover shrink-0 bg-surface-container"/>
                                <div class="min-w-0 flex-1">
                                    <p class="font-label-lg text-label-lg text-on-surface font-semibold truncate group-hover:text-primary">{{ $gift->title }}</p>
                                    <p class="{{ $hint }} flex flex-wrap items-center gap-1.5">
                                        <span>{{ $gift->categoryLabel() }}</span>
                                        <span class="w-1 h-1 rounded-full bg-outline-variant"></span>
                                        <span>{{ $gift->published_at?->diffForHumans() ?? 'তারিখ নেই' }}</span>
                                        @if($gift->area)
                                            <span class="w-1 h-1 rounded-full bg-outline-variant"></span>
                                            <span>{{ $gift->area }}</span>
                                        @endif
                                    </p>
                                </div>
                                <span class="shrink-0 px-2 py-0.5 rounded-full font-label-sm text-[10px] font-semibold {{ $statusClass }}">{{ $statusBn }}</span>
                                <span class="material-symbols-outlined text-[18px] text-on-surface-variant shrink-0">chevron_right</span>
                            </a>
                        @endforeach
                    </div>
                @endif
            </section>

            {{-- gratitude they received --}}
            <section class="{{ $card }}">
                <div class="flex flex-col">
                    <h2 class="{{ $label }} text-title-sm">প্রতিবেশীরা যা বলেছেন</h2>
                    <p class="{{ $hint }}">হস্তান্তরের পরে লেখা কৃতজ্ঞতার নোট — আসল নাম সহ, বানানো কিছু নয়।</p>
                </div>

                @if($duas->isEmpty())
                    <p class="{{ $hint }}">এখনো কোনো কৃতজ্ঞতার নোট লেখা হয়নি।</p>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-sm">
                        @foreach($duas as $note)
                            <div class="rounded-xl bg-surface-container-low p-space-sm flex flex-col gap-1.5">
                                <p class="font-body-sm text-body-sm text-on-surface leading-relaxed">
                                    “{{ \Illuminate\Support\Str::limit($note->note_text, 140) }}”
                                </p>
                                <p class="{{ $hint }} flex items-center gap-1.5">
                                    <span class="material-symbols-outlined text-[13px] text-primary">favorite</span>
                                    {{ $note->author?->name ?? 'একজন প্রতিবেশী' }}
                                    @if($note->handover?->listing)
                                        · {{ \Illuminate\Support\Str::limit($note->handover->listing->title, 28) }}
                                    @endif
                                </p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>

        {{-- -------------------------------------------------------- side column --}}
        <div class="flex flex-col gap-space-lg">
            <section class="{{ $card }}">
                <h2 class="{{ $label }} text-title-sm">কী কী দিয়েছেন</h2>
                @if($categories->isEmpty())
                    <p class="{{ $hint }}">ক্যাটাগরি এখনো নেই।</p>
                @else
                    <div class="flex flex-col gap-2">
                        @foreach($categories as $category => $count)
                            <a href="{{ route('catalog.index', ['category' => $category]) }}"
                               class="flex items-center justify-between gap-2 rounded-lg bg-surface-container-low px-3 py-2 hover:bg-surface-container transition-colors">
                                <span class="font-label-md text-label-md text-on-surface truncate">{{ $given->firstWhere('category', $category)?->categoryLabel() ?? $category }}</span>
                                <span class="shrink-0 font-label-sm text-[11px] text-on-surface-variant">{{ $count }}টি</span>
                            </a>
                        @endforeach
                    </div>
                @endif
            </section>

            <section class="{{ $card }}">
                <h2 class="{{ $label }} text-title-sm">এখন পাওয়া যাচ্ছে</h2>
                @if($available->isEmpty())
                    <p class="{{ $hint }}">এই মুহূর্তে কোনো উপহার খোলা নেই — নতুন কিছু দিলে এখানে আসবে।</p>
                @else
                    <div class="flex flex-col gap-space-sm">
                        @foreach($available->take(3) as $gift)
                            <a href="{{ route('listings.show', $gift) }}" class="flex items-center gap-2.5 group">
                                <img src="{{ $gift->primaryPhoto() }}" alt="" class="w-12 h-12 rounded-lg object-cover shrink-0"/>
                                <div class="min-w-0">
                                    <p class="font-label-md text-label-md text-on-surface font-semibold truncate group-hover:text-primary">{{ $gift->title }}</p>
                                    <p class="{{ $hint }}">{{ $gift->area ?: 'এলাকা দেওয়া হয়নি' }}</p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </section>

            <section class="rounded-2xl bg-surface-container-low p-space-md flex flex-col gap-2">
                <p class="{{ $label }} flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[18px] text-primary">lock</span>
                    যা কখনো দেখা যায় না
                </p>
                <p class="{{ $hint }}">
                    ফোন নম্বর, বাসার ঠিকানা বা আসল পরিচয় — এই পাতায় কিছুই নেই। শুধু প্রকাশ্যে দেওয়া উপহার আর
                    প্রতিবেশীদের লেখা ধন্যবাদ।
                </p>
            </section>
        </div>
    </div>
</div>
@endsection
