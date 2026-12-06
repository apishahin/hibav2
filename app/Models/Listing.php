<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Listing extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'photo_paths' => 'array',
        'is_urgent' => 'boolean',
        'ready_today' => 'boolean',
        'mediator_assisted' => 'boolean',
        'distance_km' => 'float',
        'latitude' => 'float',
        'longitude' => 'float',
        'item_weight_kg' => 'float',
        'published_at' => 'datetime',
        // ধাপ C: when this gift stops being public, and when it was last extended
        'claim_deadline_at' => 'datetime',
        'extended_at' => 'datetime',
    ];

    public function giver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /** ধাপ B — the tree node the gift is handed over from. */
    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function safeHub(): BelongsTo
    {
        return $this->belongsTo(SafeHub::class);
    }

    public function requests(): HasMany
    {
        return $this->hasMany(Request::class);
    }

    public function abuseReports(): HasMany
    {
        return $this->hasMany(AbuseReport::class);
    }

    public function handover(): HasOne
    {
        return $this->hasOne(Handover::class);
    }

    /**
     * URL of the cover photo.
     *
     * Three shapes exist in `photo_paths`: v1 artwork ("/images/x.jpg"), a local
     * upload ("/storage/listings/…webp", served through the public/storage symlink)
     * and a remote upload (a full https URL when the R2 disk is active). All three
     * work as-is in an <img src>, so they are returned unchanged.
     */
    public function primaryPhoto(): string
    {
        $photos = array_values(array_filter((array) ($this->photo_paths ?? [])));

        return $photos[0] ?? '/images/eb491abf17c5.jpg';
    }

    /**
     * Human label for the stored category slug ("winter_warmth" -> "Winter Warmth").
     */
    public function categoryLabel(): string
    {
        $label = \App\Models\Category::where('slug', $this->category)->value('label');

        return $label ?? \Illuminate\Support\Str::headline((string) $this->category);
    }

    /**
     * Human label for the stored condition slug ("gently_used" -> "Gently Used").
     */
    public function conditionLabel(): string
    {
        return match ($this->condition) {
            'like_new' => 'Like New',
            'gently_used' => 'Gently Used',
            'functional' => 'Functional',
            default => \Illuminate\Support\Str::headline((string) $this->condition),
        };
    }

    public function isAvailable(): bool
    {
        return $this->claim_status === 'available';
    }

    /**
     * Scope the discovery feed by the filters present in the existing UI:
     * category pill, area select, condition select, handover mode and sort.
     */
    public function scopeFiltered(Builder $query, array $filters): Builder
    {
        return $query
            ->when(filled($filters['category'] ?? null) && $filters['category'] !== 'all',
                fn (Builder $q) => $q->where('category', $filters['category']))
            ->when(filled($filters['area'] ?? null) && $filters['area'] !== 'dhaka-all',
                fn (Builder $q) => $q->where('area_key', $filters['area']))
            // ধাপ B: a tree node filters its whole subtree, so "Dhaka" finds a gift in
            // Mirpur and "Dhaka district" does not also return Sylhet's listings.
            ->when(! empty($filters['location_id']), function (Builder $q) use ($filters) {
                $node = \App\Models\Location::find($filters['location_id']);
                if ($node) {
                    $q->whereIn('location_id', $node->subtreeIds());
                }
            })
            ->when(filled($filters['condition'] ?? null) && $filters['condition'] !== 'all',
                fn (Builder $q) => $q->where('condition', $filters['condition']))
            ->when(filled($filters['handover'] ?? null) && $filters['handover'] !== 'all',
                fn (Builder $q) => $q->where('handover_mode', $filters['handover']))
            ->when(filled($filters['search'] ?? null), function (Builder $q) use ($filters) {
                $term = '%'.mb_strtolower($filters['search']).'%';
                $q->where(function (Builder $inner) use ($term) {
                    $inner->whereRaw('lower(title) like ?', [$term])
                        ->orWhereRaw('lower(description) like ?', [$term])
                        ->orWhereRaw('lower(area) like ?', [$term])
                        ->orWhereHas('giver', fn (Builder $g) => $g->whereRaw('lower(name) like ?', [$term]));
                });
            })
            // ধাপ E: `distance_km` on a listing was never measured (the old create path wrote a
            // flat 1.0), so it is no longer allowed to decide an order. "Nearest" now means the
            // order a neighbour can actually trust: same area first, then the newest.
            ->when(($filters['sort'] ?? 'curated') === 'curated',
                fn (Builder $q) => $q->orderBy('sort_weight')->orderByDesc('published_at'))
            ->when(($filters['sort'] ?? null) === 'nearest',
                fn (Builder $q) => $q
                    ->orderByRaw('case when area_key = ? then 0 else 1 end', [(string) ($filters['viewer_area_key'] ?? '')])
                    ->orderByDesc('published_at'))
            ->when(($filters['sort'] ?? null) === 'newest',
                fn (Builder $q) => $q->orderByDesc('published_at'))
            ->when(($filters['sort'] ?? null) === 'expiring',
                fn (Builder $q) => $q->orderByDesc('is_urgent')->orderBy('claim_deadline_at'))
            ->when(($filters['sort'] ?? null) === 'trust',
                fn (Builder $q) => $q->orderByDesc(
                    \App\Models\User::select('karma_points')->whereColumn('users.id', 'listings.user_id')
                ))
            ->when(! empty($filters['hubs']), function (Builder $q) use ($filters) {
                $q->whereIn('safe_hub_id', (array) $filters['hubs']);
            })
            ->when(! empty($filters['areas']), function (Builder $q) use ($filters) {
                $q->whereIn('area_key', (array) $filters['areas']);
            })
            // The old "within N km" filter read the same unmeasured column. Until a listing has
            // a coordinate, a distance filter cannot honestly be offered — see E3 in DECISIONS §13.
            ->when(! empty($filters['conditions']), function (Builder $q) use ($filters) {
                $q->whereIn('condition', (array) $filters['conditions']);
            })
            ->when(! empty($filters['ready_today']), function (Builder $q) {
                $q->where('ready_today', true);
            })
            ->when(! empty($filters['mediator']), function (Builder $q) {
                $q->where('mediator_assisted', true);
            })
            ->when(! empty($filters['safe_weather']), function (Builder $q) {
                $q->whereHas('safeHub', fn (Builder $h) => $h->where('has_cctv', true)->where('has_rain_canopy', true));
            })
            ->when(! empty($filters['urgent']), function (Builder $q) {
                $q->where('is_urgent', true);
            })
            ->when(($filters['status'] ?? 'available') !== 'any', function (Builder $q) use ($filters) {
                $q->where('claim_status', $filters['status'] ?? 'available');
            });
    }

    /**
     * How long ago the gift was listed, in the words the catalog prints.
     */
    public function listedAgo(): string
    {
        $at = $this->published_at ?? $this->created_at;

        if (! $at) {
            return 'Just now';
        }

        $mins = (int) $at->diffInMinutes(now());

        return match (true) {
            $mins < 1 => 'Just now',
            $mins < 60 => $mins.' min ago',
            $mins < 1440 => intdiv($mins, 60).' hr ago',
            default => intdiv($mins, 1440).' day ago',
        };
    }

    /**
     * The micro-spot line printed under a card's hub name.
     */
    public function hubLine(): string
    {
        if (! $this->safeHub) {
            return 'Handover point to be agreed';
        }

        $spot = $this->safeHub->micro_spots[0]['decal'] ?? null;
        $spot = $spot ? '#'.ltrim(ltrim($spot, '#'), '0') : null;

        return trim($this->safeHub->name_en.($spot ? ' (Table '.$spot.')' : ''));
    }
}
