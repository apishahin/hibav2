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

        {{-- ধাপ O — reword any interface string. One form for the whole list: search or pick a
             place, edit the boxes, save. An empty box puts the shipped wording back. --}}
        <section class="xl:col-span-12 rounded-xl bg-surface-container-lowest p-space-lg shadow-sm">
            <div class="flex flex-col lg:flex-row lg:items-start justify-between gap-space-md">
                <div>
                    <h2 class="font-title-md text-title-md text-on-surface mb-1">Interface Wording</h2>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">
                        Every label the catalogue knows about. Change either language here and the screen
                        picks it up on the next page load — no deploy, no file editing.
                    </p>
                </div>

                <div class="flex items-center gap-space-md shrink-0">
                    <div class="text-right">
                        <p class="font-headline-md text-headline-md text-primary leading-none">{{ $coverage['percent'] }}%</p>
                        <p class="font-label-sm text-label-sm text-on-surface-variant">
                            {{ $coverage['both'] }} of {{ $coverage['total'] }} in both languages
                        </p>
                        <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">
                            {{ $coverage['edited'] }} reworded by a steward
                        </p>
                    </div>
                    <div class="w-16 h-16 rounded-full grid place-items-center"
                         style="background: conic-gradient(var(--color-primary, #0d725c) {{ $coverage['percent'] }}%, var(--color-surface-container-high, #e6e9e7) 0);">
                        <span class="w-11 h-11 rounded-full bg-surface-container-lowest"></span>
                    </div>
                </div>
            </div>

            {{-- search + place filter (GET, so the steward can bookmark a view) --}}
            <form method="GET" action="{{ route('admin.languages') }}"
                  class="flex flex-wrap items-center gap-space-sm mt-space-md p-space-sm rounded-lg bg-surface-container-low">
                <label class="flex items-center gap-2 flex-1 min-w-[220px]">
                    <span class="material-symbols-outlined text-outline text-[18px]">search</span>
                    <input type="search" name="q" value="{{ $search }}" placeholder="Search any label, in either language…"
                           class="w-full h-10 px-3 bg-surface-container-lowest rounded-lg font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/20"/>
                </label>
                <label class="flex items-center gap-2">
                    <span class="font-label-sm text-label-sm text-on-surface-variant">Where</span>
                    <select name="place" class="h-10 px-3 bg-surface-container-lowest rounded-lg font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/20">
                        <option value="">Everywhere</option>
                        @foreach($places as $p)
                            <option value="{{ $p }}" @selected($place === $p)>{{ ucfirst($p) }}</option>
                        @endforeach
                    </select>
                </label>
                <button class="h-10 px-4 rounded-lg bg-primary text-on-primary font-label-md text-label-md">Filter</button>
                @if($search || $place)
                    <a href="{{ route('admin.languages') }}" class="h-10 px-3 grid place-items-center rounded-lg font-label-md text-label-md text-on-surface-variant hover:bg-surface-container-high">Clear</a>
                @endif
                <span class="font-label-sm text-label-sm text-on-surface-variant">{{ count($rows) }} shown</span>
            </form>

            @if(session('status'))
                <p class="mt-space-sm font-label-md text-label-md text-primary">{{ session('status') }}</p>
            @endif

            <form method="POST" action="{{ route('admin.languages.strings.save') }}" class="mt-space-md">
                @csrf
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="font-label-sm text-label-sm text-on-surface-variant border-b border-outline-variant/40">
                                <th class="py-2 pr-3 font-semibold">Where</th>
                                <th class="py-2 pr-3 font-semibold">Key</th>
                                <th class="py-2 pr-3 font-semibold">English</th>
                                <th class="py-2 pr-3 font-semibold">বাংলা</th>
                                <th class="py-2 font-semibold text-right">State</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($rows as $row)
                                <tr class="border-b border-outline-variant/25 align-top">
                                    <td class="py-2 pr-3 font-label-sm text-label-sm text-on-surface-variant whitespace-nowrap">{{ $row['place'] }}</td>
                                    <td class="py-2 pr-3 font-mono text-[12px] text-on-surface-variant whitespace-nowrap">{{ $row['key'] }}</td>
                                    <td class="py-2 pr-3">
                                        <input type="text" name="strings[{{ $row['key'] }}][en]" value="{{ $row['en'] }}"
                                               maxlength="300" aria-label="English for {{ $row['key'] }}"
                                               class="w-full min-w-[220px] h-9 px-2 bg-surface-container-low rounded-md font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/20"/>
                                    </td>
                                    <td class="py-2 pr-3">
                                        <input type="text" name="strings[{{ $row['key'] }}][bn]" value="{{ $row['bn'] }}"
                                               maxlength="300" lang="bn" aria-label="বাংলা for {{ $row['key'] }}"
                                               class="w-full min-w-[220px] h-9 px-2 bg-surface-container-low rounded-md font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/20"/>
                                    </td>
                                    <td class="py-2 text-right whitespace-nowrap">
                                        @if($row['edited'])
                                            <span class="inline-block px-2 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label-sm text-[11px]">reworded</span>
                                        @else
                                            <span class="font-label-sm text-[11px] text-outline">shipped</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-space-lg text-center font-body-sm text-body-sm text-on-surface-variant">
                                        Nothing matches “{{ $search }}”. Try a shorter word, or clear the filter.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="flex flex-wrap items-center gap-space-sm mt-space-md">
                    <button class="inline-flex items-center gap-2 px-space-lg py-2.5 rounded-lg bg-primary hover:bg-primary-container text-on-primary font-label-lg text-label-lg shadow-sm">
                        <span class="material-symbols-outlined text-[18px]">check_circle</span>
                        Save these labels
                    </button>
                    <span class="font-body-sm text-body-sm text-on-surface-variant">
                        An empty box puts the shipped wording back. A box left as it was stores nothing.
                    </span>
                </div>
            </form>

            <form method="POST" action="{{ route('admin.languages.strings.reset') }}" class="mt-space-sm"
                  onsubmit="return confirm('Put every label back to the shipped wording?');">
                @csrf
                <button class="font-label-md text-label-md text-error hover:underline">Reset every reworded label</button>
            </form>
        </section>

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
