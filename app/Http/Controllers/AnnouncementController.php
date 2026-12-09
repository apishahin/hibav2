<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Support\Popups;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * ধাপ A5 — the three things a rendered popup tells the server, and nothing else.
 *
 * These endpoints are deliberately tiny and boring. They are hit from the browser after the popup
 * is already on screen, so they must never fail loudly and must never be required for the popup to
 * work: if a token expires or a network drops, the popup still closes and the page still works.
 *
 * `seen` is also where a guest gets their visitor cookie — the only response in this system that
 * sets one. That keeps every page render free of Set-Cookie headers, which matters for caching.
 */
class AnnouncementController extends Controller
{
    /** The popup was actually displayed (not merely eligible). */
    public function seen(Request $request, Announcement $announcement): JsonResponse
    {
        if (! $this->allowed($request, $announcement)) {
            return response()->json(['ok' => false], 202);
        }

        Popups::record($announcement, \App\Models\AnnouncementEvent::IMPRESSION, $request);

        return $this->withVisitor($request, response()->json(['ok' => true]));
    }

    /** A button was pressed. The link itself navigates; this only counts it. */
    public function click(Request $request, Announcement $announcement): JsonResponse
    {
        if (! $this->allowed($request, $announcement)) {
            return response()->json(['ok' => false], 202);
        }

        Popups::record($announcement, \App\Models\AnnouncementEvent::CLICK, $request);

        return $this->withVisitor($request, response()->json(['ok' => true]));
    }

    /** "আর দেখাবে না" — a promise, so it is stored server-side, not only in localStorage. */
    public function dismiss(Request $request, Announcement $announcement): JsonResponse
    {
        if (! $announcement->exists) {
            return response()->json(['ok' => false], 202);
        }

        Popups::record($announcement, \App\Models\AnnouncementEvent::DISMISS, $request);

        // A guest who dismisses without ever having been counted still gets their cookie, or the
        // promise would be written against a visitor id that the next request cannot reproduce.
        return $this->withVisitor($request, response()->json(['ok' => true]));
    }

    /**
     * Hand a guest the cookie their token is derived from, once.
     *
     * `record()` has already made a token for this request out of a fresh random id; the cookie is
     * what makes the *next* request produce the same token. Without it, "do not show again" would
     * be written against an id nobody can reproduce — the promise would silently not hold.
     */
    private function withVisitor(Request $request, \Illuminate\Http\JsonResponse $response): \Illuminate\Http\JsonResponse
    {
        if (! $request->user() && ! $request->cookie(Popups::TOKEN_COOKIE)) {
            $response->withCookie(Popups::visitorCookie(Popups::newVisitorId()));
        }

        return $response;
    }

    /**
     * The same two checks the page used. A stale popup (switched off while the tab was open) must
     * not be able to write events, and a form or handover screen must not either.
     */
    private function allowed(Request $request, Announcement $announcement): bool
    {
        $route = $request->input('page');

        if ($route && in_array($route, Popups::NEVER_ON, true)) {
            return false;
        }

        return $announcement->exists && $announcement->isLive();
    }
}
