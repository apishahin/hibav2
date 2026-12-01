@extends('layouts.admin')

@section('title', 'Analytics · Hiba')

@section('content')
<div class="w-full">

    <x-admin.page-header
        :trail="['Overview', 'Analytics']"
        title="Impact Analytics"
        bn="প্রভাব বিশ্লেষণ"
        description="Live aggregates computed from real records — no synthetic numbers. Bars are scaled against the largest value in each group.">
    </x-admin.page-header>

    <div class="grid grid-cols-2 xl:grid-cols-4 gap-space-md mb-space-xl">
        @foreach([
            ['Karma awarded', number_format($karma), 'favorite', 'points across all members'],
            ['Waste diverted', number_format($waste, 1).' kg', 'recycling', 'from completed gifts'],
            ['Item requests', number_format($requests), 'pan_tool_alt', 'raised by recipients'],
            ['Verified handovers', number_format($verifiedHandovers), 'verified_user', 'OTP confirmed'],
        ] as [$label, $value, $icon, $hint])
            <div class="rounded-xl bg-surface-container-lowest p-space-md shadow-sm">
                <span class="material-symbols-outlined text-primary text-[22px] mb-1 block">{{ $icon }}</span>
                <div class="font-headline-md text-headline-md text-on-surface font-bold">{{ $value }}</div>
                <div class="font-label-sm text-label-sm text-on-surface-variant">{{ $label }}</div>
                <div class="font-bilingual-hint text-bilingual-hint text-outline mt-0.5">{{ $hint }}</div>
            </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-2 gap-space-xl items-start">

        {{-- Listings by status --}}
        <div class="rounded-xl bg-surface-container-lowest p-space-lg shadow-sm">
            <h2 class="font-title-md text-title-md text-on-surface mb-1">Listings by Status</h2>
            <p class="font-body-sm text-body-sm text-on-surface-variant mb-space-md">Where every item currently sits in the giving lifecycle.</p>

            @php $maxStatus = max(1, $byStatus->max() ?? 1); @endphp
            @foreach($byStatus as $status => $total)
                <div class="mb-space-sm last:mb-0">
                    <div class="flex items-center justify-between font-label-sm text-label-sm mb-1">
                        <span class="text-on-surface">{{ ucfirst($status) }}</span>
                        <span class="text-on-surface-variant">{{ number_format($total) }}</span>
                    </div>
                    <div class="h-2.5 rounded-full bg-surface-container overflow-hidden">
                        <div class="h-full rounded-full bg-primary" style="width: {{ round($total / $maxStatus * 100) }}%"></div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Listings by category --}}
        <div class="rounded-xl bg-surface-container-lowest p-space-lg shadow-sm">
            <h2 class="font-title-md text-title-md text-on-surface mb-1">Top Categories</h2>
            <p class="font-body-sm text-body-sm text-on-surface-variant mb-space-md">What the community gives most often.</p>

            @php $maxCat = max(1, $byCategory->max() ?? 1); @endphp
            @foreach($byCategory as $category => $total)
                <div class="mb-space-sm last:mb-0">
                    <div class="flex items-center justify-between font-label-sm text-label-sm mb-1">
                        <span class="text-on-surface">{{ ucfirst($category) }}</span>
                        <span class="text-on-surface-variant">{{ number_format($total) }}</span>
                    </div>
                    <div class="h-2.5 rounded-full bg-surface-container overflow-hidden">
                        <div class="h-full rounded-full bg-secondary" style="width: {{ round($total / $maxCat * 100) }}%"></div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Handover trend --}}
        <div class="xl:col-span-2 rounded-xl bg-surface-container-lowest p-space-lg shadow-sm">
            <h2 class="font-title-md text-title-md text-on-surface mb-1">Handovers Over Time</h2>
            <p class="font-body-sm text-body-sm text-on-surface-variant mb-space-lg">Verified and scheduled handovers per month.</p>

            @php $maxTrend = max(1, $handoverTrend->max() ?? 1); @endphp
            <div class="flex items-end gap-2 h-40 overflow-x-auto">
                @foreach($handoverTrend as $bucket => $total)
                    <div class="flex-1 min-w-[32px] flex flex-col items-center justify-end h-full gap-1">
                        <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">{{ $total }}</span>
                        <div class="w-full rounded-t-md bg-primary/80" style="height: {{ max(6, round($total / $maxTrend * 100)) }}%"></div>
                        <span class="font-bilingual-hint text-bilingual-hint text-outline whitespace-nowrap">{{ $bucket }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
