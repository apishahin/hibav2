{{--
    ধাপ A5 — the popup itself.

    Drawn by the layout only when Popups decided something is allowed on this page, so this file
    never asks "should I show?" — it is already the answer. What it does own is the part that keeps
    a popup from being rude:

      · `role="dialog"` + `aria-modal` + a focus trap + Esc, so a keyboard or screen-reader user is
        never stuck behind it;
      · the page behind is not `overflow:hidden`-ed into a jump — the scroll position is kept, and the
        body gets `aria-hidden` only while the dialog is open;
      · `prefers-reduced-motion` turns the animation off (the modal still appears, just without motion);
      · a toast and a banner are *not* focus traps — they must never steal the keyboard;
      · on a phone a modal/sheet may not cover more than 60% of the screen height (W5 rule).

    The four kinds share one markup shell and differ by data attribute + class, because a sheet is
    a modal you pull up from the bottom, not a separate thing to test.
--}}
@props(['announcement', 'kind' => 'modal'])

@php
    $isDialog = in_array($kind, ['modal', 'sheet'], true);
    $primary = $announcement->target($announcement->primary_route);
    $secondary = $announcement->target($announcement->secondary_route);
    $title = $announcement->text('title');
    $body = $announcement->text('body');
    $dismissLabel = $announcement->text('dismiss_label') ?: 'আর দেখাবে না';
    $closeLabel = 'বন্ধ করুন';
    $markSeen = route('announcements.seen', $announcement);
    $markClick = route('announcements.click', $announcement);
    $markDismiss = route('announcements.dismiss', $announcement);
@endphp

<div class="hiba-popup {{ $isDialog ? 'hiba-popup--dialog' : 'hiba-popup--floating' }} {{ $kind === 'banner' ? 'hiba-popup--top' : '' }}"
     id="hibaAnnouncement"
     data-announcement="{{ $announcement->getKey() }}"
     data-announcement-kind="{{ $kind }}"
     data-announcement-delay="{{ (int) $announcement->delay_seconds }}"
     data-announcement-scroll="{{ (int) $announcement->scroll_percent }}"
     data-seen-url="{{ $markSeen }}"
     data-click-url="{{ $markClick }}"
     data-dismiss-url="{{ $markDismiss }}"
     data-page="{{ request()->route()?->getName() }}"
     @if($isDialog) role="dialog" aria-modal="true" aria-labelledby="announcementTitle" @else role="region" aria-label="{{ $title }}" @endif>

    @if($kind === 'banner')
        {{-- A thin strip at the top. It never covers the navigation, and it can be dismissed. --}}
        <div class="hiba-popup__banner rounded-xl bg-inverse-surface text-inverse-on-surface shadow-lg px-space-md py-space-sm flex items-center gap-space-sm">
            <span class="material-symbols-outlined text-[18px] shrink-0">campaign</span>
            <p class="font-body-sm text-body-sm flex-1 min-w-0">{{ $title }}</p>
            @if($primary)
                <a href="{{ $primary }}" data-announcement-primary
                   class="shrink-0 font-label-md text-label-md underline underline-offset-2">{{ $announcement->text('primary_label') ?: 'দেখুন' }}</a>
            @endif
            <button type="button" class="shrink-0 p-1 rounded-full hover:bg-white/10" data-announcement-close aria-label="{{ $closeLabel }}">
                <span class="material-symbols-outlined text-[18px]">close</span>
            </button>
        </div>
    @elseif($kind === 'toast')
        {{-- A corner toast on desktop, a strip above the bottom bar on a phone. Never a focus trap. --}}
        <div class="hiba-popup__toast rounded-2xl bg-surface-container-lowest shadow-2xl border border-outline-variant/40 p-space-md flex items-start gap-space-sm">
            <span class="material-symbols-outlined text-primary shrink-0">notifications</span>
            <div class="flex flex-col gap-1 min-w-0 flex-1">
                <p class="font-label-lg text-label-lg text-on-surface font-semibold">{{ $title }}</p>
                @if($body)<p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-3">{{ $body }}</p>@endif
                @if($primary)
                    <a href="{{ $primary }}" data-announcement-primary
                       class="font-label-md text-label-md text-primary underline underline-offset-2 mt-1">{{ $announcement->text('primary_label') ?: 'দেখুন' }}</a>
                @endif
            </div>
            <button type="button" class="shrink-0 p-1 rounded-full text-on-surface-variant hover:bg-surface-container" data-announcement-close aria-label="{{ $closeLabel }}">
                <span class="material-symbols-outlined text-[18px]">close</span>
            </button>
        </div>
    @else
        {{-- modal · sheet — same card, different corner radius and max height. --}}
        <div class="hiba-popup__card w-full sm:max-w-lg bg-surface-container-lowest shadow-2xl flex flex-col overflow-hidden
                    {{ $kind === 'sheet' ? 'hiba-popup__card--sheet rounded-t-2xl sm:rounded-2xl' : 'rounded-2xl' }}"
             data-announcement-card>

            @if($announcement->image)
                <img src="{{ asset('images/'.$announcement->image) }}" alt=""
                     class="w-full h-40 object-cover shrink-0" loading="lazy">
            @endif

            <div class="p-space-xl flex flex-col gap-space-md overflow-y-auto">
                <div class="flex items-start justify-between gap-space-sm">
                    <h2 class="font-headline-sm text-headline-sm text-on-surface font-bold" id="announcementTitle">{{ $title }}</h2>
                    <button type="button" class="-mt-1 -mr-1 p-1.5 rounded-full text-on-surface-variant hover:bg-surface-container shrink-0"
                            data-announcement-close aria-label="{{ $closeLabel }}">
                        <span class="material-symbols-outlined text-[20px]">close</span>
                    </button>
                </div>

                @if($body)
                    <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed whitespace-pre-line">{{ $body }}</p>
                @endif

                <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-space-sm pt-space-xs">
                    <button type="button" class="font-label-md text-label-md text-on-surface-variant hover:text-on-surface px-space-sm py-2 rounded-lg hover:bg-surface-container"
                            data-announcement-dismiss>{{ $dismissLabel }}</button>

                    <div class="flex items-center gap-space-sm">
                        @if($secondary)
                            <a href="{{ $secondary }}" data-announcement-secondary
                               class="inline-flex items-center justify-center h-11 px-space-lg rounded-lg bg-surface-container text-on-surface font-label-lg text-label-lg">
                                {{ $announcement->text('secondary_label') ?: 'পরে' }}
                            </a>
                        @endif
                        @if($primary)
                            <a href="{{ $primary }}" data-announcement-primary
                               class="inline-flex items-center justify-center h-11 px-space-lg rounded-lg bg-primary text-on-primary font-label-lg text-label-lg">
                                {{ $announcement->text('primary_label') ?: 'দেখুন' }}
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

@once
@push('scripts')
<style>
/*
    ধাপ A5 — the popup's own geometry, written out rather than composed from utilities.

    The app ships a pre-built Tailwind bundle, so a class that was not in the source when that
    bundle was compiled simply does not exist — which is how the first toast ended up at the top of
    the screen, over the header, instead of above the bottom bar. These few rules are the popup's
    real contract: where each kind sits, and how tall a card may get on a phone (W5: 60% at most).
*/
.hiba-popup { position: fixed; inset: 0; z-index: 70; }
.hiba-popup--dialog { display: flex; align-items: flex-end; justify-content: center;
    /* the app bar is fixed at the bottom on phones: the card's own buttons must clear it */
    padding-bottom: calc(4.75rem + env(safe-area-inset-bottom, 0px));
    background: rgba(20, 28, 26, .5); -webkit-backdrop-filter: blur(4px); backdrop-filter: blur(4px); }
.hiba-popup--floating { pointer-events: none; }
.hiba-popup--floating > * { pointer-events: auto; }

.hiba-popup__card { max-height: 60vh; overflow: hidden; }
.hiba-popup__card--sheet { border-radius: 1rem 1rem 0 0; }

/* banner: a strip under the app bar, never on top of it */
.hiba-popup--top { align-items: flex-start; justify-content: center; padding-top: 4.5rem; }
.hiba-popup__banner { width: 100%; max-width: 720px; margin: 0 1rem; }

/* toast: a corner note on desktop, a strip above the bottom bar on a phone */
.hiba-popup__toast { position: absolute; left: 1rem; right: 1rem;
    bottom: calc(5.25rem + env(safe-area-inset-bottom, 0px)); }

@media (min-width: 640px) {
    .hiba-popup--dialog { align-items: center; padding: 1rem; padding-bottom: 1rem; }
    .hiba-popup__card, .hiba-popup__card--sheet { max-height: 85vh; border-radius: 1rem; }
    .hiba-popup--top { padding-top: 4.5rem; }
    .hiba-popup__toast { left: auto; right: 1.5rem; bottom: 1.5rem; width: 380px; }
}

@media (prefers-reduced-motion: reduce) {
    .hiba-popup, .hiba-popup * { animation: none !important; transition: none !important; }
}
</style>
@endpush
@endonce

@once
@push('scripts')
<script>
/* ধাপ A5 — the behaviour around the popup. One small module, no dependencies. */
(function () {
    var root = document.getElementById('hibaAnnouncement');
    if (!root) { return; }

    var TOKEN = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    var kind = root.getAttribute('data-announcement-kind');
    var delay = parseInt(root.getAttribute('data-announcement-delay') || '0', 10) * 1000;
    var scrollAt = parseInt(root.getAttribute('data-announcement-scroll') || '0', 10);
    var isDialog = kind === 'modal' || kind === 'sheet';
    var closed = false;

    function post(url, extra) {
        if (!url) { return; }
        try {
            fetch(url, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': TOKEN, 'X-Requested-With': 'XMLHttpRequest', 'Content-Type': 'application/json' },
                credentials: 'same-origin',
                keepalive: true,
                body: JSON.stringify(Object.assign({ page: root.getAttribute('data-page') }, extra || {}))
            }).catch(function () { /* a popup must never break the page */ });
        } catch (e) { /* same */ }
    }

    function reveal() {
        if (closed) { return; }
        root.classList.remove('hidden');
        root.style.display = '';
        post(root.getAttribute('data-seen-url'));
        if (isDialog) {
            var focusable = root.querySelector('a[href], button, [tabindex]:not([tabindex="-1"])');
            if (focusable) { try { focusable.focus({ preventScroll: true }); } catch (e) {} }
            document.addEventListener('keydown', onKey);
            document.querySelector('main')?.setAttribute('aria-hidden', 'true');
        }
    }

    function onKey(e) {
        if (!isDialog) { return; }
        if (e.key === 'Escape') { e.preventDefault(); close(false); return; }
        if (e.key !== 'Tab') { return; }
        var items = Array.prototype.slice.call(root.querySelectorAll('a[href], button:not([disabled]), [tabindex]:not([tabindex="-1"])'))
            .filter(function (el) { return el.offsetParent !== null; });
        if (!items.length) { return; }
        var first = items[0], last = items[items.length - 1];
        if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
        else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
    }

    function close(dismissed) {
        if (closed) { return; }
        closed = true;
        root.style.display = 'none';
        document.removeEventListener('keydown', onKey);
        document.querySelector('main')?.removeAttribute('aria-hidden');
        if (dismissed) { post(root.getAttribute('data-dismiss-url')); }
    }

    root.addEventListener('click', function (e) {
        if (e.target.closest('[data-announcement-close]')) { e.preventDefault(); close(false); }
        else if (e.target.closest('[data-announcement-dismiss]')) { e.preventDefault(); close(true); }
        else if (e.target.closest('[data-announcement-primary], [data-announcement-secondary]')) {
            post(root.getAttribute('data-click-url'));
            if (e.target.closest('[data-announcement-secondary]')) { close(false); }
            // the primary button navigates normally
        } else if (isDialog && e.target === root) {
            close(false);
        }
    });

    // When it appears: on time, on scroll, or immediately, whichever the steward chose.
    var show = function () { if (scrollAt === 0) { reveal(); } };
    if (delay > 0) { setTimeout(show, delay); } else { show(); }

    if (scrollAt > 0) {
        var onScroll = function () {
            var h = document.documentElement;
            var pct = (h.scrollTop + window.innerHeight) / h.scrollHeight * 100;
            if (pct >= scrollAt) { window.removeEventListener('scroll', onScroll); reveal(); }
        };
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
    }
})();
</script>
@endpush
@endonce
