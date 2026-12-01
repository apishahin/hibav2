<?php

namespace App\Services;

/**
 * The short condition labels the catalog cards and chips print.
 * Kept in one place so a card and its filter can never disagree.
 */
class CatalogCopy
{
    public static function condition(?string $condition): string
    {
        return match ($condition) {
            'like_new' => 'Like New',
            'gently_used' => 'Gently Used',
            'functional' => 'Needs TLC',
            default => 'Pre-loved',
        };
    }
}
