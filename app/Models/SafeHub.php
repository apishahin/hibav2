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
        'has_cctv' => 'boolean',
        'has_rain_canopy' => 'boolean',
        'latitude' => 'float',
        'longitude' => 'float',
    ];

    /** ধাপ B — where this hub sits in the division → union tree. */
    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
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
