<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CivicClaim extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'claimed_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function nextReference(string $type = 'certificate'): string
    {
        $year = now()->format('Y');
        $prefix = $type === 'mediator_card' ? 'DH-MED' : 'DH-GOLD';

        return sprintf('%s-%s-%04d', $prefix, $year, static::where('type', $type)->count() + 1);
    }
}
