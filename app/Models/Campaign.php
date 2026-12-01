<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Campaign extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function progressPercent(): int
    {
        if ($this->goal_count <= 0) {
            return 0;
        }

        return (int) min(100, round($this->raised_count / $this->goal_count * 100));
    }
}
