{{--
    ধাপ M — navigation that feels instant, without becoming a single-page app.

    Three things, in order of how much they matter:

      1. PREFETCH. Hovering (or tapping, on touch) an internal link starts the navigation early,
         so most clicks land on a page that is already in the browser's cache. Same origin only,
         GET only, no links marked download / external / new-tab, and nothing that changes data.

      2. A PROGRESS BAR. Instant-feeling pages still have a gap between click and paint. A 2px
         bar that starts on the next tick and finishes on load turns that gap into feedback,
         and it does not block anything.

      3. VIEW TRANSITIONS. Where the browser supports it (Chrome/Edge/Safari 18+), the same
         navigation morphs instead of flashing white. Everywhere else this block does nothing
         and the browser navigates exactly as before — no polyfill, no broken back button.

    Deliberately NOT done: no SPA router, no fetch-and-swap. Forms keep their CSRF handling,
    middlewares keep running server-side, and an error page is still a real page.
--}}
{{-- Cross-document view transitions: the browser morphs page A into page B on a normal
     navigation. A rules block opts in without touching any <meta> tag on any page. --}}
<style>
    @view-transition { navigation: auto; }
    ::view-transition-old(root) { animation: hiba-out 140ms ease-in both; }
    ::view-transition-new(root) { animation: hiba-in 200ms ease-out both; }
    @keyframes hiba-out { to { opacity: 0; } }
    @keyframes hiba-in { from { opacity: 0; } }
    @media (prefers-reduced-motion: reduce) {
        @view-transition { navigation: none; }
        ::view-transition-old(root), ::view-transition-new(root) { animation: none; }
    }

    #hiba-progress {
        position: fixed; top: 0; left: 0; height: 2px; width: 0;
        background: linear-gradient(90deg, var(--color-primary, #0d725c), var(--color-primary-container, #14b8a6));
        z-index: 9999; opacity: 0; pointer-events: none;
        transition: width 400ms ease-out, opacity 200ms ease-out;
    }
    #hiba-progress[data-on="1"] { opacity: 1; }
    @media (prefers-reduced-motion: reduce) { #hiba-progress { transition: none; } }
</style>

<div id="hiba-progress" data-on="0" role="presentation" aria-hidden="true"></div>

{{-- Speculation Rules (Chrome 109+): the browser itself prefetches the links the member is
     likely to open, using its own scheduler and the same HTTP cache. No JavaScript runs, the
     back button is untouched, and browsers without support simply ignore the block. --}}
<script type="speculationrules">
{
    "prerender": [{
        "where": { "href_matches": "/*" },
        "eagerness": "moderate",
        "exclude": [
            { "href_matches": "/logout" },
            { "href_matches": "/admin/*" },
            { "href_matches": "/locale/*" },
            { "href_matches": "/*/edit" },
            { "selector_matches": "[data-no-prefetch]" }
        ]
    }]
}
</script>

<script>
(function () {
    const bar = document.getElementById('hiba-progress');
    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* ---------------------------------------------------------------- progress bar */
    let finishTimer = null;

    function startBar() {
        if (!bar) return;
        clearTimeout(finishTimer);
        bar.dataset.on = '1';
        bar.style.width = '8%';
        // creep towards 90% while the server thinks; never reach 100% until the page arrives
        finishTimer = setTimeout(() => { if (bar) bar.style.width = '72%'; }, 180);
    }

    function endBar() {
        if (!bar) return;
        clearTimeout(finishTimer);
        bar.style.width = '100%';
        setTimeout(() => {
            if (!bar) return;
            bar.dataset.on = '0';
            setTimeout(() => { if (bar) bar.style.width = '0'; }, 220);
        }, 180);
    }

    window.addEventListener('pageshow', endBar);
    window.addEventListener('load', endBar);

    /* ---------------------------------------------------------------- prefetch */
    const done = new Set();
    const cache = new Map();          // href -> Promise, so two hovers do not fetch twice
    const MAX = 12;                   // keep the map small; the browser cache does the real work

    function eligible(link) {
        if (!link || !link.href) return false;
        if (link.target && link.target !== '_self') return false;
        if (link.hasAttribute('download') || link.dataset.noPrefetch !== undefined) return false;
        if (link.getAttribute('rel') && /external|nofollow|noopener/.test(link.getAttribute('rel'))) return false;

        const url = new URL(link.href, location.href);
        if (url.origin !== location.origin) return false;
        if (url.pathname === location.pathname && url.search === location.search) return false;
        if (/^\/(logout|locale|notifications\/.+\/read)/.test(url.pathname)) return false;
        if (url.pathname.startsWith('/admin') && /(approve|unlist|suspend|delete)/.test(url.pathname)) return false;

        return true;
    }

    function prefetch(link) {
        if (!eligible(link) || done.has(link.href)) return;
        done.add(link.href);
        if (cache.size > MAX) cache.clear();

        // <link rel=prefetch> is the cheapest form: the browser fetches it, keeps it in the
        // HTTP cache, and the real navigation then hits the cache. No body is thrown away.
        const tag = document.createElement('link');
        tag.rel = 'prefetch';
        tag.href = link.href;
        tag.as = 'document';
        tag.crossOrigin = 'anonymous';
        document.head.appendChild(tag);
    }

    function onIntent(event) {
        const link = event.target.closest && event.target.closest('a[href]');
        if (link) prefetch(link);
    }

    // pointerover fires once per element entered; touchstart covers phones before the tap lands
    document.addEventListener('pointerover', onIntent, { passive: true });
    document.addEventListener('touchstart', onIntent, { passive: true, capture: true });
    document.addEventListener('focusin', onIntent);          // keyboard users get it too

    // Browsers without link prefetch support (Safari < 17) still get a warm page via fetch().
    if (!document.createElement('link').relList.supports || !document.createElement('link').relList.supports('prefetch')) {
        const warm = (href) => fetch(href, { credentials: 'same-origin', headers: { 'X-Prefetch': '1' } }).catch(() => {});
        document.addEventListener('pointerover', (e) => {
            const link = e.target.closest && e.target.closest('a[href]');
            if (link && eligible(link) && !cache.has(link.href)) cache.set(link.href, warm(link.href));
        }, { passive: true });
    }

    /* ---------------------------------------------------------------- start the bar */
    document.addEventListener('click', (event) => {
        const link = event.target.closest && event.target.closest('a[href]');
        if (!link) return;
        if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || event.button !== 0) return;
        if (!eligible(link)) return;
        startBar();
    });

    document.addEventListener('submit', (event) => {
        if (event.target && event.target.method && event.target.method.toLowerCase() === 'post') startBar();
    }, true);

    /* ---------------------------------------------------------------- view transitions
       Handled entirely by the browser through the `@view-transition` rule above: a normal
       navigation morphs where supported and is a normal navigation everywhere else. */
}());
</script>
