{{--
    Page header used by every steward screen that had no design in the archive.
    It mirrors the header pattern of the one screen that did
    (branding_optional_color_palettes_super_admin_2): breadcrumb with chevrons,
    headline + Bangla hint, one-line description, right-aligned action cluster.
--}}
@props([
    'trail' => [],          // breadcrumb labels after "Steward"
    'title' => '',
    'bn' => '',
    'description' => '',
])

<div class="flex flex-col xl:flex-row xl:items-start justify-between gap-space-lg mb-space-xl">
    <div>
        <div class="flex items-center gap-2 text-on-surface-variant font-label-sm text-label-sm mb-1.5 flex-wrap">
            <span>Steward</span>
            @foreach($trail as $crumb)
                <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                <span class="{{ $loop->last ? 'text-primary font-semibold' : '' }}">{{ $crumb }}</span>
            @endforeach
        </div>
        <div class="flex items-baseline gap-space-sm flex-wrap">
            <h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">{{ $title }}</h1>
            @if($bn)
                <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant hidden md:inline">{{ $bn }}</span>
            @endif
        </div>
        @if($description)
            <p class="font-body-md text-body-md text-on-surface-variant max-w-3xl mt-1">{{ $description }}</p>
        @endif
    </div>

    @isset($actions)
        <div class="flex items-center gap-space-sm self-start shrink-0">{{ $actions }}</div>
    @endisset
</div>
