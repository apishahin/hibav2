{{--
    Applies steward-saved palette tokens as CSS variable overrides.

    The tokens map onto the app's real design tokens, so saving a palette on the
    Branding & Appearance screen restyles the public site too — which is exactly
    what that screen promises ("Changes take effect globally across public feeds
    and member dashboards"). Nothing is emitted until a steward explicitly saves,
    so the shipped UI is untouched by default.
--}}
@php
    $theme = \App\Models\AdminSetting::remembered('theme', []);
    $enabled = (bool) ($theme['theme_override_enabled'] ?? false);
    $tokens = $enabled ? ($theme['tokens'] ?? []) : [];

    // palette key => [css variable, ...]
    $map = [
        'color_primary' => ['--color-primary'],
        'color_primary_hover' => ['--color-primary-container'],
        'color_primary_light' => ['--color-primary-fixed'],
        'color_secondary' => ['--color-secondary'],
        'color_secondary_light' => ['--color-secondary-fixed'],
        'color_canvas' => ['--color-surface', '--color-background'],
        'color_card' => ['--color-surface-container-lowest'],
    ];

    $declarations = [];
    foreach ($tokens as $key => $hex) {
        if (! is_string($hex) || ! preg_match('/^#[0-9a-fA-F]{6}$/', $hex)) {
            continue;
        }
        foreach ($map[$key] ?? [] as $var) {
            $declarations[] = $var.': '.$hex.';';
        }
    }
@endphp
@if($declarations)
    <style id="hiba-theme-overrides">{!! ':root {'.implode('', $declarations).'}' !!}</style>
@endif
