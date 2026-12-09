<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $guarded = ['id'];

    /**
     * How many listings are actually searchable in this category right now.
     *
     * `display_count` in this table is editorial copy — it was seeded with 1,240 for a database
     * holding seven gifts. A count on the page has to be a count, so the pills ask the table.
     * One query for the whole strip: the page should not pay for six COUNTs to draw a filter bar.
     */
    public static function liveCounts(): array
    {
        $rows = Listing::query()
            ->where('claim_status', 'available')
            ->selectRaw('category, count(*) as total')
            ->groupBy('category')
            ->pluck('total', 'category');

        $counts = [];

        foreach (static::query()->get(['slug', 'label']) as $category) {
            $counts[$category->slug] = (int) ($rows[$category->slug] ?? 0);
        }

        // "All Items" is the sum of the shelves, not a shelf of its own.
        $counts['all'] = array_sum(array_diff_key($counts, ['all' => true]));

        return $counts;
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('position');
    }
}
