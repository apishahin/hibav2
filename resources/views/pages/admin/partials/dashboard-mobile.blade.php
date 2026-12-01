{{--
    Design #44 · Steward dashboard, phone layout (uploads/code-4.html,
    archived as steward_dashboard_mobile_steward_portal).

    Shown below lg only — the desktop dashboard above keeps its own composition.
    Order is verbatim from the design: hub strip → title → moderation banner →
    System Pulse strip → Needs attention → Campaign momentum → Recent handovers
    → safety-mesh footer note, with the bottom nav supplied by layouts.admin.
--}}

@php
    // Blade renders sections before the layout, so the shell's counters are not in
    // scope here — compute them locally (same queries, both cheap counts).
    $pendingGifts = \App\Models\Listing::where('claim_status', 'available')->count();
    $openReports = \App\Models\AbuseReport::whereIn('status', ['open', 'reviewing'])->count();
    $hubCount = \App\Models\SafeHub::count();
@endphp

{{-- ============ title ============ --}}
<div class="lg:hidden">
    <h1 class="font-headline-sm text-headline-sm text-on-surface font-bold tracking-tight">Steward dashboard</h1>
    <p class="font-body-sm text-[13px] text-on-surface-variant mt-0.5">
        Ward &amp; civic mutual aid operations · <span class="font-bilingual-hint">ঢাকা অঞ্চল</span>
    </p>
</div>

{{-- ============ moderation banner ============ --}}
<a href="{{ route('admin.listings') }}"
   class="lg:hidden mt-space-md flex items-center gap-3 p-space-md rounded-2xl bg-primary text-on-primary shadow-[0_2px_8px_rgba(13,114,92,0.18)]">
    <span class="w-10 h-10 rounded-xl bg-surface-container-lowest/20 flex items-center justify-center shrink-0">
        <span class="material-symbols-outlined text-[21px]">checklist_rtl</span>
    </span>
    <div class="flex flex-col min-w-0 flex-1">
        <div class="flex items-center gap-2 flex-wrap">
            <span class="font-title-sm text-[15px] font-bold">Open moderation queue</span>
            @if($pendingGifts > 0)
                <span class="px-2 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label-sm text-[10px] font-bold">
                    {{ $pendingGifts }} pending
                </span>
            @endif
        </div>
        <span class="font-body-sm text-[11.5px] text-primary-fixed mt-0.5">
            {{ $openReports > 0 ? $openReports.' safety alert'.($openReports === 1 ? '' : 's').' require steward action' : 'Every safety queue is clear' }}
        </span>
    </div>
    <span class="w-9 h-9 rounded-full bg-surface-container-lowest/20 flex items-center justify-center shrink-0">
        <span class="material-symbols-outlined text-[19px]">arrow_forward</span>
    </span>
</a>

{{-- ============ System Pulse (horizontal scroll) ============ --}}
<div class="lg:hidden mt-space-lg">
    <div class="flex items-center justify-between px-gutter-mobile -mx-gutter-mobile mb-space-xs">
        <span class="font-label-lg text-label-lg font-semibold tracking-tight text-on-surface">System Pulse</span>
        <span class="font-bilingual-hint text-[11px] text-outline">Real-time sync</span>
    </div>
    <div class="flex items-stretch gap-space-sm overflow-x-auto -mx-gutter-mobile px-gutter-mobile py-1 snap-x snap-mandatory no-scrollbar">
        @foreach([
            ['Listings', $stats['live'], 'Live listings', 'inventory_2', true],
            ['Community', number_format($stats['members']), 'Members', 'group', true],
            ['Handovers', $stats['handovers'], 'Verified today', 'handshake', false],
            ['Safety', $stats['open_reports'], 'Open reports', 'gavel', $stats['open_reports'] > 0],
            ['Kindness', $stats['gratitude'], 'Gratitude notes', 'favorite', false],
            ['Civic Drive', \App\Models\Campaign::where('is_active', true)->count(), 'Active campaign', 'volunteer_activism', false],
        ] as [$label, $value, $hint, $icon, $online])
            <div class="snap-start min-w-[124px] shrink-0 p-space-sm rounded-xl bg-surface-container-lowest shadow-sm border border-outline-variant/20 flex flex-col justify-between">
                <div class="flex items-center justify-between gap-1">
                    <span class="font-label-sm text-[10.5px] text-on-surface-variant truncate">{{ $label }}</span>
                    <span class="w-1.5 h-1.5 rounded-full shrink-0 {{ $online ? 'bg-primary' : 'bg-outline-variant' }}"></span>
                </div>
                <div class="font-headline-sm text-[22px] font-bold text-on-surface leading-7 mt-1">{{ $value }}</div>
                <div class="font-bilingual-hint text-[10.5px] text-outline leading-4">{{ $hint }}</div>
            </div>
        @endforeach
    </div>
</div>

{{-- ============ Needs attention ============ --}}
<section class="lg:hidden mt-space-lg rounded-2xl bg-surface-container-lowest shadow-sm border border-outline-variant/20 p-space-sm">
    <div class="flex items-center justify-between px-1 pb-space-xs">
        <div class="flex items-center gap-2">
            <h2 class="font-title-sm text-[15px] font-bold text-on-surface">Needs attention</h2>
            <span class="px-2 py-0.5 rounded-full bg-secondary-fixed text-on-secondary-fixed-variant font-label-sm text-[10px] font-bold">
                {{ $queue->count() }} items
            </span>
        </div>
        <a href="{{ route('admin.listings') }}" class="flex items-center gap-0.5 font-label-sm text-[11px] font-semibold text-primary">
            View all<span class="material-symbols-outlined text-[15px]">chevron_right</span>
        </a>
    </div>

    <div class="flex flex-col gap-1.5">
        @forelse($queue->take(6) as $row)
            @php
                $tone = match (true) {
                    str_contains($row['meta'], 'Abuse') => ['bg-tertiary-fixed/60', 'text-tertiary', 'security_update_warning'],
                    str_contains($row['meta'], 'Scheduled') => ['bg-secondary-fixed/60', 'text-secondary', 'hourglass_top'],
                    default => ['bg-primary-fixed/50', 'text-primary', 'inventory_2'],
                };
                $icon = $tone[2] === 'inventory_2' ? $row['icon'] : $tone[2];
            @endphp
            <a href="{{ $row['href'] }}" class="flex items-center gap-2.5 p-2 rounded-xl bg-surface-container-low/60 border border-outline-variant/20">
                <span class="w-9 h-10 rounded-lg {{ $tone[0] }} {{ $tone[1] }} flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[19px]">{{ $icon }}</span>
                </span>
                <div class="min-w-0 flex-1">
                    <p class="font-label-lg text-[13px] font-semibold text-on-surface leading-tight truncate">{{ $row['title'] }}</p>
                    <p class="font-label-sm text-[11px] text-on-surface-variant truncate mt-0.5">{{ $row['meta'] }}</p>
                </div>
                <span class="material-symbols-outlined text-[18px] text-outline shrink-0">chevron_right</span>
            </a>
        @empty
            <p class="font-body-sm text-[13px] text-on-surface-variant px-2 py-space-sm">
                Nothing needs a decision today — good sign.
            </p>
        @endforelse
    </div>
</section>

{{-- ============ Campaign momentum ============ --}}
@php $campaign = $campaigns->first(); @endphp
@if($campaign)
<section class="lg:hidden mt-space-lg">
    <div class="flex items-center justify-between mb-space-xs">
        <h2 class="font-title-sm text-[15px] font-bold text-on-surface">Campaign momentum</h2>
        <span class="px-2 py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed font-label-sm text-[10px] font-bold">
            {{ $campaign->is_active ? 'Active' : 'Paused' }}
        </span>
    </div>

    <div class="rounded-2xl bg-surface-container-lowest shadow-sm border border-outline-variant/20 p-space-sm">
        <div class="flex items-start gap-2.5">
            <span class="w-10 h-10 rounded-xl bg-secondary-fixed/60 text-secondary flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[20px]">{{ $campaign->icon ?: 'volunteer_activism' }}</span>
            </span>
            <div class="min-w-0">
                <h3 class="font-title-sm text-[14px] font-semibold text-on-surface leading-tight line-clamp-2">{{ $campaign->title }}</h3>
                <p class="font-bilingual-hint text-[11px] text-on-surface-variant leading-4 mt-0.5">{{ $campaign->eyebrow_bn }}</p>
            </div>
        </div>

        <div class="relative mt-space-sm rounded-xl overflow-hidden h-28 bg-secondary-fixed/40">
            <div class="absolute inset-0 opacity-[0.18]"
                 style="background-image: radial-gradient(circle at 20% 30%, #005846 0, transparent 42%), radial-gradient(circle at 78% 65%, #904d00 0, transparent 40%);"></div>
            <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-[64px] text-primary/25">{{ $campaign->icon ?: 'volunteer_activism' }}</span>
            <div class="relative h-full flex flex-col justify-end p-space-sm">
                <span class="px-2 py-0.5 rounded-md bg-surface-container-lowest/90 font-label-sm text-[10px] font-semibold text-on-surface self-start">
                    Target: {{ \App\Models\Ward::orderBy('id')->value('name_en') ?? 'Mirpur' }}
                </span>
            </div>
        </div>

        <div class="flex items-baseline justify-between mt-space-sm">
            <span class="font-title-sm text-[15px] font-bold text-on-surface">
                {{ number_format($campaign->raised_count) }} <span class="font-label-sm text-[11px] font-medium text-on-surface-variant">pledged</span>
            </span>
            <span class="font-label-sm text-[11px] font-semibold text-primary">{{ $campaign->progressPercent() }}% reached</span>
        </div>

        <div class="flex items-center justify-between mt-1 font-bilingual-hint text-[11px] text-on-surface-variant">
            <span>{{ number_format($campaign->raised_count) }} pledges</span>
            <span>Goal: {{ number_format($campaign->goal_count) }}</span>
        </div>

        <div class="h-1.5 rounded-full bg-surface-container mt-1.5 overflow-hidden">
            <div class="h-full rounded-full bg-primary" style="width: {{ max(2, $campaign->progressPercent()) }}%"></div>
        </div>

        <div class="flex items-center justify-between mt-space-sm">
            <span class="flex items-center gap-1 font-bilingual-hint text-[11px] text-on-surface-variant">
                <span class="material-symbols-outlined text-[14px]">schedule</span>
                Running since {{ $campaign->created_at?->format('j M') }}
            </span>
            <a href="{{ route('admin.campaigns') }}" class="flex items-center gap-0.5 px-2.5 py-1 rounded-lg bg-surface-container text-primary font-label-sm text-[11px] font-semibold">
                Manage campaign<span class="material-symbols-outlined text-[14px]">arrow_forward</span>
            </a>
        </div>
    </div>
</section>
@endif

{{-- ============ Recent handovers ============ --}}
<section class="lg:hidden mt-space-lg">
    <div class="flex items-start justify-between mb-space-xs">
        <div>
            <h2 class="font-title-sm text-[15px] font-bold text-on-surface">Recent handovers</h2>
            <p class="font-bilingual-hint text-[11px] text-on-surface-variant">Safe Hub OTP Protocol</p>
        </div>
        <a href="{{ route('admin.audits') }}" class="flex items-center gap-1 font-label-sm text-[11px] text-on-surface-variant">
            History<span class="material-symbols-outlined text-[15px]">history</span>
        </a>
    </div>

    <div class="flex flex-col gap-1.5">
        @foreach($recentHandovers->take(4) as $handover)
            @php
                $verified = $handover->status === 'verified';
            @endphp
            <div class="rounded-xl bg-surface-container-lowest shadow-sm border border-outline-variant/20 p-space-sm">
                <div class="flex items-start justify-between gap-2">
                    <h3 class="font-label-lg text-[13px] font-semibold text-on-surface leading-tight truncate min-w-0">
                        {{ $handover->listing?->title ?? 'Listing removed' }}
                    </h3>
                    <span class="shrink-0 px-2 py-0.5 rounded-full font-label-sm text-[10px] font-semibold
                        {{ $verified ? 'bg-primary-fixed text-on-primary-fixed' : 'bg-secondary-fixed text-on-secondary-fixed-variant' }}">
                        @if($verified)
                            Completed (PIN {{ $handover->verification_pin }})
                        @else
                            Scheduled {{ $handover->scheduled_at?->format('g:i A') }}
                        @endif
                    </span>
                </div>
                <div class="flex items-center gap-1 font-label-sm text-[11.5px] text-on-surface-variant mt-0.5">
                    <span class="truncate">{{ $handover->donor?->name ?? '—' }}</span>
                    <span class="material-symbols-outlined text-[12px] shrink-0">arrow_forward</span>
                    <span class="truncate">{{ $handover->recipient?->name ?? '—' }}</span>
                </div>
                <div class="flex items-center justify-between gap-2 mt-1">
                    <span class="font-bilingual-hint text-[10.5px] text-on-surface-variant truncate">
                        {{ $handover->safeHub?->name_en ?? 'Safe hub' }} {{ $handover->micro_spot_decal }}
                    </span>
                    <span class="font-bilingual-hint text-[10.5px] text-outline shrink-0">
                        {{ $handover->updated_at?->diffForHumans(short: true) }}
                    </span>
                </div>
            </div>
        @endforeach
    </div>
</section>

{{-- ============ safety mesh note ============ --}}
<div class="lg:hidden mt-space-lg flex items-center gap-2.5 p-space-md rounded-2xl bg-primary-fixed/40 border border-primary-fixed">
    <span class="w-9 h-9 rounded-full bg-surface-container-lowest flex items-center justify-center text-primary shrink-0">
        <span class="material-symbols-outlined text-[19px]">hub</span>
    </span>
    <div class="min-w-0">
        <p class="font-label-lg text-[13px] font-semibold text-on-surface">Civic Safety Mesh is optimal</p>
        <p class="font-bilingual-hint text-[11px] text-on-surface-variant">
            All {{ $hubCount }} Safe Hub exchange point{{ $hubCount === 1 ? '' : 's' }} online with active mediators
        </p>
    </div>
</div>

{{-- toast for the one JS-only affordance (ward filter) --}}
<div id="steward-toast"
     class="lg:hidden fixed top-20 left-1/2 -translate-x-1/2 z-50 bg-inverse-surface text-inverse-on-surface px-4 py-2 rounded-full font-label-md text-[11px] shadow-lg opacity-0 pointer-events-none transition-all duration-300 flex items-center gap-1.5">
    <span class="material-symbols-outlined text-[15px] text-inverse-primary">info</span>
    <span id="steward-toast-text"></span>
</div>

<script>
    window.toastSteward = function (message) {
        var box = document.getElementById('steward-toast');
        var text = document.getElementById('steward-toast-text');
        if (!box || !text) return;
        text.textContent = message;
        box.classList.remove('opacity-0');
        box.classList.add('opacity-100');
        clearTimeout(window.__stewardToast);
        window.__stewardToast = setTimeout(function () {
            box.classList.add('opacity-0');
            box.classList.remove('opacity-100');
        }, 2600);
    };
</script>
