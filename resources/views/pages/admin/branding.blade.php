@extends('layouts.admin')

@section('title', 'Branding & Appearance · Steward Portal')

@section('content')

{{-- Phone layout — steward_branding_appearance_phone_layout_admin_branding_and_appearance --}}
<div class="lg:hidden px-gutter-mobile pt-space-md">@include('pages.admin.partials.branding-mobile')</div>

<div class="hidden lg:block w-full px-space-xl py-space-xl"><div class="flex flex-col w-full">
<!-- Top Navigation & Action Header -->
<div class="flex flex-col xl:flex-row xl:items-center justify-between gap-space-lg mb-space-xl">
<div>
<div class="flex items-center gap-2 text-on-surface-variant font-label-sm text-label-sm mb-1.5">
<span>Settings</span>
<span class="material-symbols-outlined text-[14px]">chevron_right</span>
<span>Branding & Appearance</span>
<span class="material-symbols-outlined text-[14px]">chevron_right</span>
<span class="text-primary font-semibold">Color Palettes & Theming</span>
</div>
<div class="flex items-baseline gap-space-sm">
<h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">Theme & Dynamic Color Palettes</h1>
<span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant hidden md:inline">থিম এবং কাস্টম রঙ কনফিগারেশন</span>
</div>
<p class="font-body-md text-body-md text-on-surface-variant max-w-3xl mt-1">
        All custom color palettes are completely optional. Enable custom overrides or revert to default platform styling with a single click. Changes take effect globally across public feeds and member dashboards.
      </p>
</div>
<!-- Global CTA Buttons -->
<div class="flex flex-wrap items-center gap-space-sm self-start xl:self-center shrink-0 max-w-full">
<form method="POST" action="{{ route('admin.branding.reset') }}">
<button class="inline-flex items-center gap-2 px-space-md py-2.5 rounded-lg bg-surface-container hover:bg-surface-container-high text-on-surface font-label-lg text-label-lg transition-all shadow-sm" type="submit" onclick="return confirm('Revert every token to the platform default palette?')">
<span class="material-symbols-outlined text-[18px]">restart_alt</span>
<span>Reset to Platform Defaults</span>
</button>
@csrf
</form>
<button class="inline-flex items-center gap-2 px-space-lg py-2.5 rounded-lg bg-primary hover:bg-primary-container text-on-primary font-label-lg text-label-lg shadow-sm hover:shadow transition-all" id="btnSavePalette" type="submit" form="paletteForm">
<span class="material-symbols-outlined text-[18px]">check_circle</span>
<span>Save Palette Configuration</span>
</button>
</div>
</div>
<form id="paletteForm" data-updated-by="{{ auth()->user()->name }}" method="POST" action="{{ route('admin.branding.save') }}">
@csrf
<input type="hidden" name="theme_override_enabled" value="0"/>
<input type="hidden" name="tokens[color_primary]" value="{{ $theme['tokens']['color_primary'] }}" id="in_color_primary"/>
<input type="hidden" name="tokens[color_primary_hover]" value="{{ $theme['tokens']['color_primary_hover'] }}" id="in_color_primary_hover"/>
<input type="hidden" name="tokens[color_primary_light]" value="{{ $theme['tokens']['color_primary_light'] }}" id="in_color_primary_light"/>
<input type="hidden" name="tokens[color_secondary]" value="{{ $theme['tokens']['color_secondary'] }}" id="in_color_secondary"/>
<input type="hidden" name="tokens[color_secondary_light]" value="{{ $theme['tokens']['color_secondary_light'] }}" id="in_color_secondary_light"/>
<input type="hidden" name="tokens[color_canvas]" value="{{ $theme['tokens']['color_canvas'] }}" id="in_color_canvas"/>
<input type="hidden" name="tokens[color_card]" value="{{ $theme['tokens']['color_card'] }}" id="in_color_card"/>
<input type="hidden" name="theme_override_enabled" value="1" id="overrideEnabledField"/>

<!-- Global Master Toggle Banner -->
<div class="rounded-xl bg-surface-container-low p-space-lg mb-space-xl relative overflow-hidden shadow-sm">
<div class="absolute -right-16 -top-16 w-56 h-56 rounded-full bg-primary/5 blur-2xl pointer-events-none"></div>
<div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-space-md relative z-10">
<div class="flex items-start gap-space-md">
<div class="w-12 h-12 rounded-xl bg-primary-container/20 text-primary flex items-center justify-center shrink-0 mt-0.5">
<span class="material-symbols-outlined text-[26px]">palette</span>
</div>
<div class="space-y-1">
<div class="flex items-center gap-space-sm flex-wrap">
<span class="font-title-md text-title-md text-on-surface">Enable Custom Theme Overrides</span>
<span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm" id="badgeActiveMode">
<span class="w-2 h-2 rounded-full bg-secondary"></span>
              Optional Overrides Active
            </span>
<span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">ঐচ্ছিক কাস্টম রঙ নিয়ন্ত্রণ</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant max-w-2xl">
            When custom palettes are unset or disabled, Hiba automatically falls back to the core WCAG AA compliant theme tokens. Custom palettes allow fine-grained regional or seasonal branding without risking layout degradation.
          </p>
</div>
</div>
<!-- Toggle Switch Control -->
<div class="flex items-center gap-3 shrink-0 self-end lg:self-center pl-16 lg:pl-0">
<span class="font-label-md text-label-md text-on-surface-variant" id="toggleStatusLabel">Enabled</span>
<button aria-checked="true" class="relative inline-flex h-7 w-12 shrink-0 cursor-pointer rounded-full bg-primary p-0.5 transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-primary/20" id="masterOverrideSwitch" role="switch" type="button">
<span class="translate-x-5 pointer-events-none inline-block h-6 w-6 transform rounded-full bg-on-primary shadow-sm transition duration-200 ease-in-out" id="toggleKnob"></span>
</button>
</div>
</div>
</div>
<!-- Main Grid: Configurator on Left, Live Sandbox Preview on Right -->
<div class="grid grid-cols-1 xl:grid-cols-12 gap-space-xl items-start">
{{-- ── Measured contrast, not a claim ──
     Every pair below is computed with WCAG 2.1 maths from the tokens that are
     actually saved, so the screen can say 3.19:1 instead of "accessible". --}}
<section style="grid-column: 1 / -1;" class="rounded-2xl bg-surface-container-lowest shadow-sm p-space-md lg:p-space-lg flex flex-col gap-space-sm">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
        <div class="flex flex-col min-w-0">
            <h2 class="font-title-md text-title-md text-on-surface flex items-center gap-2">
                <span class="material-symbols-outlined text-primary">contrast</span>
                রঙের কনট্রাস্ট মাপা হয়েছে · Measured contrast
            </h2>
            <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant mt-0.5">
                WCAG 2.1 হিসাবে গণনা — সাধারণ লেখার জন্য ৪.৫:১, বড় লেখা ও বর্ডারের জন্য ৩:১ দরকার।
            </p>
        </div>
        @php $failing = $contrastSummary['failing']; @endphp
        <span class="shrink-0 inline-flex items-center gap-1.5 px-3 py-1 rounded-full font-label-sm text-label-sm font-semibold
                     {{ $failing === 0 ? 'bg-primary-fixed text-on-primary-fixed' : 'bg-error-container text-on-error-container' }}">
            <span class="material-symbols-outlined text-[16px]">{{ $failing === 0 ? 'check_circle' : 'error' }}</span>
            {{ $contrastSummary['checked'] - $failing }}/{{ $contrastSummary['checked'] }} পাস
            @if($failing > 0) · {{ $failing }}টি ব্যর্থ @endif
        </span>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-space-sm">
        @foreach($contrastPairs as $pair)
            <div class="flex items-center justify-between gap-2 p-2.5 rounded-xl bg-surface-container-low min-w-0">
                <div class="flex items-center gap-2 min-w-0">
                    <span class="w-8 h-8 rounded-lg border border-outline-variant shrink-0 flex items-center justify-center font-label-sm text-label-sm font-bold"
                          style="background: {{ $pair['bg'] }}; color: {{ $pair['fg'] }};" aria-hidden="true">Aa</span>
                    <span class="flex flex-col min-w-0">
                        <span class="font-label-md text-label-md text-on-surface truncate">{{ $pair['label'] }}</span>
                        <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant truncate">{{ $pair['fg'] }} on {{ $pair['bg'] }}</span>
                    </span>
                </div>
                <span class="shrink-0 font-label-sm text-label-sm font-semibold {{ $pair['pass'] ? 'text-primary' : 'text-error' }}">
                    {{ $pair['ratio'] }}:1
                </span>
            </div>
        @endforeach
    </div>

    <div class="flex flex-wrap gap-1.5 pt-1">
        @foreach($presetContrast as $preset)
            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-surface-container text-on-surface-variant font-label-sm text-label-sm">
                {{ $preset['label'] }}
                <span class="{{ $preset['failing'] === 0 ? 'text-primary' : 'text-error' }} font-semibold">
                    {{ $preset['failing'] === 0 ? '✓ সব পাস' : $preset['failing'].'টি ব্যর্থ' }}
                </span>
            </span>
        @endforeach
    </div>
</section>

<!-- LEFT PANEL: Presets + Detailed Token Configurator (7 Columns) -->
<div class="xl:col-span-7 flex flex-col gap-space-xl">
<!-- Presets Quick Starters -->
<div class="rounded-xl bg-surface-container-lowest p-space-lg shadow-sm">
<div class="flex items-center justify-between mb-space-md">
<div>
<div class="flex items-center gap-2">
<h2 class="font-title-md text-title-md text-on-surface">Preset Palette Quick-Starters</h2>
<span class="px-2 py-0.5 rounded-full bg-surface-container font-label-sm text-label-sm text-on-surface-variant">Optional Base</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">Select an accessible baseline or clone tokens into editable state.</p>
</div>
<span class="material-symbols-outlined text-outline text-[20px]">tune</span>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
<!-- Preset 1 -->
<div class="preset-card active-preset p-space-md rounded-xl bg-surface-container-low hover:bg-surface-container transition-all cursor-pointer relative" data-preset-hover="#095242" data-preset-light="#E6F4F1" data-preset-primary="#0D725C" data-preset-sec-container="#FEF3C7" data-preset-secondary="#B45309">
<div class="flex items-center justify-between mb-2">
<div class="font-title-sm text-title-sm text-on-surface">Emerald Aid</div>
<span class="inline-flex items-center gap-1 text-[11px] font-semibold text-primary">
<span class="material-symbols-outlined text-[14px]">check</span> Active Base
              </span>
</div>
<div class="font-body-sm text-body-sm text-on-surface-variant mb-3">Original Dignified Mutual Aid aesthetic</div>
<div class="flex items-center gap-2 mb-3">
<div class="w-6 h-6 rounded-md bg-[#0D725C] shadow-sm" title="Brand: #0D725C"></div>
<div class="w-6 h-6 rounded-md bg-[#095242] shadow-sm" title="Hover: #095242"></div>
<div class="w-6 h-6 rounded-md bg-[#E6F4F1] shadow-sm" title="Tint: #E6F4F1"></div>
<div class="w-6 h-6 rounded-md bg-[#D97706] shadow-sm" title="Accent: #D97706"></div>
<div class="w-6 h-6 rounded-md bg-[#FEF3C7] shadow-sm" title="Amber: #FEF3C7"></div>
</div>
<button class="w-full py-1.5 px-space-sm rounded-lg bg-surface-container-lowest text-primary font-label-sm text-label-sm hover:bg-primary hover:text-on-primary transition-colors text-center" type="button">
              Load Preset Tokens
            </button>
</div>
<!-- Preset 2 -->
<div class="preset-card p-space-md rounded-xl bg-surface-container-low hover:bg-surface-container transition-all cursor-pointer relative" data-preset-hover="#92400E" data-preset-light="#FFFBEB" data-preset-primary="#B45309" data-preset-sec-container="#D1FAE5" data-preset-secondary="#047857">
<div class="flex items-center justify-between mb-2">
<div class="font-title-sm text-title-sm text-on-surface">Warm Sunlight</div>
<span class="font-label-sm text-label-sm text-on-surface-variant">Amber & Teal</span>
</div>
<div class="font-body-sm text-body-sm text-on-surface-variant mb-3">Optimistic neighborhood solidarity</div>
<div class="flex items-center gap-2 mb-3">
<div class="w-6 h-6 rounded-md bg-[#D97706] shadow-sm" title="#D97706"></div>
<div class="w-6 h-6 rounded-md bg-[#B45309] shadow-sm" title="#B45309"></div>
<div class="w-6 h-6 rounded-md bg-[#FFFBEB] shadow-sm" title="#FFFBEB"></div>
<div class="w-6 h-6 rounded-md bg-[#059669] shadow-sm" title="#059669"></div>
<div class="w-6 h-6 rounded-md bg-[#D1FAE5] shadow-sm" title="#D1FAE5"></div>
</div>
<button class="w-full py-1.5 px-space-sm rounded-lg bg-surface-container-lowest text-on-surface font-label-sm text-label-sm hover:bg-primary hover:text-on-primary transition-colors text-center" type="button">
              Load Preset Tokens
            </button>
</div>
<!-- Preset 3 -->
<div class="preset-card p-space-md rounded-xl bg-surface-container-low hover:bg-surface-container transition-all cursor-pointer relative" data-preset-hover="#3730A3" data-preset-light="#EEF2FF" data-preset-primary="#4338CA" data-preset-sec-container="#FFE4E6" data-preset-secondary="#E11D48">
<div class="flex items-center justify-between mb-2">
<div class="font-title-sm text-title-sm text-on-surface">Dignity Indigo</div>
<span class="font-label-sm text-label-sm text-on-surface-variant">Indigo & Rose</span>
</div>
<div class="font-body-sm text-body-sm text-on-surface-variant mb-3">High contrast institutional mutual aid</div>
<div class="flex items-center gap-2 mb-3">
<div class="w-6 h-6 rounded-md bg-[#4338CA] shadow-sm"></div>
<div class="w-6 h-6 rounded-md bg-[#3730A3] shadow-sm"></div>
<div class="w-6 h-6 rounded-md bg-[#EEF2FF] shadow-sm"></div>
<div class="w-6 h-6 rounded-md bg-[#E11D48] shadow-sm"></div>
<div class="w-6 h-6 rounded-md bg-[#FFE4E6] shadow-sm"></div>
</div>
<button class="w-full py-1.5 px-space-sm rounded-lg bg-surface-container-lowest text-on-surface font-label-sm text-label-sm hover:bg-primary hover:text-on-primary transition-colors text-center" type="button">
              Load Preset Tokens
            </button>
</div>
<!-- Preset 4 -->
<div class="preset-card p-space-md rounded-xl bg-surface-container-low hover:bg-surface-container transition-all cursor-pointer relative" data-preset-hover="#0F172A" data-preset-light="#F1F5F9" data-preset-primary="#1E293B" data-preset-sec-container="#DBEAFE" data-preset-secondary="#2563EB">
<div class="flex items-center justify-between mb-2">
<div class="font-title-sm text-title-sm text-on-surface">Minimalist Slate</div>
<span class="font-label-sm text-label-sm text-on-surface-variant">Slate & Blue</span>
</div>
<div class="font-body-sm text-body-sm text-on-surface-variant mb-3">Ultra crisp monochrome & clarity</div>
<div class="flex items-center gap-2 mb-3">
<div class="w-6 h-6 rounded-md bg-[#1E293B] shadow-sm"></div>
<div class="w-6 h-6 rounded-md bg-[#0F172A] shadow-sm"></div>
<div class="w-6 h-6 rounded-md bg-[#F1F5F9] shadow-sm"></div>
<div class="w-6 h-6 rounded-md bg-[#2563EB] shadow-sm"></div>
<div class="w-6 h-6 rounded-md bg-[#DBEAFE] shadow-sm"></div>
</div>
<button class="w-full py-1.5 px-space-sm rounded-lg bg-surface-container-lowest text-on-surface font-label-sm text-label-sm hover:bg-primary hover:text-on-primary transition-colors text-center" type="button">
              Load Preset Tokens
            </button>
</div>
</div>
</div>
<!-- Granular Token Configurator Tabs & Groups -->
<div class="rounded-xl bg-surface-container-lowest p-space-lg shadow-sm">
<div class="flex items-center justify-between pb-space-md mb-space-lg">
<div>
<h2 class="font-title-md text-title-md text-on-surface">Fine-Grained Token Override Controls</h2>
<p class="font-body-sm text-body-sm text-on-surface-variant">Each individual token has an independent 'Use Platform Default' fallback checkbox.</p>
</div>
<button class="text-primary hover:underline font-label-sm text-label-sm font-semibold" id="btnToggleAllDefaults" type="button">
            Toggle All to Defaults
          </button>
</div>
<!-- Section A: Primary Brand Elements -->
<div class="mb-space-xl">
<div class="flex items-center gap-2 mb-space-md pb-1 bg-surface-container-low px-3 py-1.5 rounded-lg">
<span class="material-symbols-outlined text-primary text-[18px]">verified</span>
<span class="font-label-lg text-label-lg text-on-surface uppercase tracking-wider">A. Primary Brand Tokens</span>
<span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant ml-auto">মূল ব্র্যান্ড রং</span>
</div>
<div class="space-y-space-md">
<!-- Row 1: Primary Brand -->
<div class="p-space-md rounded-xl bg-surface-container-low/60 flex flex-col md:flex-row md:items-center justify-between gap-space-md">
<div class="flex items-center gap-space-sm">
<input class="w-10 h-10 rounded-lg cursor-pointer bg-transparent border-0 p-0 shadow-sm" id="primaryColorPicker" type="color" value="#0D725C"/>
<div>
<div class="font-title-sm text-title-sm text-on-surface">Primary Brand Emerald</div>
<div class="font-body-sm text-body-sm text-on-surface-variant">Used for main action CTAs, verified badges, and active tabs</div>
</div>
</div>
<div class="flex items-center gap-space-md">
<div class="relative">
<span class="absolute left-2.5 top-1/2 -translate-y-1/2 text-outline font-mono text-xs">#</span>
<input class="w-24 h-9 pl-6 pr-2 rounded-lg bg-surface-container-lowest font-mono font-label-md text-label-md text-on-surface uppercase focus:outline-none focus:ring-1 focus:ring-primary shadow-sm" id="primaryColorInput" maxlength="6" type="text" value="0D725C"/>
</div>
<label class="flex items-center gap-2 cursor-pointer select-none">
<input class="w-4 h-4 rounded text-primary focus:ring-primary/20 accent-primary" id="chkDefaultPrimary" type="checkbox"/>
<span class="font-label-sm text-label-sm text-on-surface-variant">Use Default</span>
</label>
</div>
</div>
<!-- Row 2: Primary Hover -->
<div class="p-space-md rounded-xl bg-surface-container-low/60 flex flex-col md:flex-row md:items-center justify-between gap-space-md">
<div class="flex items-center gap-space-sm">
<input class="w-10 h-10 rounded-lg cursor-pointer bg-transparent border-0 p-0 shadow-sm" id="primaryHoverColorPicker" type="color" value="#095242"/>
<div>
<div class="font-title-sm text-title-sm text-on-surface">Primary Hover / Pressed</div>
<div class="font-body-sm text-body-sm text-on-surface-variant">Darker tonal state for interactive pointer feedback</div>
</div>
</div>
<div class="flex items-center gap-space-md">
<div class="relative">
<span class="absolute left-2.5 top-1/2 -translate-y-1/2 text-outline font-mono text-xs">#</span>
<input class="w-24 h-9 pl-6 pr-2 rounded-lg bg-surface-container-lowest font-mono font-label-md text-label-md text-on-surface uppercase focus:outline-none focus:ring-1 focus:ring-primary shadow-sm" id="primaryHoverColorInput" maxlength="6" type="text" value="095242"/>
</div>
<label class="flex items-center gap-2 cursor-pointer select-none">
<input class="w-4 h-4 rounded text-primary focus:ring-primary/20 accent-primary" id="chkDefaultHover" type="checkbox"/>
<span class="font-label-sm text-label-sm text-on-surface-variant">Use Default</span>
</label>
</div>
</div>
<!-- Row 3: Primary Light Container -->
<div class="p-space-md rounded-xl bg-surface-container-low/60 flex flex-col md:flex-row md:items-center justify-between gap-space-md">
<div class="flex items-center gap-space-sm">
<input class="w-10 h-10 rounded-lg cursor-pointer bg-transparent border-0 p-0 shadow-sm" id="primaryLightColorPicker" type="color" value="#E6F4F1"/>
<div>
<div class="font-title-sm text-title-sm text-on-surface">Primary Container / Tint</div>
<div class="font-body-sm text-body-sm text-on-surface-variant">Soft translucent surfaces, pill tags, and search focus glows</div>
</div>
</div>
<div class="flex items-center gap-space-md">
<div class="relative">
<span class="absolute left-2.5 top-1/2 -translate-y-1/2 text-outline font-mono text-xs">#</span>
<input class="w-24 h-9 pl-6 pr-2 rounded-lg bg-surface-container-lowest font-mono font-label-md text-label-md text-on-surface uppercase focus:outline-none focus:ring-1 focus:ring-primary shadow-sm" id="primaryLightColorInput" maxlength="6" type="text" value="E6F4F1"/>
</div>
<label class="flex items-center gap-2 cursor-pointer select-none">
<input class="w-4 h-4 rounded text-primary focus:ring-primary/20 accent-primary" id="chkDefaultPrimaryLight" type="checkbox"/>
<span class="font-label-sm text-label-sm text-on-surface-variant">Use Default</span>
</label>
</div>
</div>
</div>
</div>
<!-- Section B: Secondary & Generosity Accents -->
<div class="mb-space-xl">
<div class="flex items-center gap-2 mb-space-md pb-1 bg-surface-container-low px-3 py-1.5 rounded-lg">
<span class="material-symbols-outlined text-secondary text-[18px]">volunteer_activism</span>
<span class="font-label-lg text-label-lg text-on-surface uppercase tracking-wider">B. Secondary & Generosity Accents</span>
<span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant ml-auto">কৃতজ্ঞতা ও সহমর্মিতার রঙ</span>
</div>
<div class="space-y-space-md">
<!-- Row 1: Generosity Amber -->
<div class="p-space-md rounded-xl bg-surface-container-low/60 flex flex-col md:flex-row md:items-center justify-between gap-space-md">
<div class="flex items-center gap-space-sm">
<input class="w-10 h-10 rounded-lg cursor-pointer bg-transparent border-0 p-0 shadow-sm" id="secondaryColorPicker" type="color" value="#D97706"/>
<div>
<div class="font-title-sm text-title-sm text-on-surface">Generosity Amber Gold</div>
<div class="font-body-sm text-body-sm text-on-surface-variant">Kindness badges, gratitude actions ("Say Thanks"), Dua counters</div>
</div>
</div>
<div class="flex items-center gap-space-md">
<div class="relative">
<span class="absolute left-2.5 top-1/2 -translate-y-1/2 text-outline font-mono text-xs">#</span>
<input class="w-24 h-9 pl-6 pr-2 rounded-lg bg-surface-container-lowest font-mono font-label-md text-label-md text-on-surface uppercase focus:outline-none focus:ring-1 focus:ring-primary shadow-sm" id="secondaryColorInput" maxlength="6" type="text" value="D97706"/>
</div>
<label class="flex items-center gap-2 cursor-pointer select-none">
<input class="w-4 h-4 rounded text-primary focus:ring-primary/20 accent-primary" id="chkDefaultSecondary" type="checkbox"/>
<span class="font-label-sm text-label-sm text-on-surface-variant">Use Default</span>
</label>
</div>
</div>
<!-- Row 2: Secondary Light -->
<div class="p-space-md rounded-xl bg-surface-container-low/60 flex flex-col md:flex-row md:items-center justify-between gap-space-md">
<div class="flex items-center gap-space-sm">
<input class="w-10 h-10 rounded-lg cursor-pointer bg-transparent border-0 p-0 shadow-sm" id="secondaryLightColorPicker" type="color" value="#FEF3C7"/>
<div>
<div class="font-title-sm text-title-sm text-on-surface">Warm Amber Surface / Pill</div>
<div class="font-body-sm text-body-sm text-on-surface-variant">Light background for gratitude chips and reserved item alerts</div>
</div>
</div>
<div class="flex items-center gap-space-md">
<div class="relative">
<span class="absolute left-2.5 top-1/2 -translate-y-1/2 text-outline font-mono text-xs">#</span>
<input class="w-24 h-9 pl-6 pr-2 rounded-lg bg-surface-container-lowest font-mono font-label-md text-label-md text-on-surface uppercase focus:outline-none focus:ring-1 focus:ring-primary shadow-sm" id="secondaryLightColorInput" maxlength="6" type="text" value="FEF3C7"/>
</div>
<label class="flex items-center gap-2 cursor-pointer select-none">
<input class="w-4 h-4 rounded text-primary focus:ring-primary/20 accent-primary" id="chkDefaultSecondaryLight" type="checkbox"/>
<span class="font-label-sm text-label-sm text-on-surface-variant">Use Default</span>
</label>
</div>
</div>
</div>
</div>
<!-- Section C: Neutral Surfaces & Backgrounds -->
<div>
<div class="flex items-center gap-2 mb-space-md pb-1 bg-surface-container-low px-3 py-1.5 rounded-lg">
<span class="material-symbols-outlined text-outline text-[18px]">layers</span>
<span class="font-label-lg text-label-lg text-on-surface uppercase tracking-wider">C. Neutral Canvas & Structural Surfaces</span>
<span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant ml-auto">পৃষ্ঠভূমি ও কন্টেইনার</span>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-space-md">
<!-- Canvas -->
<div class="p-space-md rounded-xl bg-surface-container-low/60 flex items-center justify-between">
<div>
<div class="font-label-lg text-label-lg text-on-surface">App Base Canvas</div>
<div class="font-label-sm text-label-sm text-on-surface-variant">Default: #F8FAF9</div>
</div>
<div class="flex items-center gap-2">
<input class="w-8 h-8 rounded-lg cursor-pointer bg-transparent border-0 p-0 shadow-sm" id="canvasColorPicker" type="color" value="#F8FAF9"/>
<label class="flex items-center gap-1 cursor-pointer">
<input checked="" class="w-4 h-4 rounded text-primary accent-primary" id="chkDefaultCanvas" type="checkbox"/>
<span class="font-label-sm text-label-sm text-on-surface-variant">Def</span>
</label>
</div>
</div>
<!-- Card Containers -->
<div class="p-space-md rounded-xl bg-surface-container-low/60 flex items-center justify-between">
<div>
<div class="font-label-lg text-label-lg text-on-surface">Card Surfaces</div>
<div class="font-label-sm text-label-sm text-on-surface-variant">Default: #FFFFFF</div>
</div>
<div class="flex items-center gap-2">
<input class="w-8 h-8 rounded-lg cursor-pointer bg-transparent border-0 p-0 shadow-sm" id="cardSurfaceColorPicker" type="color" value="#FFFFFF"/>
<label class="flex items-center gap-1 cursor-pointer">
<input checked="" class="w-4 h-4 rounded text-primary accent-primary" id="chkDefaultCard" type="checkbox"/>
<span class="font-label-sm text-label-sm text-on-surface-variant">Def</span>
</label>
</div>
</div>
</div>
</div>
</div>
</div>
<!-- RIGHT PANEL: Interactive Live Sandbox + Production Code Export (5 Columns) -->
<div class="xl:col-span-5 flex flex-col gap-space-xl xl:sticky xl:top-20">
<!-- Live Preview Container -->
<div class="rounded-xl bg-surface-container-lowest p-space-lg shadow-sm">
<div class="flex items-center justify-between pb-space-sm mb-space-md">
<div class="flex items-center gap-space-sm">
<span class="flex h-3 w-3 relative">
<span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-primary opacity-75"></span>
<span class="relative inline-flex rounded-full h-3 w-3 bg-primary"></span>
</span>
<span class="font-title-md text-title-md text-on-surface">Live Interface Sandbox</span>
</div>
<span class="font-label-sm text-label-sm px-2.5 py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed font-semibold">
            Realtime Preview
          </span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mb-space-lg">
          Components rendered below simulate how member listings, verification protocols, and community badges look with current active overrides.
        </p>
<!-- Simulated Sandbox Canvas Screen -->
<div class="p-space-lg rounded-xl bg-surface-container-low transition-colors duration-200" id="sandboxCanvas">
<!-- Sample Item Feed Card (Dignified Airbnb/Olio style) -->
<div class="rounded-2xl bg-surface-container-lowest p-space-md shadow-sm mb-space-lg">
<div class="relative w-full h-44 rounded-xl overflow-hidden mb-space-md bg-surface-container">
<img alt="Gently used clean winter jacket and knitted warm sweaters neatly folded on a clean wooden table in a brightly lit peaceful room, soft morning daylight, warm tones, high quality com" class="w-full h-full object-cover" data-alt="Gently used clean winter jacket and knitted warm sweaters neatly folded on a clean wooden table in a brightly lit peaceful room, soft morning daylight, warm tones, high quality community donation photo" src="/images/a768a70801c5.jpg"/>
<!-- Floating Pill -->
<div class="absolute top-2.5 left-2.5 flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-surface-container-lowest/90 backdrop-blur-sm shadow-sm">
<span class="w-2 h-2 rounded-full bg-primary" id="previewTagDot"></span>
<span class="font-label-sm text-label-sm text-primary font-semibold" id="previewTagText">100% FREE GIFT</span>
</div>
<!-- Distance Badge -->
<div class="absolute bottom-2.5 right-2.5 px-2 py-0.5 rounded-lg bg-surface-container-lowest/90 backdrop-blur-sm text-on-surface font-label-sm text-label-sm shadow-sm">
                ধানমন্ডি · Dhanmondi
              </div>
</div>
<!-- Card Meta -->
<div class="space-y-1 mb-space-md">
<div class="flex items-center justify-between">
<span class="font-title-sm text-title-sm text-on-surface font-semibold truncate">Winter Jacket & Sweaters</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">20m ago</span>
</div>
<div class="flex items-center gap-1 text-on-surface-variant font-body-sm text-body-sm">
<span class="material-symbols-outlined text-[16px]">location_on</span>
<span>Mirpur 10, Dhaka</span>
<span class="font-bilingual-hint text-bilingual-hint text-outline">• মিরপুর</span>
</div>
</div>
<!-- Donor Profile Mini -->
<div class="flex items-center justify-between pt-space-sm mb-space-md bg-surface-container-low/50 p-2 rounded-xl">
<div class="flex items-center gap-2">
<div class="w-7 h-7 rounded-full bg-primary-fixed flex items-center justify-center font-label-sm text-on-primary-fixed font-bold">
                  FA
                </div>
<div>
<div class="font-label-sm text-label-sm text-on-surface font-semibold">Farhana A.</div>
<div class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">42 gifts shared</div>
</div>
</div>
<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm font-semibold" id="previewDonorBadge">
<span class="material-symbols-outlined text-[13px]">volunteer_activism</span> Top Giver
              </span>
</div>
<!-- Sandbox Action Buttons -->
<div class="flex items-center gap-2">
<button class="flex-1 py-2 px-space-sm rounded-lg bg-primary text-on-primary font-label-md text-label-md text-center shadow-sm hover:opacity-95 transition-all" id="previewBtnRequest" type="button">
                Request Item
              </button>
<button class="py-2 px-3 rounded-lg bg-secondary-fixed text-on-secondary-fixed font-label-md text-label-md flex items-center gap-1 shadow-sm hover:opacity-95 transition-all" id="previewBtnThanks" type="button">
<span class="material-symbols-outlined text-[16px]">favorite</span>
<span>Say Thanks</span>
</button>
</div>
</div>
<!-- Handover Protocol 6-Digit OTP Preview Widget -->
<div class="rounded-xl bg-surface-container-lowest p-space-md shadow-sm mb-space-md">
<div class="flex items-center justify-between mb-2">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-primary text-[18px]">lock</span>
<span class="font-title-sm text-title-sm text-on-surface">Safe Handover OTP</span>
</div>
<span class="font-label-sm text-label-sm text-on-surface-variant">Protocol v2</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mb-3">Both giver & receiver exchange this token on physical exchange.</p>
<div class="grid grid-cols-6 gap-2 text-center">
<div class="otp-box py-2.5 rounded-lg bg-surface-container-low font-headline-sm text-headline-sm text-on-surface font-mono font-bold">7</div>
<div class="otp-box py-2.5 rounded-lg bg-surface-container-low font-headline-sm text-headline-sm text-on-surface font-mono font-bold">4</div>
<div class="otp-box py-2.5 rounded-lg bg-surface-container-low font-headline-sm text-headline-sm text-on-surface font-mono font-bold">2</div>
<div class="otp-box py-2.5 rounded-lg bg-surface-container-low font-headline-sm text-headline-sm text-on-surface font-mono font-bold">9</div>
<div class="otp-box py-2.5 rounded-lg bg-surface-container-low font-headline-sm text-headline-sm text-on-surface font-mono font-bold">1</div>
<div class="otp-box py-2.5 rounded-lg bg-surface-container-low font-headline-sm text-headline-sm text-on-surface font-mono font-bold">0</div>
</div>
</div>
<!-- Accessibility & Contrast Score Check -->
<div class="p-space-md rounded-xl bg-surface-container-lowest flex items-center justify-between shadow-sm">
<div class="flex items-center gap-space-sm">
<div class="w-8 h-8 rounded-full bg-primary-fixed flex items-center justify-center text-primary font-bold text-xs">
                AAA
              </div>
<div>
<div class="font-label-md text-label-md text-on-surface">WCAG 2.1 Compliant (7.8:1)</div>
<div class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">Validated for English & Bengali fonts</div>
</div>
</div>
<span class="material-symbols-outlined text-primary text-[20px]">check_circle</span>
</div>
</div>
</div>
<!-- Database & Blade Template Injection Box -->
<div class="rounded-xl bg-surface-container-lowest p-space-lg shadow-sm">
<div class="flex items-center justify-between mb-space-sm">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-on-surface text-[18px]">terminal</span>
<span class="font-title-sm text-title-sm text-on-surface">Config Output / Blade Export</span>
</div>
<button class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-surface-container hover:bg-surface-container-high text-on-surface font-label-sm text-label-sm transition-colors" id="btnCopyJson" type="button">
<span class="material-symbols-outlined text-[15px]">content_copy</span>
<span id="copyBtnLabel">Copy Config</span>
</button>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mb-space-sm">
          Persisted in <code class="bg-surface-container px-1 rounded text-primary font-mono text-xs">config/hiba-theme.php</code> or dispatched via Redis cache to public edge CDN.
        </p>
<pre class="p-space-md rounded-xl bg-inverse-surface text-inverse-on-surface font-mono text-[11px] leading-relaxed overflow-x-auto max-h-48" id="jsonPreview"></pre>
</div>
</div>
</div>
</div>
</div>

</form>
{{-- ── ধাপ P: the installable app ──
     Kept as its own form because a file upload must not be able to break a palette save (and
     the palette form is a plain POST that the JS also drives). --}}
<section style="grid-column: 1 / -1;" class="rounded-2xl bg-surface-container-lowest shadow-sm p-space-md lg:p-space-lg flex flex-col gap-space-md">
    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-2">
        <div class="flex flex-col min-w-0">
            <h2 class="font-title-md text-title-md text-on-surface flex items-center gap-2">
                <span class="material-symbols-outlined text-primary">install_mobile</span>
                ইনস্টলযোগ্য অ্যাপ · Installable app (PWA)
            </h2>
            <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant mt-0.5">
                ফোনের হোম স্ক্রিনে যোগ করলে এই আইকন ও নামটাই দেখা যাবে। বদলালে পরেরবার অ্যাপ খোলার সময়েই কাজে লাগবে।
                <span class="block">This icon and name are what a member sees on their home screen.</span>
            </p>
        </div>
        <a href="{{ route('pwa.manifest') }}" target="_blank" rel="noopener"
           class="shrink-0 inline-flex items-center gap-1.5 px-3 py-2 rounded-lg bg-surface-container text-on-surface font-label-sm text-label-sm">
            <span class="material-symbols-outlined text-[16px]">code</span> manifest.webmanifest
        </a>
    </div>

    @if(session('pwa_status'))
        <div class="flex items-center gap-2 p-space-sm rounded-xl bg-primary-fixed/50 text-on-primary-fixed font-label-md text-label-md">
            <span class="material-symbols-outlined text-[18px]">check_circle</span> {{ session('pwa_status') }}
        </div>
    @endif
    {{-- The icon is stored like every other photo (storage/app/public) and served through the
         public link. Without the link the upload succeeds and the icon 404s — which looks like a
         broken save and silently stops the app being installable, so it is said out loud here. --}}
    @if(! file_exists(public_path('storage')))
        <div class="flex items-start gap-2 p-space-sm rounded-xl bg-error-container text-on-error-container font-label-md text-label-md">
            <span class="material-symbols-outlined text-[18px]">link_off</span>
            <span>
                ছবির লিংক তৈরি হয়নি — আইকন আপলোড হলেও দেখা যাবে না।
                <span class="block font-bilingual-hint text-bilingual-hint">The public storage link is missing. Run <code>php artisan storage:link</code> once.</span>
            </span>
        </div>
    @endif

    @if($errors->has('icon'))
        <div class="flex items-center gap-2 p-space-sm rounded-xl bg-error-container text-on-error-container font-label-md text-label-md">
            <span class="material-symbols-outlined text-[18px]">error</span> {{ $errors->first('icon') }}
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-space-md">
        {{-- the icon --}}
        <form method="POST" action="{{ route('admin.branding.icon') }}" enctype="multipart/form-data"
              class="flex flex-col gap-2 p-space-md rounded-xl bg-surface-container-low">
            @csrf
            <p class="font-title-sm text-title-sm text-on-surface font-semibold">অ্যাপের আইকন · App icon</p>
            <div class="flex items-center gap-3">
                <img src="{{ \App\Support\Pwa::iconUrl() }}" alt="বর্তমান আইকন"
                     class="w-16 h-16 rounded-2xl object-cover bg-surface-container shadow-sm"/>
                <div class="min-w-0">
                    <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">
                        বর্গাকার, অন্তত ৫১২×৫১২ PNG। ছোট ছবি দিলে ফোনে ঝাপসা দেখাবে — তাই ছোট হলে সেভ হবে না।
                    </p>
                    <p class="font-bilingual-hint text-[11px] text-on-surface-variant">
                        Square PNG, 512×512 or larger. Smaller images are refused rather than upscaled.
                    </p>
                </div>
            </div>
            <input type="file" name="icon" accept="image/png,image/jpeg,image/webp"
                   class="block w-full text-label-md text-on-surface file:mr-3 file:px-3 file:py-2 file:rounded-lg file:border-0 file:bg-primary file:text-on-primary file:font-label-md"/>
            <button type="submit"
                    class="inline-flex items-center justify-center gap-1.5 h-10 rounded-lg bg-primary text-on-primary font-label-md text-label-md">
                <span class="material-symbols-outlined text-[18px]">upload</span> আইকন সেভ করুন
            </button>
        </form>

        {{-- the name and colours the installed app shows --}}
        <form method="POST" action="{{ route('admin.branding.pwa') }}"
              class="flex flex-col gap-2 p-space-md rounded-xl bg-surface-container-low">
            @csrf
            <p class="font-title-sm text-title-sm text-on-surface font-semibold">নাম ও রং · Name &amp; colours</p>

            <label class="flex flex-col gap-1">
                <span class="font-label-sm text-label-sm text-on-surface-variant">নাম (বাংলা)</span>
                <input type="text" name="name_bn" maxlength="40" required
                       value="{{ $pwa['name_bn'] }}"
                       class="h-10 px-3 rounded-lg bg-surface-container-lowest border border-outline-variant text-body-md text-on-surface"/>
            </label>
            <label class="flex flex-col gap-1">
                <span class="font-label-sm text-label-sm text-on-surface-variant">Name (English)</span>
                <input type="text" name="name_en" maxlength="40" required
                       value="{{ $pwa['name_en'] }}"
                       class="h-10 px-3 rounded-lg bg-surface-container-lowest border border-outline-variant text-body-md text-on-surface"/>
            </label>

            <div class="grid grid-cols-2 gap-2">
                <label class="flex flex-col gap-1">
                    <span class="font-label-sm text-label-sm text-on-surface-variant">স্ট্যাটাস বারের রং</span>
                    <input type="color" name="theme_color" value="{{ $pwa['theme_color'] }}"
                           class="w-full h-10 rounded-lg bg-transparent border-0 p-0 cursor-pointer"/>
                </label>
                <label class="flex flex-col gap-1">
                    <span class="font-label-sm text-label-sm text-on-surface-variant">খোলার সময়ের পেছনের রং</span>
                    <input type="color" name="background_color" value="{{ $pwa['background_color'] }}"
                           class="w-full h-10 rounded-lg bg-transparent border-0 p-0 cursor-pointer"/>
                </label>
            </div>

            <button type="submit"
                    class="inline-flex items-center justify-center gap-1.5 h-10 rounded-lg bg-primary text-on-primary font-label-md text-label-md">
                <span class="material-symbols-outlined text-[18px]">save</span> সেভ করুন
            </button>
        </form>
    </div>

    <p class="font-bilingual-hint text-[11px] text-on-surface-variant">
        নোট: অ্যাপ ইনস্টল করা সদস্যদের ফোনে আইকন/নাম বদলাতে ২৪ ঘণ্টা পর্যন্ত লাগতে পারে — ব্রাউজার ম্যানিফেস্ট ক্যাশে রাখে।
        <span class="block">Installed devices may take up to a day to pick up a new icon or name; the browser caches the manifest.</span>
    </p>
</section>

@endsection
