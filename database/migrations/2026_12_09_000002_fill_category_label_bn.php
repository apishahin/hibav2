<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * ধাপ O — the Bangla category names the table always had room for.
 *
 * `categories.label_bn` was added with the first batch and used by the steward's Languages
 * screen, but nothing ever filled it: on a Bangla page the filter row read "Winter Warmth"
 * while the gifts under it read Bangla. The seeder now carries both names for a fresh install;
 * this brings an existing install in line, and only touches rows that are still empty — a name
 * a steward has since typed is left exactly as it is.
 */
return new class extends Migration
{
    private const NAMES = [
        'all' => 'সব উপহার',
        'winter_warmth' => 'শীতের উষ্ণতা',
        'books_study' => 'বই ও পড়াশোনা',
        'kids_baby' => 'শিশু ও বাচ্চা',
        'home_kitchen' => 'ঘর ও রান্নাঘর',
        'electronics' => 'ইলেকট্রনিক্স',
        'medical_mobility' => 'চিকিৎসা ও চলাচল',
        'food_pantry' => 'খাদ্য ও প্যান্ট্রি',
    ];

    public function up(): void
    {
        foreach (self::NAMES as $slug => $name) {
            DB::table('categories')
                ->where('slug', $slug)
                ->where(fn ($q) => $q->whereNull('label_bn')->orWhere('label_bn', ''))
                ->update(['label_bn' => $name, 'updated_at' => now()]);
        }
    }

    public function down(): void
    {
        // Nothing to undo: these are names, and an emptied column would only make the screen
        // English again. The seeder writes them back on any fresh install.
    }
};
