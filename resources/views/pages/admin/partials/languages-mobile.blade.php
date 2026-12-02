{{--
    PHONE — Languages & localization —
    steward_languages_localization_phone_layout_admin_languages.

    Equitable Language Access header, the shared settings tab strip, the active
    locale cards (default badge, translation completeness) and the default /
    secondary selectors with the bilingual-hints switch.
--}}
<x-admin.settings-tabs active="languages" />

<div class="lg:hidden flex flex-col gap-space-md">

    <div class="flex items-start justify-between gap-2">
        <div class="min-w-0">
            <h1 class="font-headline-sm text-headline-sm text-on-surface font-bold truncate">Localization</h1>
            <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant truncate">হীবা বহুভাষিক কনফিগারেশন</p>
        </div>
        <span class="shrink-0 inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-surface-container-lowest shadow-sm font-label-sm text-label-sm text-on-surface-variant">
            <span class="material-symbols-outlined text-[14px] text-primary">verified</span> Sync active
        </span>
    </div>

    <section class="flex flex-col gap-2 p-space-md rounded-2xl bg-surface-container-lowest shadow-sm">
        <div class="flex items-center gap-2">
            <span class="w-9 h-9 rounded-lg bg-primary-fixed text-primary flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[18px]">translate</span>
            </span>
            <div class="min-w-0">
                <p class="font-title-sm text-title-sm text-on-surface font-bold">Equitable Language Access</p>
                <p class="font-bilingual-hint text-[11px] text-on-surface-variant">Mutual Aid</p>
            </div>
        </div>
        <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">
            Inclusive language tools safeguard dignity — neighbours navigate, give and receive in their preferred vernacular without barriers.
        </p>
    </section>

    <section class="flex flex-col gap-2">
        <p class="font-label-md text-label-md text-on-surface font-semibold">Active Platform Languages</p>

        {{-- No translation catalogue exists in this build (there is no lang/ directory), so
             the old "1,420 of 1,420 strings translated / 98%" numbers were decoration. These
             two rows now describe what the app actually does: English and Bangla strings are
             authored side by side in the Blade files. --}}
        @foreach([
            ['বাং', 'Bangla (বাংলা)', 'bn', true, 'Written inline in every screen (বাংলা + English pairs)', 'inline'],
            ['EN', 'English', 'en', false, 'Written inline in every screen (বাংলা + English pairs)', 'inline'],
        ] as [$glyph, $name, $code, $isDefault, $progress, $pct])
            <article class="flex flex-col gap-2 p-space-md rounded-2xl bg-surface-container-lowest shadow-sm">
                <div class="flex items-center gap-2.5">
                    <span class="w-9 h-9 rounded-lg bg-primary text-on-primary flex items-center justify-center font-label-lg text-label-lg shrink-0">{{ $glyph }}</span>
                    <div class="min-w-0 flex-1">
                        <p class="font-title-sm text-title-sm text-on-surface font-bold truncate">{{ $name }}</p>
                        <p class="font-bilingual-hint text-[11px] text-on-surface-variant truncate">{{ $isDefault ? 'Primary / Default' : 'Secondary locale' }}</p>
                    </div>
                    @if($isDefault)
                        <span class="shrink-0 inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm">
                            <span class="material-symbols-outlined text-[13px]">lock</span> Default
                        </span>
                    @else
                        <span class="shrink-0 px-2 py-0.5 rounded-full bg-surface-container font-label-sm text-label-sm text-on-surface-variant">Active</span>
                    @endif
                </div>
                <div class="flex items-center justify-between gap-2 font-label-sm text-label-sm text-on-surface-variant">
                    <span class="truncate">{{ $progress }}</span>
                    <span class="shrink-0 font-semibold text-primary">{{ $pct }}</span>
                </div>
            </article>
        @endforeach
    </section>

    <form method="POST" action="{{ route('admin.languages.save') }}" class="flex flex-col gap-space-sm p-space-md rounded-2xl bg-surface-container-lowest shadow-sm">
        @csrf
        <p class="font-title-sm text-title-sm text-on-surface font-bold">Default &amp; secondary locale</p>

        <label class="flex flex-col gap-1">
            <span class="font-label-md text-label-md text-on-surface font-semibold">Default locale</span>
            <select name="default" class="w-full h-11 px-3 bg-surface-container-low rounded-lg font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/20">
                <option value="bn" @selected($default === 'bn')>Bangla (বাংলা)</option>
                <option value="en" @selected($default === 'en')>English</option>
            </select>
        </label>

        <label class="flex flex-col gap-1">
            <span class="font-label-md text-label-md text-on-surface font-semibold">Secondary locale</span>
            <select name="secondary" class="w-full h-11 px-3 bg-surface-container-low rounded-lg font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/20">
                <option value="en" @selected($secondary === 'en')>English</option>
                <option value="bn" @selected($secondary === 'bn')>Bangla (বাংলা)</option>
            </select>
        </label>

        <label class="flex items-center justify-between gap-2 py-1">
            <span class="font-label-md text-label-md text-on-surface">Show bilingual hints</span>
            <input type="checkbox" name="show_hints" value="1" @checked($show_hints) class="w-5 h-5 accent-[color:var(--color-primary)]"/>
        </label>

        <button type="submit" data-mobile-save="1" class="inline-flex items-center justify-center gap-2 px-space-md py-3 rounded-xl bg-primary text-on-primary font-label-lg text-label-lg">
            <span class="material-symbols-outlined text-[18px]">save</span> Save languages
        </button>
    </form>
</div>
