@extends('layouts.admin')

@section('title', 'Languages · Hiba')

@section('content')

{{-- Phone layout — steward_languages_localization_phone_layout_admin_languages --}}
@include('pages.admin.partials.languages-mobile')

<div class="hidden lg:block w-full">

    <x-admin.page-header
        :trail="['System Settings', 'Languages']"
        title="Languages & Locale"
        bn="ভাষা ও লোকেল"
        description="Hiba ships bilingual content: English as the working default with Bangla labels throughout. The bilingual hints are the small Bangla captions beside headings.">
    </x-admin.page-header>

    <div class="grid grid-cols-1 xl:grid-cols-12 gap-space-xl items-start">

        <form method="POST" action="{{ route('admin.languages.save') }}" class="xl:col-span-7 rounded-xl bg-surface-container-lowest p-space-lg shadow-sm">
            @csrf

            <h2 class="font-title-md text-title-md text-on-surface mb-1">Locale Defaults</h2>
            <p class="font-body-sm text-body-sm text-on-surface-variant mb-space-md">Applies to new sessions. Existing members keep their saved preference.</p>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
                <label class="block">
                    <span class="font-label-md text-label-md text-on-surface-variant">Primary language</span>
                    <select name="default" class="mt-1 w-full h-11 px-3 bg-surface-container-low rounded-lg font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/20">
                        <option value="en" @selected($default === 'en')>English</option>
                        <option value="bn" @selected($default === 'bn')>বাংলা (Bangla)</option>
                    </select>
                </label>

                <label class="block">
                    <span class="font-label-md text-label-md text-on-surface-variant">Secondary language</span>
                    <select name="secondary" class="mt-1 w-full h-11 px-3 bg-surface-container-low rounded-lg font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/20">
                        <option value="bn" @selected($secondary === 'bn')>বাংলা (Bangla)</option>
                        <option value="en" @selected($secondary === 'en')>English</option>
                    </select>
                </label>
            </div>

            <label class="flex items-start gap-space-sm mt-space-md cursor-pointer">
                <input type="checkbox" name="show_hints" value="1" @checked($show_hints)
                       class="w-4 h-4 mt-0.5 rounded border-outline text-primary focus:ring-primary/20"/>
                <span>
                    <span class="font-body-sm text-body-sm text-on-surface block">Show bilingual hints beside headings</span>
                    <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">যেমন: “থিম এবং কাস্টম রঙ কনফিগারেশন”</span>
                </span>
            </label>

            <button class="mt-space-lg inline-flex items-center gap-2 px-space-lg py-2.5 rounded-lg bg-primary hover:bg-primary-container text-on-primary font-label-lg text-label-lg shadow-sm transition-all">
                <span class="material-symbols-outlined text-[18px]">check_circle</span>
                Save Language Settings
            </button>
        </div>
        </form>

        <div class="xl:col-span-5 rounded-xl bg-surface-container-lowest p-space-lg shadow-sm">
            <h2 class="font-title-md text-title-md text-on-surface mb-1">Category Labels</h2>
            <p class="font-body-sm text-body-sm text-on-surface-variant mb-space-md">Each category carries both languages, used on the browse filters.</p>

            <div class="space-y-1">
                @foreach($categories as $category)
                    <div class="flex items-center justify-between gap-space-sm py-2 border-b border-outline-variant/30 last:border-0">
                        <div class="flex items-center gap-space-sm min-w-0">
                            <span class="material-symbols-outlined text-primary text-[18px] shrink-0">{{ $category->glyph ?: 'category' }}</span>
                            <div class="min-w-0">
                                <p class="font-label-lg text-label-lg text-on-surface truncate">{{ $category->label }}</p>
                                <p class="font-label-sm text-label-sm text-on-surface-variant truncate">{{ $category->label_bn }}</p>
                            </div>
                        </div>
                        <span class="shrink-0 font-bilingual-hint text-bilingual-hint text-outline">{{ $category->display_count }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
