<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * One node of division → district → upazila → union / pourashava (→ ward).
 *
 * The tree is deliberately dumb: a level string and a parent. A steward can add a
 * union at 11pm without a deploy, and every screen walks it the same way.
 */
class Location extends Model
{
    public const LEVELS = ['division', 'district', 'upazila', 'union', 'pourashava', 'ward'];

    /** What a parent of each level may be — the admin form enforces this, not just the UI. */
    public const PARENT_OF = [
        'division' => null,
        'district' => 'division',
        'upazila' => 'district',
        'union' => 'upazila',
        'pourashava' => 'upazila',
        'ward' => null,   // a ward hangs off a union/pourashava/city — resolved by the steward
    ];

    public const LABELS = [
        'division' => 'বিভাগ',
        'district' => 'জেলা',
        'upazila' => 'উপজেলা',
        'union' => 'ইউনিয়ন',
        'pourashava' => 'পৌরসভা',
        'ward' => 'ওয়ার্ড',
    ];

    protected $guarded = ['id'];

    /**
     * The label a select prints. Union-level nodes repeat the upazila, because a member
     * reading "সদর" alone under a different upazila has no way to tell them apart.
     */
    public function getOptionLabelAttribute(): string
    {
        if (in_array($this->level, ['union', 'pourashava', 'ward'], true) && $this->parent_id) {
            $parent = $this->relationLoaded('parent') ? $this->parent : $this->parent()->first();

            if ($parent) {
                return $this->name_bn.' — '.$parent->name_bn;
            }
        }

        return $this->name_bn;
    }

    /**
     * One lowercase string per node for the client-side search box: its own names plus its
     * ancestors', so typing "কুমিল্লা" finds every union inside Cumilla without a query.
     */
    public function getSearchBlobAttribute(): string
    {
        $chain = $this->ancestry();

        $names = collect($chain)->pluck('name_bn')->merge(collect($chain)->pluck('name_en'));

        return mb_strtolower($names->filter()->implode(' '));
    }

    protected $casts = [
        'is_active' => 'boolean',
        'position' => 'integer',
        'latitude' => 'float',
        'longitude' => 'float',
        'parent_id' => 'integer',
    ];

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('position')->orderBy('name_en');
    }

    public function listings(): HasMany
    {
        return $this->hasMany(Listing::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function scopeActive(Builder $q): Builder
    {
        return $q->where('is_active', true);
    }

    public function scopeLevel(Builder $q, string $level): Builder
    {
        return $q->where('level', $level);
    }

    public function scopeSearch(Builder $q, string $term): Builder
    {
        $like = '%'.mb_strtolower(trim($term)).'%';

        return $q->where(function (Builder $inner) use ($like) {
            $inner->whereRaw('lower(name_en) like ?', [$like])
                ->orWhereRaw('lower(name_bn) like ?', [$like]);
        });
    }

    public function hasCoordinates(): bool
    {
        return $this->latitude !== null && $this->longitude !== null;
    }

    public function levelLabel(): string
    {
        return self::LABELS[$this->level] ?? ucfirst($this->level);
    }

    /**
     * Walks up the tree: "Dhanmondi (ward) · Dhaka (district) · Dhaka (division)".
     * Returns the names from this node to the root, nearest first.
     */
    public function ancestry(): array
    {
        $chain = [];
        $node = $this;
        $guard = 0;

        while ($node && $guard++ < 8) {
            $chain[] = $node;
            $node = $node->parent;
        }

        return $chain;
    }

    /** "ধানমন্ডি ১৫ · ধানমন্ডি · ঢাকা · ঢাকা" — every level that exists, root last. */
    public function pathLabel(string $field = 'name_bn'): string
    {
        return collect($this->ancestry())->pluck($field)->filter()->implode(' · ');
    }

    /**
     * Every id this node covers, including itself and everything below it.
     * Used by the listing filter: picking "Dhaka" must return a gift posted in Mirpur.
     */
    public function subtreeIds(): array
    {
        $ids = [$this->id];
        $frontier = [$this->id];

        for ($depth = 0; $depth < 6 && $frontier; $depth++) {
            $frontier = self::query()->whereIn('parent_id', $frontier)->pluck('id')->all();
            $ids = array_merge($ids, $frontier);
        }

        return $ids;
    }

    /** Nearest active node that actually has coordinates — the auto-detect landing spot. */
    public static function nearestWithCoordinates(float $lat, float $lng, ?string $level = null, ?float $maxKm = null): ?self
    {
        $best = self::query()
            ->active()
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->when($level, fn (Builder $q) => $q->where('level', $level))
            ->get()
            ->map(fn (self $l) => ['node' => $l, 'km' => \App\Support\Geo::haversineKm($lat, $lng, $l->latitude, $l->longitude)])
            ->sortBy('km')
            ->first();

        if (! $best) {
            return null;
        }

        if ($maxKm !== null && $best['km'] > $maxKm) {
            return null;
        }

        return $best['node'];
    }

    /**
     * The chain of nodes around a coordinate, ready for the form's dropdowns:
     * ['division' => 3, 'district' => 12, 'upazila' => 45, 'union' => null, ...].
     */
    public static function chainFor(?self $node): array
    {
        $chain = array_fill_keys(self::LEVELS, null);

        foreach ($node?->ancestry() ?? [] as $ancestor) {
            $chain[$ancestor->level] = $ancestor->id;
        }

        return $chain;
    }
}
