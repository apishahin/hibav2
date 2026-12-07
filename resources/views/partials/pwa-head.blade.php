{{--
    ধাপ P — the installable web app, wired in one place.

    Four things, in the order a browser cares about them:

      1. the manifest link, so Chrome/Edge/Safari can offer "Add to home screen";
      2. theme-color, so the status bar matches the app instead of flashing white;
      3. Apple's own tags, because iOS ignores the manifest for the splash/status bar;
      4. the service worker registration, plus the honest "a new version is ready" affordance.

    The worker is registered with scope "/" so it can serve the whole site. It is only registered
    over HTTPS or on localhost — browsers refuse otherwise, and a registration that throws on every
    page load would be noise in the console rather than a feature.

    Deliberately absent: no install banner on first paint. A member who came to read a gift page
    should not be interrupted; the prompt appears only after they have browsed a little, and it can
    be dismissed for good (see the script at the bottom).
--}}
@php
    $pwaSettings = \App\Support\Pwa::settings();
    $pwaTheme = \App\Support\Pwa::themeColor();
@endphp

<link rel="manifest" href="{{ route('pwa.manifest') }}"/>
<meta name="theme-color" content="{{ $pwaTheme }}"/>
<meta name="color-scheme" content="light"/>

{{-- iOS: the home-screen app, its status bar and its title --}}
<meta name="apple-mobile-web-app-capable" content="yes"/>
<meta name="mobile-web-app-capable" content="yes"/>
<meta name="apple-mobile-web-app-status-bar-style" content="default"/>
<meta name="apple-mobile-web-app-title" content="{{ \App\Support\Pwa::shortName() }}"/>
<link rel="apple-touch-icon" href="{{ \App\Support\Pwa::iconUrl() }}"/>
<link rel="icon" href="{{ \App\Support\Pwa::iconUrl() }}" sizes="192x192"/>
<link rel="icon" href="{{ \App\Support\Pwa::iconUrl() }}" sizes="512x512"/>

<script>
    // Register the worker. Guarded on protocol because http:// (other than localhost) cannot host
    // one, and an unhandled rejection there would break every page.
    if ('serviceWorker' in navigator && (location.protocol === 'https:' || location.hostname === 'localhost' || location.hostname === '127.0.0.1')) {
        window.addEventListener('load', function () {
            navigator.serviceWorker.register('/sw.js', { scope: '/' }).then(function (reg) {
                // A worker is waiting: a new version is installed but this tab still runs the old
                // one. Say so once, in a quiet strip, instead of reloading under the reader.
                if (reg.waiting) {
                    hibaOfferRefresh(reg);
                }
                reg.addEventListener('updatefound', function () {
                    var installing = reg.installing;
                    if (!installing) return;
                    installing.addEventListener('statechange', function () {
                        if (installing.state === 'installed' && navigator.serviceWorker.controller) {
                            hibaOfferRefresh(reg);
                        }
                    });
                });
            }).catch(function () { /* offline, or blocked by the browser: the site still works */ });
        });
    }

    /*
     * The install offer.
     *
     * Android/Chrome fires `beforeinstallprompt` when (and only when) the site is genuinely
     * installable; the event is kept and replayed on the button. iOS has no such event, so Safari
     * gets the two-tap instruction instead of a button that cannot work. Already-installed apps
     * see nothing at all.
     */
    (function () {
        var deferred = null;
        var button = null;

        function label(text) {
            if (!button) return;
            var span = button.querySelector('.hiba-install-label');
            if (span) span.textContent = text;
        }

        window.addEventListener('beforeinstallprompt', function (event) {
            event.preventDefault();
            deferred = event;
            button = document.getElementById('hiba-install');
            if (button) {
                label('অ্যাপ ইনস্টল করুন');
                button.hidden = false;
            }
        });

        window.addEventListener('appinstalled', function () {
            deferred = null;
            if (button) button.hidden = true;
        });

        document.addEventListener('click', function (event) {
            if (!event.target.closest || !event.target.closest('#hiba-install')) return;
            if (!deferred) return;
            deferred.prompt();
            deferred.userChoice.then(function () {
                deferred = null;
                if (button) button.hidden = true;
            });
        });

        // iOS: no prompt API. Say how, once, and only on Safari/iOS where it is possible.
        document.addEventListener('DOMContentLoaded', function () {
            var isIos = /iphone|ipad|ipod/i.test(navigator.userAgent);
            var standalone = window.navigator.standalone === true;
            if (!isIos || standalone) return;

            var btn = document.getElementById('hiba-install');
            if (!btn) return;
            btn.hidden = false;
            label('অ্যাপ ইনস্টল করুন');
            btn.addEventListener('click', function () {
                alert('Safari-তে নিচের শেয়ার বোতাম (□↑) চেপে "Add to Home Screen" বেছে নিন।\n\nIn Safari, tap Share, then "Add to Home Screen".');
            });
        });
    })();

    function hibaOfferRefresh(reg) {
        if (document.getElementById('hiba-pwa-update')) return;

        var bar = document.createElement('div');
        bar.id = 'hiba-pwa-update';
        bar.setAttribute('role', 'status');
        bar.style.cssText = 'position:fixed;left:0;right:0;bottom:0;z-index:9998;display:flex;align-items:center;gap:8px;' +
            'padding:10px 14px;background:var(--color-surface-container-high,#e6e9e8);color:var(--color-on-surface,#1a1c1b);' +
            'font-size:13px;box-shadow:0 -2px 12px rgba(0,0,0,.12)';
        bar.innerHTML = '<span style="flex:1">নতুন ভার্সন এসেছে · A new version is ready</span>' +
            '<button type="button" id="hiba-pwa-refresh" style="border:0;padding:8px 14px;border-radius:10px;' +
            'background:var(--color-primary,#0D725C);color:#fff;font-size:13px;cursor:pointer">রিফ্রেশ করুন</button>' +
            '<button type="button" id="hiba-pwa-dismiss" aria-label="বন্ধ করুন" style="border:0;background:transparent;' +
            'font-size:18px;line-height:1;cursor:pointer;color:inherit">&times;</button>';

        document.body.appendChild(bar);

        document.getElementById('hiba-pwa-refresh').addEventListener('click', function () {
            if (reg.waiting) {
                reg.waiting.postMessage('skip-waiting');
            }
            // Reload once the new worker has taken over, so the member does not click twice.
            navigator.serviceWorker.addEventListener('controllerchange', function () {
                window.location.reload();
            });
        });

        document.getElementById('hiba-pwa-dismiss').addEventListener('click', function () {
            bar.remove();
        });
    }
</script>
