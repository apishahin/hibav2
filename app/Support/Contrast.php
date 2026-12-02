<?php

namespace App\Support;

/**
 * WCAG 2.1 contrast maths for the palette screen.
 *
 * Stewards can save any hex triplet, so the only honest thing the screen can do
 * is measure what they saved and say whether normal text (4.5:1) and large text
 * or UI borders (3:1) still pass. Nothing here guesses.
 */
class Contrast
{
    /** Relative luminance per WCAG 2.1 §1.4.3. */
    public static function luminance(string $hex): float
    {
        $hex = ltrim(trim($hex), '#');

        if (strlen($hex) === 3) {
            $hex = $hex[0].$hex[0].$hex[1].$hex[1].$hex[2].$hex[2];
        }

        if (! preg_match('/^[0-9a-fA-F]{6}$/', $hex)) {
            return 0.0;
        }

        $channels = [];
        foreach ([0, 2, 4] as $offset) {
            $c = hexdec(substr($hex, $offset, 2)) / 255;
            $channels[] = $c <= 0.04045 ? $c / 12.92 : (($c + 0.055) / 1.055) ** 2.4;
        }

        return 0.2126 * $channels[0] + 0.7152 * $channels[1] + 0.0722 * $channels[2];
    }

    /** Ratio between two colours, always ≥ 1. */
    public static function ratio(string $a, string $b): float
    {
        $la = self::luminance($a);
        $lb = self::luminance($b);

        $light = max($la, $lb);
        $dark = min($la, $lb);

        return round(($light + 0.05) / ($dark + 0.05), 2);
    }

    /**
     * The pairs that actually appear in the shipped UI.
     *
     * @return array<int, array{label: string, fg: string, bg: string, min: float, ratio: float, pass: bool}>
     */
    public static function pairs(array $tokens): array
    {
        $get = fn (string $key, string $fallback) => $tokens[$key] ?? $fallback;

        $canvas = $get('color_canvas', '#F8FAF9');
        $card = $get('color_card', '#FFFFFF');

        $pairs = [
            ['Primary text on canvas', $get('color_primary', '#0D725C'), $canvas, 4.5],
            ['Primary text on card', $get('color_primary', '#0D725C'), $card, 4.5],
            ['Secondary text on card', $get('color_secondary', '#D97706'), $card, 4.5],
            ['White on primary button', '#FFFFFF', $get('color_primary', '#0D725C'), 4.5],
            ['White on primary hover', '#FFFFFF', $get('color_primary_hover', '#095242'), 4.5],
            ['Primary on light tint', $get('color_primary', '#0D725C'), $get('color_primary_light', '#E6F4F1'), 4.5],
            ['Body text on canvas', '#1F2937', $canvas, 4.5],
            ['Body text on card', '#1F2937', $card, 4.5],
            ['UI border on canvas', $get('color_primary', '#0D725C'), $canvas, 3.0],
        ];

        return array_map(function (array $pair) {
            [$label, $fg, $bg, $min] = $pair;
            $ratio = self::ratio($fg, $bg);

            return [
                'label' => $label,
                'fg' => $fg,
                'bg' => $bg,
                'min' => $min,
                'ratio' => $ratio,
                'pass' => $ratio >= $min,
            ];
        }, $pairs);
    }

    /** @return array{checked: int, failing: int} */
    public static function summary(array $pairs): array
    {
        $failing = count(array_filter($pairs, fn (array $p) => ! $p['pass']));

        return ['checked' => count($pairs), 'failing' => $failing];
    }
}
