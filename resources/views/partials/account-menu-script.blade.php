{{--
    ধাপ K — one small controller for both account panels (dropdown + phone sheet).

    Written by hand rather than pulled from a library so it stays tiny and accessible:
      · the trigger carries aria-expanded / aria-controls, so a screen reader announces it
      · Escape closes and returns focus to the trigger
      · a click outside (or on the scrim) closes
      · arrow keys walk the items, Home/End jump to the ends
--}}
<script>
(function () {
    const triggers = document.querySelectorAll('[data-account-trigger]');
    const sheet = document.getElementById('accountSheet');
    const scrim = document.getElementById('accountScrim');

    function panelFor(trigger) {
        return document.getElementById(trigger.getAttribute('aria-controls'));
    }

    function closeAll(except) {
        triggers.forEach((t) => {
            const p = panelFor(t);
            if (!p || p === except) return;
            p.classList.add('hidden');
            t.setAttribute('aria-expanded', 'false');
        });
        if (scrim && except === null) scrim.classList.add('hidden');
    }

    triggers.forEach((trigger) => {
        trigger.addEventListener('click', (event) => {
            event.preventDefault();
            event.stopPropagation();
            const panel = panelFor(trigger);
            if (!panel) return;

            const willOpen = panel.classList.contains('hidden');
            closeAll(null);
            panel.classList.toggle('hidden', !willOpen);
            trigger.setAttribute('aria-expanded', willOpen ? 'true' : 'false');

            if (willOpen && scrim && panel === sheet) scrim.classList.remove('hidden');
            if (willOpen) {
                const first = panel.querySelector('[role="menuitem"], a, button');
                if (first) first.focus({ preventScroll: true });
            }
        });
    });

    document.querySelectorAll('[data-account-close]').forEach((button) => {
        button.addEventListener('click', () => closeAll(null));
    });
    if (scrim) scrim.addEventListener('click', () => closeAll(null));

    document.addEventListener('keydown', (event) => {
        const open = Array.from(document.querySelectorAll('#accountMenu, #accountSheet')).find((p) => !p.classList.contains('hidden'));
        if (!open) return;

        const items = Array.from(open.querySelectorAll('[role="menuitem"], a, button')).filter((el) => el.offsetParent !== null);

        if (event.key === 'Escape') {
            const owner = Array.from(triggers).find((t) => panelFor(t) === open);
            closeAll(null);
            if (owner) owner.focus({ preventScroll: true });
            return;
        }

        if (!['ArrowDown', 'ArrowUp', 'Home', 'End'].includes(event.key) || items.length === 0) return;
        event.preventDefault();

        const at = items.indexOf(document.activeElement);
        let next = 0;
        if (event.key === 'ArrowDown') next = at < 0 ? 0 : (at + 1) % items.length;
        if (event.key === 'ArrowUp') next = at <= 0 ? items.length - 1 : at - 1;
        if (event.key === 'End') next = items.length - 1;
        items[next].focus({ preventScroll: true });
    });

    document.addEventListener('click', (event) => {
        if (event.target.closest('#accountMenu, #accountSheet, [data-account-trigger]')) return;
        closeAll(null);
    });
}());
</script>
