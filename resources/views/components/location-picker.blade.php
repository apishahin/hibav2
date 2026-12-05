@props([
    'name' => 'location_id',
    'chain' => [],
    'detect' => true,
])

@php
    use App\Support\LocationPicker;

    $chain = array_merge(array_fill_keys(\App\Models\Location::LEVELS, null), (array) $chain);
    $data = LocationPicker::payload();

    // The single field's starting value: the deepest node this member already has.
    $currentId = $chain['union'] ?: $chain['pourashava'] ?: $chain['upazila'] ?: $chain['district'] ?: $chain['division'];
    $current = $currentId ? \App\Models\Location::find($currentId) : null;
    $currentTitle = $current?->name_bn;
    $currentPath = $current
        ? collect($current->ancestry())->skip(1)->pluck('name_bn')->filter()->implode(' · ')
        : 'এখনো বেছে নেওয়া হয়নি';
@endphp

{{--
    ধাপ B (সংশোধিত) — একটাই ফিল্ড।
    আগের পাঁচ-সিলেক্ট ক্যাসকেড ছিল লম্বা আর ভয়ের; এখন: একটা বাটন যা খুললে সার্চ-বক্স আসে,
    অথবা সরাসরি টাইপ/লোকেশন নেওয়া। অটো-ডিটেক্ট ইউনিয়ন পর্যন্ত নামায়, আর ভুল হলে ওই একই
    বাক্সে আবার টাইপ বা বেছে নেওয়া যায়।
--}}
<div class="location-picker relative" data-initial="{{ json_encode($chain) }}">

    @once
        {{-- One copy of the tree per page; the picker reads it from here. --}}
        <script type="application/json" id="hiba-locations">@json($data)</script>
    @endonce

    <input type="hidden" name="{{ $name }}" data-lp-hidden value="{{ $currentId }}"/>
    <input type="hidden" name="latitude" data-lp-lat value=""/>
    <input type="hidden" name="longitude" data-lp-lng value=""/>

    {{-- The one visible row: where you are, and the two ways to change it. --}}
    <div class="flex items-stretch gap-space-sm">
        <button type="button" data-lp-open
                class="flex-1 min-w-0 flex items-center gap-2 h-11 px-3 rounded-lg bg-surface-container-low text-left hover:bg-surface-container-high transition-colors focus:outline-none focus:ring-2 focus:ring-primary">
            <span class="material-symbols-outlined text-primary text-[18px] shrink-0">pin_drop</span>
            <span class="min-w-0 flex-1">
                <span class="block font-body-sm text-body-sm text-on-surface truncate" data-lp-title>{{ $currentTitle ?? 'এলাকা বেছে নিন' }}</span>
                <span class="block font-bilingual-hint text-bilingual-hint text-on-surface-variant truncate" data-lp-path>{{ $currentPath }}</span>
            </span>
            <span class="material-symbols-outlined text-on-surface-variant text-[18px] shrink-0">expand_more</span>
        </button>

        @if($detect)
            <button type="button" data-lp-detect title="আমার লোকেশন নিন"
                    class="inline-flex items-center gap-1.5 h-11 px-space-sm rounded-lg bg-primary-container/25 text-primary font-label-sm text-label-sm hover:bg-primary-container/40 transition-colors shrink-0">
                <span class="material-symbols-outlined text-[18px]">my_location</span>
                <span class="hidden sm:inline">লোকেশন</span>
            </button>
        @endif
    </div>

    {{-- The panel: a search box, the live results, and (while it is open) the last few
         choices. Everything the member needs, and nothing they do not. --}}
    <div data-lp-panel class="hidden absolute z-40 left-0 right-0 mt-1 rounded-xl bg-surface-container-lowest shadow-lg border border-outline-variant/40 p-space-sm">
        <div class="relative">
            <span class="material-symbols-outlined absolute left-2.5 top-1/2 -translate-y-1/2 text-on-surface-variant text-[18px]">search</span>
            <input type="text" data-lp-search autocomplete="off" maxlength="60"
                   placeholder="এলাকা, উপজেলা বা ইউনিয়নের নাম লিখুন…"
                   class="h-10 w-full pl-9 pr-3 rounded-lg bg-surface-container-low font-body-sm text-body-sm text-on-surface placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary"/>
        </div>

        <div data-lp-results class="mt-1 max-h-64 overflow-y-auto"></div>

        <div class="flex items-center justify-between pt-1.5 mt-1 border-t border-outline-variant/40">
            <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant" data-lp-status></span>
            <button type="button" data-lp-close class="font-label-sm text-label-sm text-primary hover:underline">বন্ধ করুন</button>
        </div>
    </div>

    {{-- What auto-detect / a search produced, said out loud, with an undo. --}}
    <div data-lp-chip class="hidden mt-1.5 rounded-lg bg-primary-container/20 px-space-md py-space-xs font-label-sm text-label-sm text-on-surface">
        <div class="flex items-start gap-2">
            <span class="material-symbols-outlined text-primary text-[18px] shrink-0">check_circle</span>
            <div class="min-w-0 flex-1">
                <p data-lp-chip-text class="truncate"></p>
                <p data-lp-chip-meta class="font-bilingual-hint text-bilingual-hint text-on-surface-variant"></p>
            </div>
            <button type="button" data-lp-change class="shrink-0 font-label-sm text-label-sm text-primary hover:underline">ভুল? বদলান</button>
        </div>
    </div>
</div>

@once
<script>
/* ----------------------------------------------------------------------------
 * Location picker — ONE field, not five selects.
 *
 *  · open it and type:  a union, upazila, district or division name (বাংলা বা English)
 *  · or press লোকেশন:   the browser position goes to /locations/detect, which lands on the
 *                       deepest node that has coordinates — upazila or union
 *  · whatever it guessed is written into the field and shown in a chip that asks
 *    "ঠিক আছে?" with a "ভুল? বদলান" link back to the same search box.
 * Nothing is ever saved by a guess: the member still submits the form.
 * ------------------------------------------------------------------------- */
(function () {
    const mount = (root) => {
        if (root.dataset.lpReady) return;
        root.dataset.lpReady = '1';

        const json = document.getElementById('hiba-locations');
        if (!json) return;
        const tree = JSON.parse(json.textContent);
        const nodes = tree.nodes;

        const byId = (id) => nodes.find(n => n.id === Number(id)) || null;
        const hidden = root.querySelector('[data-lp-hidden]');
        const latIn = root.querySelector('[data-lp-lat]');
        const lngIn = root.querySelector('[data-lp-lng]');
        const title = root.querySelector('[data-lp-title]');
        const pathEl = root.querySelector('[data-lp-path]');
        const panel = root.querySelector('[data-lp-panel]');
        const search = root.querySelector('[data-lp-search]');
        const results = root.querySelector('[data-lp-results]');
        const status = root.querySelector('[data-lp-status]');
        const chip = root.querySelector('[data-lp-chip]');
        const chipText = root.querySelector('[data-lp-chip-text]');
        const chipMeta = root.querySelector('[data-lp-chip-meta]');

        const chainOf = (node) => {
            const out = { division: null, district: null, upazila: null, union: null, pourashava: null, ward: null };
            let n = node, guard = 0;
            while (n && guard++ < 8) { out[n.l] = n.id; n = byId(n.p); }
            return out;
        };

        const pathOf = (node) => {
            const parts = [];
            let n = node, guard = 0;
            while (n && guard++ < 8) { parts.push(n.bn); n = byId(n.p); }
            const rest = parts.slice(1).join(' · ');
            return rest || 'বাংলাদেশ';
        };

        function say(text) { status.textContent = text || ''; }

        function choose(node, meta, chain, ancestry) {
            if (!node) return;
            hidden.value = node.id;
            title.textContent = node.bn;
            // The server knows the full ancestry even for a union fetched on demand.
            root.dataset.chain = JSON.stringify(chain || chainOf(node));
            // `ancestry` is the parsed name trail the server sent — not the label string.
            const trail = Array.isArray(ancestry) ? ancestry : null;
            // ancestry arrives deepest-first: [সুবিল, দেবিদ্বার, কুমিল্লা, চট্টগ্রাম]
            pathEl.textContent = trail && trail.length > 1
                ? trail.slice(1).join(' · ')
                : pathOf(node);
            if (meta) {
                chipText.textContent = meta.text;
                chipMeta.textContent = meta.detail || '';
                chip.classList.remove('hidden');
            }
        }

        function render(list, emptyText) {
            results.innerHTML = '';
            if (!list.length) {
                results.innerHTML = '<p class="px-2 py-2 font-label-sm text-label-sm text-on-surface-variant">'
                    + (emptyText || 'কিছু পাওয়া যায়নি — অন্য বানানে লিখুন।') + '</p>';
                return;
            }
            list.forEach(item => {
                const b = document.createElement('button');
                b.type = 'button';
                b.className = 'w-full text-left px-2 py-2 rounded-lg hover:bg-surface-container font-label-sm text-label-sm';
                b.innerHTML = '<span class="text-on-surface">' + item.bn + '</span>'
                    + '<span class="text-on-surface-variant"> · ' + item.level + '</span>'
                    + '<span class="block text-[11px] text-on-surface-variant truncate">' + item.path + '</span>';
                b.addEventListener('click', () => {
                    const node = byId(item.id) || { id: item.id, bn: item.bn, l: item.l, p: null };
                    choose(node, { text: 'বাছা হয়েছে: ' + item.bn, detail: item.path + ' · নিশ্চিত করুন' }, item.chain, item.ancestry);
                    close();
                });
                results.appendChild(b);
            });
        }

        function open() {
            panel.classList.remove('hidden');
            search.focus();
            if (!results.childElementCount) seedList();
        }

        function close() { panel.classList.add('hidden'); }

        /**
         * Before typing: the saved choice, its parent and its siblings — so a small fix
         * (the right upazila, the wrong union) needs no search at all.
         * Unions are not in the page payload; they are fetched for this one parent.
         */
        async function seedList() {
            const current = byId(hidden.value);
            const row = (n) => ({ id: n.id, bn: n.bn, level: tree.dividers[n.l] || n.l, path: pathOf(n) });

            if (!current) {
                render(nodes.filter(n => n.p === null).map(row), 'টাইপ করে খুঁজুন।');
                return;
            }

            // The saved place first, then the places next to it: the member's own unions if
            // they picked an upazila, or an upazila's siblings if they are one level up.
            if (current.l === 'union' || current.l === 'ward') {
                const siblings = await fetchChildren(current.p);
                render(siblings.map(row).slice(0, 20), 'টাইপ করে খুঁজুন।');
                return;
            }

            const kids = nodes.filter(n => n.p === current.id);
            const sibs = nodes.filter(n => n.p === current.p);
            render([current, ...kids, ...sibs].slice(0, 14).map(row), 'টাইপ করে খুঁজুন।');
        }

        /** Unions under one upazila, fetched once and kept in memory for the page's life. */
        const childCache = new Map();
        async function fetchChildren(parentId) {
            if (childCache.has(parentId)) return childCache.get(parentId);
            try {
                const res = await fetch('/locations/children?parent=' + parentId, {
                    headers: { Accept: 'application/json' }, credentials: 'same-origin'
                });
                const rows = await res.json();
                const mapped = rows.map(r => ({ id: r.id, p: parentId, l: r.level, bn: r.bn, en: '', fetched: true }));
                // teach the in-page index, so choosing one can still walk up to its parents
                mapped.forEach(m => { if (!byId(m.id)) nodes.push(m); });
                childCache.set(parentId, mapped);
                return mapped;
            } catch (e) {
                return nodes.filter(n => n.p === parentId);
            }
        }

        let timer = null;
        search.addEventListener('input', () => {
            clearTimeout(timer);
            const term = search.value.trim();
            if (term.length < 2) { seedList(); return; }
            timer = setTimeout(async () => {
                try {
                    const res = await fetch('/locations/suggest?q=' + encodeURIComponent(term), {
                        headers: { Accept: 'application/json' }, credentials: 'same-origin'
                    });
                    const list = await res.json();
                    // keep the chain the server computed: a searched union may not be in the page tree
                    render(list.map(i => ({ id: i.id, bn: i.name_bn, level: i.level_label, path: i.path, chain: i.chain, ancestry: i.ancestry })));
                } catch (e) {
                    render([], 'খোঁজা যায়নি — আবার চেষ্টা করুন।');
                }
            }, 200);
        });

        root.querySelector('[data-lp-open]').addEventListener('click', () => {
            panel.classList.contains('hidden') ? open() : close();
        });
        root.querySelector('[data-lp-close]').addEventListener('click', close);
        root.querySelector('[data-lp-change]')?.addEventListener('click', () => {
            chip.classList.add('hidden');
            open();
        });

        // ---- browser position → deepest verified node (upazila, or the union it sits in)
        async function detect() {
            if (!navigator.geolocation) { say('এই ব্রাউজারে লোকেশন নেই — টাইপ করে বেছে নিন।'); open(); return; }

            say('লোকেশন খোঁজা হচ্ছে…');

            let pos;
            try {
                pos = await new Promise((resolve, reject) =>
                    navigator.geolocation.getCurrentPosition(resolve, reject, {
                        enableHighAccuracy: true, timeout: 8000, maximumAge: 300000,
                    }));
            } catch (e) {
                // A denied permission is not an error: the search box is the other way in.
                say('অনুমতি দেওয়া হয়নি — নিচে টাইপ করে বেছে নিন।');
                open();
                return;
            }

            const lat = pos.coords.latitude, lng = pos.coords.longitude;
            latIn.value = lat.toFixed(7);
            lngIn.value = lng.toFixed(7);

            try {
                const res = await fetch('/locations/detect?lat=' + lat + '&lng=' + lng, {
                    headers: { Accept: 'application/json' }, credentials: 'same-origin'
                });
                const data = await res.json();

                if (!data.found) { say('নিকটতম এলাকা পাওয়া যায়নি — টাইপ করে বেছে নিন।'); open(); return; }

                const node = byId(data.location_id) || { id: data.location_id, bn: data.label_bn, l: data.level, p: null };

                say('');
                choose(node, {
                    text: 'অটো-ডিটেক্ট: ' + (data.label_bn || node.bn) + (data.km_label ? ' · ' + data.km_label : ''),
                    detail: (data.quality_label || '') + (data.hub ? ' · নিকটতম হাব: ' + data.hub.name : '')
                        + (data.level === 'union' ? ' · ইউনিয়ন পর্যন্ত মিলেছে' : ' · ' + (tree.dividers[data.level] || data.level) + ' পর্যন্ত মিলেছে'),
                }, data.chain, data.ancestry);
                close();
            } catch (e) {
                say('লোকেশন মেলানো যায়নি — টাইপ করে বেছে নিন।');
                open();
            }
        }

        root.querySelector('[data-lp-detect]')?.addEventListener('click', detect);

        document.addEventListener('click', (e) => {
            if (!root.contains(e.target)) close();
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') close();
        });
    };

    document.querySelectorAll('.location-picker').forEach(mount);
})();
</script>
@endonce
