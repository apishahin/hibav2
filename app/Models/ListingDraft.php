<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * ধাপ A6 — one member's half-written gift.
 *
 * `payload` is whatever the form had filled in, keyed by the form's own field names. Nothing in it
 * is trusted when it comes back: the controller validates every value again on publish, and the
 * view only ever prints values it has escaped. The draft is a convenience, not an authority.
 */
class ListingDraft extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['payload' => 'array'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** The field names a draft may carry — anything else in the payload is dropped on save. */
    public const ALLOWED = [
        'title', 'description', 'category', 'condition', 'location_id', 'area',
        'latitude', 'longitude', 'safe_hub_id', 'visible_days', 'handover_mode', 'step',
    ];

    /** Keep only the fields the form owns, trimmed, and no longer than their column allows. */
    public static function tidy(array $payload): array
    {
        $limits = ['title' => 120, 'description' => 1000, 'area' => 80];
        $out = [];

        foreach (self::ALLOWED as $key) {
            if (! array_key_exists($key, $payload)) {
                continue;
            }

            $value = $payload[$key];

            if (is_string($value)) {
                $value = trim(mb_substr($value, 0, $limits[$key] ?? 120));
            }

            // Empty strings are not worth storing — a draft is what is left to do.
            if ($value === '' || $value === null) {
                continue;
            }

            // Ids and numbers stay numeric. This is a second belt beside the browser fix: a draft
            // that stored a hub *label* where an id belongs would fail validation on publish and
            // blame the member for something they never typed.
            if (in_array($key, ['location_id', 'safe_hub_id', 'visible_days'], true) && ! is_numeric($value)) {
                continue;
            }

            $out[$key] = $value;
        }

        return $out;
    }
}
