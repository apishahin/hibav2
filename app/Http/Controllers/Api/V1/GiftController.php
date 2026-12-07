<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Listing;
use App\Models\SafeHub;
use App\Support\Api\ApiResponse;
use App\Support\Api\DeviceToken;
use App\Support\Lang;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * ধাপ N — the app browses the same gifts the website shows, through the same filter scope.
 *
 * Nothing about the rules is re-implemented here: `Listing::filtered()` is the one place that
 * decides what a category, an area, a condition or a search term means, and the API calls it.
 * If the web and the app ever disagree, they disagree inside that scope — not in two spots.
 *
 * What the app cannot see, it cannot see here either: only published gifts are listed, and a
 * gift's own page refuses an unpublished row unless the caller owns it (same rule as the web).
 */
class GiftController extends Controller
{
    private const PER_PAGE = 12;

    /** `GET /api/v1/gifts` — the browse feed. */
    public function index(Request $request): JsonResponse
    {
        $request->validate([
            'category' => ['nullable', 'string', 'max:40'],
            'area' => ['nullable', 'string', 'max:40'],
            'location_id' => ['nullable', 'integer'],
            'condition' => ['nullable', 'string', 'max:20'],
            'handover' => ['nullable', 'string', 'max:20'],
            'sort' => ['nullable', 'in:curated,nearest,newest,expiring'],
            'search' => ['nullable', 'string', 'max:80'],
            'page' => ['nullable', 'integer', 'min:1'],
        ]);

        $filters = [
            'category' => $request->string('category', 'all')->toString(),
            'area' => $request->string('area', 'dhaka-all')->toString(),
            'location_id' => $request->integer('location_id') ?: null,
            'condition' => $request->string('condition', 'all')->toString(),
            'handover' => $request->string('handover', 'all')->toString(),
            'sort' => $request->string('sort', 'curated')->toString(),
            'search' => $request->string('search')->toString(),
            'viewer_area_key' => $request->user()?->area,
        ];

        $page = Listing::query()
            ->with('giver')
            ->whereNotNull('published_at')
            ->filtered($filters)
            ->paginate(self::PER_PAGE);

        return ApiResponse::paginated($page, fn (Listing $listing) => self::card($listing));
    }

    /** `GET /api/v1/gifts/{id}` — one gift, by id or slug, with everything its page prints. */
    public function show(Request $request, string $key): JsonResponse
    {
        $listing = Listing::query()
            ->with(['giver', 'safeHub.ward'])
            ->where(fn ($q) => is_numeric($key) ? $q->whereKey((int) $key) : $q->where('slug', $key))
            ->first();

        if (! $listing) {
            return ApiResponse::fail('not_found', 'উপহারটি পাওয়া যায়নি। / That gift could not be found.', 404);
        }

        // Unpublished: the owner and the stewards may look, everyone else may not.
        if ($listing->published_at === null) {
            $user = $request->user();
            $maySee = $user && ($user->id === $listing->user_id
                || in_array($user->role, ['steward', 'admin', 'super_admin'], true));

            if (! $maySee) {
                return ApiResponse::fail('not_found', 'উপহারটি পাওয়া যায়নি। / That gift could not be found.', 404);
            }
        }

        return ApiResponse::ok(
            self::detail($listing),
            ['can_request' => $request->user()
                ? \App\Support\RequestLimit::check($request->user())['allowed']
                : true],
        );
    }

    /** `GET /api/v1/categories` — the filter row, with both language names. */
    public function categories(): JsonResponse
    {
        $rows = Category::ordered()->get();

        return ApiResponse::ok($rows->map(fn (Category $c) => [
            'slug' => $c->slug,
            'label' => $c->label,
            'label_bn' => $c->label_bn,
            'glyph' => $c->glyph,
            'count' => (int) $c->display_count,
        ]));
    }

    /** `GET /api/v1/hubs` — where a gift can be collected. */
    public function hubs(): JsonResponse
    {
        $rows = SafeHub::with('ward')->orderBy('name_en')->get();

        return ApiResponse::ok($rows->map(fn (SafeHub $hub) => [
            'id' => $hub->id,
            'name' => $hub->name_en,
            'name_bn' => $hub->name_bn,
            'ward' => $hub->ward?->name_en,
            'gate' => $hub->gate_identifier,
            'daylight_score' => $hub->daylight_score,
            'has_cctv' => (bool) $hub->has_cctv,
            'latitude' => $hub->latitude === null ? null : (float) $hub->latitude,
            'longitude' => $hub->longitude === null ? null : (float) $hub->longitude,
        ]));
    }

    // ------------------------------------------------------------------ the shapes

    /** A gift as the browse grid needs it — the same facts the web card prints. */
    public static function card(Listing $listing): array
    {
        return [
            'id' => $listing->id,
            'slug' => $listing->slug,
            'title' => $listing->title,
            'category' => $listing->category,
            'category_label' => $listing->categoryLabel(),
            'condition' => $listing->condition,
            'area' => $listing->area,
            'handover_mode' => $listing->handover_mode,
            'weight_kg' => (float) $listing->item_weight_kg,
            'is_urgent' => (bool) $listing->is_urgent,
            'published_at' => $listing->published_at?->toIso8601String(),
            'published_ago' => Lang::ago($listing->published_at),
            'image_url' => self::absolute($listing->primaryPhoto()),
            'giver' => $listing->giver ? [
                'name' => $listing->giver->name,
                'area' => $listing->giver->area,
                'trust_line' => self::plain($listing->giver->trustLine()),
            ] : null,
        ];
    }

    /** The trust line without the web's icon spans — see AuthController::plain(). */
    private static function plain(string $html): string
    {
        $text = strip_tags($html);
        foreach (['star', 'verified', 'military_tech'] as $icon) {
            $text = str_replace(' '.$icon.' ', ' ', $text);
        }

        return trim(preg_replace('/\s+/u', ' ', $text));
    }

    /**
     * The photo as a full URL. The app has no document to resolve `/images/x.jpg` against, so a
     * relative path from the web templates becomes an absolute one here.
     */
    private static function absolute(string $path): string
    {
        return str_starts_with($path, 'http') ? $path : url($path);
    }

    /** A gift as its own page needs it. */
    public static function detail(Listing $listing): array
    {
        return self::card($listing) + [
            'description' => $listing->description,
            'claim_status' => $listing->claim_status,
            'claim_deadline_at' => $listing->claim_deadline_at?->toIso8601String(),
            'hub' => $listing->safeHub ? [
                'id' => $listing->safeHub->id,
                'name' => $listing->safeHub->name_en,
                'name_bn' => $listing->safeHub->name_bn,
                'gate' => $listing->safeHub->gate_identifier,
            ] : null,
            'is_owner' => auth()->id() === $listing->user_id,
        ];
    }
}
