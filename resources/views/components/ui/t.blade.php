{{--
    ধাপ O — one line of interface copy, in the reader's language.

    <x-ui.t key="nav.browse"/>                        the label alone
    <x-ui.t key="nav.browse" :hint="false"/>          the label, no second-language line
    <x-ui.t key="card.free" tag="span" class="…"/>     wrapped in something

    The second-language line is a real hint: small, muted, `lang`-tagged so screen readers
    switch voice, and only printed when the two languages actually differ. Nothing here is
    hard-coded — the text comes from App\Support\UiStrings, which the steward can reword from
    /admin/languages without a deploy.
--}}
@props([
    'key',
    'hint' => true,
    'tag' => null,
    'as' => null,          // text-transform hook (e.g. "upper") for eyebrow labels
    'params' => [],        // :year style placeholders in the catalogue text
])

@php
    $pair = [
        'primary' => \App\Support\UiStrings::get($key, null, $params),
        'hint' => \App\Support\UiStrings::get($key, \App\Support\Lang::other(), $params),
        'lang' => \App\Support\Lang::current(),
        'hintLang' => \App\Support\Lang::other(),
    ];
    $tag = $tag ?: ($as ? 'span' : null);
    $hintText = $hint ? $pair['hint'] : null;
@endphp

@if($tag)
    <{{ $tag }} {{ $attributes->merge(['lang' => $pair['lang']]) }}>{{ $pair['primary'] }}</{{ $tag }}>
@else
    <span {{ $attributes->merge(['lang' => $pair['lang']]) }}>{{ $pair['primary'] }}</span>
@endif
@if(filled($hintText) && $hintText !== $pair['primary'])
    <span {{ $attributes->merge(['class' => 'font-bilingual-hint text-bilingual-hint text-on-surface-variant', 'lang' => $pair['hintLang']]) }}>{{ $hintText }}</span>
@endif
