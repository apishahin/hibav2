@props([
    'name' => 'safe_hub_id',
    'payload' => [],
    'selected' => null,
    'required' => true,
    // The area the surrounding form is about. Passed explicitly because a plan screen has no
    // cascade of its own: the gift's own node is the only area there is.
    'node' => null,
])

@php
    use App\Support\Hubs;

    $options = $payload['options'] ?? [];
    $current = $selected ?? ($payload['suggested'] ?? null);
    $first = collect($options)->firstWhere('id', (int) $current) ?: ($options[0] ?? null);
    $unit = \App\Models\AdminSetting::remembered('location.distance_unit', 'km');
@endphp

{{--
    ধাপ B2 — the safe hub, chosen for the member but never chosen *instead of* them.

    The cascade next door knows the area; this block knows which hub serves it. When the
    area changes, the hub list is rebuilt from the payload already in the page and the
    nearest one is pre-selected — instant, no request, no spinner.

    Two ordering rules, in order:
      1. hubs that serve the chosen area (their node is the node itself or one of its
         parents — a hub on the district serves every union in it);
      2. then every other active hub, at the bottom, each marked "এলাকার বাইরে".

    An empty select would look like a broken screen and inventing a hub would be worse, so
    the far hubs stay visible with their real distance instead of being hidden.
--}}
<div class="hub-picker" data-lp-hub-root data-node="{{ $node ?? $payload['node'] ?? '' }}">
    <label class="flex flex-col gap-1">
        <span class="font-label-sm text-label-sm text-on-surface-variant">নিরাপদ হাব (Safe Hub) {{ $required ? '*' : '' }}</span>
        <select name="{{ $name }}" data-hub-select @if($required) required @endif
                class="h-11 w-full rounded-lg bg-surface-container-low px-3 font-body-sm text-body-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary">
            @forelse($options as $option)
                <option value="{{ $option['id'] }}"
                        data-node="{{ $option['node_id'] }}" data-lat="{{ $option['lat'] }}" data-lng="{{ $option['lng'] }}"
                        @selected((int) ($first['id'] ?? 0) === (int) $option['id'])>
                    {{ $option['label'] }}@if($option['km_label']) · {{ $option['km_label'] }}@endif{{ $option['why'] === 'other' ? ' (এলাকার বাইরে)' : '' }}
                </option>
            @empty
                <option value="">কোনো হাব নেই</option>
            @endforelse
        </select>
    </label>

    {{-- Why this hub, and how sure the distance is. Two facts, two lines, never merged. --}}
    <div class="mt-1 rounded-lg bg-surface-container px-space-md py-space-xs font-bilingual-hint text-bilingual-hint text-on-surface-variant">
        <p data-hub-why>{{ $first ? Hubs::whyLabel($first, $unit) : 'কোনো হাব নেই — স্টুয়ার্ডকে জানান।' }}</p>
        <p data-hub-origin>{{ $payload['origin_label'] ?? '' }}</p>
    </div>

    @unless(count($options))
        <p class="mt-1 font-bilingual-hint text-bilingual-hint text-error">
            এই মুহূর্তে কোনো হাব চালু নেই। উপহার প্রকাশ করা যাবে না — স্টুয়ার্ড হাব যোগ করলেই পাবেন।
        </p>
    @endunless
</div>

@once
<script>
/* ----------------------------------------------------------------------------
 * Safe hub picker — the hub follows the area, the member keeps the last word.
 *
 * The server renders the list once, ordered for the default area. After that everything runs
 * from the payload already in the page: the cascade fires `hiba:location-changed`, and this
 * block re-scores the hubs it has. No request, no spinner — the same rule the cascade obeys.
 *
 * Distance comes from the coarse centres shipped with the tree (division / district /
 * upazila), so it is labelled "আনুমানিক" rather than presented as a surveyed measurement.
 * ------------------------------------------------------------------------- */
(function () {
    // Straight-line km between two coordinates; the same formula the server uses.
    const km = (a, b, c, d) => {
        const R = 6371, rad = Math.PI / 180;
        const dLat = (c - a) * rad, dLng = (d - b) * rad;
        const h = Math.sin(dLat / 2) ** 2
            + Math.cos(a * rad) * Math.cos(c * rad) * Math.sin(dLng / 2) ** 2;
        return Math.round(2 * R * Math.asin(Math.sqrt(h)) * 100) / 100;
    };

    // The hub payload travels in the same JSON blob as the tree, as a separate top-level key.
    const payloadOf = () => {
        const el = document.getElementById('hiba-locations');
        if (!el) return [];
        try { return (JSON.parse(el.textContent).hubs) || []; } catch (e) { return []; }
    };

    const mount = (root) => {
        if (root.dataset.hubReady) return;
        root.dataset.hubReady = '1';

        const select = root.querySelector('[data-hub-select]');
        const why = root.querySelector('[data-hub-why]');
        const origin = root.querySelector('[data-hub-origin]');

        // Rows come from the JSON payload (exact strings), never from parsing rendered text —
        // the option label already ends in " · 0.3 km", and re-parsing it produced "0.3 km · 0.3 km".
        const HUBS = payloadOf();
        const rows = (HUBS.length ? HUBS : [...select.options].filter(o => o.value).map(o => ({
            id: Number(o.value),
            node_id: o.dataset.node ? Number(o.dataset.node) : null,
            lat: o.dataset.lat ? Number(o.dataset.lat) : null,
            lng: o.dataset.lng ? Number(o.dataset.lng) : null,
            label: o.textContent.trim(),
            why: null,
        }))).map(o => ({
            id: Number(o.id),
            node: o.node_id !== null && o.node_id !== undefined ? Number(o.node_id) : null,
            lat: o.lat !== null && o.lat !== undefined ? Number(o.lat) : null,
            lng: o.lng !== null && o.lng !== undefined ? Number(o.lng) : null,
            label: o.label,
        }));

        // Boot rows carry the area the server ordered for; keep it until the member changes it.
        let chosen = select.value ? Number(select.value) : null;
        // Did the member pick this hub themselves, or is it the one we offered? Only a hand
        // pick survives an area change — a suggestion should follow the area instead.
        let touched = false;
        let bootNode = root.dataset.node ? Number(root.dataset.node) : null;

        const unit = (window.__hibaUnit || 'km');
        const format = (k) => {
            if (k === null || k === undefined) return null;
            const value = unit === 'mi' ? k * 0.621371 : k;
            return value.toFixed(1) + ' ' + (unit === 'mi' ? 'mi' : 'km');
        };

        /**
         * Does this hub serve the chosen area? True when the hub sits in the area or one of
         * its parents, and also when the area is a parent of the hub (a member who chose only
         * "ঢাকা district" is still served by the Dhanmondi hub — it is inside their district).
         * Mirrors Hubs::serves on the server; the two must agree or the screen would reorder
         * itself on the first paint.
         */
        const serves = (area, hubNode) => {
            if (area.chain.includes(Number(hubNode))) return true;
            const byId = new Map((window.__hibaLocations || []).map(r => [r[0], r]));
            let id = Number(hubNode), guard = 0;
            while (id && guard++ < 8) {
                const row = byId.get(id);
                const parent = row ? row[1] : null;
                if (parent !== null && area.chain.includes(Number(parent))) return true;
                id = parent;
            }
            return false;
        };

        /** The chosen area: its id chain and the deepest centre we have for it. */
        const areaFor = (nodeId) => {
            if (!nodeId) return null;
            const byId = new Map((window.__hibaLocations || []).map(r => [r[0], r]));
            const centres = window.__hibaCentres || {};
            const chain = [];
            let id = Number(nodeId), guard = 0;
            while (id && guard++ < 8) {
                chain.push(id);
                const row = byId.get(id);
                id = row ? row[1] : null;
            }
            const from = chain.find(c => centres[c]) ?? null;
            return { chain, lat: from ? centres[from][0] : null, lng: from ? centres[from][1] : null };
        };

        const render = (nodeId) => {
            const area = areaFor(nodeId) || areaFor(bootNode);

            const scored = rows.map(r => {
                const inside = !!(area && r.node !== null && serves(area, r.node));
                const distance = area && area.lat !== null && r.lat !== null && r.lng !== null
                    ? km(area.lat, area.lng, r.lat, r.lng) : null;
                return { ...r, inside, distance };
            }).sort((a, b) => (b.inside - a.inside) || ((a.distance ?? 1e9) - (b.distance ?? 1e9)));

            select.innerHTML = '';
            const option = (r) => {
                const opt = document.createElement('option');
                opt.value = r.id;
                opt.textContent = r.label + (r.distance !== null ? ' · ' + format(r.distance) : '')
                    + (r.inside ? '' : ' (এলাকার বাইরে)');
                return opt;
            };

            const inner = scored.filter(r => r.inside);
            const outer = scored.filter(r => !r.inside);
            inner.forEach(r => select.appendChild(option(r)));

            if (outer.length) {
                const group = document.createElement('optgroup');
                group.label = inner.length ? 'এলাকার বাইরের হাব' : 'কাছের হাব (এই এলাকায় হাব নেই)';
                outer.forEach(r => group.appendChild(option(r)));
                select.appendChild(group);
            }

            // The member's own pick survives an area change when that hub still serves it;
            // otherwise the nearest hub that serves the new area takes over.
            // A hub the member picked by hand is kept while it still serves the area; the
            // suggestion we made is not kept, because the area it was made for has changed.
            const kept = touched && chosen !== null && scored.some(r => r.id === chosen && r.inside)
                ? chosen : null;
            const pick = kept ?? (inner[0]?.id ?? scored[0]?.id ?? null);
            if (pick !== null) select.value = String(pick);

            const current = scored.find(r => r.id === Number(select.value));
            why.textContent = !current ? 'কোনো হাব নেই — স্টুয়ার্ডকে জানান।'
                : kept !== null && current.id === kept
                    ? 'আপনি বেছে নিয়েছেন'
                        + (current.distance !== null ? ' · ' + format(current.distance) : '')
                        + ' — এলাকা বদলালে আবার নিকটতম হাব দেখানো হবে।'
                    : current.inside
                        ? 'আপনার এলাকার নিকটতম হাব আগে থেকেই বেছে দেওয়া আছে'
                            + (current.distance !== null ? ' · ' + format(current.distance) : '')
                            + ' — চাইলে বদলাতে পারবেন।'
                        : 'এই এলাকায় এখনো কোনো হাব নেই — কাছের হাব দেখানো হচ্ছে, চাইলে বদলান।';

            origin.textContent = area && area.lat !== null
                ? 'এলাকার কেন্দ্র থেকে মাপা দূরত্ব (আনুমানিক)'
                : 'দূরত্ব অজানা';
        };

        select.addEventListener('change', () => { chosen = Number(select.value); touched = true; });

        document.addEventListener('hiba:location-changed', (e) => {
            if (!root.isConnected) return;
            chosen = chosen;                       // the member's pick stays authoritative
            render(Number(e.detail?.id || 0) || null);
        });

        render(bootNode);
        bootNode = null;    // from here on the cascade is the source of truth
    };

    document.querySelectorAll('[data-lp-hub-root]').forEach(mount);
})();
</script>
@endonce
