@extends('layouts.admin')

@section('title', 'Campaigns · Hiba')

@section('content')
<div class="w-full">

    <x-admin.page-header
        :trail="['Community & Growth', 'Campaigns']"
        title="Campaigns"
        bn="ক্যাম্পেইন"
        description="Collective giving drives shown on the Impact page. Publishing makes a campaign visible; featuring pins it to the hero slot.">
    </x-admin.page-header>

    <div class="grid grid-cols-2 xl:grid-cols-4 gap-space-md mb-space-xl">
        @foreach([
            ['Active', $totals['active'], 'campaign'],
            ['Featured', $totals['featured'], 'star'],
            ['Pledges raised', number_format($totals['raised']), 'volunteer_activism'],
            ['Combined goal', number_format($totals['goal']), 'flag'],
        ] as [$label, $value, $icon])
            <div class="rounded-xl bg-surface-container-lowest p-space-md shadow-sm">
                <span class="material-symbols-outlined text-primary text-[22px] mb-1 block">{{ $icon }}</span>
                <div class="font-headline-sm text-headline-sm text-on-surface font-bold">{{ $value }}</div>
                <div class="font-label-sm text-label-sm text-on-surface-variant">{{ $label }}</div>
            </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-space-md">
        @foreach($campaigns as $campaign)
            <div class="rounded-xl bg-surface-container-lowest p-space-lg shadow-sm flex flex-col">
                <div class="flex items-start justify-between gap-space-sm mb-2">
                    <div class="flex items-center gap-space-sm min-w-0">
                        <span class="w-10 h-10 rounded-xl bg-surface-container-low text-primary flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[20px]">{{ $campaign->icon ?: 'volunteer_activism' }}</span>
                        </span>
                        <div class="min-w-0">
                            <p class="font-title-sm text-title-sm text-on-surface truncate">{{ $campaign->title }}</p>
                            <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant truncate">{{ $campaign->eyebrow }}</p>
                        </div>
                    </div>
                    @if($campaign->is_featured)
                        <span class="px-2 py-0.5 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm shrink-0">Featured</span>
                    @endif
                </div>

                <p class="font-body-sm text-body-sm text-on-surface-variant mb-space-md line-clamp-2">{{ $campaign->summary }}</p>

                <div class="mt-auto">
                    <div class="flex items-center justify-between font-label-sm text-label-sm text-on-surface-variant mb-1">
                        <span>{{ number_format($campaign->raised_count) }} pledged</span>
                        <span>{{ $campaign->progressPercent() }}%</span>
                    </div>
                    <div class="h-2 rounded-full bg-surface-container overflow-hidden mb-space-md">
                        <div class="h-full rounded-full bg-primary" style="width: {{ $campaign->progressPercent() }}%"></div>
                    </div>

                    <div class="flex items-center gap-1.5">
                        <form method="POST" action="{{ route('admin.campaigns.toggle', $campaign) }}" class="flex-1">
                            @csrf
                            <button class="w-full py-1.5 rounded-lg font-label-sm text-label-sm transition-colors
                                {{ $campaign->is_active
                                    ? 'bg-surface-container text-on-surface-variant hover:bg-surface-container-high'
                                    : 'bg-primary text-on-primary hover:bg-primary-container' }}">
                                {{ $campaign->is_active ? 'Unpublish' : 'Publish' }}
                            </button>
                        </form>
                        <form method="POST" action="{{ route('admin.campaigns.feature', $campaign) }}">
                            @csrf
                            <button class="px-2.5 py-1.5 rounded-lg bg-surface-container text-on-surface-variant font-label-sm text-label-sm hover:bg-surface-container-high transition-colors"
                                    title="{{ $campaign->is_featured ? 'Unpin' : 'Pin to hero' }}">
                                <span class="material-symbols-outlined text-[16px] align-middle">{{ $campaign->is_featured ? 'star' : 'star_border' }}</span>
                            </button>
                        </form>
                        <a href="{{ route('campaigns.show', $campaign->slug) }}"
                           class="px-2.5 py-1.5 rounded-lg bg-surface-container text-on-surface-variant hover:bg-surface-container-high transition-colors" title="View public page">
                            <span class="material-symbols-outlined text-[16px] align-middle">open_in_new</span>
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-space-lg">{{ $campaigns->links() }}</div>
</div>
@endsection
