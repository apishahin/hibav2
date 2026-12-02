{{--
    PHONE — Listings queue —
    steward_listings_queue_phone_layout_admin_listings_queue.

    Title row (queue + pending count + refresh), status chips with live counts,
    search + ward filter, then the review cards: severity check, item, status
    tag, category, ward, reference, the steward note, age and the Unlist /
    Approve / more actions. Desktop keeps the table further down the file.
--}}
@php
    $statusTag = function ($listing) {
        if ($listing->abuseReports->isNotEmpty()) {
            return ['Flagged / Review', 'bg-error-container text-on-error-container', 'flag'];
        }

        return match ($listing->claim_status) {
            'requested' => ['Needs action', 'bg-secondary-fixed text-on-secondary-fixed', 'pending_actions'],
            'scheduled' => ['Handover scheduled', 'bg-primary-fixed text-on-primary-fixed', 'event_available'],
            'completed' => ['Approved', 'bg-primary-fixed text-on-primary-fixed', 'task_alt'],
            'paused' => ['Unlisted', 'bg-surface-container-high text-on-surface-variant', 'visibility_off'],
            default => ['Pending', 'bg-surface-container text-on-surface-variant', 'schedule'],
        };
    };
@endphp

<div class="lg:hidden flex flex-col gap-space-md">

    {{-- Title --}}
    <div class="flex items-start justify-between gap-2">
        <div class="min-w-0">
            <h1 class="font-headline-sm text-headline-sm text-on-surface font-bold truncate">Listings queue</h1>
            <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant truncate">দ্রুত যাচাইকরণ · {{ $counts['pending'] }} pending</p>
        </div>
        <a href="{{ route('admin.listings', ['filter' => $filter]) }}"
           class="shrink-0 inline-flex items-center gap-1 px-2.5 py-1.5 rounded-full bg-surface-container-lowest shadow-sm font-label-sm text-label-sm text-on-surface-variant">
            <span class="material-symbols-outlined text-[15px]">sync</span> Refresh
        </a>
    </div>

    {{-- Chips --}}
    <div class="flex items-center gap-space-xs overflow-x-auto no-scrollbar pb-1">
        @foreach([
            'all' => ['All', $counts['pending'] + $counts['scheduled'] + $counts['completed']],
            'pending' => ['Needs action', $counts['pending']],
            'scheduled' => ['Approved', $counts['scheduled']],
            'flagged' => ['Unlisted / flagged', $counts['flagged']],
        ] as $key => [$label, $count])
            <a href="{{ route('admin.listings', ['filter' => $key]) }}"
               class="shrink-0 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full font-label-md text-label-md
                      {{ $filter === $key ? 'bg-primary text-on-primary' : 'bg-surface-container-lowest text-on-surface-variant' }}">
                {{ $label }}
                <span class="px-1.5 rounded-full text-[11px] {{ $filter === $key ? 'bg-on-primary/20' : 'bg-surface-container' }}">{{ $count }}</span>
            </a>
        @endforeach
    </div>

    {{-- Search --}}
    <form method="GET" action="{{ route('admin.listings') }}" class="flex items-center gap-2">
        <div class="relative flex-1 min-w-0">
            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[18px]">search</span>
            <input name="q" value="{{ request('q') }}" placeholder="Filter by title…"
                   class="w-full h-11 pl-10 pr-3 rounded-xl bg-surface-container-lowest font-body-sm text-body-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-primary/20"/>
        </div>
        <input type="hidden" name="filter" value="{{ $filter }}"/>
        <button type="submit" class="h-11 px-space-md rounded-xl bg-surface-container-lowest shadow-sm font-label-md text-label-md text-primary font-semibold shrink-0">
            Search
        </button>
    </form>

    {{-- Review cards --}}
    @forelse($listings as $listing)
        @php [$tag, $tone, $icon] = $statusTag($listing); @endphp
        <article class="flex flex-col gap-2 p-space-md rounded-2xl bg-surface-container-lowest shadow-sm">
            <div class="flex items-start justify-between gap-2">
                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full {{ $tone }} font-label-sm text-label-sm font-semibold">
                    <span class="material-symbols-outlined text-[13px]">{{ $icon }}</span> {{ $tag }}
                </span>
                <span class="shrink-0 font-label-sm text-label-sm text-on-surface-variant">{{ $listing->listedAgo() }}</span>
            </div>

            <div class="flex items-start gap-2.5">
                <img alt="" src="{{ $listing->primaryPhoto() }}" alt=""
                     class="w-14 h-14 rounded-xl object-cover bg-surface-container shrink-0"/>
                <div class="min-w-0">
                    <p class="font-title-sm text-title-sm text-on-surface font-bold leading-snug">{{ $listing->title }}</p>
                    <p class="font-bilingual-hint text-[11px] text-on-surface-variant truncate">
                        {{ $listing->categoryLabel() }} · {{ $listing->area }}
                    </p>
                    <p class="font-mono text-[11px] text-on-surface-variant">#LST-{{ str_pad((string) $listing->id, 4, '0', STR_PAD_LEFT) }}</p>
                </div>
            </div>

            <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant line-clamp-3">
                {{ $listing->description }}
            </p>

            <div class="flex items-center justify-between gap-2 pt-1">
                <span class="inline-flex items-center gap-1 font-label-sm text-label-sm text-on-surface-variant min-w-0">
                    <span class="material-symbols-outlined text-[14px] shrink-0">location_on</span>
                    <span class="truncate">{{ $listing->safeHub?->name_en ?? $listing->area }}</span>
                </span>
                <div class="flex items-center gap-1.5 shrink-0">
                    <form method="POST" action="{{ route('admin.listings.unlist', $listing) }}">
                        @csrf
                        <button class="px-2.5 py-1.5 rounded-lg bg-surface-container text-on-surface-variant font-label-sm text-label-sm">Unlist</button>
                    </form>
                    <form method="POST" action="{{ route('admin.listings.approve', $listing) }}">
                        @csrf
                        <button class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-primary text-on-primary font-label-sm text-label-sm">
                            <span class="material-symbols-outlined text-[15px]">check_circle</span> Approve
                        </button>
                    </form>
                    <a href="{{ route('listings.show', $listing) }}"
                       class="w-8 h-8 rounded-lg bg-surface-container text-on-surface-variant flex items-center justify-center"
                       aria-label="Open listing">
                        <span class="material-symbols-outlined text-[16px]">more_horiz</span>
                    </a>
                </div>
            </div>
        </article>
    @empty
        <div class="flex flex-col items-center gap-2 py-space-xl text-center rounded-2xl bg-surface-container-lowest shadow-sm px-gutter-mobile">
            <span class="w-12 h-12 rounded-full bg-primary-fixed text-on-primary-fixed flex items-center justify-center">
                <span class="material-symbols-outlined text-[24px]">verified</span>
            </span>
            <p class="font-title-sm text-title-sm text-on-surface font-bold">Nothing needs a decision</p>
            <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">সবকিছু শান্তিপূর্ণ ও স্বাভাবিক আছে</p>
        </div>
    @endforelse

    @if($listings->hasPages())
        <div>{{ $listings->links() }}</div>
    @endif

    {{-- Safe handover protocol note --}}
    <div class="flex items-start gap-2 p-space-sm rounded-xl bg-primary-fixed/40">
        <span class="material-symbols-outlined text-on-primary-fixed text-[18px] shrink-0">verified_user</span>
        <p class="font-bilingual-hint text-bilingual-hint text-on-primary-fixed">
            Hiba Dignity Protocol • Safe Handover Gate Active — অনুমোদনের আগে ছবি, ক্যাটাগরি ও নিরাপত্তা সার্টিফিকেট যাচাই করুন।
        </p>
    </div>
</div>
