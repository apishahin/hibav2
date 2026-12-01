{{--
    Phone hub strip from design #44 (steward dashboard, mobile):
    "● DHAKA OPERATIONAL HUB" on the left, "Today · All Wards ▾" control on the right.

    Lives in the shell so every steward screen carries it below lg — exactly like the
    design, where the strip sits under the top bar above the page title.

    The ward label is filled by the layout's script from `data-ward`, because this
    component legitimately runs before the layout (and before @yield), so it cannot
    read variables the page or the layout define.
--}}
@props(['wards' => collect(), 'active' => 'All Wards'])

<div class="lg:hidden sticky top-16 z-20 bg-surface/95 backdrop-blur-md px-gutter-mobile py-2 border-b border-outline-variant/20 flex items-center justify-between gap-2">
    <span class="flex items-center gap-1.5 font-label-sm text-[10px] font-semibold uppercase tracking-wider text-on-surface-variant min-w-0">
        <span class="w-2 h-2 rounded-full bg-primary shrink-0"></span>
        <span class="truncate">Dhaka Operational Hub</span>
    </span>

    <details class="relative shrink-0" id="steward-ward-picker">
        <summary class="flex items-center gap-1 px-2.5 py-1 rounded-full bg-surface-container-lowest border border-outline-variant/40 font-label-sm text-[11px] text-on-surface cursor-pointer list-none">
            <span class="material-symbols-outlined text-[14px] text-primary">calendar_today</span>
            <span class="whitespace-nowrap">Today · <span id="steward-ward">{{ $active }}</span></span>
            <span class="material-symbols-outlined text-[14px] text-on-surface-variant">expand_more</span>
        </summary>
        <div class="absolute right-0 mt-1 w-48 rounded-xl bg-surface-container-lowest shadow-lg border border-outline-variant/30 p-1 z-30">
            <button type="button" onclick="pickStewardWard('All Wards')"
                    class="w-full text-left px-2.5 py-1.5 rounded-lg font-label-sm text-[11px] hover:bg-surface-container-low">All Wards</button>
            @foreach($wards as $ward)
                <button type="button" onclick="pickStewardWard(@js($ward))"
                        class="w-full text-left px-2.5 py-1.5 rounded-lg font-label-sm text-[11px] hover:bg-surface-container-low">{{ $ward }}</button>
            @endforeach
        </div>
    </details>

    {{-- the layout reads these two values; keep them in the shell, not in page scope --}}
    <span id="steward-strip-meta" class="hidden" data-ward="{{ $active }}"></span>
</div>

<script>
    window.pickStewardWard = function (ward) {
        var label = document.getElementById('steward-ward');
        var meta = document.getElementById('steward-strip-meta');
        if (label) label.textContent = ward;
        if (meta) meta.dataset.ward = ward;
        var picker = document.getElementById('steward-ward-picker');
        if (picker) picker.open = false;
        if (window.toastSteward) {
            window.toastSteward(ward === 'All Wards'
                ? 'Showing every ward in the Dhaka hub.'
                : 'Ward filter: ' + ward + ' — this build lists all queues, the filter is visual only.');
        }
    };
</script>
