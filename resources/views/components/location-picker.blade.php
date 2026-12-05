@props([
    'name' => 'location_id',
    'chain' => [],
    'compact' => false,
    'detect' => true,
])

@php
    use App\Support\LocationPicker;
    $chain = array_merge(array_fill_keys(\App\Models\Location::LEVELS, null), (array) $chain);
    $data = LocationPicker::payload();
    $defaultDivision = $data['defaults']['division'] ?? null;
    // Which value each select should start on. 'local' is a union OR a pourashava, so it
    // reads back whichever of the two the saved node actually is.
    $initial = [
        'division' => $chain['division'] ?: $defaultDivision,
        'district' => $chain['district'],
        'upazila' => $chain['upazila'],
        'local' => $chain['union'] ?: $chain['pourashava'],
        'ward' => $chain['ward'],
    ];
@endphp

<div class="location-picker flex flex-col gap-space-sm"
     data-default-division="{{ $defaultDivision }}"
     data-initial="{{ json_encode($initial) }}"
     data-detect-mode="{{ $data['detect'] }}"
     data-unit="{{ $data['unit'] }}">

    @once
        {{-- One copy of the tree per page, read by every picker on it. --}}
        <script type="application/json" id="hiba-locations">@json($data)</script>
    @endonce

    {{-- 1 · the cascade. Each select is filled from the JSON tree, never from inline options,
           so one seam serves gift post, gift edit, profile and sign-up. --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-sm">
        <label class="flex flex-col gap-1">
            <span class="font-label-sm text-label-sm text-on-surface-variant">বিভাগ (Division)</span>
            <select class="lp-select h-11 w-full rounded-lg bg-surface-container-low px-3 font-body-sm text-body-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary shadow-inner"
                    data-lp="division" data-levels="division" aria-label="Division">
                <option value="">— বেছে নিন —</option>
            </select>
        </label>

        <label class="flex flex-col gap-1">
            <span class="font-label-sm text-label-sm text-on-surface-variant">জেলা (District)</span>
            <select class="lp-select h-11 w-full rounded-lg bg-surface-container-low px-3 font-body-sm text-body-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary shadow-inner"
                    data-lp="district" data-levels="district" aria-label="District" disabled>
                <option value="">— বেছে নিন —</option>
            </select>
        </label>

        <label class="flex flex-col gap-1">
            <span class="font-label-sm text-label-sm text-on-surface-variant">উপজেলা (Upazila)</span>
            <select class="lp-select h-11 w-full rounded-lg bg-surface-container-low px-3 font-body-sm text-body-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary shadow-inner"
                    data-lp="upazila" data-levels="upazila" aria-label="Upazila" disabled>
                <option value="">— বেছে নিন —</option>
            </select>
        </label>

        <label class="flex flex-col gap-1">
            <span class="font-label-sm text-label-sm text-on-surface-variant">ইউনিয়ন / পৌরসভা</span>
            <select class="lp-select h-11 w-full rounded-lg bg-surface-container-low px-3 font-body-sm text-body-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary shadow-inner"
                    data-lp="local" data-levels="union,pourashava" aria-label="Union or pourashava" disabled>
                <option value="">— বেছে নিন —</option>
            </select>
        </label>
    </div>

    {{-- The hidden field the server validates. Set by the JS to the deepest level chosen. --}}
    <input type="hidden" name="{{ $name }}" value="{{ $initial['ward'] ?: ($initial['local'] ?: ($initial['upazila'] ?: ($initial['district'] ?: $initial['division']))) }}"/>

    {{-- 2 · auto-detect: browser position → nearest tree node, shown for confirmation --}}
    @if($detect)
        <div class="flex flex-wrap items-center gap-space-sm">
            <button type="button" data-lp-detect
                    class="inline-flex items-center gap-1.5 h-9 px-space-sm rounded-lg bg-primary-container/25 text-primary font-label-sm text-label-sm hover:bg-primary-container/40 transition-colors">
                <span class="material-symbols-outlined text-[16px]">my_location</span>
                আমার লোকেশন নিন
            </button>
            <button type="button" data-lp-clear
                    class="inline-flex items-center gap-1.5 h-9 px-space-sm rounded-lg bg-surface-container text-on-surface-variant font-label-sm text-label-sm hover:bg-surface-container-high">
                <span class="material-symbols-outlined text-[16px]">close</span>
                মুছে ফেলুন
            </button>
            <span data-lp-status class="font-bilingual-hint text-bilingual-hint text-on-surface-variant"></span>
        </div>

        {{-- The confirmation chip: what was detected, how accurate, and a question mark. It is
             never a silently saved guess — the member still presses Publish. --}}
        <div data-lp-chip class="hidden rounded-lg bg-surface-container px-space-md py-space-xs font-label-sm text-label-sm text-on-surface">
            <div class="flex items-start gap-2">
                <span class="material-symbols-outlined text-primary text-[18px] shrink-0">pin_drop</span>
                <div class="min-w-0">
                    <p data-lp-chip-text class="truncate"></p>
                    <p data-lp-chip-meta class="font-bilingual-hint text-bilingual-hint text-on-surface-variant"></p>
                </div>
                <button type="button" data-lp-chip-dismiss class="ml-auto text-on-surface-variant hover:text-on-surface shrink-0" aria-label="Dismiss">
                    <span class="material-symbols-outlined text-[16px]">close</span>
                </button>
            </div>
        </div>
    @endif

    {{-- 3 · type an area name instead of hunting the tree --}}
    <label class="flex flex-col gap-1">
        <span class="font-label-sm text-label-sm text-on-surface-variant">এলাকার নাম লিখে খুঁজুন (সাজেশন)</span>
        <input type="text" data-lp-search autocomplete="off" maxlength="60"
               placeholder="যেমন: ধানমন্ডি / Mirpur / Sylhet"
               class="h-11 w-full rounded-lg bg-surface-container-low px-3 font-body-sm text-body-sm text-on-surface placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary shadow-inner"/>
    </label>
    <div data-lp-results class="hidden rounded-lg bg-surface-container-lowest shadow-sm border border-outline-variant/40 max-h-56 overflow-y-auto"></div>

    {{-- Coordinates travel with the form so the server can store them; they are never printed back. --}}
    <input type="hidden" name="latitude" data-lp-lat value=""/>
    <input type="hidden" name="longitude" data-lp-lng value=""/>
</div>

@once
<script>
/* ----------------------------------------------------------------------------
 * Location picker — one implementation for every "area" field in Hiba.
 *
 * Three independent ways to fill it (decision 5.1): the cascade by hand, the
 * browser's position, or a typed name. None of them saves anything: the hidden
 * input carries the deepest node chosen and the server validates it.
 * ------------------------------------------------------------------------- */
(function () {
    const mount = (root) => {
        if (root.dataset.lpReady) return;
        root.dataset.lpReady = '1';

        const json = document.getElementById('hiba-locations');
        if (!json) return;
        const tree = JSON.parse(json.textContent);
        const nodes = tree.nodes;

        const sel = (k) => root.querySelector('[data-lp="' + k + '"]');
        const hidden = root.querySelector('input[name="location_id"]');
        const latIn = root.querySelector('[data-lp-lat]');
        const lngIn = root.querySelector('[data-lp-lng]');
        const status = root.querySelector('[data-lp-status]');
        const chip = root.querySelector('[data-lp-chip]');
        const chipText = root.querySelector('[data-lp-chip-text]');
        const chipMeta = root.querySelector('[data-lp-chip-meta]');
        const search = root.querySelector('[data-lp-search]');
        const results = root.querySelector('[data-lp-results]');
        const unit = root.dataset.unit || 'km';
        const parents = { division: null, district: 'division', upazila: 'district', local: 'upazila', ward: 'local' };
        const levelsOf = { division: ['division'], district: ['district'], upazila: ['upazila'], local: ['union', 'pourashava'], ward: ['ward'] };

        const byId = (id) => nodes.find(n => n.id === Number(id)) || null;
        // A child select is empty until its parent has a value — no "all upazilas in
        // Bangladesh" list, and no silently defaulting to another district's unions.
        const kids = (parentId, key) => {
            if (parentId === null) return nodes.filter(n => n.p === null && levelsOf[key].includes(n.l));
            if (parentId === '' || parentId === undefined) return [];
            return nodes.filter(n => Number(n.p) === Number(parentId) && levelsOf[key].includes(n.l));
        };

        function fill(key, parentId, selected) {
            const el = sel(key);
            if (!el) return;
            const list = kids(parentId, key);
            el.innerHTML = '<option value="">— বেছে নিন —</option>';
            list.forEach(n => {
                const o = document.createElement('option');
                o.value = n.id;
                o.textContent = n.bn;
                // 'approx' is a property of the coordinates, not of the place — a title,
                // not a character glued to the name.
                o.title = n.lat ? (n.q === 'approximate' ? 'স্থানাঙ্ক আনুমানিক' : 'সঠিক স্থানাঙ্ক') : 'স্থানাঙ্ক নেই';
                el.appendChild(o);
            });
            el.disabled = list.length === 0;
            if (selected && list.some(n => n.id === Number(selected))) {
                el.value = String(selected);
            } else {
                el.value = '';
            }
        }

        /** After each change: refill children, and let the hidden input follow the deepest pick. */
        function cascade(fromKey) {
            const order = ['division', 'district', 'upazila', 'local', 'ward'];
            for (let i = order.indexOf(fromKey) + 1; i < order.length; i++) {
                fill(order[i], sel(order[i - 1]).value, null);
            }
            syncHidden();
        }

        function deepest() {
            const order = ['ward', 'local', 'upazila', 'district', 'division'];
            for (const k of order) {
                const el = sel(k);
                if (el && el.value) return Number(el.value);
            }
            return '';
        }

        function syncHidden() {
            if (!hidden) return;
            hidden.value = deepest();
        }

        function setChain(chain) {
            chain = chain || {};
            fill('division', null, chain.division);
            fill('district', sel('division').value, chain.district);
            fill('upazila', sel('district').value, chain.upazila);
            fill('local', sel('upazila').value, chain.union || chain.pourashava);
            fill('ward', sel('local').value, chain.ward);
            syncHidden();
        }

        function showChip(text, meta) {
            if (!chip) return;
            chipText.textContent = text;
            chipMeta.textContent = meta || '';
            chip.classList.remove('hidden');
        }

        function say(text) {
            if (status) status.textContent = text || '';
        }

        // ---- 1. hand selection
        Object.keys(parents).forEach(key => {
            const el = sel(key);
            if (!el) return;
            el.addEventListener('change', () => cascade(key));
        });

        // ---- 2. browser position
        const detectBtn = root.querySelector('[data-lp-detect]');
        if (detectBtn) {
            detectBtn.addEventListener('click', () => {
                if (!navigator.geolocation) { say('এই ব্রাউজারে লোকেশন সাপোর্ট নেই — হাতে বেছে নিন।'); return; }
                say('লোকেশন খোঁজা হচ্ছে…');
                navigator.geolocation.getCurrentPosition(async (pos) => {
                    const lat = pos.coords.latitude, lng = pos.coords.longitude;
                    if (latIn) latIn.value = lat.toFixed(7);
                    if (lngIn) lngIn.value = lng.toFixed(7);
                    try {
                        const res = await fetch('/locations/detect?lat=' + lat + '&lng=' + lng, {
                            headers: { 'Accept': 'application/json' }, credentials: 'same-origin'
                        });
                        const data = await res.json();
                        if (!data.found) {
                            say('নিকটতম এলাকা পাওয়া যায়নি — হাতে বেছে নিন।');
                            return;
                        }
                        setChain(data.chain);
                        say('');
                        // km_label already carries its unit ("২.৩ কিমি"), so never append one twice
                        const km = data.km_label ? ' · ' + data.km_label : '';
                        showChip(
                            'অটো-ডিটেক্ট: ' + (data.label || '') + km + ' — ঠিক আছে?',
                            data.quality_label + (data.hub ? ' · নিকটতম হাব: ' + data.hub.name + ' (' + data.hub.km_label + ')' : '')
                        );
                    } catch (e) {
                        say('লোকেশন মেলানো যায়নি — হাতে বেছে নিন।');
                    }
                }, () => {
                    // A denied permission is not an error: the manual cascade is right there.
                    say('অনুমতি দেওয়া হয়নি — হাতে বেছে নিন।');
                }, { enableHighAccuracy: false, timeout: 8000, maximumAge: 600000 });
            });
        }

        const clearBtn = root.querySelector('[data-lp-clear]');
        if (clearBtn) clearBtn.addEventListener('click', () => {
            if (latIn) latIn.value = '';
            if (lngIn) lngIn.value = '';
            if (chip) chip.classList.add('hidden');
            say('');
            setChain({ division: root.dataset.defaultDivision, district: null, upazila: null, union: null, ward: null });
        });

        const dismiss = root.querySelector('[data-lp-chip-dismiss]');
        if (dismiss) dismiss.addEventListener('click', () => chip.classList.add('hidden'));

        // ---- 3. typed name → tree nodes
        let timer = null;
        if (search && results) {
            const close = () => { results.classList.add('hidden'); results.innerHTML = ''; };
            search.addEventListener('input', () => {
                clearTimeout(timer);
                const term = search.value.trim();
                if (term.length < 2) { close(); return; }
                timer = setTimeout(async () => {
                    const res = await fetch('/locations/suggest?q=' + encodeURIComponent(term), {
                        headers: { 'Accept': 'application/json' }, credentials: 'same-origin'
                    });
                    const list = await res.json();
                    results.innerHTML = '';
                    if (!list.length) {
                        results.innerHTML = '<p class="px-3 py-2 font-label-sm text-label-sm text-on-surface-variant">কিছু পাওয়া যায়নি — উপরের তালিকা থেকে বেছে নিন।</p>';
                        results.classList.remove('hidden');
                        return;
                    }
                    list.forEach(item => {
                        const b = document.createElement('button');
                        b.type = 'button';
                        b.className = 'block w-full text-left px-3 py-2 hover:bg-surface-container font-label-sm text-label-sm';
                        b.innerHTML = '<span class="text-on-surface">' + item.name_bn + '</span>'
                            + '<span class="text-on-surface-variant"> · ' + item.level_label + '</span>'
                            + '<span class="block text-[11px] text-on-surface-variant">' + item.path + '</span>';
                        b.addEventListener('click', () => {
                            setChain(item.chain);
                            showChip('এলাকা বাছা হয়েছে: ' + item.path, item.level_label + ' · নিশ্চিত করুন');
                            search.value = '';
                            close();
                        });
                        results.appendChild(b);
                    });
                    results.classList.remove('hidden');
                }, 220);
            });
            document.addEventListener('click', (e) => { if (!root.contains(e.target)) close(); });
        }

        // ---- initial state (a saved listing, a member, or the steward's default division)
        let start = {};
        try { start = JSON.parse(root.dataset.initial || '{}'); } catch (e) { start = {}; }
        setChain(start);
    };

    document.querySelectorAll('.location-picker').forEach(mount);
})();
</script>
@endonce
