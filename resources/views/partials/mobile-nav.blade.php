{{--
    Mobile bottom navigation, ported from the mobile screens in the design export
    (home_discovery_feed_mobile_pwa, member_profile_badges_mobile_pwa).

    Markup, classes, icon sizes and the raised centre "Give" button are exactly
    as designed: -top-4 offset, rounded-full, primary-container with the
    0_6px_16px shadow. Only href targets and the active state were wired.

    Hidden from lg upwards, where the desktop header carries the navigation.
--}}
@php
    $current = request()->route()->getName();
    $unread = auth()->check() ? auth()->user()->unreadNotificationsCount() : 0;

    $item = 'flex flex-col items-center justify-center flex-1 h-full transition-colors';
    $idle = 'text-on-surface-variant';
    $active = 'text-primary font-semibold';
@endphp

<nav id="mobile-bottom-nav"
     class="fixed bottom-0 inset-x-0 z-50 pb-safe bg-surface/90 backdrop-blur-xl shadow-[0_-2px_12px_rgba(0,0,0,0.04)] lg:hidden"
     data-active-classes="text-primary font-semibold"
     aria-label="Primary">

    <div class="flex items-center justify-around h-16 max-w-[520px] mx-auto px-1">

        <a class="{{ $item }} {{ $current === 'home' ? $active : $idle }}"
           data-path="home-feed" href="{{ route('home') }}"
           @if($current === 'home') aria-current="page" @endif>
            <span class="material-symbols-outlined text-[24px]">home</span>
            <span class="font-label-sm text-label-sm mt-0.5">Home</span>
        </a>

        <a class="{{ $item }} {{ in_array($current, ['listings.index', 'listings.show'], true) ? $active : $idle }}"
           data-path="explore-gifts" href="{{ route('listings.index') }}"
           @if($current === 'listings.index') aria-current="page" @endif>
            <span class="material-symbols-outlined text-[24px]">explore</span>
            <span class="font-label-sm text-label-sm mt-0.5">Explore</span>
        </a>

        {{-- raised centre action, exactly as designed --}}
        <a class="relative -top-4 w-13 h-13 px-3 py-2 rounded-full bg-primary-container text-on-primary shadow-[0_6px_16px_rgba(13,114,92,0.3)] flex items-center justify-center gap-1 active:scale-95 transition-transform duration-150"
           data-path="give-item-flow" href="{{ route('listings.create') }}">
            <span class="material-symbols-outlined text-[22px]">add</span>
            <span class="font-label-lg text-label-lg pr-1">Give</span>
        </a>

        <a class="{{ $item }} {{ in_array($current, ['messages.index', 'messages.show'], true) ? $active : $idle }}"
           data-path="messages" href="{{ route('messages.index') }}"
           @if($current === 'messages.index') aria-current="page" @endif>
            <span class="relative material-symbols-outlined text-[24px]">
                chat_bubble
                @if($unread > 0)
                    <span class="absolute -top-1 -right-1.5 min-w-[15px] h-[15px] px-1 rounded-full bg-tertiary-container text-white text-[9px] font-bold flex items-center justify-center">{{ $unread }}</span>
                @endif
            </span>
            <span class="font-label-sm text-label-sm mt-0.5">Messages</span>
        </a>

        <a class="{{ $item }} {{ $current === 'profile.show' ? $active : $idle }}"
           data-path="community-account" href="{{ route('profile.show') }}"
           @if($current === 'profile.show') aria-current="page" @endif>
            <span class="material-symbols-outlined text-[24px]">person_outline</span>
            <span class="font-label-sm text-label-sm mt-0.5">Account</span>
        </a>
    </div>
</nav>
