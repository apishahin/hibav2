@extends('layouts.app')

@section('title', 'Community Map · Safe Hubs · Hiba')

@section('content')
@php
    $hubCount = $hubs->count();
    $mediatorCount = $mediators->count();
    $photo = '/images/8ffe1cded48e.jpg';
    $spot = $featured?->micro_spots[0]['decal'] ?? '#4';
    $spot = '#'.ltrim(ltrim($spot, '#'), '0');
    $lockers = 4;
@endphp

<div class="flex flex-col w-full max-w-[1360px] mx-auto pb-24 lg:px-margin">

    {{-- Search + filters --}}
    <div class="px-gutter-mobile pt-space-sm pb-space-sm bg-surface-container-lowest shadow-sm flex flex-col gap-space-sm">
        <div class="relative flex items-center">
            <span class="material-symbols-outlined text-outline absolute left-3 text-[20px]">search</span>
            <input type="search" id="hub-search" placeholder="Search a safe hub or a street…"
                   class="w-full h-11 pl-10 pr-10 bg-surface-container-low text-on-surface rounded-xl font-body-sm text-body-sm placeholder:text-outline border-0 focus:ring-2 focus:ring-primary/40"/>
            <span class="material-symbols-outlined text-[18px] absolute right-3 text-outline">mic</span>
        </div>

        <div class="flex items-center gap-space-xs overflow-x-auto no-scrollbar py-0.5" id="hub-filters">
            @foreach([
                ['all', 'verified_user', 'All Hubs ('.$hubCount.')'],
                ['mediators', 'schedule', 'Mediators On-Site ('.$mediatorCount.')'],
            ] as $i => [$key, $icon, $label])
                <button type="button" data-filter="{{ $key }}" aria-pressed="{{ $i === 0 ? 'true' : 'false' }}"
                        class="hub-filter flex items-center gap-1.5 px-3 py-1.5 rounded-full font-label-sm text-label-sm whitespace-nowrap transition-all shrink-0 {{ $i === 0 ? 'bg-primary text-on-primary shadow-sm' : 'bg-surface-container-low text-on-surface-variant' }}">
                    @if($key === 'mediators')
                        <span class="w-2 h-2 rounded-full bg-primary-container animate-pulse"></span>
                    @else
                        <span class="material-symbols-outlined text-[15px]">{{ $icon }}</span>
                    @endif
                    <span>{{ $label }}</span>
                </button>
            @endforeach
        </div>
    </div>

    {{-- Map canvas --}}
    <div class="relative w-full h-[340px] bg-surface-container overflow-hidden select-none">
        <img src="{{ $photo }}" alt="{{ $ward?->name_en ?? 'Ward map' }}" class="w-full h-full object-cover"/>

        {{-- Pins: one per safe_hubs row, at real coordinates. Nothing here is drawn
             unless the row exists; the only image is the ward's illustrative photo. --}}
        @foreach($hubs as $i => $pin)
            @php
                $isFeatured = $featured && $pin->id === $featured->id;
                // lat/long → percentage inside Dhaka's bounding box, clamped to the canvas
                $left = $pin->longitude ? min(88, max(12, (($pin->longitude - 90.34) / 0.10) * 100)) : 50;
                $top  = $pin->latitude  ? min(74, max(22, ((23.90 - $pin->latitude) / 0.09) * 100)) : 45;
            @endphp
            <a href="#hub-{{ $pin->id }}"
               class="absolute -translate-x-1/2 -translate-y-1/2 flex flex-col items-center group z-20"
               style="left: {{ $left }}%; top: {{ $top }}%;">
                @if($isFeatured)
                    <span class="absolute w-12 h-12 rounded-full bg-primary/20 animate-ping"></span>
                    <span class="absolute w-8 h-8 rounded-full bg-primary/30 animate-pulse"></span>
                @endif
                <span class="relative w-10 h-10 rounded-full {{ $isFeatured ? 'bg-primary' : 'bg-primary-container' }} shadow-lg flex items-center justify-center group-hover:scale-110 transition-transform">
                    <span class="material-symbols-outlined text-on-primary text-[20px]">handshake</span>
                </span>
                @if($isFeatured)
                    <span class="absolute -top-1 -right-1 w-3.5 h-3.5 rounded-full bg-secondary-container border-2 border-surface-container-lowest flex items-center justify-center text-[8px] font-bold text-on-secondary-fixed">{{ $mediatorCount }}</span>
                @endif
                {{-- A number on the pin, the name in the legend below: six full labels on a
                     340px canvas overlap each other and clip at the edge, which reads as broken. --}}
                <span class="absolute -left-1 -top-1 w-4 h-4 rounded-full bg-surface-container-lowest text-on-surface text-[10px] font-bold flex items-center justify-center shadow">{{ $i + 1 }}</span>
            </a>
        @endforeach

        @if($hubs->isEmpty())
            <div class="absolute inset-0 flex items-center justify-center p-6">
                <p class="bg-surface-container-lowest/95 rounded-xl px-4 py-3 font-body-sm text-body-sm text-on-surface-variant text-center max-w-xs">
                    এখনো কোনো নিরাপদ হাব যোগ করা হয়নি — স্টুয়ার্ড প্যানেল থেকে হাব যোগ হলে এখানে পিন দেখা যাবে।
                </p>
            </div>
        @endif

        {{-- Location chip: the ward the list is filtered by, no invented radius. --}}
        <div class="absolute top-3 left-3 px-3 py-1.5 rounded-full bg-surface-container-lowest/90 backdrop-blur-md shadow-sm flex items-center gap-1.5 max-w-[70%]">
            <span class="material-symbols-outlined text-primary text-[15px] shrink-0">radar</span>
            <span class="font-label-sm text-label-sm text-on-surface font-medium truncate">{{ $ward?->name_en ?? 'সব ওয়ার্ড' }}@if(auth()->user()?->area) · {{ auth()->user()->area }}@endif</span>
        </div>
        <div class="absolute top-3 right-3 px-2.5 py-1 rounded-md bg-inverse-surface/60 text-inverse-on-surface font-label-sm text-[11px] max-w-[55%]">
            পটভূমি: অলংকরণমূলক ছবি · পিন আসল অবস্থান অনুযায়ী
        </div>

        {{-- Map controls --}}
        <div class="absolute bottom-3 right-3 flex flex-col gap-2 z-20">
            <button type="button" id="hub-centre" aria-label="নিজের অবস্থান দেখান"
                    class="w-10 h-10 rounded-full bg-surface-container-lowest shadow-md flex items-center justify-center text-on-surface-variant active:scale-95 transition-all">
                <span class="material-symbols-outlined text-[20px]">my_location</span>
            </button>
            <button type="button" id="hub-layers" aria-label="পিনের নাম দেখান" aria-pressed="false"
                    class="w-10 h-10 rounded-full bg-surface-container-lowest shadow-md flex items-center justify-center text-on-surface-variant active:scale-95 transition-all">
                <span class="material-symbols-outlined text-[20px]">layers</span>
            </button>
        </div>
    </div>

    {{-- "Layers" opens this: which number on the canvas is which hub. --}}
    <div id="hub-legend" class="hidden px-gutter-mobile pt-3 grid grid-cols-1 sm:grid-cols-2 gap-1.5">
        @foreach($hubs as $i => $h)
            <a href="#hub-{{ $h->id }}" class="flex items-center gap-2 px-2 py-1.5 rounded-lg bg-surface-container-low hover:bg-surface-container transition-colors">
                <span class="w-5 h-5 rounded-full bg-primary-container text-on-primary text-[11px] font-bold flex items-center justify-center shrink-0">{{ $i + 1 }}</span>
                <span class="font-body-sm text-body-sm text-on-surface truncate">{{ $h->name_en }} · {{ $h->name_bn }}</span>
            </a>
        @endforeach
    </div>

    <p id="hub-filter-empty" class="hidden px-gutter-mobile pt-4 font-body-sm text-body-sm text-on-surface-variant">
        এই মুহূর্তে কোনো হাবে যাচাইকৃত মিডিয়েটর নেই। নিচে সব হাব দেখা যাচ্ছে — হাবগুলো খোলা ও নজরদারিতে আছে।
    </p>

    {{-- Featured hub card --}}
    <div class="px-gutter-mobile mt-3 relative z-30 flex flex-col gap-space-md">

        <div id="featured-hub" class="hub-card bg-surface-container-lowest rounded-2xl p-4 shadow-md flex flex-col gap-space-sm" data-kind="hubs" data-has-mediator="{{ $featuredMediators->isNotEmpty() ? '1' : '0' }}">
            <div class="flex items-start justify-between gap-space-sm">
                <div class="flex flex-col min-w-0">
                    <div class="flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-primary text-[18px] shrink-0">verified_user</span>
                        <span class="font-title-md text-title-md text-on-surface font-semibold truncate">{{ \Illuminate\Support\Str::of($featured?->name_en ?? 'Community hub')->before('Lake') ?: ($featured?->name_en ?? 'Community hub') }}</span>
                    </div>
                    <span class="font-bilingual-hint text-bilingual-hint text-outline truncate">
                        {{ $featured?->name_bn ?? '' }} • {{ $featured?->address ?? '' }}
                    </span>
                </div>
                <span class="flex items-center gap-1 px-2.5 py-1 rounded-full bg-primary-fixed text-on-primary-fixed-variant whitespace-nowrap shrink-0">
                    <span class="material-symbols-outlined text-[13px]">verified</span>
                    <span class="font-label-sm text-label-sm font-semibold">{{ config('app.name') === 'Hiba' ? 'যাচাইকৃত হাব' : 'যাচাইকৃত হাব' }}</span>
                </span>
            </div>

            {{-- Mediators on site --}}
            <div class="p-3 rounded-xl bg-surface-container-low flex flex-col gap-2">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex items-center gap-1.5 min-w-0">
                        <span class="material-symbols-outlined text-primary text-[16px] shrink-0">groups</span>
                        <span class="font-label-sm text-label-sm text-on-surface font-semibold truncate">{{ $mediatorCount }} verified {{ \Illuminate\Support\Str::plural('mediator', $mediatorCount) }} on-site</span>
                    </div>
                    <span class="font-bilingual-hint text-bilingual-hint text-primary font-medium shrink-0">বিনামূল্যে সহায়তা</span>
                </div>

                <div class="grid grid-cols-2 gap-2">
                    @forelse($featuredMediators as $m)
                        <a href="{{ route('mediators.verify', $m->mediator_license_id ?? 'HIB-MED-2024-DH15') }}"
                           class="flex items-center gap-2 p-2 rounded-lg bg-surface-container-lowest shadow-sm min-w-0">
                            <span class="relative w-8 h-8 rounded-full bg-primary text-on-primary flex items-center justify-center font-label-sm text-label-sm font-bold shrink-0">
                                {{ $m->avatarGlyph() }}
                                <span class="absolute bottom-0 right-0 w-2.5 h-2.5 rounded-full bg-primary border border-surface-container-lowest"></span>
                            </span>
                            <span class="flex flex-col min-w-0">
                                <span class="font-label-sm text-label-sm text-on-surface font-semibold truncate">{{ $m->name }}</span>
                                <span class="font-bilingual-hint text-bilingual-hint text-outline truncate">{{ $m->trust_label ?? 'Civic steward' }}</span>
                            </span>
                        </a>
                    @empty
                        <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant col-span-2">
                            No mediator is on-site right now — the hub is still open and monitored.
                        </span>
                    @endforelse
                </div>

                <a href="{{ route('mediators.verify', $featuredMediators->first()?->mediator_license_id ?? 'HIB-MED-2024-DH15') }}"
                   class="w-full h-9 rounded-lg bg-primary-container text-on-primary font-label-sm text-label-sm font-semibold flex items-center justify-center gap-1.5 active:scale-[0.99] transition-transform">
                    <span class="material-symbols-outlined text-[16px]">how_to_reg</span>
                    Request Mediator Accompaniment
                </a>
            </div>

            {{-- Facility chips --}}
            <div class="flex flex-wrap items-center gap-1.5 pt-1">
                @foreach(array_filter([
                    $featured?->has_cctv ? ['videocam', 'CCTV monitored'] : null,
                    $featured?->has_rain_canopy ? ['umbrella', 'Rain canopy'] : null,
                    $featured?->daylight_score ? ['light_mode', 'দিনের আলো '.$featured->daylight_score.'%'] : null,
                ]) as [$icon, $label])
                    <span class="flex items-center gap-1 px-2.5 py-1 rounded-md bg-surface-container text-on-surface-variant font-label-sm text-label-sm">
                        <span class="material-symbols-outlined text-[14px]">{{ $icon }}</span>{{ $label }}
                    </span>
                @endforeach
                <span class="flex items-center gap-1 px-2.5 py-1 rounded-md bg-secondary-fixed text-on-secondary-fixed-variant font-label-sm text-label-sm font-medium">
                    <span class="material-symbols-outlined text-[14px]">storefront</span>Decal {{ $spot }}
                </span>
            </div>

            <div class="flex items-center gap-2 p-2 rounded-lg bg-surface-container-high/40 text-on-surface-variant">
                <span class="material-symbols-outlined text-primary text-[16px] shrink-0">volunteer_activism</span>
                <span class="font-bilingual-hint text-bilingual-hint">100% non-monetary zone — zero fees, no means-testing, unconditional civic safety.</span>
            </div>

            <div class="grid grid-cols-2 gap-space-sm pt-1">
                <a href="{{ route('listings.index') }}"
                   class="h-11 rounded-lg bg-surface-container-high text-on-surface font-label-lg text-label-lg flex items-center justify-center gap-2">
                    <span class="material-symbols-outlined text-[18px]">inventory_2</span>হাবের উপহার
                </a>
                @if($featured?->latitude && $featured?->longitude)
                    <a href="https://www.google.com/maps/search/?api=1&query={{ $featured->latitude }},{{ $featured->longitude }}"
                       target="_blank" rel="noopener noreferrer"
                       class="h-11 rounded-lg bg-primary text-on-primary font-label-lg text-label-lg flex items-center justify-center gap-2 shadow-sm">
                        <span class="material-symbols-outlined text-[18px]">directions</span>Directions
                    </a>
                @else
                    <span class="h-11 rounded-lg bg-surface-container-high text-on-surface-variant font-label-lg text-label-lg flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-[18px]">location_off</span>ঠিকানা নেই
                    </span>
                @endif
            </div>
        </div>

        {{-- Other hubs --}}
        <div class="flex flex-col gap-space-sm">
            <div class="flex items-center justify-between pt-2">
                <div class="flex flex-col">
                    <h2 class="font-title-sm text-title-sm text-on-surface font-semibold">Other Safe Hubs Nearby</h2>
                    <span class="font-bilingual-hint text-bilingual-hint text-primary">নিকটস্থ অন্যান্য নিরাপদ কেন্দ্রসমূহ</span>
                </div>
                <span class="font-label-sm text-label-sm text-primary font-semibold shrink-0">{{ $hubCount }}টি হাব</span>
            </div>

            @if(count($nearby) === 0)
                <p class="font-body-sm text-body-sm text-on-surface-variant bg-surface-container-low rounded-2xl p-3">
                    এই ওয়ার্ডে এখনো একটির বেশি নিরাপদ হাব যোগ করা হয়নি — নতুন হাব স্টুয়ার্ড প্যানেল থেকে যোগ হবে।
                </p>
            @endif

            @foreach($nearby as $row)
                <div id="hub-{{ $row['id'] }}" class="hub-card bg-surface-container-lowest rounded-2xl p-3 shadow-sm flex flex-col gap-2">
                    <div class="flex items-start gap-3 min-w-0">
                        <span class="w-9 h-9 rounded-lg bg-surface-container flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[18px] text-primary">{{ $row['icon'] }}</span>
                        </span>
                        <div class="flex flex-col min-w-0 flex-1">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-label-md text-label-md text-on-surface font-semibold truncate">{{ $row['title'] }}</span>
                                <span class="font-label-sm text-[11px] text-outline shrink-0">{{ $row['distance'] }}</span>
                            </div>
                            <span class="font-bilingual-hint text-[11px] text-on-surface-variant truncate">{{ $row['bn'] }}</span>
                            <span class="font-bilingual-hint text-[11px] leading-4 text-on-surface-variant mt-0.5">{{ $row['copy'] }}</span>
                        </div>
                    </div>
                    <div class="flex items-center justify-between pl-12">
                        <span class="flex items-center gap-1 px-2 py-0.5 rounded bg-surface-container text-on-surface-variant font-label-sm text-[11px]">
                            <span class="material-symbols-outlined text-[13px]">{{ $row['badge_icon'] }}</span>{{ $row['badge'] }}
                        </span>
                        <span class="material-symbols-outlined text-[18px] text-outline">chevron_right</span>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Why verified hubs --}}
        <div class="bg-surface-container-low rounded-2xl p-space-md flex flex-col gap-2">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px] text-primary shrink-0">shield</span>
                <div class="flex flex-col">
                    <h3 class="font-title-sm text-title-sm text-on-surface font-semibold">Why Verified Civic Hubs?</h3>
                    <span class="font-bilingual-hint text-bilingual-hint text-primary">নিরাপত্তা দর্শন</span>
                </div>
            </div>
            <p class="font-bilingual-hint text-bilingual-hint leading-5 text-on-surface-variant">
                Over <strong class="text-on-surface">94% of {{ $ward?->name_en ?? 'ward' }} mutual handovers</strong> happen at
                neutral public hubs — protecting home privacy, removing awkwardness and celebrating reciprocity in bright daylight.
            </p>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    var filterButtons = document.querySelectorAll('.hub-filter');
    var cards = document.querySelectorAll('.hub-card');
    var search = document.getElementById('hub-search');

    function applyFilter(kind) {
        filterButtons.forEach(function (btn) {
            var on = btn.dataset.filter === kind;
            btn.setAttribute('aria-pressed', on ? 'true' : 'false');
            btn.classList.toggle('bg-primary', on);
            btn.classList.toggle('text-on-primary', on);
            btn.classList.toggle('shadow-sm', on);
            btn.classList.toggle('bg-surface-container-low', !on);
            btn.classList.toggle('text-on-surface-variant', !on);
        });

        // There is one card per hub, so the only honest difference between the two chips is
        // what they annotate: "mediators" keeps a card when a verified mediator sits there.
        cards.forEach(function (card) {
            var hasMediator = card.dataset.hasMediator === '1';
            var show = kind === 'mediators' ? hasMediator : true;
            card.classList.toggle('hidden', !show);
        });

        var empty = document.getElementById('hub-filter-empty');
        if (empty) {
            var visible = Array.prototype.filter.call(cards, function (c) { return !c.classList.contains('hidden'); }).length;
            empty.classList.toggle('hidden', visible !== 0);
        }
    }

    filterButtons.forEach(function (btn) {
        btn.addEventListener('click', function () { applyFilter(btn.dataset.filter); });
    });

    // "Centre the map": ask the browser for the member's position and pin it on the canvas.
    // No position, no promise — the button says why it cannot help instead of spinning.
    var centre = document.getElementById('hub-centre');
    if (centre) {
        centre.addEventListener('click', function () {
            if (!navigator.geolocation) {
                flash('এই ব্রাউজারে অবস্থান পাওয়া যাচ্ছে না।');
                return;
            }
            navigator.geolocation.getCurrentPosition(function (pos) {
                var box = centre.closest('.relative');
                if (!box) return;
                var mark = document.getElementById('you-are-here');
                if (!mark) {
                    mark = document.createElement('div');
                    mark.id = 'you-are-here';
                    mark.className = 'absolute -translate-x-1/2 -translate-y-1/2 z-30 flex flex-col items-center';
                    mark.innerHTML = '<span class="w-3 h-3 rounded-full bg-secondary-container ring-4 ring-secondary-container/30"></span>' +
                                     '<span class="mt-1 px-2 py-0.5 rounded bg-inverse-surface/80 text-inverse-on-surface font-label-sm text-[11px]">আপনি এখানে</span>';
                    box.appendChild(mark);
                }
                var lng = pos.coords.longitude, lat = pos.coords.latitude;
                mark.style.left = Math.min(82, Math.max(18, ((lng - 90.34) / 0.10) * 100)) + '%';
                mark.style.top = Math.min(78, Math.max(22, ((23.90 - lat) / 0.09) * 100)) + '%';
            }, function () {
                flash('অবস্থান অনুমতি দেওয়া হয়নি — পিনগুলো হাবের নিজের ঠিকানা থেকেই বসানো।');
            }, { timeout: 8000 });
        });
    }

    // "Layers": show or hide the hub names under each pin, which is all this canvas has.
    var layers = document.getElementById('hub-layers');
    if (layers) {
        layers.addEventListener('click', function () {
            var on = layers.getAttribute('aria-pressed') !== 'true';
            layers.setAttribute('aria-pressed', on ? 'true' : 'false');
            layers.classList.toggle('text-primary', on);
            var legend = document.getElementById('hub-legend');
            if (legend) legend.classList.toggle('hidden', !on);
        });
    }

    function flash(text) {
        var box = document.getElementById('hub-map-flash');
        if (!box) {
            box = document.createElement('p');
            box.id = 'hub-map-flash';
            box.className = 'px-gutter-mobile pt-3 font-body-sm text-body-sm text-primary';
            var canvas = document.querySelector('.relative.w-full.h-\\[340px\\]');
            if (canvas && canvas.parentNode) canvas.parentNode.insertBefore(box, canvas.nextSibling);
        }
        box.textContent = text;
        clearTimeout(flash.t);
        flash.t = setTimeout(function () { box.textContent = ''; }, 6000);
    }

    // Search dims the cards that do not contain the typed hub or street.
    if (search) {
        search.addEventListener('input', function () {
            var q = search.value.trim().toLowerCase();
            cards.forEach(function (card) {
                card.classList.toggle('hidden', q.length > 0 && !card.innerText.toLowerCase().includes(q));
            });
        });
    }
})();
</script>
@endpush
