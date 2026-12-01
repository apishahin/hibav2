<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ward extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
    ];

    public function safeHubs(): HasMany
    {
        return $this->hasMany(SafeHub::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
