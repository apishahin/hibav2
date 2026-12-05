<?php

namespace App\Http\Controllers;

use App\Support\Locations;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Two tiny JSON seams behind the location picker.
 *
 * - /locations/detect  — a coordinate in, the nearest tree node out (with its chain,
 *                        distance and how trustworthy that distance is).
 * - /locations/suggest — a typed area name in, tree nodes out.
 *
 * Both are public: the sign-up form needs them before an account exists, and neither
 * returns anything that is not already printed on the public listing cards.
 */
class LocationController extends Controller
{
    public function detect(Request $request): JsonResponse
    {
        $data = $request->validate([
            'lat' => ['required', 'numeric', 'between:-90,90'],
            'lng' => ['required', 'numeric', 'between:-180,180'],
        ]);

        return response()
            ->json(Locations::detect((float) $data['lat'], (float) $data['lng']))
            ->header('Cache-Control', 'public, max-age=86400');
    }

    /**
     * Unions (or wards) under one node. The picker asks for this only when a member opens
     * it, so the form page itself stays small.
     */
    public function children(Request $request): JsonResponse
    {
        $parentId = $request->integer('parent');

        $rows = Locations::tree()
            ->where('parent_id', $parentId)
            ->map(fn ($l) => ['id' => $l->id, 'bn' => $l->name_bn, 'level' => $l->level])
            ->values();

        return response()->json($rows)->header('Cache-Control', 'public, max-age=86400');
    }

    public function suggest(Request $request): JsonResponse
    {
        $term = $request->string('q')->toString();

        return response()
            ->json(Locations::suggest($term))
            ->header('Cache-Control', 'public, max-age=3600');
    }
}
