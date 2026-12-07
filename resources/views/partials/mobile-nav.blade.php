{{--
    Mobile bottom navigation, ported from the mobile screens in the design export
    (home_discovery_feed_mobile_pwa, member_profile_badges_mobile_pwa).

    Layout note: the raised "Give" button lives inside its own
    `flex-1 flex justify-center items-center` cell. That cell is what keeps the
    pill centred and lets it float above the bar; without it the button drifts
    and sits half-clipped against the viewport edge.

    Hidden from lg upwards, where the desktop header carries the navigation.
--}}
@php
    $current = request()->route()?->getName();
    $unread = auth()->check() ? auth()->user()->unreadNotificationsCount() : 0;
    // ধাপ J: guests can switch language from the bar without hunting for the desktop pill.
    $localeNow = session('locale', \App\Models\AdminSetting::get('locale.default', 'en'));

    $item = 'flex flex-col items-center justify-center flex-1 h-full transition-colors';
    $idle = 'text-on-surface-variant';
    $active = 'text-primary font-semibold';
@endphp

<nav id="mobile-bottom-nav"
     class="fixed bottom-0 inset-x-0 z-50 pb-safe bg-surface/90 backdrop-blur-xl shadow-[0_-2px_12px_rgba(0,0,0,0.04)] lg:hidden"
     data-active-classes="text-primary font-semibold"
     aria-label="{{ \App\Support\UiStrings::get('mobile.home') }}">

    <div class="flex items-center justify-between h-16 px-space-xs relative max-w-[520px] mx-auto">

        <a class="{{ $item }} {{ $current === 'home' ? $active : $idle }}"
           data-path="home-feed" href="{{ route('home') }}"
           @if($current === 'home') aria-current="page" @endif>
            <span class="material-symbols-outlined text-[24px]">home</span>
            <span class="font-label-sm text-label-sm mt-0.5"><x-ui.t key="mobile.home" :hint="false"/></span>
        </a>

        @php $onExplore = in_array($current, ['listings.index', 'listings.show', 'listings.show.slug'], true); @endphp
        <a class="{{ $item }} {{ $onExplore ? $active : $idle }}"
           data-path="explore-gifts" href="{{ route('listings.index') }}"
           @if($onExplore) aria-current="page" @endif>
            <span class="material-symbols-outlined text-[24px]">explore</span>
            <span class="font-label-sm text-label-sm mt-0.5"><x-ui.t key="mobile.explore" :hint="false"/></span>
        </a>

        @guest
            {{-- ধাপ J — guests get the bar too. Before this the bar lived inside @auth, so a
                 logged-out phone had no navigation at all: no Browse, no way to sign in. --}}
            <a class="{{ $item }} {{ in_array($current, ['catalog.index'], true) ? $active : $idle }}"
               data-path="search" href="{{ route('catalog.index') }}"
               @if($current === 'catalog.index') aria-current="page" @endif>
                <span class="material-symbols-outlined text-[24px]">search</span>
                <span class="font-label-sm text-label-sm mt-0.5"><x-ui.t key="mobile.search" :hint="false"/></span>
            </a>

            <a class="{{ $item }}" data-path="language" href="{{ route('locale.switch', $localeNow === 'bn' ? 'en' : 'bn') }}"
               hreflang="{{ $localeNow === 'bn' ? 'en' : 'bn' }}" rel="alternate">
                <span class="material-symbols-outlined text-[24px]">translate</span>
                <span class="font-label-sm text-label-sm mt-0.5" lang="{{ $localeNow === 'bn' ? 'en' : 'bn' }}">{{ $localeNow === 'bn' ? 'English' : 'বাংলা' }}</span>
            </a>

            <a class="{{ $item }} {{ in_array($current, ['login'], true) ? $active : $idle }}"
               data-path="login" href="{{ route('login') }}"
               @if($current === 'login') aria-current="page" @endif>
                <span class="material-symbols-outlined text-[24px]">login</span>
                <span class="font-label-sm text-label-sm mt-0.5"><x-ui.t key="nav.login" :hint="false"/></span>
            </a>
        @endguest

        @auth
        {{-- Raised centre action.
             The design export renders this as a padding-driven pill (~85x38),
             not a fixed square: its Tailwind config had no w-13/h-13 step, so
             width came from px-3 + icon + label. Tailwind v4 *does* generate
             w-13 (52px), which shrank it to a circle and clipped "Give", so the
             fixed size is intentionally omitted here. --}}
        <div class="flex-1 flex justify-center items-center">
            <a class="relative -top-4 px-3 py-2 rounded-full bg-primary-container text-on-primary shadow-[0_6px_16px_rgba(13,114,92,0.3)] flex items-center justify-center gap-1 active:scale-95 transition-transform duration-150 whitespace-nowrap"
               data-path="give-item-flow" href="{{ route('listings.create') }}"
               aria-label="{{ \App\Support\UiStrings::get('nav.give') }}">
                <span class="material-symbols-outlined text-[22px]">add</span>
                <span class="font-label-lg text-label-lg pr-1"><x-ui.t key="mobile.give" :hint="false"/></span>
            </a>
        </div>

        <a class="{{ $item }} {{ in_array($current, ['messages.index', 'messages.show'], true) ? $active : $idle }} relative"
           data-path="messages" href="{{ route('messages.index') }}"
           @if(in_array($current, ['messages.index', 'messages.show'], true)) aria-current="page" @endif>
            <span class="material-symbols-outlined text-[24px]">chat_bubble</span>
            <span class="font-label-sm text-label-sm mt-0.5"><x-ui.t key="nav.messages" :hint="false"/></span>
            @if($unread > 0)
                <span class="absolute top-2 right-4 min-w-[18px] h-[18px] px-1 rounded-full bg-primary text-on-primary font-label-sm text-[10px] leading-tight flex items-center justify-center shadow-sm">{{ $unread }}</span>
            @endif
        </a>

        <a class="{{ $item }} {{ $current === 'profile.show' ? $active : $idle }}"
           data-path="community-account" href="{{ route('profile.show') }}"
           @if($current === 'profile.show') aria-current="page" @endif>
            <span class="material-symbols-outlined text-[24px]">person_outline</span>
            <span class="font-label-sm text-label-sm mt-0.5"><x-ui.t key="mobile.account" :hint="false"/></span>
        </a>
        @endauth
    </div>
</nav>
