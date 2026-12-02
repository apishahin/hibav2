<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Backs the one admin screen that exists in the design export.
 *
 * The screen's JS exposes master-enable, 4 presets, 7 fine-grained tokens and a
 * reset-to-defaults action. Each of those now persists here instead of living in
 * the browser only.
 */
class BrandingController extends Controller
{
    /** The shipped platform palette (the design's "Emerald Aid" baseline). */
    public const DEFAULTS = [
        'color_primary' => '#0D725C',
        'color_primary_hover' => '#095242',
        'color_primary_light' => '#E6F4F1',
        'color_secondary' => '#B45309',
        'color_secondary_light' => '#FEF3C7',
        'color_canvas' => '#F8FAF9',
        'color_card' => '#FFFFFF',
    ];

    public const PRESETS = [
        'emerald' => [
            'label' => 'Emerald Aid',
            'color_primary' => '#0D725C',
            'color_primary_hover' => '#095242',
            'color_primary_light' => '#E6F4F1',
            'color_secondary' => '#B45309',
            'color_secondary_light' => '#FEF3C7',
            'color_canvas' => '#F8FAF9',
            'color_card' => '#FFFFFF',
        ],
        'sunlight' => [
            'label' => 'Warm Sunlight',
            'color_primary' => '#B45309',
            'color_primary_hover' => '#92400E',
            'color_primary_light' => '#FFFBEB',
            'color_secondary' => '#047857',
            'color_secondary_light' => '#D1FAE5',
            'color_canvas' => '#FFFBEB',
            'color_card' => '#FFFFFF',
        ],
        'indigo' => [
            'label' => 'Dignity Indigo',
            'color_primary' => '#4338CA',
            'color_primary_hover' => '#3730A3',
            'color_primary_light' => '#EEF2FF',
            'color_secondary' => '#E11D48',
            'color_secondary_light' => '#FFE4E6',
            'color_canvas' => '#F8FAF9',
            'color_card' => '#FFFFFF',
        ],
        'slate' => [
            'label' => 'Minimalist Slate',
            'color_primary' => '#1E293B',
            'color_primary_hover' => '#0F172A',
            'color_primary_light' => '#F1F5F9',
            'color_secondary' => '#2563EB',
            'color_secondary_light' => '#DBEAFE',
            'color_canvas' => '#F8FAF9',
            'color_card' => '#FFFFFF',
        ],
    ];

    public function edit(): View
    {
        $saved = AdminSetting::get('theme', []);
        $tokens = array_merge(self::DEFAULTS, $saved['tokens'] ?? []);

        // Measured, not claimed: every saved token is run through WCAG maths so the
        // screen can show the ratios instead of asserting "accessible".
        $contrastPairs = \App\Support\Contrast::pairs($tokens);

        return view('pages.admin.branding', [
            'contrastPairs' => $contrastPairs,
            'contrastSummary' => \App\Support\Contrast::summary($contrastPairs),
            'presetContrast' => collect(self::PRESETS)->map(fn (array $preset) => [
                'label' => $preset['label'],
                'failing' => \App\Support\Contrast::summary(\App\Support\Contrast::pairs($preset))['failing'],
            ])->all(),
            'theme' => [
                'theme_override_enabled' => (bool) ($saved['theme_override_enabled'] ?? false),
                'tokens' => $tokens,
                'updated_by' => $saved['updated_by'] ?? null,
                'updated_at' => $saved['updated_at'] ?? null,
            ],
            'defaults' => self::DEFAULTS,
            'presets' => self::PRESETS,
            'activePreset' => $this->matchPreset($tokens),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'theme_override_enabled' => ['nullable', 'boolean'],
            'tokens' => ['required', 'array'],
            'tokens.*' => ['required', 'string', 'regex:/^#[0-9a-fA-F]{6}$/'],
        ]);

        AdminSetting::put('theme', [
            'theme_override_enabled' => $request->boolean('theme_override_enabled'),
            'tokens' => array_intersect_key($data['tokens'], self::DEFAULTS),
            'updated_by' => $request->user()->name,
            'updated_at' => now()->toIso8601String(),
        ]);

        return redirect()->route('admin.branding')
            ->with('status', 'Palette configuration saved and applied globally.');
    }

    /** "Reset to Platform Defaults" — clears overrides entirely. */
    public function reset(): RedirectResponse
    {
        AdminSetting::put('theme', [
            'theme_override_enabled' => false,
            'tokens' => self::DEFAULTS,
            'updated_by' => auth()->user()?->name,
            'updated_at' => now()->toIso8601String(),
        ]);

        return redirect()->route('admin.branding')
            ->with('status', 'Reverted to the platform default palette.');
    }

    /** Load one of the four quick-starter presets without saving it. */
    public function loadPreset(Request $request, string $preset): RedirectResponse
    {
        abort_unless(isset(self::PRESETS[$preset]), 404);

        AdminSetting::put('theme', [
            'theme_override_enabled' => true,
            'tokens' => array_intersect_key(self::PRESETS[$preset], self::DEFAULTS),
            'updated_by' => $request->user()->name,
            'updated_at' => now()->toIso8601String(),
        ]);

        return redirect()->route('admin.branding')
            ->with('status', self::PRESETS[$preset]['label'].' preset loaded — review the tokens, then save.');
    }

    private function matchPreset(array $tokens): ?string
    {
        foreach (self::PRESETS as $key => $preset) {
            $same = true;
            foreach (self::DEFAULTS as $token => $_) {
                if (($tokens[$token] ?? null) !== ($preset[$token] ?? null)) {
                    $same = false;
                    break;
                }
            }
            if ($same) {
                return $key;
            }
        }

        return null;
    }
}
