{{--
    Global header — markup, classes and breakpoints preserved exactly from the
    original screens. Only href targets were wired to real routes; the
    data-path attributes are kept so nothing else changes.
--}}
<header class="fixed top-0 left-0 right-0 w-full z-50 bg-surface/90 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)]">
    <div class="h-20 max-w-[1280px] mx-auto px-margin flex items-center justify-between gap-space-md">

        <div class="flex items-center gap-space-md min-w-0 shrink">
            <img alt="Hiba Community Logo" class="h-8 w-auto max-w-none object-contain shrink-0" src="/images/logo.png"/>
            <a class="flex flex-col text-left min-w-0" data-path="browse-items" href="{{ route('listings.index') }}">
                <span class="font-headline-sm text-headline-sm text-primary tracking-tight">Hiba</span>
                <span class="hidden min-[1450px]:inline font-bilingual-hint text-bilingual-hint text-on-surface-variant font-medium truncate max-w-[11rem] sm:max-w-none">হীবা · মুক্ত উপহার ও পারস্পরিক সহায়তা</span>
            </a>
        </div>

        {{-- The full field appears once the row can actually hold it; below that the
             header keeps a magnifier that opens discovery. --}}
        <div class="{{ auth()->check() ? 'hidden' : 'hidden min-[1240px]:flex' }} items-center flex-1 min-w-[200px] max-w-sm mx-space-sm">
            <form method="GET" action="{{ route('listings.index') }}" role="search"
                  class="w-full flex items-center bg-surface-container-lowest rounded-full px-space-md py-space-xs shadow-[0_1px_4px_rgba(0,0,0,0.04)] focus-within:ring-2 focus-within:ring-primary/30">
                <span class="material-symbols-outlined text-outline text-[18px] mr-space-xs shrink-0">search</span>
                <input id="header-search" aria-label="Search free gifts"
                       class="w-full min-w-0 bg-transparent border-0 font-body-sm text-body-sm text-on-surface placeholder:text-outline focus:outline-none"
                       placeholder="Search items, Dhanmondi, Gulshan..."
                       type="search" name="search" value="{{ request('search') }}"/>
            </form>
        </div>

        @php
            $navBase = 'px-space-md py-space-xs rounded-full font-label-lg text-label-lg transition-all';
            $navIdle = 'text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface';
            $navActive = 'bg-primary-container text-on-primary-container font-label-lg rounded-full px-space-md py-space-xs';
            $current = request()->route()->getName();
        @endphp

        <nav class="hidden min-[1240px]:flex items-center gap-space-xs shrink-0" data-active-classes="bg-primary-container text-on-primary-container font-label-lg rounded-full px-space-md py-space-xs">
            <a @if($current === 'listings.index') aria-current="page" @endif
               class="{{ $navBase }} {{ $current === 'listings.index' ? $navActive : $navIdle }}"
               data-path="browse-items" href="{{ route('listings.index') }}">Browse Items</a>

            <a @if($current === 'stories.index') aria-current="page" @endif
               class="{{ $navBase }} {{ $current === 'stories.index' ? $navActive : $navIdle }}"
               data-path="community-wishlist" href="{{ route('wishlist.index') }}">Community Wishlist</a>

            <a @if($current === 'safety.centre') aria-current="page" @endif
               class="{{ $navBase }} {{ $current === 'safety.centre' ? $navActive : $navIdle }}"
               data-path="safety-centre" href="{{ route('safety.centre') }}">Safety</a>

            <a @if($current === 'stories.index') aria-current="page" @endif
               class="{{ $navBase }} {{ $current === 'stories.index' ? $navActive : $navIdle }}"
               data-path="stories-and-gratitude" href="{{ route('stories.index') }}">Stories &amp; Gratitude</a>

            <a @if($current === 'campaigns.index') aria-current="page" @endif
               class="{{ $navBase }} {{ $current === 'campaigns.index' ? $navActive : $navIdle }}"
               data-path="campaigns" href="{{ route('campaigns.index') }}">Campaigns</a>

            <a @if($current === 'impact.index') aria-current="page" @endif
               class="{{ $navBase }} {{ $current === 'impact.index' ? $navActive : $navIdle }}"
               data-path="impact-and-transparency" href="{{ route('impact.index') }}">Impact</a>
        </nav>

        <div class="flex items-center gap-space-sm shrink-0 ml-auto">
            <a href="{{ route('listings.index') }}" aria-label="Search free gifts"
               class="{{ auth()->check() ? '' : 'min-[1240px]:hidden' }} w-9 h-9 flex items-center justify-center rounded-full bg-surface-container text-on-surface-variant hover:bg-surface-container-high transition-colors shrink-0">
                <span class="material-symbols-outlined text-[19px]">search</span>
            </a>

            <button class="hidden sm:flex items-center gap-space-xs px-space-sm py-space-xs rounded-full bg-surface-container font-label-sm text-label-sm text-on-surface hover:bg-surface-container-high transition-colors" type="button">
                <span class="material-symbols-outlined text-[16px] text-primary">translate</span>
                <span>EN | বাংলা</span>
            </button>

            <a class="hidden sm:inline-flex items-center gap-space-xs px-space-md py-space-sm rounded-lg bg-primary-container text-on-primary font-label-lg text-label-lg hover:bg-primary transition-all shadow-[0_2px_4px_rgba(13,114,92,0.15)]"
               data-path="give-an-item" href="{{ route('listings.create') }}">
                <span class="material-symbols-outlined text-[18px]">add_circle</span>
                <span class="whitespace-nowrap">+ Give an Item <span class="hidden min-[1560px]:inline font-bilingual-hint text-bilingual-hint opacity-90">/ উপহার দিন</span></span>
            </a>

            @auth
                <a class="hidden md:inline-flex items-center gap-space-xs px-space-sm py-space-xs rounded-full font-label-lg text-label-lg text-on-surface-variant hover:text-primary transition-colors"
                   data-path="messages" href="{{ route('messages.index') }}">
                    <span class="material-symbols-outlined text-[18px]">chat</span>
                    <span class="sr-only">Messages</span>
                </a>
                <a class="hidden md:inline-flex items-center gap-space-xs px-space-sm py-space-xs rounded-full font-label-lg text-label-lg text-on-surface-variant hover:text-primary transition-colors relative"
                   data-path="notifications" href="{{ route('notifications.index') }}">
                    <span class="material-symbols-outlined text-[18px]">notifications</span>
                    @php $unreadCount = auth()->user()->unreadNotificationsCount(); @endphp
                    @if($unreadCount > 0)
                        <span class="absolute -top-1 -right-1 min-w-[16px] h-4 px-1 rounded-full bg-tertiary text-on-tertiary text-[10px] font-bold flex items-center justify-center">{{ $unreadCount }}</span>
                    @endif
                </a>
                <a class="hidden md:inline-flex px-space-sm py-space-xs font-label-lg text-label-lg text-on-surface-variant hover:text-primary transition-colors whitespace-nowrap"
                   data-path="dashboard" href="{{ route('dashboard') }}">Dashboard</a>
                <div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center shrink-0 cursor-pointer shadow-[0_1px_3px_rgba(0,0,0,0.1)]">
                    <span class="material-symbols-outlined text-on-primary text-[18px]">person</span>
                </div>
            @else
                <a class="hidden md:inline-flex px-space-sm py-space-xs font-label-lg text-label-lg text-on-surface-variant hover:text-primary transition-colors"
                   data-path="login" href="{{ route('login') }}">Log In</a>
                <a href="{{ route('login') }}" class="w-8 h-8 rounded-full bg-primary flex items-center justify-center shrink-0 cursor-pointer shadow-[0_1px_3px_rgba(0,0,0,0.1)]">
                    <span class="material-symbols-outlined text-on-primary text-[18px]">person</span>
                </a>
            @endauth
        </div>

    </div>
</header>
