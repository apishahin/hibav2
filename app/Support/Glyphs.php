<?php

namespace App\Support;

/**
 * Categories carry an emoji glyph in the database (❄️ 📚 🍼 …). Emoji depends on the
 * reader's font having coloured glyphs — on a locked-down Windows browser or a headless
 * check they render as empty boxes. The rest of the site draws with Material Symbols, so
 * each category slug gets the matching symbol name here, with a neutral fallback.
 */
class Glyphs
{
    private const SYMBOLS = [
        'winter_warmth' => 'ac_unit',
        'books_study' => 'menu_book',
        'kids_baby' => 'child_care',
        'home_kitchen' => 'countertops',
        'electronics' => 'devices',
        'medical_mobility' => 'accessible',
        'food_pantry' => 'soup_kitchen',
        'all' => 'apps',
    ];

    public static function forCategory(?string $slug): string
    {
        return self::SYMBOLS[(string) $slug] ?? 'category';
    }
}
