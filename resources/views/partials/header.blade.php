{{--
    Global header.

    Layout rules (fixed after the audit of 2026-12-02):
      · one row, never wider than the container — previously the six nav links
        (754 px) + search (200 px) + the right cluster (371 px, `shrink-0`) needed
        ~1421 px inside a 1280 px container, so the row overflowed and the
        "Give an Item" / "Log In" / avatar buttons were clipped off-screen
        between 1349 px and ~1580 px viewport width;
      · the left brand column had `flex-1` on a `min-w-0` node, which collapsed it
        to 0 px width and let the search field sit on top of the logo;
      · mobile (< 640 px) had no way to give an item — the CTA was `sm:` only
        while the bottom bar is `lg:hidden`, leaving tablets/phones bare.
    Progressive disclosure: brand → search → nav → language → account.
--}}
<header class="fixed top-0 left-0 right-0 w-full z-50 bg-surface/90 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)]">
    <div class="h-16 lg:h-20 max-w-[1360px] mx-auto px-gutter-mobile md:px-margin flex items-center justify-between gap-space-xs sm:gap-space-sm md:gap-space-md">

        {{-- ── brand ─────────────────────────────────────────────────────── --}}
        <a class="flex items-center gap-space-xs min-w-0 shrink-0" href="{{ route('home') }}" aria-label="Hiba home">
            <img alt="" class="h-7 lg:h-8 w-auto max-w-none object-contain shrink-0" src="/images/logo.png"/>
            <span class="flex flex-col text-left min-w-0">
                <span class="font-headline-sm text-headline-sm text-primary tracking-tight leading-none">Hiba</span>
                <span class="hidden xl:inline font-bilingual-hint text-bilingual-hint text-on-surface-variant font-medium truncate">হীবা · মুক্ত উপহার</span>
            </span>
        </a>

        {{-- ── search: inline field from sm, magnifier below that ────────── --}}
        <form method="GET" action="{{ route('listings.index') }}" role="search"
              class="hidden sm:flex items-center flex-1 min-w-[8rem] max-w-[13rem] xl:max-w-[15rem] mx-space-xs bg-surface-container-lowest rounded-full px-space-sm py-space-xs shadow-[0_1px_4px_rgba(0,0,0,0.04)] focus-within:ring-2 focus-within:ring-primary/30">
            <span class="material-symbols-outlined text-outline text-[18px] mr-space-xs shrink-0">search</span>
            <input id="header-search" aria-label="Search free gifts"
                   class="w-full min-w-0 bg-transparent border-0 font-body-sm text-body-sm text-on-surface placeholder:text-outline focus:outline-none"
                   placeholder="Search items, areas…"
                   type="search" name="search" value="{{ request('search') }}"/>
        </form>

        @php
            $navBase = 'px-space-xs xl:px-2.5 py-space-xs rounded-full font-label-md text-label-md transition-all whitespace-nowrap';
            $navIdle = 'text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface';
            $navActive = 'bg-primary-container text-on-primary font-semibold';
            $current = request()->route()->getName();
            $on = fn (array $names) => in_array($current, $names, true);
        @endphp

        {{-- ── desktop navigation: appears once the row can hold it ──────── --}}
        <nav class="hidden xl:flex items-center gap-0.5 shrink-0" aria-label="Primary">
            <a @if($on(['listings.index', 'listings.show', 'listings.show.slug', 'claims.show'])) aria-current="page" @endif
               class="{{ $navBase }} {{ $on(['listings.index', 'listings.show', 'listings.show.slug', 'claims.show']) ? $navActive : $navIdle }}"
               data-path="browse-items" href="{{ route('listings.index') }}">Browse Items</a>

            <a @if($current === 'wishlist.index') aria-current="page" @endif
               class="{{ $navBase }} {{ $current === 'wishlist.index' ? $navActive : $navIdle }}"
               data-path="community-wishlist" href="{{ route('wishlist.index') }}">
                <span class="hidden min-[1440px]:inline">Community </span>Wishlist</a>

            <a @if($on(['safety.centre', 'safety.index'])) aria-current="page" @endif
               class="{{ $navBase }} {{ $on(['safety.centre', 'safety.index']) ? $navActive : $navIdle }}"
               data-path="safety-centre" href="{{ route('safety.centre') }}">Safety</a>

            <a @if($current === 'stories.index') aria-current="page" @endif
               class="{{ $navBase }} {{ $current === 'stories.index' ? $navActive : $navIdle }}"
               data-path="stories-and-gratitude" href="{{ route('stories.index') }}">Stories<span class="hidden min-[1440px]:inline"> &amp; Gratitude</span></a>

            <a @if($current === 'campaigns.index') aria-current="page" @endif
               class="{{ $navBase }} {{ $current === 'campaigns.index' ? $navActive : $navIdle }}"
               data-path="campaigns" href="{{ route('campaigns.index') }}">Campaigns</a>

            <a @if($current === 'impact.index') aria-current="page" @endif
               class="{{ $navBase }} {{ $current === 'impact.index' ? $navActive : $navIdle }}"
               data-path="impact-and-transparency" href="{{ route('impact.index') }}">Impact</a>
        </nav>

        {{-- ── right cluster ────────────────────────────────────────────── --}}
        <div class="flex items-center gap-space-xs sm:gap-space-sm shrink-0">

            <a href="{{ route('listings.index') }}" aria-label="Search free gifts"
               class="sm:hidden w-9 h-9 flex items-center justify-center rounded-full bg-surface-container text-on-surface-variant shrink-0">
                <span class="material-symbols-outlined text-[19px]">search</span>
            </a>

            @php
                $localeDefault = \App\Models\AdminSetting::get('locale.default', 'en');
                $localeNow = session('locale', $localeDefault);
                $localeLink = 'px-1.5 py-space-xs rounded-full font-label-sm text-label-sm transition-colors';
            @endphp
            <div class="hidden min-[1440px]:flex items-center gap-0.5 px-1 py-0.5 rounded-full bg-surface-container"
                 role="group" aria-label="Language">
                <a href="{{ route('locale.switch', 'en') }}" hreflang="en" lang="en"
                   @if($localeNow === 'en') aria-current="true" @endif
                   class="{{ $localeLink }} {{ $localeNow === 'en' ? 'bg-surface-container-lowest text-primary font-semibold shadow-sm' : 'text-on-surface-variant' }}">EN</a>
                <a href="{{ route('locale.switch', 'bn') }}" hreflang="bn" lang="bn"
                   @if($localeNow === 'bn') aria-current="true" @endif
                   class="{{ $localeLink }} {{ $localeNow === 'bn' ? 'bg-surface-container-lowest text-primary font-semibold shadow-sm' : 'text-on-surface-variant' }}">বাংলা</a>
            </div>

            {{-- Give an item: the phone bar has its own raised pill (lg:hidden),
                 tablets and desktops get this one. --}}
            <a class="hidden md:inline-flex items-center gap-space-xs px-space-sm xl:px-space-md py-space-sm rounded-lg bg-primary-container text-on-primary font-label-lg text-label-lg hover:bg-primary transition-all shadow-[0_2px_4px_rgba(13,114,92,0.15)]"
               data-path="give-an-item" href="{{ route('listings.create') }}">
                <span class="material-symbols-outlined text-[18px]">add_circle</span>
                <span class="whitespace-nowrap">Give<span class="hidden xl:inline"> an Item</span><span class="hidden 2xl:inline font-bilingual-hint text-bilingual-hint opacity-90"> / উপহার দিন</span></span>
            </a>

            @auth
                <a class="hidden min-[1440px]:inline-flex items-center gap-space-xs px-space-xs py-space-xs rounded-full text-on-surface-variant hover:text-primary transition-colors"
                   data-path="messages" href="{{ route('messages.index') }}">
                    <span class="material-symbols-outlined text-[20px]">chat</span>
                    <span class="sr-only">Messages</span>
                </a>
                <a class="hidden sm:inline-flex items-center px-space-xs py-space-xs rounded-full text-on-surface-variant hover:text-primary transition-colors relative"
                   data-path="notifications" href="{{ route('notifications.index') }}">
                    <span class="material-symbols-outlined text-[20px]">notifications</span>
                    @php $unreadCount = auth()->user()->unreadNotificationsCount(); @endphp
                    @if($unreadCount > 0)
                        <span class="absolute -top-0.5 right-0 min-w-[16px] h-4 px-1 rounded-full bg-tertiary text-on-tertiary text-[10px] font-bold flex items-center justify-center">{{ $unreadCount }}</span>
                    @endif
                    <span class="sr-only">Notifications{{ $unreadCount ? " ($unreadCount unread)" : '' }}</span>
                </a>
                <a class="hidden 2xl:inline-flex px-space-xs py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-primary transition-colors whitespace-nowrap"
                   data-path="dashboard" href="{{ route('dashboard') }}">Dashboard</a>
                {{-- ধাপ K: the avatar opens a menu instead of jumping straight to /profile. --}}
                <button type="button" data-account-trigger aria-controls="accountMenu" aria-expanded="false"
                        aria-haspopup="true" aria-label="অ্যাকাউন্ট মেনু"
                        class="hidden lg:flex w-8 h-8 rounded-full bg-primary items-center justify-center shrink-0 shadow-[0_1px_3px_rgba(0,0,0,0.1)] ring-offset-2 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                    <span class="material-symbols-outlined text-on-primary text-[18px]">person</span>
                </button>
                {{-- phones get the same panel as a bottom sheet, opened from the header avatar --}}
                <button type="button" data-account-trigger aria-controls="accountSheet" aria-expanded="false"
                        aria-haspopup="true" aria-label="অ্যাকাউন্ট মেনু"
                        class="lg:hidden w-8 h-8 rounded-full bg-primary flex items-center justify-center shrink-0 shadow-[0_1px_3px_rgba(0,0,0,0.1)]">
                    <span class="material-symbols-outlined text-on-primary text-[18px]">person</span>
                </button>
            @else
                <a class="hidden 2xl:inline-flex px-space-xs py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-primary transition-colors"
                   data-path="login" href="{{ route('login') }}">Log In</a>
                <a href="{{ route('login') }}" class="w-8 h-8 rounded-full bg-primary flex items-center justify-center shrink-0 shadow-[0_1px_3px_rgba(0,0,0,0.1)]"
                   aria-label="Log in">
                    <span class="material-symbols-outlined text-on-primary text-[18px]">person</span>
                </a>
            @endauth
        </div>

    </div>

    @auth
        @include('partials.account-menu', ['variant' => 'dropdown'])
    @endauth
</header>

@auth
    {{-- phone: same menu, as a bottom sheet over a scrim --}}
    <div id="accountScrim" class="hidden lg:hidden fixed inset-0 z-[60] bg-black/40"></div>
    @include('partials.account-menu', ['variant' => 'sheet'])
    @include('partials.account-menu-script')
@endauth
