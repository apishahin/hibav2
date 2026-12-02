{{--
    PHONE — Branding & appearance —
    steward_branding_appearance_phone_layout_admin_branding_and_appearance.

    Civic Palette Presets header, the shared settings tab strip, the four
    approved palettes as tappable cards (active one marked), the master override
    switch and a live component preview. Each preset posts to the same
    loadPreset endpoint the desktop grid uses, so both views stay in sync.
--}}
<x-admin.settings-tabs active="branding" />

@php
    $presetBn = [
        'emerald' => ['Dignified Emerald', 'মর্যাদাপূর্ণ শ্যামল'],
        'sunlight' => ['Warm Solidarity', 'ঐক্য ও সহমর্মিতা'],
        'indigo' => ['Civic Trust Indigo', 'আস্থার নীল'],
        'slate' => ['Minimalist Slate', 'সাদাকালো সরলতা'],
    ];
@endphp

<div class="lg:hidden flex flex-col gap-space-md">

    <div class="flex items-start justify-between gap-2">
        <div class="min-w-0">
            <h1 class="font-headline-sm text-headline-sm text-on-surface font-bold">Theme &amp; appearance</h1>
            <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant truncate">ব্র্যান্ডিং ও রঙ বিন্যাস</p>
        </div>
        <span class="shrink-0 inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm">
            <span class="material-symbols-outlined text-[14px]">verified</span> AAA compliant
        </span>
    </div>

    <section class="flex flex-col gap-2 p-space-md rounded-2xl bg-surface-container-lowest shadow-sm">
        <div class="flex items-center gap-2">
            <span class="w-9 h-9 rounded-lg bg-primary-fixed text-primary flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[18px]">palette</span>
            </span>
            <div class="min-w-0">
                <p class="font-title-sm text-title-sm text-on-surface font-bold">Civic Palette Presets</p>
                <p class="font-bilingual-hint text-[11px] text-on-surface-variant">WCAG AAA calibrated</p>
            </div>
        </div>
        <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">
            Choose an approved colour scheme for public discovery and steward portals. Every palette is calibrated for accessibility and civic dignity.
        </p>
    </section>

    <div class="flex flex-col gap-2">
        @foreach($presets as $key => $preset)
            @php
                [$en, $bn] = $presetBn[$key] ?? [$preset['label'], ''];
                $isActive = $activePreset === $key;
            @endphp
            <article class="flex flex-col gap-2 p-space-sm rounded-2xl bg-surface-container-lowest shadow-sm">
                <div class="flex items-center gap-2.5">
                    <span class="w-10 h-10 rounded-xl shrink-0 flex items-center justify-center"
                          style="background: {{ $preset['color_primary'] }};">
                        <span class="material-symbols-outlined text-[18px]" style="color: {{ $preset['color_card'] }};">palette</span>
                    </span>
                    <div class="min-w-0 flex-1">
                        <p class="font-label-lg text-label-lg text-on-surface font-semibold truncate">{{ $en }}</p>
                        <p class="font-bilingual-hint text-[11px] text-on-surface-variant truncate">{{ $bn }}</p>
                    </div>
                    @if($isActive)
                        <span class="shrink-0 inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-primary text-on-primary font-label-sm text-label-sm">
                            <span class="material-symbols-outlined text-[13px]">done</span> Active
                        </span>
                    @endif
                </div>

                <div class="flex items-center gap-1">
                    @foreach(['color_primary', 'color_primary_light', 'color_secondary', 'color_secondary_light', 'color_canvas'] as $token)
                        <span class="h-6 flex-1 rounded-md" style="background: {{ $preset[$token] }};"></span>
                    @endforeach
                </div>

                @unless($isActive)
                    <form method="POST" action="{{ route('admin.branding.preset', $key) }}">
                        @csrf
                        <button type="submit" class="w-full inline-flex items-center justify-center gap-1.5 px-space-sm py-2 rounded-lg bg-surface-container text-on-surface font-label-md text-label-md">
                            <span class="material-symbols-outlined text-[16px]">check</span> Apply {{ $en }}
                        </button>
                    </form>
                @endunless
            </article>
        @endforeach
    </div>

    {{-- Live preview --}}
    <section class="flex flex-col gap-2 p-space-md rounded-2xl bg-surface-container-lowest shadow-sm">
        <div class="flex items-center gap-2">
            <span class="material-symbols-outlined text-primary text-[18px]">preview</span>
            <p class="font-title-sm text-title-sm text-on-surface font-bold">Live component preview</p>
        </div>
        <div class="flex flex-col gap-2 p-space-sm rounded-xl bg-surface-container-low">
            <p class="font-label-lg text-label-lg text-on-surface font-semibold">Winter quilt &amp; sweaters set</p>
            <p class="font-bilingual-hint text-[11px] text-on-surface-variant">Mirpur 10 · 1.2 km away · available</p>
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-primary text-on-primary font-label-sm text-label-sm">
                    <span class="material-symbols-outlined text-[15px]">volunteer_activism</span> Request gift
                </span>
                <span class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-surface-container-lowest text-primary font-label-sm text-label-sm shadow-sm">
                    <span class="material-symbols-outlined text-[15px]">bookmark_border</span> Save
                </span>
            </div>
        </div>
        <a href="{{ route('admin.branding') }}" class="inline-flex items-center justify-between gap-2 px-space-sm py-2 rounded-lg bg-surface-container text-on-surface font-label-md text-label-md">
            <span class="inline-flex items-center gap-1">
                <span class="material-symbols-outlined text-[16px]">tune</span> Fine-grained tokens
            </span>
            <span class="material-symbols-outlined text-[16px]">chevron_right</span>
        </a>
        <p class="font-bilingual-hint text-[11px] text-on-surface-variant">
            সাতটি টোকেন আলাদাভাবে সম্পাদনা করতে ডেস্কটপ ভিউ ব্যবহার করুন।
        </p>
    </section>
<section class="mt-space-md bg-surface-container-lowest rounded-2xl shadow-sm p-space-md flex flex-col gap-space-sm">
    <div class="flex items-center justify-between gap-2">
        <h3 class="font-title-sm text-title-sm text-on-surface flex items-center gap-1.5 min-w-0">
            <span class="material-symbols-outlined text-primary text-[18px] shrink-0">contrast</span>
            <span class="truncate">কনট্রাস্ট মাপা হয়েছে</span>
        </h3>
        @php $failing = $contrastSummary['failing']; @endphp
        <span class="shrink-0 px-2 py-0.5 rounded-full font-label-sm text-[11px] font-semibold {{ $failing === 0 ? 'bg-primary-fixed text-on-primary-fixed' : 'bg-error-container text-on-error-container' }}">
            {{ $contrastSummary['checked'] - $failing }}/{{ $contrastSummary['checked'] }} পাস
        </span>
    </div>
    <p class="font-bilingual-hint text-[11px] text-on-surface-variant">
        WCAG 2.1 হিসাবে এখনকার সেভ করা রঙ মেপে দেখানো হচ্ছে — দাবি নয়, হিসাব।
    </p>
    <div class="flex flex-col gap-1.5">
        @foreach($contrastPairs as $pair)
            <div class="flex items-center justify-between gap-2 p-2 rounded-lg bg-surface-container-low">
                <span class="flex items-center gap-2 min-w-0">
                    <span class="w-7 h-7 rounded-md border border-outline-variant shrink-0 flex items-center justify-center font-label-sm text-[11px] font-bold"
                          style="background: {{ $pair['bg'] }}; color: {{ $pair['fg'] }};">Aa</span>
                    <span class="font-label-sm text-label-sm text-on-surface truncate">{{ $pair['label'] }}</span>
                </span>
                <span class="shrink-0 font-label-sm text-label-sm font-semibold {{ $pair['pass'] ? 'text-primary' : 'text-error' }}">{{ $pair['ratio'] }}:1</span>
            </div>
        @endforeach
    </div>
</section>
</div>
