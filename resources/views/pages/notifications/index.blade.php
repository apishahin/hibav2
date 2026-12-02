@extends('layouts.app')

@section('title', 'বিজ্ঞপ্তি · Notifications · Hiba')

@php
    /*
     * Everything on this screen comes from the hiba_notifications rows the
     * controller hands over. There is no demo card and no invented OTP: if the
     * table is empty the screen says so in words and offers the two real ways
     * out (browse gifts, open the alert preferences).
     */
    $typeMeta = [
        'handover'   => ['label' => 'Handover',    'bn' => 'হস্তান্তর', 'icon' => 'handshake',       'tone' => 'text-primary'],
        'request'    => ['label' => 'Requests',    'bn' => 'অনুরোধ',    'icon' => 'fact_check',      'tone' => 'text-primary'],
        'dua'        => ['label' => 'Duas',        'bn' => 'দোয়া',      'icon' => 'favorite',        'tone' => 'text-secondary'],
        'local_need' => ['label' => 'Local Needs', 'bn' => 'জরুরি',     'icon' => 'emergency_home',  'tone' => 'text-tertiary'],
        'chat'       => ['label' => 'Messages',    'bn' => 'বার্তা',     'icon' => 'chat',            'tone' => 'text-primary'],
    ];

    $counts = ['all' => $notifications->count()];
    foreach ($notifications as $n) {
        $counts[$n->type] = ($counts[$n->type] ?? 0) + 1;
    }
@endphp

@section('content')
<div class="mx-auto w-full max-w-[1280px] px-gutter-mobile lg:px-margin pb-space-2xl flex flex-col gap-space-md">

    {{-- ── Header: one row on phones, title left / clear button right on desktop ── --}}
    <section class="pt-3 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-space-sm">
        <div class="flex flex-col min-w-0">
            <div class="flex items-center gap-2 min-w-0">
                <h1 class="font-headline-sm lg:font-headline-md text-headline-sm lg:text-headline-md text-on-surface font-bold tracking-tight truncate">
                    Alerts &amp; Civic Feed
                </h1>
                <span class="shrink-0 px-2 py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm font-semibold">
                    {{ $unread }} New
                </span>
            </div>
            <span class="font-bilingual-hint text-bilingual-hint text-primary-container font-medium mt-0.5">
                বিজ্ঞপ্তি ও পারস্পরিক বার্তা · {{ $notifications->count() }}টি বার্তা
            </span>
        </div>

        @if($unread > 0)
            <form method="POST" action="{{ route('notifications.clear') }}" class="shrink-0">
                @csrf
                <button type="submit"
                        class="w-full sm:w-auto flex items-center justify-center gap-1.5 px-3 py-1.5 rounded-full bg-surface-container hover:bg-surface-container-high text-on-surface-variant transition-colors active:scale-95">
                    <span class="material-symbols-outlined text-[16px] text-primary">done_all</span>
                    <span class="font-label-sm text-label-sm font-medium">সব পড়া হয়েছে · Clear Unread</span>
                </button>
            </form>
        @else
            <span class="shrink-0 inline-flex items-center gap-1 px-3 py-1.5 rounded-full bg-surface-container text-on-surface-variant font-label-sm text-label-sm">
                <span class="material-symbols-outlined text-[16px] text-secondary">check_circle</span>
                সব পড়া হয়েছে · All caught up
            </span>
        @endif
    </section>

    {{-- Chip slot: the script appends one chip per type that actually has rows. --}}
    <div id="feed-chips" class="hidden items-center gap-2 overflow-x-auto no-scrollbar w-full max-w-full py-1"></div>

    {{-- ── The feed ── --}}
    @if($notifications->isEmpty())
        <section class="bg-surface-container-lowest rounded-2xl shadow-sm p-space-lg lg:p-space-xl flex flex-col sm:flex-row items-start sm:items-center gap-space-md">
            <span class="w-14 h-14 shrink-0 rounded-2xl bg-surface-container text-primary flex items-center justify-center">
                <span class="material-symbols-outlined text-[30px]">notifications_none</span>
            </span>
            <div class="max-w-xl flex flex-col gap-1">
                <h2 class="font-title-md text-title-md text-on-surface font-bold">এখনও কোনো বিজ্ঞপ্তি নেই</h2>
                <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">
                    আপনার উপহারে কেউ আবেদন করলে, হস্তান্তরের কোড তৈরি হলে বা কেউ দোয়া পাঠালে বার্তাটি এখানে দেখা যাবে — সব বিজ্ঞপ্তি পড়ার পরও তালিকাটি খালি দেখাবে।
                </p>
            </div>
            <a href="{{ route('listings.index') }}"
               class="sm:ml-auto shrink-0 inline-flex items-center justify-center gap-2 px-space-md py-space-sm rounded-lg bg-primary text-on-primary font-label-lg text-label-lg">
                <span class="material-symbols-outlined text-[18px]">explore</span> উপহার ব্রাউজ করুন
            </a>
        </section>
    @else
        <section class="grid grid-cols-1 lg:grid-cols-2 gap-space-md" id="feed-list">
            @foreach($notifications as $notification)
                @php
                    $meta = $typeMeta[$notification->type] ?? ['label' => ucfirst($notification->type), 'bn' => '', 'icon' => $notification->icon ?: 'notifications', 'tone' => 'text-on-surface-variant'];
                    $isUnread = ! $notification->is_read;
                    $listing = $notification->listing;
                    $when = $notification->created_at?->diffForHumans();
                @endphp

                <article data-feed-item="{{ $notification->type }}"
                         class="relative bg-surface-container-lowest rounded-2xl p-4 shadow-sm flex flex-col gap-3 transition-all duration-200 {{ $isUnread ? '' : 'opacity-90' }}">

                    @if($isUnread)
                        <div class="absolute left-0 inset-y-4 w-1 bg-primary rounded-r-full"></div>
                    @endif

                    <div class="flex items-start gap-3 pl-1">
                        <span class="w-11 h-11 shrink-0 rounded-full bg-surface-container {{ $meta['tone'] }} flex items-center justify-center">
                            <span class="material-symbols-outlined text-[22px]" style="font-variation-settings: 'FILL' 1;">{{ $meta['icon'] }}</span>
                        </span>

                        <div class="flex-1 min-w-0 flex flex-col">
                            <div class="flex items-center justify-between gap-2 min-w-0">
                                <span class="font-label-sm text-label-sm font-semibold {{ $meta['tone'] }} truncate">
                                    {{ $meta['label'] }}@if($meta['bn']) <span class="font-bilingual-hint text-bilingual-hint font-normal">· {{ $meta['bn'] }}</span>@endif
                                </span>
                                <span class="shrink-0 font-label-sm text-label-sm text-outline">{{ $when }}</span>
                            </div>

                            <h3 class="font-title-sm text-title-sm font-bold text-on-surface mt-0.5 break-words">
                                {{ $notification->title }}
                                @if($isUnread)
                                    <span class="ml-1 inline-block w-2 h-2 rounded-full bg-primary align-middle" title="অপঠিত"></span>
                                @endif
                            </h3>

                            @if($notification->body)
                                <p class="font-body-sm text-body-sm text-on-surface-variant mt-1 leading-snug">{{ $notification->body }}</p>
                            @endif

                            @if($listing)
                                <a href="{{ route('listings.show', $listing) }}"
                                   class="mt-2 inline-flex items-center gap-2 min-w-0 rounded-xl bg-surface-container-low px-2.5 py-2 hover:bg-surface-container transition-colors">
                                    <img src="{{ $listing->primaryPhoto() }}" alt="" class="w-9 h-9 rounded-lg object-cover shrink-0"/>
                                    <span class="flex flex-col min-w-0">
                                        <span class="font-label-md text-label-md text-on-surface font-semibold truncate">{{ $listing->title }}</span>
                                        <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant truncate">{{ $listing->hubLine() }}</span>
                                    </span>
                                </a>
                            @endif
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 pt-1 pl-1">
                        @if($notification->action_url)
                            <form method="POST" action="{{ route('notifications.read', $notification) }}" class="contents">
                                @csrf
                                <button type="submit"
                                        class="h-10 px-3 rounded-lg bg-primary text-on-primary font-label-md text-label-md font-semibold flex items-center justify-center gap-1.5 active:scale-95 transition-transform shadow-sm">
                                    <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                                    <span class="truncate">{{ $notification->action_label ?: 'খুলুন' }}</span>
                                </button>
                            </form>
                        @endif

                        @if($isUnread)
                            <form method="POST" action="{{ route('notifications.read', $notification) }}" class="contents">
                                @csrf
                                <button type="submit"
                                        class="h-10 px-3 rounded-lg bg-surface-container hover:bg-surface-container-high text-on-surface-variant font-label-md text-label-md font-semibold flex items-center justify-center gap-1 active:scale-95 transition-colors">
                                    <span class="material-symbols-outlined text-[16px]">done</span>
                                    <span>পড়া হয়েছে</span>
                                </button>
                            </form>
                        @else
                            <span class="h-10 px-3 rounded-lg bg-surface-container-low text-on-surface-variant font-label-md text-label-md flex items-center justify-center gap-1">
                                <span class="material-symbols-outlined text-[16px] text-secondary">check</span>
                                <span>পড়া হয়েছে</span>
                            </span>
                        @endif
                    </div>
                </article>
            @endforeach
        </section>
    @endif

    {{-- ── Honest quiet-hours note ──
         hiba_notifications has no per-user preference columns yet, so this card
         describes the default behaviour only; the button goes to the one real
         preferences screen that exists (/profile/account). --}}
    <section class="bg-surface-container rounded-2xl p-4 flex flex-col gap-3">
        <div class="flex items-center justify-between gap-2">
            <div class="flex items-center gap-2 min-w-0">
                <span class="material-symbols-outlined text-primary text-[20px] shrink-0">tune</span>
                <h3 class="font-title-sm text-title-sm font-semibold text-on-surface truncate">Alert Scope &amp; Radius</h3>
            </div>
            <span class="shrink-0 font-bilingual-hint text-bilingual-hint text-outline">বিজ্ঞপ্তি সেটিংস</span>
        </div>
        <p class="font-body-sm text-body-sm text-on-surface-variant leading-snug">
            বিজ্ঞপ্তি ডিফল্টভাবে আপনার নিজের ওয়ার্ড ও তার আশপাশের হাবগুলো থেকে আসে। আলাদা রেডিয়াস বা quiet hours এখনো ডেটাবেসে সংরক্ষণযোগ্য নয় — যেদিন টেবিলে কলাম যোগ হবে, সেদিন এই কার্ডটিই আসল সেটিংস হয়ে যাবে।
        </p>
        <a href="{{ route('profile.account') }}"
           class="self-start inline-flex items-center gap-1 font-label-sm text-label-sm font-semibold text-primary-container hover:underline">
            <span>অ্যাকাউন্ট সেটিংসে যান</span>
            <span class="material-symbols-outlined text-[14px]">chevron_right</span>
        </a>
    </section>
</div>

@push('scripts')
<script>
    // Chips are built from the rows that are really on the page: no fixed
    // numbers, and a type with zero rows gets no chip at all.
    (function () {
        var list = document.getElementById('feed-list');
        var chipBox = document.getElementById('feed-chips');
        if (!list || !chipBox) return;

        var items = Array.prototype.slice.call(list.querySelectorAll('[data-feed-item]'));
        if (!items.length) return;

        var labels = {!! Js::from(collect($typeMeta)->map(fn ($m) => $m['label'].($m['bn'] ? ' · '.$m['bn'] : ''))->all()) !!};
        var order = ['handover', 'request', 'dua', 'local_need', 'chat'];
        var seen = {};
        items.forEach(function (el) { seen[el.dataset.feedItem] = (seen[el.dataset.feedItem] || 0) + 1; });

        var known = order.filter(function (t) { return seen[t]; });
        Object.keys(seen).forEach(function (t) { if (known.indexOf(t) === -1) known.push(t); });

        var activeCls = ['bg-primary-container', 'text-on-primary'];
        var idleCls = ['bg-surface-container-lowest', 'text-on-surface-variant'];

        function chip(type, count) {
            var b = document.createElement('button');
            b.type = 'button';
            b.dataset.filter = type;
            b.className = 'feed-chip shrink-0 h-9 px-4 rounded-full font-label-md text-label-md flex items-center gap-1.5 shadow-sm transition-all duration-150 ' + idleCls.join(' ');
            b.innerHTML = '<span>' + (type === 'all' ? 'All · সব' : (labels[type] || type.replace('_', ' '))) + '</span>' +
                          '<span class="w-4 h-4 rounded-full bg-surface-container text-on-surface font-label-sm text-[10px] flex items-center justify-center">' + count + '</span>';
            b.addEventListener('click', function () { apply(type); });
            return b;
        }

        function apply(type) {
            items.forEach(function (el) {
                el.classList.toggle('hidden', type !== 'all' && el.dataset.feedItem !== type);
            });
            Array.prototype.forEach.call(chipBox.children, function (b) {
                var on = b.dataset.filter === type;
                activeCls.forEach(function (c) { b.classList.toggle(c, on); });
                idleCls.forEach(function (c) { b.classList.toggle(c, !on); });
            });
        }

        chipBox.appendChild(chip('all', items.length));
        known.forEach(function (t) { chipBox.appendChild(chip(t, seen[t])); });
        chipBox.classList.remove('hidden');
        chipBox.classList.add('flex');
    })();
</script>
@endpush
@endsection
