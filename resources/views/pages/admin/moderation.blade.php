@extends('layouts.admin')

@section('title', 'Moderation Queue · Hiba')

{{--
    v2 screen 35 — "মডারেশন কিউ ও অপব্যবহার রিপোর্ট" merged into one console,
    drawn in our v1 tokens (hybrid decision, 2 Dec 2026).

    Why one page: v1 had /admin/listings-queue and /admin/abuse-reports as two
    separate screens with single-item buttons only. v2 puts both queues behind
    tabs and adds checkbox selection + bulk approve / bulk reject with a
    mandatory reason. Those two older pages are untouched and still linked.

    Everything on this screen is real: the counts come from the tables, the
    "risk" column is derived from open abuse reports, and the bulk form posts to
    admin.moderation.bulk which validates and writes the same statuses the
    single-item buttons use.
--}}

@section('content')

@php
    $tabLabels = [
        'listings' => ['Listings queue', 'লিস্টিং কিউ', $counts['listings'], 'inventory_2'],
        'reports' => ['Abuse reports', 'অপব্যবহার রিপোর্ট', $counts['reports'], 'gavel'],
    ];
    $chip = 'shrink-0 inline-flex items-center gap-1.5 px-space-md py-2 rounded-full font-label-md text-label-md transition-colors';
    $riskTone = fn ($n) => $n >= 2
        ? 'bg-error-container text-on-error-container'
        : ($n === 1 ? 'bg-secondary-container/40 text-on-secondary-container' : 'bg-surface-container text-on-surface-variant');
@endphp

<div class="w-full px-space-xl py-space-xl">
    <div class="flex flex-col w-full">

        {{-- header --}}
        <div class="flex flex-col xl:flex-row xl:items-end justify-between gap-space-md mb-space-lg">
            <div>
                <div class="flex items-center gap-2 text-on-surface-variant font-label-sm text-label-sm mb-1.5">
                    <span>Moderation &amp; Safety</span>
                    <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                    <span class="text-primary font-semibold">Moderation Queue</span>
                </div>
                <div class="flex flex-wrap items-baseline gap-space-sm">
                    <h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">Moderation queue</h1>
                    <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">মডারেশন কিউ ও অপব্যবহার রিপোর্ট</span>
                </div>
                <p class="font-body-md text-body-md text-on-surface-variant max-w-3xl mt-1">
                    Every item and every report that still needs a steward decision, in one place.
                    Select several rows to move them together — a rejection always needs a written reason.
                </p>
            </div>

            <form method="GET" action="{{ route('admin.moderation') }}" class="flex items-center gap-2 w-full xl:w-auto">
                <input type="hidden" name="tab" value="{{ $tab }}"/>
                <input type="hidden" name="risk" value="{{ $risk }}"/>
                <div class="relative flex-1 xl:flex-none min-w-0">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[18px]">search</span>
                    <input name="q" value="{{ $q }}" placeholder="Title, giver, report ref…"
                           class="h-11 pl-10 pr-4 w-full xl:w-64 bg-surface-container-lowest rounded-lg font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/20"/>
                </div>
                <button type="submit" class="shrink-0 h-11 px-space-md rounded-lg bg-surface-container text-on-surface font-label-lg text-label-lg">Search</button>
            </form>
        </div>

        {{-- flash + errors --}}
        @if(session('status'))
            <div class="mb-space-md flex items-start gap-2 p-space-md rounded-xl bg-primary-fixed/40 text-on-surface" role="status">
                <span class="material-symbols-outlined text-primary text-[20px]">check_circle</span>
                <p class="font-body-sm text-body-sm">{{ session('status') }}</p>
            </div>
        @endif
        @if($errors->any())
            <div class="mb-space-md flex items-start gap-2 p-space-md rounded-xl bg-error-container text-on-error-container" role="alert">
                <span class="material-symbols-outlined text-[20px]">error</span>
                <p class="font-body-sm text-body-sm">{{ $errors->first() }}</p>
            </div>
        @endif

        {{-- tabs + risk filter --}}
        <div class="flex flex-wrap items-center gap-space-sm mb-space-lg">
            @foreach($tabLabels as $key => [$label, $bn, $count, $icon])
                <a href="{{ route('admin.moderation', ['tab' => $key, 'q' => $q ?: null, 'risk' => $risk]) }}"
                   @if($tab === $key) aria-current="page" @endif
                   class="{{ $chip }} {{ $tab === $key ? 'bg-primary text-on-primary' : 'bg-surface-container-lowest text-on-surface-variant hover:bg-surface-container' }}">
                    <span class="material-symbols-outlined text-[18px]">{{ $icon }}</span>
                    {{ $label }}
                    <span class="px-1.5 rounded-full text-label-sm {{ $tab === $key ? 'bg-on-primary/20' : 'bg-surface-container' }}">{{ $count }}</span>
                </a>
            @endforeach

            <span class="hidden md:block w-px h-6 bg-outline-variant/60 mx-1"></span>

            @foreach(['all' => 'Everything', 'flagged' => 'Needs attention only'] as $key => $label)
                <a href="{{ route('admin.moderation', ['tab' => $tab, 'q' => $q ?: null, 'risk' => $key]) }}"
                   class="{{ $chip }} {{ $risk === $key ? 'bg-secondary-container text-on-secondary-container' : 'bg-surface-container-lowest text-on-surface-variant hover:bg-surface-container' }}">
                    {{ $label }}
                </a>
            @endforeach

            <div class="ml-auto flex items-center gap-2 font-label-sm text-label-sm text-on-surface-variant">
                <span class="material-symbols-outlined text-[16px]">link</span>
                <a class="hover:text-primary" href="{{ route('admin.listings') }}">Listings page</a>
                <span>·</span>
                <a class="hover:text-primary" href="{{ route('admin.abuse') }}">Reports page</a>
            </div>
        </div>

        {{-- ============================ LISTINGS TAB ============================ --}}
        @if($tab === 'listings')
            <form method="POST" action="{{ route('admin.moderation.bulk') }}" id="bulk-form">
                @csrf
                <div class="rounded-2xl bg-surface-container-lowest shadow-sm overflow-hidden">
                    <div class="flex flex-wrap items-center gap-space-sm px-space-md py-space-sm border-b border-outline-variant/50 bg-surface-container-low/40">
                        <label class="inline-flex items-center gap-2 font-label-md text-label-md text-on-surface cursor-pointer">
                            <input type="checkbox" id="select-all" class="w-4 h-4 rounded accent-[color:var(--color-primary)]"/>
                            Select all on this page
                        </label>
                        <span class="font-label-sm text-label-sm text-on-surface-variant" id="sel-count">0 selected</span>

                        <div class="ml-auto flex flex-wrap items-center gap-2">
                            <input name="reason" placeholder="Reason (mandatory to reject)"
                                   class="h-9 px-3 w-full sm:w-56 bg-surface-container-lowest rounded-lg font-body-sm text-body-sm border border-outline-variant/60 focus:outline-none focus:ring-2 focus:ring-primary/20"/>
                            <button type="submit" name="action" value="approve"
                                    class="h-9 px-space-md rounded-lg bg-primary text-on-primary font-label-md text-label-md inline-flex items-center gap-1.5">
                                <span class="material-symbols-outlined text-[16px]">task_alt</span> Approve selected
                            </button>
                            <button type="submit" name="action" value="reject"
                                    class="h-9 px-space-md rounded-lg bg-error-container text-on-error-container font-label-md text-label-md inline-flex items-center gap-1.5">
                                <span class="material-symbols-outlined text-[16px]">block</span> Reject selected
                            </button>
                        </div>
                    </div>

                    <div class="overflow-x-auto"><table class="w-full text-left min-w-[42rem]">
                        <thead class="bg-surface-container-low/60">
                            <tr class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">
                                <th class="w-10 px-space-md py-3"><span class="sr-only">Select</span></th>
                                <th class="px-space-md py-3">Gift</th>
                                <th class="hidden md:table-cell px-space-md py-3">Giver</th>
                                <th class="hidden lg:table-cell px-space-md py-3">Submitted</th>
                                <th class="px-space-md py-3">Risk</th>
                                <th class="px-space-md py-3">Status</th>
                                <th class="px-space-md py-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant/40">
                            @forelse($listings as $listing)
                                <tr class="hover:bg-surface-container-low/40">
                                    <td class="px-space-md py-3">
                                        <input type="checkbox" name="ids[]" value="{{ $listing->id }}"
                                               class="row-check w-4 h-4 rounded accent-[color:var(--color-primary)]"
                                               aria-label="Select {{ $listing->title }}"/>
                                    </td>
                                    <td class="px-space-md py-3">
                                        <div class="flex items-center gap-3 min-w-0">
                                            @php
                                                // photo_paths is stored as a JSON array of paths that
                                                // already start with "/images/…", so it is used as-is.
                                                $photo = $listing->photo_paths[0] ?? null;
                                                $photo = $photo ? (str_starts_with($photo, '/') ? $photo : '/images/'.$photo) : null;
                                            @endphp
                                            @if($photo)
                                                <img src="{{ $photo }}" alt=""
                                                     class="w-10 h-10 rounded-lg object-cover shrink-0"/>
                                            @else
                                                <span class="w-10 h-10 rounded-lg bg-surface-container flex items-center justify-center shrink-0">
                                                    <span class="material-symbols-outlined text-[18px] text-on-surface-variant">image</span>
                                                </span>
                                            @endif
                                            <div class="min-w-0">
                                                <p class="font-label-lg text-label-lg text-on-surface truncate max-w-[24rem]">{{ $listing->title }}</p>
                                                <p class="font-label-sm text-label-sm text-on-surface-variant">
                                                    #LST-{{ str_pad($listing->id, 4, '0', STR_PAD_LEFT) }} · {{ $listing->category }}
                                                    @if($listing->safeHub) · {{ $listing->safeHub->name_en }} @endif
                                                </p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="hidden md:table-cell px-space-md py-3">
                                        <p class="font-label-md text-label-md text-on-surface">{{ $listing->giver?->name ?? 'Unknown' }}</p>
                                        <p class="font-label-sm text-label-sm text-on-surface-variant">{{ $listing->giver?->area ?? '—' }}</p>
                                    </td>
                                    <td class="hidden lg:table-cell px-space-md py-3 font-label-md text-label-md text-on-surface-variant whitespace-nowrap">
                                        {{ $listing->created_at?->diffForHumans(short: true) }}
                                    </td>
                                    <td class="px-space-md py-3">
                                        @if($listing->open_reports_count > 0)
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full font-label-sm text-label-sm {{ $riskTone($listing->open_reports_count) }}">
                                                <span class="material-symbols-outlined text-[13px]">flag</span>
                                                {{ $listing->open_reports_count }} open
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full font-label-sm text-label-sm bg-surface-container text-on-surface-variant">
                                                clear
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-space-md py-3">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full font-label-sm text-label-sm
                                            {{ $listing->claim_status === 'available' ? 'bg-primary-fixed text-on-primary-fixed' : 'bg-surface-container text-on-surface-variant' }}">
                                            {{ ucfirst(str_replace('_', ' ', $listing->claim_status)) }}
                                        </span>
                                    </td>
                                    <td class="px-space-md py-3 text-right whitespace-nowrap">
                                        <a href="{{ route('listings.show', $listing) }}" target="_blank" rel="noopener"
                                           class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-surface-container text-on-surface font-label-sm text-label-sm">
                                            <span class="material-symbols-outlined text-[15px]">open_in_new</span> Preview
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-space-md py-16 text-center">
                                        <span class="material-symbols-outlined text-[40px] text-outline">inbox</span>
                                        <p class="font-title-md text-title-md text-on-surface mt-2">The queue is clear</p>
                                        <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">এই ফিল্টারে কোনো লিস্টিং নেই।</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table></div>
                </div>
            </form>

            <div class="mt-space-md">{{ $listings->links() }}</div>
        @endif

        {{-- ============================ REPORTS TAB ============================ --}}
        @if($tab === 'reports')
            <form method="POST" action="{{ route('admin.moderation.bulk') }}" id="bulk-form">
                @csrf
                <div class="rounded-2xl bg-surface-container-lowest shadow-sm overflow-hidden">
                    <div class="flex flex-wrap items-center gap-space-sm px-space-md py-space-sm border-b border-outline-variant/50 bg-surface-container-low/40">
                        <label class="inline-flex items-center gap-2 font-label-md text-label-md text-on-surface cursor-pointer">
                            <input type="checkbox" id="select-all" class="w-4 h-4 rounded accent-[color:var(--color-primary)]"/>
                            Select all on this page
                        </label>
                        <span class="font-label-sm text-label-sm text-on-surface-variant" id="sel-count">0 selected</span>

                        <div class="ml-auto flex flex-wrap items-center gap-2">
                            <input name="reason" placeholder="Decision note (mandatory)"
                                   class="h-9 px-3 w-full sm:w-56 bg-surface-container-lowest rounded-lg font-body-sm text-body-sm border border-outline-variant/60 focus:outline-none focus:ring-2 focus:ring-primary/20"/>
                            <button type="submit" name="action" value="resolve"
                                    class="h-9 px-space-md rounded-lg bg-primary text-on-primary font-label-md text-label-md inline-flex items-center gap-1.5">
                                <span class="material-symbols-outlined text-[16px]">task_alt</span> Resolve selected
                            </button>
                            <button type="submit" name="action" value="dismiss"
                                    class="h-9 px-space-md rounded-lg bg-surface-container text-on-surface font-label-md text-label-md inline-flex items-center gap-1.5">
                                <span class="material-symbols-outlined text-[16px]">do_not_disturb_on</span> Dismiss selected
                            </button>
                        </div>
                    </div>

                    <div class="overflow-x-auto"><table class="w-full text-left min-w-[42rem]">
                        <thead class="bg-surface-container-low/60">
                            <tr class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">
                                <th class="w-10 px-space-md py-3"><span class="sr-only">Select</span></th>
                                <th class="px-space-md py-3">Report</th>
                                <th class="hidden md:table-cell px-space-md py-3">Reporter</th>
                                <th class="px-space-md py-3">Target</th>
                                <th class="px-space-md py-3">Reason</th>
                                <th class="hidden lg:table-cell px-space-md py-3">Severity</th>
                                <th class="px-space-md py-3">Status</th>
                                <th class="px-space-md py-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant/40">
                            @forelse($reports as $report)
                                <tr class="hover:bg-surface-container-low/40">
                                    <td class="px-space-md py-3">
                                        <input type="checkbox" name="ids[]" value="{{ $report->id }}"
                                               class="row-check w-4 h-4 rounded accent-[color:var(--color-primary)]"
                                               aria-label="Select report {{ $report->reference }}"/>
                                    </td>
                                    <td class="px-space-md py-3">
                                        <p class="font-label-lg text-label-lg text-on-surface font-mono">{{ $report->reference }}</p>
                                        <p class="font-label-sm text-label-sm text-on-surface-variant">{{ $report->created_at?->diffForHumans(short: true) }}</p>
                                    </td>
                                    <td class="hidden md:table-cell px-space-md py-3 font-label-md text-label-md text-on-surface">
                                        {{ $report->reporter?->name ?? 'Anonymous' }}
                                    </td>
                                    <td class="px-space-md py-3">
                                        <p class="font-label-md text-label-md text-on-surface truncate max-w-[16rem]">
                                            {{ $report->listing?->title ?? $report->reportedUser?->name ?? '—' }}
                                        </p>
                                        <p class="font-label-sm text-label-sm text-on-surface-variant">
                                            {{ $report->listing ? 'Listing' : ($report->reportedUser ? 'Member' : 'General') }}
                                        </p>
                                    </td>
                                    <td class="px-space-md py-3 font-body-sm text-body-sm text-on-surface-variant max-w-[18rem]">
                                        <span class="line-clamp-2">{{ $report->reason }}</span>
                                    </td>
                                    <td class="hidden lg:table-cell px-space-md py-3">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full font-label-sm text-label-sm
                                            {{ $report->severity === 'high' ? 'bg-error-container text-on-error-container' : ($report->severity === 'medium' ? 'bg-secondary-container/40 text-on-secondary-container' : 'bg-surface-container text-on-surface-variant') }}">
                                            {{ ucfirst($report->severity) }}
                                        </span>
                                    </td>
                                    <td class="px-space-md py-3">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full font-label-sm text-label-sm
                                            {{ in_array($report->status, ['open', 'reviewing']) ? 'bg-secondary-container/40 text-on-secondary-container' : 'bg-surface-container text-on-surface-variant' }}">
                                            {{ ucfirst($report->status) }}
                                        </span>
                                    </td>
                                    <td class="px-space-md py-3 text-right whitespace-nowrap">
                                        <a href="{{ route('admin.abuse', ['status' => 'all', 'q' => $report->reference]) }}"
                                           class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-surface-container text-on-surface font-label-sm text-label-sm">
                                            <span class="material-symbols-outlined text-[15px]">open_in_new</span> Open
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-space-md py-16 text-center">
                                        <span class="material-symbols-outlined text-[40px] text-outline">verified_user</span>
                                        <p class="font-title-md text-title-md text-on-surface mt-2">No reports in this view</p>
                                        <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">এই ফিল্টারে কোনো রিপোর্ট নেই।</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table></div>
                </div>
            </form>

            <div class="mt-space-md">{{ $reports->links() }}</div>
        @endif
    </div>
</div>

@push('scripts')
<script>
    (function () {
        const form = document.getElementById('bulk-form');
        if (!form) return;
        const all = document.getElementById('select-all');
        const boxes = () => Array.from(form.querySelectorAll('.row-check'));
        const counter = document.getElementById('sel-count');

        const sync = () => {
            const checked = boxes().filter(b => b.checked).length;
            counter.textContent = checked + ' selected';
            if (all) all.checked = checked > 0 && checked === boxes().length;
        };

        if (all) all.addEventListener('change', () => {
            boxes().forEach(b => { b.checked = all.checked; });
            sync();
        });
        boxes().forEach(b => b.addEventListener('change', sync));
        form.addEventListener('submit', (e) => {
            if (!boxes().some(b => b.checked)) {
                e.preventDefault();
                counter.textContent = 'Select at least one row first';
                counter.classList.add('text-error');
            }
        });
        sync();
    })();
</script>
@endpush
@endsection
