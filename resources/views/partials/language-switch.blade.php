{{--
    ধাপ O — one language switch, marked up once.

    The header has always had an EN | বাংলা pill — but it was hidden below 1440 px, which is
    where most laptops sit (a 1280 or 1366 screen saw no language control at all). The threshold
    was a guess, not a measurement: the header's nav links only appear from `xl` (1280), so from
    `lg` (1024) to 1279 there was 300 px of empty space beside the pill it refused to show.

    Measured at 1024/1180/1280/1366/1440/1536/1680 with the pill visible: no row overflows at any
    of them. So the pill now appears from `lg`, the same width at which the header becomes a
    single-row desktop header. Below that, the phone's bottom bar carries it (guests) or the
    account menu does (members).

    The immersive scanner screen (`@section('immersive')`) has no header at all, so the same pill
    is included there in floating form. Rather than a second copy of the same
    control, the pill is written here once and included where it belongs:

      @include('partials.language-switch')                  desktop header pill
      @include('partials.language-switch', ['floating' => true])   over an immersive page

    Two plain <a> tags, `hreflang`-tagged, with `aria-current` on the active one: it works
    before any script runs and the back button stays the browser's own.
--}}
@props(['floating' => false, 'phone' => false])

@php
    $langNow = \App\Support\Lang::current();
    $langLink = 'px-1.5 py-space-xs rounded-full font-label-sm text-label-sm transition-colors';
@endphp

<div @class([
        'items-center gap-0.5 px-1 py-0.5 rounded-full bg-surface-container',
        'hidden lg:flex' => ! $floating && ! $phone,
        'flex lg:hidden' => $phone,          // the steward phone bar has no other way to switch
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
