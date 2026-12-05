@props([
    'name' => 'location_id',
    'chain' => [],
    'detect' => true,
    // Where the browser position lands. A screen that already has its own latitude /
    // longitude fields (the hub editor) passes different names so the two never collide.
    'latName' => 'latitude',
    'lngName' => 'longitude',
])

@php
    use App\Support\LocationPicker;

    $chain = array_merge(array_fill_keys(\App\Models\Location::LEVELS, null), (array) $chain);
    $data = LocationPicker::payload();

    // The deepest level the saved value actually sits on — the cascade fills up to it.
    $initial = [
        'division' => $chain['division'],
        'district' => $chain['district'],
        'upazila' => $chain['upazila'],
        'local' => $chain['union'] ?: $chain['pourashava'],
    ];
    $currentId = $initial['local'] ?: ($initial['upazila'] ?: ($initial['district'] ?: $initial['division']));
@endphp

{{--
    ধাপ B — the cascade every screen uses: বিভাগ → জেলা → উপজেলা → ইউনিয়ন / পৌরসভা.

    Design decisions, in order of importance:
      · every step is instant — the whole tree comes with the page, so choosing a district
        fills the upazila list with no request, no spinner, no waiting on a phone network;
      · a select that cannot apply is disabled and says why ("এই উপজেলায় ইউনিয়ন নেই — ধানমন্ডি
        সরাসরি বেছে নেওয়া হয়েছে"), instead of silently offering an empty list;
      · auto-detect is a shortcut that fills the same four selects, not a separate way to set
        the location — and the member can always change any step after it.
--}}
<div class="location-picker"
     data-initial="{{ json_encode($initial) }}"
     data-unit="{{ $data['unit'] }}"
     data-node="{{ \App\Support\LocationPicker::nodeFor($chain) ?: '' }}">

    @once
        <script type="application/json" id="hiba-locations">@json($data)</script>
    @endonce

    <input type="hidden" name="{{ $name }}" data-lp-hidden value="{{ $currentId }}"/>
    <input type="hidden" name="{{ $latName }}" data-lp-lat value=""/>
    <input type="hidden" name="{{ $lngName }}" data-lp-lng value=""/>

    {{-- The cascade: two columns on a phone, four across on a desktop. --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-space-sm">
        @foreach([
            ['division', 'বিভাগ', 'Division'],
            ['district', 'জেলা', 'District'],
            ['upazila', 'উপজেলা', 'Upazila'],
            ['local', 'ইউনিয়ন / পৌরসভা', 'Union / Pourashava'],
        ] as [$key, $bn, $en])
            <label class="flex flex-col gap-1 min-w-0">
                <span class="font-label-sm text-label-sm text-on-surface-variant truncate" title="{{ $en }}">{{ $bn }}</span>
                <select data-lp="{{ $key }}"
                        aria-label="{{ $en }}"
                        class="h-11 w-full rounded-lg bg-surface-container-low px-2.5 font-body-sm text-body-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary disabled:opacity-60 disabled:cursor-not-allowed">
                    <option value="">—</option>
                </select>
            </label>
        @endforeach
    </div>

    {{-- The one-line summary + the shortcut, on the same row so the block stays short. --}}
    <div class="mt-space-sm flex flex-wrap items-center gap-space-sm">
        <p class="flex-1 min-w-[12rem] font-bilingual-hint text-bilingual-hint text-on-surface-variant flex items-center gap-1.5" data-lp-summary>
            <span class="material-symbols-outlined text-[14px]">pin_drop</span>
            <span data-lp-summary-text>এলাকা বেছে নিন</span>
        </p>

        @if($detect)
            <button type="button" data-lp-detect
                    class="inline-flex items-center gap-1.5 h-9 px-space-sm rounded-lg bg-primary-container/25 text-primary font-label-sm text-label-sm hover:bg-primary-container/40 transition-colors">
                <span class="material-symbols-outlined text-[16px]">my_location</span>
                আমার লোকেশন নিন
            </button>
        @endif

        {{-- Shown only after auto-detect: "ঠিক আছে / বদলান" is a confirmation of a guess,
             not a button that belongs on a form the member filled in by hand. `display:none`
             inline, because `hidden` next to `inline-flex` loses the cascade. --}}
        <button type="button" data-lp-change style="display:none"
                class="items-center gap-1.5 h-9 px-space-sm rounded-lg bg-surface-container text-on-surface-variant font-label-sm text-label-sm hover:bg-surface-container-high">
            <span class="material-symbols-outlined text-[16px]">edit</span>
            ঠিক আছে / বদলান
        </button>
    </div>

    <div data-lp-note class="hidden mt-1 rounded-lg bg-surface-container px-space-md py-space-xs font-bilingual-hint text-bilingual-hint text-on-surface-variant">
        <p data-lp-note-loc></p>
        <p data-lp-note-geo></p>
    </div>
</div>

@once
<script>
/* ----------------------------------------------------------------------------
 * Location cascade — বিভাগ → জেলা → উপজেলা → ইউনিয়ন / পৌরসভা
 *
 * Every list is built from the tree already in the page, so a step change is a synchronous
 * loop over an in-memory array: no fetch, no spinner, nothing to wait for. 5,129 nodes are
 * filtered in a few milliseconds, which is why typing and selecting both feel instant.
 *
 * When an upazila has no union (Dhanmondi, Mirpur, Sylhet Sadar — the metro thanas), the
 * fourth select is disabled and the panel says so in words, instead of showing a blank list
 * that looks broken.
 * ------------------------------------------------------------------------- */
(function () {
    const mount = (root) => {
        if (root.dataset.lpReady) return;
        root.dataset.lpReady = '1';

        const json = document.getElementById('hiba-locations');
        if (!json) return;

        const tree = JSON.parse(json.textContent);
        const LEVELS = tree.levels;          // ['division','district',…]
        const NODES = tree.nodes;            // [id, parent, levelIndex, bn, en]

        // The hub block next door needs the same table to walk up the parents, and the
        // coarse centres so it can measure a hub against the area just chosen. Shared once.
        window.__hibaLocations = NODES;
        window.__hibaCentres = tree.centres || {};
        window.__hibaUnit = tree.unit || 'km';

        // Index once: parent id → rows, and id → row. Two linear passes, a few ms.
        const children = new Map();
        const byId = new Map();
        for (const row of NODES) {
            byId.set(row[0], row);
            const key = row[1] === null ? 0 : row[1];
            if (!children.has(key)) children.set(key, []);
            children.get(key).push(row);
        }

        /** "সুবিল — দেবিদ্বার": a union repeats its upazila, so two "সদর"s cannot be confused. */
        const labelOf = (row) => {
            const level = LEVELS[row[2]];
            if (level === 'union' || level === 'pourashava' || level === 'ward') {
                const parent = row[1] ? byId.get(row[1]) : null;
                if (parent) return row[3] + ' — ' + parent[3];
            }
            return row[3];
        };

        const sel = (key) => root.querySelector('[data-lp="' + key + '"]');
        const hidden = root.querySelector('[data-lp-hidden]');
        const latIn = root.querySelector('[data-lp-lat]');
        const lngIn = root.querySelector('[data-lp-lng]');
        const summary = root.querySelector('[data-lp-summary-text]');
        const note = root.querySelector('[data-lp-note]');
        const noteLoc = root.querySelector('[data-lp-note-loc]');
        const noteGeo = root.querySelector('[data-lp-note-geo]');
        const changeBtn = root.querySelector('[data-lp-change]');
        const order = ['division', 'district', 'upazila', 'local'];

        /** Two independent facts can be true at once: where the cascade landed, and what
         *  auto-detect matched. They get a line each instead of overwriting one another. */
        function renderNote() {
            const loc = (noteLoc.textContent || '').trim();
            const geo = (noteGeo.textContent || '').trim();
            noteLoc.classList.toggle('hidden', !loc);
            noteGeo.classList.toggle('hidden', !geo);
            note.classList.toggle('hidden', !loc && !geo);
        }

        /** Rows for one select: the children of its parent, at the levels it may hold. */
        function rowsFor(key, parentId) {
            // select values are strings; the tree's ids are numbers — compare as numbers
            const key2 = parentId === null || parentId === '' ? 0 : Number(parentId);
            const all = children.get(key2) || [];
            if (key === 'local') return all.filter(r => LEVELS[r[2]] === 'union' || LEVELS[r[2]] === 'pourashava');
            return all.filter(r => LEVELS[r[2]] === key);
        }

        /**
         * Fill one select. `selected` is the value to keep if it is still a valid child.
         * A select with nothing to offer is disabled and left empty — never silently dropped.
         */
        function fill(key, parentId, selected) {
            const el = sel(key);
            const rows = rowsFor(key, parentId);

            el.innerHTML = '';
            const blank = document.createElement('option');
            blank.value = '';
            // Say why the list is empty — a bare "—" reads like a loading failure.
            blank.textContent = rows.length ? '—' : (parentId ? 'ইউনিয়ন নেই' : 'আগে উপজেলা বাছুন');
            el.appendChild(blank);

            for (const row of rows) {
                const opt = document.createElement('option');
                opt.value = row[0];
                opt.textContent = labelOf(row);
                el.appendChild(opt);
            }

            el.disabled = rows.length === 0;
            el.value = selected && rows.some(r => String(r[0]) === String(selected)) ? String(selected) : '';

            return rows.length;
        }

        /**
         * Rebuild every level below `from`, keeping the value the member just chose in
         * `from` itself, then refresh the hidden field and the summary.
         */
        function cascade(from) {
            const keep = sel(from) ? sel(from).value : null;

            // Walk down from the level that changed, keeping its own value, and stop at the
            // first level that has nothing selected — everything below it is then empty.
            const start = Math.max(1, order.indexOf(from));
            for (let i = start; i < order.length; i++) {
                const key = order[i];
                const parent = sel(order[i - 1]).value || null;
                fill(key, parent, order[i] === from ? keep : null);

                // when the changed level itself is empty, nothing below can exist
                if (!sel(key).value) {
                    for (let j = i + 1; j < order.length; j++) fill(order[j], null, null);
                    break;
                }
            }
            sync();
        }

        function deepest() {
            for (let i = order.length - 1; i >= 0; i--) {
                const value = sel(order[i]).value;
                if (value) return Number(value);
            }
            return '';
        }

        function sync() {
            const id = deepest();
            hidden.value = id || '';

            const row = id ? byId.get(id) : null;
            if (!row) {
                summary.textContent = 'এলাকা বেছে নিন';
                document.dispatchEvent(new CustomEvent('hiba:location-changed', {
                    detail: { id: null, root: root, label: '' },
                }));
                return;
            }

            // Whoever else is listening (the safe-hub block) gets the same news, in one event.
            document.dispatchEvent(new CustomEvent('hiba:location-changed', {
                detail: { id: id || null, root: root, label: id ? summary.textContent : '' },
            }));

            // A selected upazila with no union of its own: say so once, plainly.
            const upazila = sel('upazila').value;
            const localEmpty = sel('local').disabled;
            const chain = [];
            let cur = row;
            let guard = 0;
            while (cur && guard++ < 6) { chain.unshift(cur[3]); cur = cur[1] ? byId.get(cur[1]) : null; }
            summary.textContent = chain.join(' · ');

            const upazilaRow = upazila ? byId.get(Number(upazila)) : null;
            const upazilaName = upazilaRow ? upazilaRow[3] : '';

            noteLoc.textContent = (upazila && localEmpty)
                ? 'এই উপজেলায় ইউনিয়ন নেই (শহরের থানা) — ' + upazilaName + ' সরাসরি বেছে নেওয়া হয়েছে।'
                : '';
            renderNote();
        }

        // ---- hand selection: each step refills what is below it, immediately
        order.forEach((key) => {
            sel(key).addEventListener('change', () => cascade(key));
        });

        /** Apply a server-side chain ({division: 1, district: 2, …}) to the four selects. */
        function applyChain(chain) {
            fill('division', null, chain?.division);
            fill('district', sel('division').value, chain?.district);
            fill('upazila', sel('district').value, chain?.upazila);
            fill('local', sel('upazila').value, chain?.union || chain?.pourashava);
            sync();
        }

        // ---- the shortcut: browser position → the same four selects
        root.querySelector('[data-lp-detect]')?.addEventListener('click', async () => {
            if (!navigator.geolocation) { noteGeo.textContent = 'এই ব্রাউজারে লোকেশন নেই — উপরে বেছে নিন।'; renderNote(); return; }

            summary.textContent = 'লোকেশন খোঁজা হচ্ছে…';

            let pos;
            try {
                pos = await new Promise((resolve, reject) =>
                    navigator.geolocation.getCurrentPosition(resolve, reject, {
                        enableHighAccuracy: true, timeout: 8000, maximumAge: 300000,
                    }));
            } catch (e) {
                summary.textContent = 'অনুমতি দেওয়া হয়নি — উপরে হাতে বেছে নিন।';
                return;
            }

            latIn.value = pos.coords.latitude.toFixed(7);
            lngIn.value = pos.coords.longitude.toFixed(7);

            try {
                const res = await fetch('/locations/detect?lat=' + latIn.value + '&lng=' + lngIn.value, {
                    headers: { Accept: 'application/json' }, credentials: 'same-origin',
                });
                const data = await res.json();
                if (!data.found) { summary.textContent = 'নিকটতম এলাকা পাওয়া যায়নি — উপরে বেছে নিন।'; return; }

                applyChain(data.chain);
                summary.textContent = 'অটো-ডিটেক্ট: ' + (data.label || summary.textContent)
                    + (data.km_label ? ' · ' + data.km_label : '');
                noteGeo.textContent = (data.quality_label || '') + (data.hub ? ' · নিকটতম হাব: ' + data.hub.name : '')
                    + ' — ভুল হলে উপরের যেকোনো ঘর বদলাতে পারবেন।';
                renderNote();
                if (changeBtn) changeBtn.style.display = 'inline-flex';
            } catch (e) {
                summary.textContent = 'লোকেশন মেলানো যায়নি — উপরে বেছে নিন।';
            }
        });

        // The "ঠিক আছে / বদলান" chip simply puts the cursor back into the cascade.
        changeBtn?.addEventListener('click', () => {
            changeBtn.style.display = 'none';
            (sel('division').disabled ? sel('upazila') : sel('division')).focus();
        });

        // ---- initial state: the saved listing/member location, or the steward's default
        let start = {};
        try { start = JSON.parse(root.dataset.initial || '{}'); } catch (e) { start = {}; }
        applyChain(start);
    };

    document.querySelectorAll('.location-picker').forEach(mount);
})();
</script>
@endonce
