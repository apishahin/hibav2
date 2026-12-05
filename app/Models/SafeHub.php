<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SafeHub extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'micro_spots' => 'array',
        'is_active' => 'boolean',
        'has_cctv' => 'boolean',
        'has_rain_canopy' => 'boolean',
        'latitude' => 'float',
        'longitude' => 'float',
    ];

    /** Only hubs a steward has left switched on can be offered to a member. */
    public function scopeActive($q)
    {
        return $q->where('is_active', true);
    }

    /** ধাপ B — where this hub sits in the division → union tree. */
    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    /** "ধানমন্ডি · ঢাকা" — the area line printed under the hub's name. */
    public function areaLabel(): ?string
    {
        if (! $this->location) {
            return null;
        }

        return collect($this->location->ancestry())
            ->take(3)
            ->reverse()
            ->pluck('name_bn')
            ->filter()
            ->implode(' · ');
    }

    /** The first micro-spot a steward defined, if any — never invented. */
    public function defaultSpot(): ?string
    {
        return $this->micro_spots[0]['name'] ?? null;
    }

    public function ward(): BelongsTo
    {
        return $this->belongsTo(Ward::class);
    }

    public function listings(): HasMany
    {
        return $this->hasMany(Listing::class);
    }

    public function handovers(): HasMany
    {
        return $this->hasMany(Handover::class);
    }
}
