@extends('layouts.admin')

@section('title', 'Abuse Reports · Hiba')

@section('content')

{{-- Phone layout — steward_abuse_reports_resolve_sheet_phone_layout_admin_abuse_reports --}}
@include('pages.admin.partials.abuse-mobile')

<div class="hidden lg:block w-full">

    <x-admin.page-header
        :trail="['Moderation & Safety', 'Abuse Reports']"
        title="Abuse Reports"
        bn="অপব্যবহার রিপোর্ট"
        description="Community-submitted reports ranked by severity. Resolving a report records the steward, the note, and the timestamp for the audit trail.">
        <x-slot:actions>
            <span class="inline-flex items-center gap-2 px-space-md py-2.5 rounded-lg bg-error-container text-on-error-container font-label-lg text-label-lg">
                <span class="material-symbols-outlined text-[18px]">priority_high</span>
                {{ $counts['open'] }} open
            </span>
        </x-slot:actions>
    </x-admin.page-header>

    <div class="flex items-center gap-space-sm mb-space-lg overflow-x-auto pb-1">
        @foreach(['open' => 'Open', 'reviewing' => 'Reviewing', 'resolved' => 'Resolved', 'dismissed' => 'Dismissed', 'all' => 'All'] as $key => $label)
            <a href="{{ route('admin.abuse', ['status' => $key]) }}"
               class="shrink-0 inline-flex items-center gap-2 px-space-md py-2 rounded-full font-label-lg text-label-lg transition-colors
                      {{ $status === $key ? 'bg-primary text-on-primary' : 'bg-surface-container-lowest text-on-surface-variant hover:bg-surface-container' }}">
                {{ $label }}
                @if(isset($counts[$key]))
                    <span class="px-1.5 rounded-full text-label-sm {{ $status === $key ? 'bg-on-primary/20' : 'bg-surface-container' }}">{{ $counts[$key] }}</span>
                @endif
            </a>
        @endforeach
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-2 gap-space-md">
        @forelse($reports as $report)
            <div class="rounded-xl bg-surface-container-lowest p-space-lg shadow-sm">
                <div class="flex items-start justify-between gap-space-sm mb-2">
                    <div class="min-w-0">
                        <div class="flex items-center gap-space-sm flex-wrap mb-1">
                            <span class="font-title-sm text-title-sm text-on-surface">{{ $report->reference }}</span>
                            <span class="px-2 py-0.5 rounded-full font-label-sm text-label-sm {{ $report->severityTone() }}">
                                {{ ucfirst($report->severity) }} severity
                            </span>
                            <span class="px-2 py-0.5 rounded-full bg-surface-container font-label-sm text-label-sm text-on-surface-variant">
                                {{ ucfirst($report->status) }}
                            </span>
                        </div>
                        <p class="font-label-lg text-label-lg text-on-surface">{{ $report->reasonLabel() }}</p>
                    </div>
                    <span class="material-symbols-outlined text-outline shrink-0">gavel</span>
                </div>

                @if($report->detail)
                    <p class="font-body-sm text-body-sm text-on-surface-variant mb-space-sm">{{ $report->detail }}</p>
                @endif

                <div class="flex flex-wrap items-center gap-x-space-md gap-y-1 mb-space-sm font-label-sm text-label-sm text-on-surface-variant">
                    <span class="inline-flex items-center gap-1">
                        <span class="material-symbols-outlined text-[14px]">person</span>
                        {{ $report->reporter?->name ?? 'Anonymous' }}
                    </span>
                    @if($report->listing)
                        <span class="inline-flex items-center gap-1 min-w-0">
                            <span class="material-symbols-outlined text-[14px]">inventory_2</span>
                            <span class="truncate max-w-[12rem]">{{ $report->listing->title }}</span>
                        </span>
                    @endif
                    <span class="inline-flex items-center gap-1">
                        <span class="material-symbols-outlined text-[14px]">schedule</span>
                        {{ $report->created_at->diffForHumans() }}
                    </span>
                </div>

                @if($report->resolution_note)
                    <div class="rounded-lg bg-surface-container-low px-space-sm py-2 mb-space-sm">
                        <p class="font-label-sm text-label-sm text-on-surface-variant">
                            <span class="font-semibold text-on-surface">{{ $report->handled_by }}</span> — {{ $report->resolution_note }}
                        </p>
                    </div>
                @endif

                @if(in_array($report->status, ['open', 'reviewing'], true))
                    <form method="POST" action="{{ route('admin.abuse.resolve', $report) }}" class="flex flex-col sm:flex-row gap-space-sm">
                        @csrf
                        <input name="resolution_note" placeholder="Resolution note (optional)" maxlength="255"
                               class="flex-1 min-w-0 h-10 px-3 bg-surface-container-low rounded-lg font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/20"/>
                        <div class="flex items-center gap-1.5 shrink-0">
                            <button name="status" value="reviewing" class="px-2.5 py-2 rounded-lg bg-surface-container text-on-surface-variant font-label-sm text-label-sm hover:bg-surface-container-high transition-colors">Review</button>
                            <button name="status" value="resolved" class="px-2.5 py-2 rounded-lg bg-primary text-on-primary font-label-sm text-label-sm hover:bg-primary-container transition-colors">Resolve</button>
                            <button name="status" value="dismissed" class="px-2.5 py-2 rounded-lg bg-surface-container text-on-surface-variant font-label-sm text-label-sm hover:bg-surface-container-high transition-colors">Dismiss</button>
                        </div>
                    </form>
                @endif
            </div>
        @empty
            <div class="xl:col-span-2 rounded-xl bg-surface-container-lowest p-space-xl text-center shadow-sm">
                <span class="material-symbols-outlined text-primary text-[32px]">verified</span>
                <p class="font-body-md text-body-md text-on-surface-variant mt-2">No reports in this state.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-space-lg">{{ $reports->links() }}</div>
</div>
@endsection
