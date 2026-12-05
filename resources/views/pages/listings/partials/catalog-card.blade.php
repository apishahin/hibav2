{{--
    Catalog card — the design's feed tile, ported class-for-class.
    Every figure is the listing's own: badge from condition, age from
    published_at, hub line from the safe hub, donor line from the giver.
--}}
@php
    $giver = $listing->giver;
    $glyph = $listing->glyph ?? null;
    $tier = $giver?->civic_tier ?? 'Member';
    $given = $giver?->gifts_given_count ?? 0;
    $conditionLabel = \App\Services\CatalogCopy::condition($listing->condition);
@endphp

<article class="catalog-card bg-surface-container-lowest rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition-all duration-300 flex flex-col group border border-outline-variant/40">

    <div class="relative aspect-[4/3] w-full overflow-hidden bg-surface-container">
        <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
             alt="{{ $listing->title }}" src="{{ $listing->primaryPhoto() }}"/>

        <div class="absolute top-space-sm left-space-sm flex flex-col gap-1">
            <span class="bg-primary text-on-primary font-label-sm text-label-sm px-2.5 py-1 rounded-full shadow-sm font-semibold">
                100% free • {{ $conditionLabel }}
            </span>
        </div>

        <span class="absolute bottom-space-sm right-space-sm bg-surface-container-lowest/90 backdrop-blur text-on-surface font-label-sm text-label-sm px-2 py-0.5 rounded-md shadow-sm">
            {{ $listing->listedAgo() }}
        </span>
    </div>

    <div class="p-space-md flex-1 flex flex-col justify-between gap-space-sm">
        <div class="flex flex-col gap-1">
            <div class="flex items-center gap-1 font-label-sm text-label-sm text-primary font-semibold">
                <span class="material-symbols-outlined text-[16px]">{{ $listing->is_urgent ? 'emergency' : 'verified_user' }}</span>
                <span class="truncate">{{ $listing->categoryLabel() }}</span>
            </div>

            <h3 class="font-title-sm text-title-sm text-on-surface line-clamp-2 font-bold group-hover:text-primary transition-colors">
                {{ $listing->title }}
            </h3>
            <p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-2">{{ $listing->description }}</p>
        </div>

        <div class="bg-surface-container-low p-space-xs rounded-xl flex items-center gap-space-xs text-on-surface">
            <span class="material-symbols-outlined text-secondary text-[18px] shrink-0">pin_drop</span>
            <div class="flex flex-col min-w-0">
                <span class="font-label-sm text-label-sm font-semibold truncate">{{ $listing->hubLine() }}</span>
                @php $dist = \App\Support\Distance::toListing($listing); @endphp
                <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant truncate">
                    {{ $dist ? $dist['label'].' দূরে • ' : '' }}{{ $listing->mediator_assisted ? 'mediator present' : 'safe daylight hub' }}
                </span>
            </div>
        </div>

        <div class="flex items-center justify-between pt-space-xs gap-2">
            <div class="flex items-center gap-space-xs min-w-0">
                <div class="w-7 h-7 rounded-full bg-secondary-fixed text-on-secondary-fixed flex items-center justify-center font-bold text-xs shrink-0">
                    {{ $giver?->avatarGlyph() ?? 'হি' }}
                </div>
                <div class="flex flex-col min-w-0">
                    <span class="font-label-sm text-label-sm text-on-surface font-medium truncate">{{ $giver?->name ?? 'Neighbour' }}</span>
                    <span class="font-bilingual-hint text-bilingual-hint text-secondary font-semibold truncate">
                        {{ $tier }} giver • {{ $given }} {{ \Illuminate\Support\Str::plural('gift', $given) }}
                    </span>
                </div>
            </div>
        </div>

        <div class="pt-space-xs flex items-center gap-space-xs">
            <a href="{{ route('claims.show', $listing) }}"
               class="flex-1 py-space-sm px-space-sm bg-primary-container text-on-primary font-label-md text-label-md rounded-xl hover:bg-primary transition-all flex items-center justify-center gap-1 shadow-sm">
                <span class="material-symbols-outlined text-[16px]">bookmark_add</span>
                <span>Claim this gift</span>
            </a>
            <a href="{{ route('listings.show', $listing) }}" title="Full details and photos"
               class="p-space-sm bg-surface-container hover:bg-surface-container-high rounded-xl text-on-surface transition-colors">
                <span class="material-symbols-outlined text-[18px]">info</span>
            </a>
        </div>
    </div>
</article>
