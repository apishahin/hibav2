{{--
    ধাপ O — a heading/label with its second-language line directly underneath.

    <x-ui.label key="home.title" class="font-headline-lg text-headline-lg"/>

    This is the shape most of the site already used (a Bangla title with a small English
    caption, or the reverse). Now the order follows the reader, and the wording follows the
    steward's catalogue instead of the view.
--}}
@props(['key', 'hint' => true, 'tag' => 'p'])

@php
    $pair = \App\Support\UiStrings::pair($key);
@endphp

<div {{ $attributes->only('class')->merge(['class' => 'flex flex-col']) }}>
    <{{ $tag }} class="leading-tight" lang="{{ $pair['lang'] }}">{{ $pair['primary'] }}</{{ $tag }}>
    @if($hint && filled($pair['hint']) && $pair['hint'] !== $pair['primary'])
        <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant" lang="{{ $pair['hintLang'] }}">{{ $pair['hint'] }}</span>
    @endif
</div>
