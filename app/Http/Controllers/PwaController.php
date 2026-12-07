<?php

namespace App\Http\Controllers;

use App\Support\Pwa;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

/**
 * ধাপ P — the three routes an installed web app needs, and nothing else.
 *
 * Keeping them in a controller (rather than three closures in routes/web.php) means the manifest
 * can be asserted in a test with the same code path the browser gets.
 */
class PwaController extends Controller
{
    /**
     * `/manifest.webmanifest` — Laravel serves it as JSON with the manifest MIME type. The
     * browser fetches this with the reader's language cookie, so the name it installs is the
     * name the member reads.
     */
    public function manifest(): JsonResponse
    {
        return response()
            ->json(Pwa::manifest(), 200, [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
            ->header('Content-Type', 'application/manifest+json; charset=utf-8')
            // Five minutes, not an hour: a steward who changes the app's name or icon expects
            // to see it, and a manifest held for an hour looks like a broken save. The browser
            // keeps its own copy of the *installed* icon for longer than this — that part is
            // outside our control and is stated plainly on the admin screen.
            ->header('Cache-Control', 'public, max-age=300, must-revalidate');
    }

    /**
     * `/sw.js` — the worker itself.
     *
     * Served by a route rather than left as a static file for one reason: a browser may keep a
     * worker for up to 24 hours before checking for a new one, and a static file in `public/` is
     * cached by the web server on top of that. Sending `no-cache` means the version check lands
     * on the real file every time, so a fix reaches an installed phone the same day.
     *
     * The source lives in `resources/pwa/sw.js` — outside the document root, so it can never be
     * served by accident with a long cache header, and so the file is clearly part of the app's
     * code rather than one of its assets.
     */
    public function worker(): Response
    {
        $source = resource_path('pwa/sw.js');

        abort_unless(is_file($source), 404);

        return response(file_get_contents($source), 200, [
            'Content-Type' => 'application/javascript; charset=utf-8',
            'Cache-Control' => 'no-cache, must-revalidate',
            // A worker may only be served with this header for its scope to grow to "/".
            'Service-Worker-Allowed' => '/',
        ]);
    }

    /**
     * `/offline` — the page the worker falls back to. It is cached at install time, so it has to
     * be a plain page with no member data and no network calls of its own.
     */
    public function offline(): View
    {
        return view('pages.offline', ['pwa' => Pwa::settings()]);
    }
}
