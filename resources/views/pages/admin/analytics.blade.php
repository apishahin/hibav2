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

    {{-- v2 screen 34 — range switcher. Everything below it is a *window*;
         the v1 all-time cards above stay exactly as they were. --}}
    <div class="rounded-xl bg-surface-container-lowest p-space-md shadow-sm mb-space-lg">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-space-sm">
            <div class="min-w-0">
                <h2 class="font-title-sm text-title-sm text-on-surface font-bold">Window · সময়সীমা</h2>
                <p class="font-label-sm text-label-sm text-on-surface-variant">
                    {{ $range === 'custom' ? 'Custom window' : $rangeLabel }}
                    · {{ $window['from']->format('j M Y') }} → {{ $window['to']->format('j M Y') }}
                    · {{ $window['activeDays'] }} day(s) with activity
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-1.5">
                @foreach(['7' => '7 days', '30' => '30 days', '90' => '90 days'] as $key => $label)
                    <a href="{{ route('admin.analytics', ['range' => $key]) }}"
                       class="px-3 py-1.5 rounded-full font-label-sm text-label-sm transition-colors
                              {{ $range === $key ? 'bg-primary text-on-primary' : 'bg-surface-container text-on-surface-variant hover:bg-surface-container-high' }}">
                        {{ $label }}
                    </a>
                @endforeach

                <form method="GET" action="{{ route('admin.analytics') }}" class="flex flex-wrap items-center gap-1.5">
                    <input type="hidden" name="range" value="custom"/>
                    <input type="date" name="from" value="{{ $window['from']->format('Y-m-d') }}"
                           class="h-9 px-2 rounded-lg bg-surface-container-low font-label-sm text-label-sm focus:outline-none focus:ring-2 focus:ring-primary/20"/>
                    <span class="font-label-sm text-label-sm text-on-surface-variant">→</span>
                    <input type="date" name="to" value="{{ $window['to']->format('Y-m-d') }}"
                           class="h-9 px-2 rounded-lg bg-surface-container-low font-label-sm text-label-sm focus:outline-none focus:ring-2 focus:ring-primary/20"/>
                    <button class="h-9 px-3 rounded-lg bg-surface-container text-on-surface-variant font-label-sm text-label-sm hover:bg-surface-container-high">Apply</button>
                </form>

                <a href="{{ route('admin.analytics.export', array_filter(['range' => $range, 'from' => $range === 'custom' ? $window['from']->format('Y-m-d') : null, 'to' => $range === 'custom' ? $window['to']->format('Y-m-d') : null])) }}"
                   class="inline-flex items-center gap-1 h-9 px-3 rounded-lg bg-primary text-on-primary font-label-sm text-label-sm">
                    <span class="material-symbols-outlined text-[16px]">download</span> Export CSV
                </a>
            </div>
        </div>
    </div>

    @if($window['isEmpty'])
        <div class="rounded-xl bg-surface-container-low p-space-lg mb-space-lg flex items-start gap-space-sm">
            <span class="material-symbols-outlined text-primary text-[24px]">info</span>
            <div class="min-w-0">
                <p class="font-title-sm text-title-sm text-on-surface font-bold">No activity in this window</p>
                <p class="font-body-sm text-body-sm text-on-surface-variant">
                    Nothing was registered, posted or handed over between {{ $window['from']->format('j M Y') }} and {{ $window['to']->format('j M Y') }}.
                    No chart is drawn — a flat line would look like real quiet rather than missing history.
                </p>
                <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant mt-1">
                    এই সময়সীমায় কোনো কার্যক্রম নেই — অনুমাননির্ভর চার্ট তৈরি করা হয়নি।
                </p>
            </div>
        </div>
    @else
        <div class="grid grid-cols-2 xl:grid-cols-4 gap-space-md mb-space-lg">
            @foreach([
                ['New registrations', number_format($window['registrations']), 'person_add', 'accounts created'],
                ['Handovers', number_format($window['handovers']), 'handshake', number_format($window['verifiedHandovers']).' verified'],
                ['Listings posted', number_format($window['listings']), 'inventory_2', 'items offered'],
                ['Abuse reports', number_format($window['reports']), 'report', number_format($window['requests']).' requests raised'],
            ] as [$label, $value, $icon, $hint])
                <div class="rounded-xl bg-surface-container-lowest p-space-md shadow-sm">
                    <span class="material-symbols-outlined text-primary text-[20px] mb-1 block">{{ $icon }}</span>
                    <div class="font-headline-sm text-headline-sm text-on-surface font-bold">{{ $value }}</div>
                    <div class="font-label-sm text-label-sm text-on-surface-variant">{{ $label }}</div>
                    <div class="font-bilingual-hint text-bilingual-hint text-outline mt-0.5">{{ $hint }}</div>
                </div>
            @endforeach
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-2 gap-space-xl items-start mb-space-xl">
            {{-- Registrations vs handovers, per bucket --}}
            <div class="xl:col-span-2 rounded-xl bg-surface-container-lowest p-space-lg shadow-sm">
                <div class="flex items-start justify-between gap-2 mb-space-md">
                    <div class="min-w-0">
                        <h2 class="font-title-md text-title-md text-on-surface mb-1">Registrations vs handovers</h2>
                        <p class="font-body-sm text-body-sm text-on-surface-variant">
                            {{ $window['bucketDays'] === 1 ? 'Daily' : 'Weekly' }} buckets inside the window.
                            Bars are scaled against the tallest bar in either series.
                        </p>
                    </div>
                    <div class="flex items-center gap-3 shrink-0">
                        <span class="inline-flex items-center gap-1 font-label-sm text-label-sm text-on-surface-variant">
                            <span class="w-2.5 h-2.5 rounded-sm bg-primary"></span> Registrations
                        </span>
                        <span class="inline-flex items-center gap-1 font-label-sm text-label-sm text-on-surface-variant">
                            <span class="w-2.5 h-2.5 rounded-sm bg-secondary"></span> Handovers
                        </span>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <div class="flex items-end gap-1.5 h-40 min-w-[30rem]">
                        @foreach($window['trend'] as $label => $row)
                            <div class="flex-1 min-w-[36px] flex flex-col items-center justify-end h-full gap-1">
                                <div class="w-full flex items-end justify-center gap-0.5 h-full">
                                    <div class="w-1/2 max-w-[18px] rounded-t-md bg-primary"
                                         style="height: {{ $row['registrations'] === 0 ? 0 : max(6, round($row['registrations'] / $window['trendMax'] * 100)) }}%"
                                         title="{{ $row['registrations'] }} registrations"></div>
                                    <div class="w-1/2 max-w-[18px] rounded-t-md bg-secondary"
                                         style="height: {{ $row['handovers'] === 0 ? 0 : max(6, round($row['handovers'] / $window['trendMax'] * 100)) }}%"
                                         title="{{ $row['handovers'] }} handovers"></div>
                                </div>
                                <span class="font-bilingual-hint text-bilingual-hint text-outline whitespace-nowrap" title="{{ $label }}">{{ $row['short'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Categories inside the window --}}
            <div class="rounded-xl bg-surface-container-lowest p-space-lg shadow-sm">
                <h2 class="font-title-md text-title-md text-on-surface mb-1">Listings by category</h2>
                <p class="font-body-sm text-body-sm text-on-surface-variant mb-space-md">Only items posted inside this window.</p>

                @forelse($window['byCategory'] as $category => $total)
                    <div class="mb-space-sm last:mb-0">
                        <div class="flex items-center justify-between font-label-sm text-label-sm mb-1">
                            <span class="text-on-surface">{{ $category ? ucfirst(str_replace('_', ' ', $category)) : 'Uncategorised' }}</span>
                            <span class="text-on-surface-variant">{{ number_format($total) }}</span>
                        </div>
                        <div class="h-2 rounded-full bg-surface-container overflow-hidden">
                            <div class="h-full rounded-full bg-primary" style="width: {{ round($total / max(1, $window['byCategory']->max()) * 100) }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="font-body-sm text-body-sm text-on-surface-variant">No listings posted in this window.</p>
                @endforelse
            </div>

            {{-- Areas inside the window --}}
            <div class="rounded-xl bg-surface-container-lowest p-space-lg shadow-sm">
                <h2 class="font-title-md text-title-md text-on-surface mb-1">Top areas</h2>
                <p class="font-body-sm text-body-sm text-on-surface-variant mb-space-md">Where the items posted in this window came from.</p>

                @forelse($window['byArea'] as $area => $total)
                    <div class="mb-space-sm last:mb-0">
                        <div class="flex items-center justify-between font-label-sm text-label-sm mb-1">
                            <span class="text-on-surface">{{ $area ?: 'Area not set' }}</span>
                            <span class="text-on-surface-variant">{{ number_format($total) }}</span>
                        </div>
                        <div class="h-2 rounded-full bg-surface-container overflow-hidden">
                            <div class="h-full rounded-full bg-secondary" style="width: {{ round($total / max(1, $window['byArea']->max()) * 100) }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="font-body-sm text-body-sm text-on-surface-variant">No listings posted in this window.</p>
                @endforelse
            </div>
        </div>
    @endif

    <h2 class="font-title-md text-title-md text-on-surface mb-1">All time</h2>
    <p class="font-body-sm text-body-sm text-on-surface-variant mb-space-md">Everything below ignores the range above — it is the lifetime view the page has always shown.</p>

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
                        <span class="text-on-surface">{{ $category ? ucfirst(str_replace('_', ' ', $category)) : 'Uncategorised' }}</span>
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
