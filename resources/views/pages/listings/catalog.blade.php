@extends('layouts.app')

@section('title', 'Search & Advanced Filter · Hiba')

@section('content')
@php
    $q = request()->query();
    // One helper builds every link on this page: filters are additive, and
    // removing a chip is just an unset.
    $link = function (array $merge = [], array $forget = []) use ($q) {
        $next = array_merge($q, $merge);
        foreach ($forget as $key) {
            unset($next[$key]);
        }
        $next = array_filter($next, fn ($v) => $v !== null && $v !== '' && $v !== []);
        return route('catalog.index', $next);
    };
    $total = $listings->total();
    $catLabel = $categories->firstWhere('slug', $filters['category'])?->label ?? 'All Items';
    $sortLabel = [
        'newest' => 'Newest first',
        'nearest' => 'Nearest safe hub',
        'expiring' => 'Urgent relief',
        'trust' => 'High trust donors',
        'curated' => 'Curated',
    ][$filters['sort']] ?? 'Newest first';
@endphp

{{-- ============ header band: breadcrumb + live telemetry ============ --}}
<section class="w-full bg-surface border-b border-outline-variant/40">
    <div class="max-w-[1280px] mx-auto px-margin py-space-sm flex flex-col md:flex-row md:items-center justify-between gap-space-sm">
        <nav class="flex items-center gap-2 font-label-sm text-label-sm text-on-surface-variant min-w-0">
            <a href="{{ route('home') }}" class="flex items-center gap-1 hover:text-primary transition-colors shrink-0">
                <span class="material-symbols-outlined text-[16px]">home</span>হোম
            </a>
            <span class="text-outline-variant">/</span>
            <span class="text-on-surface font-semibold truncate">Search &amp; Advanced Filter (ক্যাটালগ)</span>
        </nav>

        <div class="inline-flex items-center gap-space-sm px-space-md py-space-xs bg-surface-container-lowest rounded-full shadow-sm text-on-surface self-start md:self-auto">
            <span class="relative flex h-2 w-2 shrink-0">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-primary opacity-75"></span>
                <span class="relative inline-flex rounded-full h-2 w-2 bg-primary"></span>
            </span>
            <span class="font-label-sm text-label-sm font-medium tracking-tight">
                <span class="font-bold text-primary">{{ number_format($counts['total']) }}</span> active gifts •
                <span class="font-bold text-secondary">{{ $telemetry['hubs'] }}</span> safe {{ \Illuminate\Support\Str::plural('hub', $telemetry['hubs']) }} •
                <span class="text-primary font-bold">৳0 fee</span>
            </span>
        </div>
    </div>
</section>

{{-- ============ hero + high-precision search ============ --}}
<section class="w-full bg-surface py-space-lg">
    <div class="max-w-[1280px] mx-auto px-margin flex flex-col gap-space-lg">

        <div class="flex flex-col gap-space-xs max-w-3xl">
            <div class="inline-flex items-center gap-space-xs bg-primary-fixed text-on-primary-fixed px-space-sm py-1 rounded-full w-fit">
                <span class="material-symbols-outlined text-[16px]">verified</span>
                <span class="font-label-sm text-label-sm uppercase tracking-wider font-semibold">Dignified Peer-to-Peer Mutual Aid</span>
            </div>
            <h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">
                Free gifts across Dhanmondi &amp; the neighbouring wards
            </h1>
            <p class="font-bilingual-hint text-bilingual-hint text-primary font-medium">
                ধানমন্ডি ও পার্শ্ববর্তী ওয়ার্ডের উন্মুক্ত উপহারসমূহ
            </p>
            <p class="font-body-md text-body-md text-on-surface-variant">
                No price, no auction and no begging clause — a hundred per cent free, neighbour to neighbour.
                Claim with one tap and your civic dignity intact.
            </p>
        </div>

        {{-- search + ward + submit --}}
        <form method="GET" action="{{ route('catalog.index') }}" id="catalog-search"
              class="bg-surface-container-lowest rounded-2xl shadow-sm p-space-sm flex flex-col md:flex-row items-stretch md:items-center gap-space-sm">
            @foreach(array_filter([
                'category' => $filters['category'] !== 'all' ? $filters['category'] : null,
                'sort' => $filters['sort'] !== 'newest' ? $filters['sort'] : null,
            ]) as $k => $v)
                <input type="hidden" name="{{ $k }}" value="{{ $v }}"/>
            @endforeach
            @foreach($filters['conditions'] as $c)<input type="hidden" name="conditions[]" value="{{ $c }}"/>@endforeach
            @foreach($filters['hubs'] as $h)<input type="hidden" name="hubs[]" value="{{ $h }}"/>@endforeach
            @foreach($filters['areas'] as $a)<input type="hidden" name="areas[]" value="{{ $a }}"/>@endforeach
            @if($filters['ready_today'])<input type="hidden" name="ready_today" value="1"/>@endif
            @if($filters['mediator'])<input type="hidden" name="mediator" value="1"/>@endif
            @if($filters['safe_weather'])<input type="hidden" name="safe_weather" value="1"/>@endif
            @if($filters['urgent'])<input type="hidden" name="urgent" value="1"/>@endif

            <div class="flex-1 flex items-center bg-surface-container-low rounded-xl px-space-md">
                <span class="material-symbols-outlined text-outline text-[20px] mr-space-xs shrink-0">search</span>
                <input type="search" name="search" value="{{ $filters['search'] }}" aria-label="Search free gifts"
                       placeholder="Search a gift, a street or a ward…"
                       class="w-full min-w-0 bg-transparent border-0 py-2.5 font-body-sm text-body-sm text-on-surface placeholder:text-outline focus:outline-none"/>
                <span class="material-symbols-outlined text-[18px] text-outline shrink-0">mic</span>
            </div>

            <div class="flex items-center bg-surface-container-low rounded-xl px-space-md md:w-[240px]">
                <span class="material-symbols-outlined text-primary text-[18px] mr-space-xs shrink-0">location_on</span>
                <select name="areas[]" aria-label="Ward or zone"
                        class="w-full bg-transparent border-0 py-2.5 font-label-md text-label-md text-on-surface focus:outline-none cursor-pointer">
                    <option value="">All wards &amp; zones</option>
                    @foreach($areas as $area)
                        <option value="{{ $area['key'] }}" @selected($filters['areas'] === [$area['key']])>
                            {{ $area['label'] }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit"
                    class="h-11 px-space-lg rounded-xl bg-primary-container text-on-primary font-label-lg text-label-lg flex items-center justify-center gap-1.5 shadow-sm hover:bg-primary transition-all shrink-0">
                <span>Search</span>
                <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
            </button>
        </form>

        {{-- category + status pills --}}
        <div class="flex items-center gap-space-xs overflow-x-auto no-scrollbar pb-1">
            @php $allActive = $filters['category'] === 'all' && $filters['status'] === 'any'; @endphp
            <a href="{{ $link(['category' => 'all', 'status' => 'any']) }}"
               class="shrink-0 px-space-md h-9 rounded-full font-label-md text-label-md flex items-center gap-1.5 transition-all
                      {{ $allActive ? 'bg-primary text-on-primary shadow-sm font-semibold' : 'bg-surface-container-lowest text-on-surface-variant border border-outline-variant/60 hover:bg-surface-container' }}">
                <span class="material-symbols-outlined text-[16px]">grid_view</span>
                <span>All gifts</span>
                <span class="font-mono text-[11px] {{ $allActive ? 'text-on-primary/80' : 'text-on-surface-variant/70' }}">({{ $counts['everything'] }})</span>
            </a>
            @foreach($categories->where('slug', '!=', 'all') as $category)
                @php $isActive = $filters['category'] === $category->slug; @endphp
                <a href="{{ $isActive && $category->slug !== 'all' ? $link(['category' => 'all']) : $link(['category' => $category->slug]) }}"
                   class="shrink-0 px-space-md h-9 rounded-full font-label-md text-label-md flex items-center gap-1.5 transition-all
                          {{ $isActive ? 'bg-primary text-on-primary shadow-sm font-semibold' : 'bg-surface-container-lowest text-on-surface-variant border border-outline-variant/60 hover:bg-surface-container' }}">
                    @if($category->glyph)<span>{{ $category->glyph }}</span>@else<span class="material-symbols-outlined text-[16px]">grid_view</span>@endif
                    <span>{{ $category->label }}</span>
                    <span class="font-mono text-[11px] {{ $isActive ? 'text-on-primary/80' : 'text-on-surface-variant/70' }}">
                        ({{ $category->slug === 'all' ? $counts['everything'] : ($counts['categories'][$category->slug] ?? 0) }})
                    </span>
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ catalog: sticky sidebar + results ============ --}}
<section class="w-full max-w-[1280px] mx-auto px-margin pb-space-2xl">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter items-start">

        {{-- ---------- sidebar ---------- --}}
        <aside class="order-2 lg:order-none lg:col-span-4 xl:col-span-3 lg:sticky lg:top-24 flex flex-col gap-space-lg">

            <div class="bg-surface-container-lowest p-space-lg rounded-2xl shadow-sm flex flex-col gap-space-lg">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex items-center gap-space-xs min-w-0">
                        <span class="material-symbols-outlined text-primary text-[20px] shrink-0">tune</span>
                        <h2 class="font-title-sm text-title-sm text-on-surface font-semibold truncate">Refine filters</h2>
                    </div>
                    <a href="{{ route('catalog.index') }}" class="font-label-sm text-label-sm text-primary hover:underline font-semibold shrink-0">Reset all</a>
                </div>

                <form method="GET" action="{{ route('catalog.index') }}" id="catalog-filters" class="flex flex-col gap-space-lg">
                    <input type="hidden" name="search" value="{{ $filters['search'] }}"/>
                    <input type="hidden" name="category" value="{{ $filters['category'] }}"/>
                    <input type="hidden" name="sort" value="{{ $filters['sort'] }}"/>
                    <input type="hidden" name="status" value="{{ $filters['status'] }}"/>

                    {{-- 1. ward + distance --}}
                    <div class="flex flex-col gap-space-sm">
                        <span class="font-label-md text-label-md text-on-surface font-bold uppercase tracking-wider">1. Ward &amp; reach</span>
                        <div class="flex flex-col gap-space-xs text-body-sm font-body-sm">
                            @foreach($areas as $area)
                                <label class="flex items-center justify-between p-space-xs rounded-lg hover:bg-surface-container transition-colors cursor-pointer">
                                    <span class="flex items-center gap-space-xs min-w-0">
                                        <input type="checkbox" name="areas[]" value="{{ $area['key'] }}" @checked(in_array($area['key'], $filters['areas'], true))
                                               class="accent-primary rounded h-4 w-4 shrink-0"/>
                                        <span class="truncate">{{ $area['label'] }}</span>
                                    </span>
                                    <span class="text-on-surface-variant font-label-sm shrink-0">{{ $area['count'] }}</span>
                                </label>
                            @endforeach
                        </div>

                        <div class="bg-surface-container-low p-space-sm rounded-xl mt-space-xs flex flex-col gap-space-xs">
                            <div class="flex justify-between items-center font-label-sm text-label-sm gap-2">
                                <span class="text-on-surface font-medium">Distance:</span>
                                <span class="text-primary font-bold" id="distance-readout">
                                    {{ $filters['max_distance'] ? '< '.$filters['max_distance'].' km' : 'Any distance' }}
                                </span>
                            </div>
                            <input type="range" name="max_distance" min="0.5" max="10" step="0.5"
                                   value="{{ $filters['max_distance'] ?: 10 }}" id="distance-range"
                                   class="w-full accent-primary cursor-pointer h-1.5 bg-surface-container-highest rounded-lg"/>
                            <div class="flex justify-between font-label-sm text-label-sm text-on-surface-variant">
                                <span>Walkable (500 m)</span>
                                <span>10 km</span>
                            </div>
                        </div>
                    </div>

                    {{-- 2. safe hubs --}}
                    <div class="flex flex-col gap-space-sm">
                        <span class="font-label-md text-label-md text-on-surface font-bold uppercase tracking-wider">2. Safe handover hubs</span>
                        <div class="flex flex-col gap-space-xs text-body-sm font-body-sm">
                            @forelse($hubs as $hub)
                                <label class="flex items-center justify-between p-space-xs rounded-lg hover:bg-surface-container transition-colors cursor-pointer">
                                    <span class="flex items-center gap-space-xs min-w-0">
                                        <input type="checkbox" name="hubs[]" value="{{ $hub->id }}" @checked(in_array((string) $hub->id, $filters['hubs'], true))
                                               class="accent-primary rounded h-4 w-4 shrink-0"/>
                                        <span class="flex flex-col min-w-0">
                                            <span class="truncate">{{ $hub->name_en }}</span>
                                            <span class="font-bilingual-hint text-[10px] text-on-surface-variant truncate">{{ $hub->gate_identifier }} • {{ $hub->ward?->name_en }}</span>
                                        </span>
                                    </span>
                                    <span class="text-primary font-label-sm shrink-0">{{ $hub->daylight_score }}%</span>
                                </label>
                            @empty
                                <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">No hub registered yet.</span>
                            @endforelse
                        </div>

                        <label class="flex items-center justify-between gap-2 p-space-xs rounded-lg hover:bg-surface-container transition-colors cursor-pointer">
                            <span class="flex items-center gap-space-xs min-w-0 text-body-sm font-body-sm">
                                <input type="checkbox" name="safe_weather" value="1" @checked($filters['safe_weather'])
                                       class="accent-primary rounded h-4 w-4 shrink-0"/>
                                <span class="flex flex-col min-w-0">
                                    <span>CCTV + rain canopy only</span>
                                    <span class="font-bilingual-hint text-[10px] text-on-surface-variant">নিরাপদ আবহাওয়া ও নিরাপত্তা</span>
                                </span>
                            </span>
                            @if($filters['safe_weather'])
                                <span class="material-symbols-outlined text-[16px] text-primary shrink-0">check</span>
                            @endif
                        </label>
                    </div>

                    {{-- 3. condition --}}
                    <div class="flex flex-col gap-space-sm">
                        <span class="font-label-md text-label-md text-on-surface font-bold uppercase tracking-wider">3. Condition</span>
                        <div class="flex flex-col gap-space-xs text-body-sm font-body-sm">
                            @foreach($conditions as $value => [$label, $bn])
                                <label class="flex items-center justify-between p-space-xs rounded-lg hover:bg-surface-container transition-colors cursor-pointer">
                                    <span class="flex items-center gap-space-xs min-w-0">
                                        <input type="checkbox" name="conditions[]" value="{{ $value }}" @checked(in_array($value, $filters['conditions'], true))
                                               class="accent-primary rounded h-4 w-4 shrink-0"/>
                                        <span class="flex flex-col min-w-0">
                                            <span class="truncate">{{ $label }}</span>
                                            <span class="font-bilingual-hint text-[10px] text-on-surface-variant truncate">{{ $bn }}</span>
                                        </span>
                                    </span>
                                    <span class="text-on-surface-variant font-label-sm shrink-0">{{ $counts['conditions'][$value] ?? 0 }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- 4. availability --}}
                    <div class="flex flex-col gap-space-sm">
                        <span class="font-label-md text-label-md text-on-surface font-bold uppercase tracking-wider">4. Availability &amp; drives</span>
                        <div class="flex flex-col gap-space-xs text-body-sm font-body-sm">
                            @foreach([
                                ['ready_today', 'Ready to hand over today', 'আজই হস্তান্তরের জন্য প্রস্তুত', $counts['ready_today']],
                                ['urgent', 'Urgent relief drive', 'অতি জরুরি সহায়তা', $counts['urgent']],
                                ['mediator', 'Mediator assisted', 'ভলান্টিয়ার মিডিয়েটর সহায়তাপ্রাপ্ত', $counts['mediator']],
                            ] as [$key, $label, $bn, $n])
                                <label class="flex items-center justify-between p-space-xs rounded-lg hover:bg-surface-container transition-colors cursor-pointer">
                                    <span class="flex items-center gap-space-xs min-w-0">
                                        <input type="checkbox" name="{{ $key }}" value="1" @checked($filters[$key])
                                               class="accent-primary rounded h-4 w-4 shrink-0"/>
                                        <span class="flex flex-col min-w-0">
                                            <span class="truncate">{{ $label }}</span>
                                            <span class="font-bilingual-hint text-[10px] text-on-surface-variant truncate">{{ $bn }}</span>
                                        </span>
                                    </span>
                                    <span class="text-on-surface-variant font-label-sm shrink-0">{{ $n }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <button type="submit"
                            class="w-full h-11 rounded-lg bg-primary-container text-on-primary font-label-lg text-label-lg flex items-center justify-center gap-1.5 shadow-sm hover:bg-primary transition-all">
                        <span class="material-symbols-outlined text-[18px]">filter_alt</span>
                        <span>Apply filters</span>
                    </button>
                </form>
            </div>

            {{-- OTP assurance --}}
            <div class="bg-surface-container-lowest p-space-md rounded-2xl shadow-sm flex flex-col gap-space-sm">
                <div class="flex items-center gap-space-xs text-primary">
                    <span class="material-symbols-outlined text-[18px] shrink-0">pin</span>
                    <span class="font-title-sm text-title-sm font-semibold text-on-surface">6-digit OTP safety</span>
                </div>
                <p class="font-body-sm text-body-sm text-on-surface-variant">
                    No awkward doorstep visit and no advance payment. The item changes hands at a fixed public hub
                    only after the six-digit code is validated.
                </p>
                <p class="font-bilingual-hint text-bilingual-hint text-primary">
                    কোনো অপ্রীতিকর সাক্ষাৎ বা আগাম অর্থ প্রদান নেই।
                </p>
            </div>

            {{-- neighbourhood pulse --}}
            <div class="bg-surface-container-lowest p-space-md rounded-2xl shadow-sm flex flex-col gap-space-sm">
                <div class="flex items-center gap-space-xs text-secondary">
                    <span class="material-symbols-outlined text-[18px]">volunteer_activism</span>
                    <span class="font-title-sm text-title-sm font-semibold text-on-surface">Neighbourhood pulse</span>
                </div>
                @php
                    $claimed = \App\Models\Listing::whereIn('claim_status', ['scheduled', 'completed'])->count();
                    $share = $counts['total'] > 0 ? min(100, (int) round($claimed / max(1, $counts['total'] + $claimed) * 100)) : 0;
                @endphp
                <p class="font-body-sm text-body-sm text-on-surface-variant">
                    <strong>{{ $claimed }}</strong> {{ \Illuminate\Support\Str::plural('gift', $claimed) }} already reserved or handed over in
                    {{ $wards->first()?->name_en ?? 'this ward' }}.
                </p>
                <div class="w-full bg-surface-container rounded-full h-2 overflow-hidden">
                    <div class="bg-primary h-full rounded-full" style="width: {{ $share }}%"></div>
                </div>
                <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">{{ $share }}% of today's ward target completed</span>
            </div>
        </aside>

        {{-- ---------- results ---------- --}}
        <main class="order-1 lg:order-none lg:col-span-8 xl:col-span-9 flex flex-col gap-space-md min-w-0">

            {{-- meta bar --}}
            <div class="bg-surface-container-lowest p-space-md rounded-2xl shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-space-md">
                <div class="flex flex-col min-w-0">
                    <span class="font-headline-sm text-headline-sm text-on-surface">
                        Results: <span class="text-primary font-bold">{{ $listings->total() }}</span> open
                        {{ \Illuminate\Support\Str::plural('gift', $listings->total()) }}
                    </span>
                    <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant truncate">
                        {{ $scopeLabel }}
                    </span>
                </div>

                <div class="flex items-center gap-space-sm">
                    <div class="flex items-center gap-1.5 bg-surface-container-low px-space-sm py-1.5 rounded-lg">
                        <span class="material-symbols-outlined text-[16px] text-outline">sort</span>
                        <form method="GET" action="{{ route('catalog.index') }}">
                            @foreach($q as $k => $v)
                                @if($k !== 'sort' && ! is_array($v))<input type="hidden" name="{{ $k }}" value="{{ $v }}"/>@endif
                                @if(is_array($v))@foreach($v as $item)<input type="hidden" name="{{ $k }}[]" value="{{ $item }}"/>@endforeach @endif
                            @endforeach
                            <select name="sort" onchange="this.form.submit()" aria-label="Sort results"
                                    class="bg-transparent font-label-md text-label-md text-on-surface font-semibold focus:outline-none cursor-pointer max-w-[190px]">
                                @foreach(['newest' => 'Newest first', 'nearest' => 'Nearest safe hub', 'expiring' => 'Urgent relief', 'trust' => 'High trust donors'] as $value => $label)
                                    <option value="{{ $value }}" @selected($filters['sort'] === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </form>
                    </div>

                    {{-- grid / list / map — the two alternative layouts are not in the design --}}
                    <div class="flex items-center bg-surface-container-low rounded-lg p-1" id="view-switch">
                        <button type="button" data-view="grid" title="Grid view"
                                class="view-btn p-1 rounded-md bg-surface-container-lowest text-primary shadow-sm">
                            <span class="material-symbols-outlined text-[18px]">grid_view</span>
                        </button>
                        <button type="button" data-view="list" title="List view"
                                class="view-btn p-1 rounded-md text-on-surface-variant hover:text-on-surface">
                            <span class="material-symbols-outlined text-[18px]">view_list</span>
                        </button>
                        <a href="{{ route('hubs.map') }}" title="Safe hub map"
                           class="p-1 rounded-md text-on-surface-variant hover:text-on-surface">
                            <span class="material-symbols-outlined text-[18px]">map</span>
                        </a>
                    </div>
                </div>
            </div>

            {{-- active chips --}}
            @if(count($activeChips))
                <div class="flex flex-wrap items-center gap-space-xs">
                    <span class="font-label-sm text-label-sm text-on-surface-variant mr-1">Active filters:</span>
                    @foreach($activeChips as $chip)
                        @php
                            if (isset($chip['value'])) {
                                $current = (array) ($q[$chip['key']] ?? []);
                                $remaining = array_values(array_diff($current, [(string) $chip['value']]));
                                $href = $remaining ? $link([$chip['key'] => $remaining]) : $link([], [$chip['key']]);
                            } else {
                                $href = $link([], [$chip['key']]);
                            }
                        @endphp
                        <a href="{{ $href }}"
                           class="inline-flex items-center gap-1 px-space-sm py-1 bg-surface-container-high text-on-surface rounded-full font-label-sm text-label-sm hover:bg-surface-container-highest transition-colors">
                            {{ $chip['label'] }}
                            <span class="material-symbols-outlined text-[14px]">close</span>
                        </a>
                    @endforeach
                    <a href="{{ route('catalog.index') }}" class="font-label-sm text-label-sm text-primary underline ml-2">Clear all</a>
                </div>
            @endif

            {{-- card grid --}}
            @if($listings->isEmpty())
                <div class="bg-surface-container-lowest rounded-2xl shadow-sm p-space-2xl flex flex-col items-center text-center gap-space-sm">
                    <span class="material-symbols-outlined text-[44px] text-outline">search_off</span>
                    <h3 class="font-title-md text-title-md text-on-surface font-bold">Nothing matches those filters yet</h3>
                    <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">
                        এই ফিল্টারে এখন কোনো উপহার নেই — কিছু ফিল্টার সরিয়ে আবার দেখুন।
                    </p>
                    <a href="{{ route('catalog.index') }}"
                       class="mt-space-xs inline-flex items-center gap-space-xs px-space-lg py-space-sm rounded-xl bg-primary-container text-on-primary font-label-lg">
                        <span class="material-symbols-outlined text-[18px]">refresh</span>Reset filters
                    </a>
                </div>
            @else
                <div id="catalog-results" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-gutter">
                    @foreach($listings as $listing)
                        @include('pages.listings.partials.catalog-card', ['listing' => $listing])
                    @endforeach
                </div>
            @endif

            {{-- pagination --}}
            @if($listings->hasPages())
                <div class="bg-surface-container-lowest p-space-md rounded-2xl shadow-sm flex flex-col sm:flex-row items-center justify-between gap-space-md mt-space-md">
                    <span class="font-body-sm text-body-sm text-on-surface-variant">
                        Page <strong class="text-on-surface">{{ $listings->currentPage() }}</strong> of {{ $listings->lastPage() }}
                        (showing {{ $listings->firstItem() }}–{{ $listings->lastItem() }} of {{ $listings->total() }} gifts)
                    </span>
                    <div class="flex items-center gap-space-xs">
                        @if($listings->onFirstPage())
                            <span class="px-space-md py-space-xs rounded-lg bg-surface-container-low text-on-surface-variant font-label-md text-label-md opacity-50 flex items-center gap-1">
                                <span class="material-symbols-outlined text-[16px]">arrow_back</span>Previous
                            </span>
                        @else
                            <a href="{{ $listings->previousPageUrl() }}"
                               class="px-space-md py-space-xs rounded-lg bg-surface-container-low text-on-surface hover:bg-surface-container font-label-md text-label-md flex items-center gap-1">
                                <span class="material-symbols-outlined text-[16px]">arrow_back</span>Previous
                            </a>
                        @endif

                        @foreach($listings->getUrlRange(max(1, $listings->currentPage() - 2), min($listings->lastPage(), $listings->currentPage() + 2)) as $page => $url)
                            @if($page === $listings->currentPage())
                                <span class="w-9 h-9 rounded-lg bg-primary-container text-on-primary font-label-md text-label-md font-bold shadow-sm flex items-center justify-center">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="w-9 h-9 rounded-lg bg-surface-container-low text-on-surface hover:bg-surface-container font-label-md text-label-md flex items-center justify-center">{{ $page }}</a>
                            @endif
                        @endforeach

                        @if($listings->hasMorePages())
                            <a href="{{ $listings->nextPageUrl() }}"
                               class="px-space-md py-space-xs rounded-lg bg-surface-container-low text-on-surface hover:bg-surface-container font-label-md text-label-md flex items-center gap-1">
                                Next<span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                            </a>
                        @else
                            <span class="px-space-md py-space-xs rounded-lg bg-surface-container-low text-on-surface-variant font-label-md text-label-md opacity-50 flex items-center gap-1">
                                Next<span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                            </span>
                        @endif
                    </div>
                </div>
            @endif

            {{-- wishlist callout --}}
            <div class="bg-gradient-to-r from-surface-container-high to-surface-container p-space-lg rounded-2xl shadow-sm flex flex-col md:flex-row items-center justify-between gap-space-lg mt-space-sm">
                <div class="flex items-start gap-space-md">
                    <div class="w-12 h-12 rounded-2xl bg-primary text-on-primary flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[24px]">favorite</span>
                    </div>
                    <div class="flex flex-col gap-1 min-w-0">
                        <h3 class="font-title-sm text-title-sm text-on-surface font-bold">Can't find what you need?</h3>
                        <p class="font-body-sm text-body-sm text-on-surface-variant max-w-xl">
                            Post a dignified wishlist request — no shame, no explanation owed. If a neighbour has a
                            spare, it reaches you directly and your identity stays protected.
                        </p>
                    </div>
                </div>
                <a href="{{ route('listings.create') }}"
                   class="shrink-0 h-11 px-space-lg rounded-xl bg-secondary text-on-secondary font-label-lg text-label-lg flex items-center justify-center gap-1.5 shadow-sm">
                    <span class="material-symbols-outlined text-[18px]">add_circle</span>
                    Make a wish
                </a>
            </div>
        </main>
    </div>
</section>
@endsection

@push('scripts')
<script>
(function () {
    // Distance readout follows the slider without submitting.
    var range = document.getElementById('distance-range');
    var out = document.getElementById('distance-readout');
    if (range && out) {
        range.addEventListener('input', function () {
            out.textContent = Number(range.value) >= 10 ? 'Any distance' : '< ' + range.value + ' km';
        });
    }

    // Grid / list layout switch (the design shows all three toggles; the map one
    // links to the real hub map).
    var buttons = document.querySelectorAll('.view-btn');
    var grid = document.getElementById('catalog-results');
    buttons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            buttons.forEach(function (other) {
                var on = other === btn;
                other.classList.toggle('bg-surface-container-lowest', on);
                other.classList.toggle('text-primary', on);
                other.classList.toggle('shadow-sm', on);
                other.classList.toggle('text-on-surface-variant', !on);
            });
            if (!grid) return;
            // list = one wide column, grid = 2 then 3
            var base = ['grid', 'gap-gutter'];
            var gridCls = base.concat(['grid-cols-1', 'md:grid-cols-2', 'xl:grid-cols-3']);
            var listCls = base.concat(['grid-cols-1']);
            grid.className = (btn.dataset.view === 'list' ? listCls : gridCls).join(' ');
        });
    });
})();
</script>
@endpush
