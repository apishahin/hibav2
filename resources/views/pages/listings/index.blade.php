{{--
    Browse / filtered results.
    Composed from the same section partials used by the home discovery feed so
    the discovery UI stays byte-for-byte identical; only the result set differs.
--}}
@extends('layouts.app')

@section('title', 'Browse Free Gifts · Hiba')

@section('content')
<div class="flex flex-col w-full pt-space-lg">

    <div class="max-w-[1280px] mx-auto px-margin w-full">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-space-sm mb-space-sm">
            <div class="flex flex-col">
                <div class="inline-flex items-center gap-space-xs text-primary font-label-sm text-label-sm font-bold uppercase tracking-wider mb-1">
                    <span class="material-symbols-outlined text-[18px]">inventory_2</span>
                    <x-ui.t key="home.eyebrow" :hint="false"/>
                </div>
                <h1 class="font-headline-md text-headline-md text-on-surface font-bold tracking-tight">
                    <span class="hidden sm:inline"><x-ui.t key="browse.title" :hint="false"/></span>
                    <span class="sm:hidden"><x-ui.t key="browse.titleShort" :hint="false"/></span>
                </h1>
                <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant font-medium">
                    <x-ui.t key="browse.subtitle" :hint="false"/>
                </p>
            </div>

            @if(request('search'))
                <div class="inline-flex items-center gap-space-xs bg-surface-container-lowest px-space-md py-space-xs rounded-full shadow-sm">
                    <span class="material-symbols-outlined text-[16px] text-primary">search</span>
                    <span class="font-label-sm text-label-sm text-on-surface">"{{ request('search') }}"</span>
                    <a href="{{ route('listings.index') }}" class="text-on-surface-variant hover:text-primary">
                        <span class="material-symbols-outlined text-[16px]">close</span>
                    </a>
                </div>
            @endif
        </div>
    </div>

    @include('pages.home.partials.filters')

    <section class="w-full bg-surface py-space-lg">
        <div class="max-w-[1280px] mx-auto px-margin">
            <div class="flex items-center justify-between mb-space-md">
                <div class="flex items-baseline gap-space-xs">
                    <h2 class="font-headline-md text-headline-md text-on-surface font-bold tracking-tight"><x-ui.t key="home.section.gifts" :hint="false"/></h2>
                    <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant hidden sm:inline">• {{ \App\Support\Lang::number($totalCount) }} <x-ui.t key="browse.activeGifts" :hint="false"/></span>
                </div>
                <span class="font-label-sm text-label-sm text-primary font-semibold"><x-ui.t key="browse.showingOf" :hint="false" :params="['shown' => \App\Support\Lang::number($listings->count()), 'total' => \App\Support\Lang::number($listings->total())]"/></span>
            </div>

            @if($listings->isEmpty())
                <div class="bg-surface-container-lowest rounded-2xl shadow-sm p-space-2xl flex flex-col items-center text-center gap-space-sm">
                    <span class="material-symbols-outlined text-[40px] text-outline">search_off</span>
                    <h3 class="font-title-md text-title-md text-on-surface font-bold"><x-ui.t key="browse.empty" :hint="false"/></h3>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">এই ফিল্টারে এখন কোনো উপহার নেই। ফিল্টার পরিবর্তন করে দেখুন।</p>
                    <a href="{{ route('listings.index') }}" class="mt-space-xs inline-flex items-center gap-space-xs px-space-lg py-space-sm rounded-xl bg-primary-container text-on-primary font-label-lg text-label-lg hover:bg-primary transition-all">
                        <span class="material-symbols-outlined text-[18px]">refresh</span>
                        <span>Reset filters</span>
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter">
                    @foreach($listings as $listing)
                        <x-listing-card :listing="$listing"/>
                    @endforeach
                </div>

                <div class="mt-space-xl">
                    {{ $listings->links() }}
                </div>
            @endif
        </div>
    </section>

</div>
@endsection
