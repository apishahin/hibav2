{{--
    PHONE — Abuse reports, resolve sheet —
    steward_abuse_reports_resolve_sheet_phone_layout_admin_abuse_reports.

    Below lg this replaces the two-column card grid with the phone design: a
    title row (অভিযোগ পর্যালোচনা + open count), search, status chips, then one
    card per report with severity line, hub, reference, the reporter's note and
    a Resolve action that opens the bottom sheet. The sheet is the design's
    "সিদ্ধান্ত নিশ্চিতকরণ" panel: member identity, severity, four outcomes and a
    steward audit note.

    Desktop (lg and up) still renders the card grid further down this file.
--}}
@php
    $severityTone = [
        'high' => 'bg-error-container text-on-error-container',
        'medium' => 'bg-secondary-fixed text-on-secondary-fixed',
        'low' => 'bg-surface-container text-on-surface-variant',
    ];
    $outcomes = [
        ['resolved', 'No breach', 'False alarm or misunderstanding. No record placed on profile.'],
        ['resolved', 'Warning sent', 'Civic warning logged on member profile (internal strike 1).'],
        ['resolved', 'Listing removed', 'Recommended — item delisted from the feed & pending handovers blocked.'],
        ['resolved', 'Member suspended', 'Lock account and freeze 6-digit handover passes.'],
    ];
@endphp

<div class="lg:hidden flex flex-col gap-space-md">

    {{-- Title row --}}
    <div class="flex items-start justify-between gap-2">
        <div class="min-w-0">
            <h1 class="font-headline-sm text-headline-sm text-on-surface font-bold truncate">Abuse reports</h1>
            <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant truncate">অভিযোগ পর্যালোচনা</p>
        </div>
        <span class="shrink-0 inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-error-container text-on-error-container font-label-sm text-label-sm font-semibold">
            <span class="material-symbols-outlined text-[14px]">priority_high</span>
            {{ $counts['open'] }} open
        </span>
    </div>

    {{-- Search --}}
    <form method="GET" action="{{ route('admin.abuse') }}" class="relative">
        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[18px]">search</span>
        <input name="q" value="{{ request('q') }}" placeholder="Search reference, reason…"
               class="w-full h-11 pl-10 pr-4 rounded-xl bg-surface-container-lowest font-body-sm text-body-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-primary/20"/>
    </form>

    {{-- Status chips --}}
    <div class="flex items-center gap-space-xs overflow-x-auto no-scrollbar pb-1">
        @foreach(['all' => ['All', $counts['open'] + ($counts['reviewing'] ?? 0) + ($counts['resolved'] ?? 0)], 'open' => ['Needs action', $counts['open']], 'reviewing' => ['Investigating', $counts['reviewing'] ?? 0], 'resolved' => ['Resolved', $counts['resolved'] ?? 0]] as $key => [$label, $count])
            <a href="{{ route('admin.abuse', ['status' => $key]) }}"
               class="shrink-0 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full font-label-md text-label-md
                      {{ $status === $key ? 'bg-primary text-on-primary' : 'bg-surface-container-lowest text-on-surface-variant' }}">
                {{ $label }}
                <span class="px-1.5 rounded-full text-[11px] {{ $status === $key ? 'bg-on-primary/20' : 'bg-surface-container' }}">{{ $count }}</span>
            </a>
        @endforeach
    </div>

    {{-- Cards --}}
    @forelse($reports as $report)
        <article class="flex flex-col gap-2 p-space-md rounded-2xl bg-surface-container-lowest shadow-sm">
            <div class="flex items-start justify-between gap-2">
                <div class="min-w-0">
                    <p class="font-title-sm text-title-sm text-on-surface font-semibold leading-snug">{{ $report->reasonLabel() }}</p>
                    <p class="font-label-sm text-label-sm {{ $severityTone[$report->severity] ?? $severityTone['low'] }} inline-block px-2 py-0.5 rounded-full mt-1">
                        {{ $report->severityLabel() }}
                    </p>
                </div>
                <span class="shrink-0 px-2 py-0.5 rounded-full bg-surface-container font-label-sm text-label-sm text-on-surface-variant">
                    {{ ucfirst($report->status) }}
                </span>
            </div>

            <div class="flex flex-wrap items-center gap-x-2 gap-y-1 font-label-sm text-label-sm text-on-surface-variant">
                <span class="inline-flex items-center gap-1">
                    <span class="material-symbols-outlined text-[14px]">location_on</span>
                    {{ $report->listing?->safeHub?->name_en ?? $report->listing?->area ?? 'Community feed' }}
                </span>
                <span class="font-mono text-[11px]">{{ $report->reference }}</span>
            </div>

            @if($report->detail)
                <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant line-clamp-3">{{ $report->detail }}</p>
            @endif

            <div class="flex items-center justify-between gap-2 pt-1">
                <span class="inline-flex items-center gap-1 font-label-sm text-label-sm text-on-surface-variant">
                    <span class="material-symbols-outlined text-[14px]">schedule</span>
                    {{ $report->created_at->diffForHumans(short: true) }}
                </span>
                <div class="flex items-center gap-2">
                    @if(in_array($report->status, ['open', 'reviewing'], true))
                        <button type="button"
                                onclick="openResolveSheet({{ $report->id }}, @js($report->reference), @js($report->severityLabel()), @js($report->reportedUser?->name ?? $report->reporter?->name ?? 'Anonymous reporter'))"
                                class="inline-flex items-center gap-1 px-space-sm py-1.5 rounded-lg bg-primary text-on-primary font-label-md text-label-md">
                            Resolve <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                        </button>
                    @else
                        <a href="{{ route('admin.abuse', ['status' => $report->status, 'q' => $report->reference]) }}"
                           class="inline-flex items-center gap-1 px-space-sm py-1.5 rounded-lg bg-surface-container text-on-surface-variant font-label-md text-label-md">
                            Details
                        </a>
                    @endif
                </div>
            </div>
        </article>
    @empty
        <div class="flex flex-col items-center gap-2 py-space-xl text-center rounded-2xl bg-surface-container-lowest shadow-sm px-gutter-mobile">
            <span class="w-12 h-12 rounded-full bg-primary-fixed text-on-primary-fixed flex items-center justify-center">
                <span class="material-symbols-outlined text-[24px]">verified</span>
            </span>
            <p class="font-title-sm text-title-sm text-on-surface font-bold">All clear in this ward</p>
            <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">
                Nothing needs a decision right now — good sign for community trust.<br>
                সবকিছু শান্তিপূর্ণ ও স্বাভাবিক আছে
            </p>
        </div>
    @endforelse

    @if($reports->hasPages())
        <div>{{ $reports->links() }}</div>
    @endif
</div>

{{-- Resolve sheet (phone only) --}}
<div id="resolve-sheet" class="lg:hidden fixed inset-0 z-[70] hidden">
    <div class="absolute inset-0 bg-on-background/50 backdrop-blur-sm" onclick="closeResolveSheet()"></div>
    <div class="absolute inset-x-0 bottom-0 max-h-[88vh] overflow-y-auto rounded-t-3xl bg-surface-container-lowest shadow-2xl p-space-md flex flex-col gap-space-sm translate-y-full transition-transform duration-300" id="resolve-sheet-panel">
        <div class="flex items-start justify-between gap-2">
            <div class="min-w-0">
                <p class="font-label-sm text-label-sm text-on-surface-variant">সিদ্ধান্ত নিশ্চিতকরণ ও ব্যবস্থা গ্রহণ</p>
                <h2 class="font-title-md text-title-md text-on-surface font-bold">Resolve report <span id="sheet-ref" class="font-mono text-[13px] text-on-surface-variant"></span></h2>
            </div>
            <button type="button" onclick="closeResolveSheet()" class="w-8 h-8 rounded-full bg-surface-container flex items-center justify-center text-on-surface-variant shrink-0" aria-label="Close">
                <span class="material-symbols-outlined text-[18px]">close</span>
            </button>
        </div>

        <div class="flex items-center gap-2.5 p-space-sm rounded-xl bg-surface-container-low">
            <span class="w-9 h-9 rounded-full bg-primary-fixed text-on-primary-fixed flex items-center justify-center font-bold text-xs shrink-0" id="sheet-avatar">TI</span>
            <div class="min-w-0">
                <p class="font-label-lg text-label-lg text-on-surface font-semibold truncate" id="sheet-who"></p>
                <p class="font-bilingual-hint text-[11px] text-on-surface-variant" id="sheet-severity"></p>
            </div>
        </div>

        <form method="POST" action="" id="resolve-form" class="flex flex-col gap-space-sm">
            @csrf
            <input type="hidden" name="status" value="resolved"/>
            <p class="font-label-md text-label-md text-on-surface font-semibold">Select decision outcome</p>
            <div class="flex flex-col gap-2">
                @foreach($outcomes as $i => [$value, $title, $body])
                    <label class="cursor-pointer">
                        <input type="radio" name="outcome" value="{{ $title }}" class="peer sr-only" @checked($i === 2)/>
                        <span class="flex items-start gap-2 p-space-sm rounded-xl border-2 border-outline-variant/50 peer-checked:border-primary peer-checked:bg-primary-fixed/25 transition-colors">
                            <span class="material-symbols-outlined text-primary text-[18px] shrink-0">check_circle</span>
                            <span class="min-w-0">
                                <span class="block font-label-lg text-label-lg text-on-surface font-semibold">{{ $title }}</span>
                                <span class="block font-bilingual-hint text-[11px] text-on-surface-variant">{{ $body }}</span>
                            </span>
                        </span>
                    </label>
                @endforeach
            </div>

            <label class="flex flex-col gap-1">
                <span class="font-label-md text-label-md text-on-surface font-semibold">Steward audit note</span>
                <textarea name="resolution_note" rows="3" maxlength="255"
                          class="w-full rounded-lg bg-surface-container-low text-on-surface text-body-sm p-2.5 focus:outline-none focus:ring-2 focus:ring-primary/25"
                          placeholder="মতামত ও প্রমাণ বিবরণ"></textarea>
            </label>

            <div class="flex items-center gap-2">
                <button type="submit" class="flex-1 inline-flex items-center justify-center gap-1.5 px-space-md py-2.5 rounded-lg bg-primary text-on-primary font-label-lg text-label-lg">
                    <span class="material-symbols-outlined text-[18px]">task_alt</span> Confirm resolution
                </button>
                <button type="button" onclick="closeResolveSheet()" class="px-space-md py-2.5 rounded-lg bg-surface-container text-on-surface-variant font-label-lg text-label-lg">
                    Later
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    window.openResolveSheet = function (id, reference, severity, who) {
        const sheet = document.getElementById('resolve-sheet');
        const panel = document.getElementById('resolve-sheet-panel');
        const form = document.getElementById('resolve-form');
        if (!sheet || !form) return;

        form.action = '/admin/abuse-reports/' + id;
        document.getElementById('sheet-ref').textContent = reference || '';
        document.getElementById('sheet-who').textContent = who || 'Anonymous';
        document.getElementById('sheet-severity').textContent = severity || '';
        document.getElementById('sheet-avatar').textContent = (who || 'AN').slice(0, 2).toUpperCase();

        sheet.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        window.requestAnimationFrame(() => panel.classList.remove('translate-y-full'));
    };

    window.closeResolveSheet = function () {
        const sheet = document.getElementById('resolve-sheet');
        const panel = document.getElementById('resolve-sheet-panel');
        if (!sheet) return;
        panel.classList.add('translate-y-full');
        document.body.style.overflow = '';
        window.setTimeout(() => sheet.classList.add('hidden'), 250);
    };

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') window.closeResolveSheet();
    });
</script>
@endpush
