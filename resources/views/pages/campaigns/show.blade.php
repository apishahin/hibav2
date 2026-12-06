@extends('layouts.app')

@section('title', $campaign->title.' · Hiba')

@section('content')
<div class="max-w-[1280px] mx-auto px-margin py-space-2xl flex flex-col gap-space-xl">

    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-primary-container via-primary to-on-surface text-on-primary p-space-2xl shadow-md">
        <div class="relative z-10 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-space-lg">
            <div class="flex items-start gap-space-md">
                <div class="w-14 h-14 rounded-2xl bg-surface-container-lowest/15 backdrop-blur-md flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[32px] text-secondary-fixed">{{ $campaign->icon }}</span>
                </div>
                <div class="flex flex-col gap-1">
                    <div class="flex flex-wrap items-center gap-space-xs">
                        <span class="bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm font-bold px-2 py-0.5 rounded-full uppercase">{{ $campaign->eyebrow }}</span>
                        <span class="font-bilingual-hint text-bilingual-hint text-primary-fixed">{{ $campaign->eyebrow_bn }}</span>
                    </div>
                    <h1 class="font-headline-lg text-headline-lg font-bold text-on-primary">{{ $campaign->title }}</h1>
                    <p class="font-body-md text-body-md text-primary-fixed-dim max-w-2xl">{{ $campaign->summary }}</p>
                </div>
            </div>

            <a href="{{ route('listings.create') }}" class="w-full lg:w-auto inline-flex items-center justify-center gap-space-xs px-space-lg py-space-sm rounded-xl bg-secondary-container text-on-secondary font-label-lg text-label-lg shadow-sm hover:brightness-105 transition-all shrink-0">
                <span>{{ $campaign->cta_label }}</span>
                <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter">
        <div class="lg:col-span-2 bg-surface-container-lowest rounded-2xl shadow-sm p-space-xl flex flex-col gap-space-md">
            <h2 class="font-headline-md text-headline-md text-on-surface font-bold">How this drive works</h2>
            <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
                Community stewards collect declared gifts at partner hubs, then match them with verified requests from the coldest districts first. Every handover still uses the 6-digit PIN, so donors can see exactly when their gift reached a neighbor.
            </p>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-space-sm">
                {{-- The drive's drop-off points are the safe hubs that exist, not a wish list of places. --}}
                @foreach($hubs as $hub)
                    <a href="{{ route('hubs.map') }}" class="bg-surface-container-low hover:bg-surface-container rounded-xl p-space-sm flex items-center gap-space-xs">
                        <span class="material-symbols-outlined text-[16px] text-primary">location_on</span>
                        <span class="font-label-sm text-label-sm text-on-surface font-medium break-words">{{ $hub->name_en }} · {{ $hub->name_bn }}</span>
                    </a>
                @endforeach
            </div>
        </div>

        <div class="bg-surface-container-lowest rounded-2xl shadow-sm p-space-xl flex flex-col gap-space-sm">
            <h3 class="font-title-md text-title-md text-on-surface font-bold">Progress</h3>
            <div class="flex items-baseline gap-space-xs">
                <span class="font-display-lg text-display-lg text-primary font-extrabold">{{ number_format($campaign->raised_count) }}</span>
                <span class="font-label-md text-label-md text-on-surface-variant">of {{ number_format($campaign->goal_count) }} items</span>
            </div>
            <div class="w-full h-2.5 rounded-full bg-surface-container-high overflow-hidden">
                <div class="h-full bg-primary rounded-full" style="width: {{ $campaign->progressPercent() }}%"></div>
            </div>
            <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">{{ $campaign->progressPercent() }}% লক্ষ্য পূরণ হয়েছে</p>

            <a href="{{ route('listings.create') }}" class="mt-space-xs inline-flex items-center justify-center gap-space-xs px-space-lg py-space-sm rounded-lg bg-primary text-on-primary font-label-lg text-label-lg hover:bg-primary-container transition-all">
                <span class="material-symbols-outlined text-[18px]">volunteer_activism</span>
                <span>Contribute an item</span>
            </a>
            <a href="{{ route('campaigns.index') }}" class="inline-flex items-center justify-center gap-space-xs px-space-lg py-space-sm rounded-lg bg-surface-container-low text-on-surface font-label-lg text-label-lg hover:bg-surface-container-high transition-colors">
                <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                <span>All campaigns</span>
            </a>
        </div>
    </div>

</div>
@endsection
