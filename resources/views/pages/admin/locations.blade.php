@extends('layouts.admin')

@section('title', 'Locations · Hiba')

@section('content')
<div class="w-full">

    <x-admin.page-header
        :trail="['System Settings', 'Locations']"
        title="Location Tree"
        bn="এলাকা কাঠামো"
        description="Division → District → Upazila → Union / Pourashava → Ward. A member picks from this tree instead of typing an area, so a gift in Mirpur can be found from “Dhaka”.">
    </x-admin.page-header>

    @if($errors->any())
        <div class="rounded-xl bg-error-container px-space-lg py-space-sm mb-space-lg font-label-lg text-label-lg text-on-error-container">
            @foreach($errors->all() as $error)
                <div class="flex items-center gap-2"><span class="material-symbols-outlined text-[18px]">error</span>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    @if(session('status'))
        <div class="rounded-xl bg-primary-fixed text-on-primary-fixed px-space-lg py-space-sm mb-space-lg font-label-lg text-label-lg">{{ session('status') }}</div>
    @endif
    @if(session('error'))
        <div class="rounded-xl bg-error-container text-on-error-container px-space-lg py-space-sm mb-space-lg font-label-lg text-label-lg">{{ session('error') }}</div>
    @endif

    {{-- ───────────── ধাপ E: এলাকা মিলানো বাকি ─────────────
         These rows still hold free text ("Civic Hall", "Shantinagar") with no node behind it.
         The app prints "এলাকা যাচাই হয়নি" for them and never invents a distance. A steward
         points each one at the right place here — or the member does it from their profile. --}}
    <section class="rounded-xl bg-surface-container-lowest shadow-sm mb-space-xl overflow-hidden">
        <div class="px-space-lg py-space-md flex flex-wrap items-center justify-between gap-space-sm border-b border-outline-variant/40">
            <div class="flex items-center gap-space-sm">
                <span class="material-symbols-outlined text-[22px] text-tertiary">link_off</span>
                <div>
                    <h2 class="font-title-sm text-title-sm text-on-surface">এলাকা মিলানো বাকি</h2>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">
                        {{ $unmappedCounts['users'] }} জন সদস্য · {{ $unmappedCounts['listings'] }} টি উপহার — এদের লেখা এলাকা কোনো নোডের সাথে মেলেনি।
                    </p>
                </div>
            </div>
            @if($unmappedCounts['users'] + $unmappedCounts['listings'] === 0)
                <span class="inline-flex items-center gap-1 px-space-sm py-1 rounded-full bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm">
                    <span class="material-symbols-outlined text-[16px]">check_circle</span> সব মিলে গেছে
                </span>
            @endif
        </div>

        @if($unmappedCounts['users'] + $unmappedCounts['listings'] > 0)
            <div class="divide-y divide-outline-variant/30">
                @foreach($unmappedUsers as $person)
                    <form method="POST" action="{{ route('admin.locations.assign-area') }}"
                          class="px-space-lg py-space-sm flex flex-col lg:flex-row lg:items-center gap-space-sm">
                        @csrf
                        <input type="hidden" name="kind" value="user"/>
                        <input type="hidden" name="id" value="{{ $person->id }}"/>
                        <div class="min-w-0 lg:w-64">
                            <p class="font-label-lg text-label-lg text-on-surface truncate">{{ $person->name }}</p>
                            <p class="font-body-sm text-body-sm text-on-surface-variant">
                                সদস্য · লিখেছেন: <span class="font-semibold text-tertiary">“{{ $person->area }}”</span>
                            </p>
                        </div>
                        <div class="flex-1 min-w-0">
                            <x-location-picker name="location_id" :detect="false"/>
                        </div>
                        <button type="submit" class="h-10 px-space-md rounded-lg bg-primary text-on-primary font-label-md text-label-md shrink-0">
                            মিলিয়ে দিন
                        </button>
                    </form>
                @endforeach

                @foreach($unmappedListings as $gift)
                    <form method="POST" action="{{ route('admin.locations.assign-area') }}"
                          class="px-space-lg py-space-sm flex flex-col lg:flex-row lg:items-center gap-space-sm">
                        @csrf
                        <input type="hidden" name="kind" value="listing"/>
                        <input type="hidden" name="id" value="{{ $gift->id }}"/>
                        <div class="min-w-0 lg:w-64">
                            <p class="font-label-lg text-label-lg text-on-surface truncate">{{ $gift->title }}</p>
                            <p class="font-body-sm text-body-sm text-on-surface-variant">
                                উপহার · লেখা: <span class="font-semibold text-tertiary">“{{ $gift->area }}”</span>
                            </p>
                        </div>
                        <div class="flex-1 min-w-0">
                            <x-location-picker name="location_id" :detect="false"/>
                        </div>
                        <button type="submit" class="h-10 px-space-md rounded-lg bg-primary text-on-primary font-label-md text-label-md shrink-0">
                            মিলিয়ে দিন
                        </button>
                    </form>
                @endforeach
            </div>
            <p class="px-space-lg py-space-sm font-body-sm text-body-sm text-on-surface-variant bg-surface-container-low">
                যতক্ষণ মিলছে না, এই সদস্যদের প্রোফাইলে <strong>“এলাকা যাচাই হয়নি”</strong> লেখা থাকে আর কোথাও দূরত্বের দাবি আসে না —
                তবে তাঁদের উপহার পাবলিক তালিকায় দেখা যায়, লেখা এলাকার নাম সহ।
            </p>
        @endif
    </section>

    {{-- Totals: what the tree actually holds, never a rounded "100% mapped". --}}
    <div class="grid grid-cols-2 xl:grid-cols-4 gap-space-md mb-space-xl">
        @foreach([
            ['Nodes', number_format($totals['all']), 'account_tree'],
            ['Active', number_format($totals['active']), 'check_circle'],
            ['With coordinates', number_format($totals['mapped']), 'my_location'],
            ['Linked gifts + members', number_format($totals['linked']), 'link'],
        ] as [$label, $value, $icon])
            <div class="rounded-xl bg-surface-container-lowest p-space-md shadow-sm">
                <span class="material-symbols-outlined text-primary text-[22px] mb-1 block">{{ $icon }}</span>
                <div class="font-headline-sm text-headline-sm text-on-surface font-bold">{{ $value }}</div>
                <div class="font-label-sm text-label-sm text-on-surface-variant">{{ $label }}</div>
            </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-space-lg items-start">

        {{-- ---------------------------------------------------------- the tree --}}
        <div class="xl:col-span-2">
            <form method="GET" action="{{ route('admin.locations') }}" class="flex flex-col sm:flex-row gap-space-sm mb-space-md">
                <div class="relative flex-1 min-w-0">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[18px]">search</span>
                    <input name="q" value="{{ $q }}" placeholder="Search by name (বাংলা বা English)…"
                           class="w-full h-11 pl-10 pr-4 bg-surface-container-lowest rounded-lg font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/20"/>
                </div>
                <select name="level" class="h-11 px-3 bg-surface-container-lowest rounded-lg font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/20">
                    <option value="all" @selected($level === 'all')>All levels</option>
                    @foreach($levels as $l)
                        <option value="{{ $l }}" @selected($level === $l)>{{ ucfirst($l) }} ({{ $counts[$l] }})</option>
                    @endforeach
                </select>
                <button class="h-11 px-space-lg rounded-lg bg-primary text-on-primary font-label-lg text-label-lg">Filter</button>
                <a href="{{ route('admin.locations.export') }}"
                   class="h-11 px-space-lg rounded-lg bg-surface-container text-on-surface font-label-lg text-label-lg inline-flex items-center justify-center gap-1.5 hover:bg-surface-container-high">
                    <span class="material-symbols-outlined text-[18px]">download</span> CSV
                </a>
            </form>

            <div class="rounded-xl bg-surface-container-lowest shadow-sm overflow-hidden">
                <div class="hiba-locs hiba-locs--head px-space-lg py-space-sm bg-surface-container-low font-label-sm text-label-sm text-on-surface-variant">
                    <div>Name</div>
                    <div>Level</div>
                    <div>Parent</div>
                    <div class="hiba-locs__num">Gifts</div>
                    <div class="hiba-locs__num">Members</div>
                    <div>Coords</div>
                    <div class="hiba-locs__num">State</div>
                </div>

                @forelse($nodes as $node)
                    <div class="hiba-locs px-space-lg py-space-sm border-t border-outline-variant/40 {{ $node->is_active ? '' : 'opacity-55' }}">
                        <div class="min-w-0">
                            <p class="font-label-lg text-label-lg text-on-surface truncate">{{ $node->name_bn }}</p>
                            <p class="font-label-sm text-label-sm text-on-surface-variant truncate">{{ $node->name_en }}@if($node->code) · {{ $node->code }}@endif</p>
                        </div>
                        <div class="font-label-sm text-label-sm">
                            <span class="px-2 py-0.5 rounded-full bg-surface-container text-on-surface-variant">{{ $node->levelLabel() }}</span>
                        </div>
                        <div class="font-label-sm text-label-sm text-on-surface-variant truncate">{{ $node->parent?->name_bn ?? '—' }}</div>
                        <div class="hiba-locs__num font-label-lg text-label-lg text-on-surface">{{ $node->listings_count }}</div>
                        <div class="hiba-locs__num font-label-sm text-label-sm text-on-surface-variant">{{ $node->users_count }}</div>
                        <div class="font-label-sm text-label-sm text-on-surface-variant">
                            @if($node->hasCoordinates())
                                <span title="{{ $node->latitude }}, {{ $node->longitude }}">
                                    {{ $node->coords_quality === 'exact' ? '' : '~ ' }}{{ number_format($node->latitude, 4) }}, {{ number_format($node->longitude, 4) }}
                                </span>
                            @else
                                <span class="text-outline">— নেই</span>
                            @endif
                        </div>
                        <div class="hiba-locs__num flex items-center justify-end gap-1">
                            <button type="button" onclick="editLocation(@js($node->only(['id','level','parent_id','name_en','name_bn','code','latitude','longitude','coords_quality','position','is_active'])))"
                                    class="w-8 h-8 rounded-lg hover:bg-surface-container flex items-center justify-center text-on-surface-variant" title="Edit">
                                <span class="material-symbols-outlined text-[18px]">edit</span>
                            </button>
                            <form method="POST" action="{{ route('admin.locations.toggle', $node) }}">
                                @csrf
                                <button class="w-8 h-8 rounded-lg hover:bg-surface-container flex items-center justify-center {{ $node->is_active ? 'text-primary' : 'text-outline' }}"
                                        title="{{ $node->is_active ? 'Disable' : 'Enable' }}">
                                    <span class="material-symbols-outlined text-[18px]">{{ $node->is_active ? 'toggle_on' : 'toggle_off' }}</span>
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="px-space-lg py-space-xl text-center">
                        <span class="material-symbols-outlined text-outline text-[32px]">pin_drop</span>
                        <p class="font-label-lg text-label-lg text-on-surface mt-2">এই স্তরে কিছু নেই</p>
                        <p class="font-body-sm text-body-sm text-on-surface-variant">Add the first one with the form on the right.</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-space-md">{{ $nodes->links() }}</div>

            <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant mt-space-md">
                <span class="material-symbols-outlined text-[14px] align-middle">info</span>
                ‘~’ মানে স্থানাঙ্ক আনুমানিক (জেলা কেন্দ্র) — জরিপ করা স্থান নয়। উপজেলা/ইউনিয়ন যোগ করলে সঠিক
                স্থানাঙ্ক দিলে অটো-ডিটেক্ট নির্ভুল হবে।
            </p>
        </div>

        {{-- ------------------------------------------------------- add / edit --}}
        <div class="rounded-xl bg-surface-container-lowest p-space-lg shadow-sm">
            <h2 id="locFormTitle" class="font-title-md text-title-md text-on-surface">নতুন এলাকা যোগ করুন</h2>
            <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant mb-space-md">Add a location node</p>

            <form id="locForm" method="POST" action="{{ route('admin.locations.store') }}" class="flex flex-col gap-space-sm">
                @csrf
                <input type="hidden" name="_method" id="locMethod" value="POST" disabled/>

                <label class="flex flex-col gap-1">
                    <span class="font-label-sm text-label-sm text-on-surface-variant">Level</span>
                    <select name="level" id="locLevel" required class="h-11 px-3 bg-surface-container-low rounded-lg font-body-sm text-body-sm">
                        @foreach($levels as $l)
                            <option value="{{ $l }}" @selected(old('level') === $l)>{{ ucfirst($l) }} — {{ \App\Models\Location::LABELS[$l] }}</option>
                        @endforeach
                    </select>
                </label>

                <label class="flex flex-col gap-1">
                    <span class="font-label-sm text-label-sm text-on-surface-variant">Parent (উপরে কোন এলাকা)</span>
                    <select name="parent_id" id="locParent" class="h-11 px-3 bg-surface-container-low rounded-lg font-body-sm text-body-sm">
                        <option value="">— none (top level) —</option>
                        @foreach($parentOptions as $option)
                            <option value="{{ $option['id'] }}">{{ $option['label'] }}</option>
                        @endforeach
                    </select>
                </label>

                <div class="grid grid-cols-2 gap-space-sm">
                    <label class="flex flex-col gap-1">
                        <span class="font-label-sm text-label-sm text-on-surface-variant">Name (English)</span>
                        <input name="name_en" id="locNameEn" required maxlength="80" class="h-11 px-3 bg-surface-container-low rounded-lg font-body-sm text-body-sm"/>
                    </label>
                    <label class="flex flex-col gap-1">
                        <span class="font-label-sm text-label-sm text-on-surface-variant">নাম (বাংলা)</span>
                        <input name="name_bn" id="locNameBn" required maxlength="80" class="h-11 px-3 bg-surface-container-low rounded-lg font-body-sm text-body-sm"/>
                    </label>
                </div>

                <div class="grid grid-cols-2 gap-space-sm">
                    <label class="flex flex-col gap-1">
                        <span class="font-label-sm text-label-sm text-on-surface-variant">Latitude</span>
                        <input name="latitude" id="locLat" type="number" step="0.0000001" min="-90" max="90" placeholder="23.8103"
                               class="h-11 px-3 bg-surface-container-low rounded-lg font-mono text-[13px]"/>
                    </label>
                    <label class="flex flex-col gap-1">
                        <span class="font-label-sm text-label-sm text-on-surface-variant">Longitude</span>
                        <input name="longitude" id="locLng" type="number" step="0.0000001" min="-180" max="180" placeholder="90.4125"
                               class="h-11 px-3 bg-surface-container-low rounded-lg font-mono text-[13px]"/>
                    </label>
                </div>

                <div class="grid grid-cols-2 gap-space-sm">
                    <label class="flex flex-col gap-1">
                        <span class="font-label-sm text-label-sm text-on-surface-variant">Code (optional)</span>
                        <input name="code" id="locCode" maxlength="32" class="h-11 px-3 bg-surface-container-low rounded-lg font-mono text-[13px]"/>
                    </label>
                    <label class="flex flex-col gap-1">
                        <span class="font-label-sm text-label-sm text-on-surface-variant">Order</span>
                        <input name="position" id="locPosition" type="number" min="0" max="9999" value="0"
                               class="h-11 px-3 bg-surface-container-low rounded-lg font-body-sm text-body-sm"/>
                    </label>
                </div>

                <label class="flex flex-col gap-1">
                    <span class="font-label-sm text-label-sm text-on-surface-variant">Coordinates are…</span>
                    <select name="coords_quality" id="locQuality" class="h-11 px-3 bg-surface-container-low rounded-lg font-body-sm text-body-sm">
                        <option value="exact">সঠিক (surveyed / from the map)</option>
                        <option value="approximate">আনুমানিক (around here)</option>
                    </select>
                </label>

                <label class="inline-flex items-center gap-2 font-body-sm text-body-sm text-on-surface">
                    <input type="checkbox" name="is_active" id="locActive" value="1" checked class="w-4 h-4 rounded"/>
                    চালু (visible to members)
                </label>

                <div class="flex items-center gap-2 mt-1">
                    <button class="flex-1 h-11 rounded-lg bg-primary text-on-primary font-label-lg text-label-lg" id="locSubmit">যোগ করুন</button>
                    <button type="button" onclick="resetLocationForm()" id="locCancel" class="h-11 px-space-md rounded-lg bg-surface-container text-on-surface-variant font-label-sm text-label-sm hidden">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    /* Same lesson as the member list: a row-per-grid needs fixed tracks or the headings drift. */
    .hiba-locs { display: grid; grid-template-columns: 1fr; gap: .5rem; align-items: center; }
    @media (min-width: 1024px) {
        .hiba-locs {
            /* the tree card is 2 of 3 columns at xl, so these must fit ~720px including
               the 24px side padding — otherwise the State column falls off the card */
            grid-template-columns: minmax(7rem, 1.3fr) 5.5rem minmax(5.5rem, 1fr) 2.5rem 4rem minmax(6.5rem, 1fr) 4.5rem;
        }
    }
    .hiba-locs > * { min-width: 0; }
    .hiba-locs__num { text-align: right; }
    .hiba-locs--head { display: none; }
    @media (min-width: 1024px) { .hiba-locs--head { display: grid; } }
</style>

<script>
    function editLocation(node) {
        const form = document.getElementById('locForm');
        form.action = '{{ url('/admin/locations') }}/' + node.id;

        const method = document.getElementById('locMethod');
        method.disabled = false;          // @method('PUT') only counts when the input is enabled
        method.value = 'PUT';

        document.getElementById('locLevel').value = node.level;
        document.getElementById('locParent').value = node.parent_id || '';
        document.getElementById('locNameEn').value = node.name_en || '';
        document.getElementById('locNameBn').value = node.name_bn || '';
        document.getElementById('locLat').value = node.latitude ?? '';
        document.getElementById('locLng').value = node.longitude ?? '';
        document.getElementById('locCode').value = node.code || '';
        document.getElementById('locPosition').value = node.position ?? 0;
        document.getElementById('locQuality').value = node.coords_quality || 'exact';
        document.getElementById('locActive').checked = !!node.is_active;

        document.getElementById('locFormTitle').textContent = 'এলাকা সম্পাদনা: ' + node.name_bn;
        document.getElementById('locSubmit').textContent = 'সংরক্ষণ করুন';
        document.getElementById('locCancel').classList.remove('hidden');
        form.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    function resetLocationForm() {
        const form = document.getElementById('locForm');
        form.action = '{{ route('admin.locations.store') }}';
        form.reset();
        const method = document.getElementById('locMethod');
        method.disabled = true;
        method.value = 'POST';
        document.getElementById('locFormTitle').textContent = 'নতুন এলাকা যোগ করুন';
        document.getElementById('locSubmit').textContent = 'যোগ করুন';
        document.getElementById('locCancel').classList.add('hidden');
        document.getElementById('locActive').checked = true;
    }
</script>
@endsection
