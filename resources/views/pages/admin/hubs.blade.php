@extends('layouts.admin')

@section('title', 'Safe Hubs · Hiba')

@section('content')
<div class="w-full">

    <x-admin.page-header
        :trail="['System Settings', 'Safe Hubs']"
        title="Safe Hubs"
        bn="নিরাপদ হাব"
        description="A safe hub is where two neighbours actually meet. Every hub belongs to an area of the location tree — that link is what lets the publish form pre-select the nearest one, and what keeps a member from inventing a meeting place."/>

    @if($errors->any())
        <div class="rounded-xl bg-error-container px-space-lg py-space-sm mb-space-lg font-label-lg text-label-lg text-on-error-container">
            @foreach($errors->all() as $error)
                <div class="flex items-center gap-2"><span class="material-symbols-outlined text-[18px]">error</span>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    @if($missingArea > 0)
        <div class="rounded-xl bg-tertiary-container/40 px-space-lg py-space-sm mb-space-lg font-bilingual-hint text-bilingual-hint text-on-surface flex items-start gap-2">
            <span class="material-symbols-outlined text-[18px] text-tertiary">info</span>
            <span>{{ $missingArea }}টি হাব এখনো কোনো এলাকার সাথে যুক্ত নয় — এগুলো “নিকটতম হাব” হিসেবে নিজে থেকে বাছা যাবে না। নিচের তালিকা থেকে ঠিক করে নিন।</span>
        </div>
    @endif

    {{-- Totals: what the registry actually holds. --}}
    <div class="grid grid-cols-2 xl:grid-cols-4 gap-space-md mb-space-xl">
        @foreach([
            ['Hubs', number_format($totals['all']), 'location_on'],
            ['Active', number_format($totals['active']), 'check_circle'],
            ['Linked to an area', number_format($totals['linked']), 'pin_drop'],
            ['Gifts waiting at a hub', number_format($totals['gifts']), 'inventory_2'],
        ] as [$label, $value, $icon])
            <div class="rounded-xl bg-surface-container-lowest p-space-md shadow-sm">
                <span class="material-symbols-outlined text-primary text-[22px] mb-1 block">{{ $icon }}</span>
                <div class="font-headline-sm text-headline-sm text-on-surface font-bold">{{ $value }}</div>
                <div class="font-label-sm text-label-sm text-on-surface-variant">{{ $label }}</div>
            </div>
        @endforeach
    </div>

    <div class="flex flex-wrap items-center gap-space-sm mb-space-md">
        <form method="GET" action="{{ route('admin.hubs') }}" class="flex flex-1 min-w-[16rem] gap-space-sm">
            <div class="relative flex-1 min-w-0">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[18px]">search</span>
                <input name="q" value="{{ $q }}" placeholder="হাবের নাম বা ঠিকানা…"
                       class="w-full h-11 pl-10 pr-4 bg-surface-container-lowest rounded-lg font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/20"/>
            </div>
            <select name="status" class="h-11 px-3 bg-surface-container-lowest rounded-lg font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/20">
                <option value="all" @selected($status === 'all')>All</option>
                <option value="active" @selected($status === 'active')>Active only</option>
                <option value="off" @selected($status === 'off')>Switched off</option>
            </select>
        </form>
        <button type="button" data-hub-new
                class="inline-flex items-center gap-2 h-11 px-space-lg rounded-lg bg-primary text-on-primary font-label-lg text-label-lg hover:opacity-90 transition-opacity">
            <span class="material-symbols-outlined text-[20px]">add_location_alt</span>
            নতুন হাব
        </button>
    </div>

    {{-- ------------------------------------------------------------ the form --}}
    <div id="hub-new" class="hidden rounded-2xl bg-surface-container-lowest p-space-md lg:p-space-lg shadow-sm mb-space-lg">
        <h2 class="font-title-md text-title-md text-on-surface mb-space-sm">হাব যোগ করুন</h2>
        <form method="POST" action="{{ route('admin.hubs.store') }}" class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
            @csrf
            @include('pages.admin.partials.hub-fields', ['hub' => null, 'chain' => $chain])
            <div class="sm:col-span-2 flex items-center gap-space-sm">
                <button type="submit" class="h-11 px-space-lg rounded-lg bg-primary text-on-primary font-label-lg text-label-lg">সংরক্ষণ করুন</button>
                <button type="button" data-hub-cancel class="h-11 px-space-lg rounded-lg bg-surface-container font-label-lg text-label-lg text-on-surface-variant">বাতিল</button>
            </div>
        </form>
    </div>

    {{-- ----------------------------------------------------------- the list --}}
    <div class="flex flex-col gap-space-md">
        @forelse($hubs as $hub)
            <div class="rounded-2xl bg-surface-container-lowest shadow-sm p-space-md lg:p-space-lg {{ $hub->is_active ? '' : 'opacity-70' }}">
                <div class="flex flex-wrap items-start gap-space-md">
                    <div class="flex-1 min-w-[14rem]">
                        <div class="flex items-center gap-2 flex-wrap">
                            <h3 class="font-title-sm text-title-sm text-on-surface font-bold">{{ $hub->name_bn }}</h3>
                            <span class="font-label-sm text-label-sm text-on-surface-variant">{{ $hub->name_en }}</span>
                            @if($hub->is_active)
                                <span class="px-2 py-0.5 rounded-full bg-primary-container/30 text-primary font-label-sm text-label-sm">Active</span>
                            @else
                                <span class="px-2 py-0.5 rounded-full bg-surface-container-high text-on-surface-variant font-label-sm text-label-sm">Switched off</span>
                            @endif
                            @if($hub->gate_identifier)
                                <span class="font-label-sm text-label-sm text-on-surface-variant">· {{ $hub->gate_identifier }}</span>
                            @endif
                        </div>
                        <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant mt-1">{{ $hub->address }}</p>
                        <p class="font-label-sm text-label-sm mt-1 flex items-center gap-1.5 {{ $hub->location ? 'text-on-surface-variant' : 'text-error' }}">
                            <span class="material-symbols-outlined text-[14px]">pin_drop</span>
                            {{ $hub->location ? ($hub->areaLabel() ?: $hub->location->name_bn) : 'এলাকা এখনো যুক্ত হয়নি' }}
                        </p>
                        <div class="flex flex-wrap items-center gap-space-md mt-2 font-bilingual-hint text-bilingual-hint text-on-surface-variant">
                            <span class="flex items-center gap-1"><span class="material-symbols-outlined text-[14px]">wb_sunny</span> {{ $hub->daylight_score }}% daylight</span>
                            <span class="flex items-center gap-1">{{ $hub->has_cctv ? 'CCTV ✓' : 'CCTV নেই' }}</span>
                            <span class="flex items-center gap-1">{{ $hub->has_rain_canopy ? 'Rain canopy ✓' : 'Rain canopy নেই' }}</span>
                            <span class="flex items-center gap-1">{{ count($hub->micro_spots ?? []) }} micro-spot</span>
                            <span>{{ $hub->listings_count }} উপহার · {{ $hub->handovers_count }} হস্তান্তর</span>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 shrink-0">
                        <form method="POST" action="{{ route('admin.hubs.toggle', $hub) }}">
                            @csrf
                            <button type="submit" class="h-9 px-space-sm rounded-lg bg-surface-container font-label-sm text-label-sm text-on-surface-variant hover:bg-surface-container-high">
                                {{ $hub->is_active ? 'বন্ধ করুন' : 'চালু করুন' }}
                            </button>
                        </form>
                        <button type="button" data-hub-edit="hub-edit-{{ $hub->id }}"
                                class="h-9 px-space-sm rounded-lg bg-surface-container font-label-sm text-label-sm text-on-surface-variant hover:bg-surface-container-high">
                            সম্পাদনা
                        </button>
                    </div>
                </div>

                <div id="hub-edit-{{ $hub->id }}" class="hidden mt-space-md border-t border-outline-variant/40 pt-space-md">
                    <form method="POST" action="{{ route('admin.hubs.update', $hub) }}" class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
                        @csrf
                        @method('PUT')
                        @include('pages.admin.partials.hub-fields', ['hub' => $hub, 'chain' => \App\Support\LocationPicker::chainFor($hub->location)])
                        <div class="sm:col-span-2">
                            <button type="submit" class="h-11 px-space-lg rounded-lg bg-primary text-on-primary font-label-lg text-label-lg">সংরক্ষণ করুন</button>
                        </div>
                    </form>
                </div>
            </div>
        @empty
            <div class="rounded-2xl bg-surface-container-lowest p-space-lg text-center font-body-sm text-body-sm text-on-surface-variant">
                এখনো কোনো হাব নেই — উপরের “নতুন হাব” থেকে প্রথমটা যোগ করুন।
            </div>
        @endforelse
    </div>

    <div class="mt-space-lg">{{ $hubs->links() }}</div>
</div>

{{-- Plain DOM, no framework: two toggles and one "open on error". Nothing here needs more. --}}
@push('scripts')
<script>
(function () {
    const panel = document.getElementById('hub-new');
    const open = () => { panel.classList.remove('hidden'); panel.scrollIntoView({ behavior: 'smooth', block: 'center' }); };

    document.querySelector('[data-hub-new]')?.addEventListener('click', open);
    document.querySelector('[data-hub-cancel]')?.addEventListener('click', () => panel.classList.add('hidden'));
    document.querySelectorAll('[data-hub-edit]').forEach(btn => btn.addEventListener('click', () => {
        document.getElementById(btn.dataset.hubEdit)?.classList.toggle('hidden');
    }));

    // A failed create re-opens the form with the errors visible instead of hiding them.
    @if($errors->any()) open(); @endif
})();
</script>
@endpush
@endsection
