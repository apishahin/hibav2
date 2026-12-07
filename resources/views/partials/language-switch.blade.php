{{--
    ধাপ O — one language switch, marked up once.

    The header has always had an EN | বাংলা pill, but it only appears above 1440 px, and the
    immersive scanner screen (`@section('immersive')`) has no header at all — so from those
    screens the language could not be changed at all. Rather than a second copy of the same
    control, the pill is written here once and included where it belongs:

      @include('partials.language-switch')                  desktop header pill
      @include('partials.language-switch', ['floating' => true])   over an immersive page

    Two plain <a> tags, `hreflang`-tagged, with `aria-current` on the active one: it works
    before any script runs and the back button stays the browser's own.
--}}
@props(['floating' => false])

@php
    $langNow = \App\Support\Lang::current();
    $langLink = 'px-1.5 py-space-xs rounded-full font-label-sm text-label-sm transition-colors';
@endphp

<div @class([
        'flex items-center gap-0.5 px-1 py-0.5 rounded-full bg-surface-container',
        'hidden min-[1440px]:flex' => ! $floating,
        'fixed top-3 right-3 z-[80] flex shadow-md bg-surface-container-lowest/95 backdrop-blur' => $floating,
     ])
     role="group" aria-label="{{ \App\Support\UiStrings::get('nav.language') }}"
     data-language-selector data-current="{{ $langNow }}">

    <a href="{{ route('locale.switch', 'en') }}" hreflang="en" lang="en"
       @if($langNow === 'en') aria-current="true" @endif
       aria-label="English"
       class="{{ $langLink }} {{ $langNow === 'en' ? 'bg-surface-container-lowest text-primary font-semibold shadow-sm' : 'text-on-surface-variant' }}">EN</a>

    <a href="{{ route('locale.switch', 'bn') }}" hreflang="bn" lang="bn"
       @if($langNow === 'bn') aria-current="true" @endif
       aria-label="বাংলা"
       class="{{ $langLink }} {{ $langNow === 'bn' ? 'bg-surface-container-lowest text-primary font-semibold shadow-sm' : 'text-on-surface-variant' }}">বাংলা</a>
</div>
