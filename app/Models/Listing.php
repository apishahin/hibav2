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
        'distance_km' => 'float',
        'item_weight_kg' => 'float',
        'published_at' => 'datetime',
    ];

    public function giver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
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

    public function primaryPhoto(): string
    {
        $photos = $this->photo_paths ?? [];

        return $photos[0] ?? '/images/placeholder.jpg';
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
            ->when(($filters['sort'] ?? 'curated') === 'curated',
                fn (Builder $q) => $q->orderBy('sort_weight')->orderBy('distance_km'))
            ->when(($filters['sort'] ?? null) === 'nearest',
                fn (Builder $q) => $q->orderBy('distance_km'))
            ->when(($filters['sort'] ?? null) === 'newest',
                fn (Builder $q) => $q->orderByDesc('published_at'))
            ->when(($filters['sort'] ?? null) === 'expiring',
                fn (Builder $q) => $q->orderByDesc('is_urgent')->orderBy('distance_km'));
    }
}
