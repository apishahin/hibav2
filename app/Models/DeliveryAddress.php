<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeliveryAddress extends Model
{
    protected $guarded = ['id'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Single-line postal address for the courier card. */
    public function oneLine(): string
    {
        return collect([$this->line1, $this->area, $this->city, $this->postcode])
            ->filter()
            ->implode(', ');
    }
}
