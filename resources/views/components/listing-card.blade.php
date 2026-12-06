@props(['listing'])

@php
    $giver = $listing->giver;
    $tone = $listing->badge_secondary_tone ?? 'outline';
    $secondaryToneClass = match ($tone) {
        'secondary' => 'text-secondary',
        'primary' => 'text-primary',
        'tertiary' => 'text-tertiary',
        default => 'text-on-surface-variant',
    };
    $hideWhenClaimed = false;
@endphp

<article class="flex flex-col bg-surface-container-lowest rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 group">

    <div class="relative aspect-[4/3] w-full overflow-hidden bg-surface-container">
        <a href="{{ route('listings.show', $listing) }}" class="block w-full h-full">
            <img alt="" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                 src="{{ $listing->primaryPhoto() }}"
                 alt="{{ $listing->title }}"/>
        </a>

        <!-- Badges -->
        <div class="absolute top-2.5 left-2.5 flex flex-col gap-1">
            <span class="bg-primary text-on-primary font-label-sm text-label-sm font-bold px-2 py-0.5 rounded-full shadow-sm">{{ $listing->badge_primary ?? '100% FREE GIFT' }}</span>

            @if($listing->badge_secondary)
                <span class="bg-surface-container-lowest/90 backdrop-blur-md {{ $secondaryToneClass }} font-label-sm text-label-sm font-semibold px-2 py-0.5 rounded-full shadow-sm {{ $listing->badge_secondary_icon === 'dot' ? 'flex items-center gap-1' : '' }}">
                    @if($listing->badge_secondary_icon === 'dot')
                        <span class="w-1.5 h-1.5 rounded-full bg-secondary"></span>
                    @endif
                    {{ $listing->badge_secondary }}
                </span>
            @endif
        </div>

        <span class="absolute bottom-2.5 right-2.5 bg-surface-container-lowest/90 backdrop-blur-md text-on-surface font-label-sm text-label-sm px-2 py-0.5 rounded-md font-medium shadow-sm">
            {{ $listing->handover_mode === 'courier' ? '🚚 Courier OK' : '🤝 Safe Pickup Only' }}
        </span>
    </div>

    <div class="p-space-md flex flex-col flex-1 justify-between gap-space-sm">
        <div class="flex flex-col">
            <div class="flex items-center justify-between text-on-surface-variant font-label-sm text-label-sm mb-1">
                @php $dist = \App\Support\Distance::toListing($listing); @endphp
                <span class="flex items-center gap-1 text-primary font-medium">
                    <span class="material-symbols-outlined text-[14px]">location_on</span>
                    {{-- ধাপ B: a measured distance when this viewer has a position, otherwise the
                         area alone — the old line printed the seeded sort weight as "km away". --}}
                    {{ $listing->area ?: 'এলাকা দেওয়া হয়নি' }}@if(! $listing->location_id)<span class="text-tertiary"> · যাচাই হয়নি</span>@endif@if($dist) • {{ $dist['label'] }} দূরে@endif
                </span>
                <span class="text-on-surface-variant">{{ $listing->published_at?->diffForHumans(short: true) ?? 'just now' }}</span>
            </div>

            <h3 class="font-title-sm text-title-sm text-on-surface font-bold line-clamp-1 group-hover:text-primary transition-colors">
                <a href="{{ route('listings.show', $listing) }}">{{ $listing->title }}</a>
            </h3>

            <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant line-clamp-2 mt-1">
                {{ $listing->description }}
            </p>
        </div>

        <!-- Giver Profile & Actions -->
        <div class="flex flex-col gap-space-sm pt-space-xs">
            <div class="flex items-center justify-between bg-surface-container-low p-2 rounded-xl">
                <div class="flex items-center gap-2">
                    <div class="w-7 h-7 rounded-full bg-primary-fixed text-on-primary-fixed flex items-center justify-center font-bold text-xs">
                        {{ $giver->avatarGlyph() }}
                    </div>
                    <div class="flex flex-col">
                        <span class="font-label-sm text-label-sm font-semibold text-on-surface">{{ $giver->name }}</span>
                        <span class="font-bilingual-hint text-[10px] text-on-surface-variant">{{ $giver->trustLine() }}</span>
                    </div>
                </div>
                <span class="material-symbols-outlined text-[18px] text-primary" title="Verified Neighbor">verified</span>
            </div>

            <div class="grid grid-cols-2 gap-2">
                {{-- Cards for a reserved / finished gift open the gift page instead of
                     offering a request the database would refuse. --}}
                @if($listing->isAvailable())
                    @if(isset($requestLimit) && $requestLimit && ! $requestLimit['allowed'])
                        {{-- ধাপ F: the card states the blocked reason instead of offering a
                             request the server would refuse. --}}
                        <button class="w-full py-2 px-3 rounded-lg bg-surface-container-high text-on-surface-variant font-label-sm text-label-sm font-semibold flex items-center justify-center gap-1 cursor-not-allowed"
                                type="button" onclick="alert(@js($requestLimit['message']))">
                            <span>সীমা শেষ</span>
                            <span class="material-symbols-outlined text-[14px]">block</span>
                        </button>
                    @else
                        <button class="w-full py-2 px-3 rounded-lg bg-primary-container text-on-primary font-label-sm text-label-sm font-semibold hover:bg-primary transition-colors flex items-center justify-center gap-1 shadow-sm"
                                onclick="openRequestModal({{ $listing->id }}, @js($listing->title), @js($giver->name), @js($listing->area))"
                                type="button">
                            <span>Request</span>
                            <span class="material-symbols-outlined text-[14px]">arrow_outward</span>
                        </button>
                    @endif
                @else
                    <a href="{{ route('listings.show', $listing) }}"
                       class="w-full py-2 px-3 rounded-lg bg-surface-container-high text-on-surface-variant font-label-sm text-label-sm font-semibold flex items-center justify-center gap-1">
                        <span>{{ $listing->claim_status === 'requested' ? 'Reserved' : 'Completed' }}</span>
                        <span class="material-symbols-outlined text-[14px]">visibility</span>
                    </a>
                @endif

                <form method="POST" action="{{ route('listings.thanks', $listing) }}">
                    @csrf
                    <button class="w-full py-2 px-3 rounded-lg bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm font-semibold hover:brightness-95 transition-all flex items-center justify-center gap-1" type="submit">
                        <span class="material-symbols-outlined text-[14px]">favorite</span>
                        <span>Say Thanks</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</article>
