@extends('layouts.admin')

@section('title', 'Steward Dashboard · Hiba')

@section('content')
{{-- ============ phone layout (design #44) ============ --}}
@include('pages.admin.partials.dashboard-mobile')

{{-- ============ desktop layout (unchanged) ============ --}}
<div class="hidden lg:block w-full">

    <x-admin.page-header
        :trail="['Overview', 'Dashboard']"
        title="Steward Dashboard"
        bn="স্টুয়ার্ড ড্যাশবোর্ড"
        description="Everything that needs a human decision today — listings waiting to go live, abuse reports, and handovers in flight.">
        <x-slot:actions>
            <a href="{{ route('admin.listings') }}"
               class="inline-flex items-center gap-2 px-space-lg py-2.5 rounded-lg bg-primary hover:bg-primary-container text-on-primary font-label-lg text-label-lg shadow-sm transition-all">
                <span class="material-symbols-outlined text-[18px]">inventory_2</span>
                Open Moderation Queue
            </a>
        </x-slot:actions>
    </x-admin.page-header>

    {{-- Stat tiles --}}
    <div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-space-md mb-space-xl">
        @foreach([
            ['Live listings', $stats['live'], 'inventory_2', 'of '.number_format($stats['listings']).' total'],
            ['Members', number_format($stats['members']), 'group', 'across all hubs'],
            ['Verified handovers', $stats['handovers'], 'handshake', 'OTP confirmed'],
            ['Open reports', $stats['open_reports'], 'gavel', 'need a decision'],
            ['Gratitude notes', $stats['gratitude'], 'favorite', 'on the wall'],
            ['Campaigns', $stats['gratitude'] ? \App\Models\Campaign::where('is_active', true)->count() : 0, 'volunteer_activism', 'active now'],
        ] as [$label, $value, $icon, $hint])
            <div class="rounded-xl bg-surface-container-lowest p-space-md shadow-sm">
                <div class="flex items-start justify-between mb-2">
                    <span class="material-symbols-outlined text-primary text-[22px]">{{ $icon }}</span>
                    @if($label === 'Open reports' && $stats['open_reports'] > 0)
                        <span class="w-2 h-2 rounded-full bg-tertiary animate-pulse mt-1"></span>
                    @endif
                </div>
                <div class="font-headline-sm text-headline-sm text-on-surface font-bold">{{ $value }}</div>
                <div class="font-label-sm text-label-sm text-on-surface-variant mt-0.5">{{ $label }}</div>
                <div class="font-bilingual-hint text-bilingual-hint text-outline mt-0.5">{{ $hint }}</div>
            </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-12 gap-space-xl items-start">

        {{-- Action queue --}}
        <div class="xl:col-span-7 rounded-xl bg-surface-container-lowest p-space-lg shadow-sm">
            <div class="flex items-center justify-between mb-space-md">
                <div>
                    <h2 class="font-title-md text-title-md text-on-surface">Needs Attention</h2>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">Newest items from every queue, newest first.</p>
                </div>
                <span class="px-2 py-0.5 rounded-full bg-surface-container font-label-sm text-label-sm text-on-surface-variant">{{ $queue->count() }} items</span>
            </div>

            <div class="space-y-1">
                @forelse($queue as $item)
                    <a href="{{ $item['href'] }}" class="flex items-center gap-space-sm px-space-sm py-2.5 rounded-lg hover:bg-surface-container-low transition-colors">
                        <span class="w-9 h-9 rounded-lg bg-surface-container-low text-primary flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[18px]">{{ $item['icon'] }}</span>
                        </span>
                        <div class="min-w-0 flex-1">
                            <p class="font-label-lg text-label-lg text-on-surface truncate">{{ $item['title'] }}</p>
                            <p class="font-label-sm text-label-sm text-on-surface-variant truncate">{{ $item['meta'] }}</p>
                        </div>
                        <span class="material-symbols-outlined text-outline text-[18px] shrink-0">chevron_right</span>
                    </a>
                @empty
                    <p class="font-body-sm text-body-sm text-on-surface-variant py-space-md">Nothing waiting. Every queue is clear.</p>
                @endforelse
            </div>
        </div>

        {{-- Campaign progress + recent handovers --}}
        <div class="xl:col-span-5 flex flex-col gap-space-xl">
            <div class="rounded-xl bg-surface-container-lowest p-space-lg shadow-sm">
                <h2 class="font-title-md text-title-md text-on-surface mb-1">Campaign Momentum</h2>
                <p class="font-body-sm text-body-sm text-on-surface-variant mb-space-md">Live pledges against each goal.</p>

                @foreach($campaigns as $campaign)
                    <div class="mb-space-md last:mb-0">
                        <div class="flex items-center justify-between gap-space-sm mb-1">
                            <span class="font-label-lg text-label-lg text-on-surface truncate">{{ $campaign->title }}</span>
                            <span class="font-label-sm text-label-sm text-on-surface-variant shrink-0">{{ $campaign->progressPercent() }}%</span>
                        </div>
                        <div class="h-2 rounded-full bg-surface-container overflow-hidden">
                            <div class="h-full rounded-full bg-primary" style="width: {{ $campaign->progressPercent() }}%"></div>
                        </div>
                        <div class="flex items-center justify-between mt-1">
                            <span class="font-bilingual-hint text-bilingual-hint text-outline">{{ number_format($campaign->raised_count) }} / {{ number_format($campaign->goal_count) }} pledges</span>
                            @if($campaign->is_featured)
                                <span class="font-bilingual-hint text-bilingual-hint text-primary font-semibold">Featured</span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="rounded-xl bg-surface-container-lowest p-space-lg shadow-sm">
                <h2 class="font-title-md text-title-md text-on-surface mb-1">Recent Handovers</h2>
                <p class="font-body-sm text-body-sm text-on-surface-variant mb-space-md">Tracked by the Safe Handover OTP protocol.</p>

                <div class="space-y-1">
                    @foreach($recentHandovers as $handover)
                        <div class="flex items-center justify-between gap-space-sm py-2 border-b border-outline-variant/30 last:border-0">
                            <div class="min-w-0">
                                <p class="font-label-lg text-label-lg text-on-surface truncate">{{ $handover->listing?->title ?? 'Listing removed' }}</p>
                                <p class="font-label-sm text-label-sm text-on-surface-variant truncate">
                                    {{ $handover->donor?->name ?? '—' }} → {{ $handover->recipient?->name ?? '—' }}
                                </p>
                            </div>
                            <span class="shrink-0 px-2 py-0.5 rounded-full font-label-sm text-label-sm
                                {{ $handover->status === 'verified' ? 'bg-primary-fixed text-on-primary-fixed' : 'bg-secondary-fixed text-on-secondary-fixed' }}">
                                {{ ucfirst($handover->status) }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
