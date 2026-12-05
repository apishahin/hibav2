<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Request extends Model
{
    // Explicit table name: "requests" is not the plural of "Request" for Eloquent's inflector.
    protected $table = 'requests';

    protected $guarded = ['id'];

    protected $casts = [
        // ধাপ B: the requester's position at the moment they asked
        'latitude' => 'float',
        'longitude' => 'float',
        // ধাপ C: what the requester asked for in time and method — a preference, not a booking
        'preferred_at' => 'datetime',
        'handover_methods' => 'array',
    ];

    public function listing(): BelongsTo
    {
        return $this->belongsTo(Listing::class);
    }

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requester_id');
    }
}
