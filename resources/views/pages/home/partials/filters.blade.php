{{--
    Sticky discovery filter bar. Markup and classes unchanged; each control now
    submits a real GET query to the listings route instead of only toggling classes.
--}}
<section class="w-full bg-surface pt-space-lg pb-space-xs sticky top-20 z-30 backdrop-blur-lg bg-surface/95" id="discovery-feed">
    <div class="max-w-[1280px] mx-auto px-margin flex flex-col gap-space-sm">

        <!-- Category Pills Carousel -->
        <div class="flex items-center gap-space-xs overflow-x-auto pb-space-xs scrollbar-none">
            @foreach($categories as $category)
                @php $isActive = $activeCategory === $category->slug; @endphp
                <a href="{{ route('listings.index', array_filter(array_merge(request()->except(['category','page']), ['category' => $category->slug === 'all' ? null : $category->slug]))) }}"
                   class="category-pill {{ $isActive ? 'active' : '' }} shrink-0 px-space-md py-space-xs rounded-full font-label-md text-label-md transition-all flex items-center gap-1.5 shadow-sm {{ $isActive ? 'bg-primary-container text-on-primary font-semibold' : 'bg-surface-container-lowest text-on-surface-variant hover:text-on-surface hover:bg-surface-container font-medium' }}">
                    @php $catLabel = \App\Support\Lang::t($category->label, $category->label_bn); @endphp
                    <span lang="{{ \App\Support\Lang::current() }}">@if($category->glyph){{ $category->glyph }} @endif{{ $catLabel }}</span>
                    {{-- The real count of what is searchable right now — not the seeded marketing
                         number in `display_count`, which said 1,240 for a database holding seven
                         gifts. A pill that overstates its shelf is a small lie told confidently. --}}
                    <span class="text-xs {{ $isActive ? 'bg-surface-container-lowest/20 text-on-primary' : 'text-on-surface-variant bg-surface-container-high' }} px-1.5 py-0.5 rounded-full font-mono">{{ number_format($counts[$category->slug] ?? 0) }}</span>
                </a>
            @endforeach
        </div>

        <!-- Secondary Discovery Controls (Location, Condition, Handover Mode, Sort) -->
        <form method="GET" action="{{ route('listings.index') }}" id="discoveryFilters" class="flex flex-wrap items-center justify-between gap-space-sm py-space-xs">
            @if(request('search'))
                <input type="hidden" name="search" value="{{ request('search') }}"/>
            @endif
            @if($activeCategory !== 'all')
                <input type="hidden" name="category" value="{{ $activeCategory }}"/>
            @endif

            <div class="flex flex-wrap items-center gap-space-xs">

                <!-- Area Selector — ধাপ B: the location tree, not a hard-coded list of
                     eight neighbourhoods. Picking a division returns its whole subtree. -->
                @php
                    $treeNodes = \App\Support\Locations::tree();
                    $divisions = $treeNodes->where('level', 'division');
                    $selectedLocation = (int) request('location_id');
                @endphp
                <div class="relative inline-flex items-center">
                    <span class="material-symbols-outlined text-[18px] text-primary absolute left-3 pointer-events-none">pin_drop</span>
                    <select name="location_id" onchange="this.form.submit()"
                            aria-label="Area"
                            class="appearance-none bg-surface-container-lowest text-on-surface font-label-sm text-label-sm pl-9 pr-8 py-2 rounded-lg shadow-sm focus:outline-none cursor-pointer">
                        <option value="" @selected(! $selectedLocation)>{{ \App\Support\UiStrings::get('browse.allAreas') }}</option>
                        @foreach($divisions as $division)
                            <optgroup label="{{ $division->name_bn }} ({{ $division->name_en }})">
                                <option value="{{ $division->id }}" @selected($selectedLocation === $division->id)>
                                    সব {{ $division->name_bn }}
                                </option>
                                @foreach($treeNodes->where('parent_id', $division->id) as $district)
                                    <option value="{{ $district->id }}" @selected($selectedLocation === $district->id)>
                                        {{ $district->name_bn }}
                                    </option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                    <span class="material-symbols-outlined text-[16px] text-outline absolute right-2 pointer-events-none">expand_more</span>
                </div>

                <!-- Item Condition Filter -->
                <div class="relative inline-flex items-center">
                    <select name="condition" onchange="this.form.submit()"
                            class="appearance-none bg-surface-container-lowest text-on-surface font-label-sm text-label-sm px-3 pr-8 py-2 rounded-lg shadow-sm focus:outline-none cursor-pointer">
                        <option value="all" @selected(request('condition', 'all') === 'all')>{{ \App\Support\UiStrings::get('browse.anyCondition') }}</option>
                        <option value="new" @selected(request('condition') === 'new')>Brand New (অব্যবহৃত)</option>
                        <option value="gently-used" @selected(request('condition') === 'gently-used')>Gently Used (খুব ভালো)</option>
                        <option value="functional" @selected(request('condition') === 'functional')>Functional / Works Well</option>
                    </select>
                    <span class="material-symbols-outlined text-[16px] text-outline absolute right-2 pointer-events-none">expand_more</span>
                </div>

                <!-- Handover Protocol Mode -->
                <div class="relative inline-flex items-center">
                    <select name="handover" onchange="this.form.submit()"
                            class="appearance-none bg-surface-container-lowest text-on-surface font-label-sm text-label-sm px-3 pr-8 py-2 rounded-lg shadow-sm focus:outline-none cursor-pointer">
                        <option value="all" @selected(request('handover', 'all') === 'all')>{{ \App\Support\UiStrings::get('browse.anyHandover') }}</option>
                        <option value="pickup" @selected(request('handover') === 'pickup')>🤝 Safe In-Person Handover</option>
                        <option value="courier" @selected(request('handover') === 'courier')>🚚 Verified Courier Supported</option>
                    </select>
                    <span class="material-symbols-outlined text-[16px] text-outline absolute right-2 pointer-events-none">expand_more</span>
                </div>
            </div>

            <!-- Sort Control -->
            <div class="flex items-center gap-space-xs ml-auto">
                <span class="font-label-sm text-label-sm text-on-surface-variant font-medium hidden sm:inline"><x-ui.t key="browse.sort" :hint="false"/></span>
                <div class="relative inline-flex items-center">
                    <select name="sort" onchange="this.form.submit()"
                            class="appearance-none bg-surface-container-lowest text-on-surface font-label-sm text-label-sm px-3 pr-8 py-2 rounded-lg shadow-sm focus:outline-none cursor-pointer font-medium">
                        <option value="nearest" @selected(request('sort') === 'nearest')>{{ \App\Support\UiStrings::get('browse.sortNearest') }}</option>
                        <option value="newest" @selected(request('sort') === 'newest')>Newly Listed First</option>
                        <option value="expiring" @selected(request('sort') === 'expiring')>Expiring / Urgent Handover</option>
                    </select>
                    <span class="material-symbols-outlined text-[16px] text-outline absolute right-2 pointer-events-none">sort</span>
                </div>
            </div>

            <noscript>
                <button type="submit" class="px-space-md py-space-xs rounded-lg bg-primary-container text-on-primary font-label-sm">Apply filters</button>
            </noscript>
        </form>

    </div>
</section>
