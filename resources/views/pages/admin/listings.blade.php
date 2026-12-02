@extends('layouts.admin')

@section('title', 'Listings Queue · Hiba')

@section('content')

{{-- Phone layout — steward_listings_queue_phone_layout_admin_listings_queue --}}
@include('pages.admin.partials.listings-mobile')

<div class="hidden lg:block w-full">

    <x-admin.page-header
        :trail="['Moderation & Safety', 'Listings Queue']"
        title="Listings Queue"
        bn="লিস্টিং কিউ"
        description="Every item that needs a steward's decision before it reaches the public feed, plus anything the community has flagged.">
        <x-slot:actions>
            <form method="GET" action="{{ route('admin.listings') }}" class="relative">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[18px]">search</span>
                <input name="q" value="{{ request('q') }}" placeholder="Filter by title…"
                       class="h-11 pl-10 pr-4 w-56 bg-surface-container-lowest rounded-lg font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/20"/>
            </form>
        </x-slot:actions>
    </x-admin.page-header>

    {{-- Filter chips --}}
    <div class="flex items-center gap-space-sm mb-space-lg overflow-x-auto pb-1">
        @foreach([
            'pending' => ['Pending review', $counts['pending']],
            'scheduled' => ['Handover scheduled', $counts['scheduled']],
            'completed' => ['Completed', $counts['completed']],
            'flagged' => ['Flagged', $counts['flagged']],
            'all' => ['All listings', null],
        ] as $key => [$label, $count])
            <a href="{{ route('admin.listings', ['filter' => $key]) }}"
               class="shrink-0 inline-flex items-center gap-2 px-space-md py-2 rounded-full font-label-lg text-label-lg transition-colors
                      {{ $filter === $key ? 'bg-primary text-on-primary' : 'bg-surface-container-lowest text-on-surface-variant hover:bg-surface-container' }}">
                {{ $label }}
                @if($count !== null)
                    <span class="px-1.5 rounded-full text-label-sm {{ $filter === $key ? 'bg-on-primary/20' : 'bg-surface-container' }}">{{ $count }}</span>
                @endif
            </a>
        @endforeach
    </div>

    <div class="rounded-xl bg-surface-container-lowest shadow-sm overflow-hidden">
        <div class="hidden lg:grid grid-cols-12 gap-space-md px-space-lg py-space-sm bg-surface-container-low font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">
            <div class="col-span-5">Item</div>
            <div class="col-span-2">Giver</div>
            <div class="col-span-2">Status</div>
            <div class="col-span-1">Posted</div>
            <div class="col-span-2 text-right">Actions</div>
        </div>

        @forelse($listings as $listing)
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-md px-space-lg py-space-md border-t border-outline-variant/40 items-center">
                <div class="lg:col-span-5 flex items-center gap-space-sm min-w-0">
                    <img alt="" src="{{ $listing->primaryPhoto() }}" alt=""
                         class="w-12 h-12 rounded-lg object-cover bg-surface-container shrink-0"/>
                    <div class="min-w-0">
                        <p class="font-label-lg text-label-lg text-on-surface truncate">{{ $listing->title }}</p>
                        <p class="font-label-sm text-label-sm text-on-surface-variant truncate">
                            {{ $listing->category }} · {{ $listing->area }} · {{ number_format((float) $listing->item_weight_kg, 1) }} kg
                        </p>
                    </div>
                </div>

                <div class="lg:col-span-2 min-w-0">
                    <p class="font-label-lg text-label-lg text-on-surface truncate">{{ $listing->giver?->name ?? '—' }}</p>
                    <p class="font-label-sm text-label-sm text-on-surface-variant">{{ $listing->giver?->trust_label ?? 'member' }}</p>
                </div>

                <div class="lg:col-span-2">
                    <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full font-label-sm text-label-sm
                        {{ $listing->claim_status === 'completed'
                            ? 'bg-primary-fixed text-on-primary-fixed'
                            : ($listing->claim_status === 'draft' ? 'bg-surface-container text-on-surface-variant' : 'bg-secondary-fixed text-on-secondary-fixed') }}">
                        <span class="w-1.5 h-1.5 rounded-full {{ $listing->claim_status === 'completed' ? 'bg-primary' : 'bg-secondary' }}"></span>
                        {{ $listing->claim_status === 'draft' ? 'Unlisted' : ucfirst($listing->claim_status) }}
                    </span>
                </div>

                <div class="lg:col-span-1 font-label-sm text-label-sm text-on-surface-variant">
                    {{ $listing->created_at->diffForHumans(short: true) }}
                </div>

                <div class="lg:col-span-2 flex items-center lg:justify-end gap-1.5">
                    @if($listing->claim_status === 'draft')
                        <form method="POST" action="{{ route('admin.listings.approve', $listing) }}">
                            @csrf
                            <button class="px-2.5 py-1.5 rounded-lg bg-primary text-on-primary font-label-sm text-label-sm hover:bg-primary-container transition-colors">Approve</button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('admin.listings.unlist', $listing) }}">
                            @csrf
                            <button class="px-2.5 py-1.5 rounded-lg bg-surface-container text-on-surface-variant font-label-sm text-label-sm hover:bg-surface-container-high transition-colors">Unlist</button>
                        </form>
                    @endif
                    <a href="{{ route('listings.show', $listing->slug) }}"
                       class="w-8 h-8 rounded-lg hover:bg-surface-container flex items-center justify-center text-on-surface-variant" title="View public page">
                        <span class="material-symbols-outlined text-[18px]">open_in_new</span>
                    </a>
                </div>
            </div>
        @empty
            <div class="px-space-lg py-space-xl text-center">
                <span class="material-symbols-outlined text-outline text-[32px]">inbox</span>
                <p class="font-body-md text-body-md text-on-surface-variant mt-2">No listings in this queue.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-space-lg">{{ $listings->links() }}</div>
</div>
@endsection
