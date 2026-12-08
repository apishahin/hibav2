<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Handover;
use App\Models\Listing;
use App\Models\Request as GiftRequest;
use App\Models\SafeHub;
use App\Support\Api\ApiResponse;
use App\Support\Api\DeviceToken;
use App\Support\HandoverPolicy;
use App\Support\RequestLimit;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * ধাপ N — the app can write: post a gift, edit it, ask for one.
 *
 * Every rule that the website enforces is enforced here by calling the same class, not by
 * copying the sentence:
 *
 *   · the request limit (ধাপ F) — `RequestLimit::check()`, so a phone cannot post a fifth wish
 *     that the web would refuse;
 *   · the publish gate — the same consent rule and the same validation the web form uses;
 *   · ownership — a giver may edit only their own gift, exactly like `/listings/{id}/edit`.
 *
 * Write endpoints require the `member:write` ability, so a read-only token (or one issued to a
 * partner) cannot change anything by accident.
 */
class WriteController extends Controller
{
    /** `POST /api/v1/gifts` — publish a gift from the app. */
    public function storeGift(Request $request): JsonResponse
    {
        if (! DeviceToken::can($request, DeviceToken::WRITE)) {
            return ApiResponse::fail(
                'insufficient_scope',
                'এই টোকেন দিয়ে লেখা যায় না। / This token cannot write.',
                403,
            );
        }

        $data = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'description' => ['required', 'string', 'max:1000'],
            'category' => ['required', 'string', 'exists:categories,slug'],
            'condition' => ['required', 'in:new,gently-used,functional,like-new'],
            'handover_mode' => ['required', 'in:pickup,courier'],
            'safe_hub_id' => ['required', 'exists:safe_hubs,id'],
            'location_id' => ['nullable', 'exists:locations,id'],
            'area' => ['nullable', 'string', 'max:80'],
            'visible_days' => ['nullable', 'integer', 'min:1', 'max:60'],
            // The design's publish gate is a real consent, so it is required here too.
            'consent' => ['accepted'],
        ], [
            'consent.accepted' => 'প্রকাশ করতে সম্মতি দিতে হবে। / Please confirm the giving agreement.',
        ]);

        $user = $request->user();
        $hub = SafeHub::find($data['safe_hub_id']);

        $listing = Listing::create([
            'slug' => 'hb-'.random_int(100, 999).'-'.random_int(100, 999),
            'user_id' => $user->id,
            'safe_hub_id' => $hub?->id,
            'title' => $data['title'],
            'description' => $data['description'],
            'category' => $data['category'],
            'condition' => str_replace('-', '_', $data['condition']),
            // No photo upload in this version: the app's own images come with the media step,
            // and the design placeholder is what the web form keeps for a photo-less gift.
            'photo_paths' => ['/images/eb491abf17c5.jpg'],
            'claim_status' => 'available',
            'item_weight_kg' => 2.0,
            'location_id' => $data['location_id'] ?? $hub?->location_id,
            'area' => $data['area'] ?? $hub?->name_en,
            'distance_km' => null,
            'handover_mode' => $data['handover_mode'],
            'badge_primary' => '100% FREE GIFT',
            'badge_secondary' => 'Newly Listed',
            'badge_secondary_tone' => 'primary',
            'published_at' => now(),
            'claim_deadline_at' => now()
                ->addDays((int) ($data['visible_days'] ?? HandoverPolicy::expiryDays()))
                ->endOfDay(),
        ]);

        return ApiResponse::ok(GiftController::detail($listing->fresh('giver')), [
            'message' => 'ধন্যবাদ! আপনার উপহারটি প্রকাশিত হয়েছে। / Your gift is now live.',
        ], 201);
    }

    /** `PATCH /api/v1/gifts/{id}` — the giver edits their own gift. */
    public function updateGift(Request $request, int $id): JsonResponse
    {
        if (! DeviceToken::can($request, DeviceToken::WRITE)) {
            return ApiResponse::fail('insufficient_scope', 'এই টোকেন দিয়ে লেখা যায় না। / This token cannot write.', 403);
        }

        $listing = Listing::find($id);

        if (! $listing) {
            return ApiResponse::fail('not_found', 'উপহারটি পাওয়া যায়নি। / That gift could not be found.', 404);
        }

        if ($listing->user_id !== $request->user()->id) {
            return ApiResponse::fail('forbidden', 'এটি আপনার উপহার নয়। / That is not your gift.', 403);
        }

        $data = $request->validate([
            'title' => ['sometimes', 'string', 'max:120'],
            'description' => ['sometimes', 'string', 'max:1000'],
            'category' => ['sometimes', 'string', 'exists:categories,slug'],
            'condition' => ['sometimes', 'in:new,gently-used,functional,like-new'],
            'handover_mode' => ['sometimes', 'in:pickup,courier'],
            'safe_hub_id' => ['sometimes', 'exists:safe_hubs,id'],
        ]);

        if (isset($data['condition'])) {
            $data['condition'] = str_replace('-', '_', $data['condition']);
        }

        $listing->fill($data)->save();

        return ApiResponse::ok(GiftController::detail($listing->fresh(['giver', 'safeHub'])), [
            'message' => 'উপহারটি আপডেট হয়েছে। / The gift was updated.',
        ]);
    }

    /** `POST /api/v1/gifts/{id}/requests` — ask for a gift, under the same daily limit. */
    public function requestGift(Request $request, int $id): JsonResponse
    {
        if (! DeviceToken::can($request, DeviceToken::WRITE)) {
            return ApiResponse::fail('insufficient_scope', 'এই টোকেন দিয়ে লেখা যায় না। / This token cannot write.', 403);
        }

        $data = $request->validate([
            'message' => ['required', 'string', 'min:10', 'max:1000'],
            'intended_use' => ['nullable', 'string', 'max:120'],
            // ধাপ C's preference, offered by the app in the same shape the web form posts.
            'preferred_at' => ['nullable', 'date', 'after:now'],
        ]);

        $listing = Listing::find($id);
        if (! $listing) {
            return ApiResponse::fail('not_found', 'উপহারটি পাওয়া যায়নি। / That gift could not be found.', 404);
        }

        $user = $request->user();

        if ($listing->user_id === $user->id) {
            return ApiResponse::fail(
                'own_gift',
                'আপনি নিজের উপহারের জন্য অনুরোধ করতে পারবেন না। / You cannot request your own gift.',
                422,
            );
        }

        if (! $listing->isAvailable()) {
            return ApiResponse::fail(
                'unavailable',
                'এই উপহারটি ইতিমধ্যে অন্য একজন প্রতিবেশী গ্রহণ করেছেন। / Someone else has already claimed this gift.',
                409,
            );
        }

        // ধাপ F: one rule, checked here as well — the app must not become a way around it.
        $existing = GiftRequest::where('listing_id', $listing->id)
            ->where('requester_id', $user->id)
            ->first();

        $verdict = RequestLimit::check($user, $existing);
        if (! $verdict['allowed']) {
            return ApiResponse::fail('request_limit', $verdict['message'], 429, [], [
                'limit' => $verdict['limit'] ?? null,
                'used' => $verdict['used'] ?? null,
                'remaining' => $verdict['remaining'] ?? null,
            ]);
        }

        $giftRequest = GiftRequest::updateOrCreate(
            ['listing_id' => $listing->id, 'requester_id' => $user->id],
            [
                'message' => $data['message'],
                'intended_use' => $data['intended_use'] ?? null,
                'preferred_at' => $data['preferred_at'] ?? null,
                'status' => 'pending',
                // Where the member was when they asked — the same snapshot the web keeps.
                'latitude' => $user->latitude,
                'longitude' => $user->longitude,
            ],
        );

        return ApiResponse::ok([
            'request_id' => $giftRequest->id,
            'status' => $giftRequest->status,
            'listing_id' => $listing->id,
        ], ['message' => 'আপনার অনুরোধ পাঠানো হয়েছে। / Your request has been sent.'], 201);
    }

    /** `GET /api/v1/requests` — what this member has asked for, and who answered. */
    public function myRequests(Request $request): JsonResponse
    {
        $rows = GiftRequest::with('listing')
            ->where('requester_id', $request->user()->id)
            ->latest()
            ->paginate(15);

        return ApiResponse::paginated($rows, fn (GiftRequest $r) => [
            'id' => $r->id,
            'status' => $r->status,
            'message' => $r->message,
            'created_at' => $r->created_at?->toIso8601String(),
            'listing' => $r->listing ? GiftController::card($r->listing) : null,
        ]);
    }

    /** `GET /api/v1/gifts/mine` — the gifts this member has given. */
    public function myGifts(Request $request): JsonResponse
    {
        $rows = Listing::with('giver')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(15);

        return ApiResponse::paginated($rows, fn (Listing $l) => GiftController::card($l) + [
            'claim_status' => $l->claim_status,
            'is_live' => $l->published_at !== null,
        ]);
    }

    /** `GET /api/v1/handovers` — the live arrangements this member is part of. */
    public function myHandovers(Request $request): JsonResponse
    {
        $user = $request->user();

        $rows = Handover::with('listing')
            ->where(fn ($q) => $q->where('recipient_id', $user->id)->orWhere('donor_id', $user->id))
            ->latest()
            ->paginate(15);

        return ApiResponse::paginated($rows, fn (Handover $h) => [
            'id' => $h->id,
            'status' => $h->status,
            // ধাপ A3: `method` is the settled choice (null until the recipient picks);
            // `methods` is what the donor offered. The old key keeps its old meaning, so an
            // existing app shows "not settled yet" instead of a method that was never agreed.
            'method' => $h->chosenMethod(),
            'methods' => $h->offers(),
            'awaiting_method_choice' => $h->hasChosenMethod() ? false : true,
            'scheduled_at' => $h->scheduled_at?->toIso8601String(),
            'role' => $h->donor_id === $user->id ? 'donor' : 'recipient',
            'listing' => $h->listing ? GiftController::card($h->listing) : null,
            // The PIN is never sent: the app shows the journey, and the code is read at the hub.
            'has_pin' => filled($h->verification_pin),
        ]);
    }
}
