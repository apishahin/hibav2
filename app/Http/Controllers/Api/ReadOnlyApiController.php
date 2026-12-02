<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Handover;
use App\Models\Listing;
use App\Models\Request as ItemRequest;
use App\Models\SafeHub;
use App\Models\User;
use Illuminate\Http\JsonResponse;

/**
 * v2 screen 51 — the read-only dataset behind each scope.
 *
 * Every field exists on the row. Nothing is estimated: `waste_kg` is the sum of
 * the listing weights we hold, and `handovers_verified` counts rows whose status
 * is literally 'verified'. Member identities are never exposed.
 */
class ReadOnlyApiController extends Controller
{
    public function gifts(): JsonResponse
    {
        $rows = Listing::query()
            ->whereNotNull('published_at')
            ->orderByDesc('published_at')
            ->limit(200)
            ->get(['slug', 'title', 'category', 'condition', 'area', 'item_weight_kg', 'published_at']);

        return response()->json([
            'count' => $rows->count(),
            'items' => $rows->map(fn ($l) => [
                'slug' => $l->slug,
                'title' => $l->title,
                'category' => $l->category,
                'condition' => $l->condition,
                'area' => $l->area,
                'weight_kg' => (float) $l->item_weight_kg,
                'published_at' => $l->published_at?->toIso8601String(),
            ]),
        ]);
    }

    public function hubs(): JsonResponse
    {
        $rows = SafeHub::orderBy('name_en')->get();

        return response()->json([
            'count' => $rows->count(),
            'items' => $rows->map(fn ($h) => [
                'name' => $h->name_en,
                'name_bn' => $h->name_bn,
                'ward_id' => $h->ward_id,
                'gate' => $h->gate_identifier,
                'daylight_score' => $h->daylight_score,
                'has_cctv' => (bool) $h->has_cctv,
            ]),
        ]);
    }

    public function stats(): JsonResponse
    {
        return response()->json([
            'generated_at' => now()->toIso8601String(),
            'members' => User::count(),
            'listings_published' => Listing::whereNotNull('published_at')->count(),
            'handovers_verified' => Handover::where('status', 'verified')->count(),
            'waste_diverted_kg' => round((float) Listing::sum('item_weight_kg'), 2),
            'wishes_raised' => ItemRequest::count(),
            'privacy' => 'aggregates only — no member identifiers are exposed',
        ]);
    }

    /**
     * Wishes are joined to their listing for a title/area, but the requester's
     * identity and the free-text message stay out of the payload.
     */
    public function requests(): JsonResponse
    {
        $rows = ItemRequest::with('listing:id,title,area')
            ->orderByDesc('created_at')
            ->limit(200)
            ->get(['id', 'listing_id', 'status', 'intended_use', 'created_at']);

        return response()->json([
            'count' => $rows->count(),
            'items' => $rows->map(fn ($r) => [
                'id' => $r->id,
                'title' => $r->listing?->title,
                'area' => $r->listing?->area,
                'status' => $r->status,
                'intended_use' => $r->intended_use,
                'created_at' => optional($r->created_at)->toIso8601String(),
            ]),
        ]);
    }
}
