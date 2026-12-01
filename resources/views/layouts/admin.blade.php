{{--
    Community Stewards / Super Admin shell.

    Sidebar groups, item order, icons, active-state classes and the top bar are
    taken verbatim from the only admin screen in the design export
    (branding_optional_color_palettes_super_admin_2). Additional screens reuse
    this shell so the portal looks like one product; see DELIVERY-NOTES for the
    list of admin pages that had no design in the archive.
--}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <meta name="csrf-token" content="{{ csrf_token() }}"/>
    <title>@yield('title', 'Steward Portal · Hiba')</title>

    <link rel="stylesheet" href="/fonts/inter.css"/>
    <link rel="stylesheet" href="/fonts/hind.css"/>
    <link rel="stylesheet" href="/fonts/symbols.css"/>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    @include('partials.theme-overrides')
</head>
<body class="bg-surface font-body-md text-body-md text-on-surface">

@php
    $nav = [
        'Overview' => [
            ['admin.dashboard', 'grid_view', 'Dashboard'],
            ['admin.analytics', 'analytics', 'Analytics'],
        ],
        'Moderation & Safety' => [
            ['admin.listings', 'inventory_2', 'Listings Queue'],
            ['admin.abuse', 'gavel', 'Abuse Reports'],
            ['admin.verifications', 'verified_user', 'Verifications'],
        ],
        'Community & Growth' => [
            ['admin.campaigns', 'volunteer_activism', 'Campaigns'],
            ['admin.stories', 'forum', 'Stories Wall'],
            ['admin.users', 'group', 'Users'],
        ],
        'Integrations' => [
            ['admin.courier', 'local_shipping', 'Courier APIs'],
            ['admin.sms', 'sms', 'SMS/OTP Gateways'],
        ],
        'System Settings' => [
            ['admin.branding', 'palette', 'Branding & Appearance'],
            ['admin.languages', 'translate', 'Languages'],
            ['admin.settings', 'tune', 'General Settings'],
        ],
    ];
    $current = request()->route()->getName();
@endphp

<!-- Sidebar (fixed, width 72 = 18rem, exactly as designed) -->
<div id="adminScrim" class="fixed inset-0 bg-inverse-surface/40 backdrop-blur-sm z-[55] hidden lg:hidden" aria-hidden="true"></div>

<aside id="adminSidebar" class="fixed left-0 top-0 h-full w-72 bg-surface-container-low z-[60] flex flex-col shadow-[0_1px_8px_rgba(0,0,0,0.04)] overflow-y-auto -translate-x-full transition-transform duration-200 ease-out lg:translate-x-0" aria-label="Steward navigation">

    <div class="p-space-lg flex items-center justify-between">
        <div class="flex items-center gap-space-sm">
            <div class="w-9 h-9 rounded-xl bg-primary flex items-center justify-center text-on-primary font-headline-sm text-headline-sm">হ</div>
            <div>
                <div class="font-title-sm text-title-sm text-on-surface leading-tight">Hiba</div>
                <div class="font-label-sm text-label-sm text-on-surface-variant">Super Admin</div>
            </div>
        </div>
        <div class="flex items-center gap-1.5">
            <div class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm">
                <span class="w-2 h-2 rounded-full bg-primary animate-pulse"></span>Live
            </div>
            <button id="adminSidebarClose" type="button" aria-label="Close navigation"
                    class="lg:hidden w-8 h-8 rounded-lg hover:bg-surface-container-high text-on-surface-variant flex items-center justify-center">
                <span class="material-symbols-outlined text-[20px]">close</span>
            </button>
        </div>
    </div>

    <nav class="flex-1 px-space-md py-space-xs space-y-space-md">
        @foreach($nav as $group => $items)
            <div class="space-y-1">
                <div class="px-space-sm font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">{{ $group }}</div>
                @foreach($items as [$route, $icon, $label])
                    @php $active = $current === $route; @endphp
                    <a href="{{ route($route) }}"
                       @if($active) aria-current="page" @endif
                       class="flex items-center gap-space-sm px-space-md py-2.5 rounded-xl font-label-lg text-label-lg transition-all
                              {{ $active
                                    ? 'bg-primary text-on-primary shadow-[0_2px_4px_rgba(15,23,42,0.03)]'
                                    : 'text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface' }}">
                        <span class="material-symbols-outlined text-[20px]">{{ $icon }}</span>{{ $label }}
                    </a>
                @endforeach
            </div>
        @endforeach
    </nav>

    <div class="p-space-md">
        <div class="bg-surface-container-lowest rounded-xl p-space-md flex items-center gap-space-sm">
            <span class="material-symbols-outlined text-primary text-[20px]">encrypted</span>
            <div class="min-w-0">
                <p class="font-label-sm text-label-sm text-on-surface font-semibold truncate">Safe Handover OTP Protocol v2</p>
                <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">Active</p>
            </div>
        </div>
    </div>
</aside>

<!-- Top bar -->
<header class="fixed top-0 left-0 lg:left-72 right-0 h-16 bg-surface/80 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)] z-40 flex items-center justify-between pl-3 pr-space-md lg:px-space-xl gap-space-sm">

    <div class="flex items-center gap-space-md flex-1 max-w-lg min-w-0">
        <button id="adminSidebarOpen" type="button" aria-label="Open navigation"
                class="lg:hidden shrink-0 w-10 h-10 rounded-lg hover:bg-surface-container-high text-on-surface flex items-center justify-center">
            <span class="material-symbols-outlined text-[22px]">menu</span>
        </button>
        <form method="GET" action="{{ route('admin.search') }}" class="relative w-full min-w-0">
            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[20px]">search</span>
            <input name="q" value="{{ request('q') }}"
                   class="w-full h-10 pl-10 pr-4 bg-surface-container-lowest rounded-lg font-body-sm text-body-sm text-on-surface placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary/20 transition-all"
                   placeholder="Search listings, reports…" type="text"/>
        </form>
        <div class="hidden xl:flex items-center gap-1.5 px-3 py-1 rounded-full bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm whitespace-nowrap">
            <span class="w-2 h-2 rounded-full bg-primary"></span>Production
        </div>
    </div>

    <div class="flex items-center gap-space-md">
        <div class="hidden md:flex items-center gap-2">
            <a class="px-2.5 py-1.5 rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface font-label-sm text-label-sm transition-colors" href="{{ route('admin.audits') }}">Audits</a>
            <a class="px-2.5 py-1.5 rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface font-label-sm text-label-sm transition-colors" href="{{ route('admin.listings') }}">Queues</a>
            <a class="px-2.5 py-1.5 rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface font-label-sm text-label-sm transition-colors" href="{{ route('admin.settings') }}">Docs</a>
        </div>

        <button class="flex items-center gap-space-xs px-space-sm py-space-xs rounded-full bg-surface-container font-label-sm text-label-sm text-on-surface hover:bg-surface-container-high transition-colors" type="button">
            <span class="material-symbols-outlined text-[16px] text-primary">translate</span>
            <span>EN | বাংলা</span>
        </button>

        <div class="relative">
            <a href="{{ route('notifications.index') }}" class="flex items-center justify-center w-9 h-9 rounded-full hover:bg-surface-container-high text-on-surface-variant transition-colors">
                <span class="material-symbols-outlined text-[20px]">notifications</span>
            </a>
            @php $unread = auth()->user()?->unreadNotificationsCount() ?? 0; @endphp
            @if($unread > 0)
                <span class="absolute -top-0.5 -right-0.5 min-w-[16px] h-4 px-1 rounded-full bg-tertiary text-on-tertiary text-[10px] font-bold flex items-center justify-center">{{ $unread }}</span>
            @endif
        </div>

        <div class="flex items-center gap-space-sm pl-space-sm lg:pl-space-md lg:border-l border-outline-variant/40 shrink-0">
            <div class="hidden sm:flex flex-col items-end">
                <span class="font-label-sm text-label-sm text-on-surface font-semibold">{{ auth()->user()->name }}</span>
                <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">Lead Admin</span>
            </div>
            <div class="w-9 h-9 rounded-full bg-primary-container text-on-primary flex items-center justify-center font-label-lg text-label-lg">
                {{ auth()->user()->avatarGlyph() }}
            </div>
        </div>
    </div>
</header>

<!-- Content canvas -->
<main class="lg:ml-72 pt-16 min-h-screen">
    <div class="px-gutter-mobile sm:px-space-lg lg:px-space-xl py-space-lg">

        @if(session('status'))
            <div class="mb-space-md flex items-center gap-space-sm bg-primary-fixed text-on-primary-fixed rounded-xl px-space-md py-space-sm">
                <span class="material-symbols-outlined text-[18px]">check_circle</span>
                <span class="font-label-md text-label-md">{{ session('status') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="mb-space-md bg-error-container text-on-error-container rounded-xl px-space-md py-space-sm">
                @foreach($errors->all() as $error)
                    <p class="font-label-md text-label-md">{{ $error }}</p>
                @endforeach
            </div>
        @endif

        @yield('content')
    </div>
</main>

@livewireScripts
<script>
/* Steward sidebar drawer (below lg only — the design itself is desktop-only). */
(function initAdminDrawer() {
    const sidebar = document.getElementById('adminSidebar');
    const scrim = document.getElementById('adminScrim');
    const openBtn = document.getElementById('adminSidebarOpen');
    const closeBtn = document.getElementById('adminSidebarClose');
    if (!sidebar || !scrim) return;

    const open = () => {
        sidebar.classList.remove('-translate-x-full');
        scrim.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    };
    const close = () => {
        sidebar.classList.add('-translate-x-full');
        scrim.classList.add('hidden');
        document.body.style.overflow = '';
    };

    openBtn?.addEventListener('click', open);
    closeBtn?.addEventListener('click', close);
    scrim.addEventListener('click', close);
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') close(); });
})();
</script>
@stack('scripts')
</body>
</html>
