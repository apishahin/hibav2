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
    {{-- ধাপ E: no Livewire components exist here; see layouts/app.blade.php. --}}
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
            ['admin.moderation', 'rule', 'Moderation Queue'],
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
            ['admin.api-access', 'vpn_key', 'API Access'],
            ['admin.courier', 'local_shipping', 'Courier APIs'],
            ['admin.sms', 'sms', 'SMS/OTP Gateways'],
        ],
        'System Settings' => [
            ['admin.locations', 'account_tree', 'Locations'],
            ['admin.hubs', 'location_on', 'Safe Hubs'],
            ['admin.homepage', 'web', 'Home Page'],
            ['admin.donation', 'inventory_2', 'Give-an-item Form'],
            ['admin.announcements', 'campaign', 'Announcements & Popups'],
            ['admin.branding', 'palette', 'Branding & Appearance'],
            ['admin.languages', 'translate', 'Languages'],
            ['admin.settings', 'tune', 'General Settings'],
            ['admin.security', 'shield_lock', 'Login & Authentication'],
            ['admin.mail', 'mail', 'Mail & SMTP'],
            ['admin.storage', 'cloud_upload', 'Storage & Media'],
            ['admin.system', 'monitor_heart', 'System & Maintenance'],
        ],
        // ধাপ A8 — the owner's own screen. It is only ever drawn for a super admin, because the
        // role list cannot be delegated to a role that this screen also edits.
        'Governance' => [
            ['admin.roles', 'admin_panel_settings', 'Roles & Permissions'],
            ['admin.audits', 'history', 'Audit Trail'],
        ],
    ];

    // ধাপ A8 — the menu shows what this person may actually open. A link to a screen the gate will
    // refuse is not a feature; hiding it here and refusing it there are the same promise, kept twice.
    $mine = \App\Support\RoleGate::areasFor(auth()->user());
    $nav = collect($nav)->map(function ($items) use ($mine) {
        return array_values(array_filter($items, function ($item) use ($mine) {
            $area = \App\Support\Permissions::areaFor($item[0]);

            return $area === null || in_array($area, $mine, true);
        }));
    })->filter()->all();
    $current = request()->route()->getName();

    // ---- phone chrome (design #44: steward shell) -------------------------
    $pageTitles = [
        'admin.dashboard' => 'Steward Dashboard',
        'admin.analytics' => 'Analytics',
        'admin.audits' => 'Audit trail',
        'admin.search' => 'Search portal',
        'admin.moderation' => 'Moderation Queue',
        'admin.listings' => 'Listings Queue',
        'admin.abuse' => 'Abuse Reports',
        'admin.verifications' => 'Verifications',
        'admin.campaigns' => 'Campaigns',
        'admin.stories' => 'Stories Wall',
        'admin.users' => 'Users',
        'admin.courier' => 'Courier APIs',
        'admin.api-access' => 'API Access',
        'admin.sms' => 'SMS / OTP Gateways',
        'admin.locations' => 'Locations',
        'admin.hubs' => 'Safe Hubs',
        'admin.homepage' => 'Home Page',
        'admin.donation' => 'Give-an-item Form',
        'admin.announcements' => 'Announcements & Popups',
        'admin.roles' => 'Roles & Permissions',
        'admin.branding' => 'Branding & Appearance',
        'admin.languages' => 'Languages',
        'admin.settings' => 'General Settings',
        'admin.security' => 'Login & Authentication',
        'admin.mail' => 'Mail & SMTP',
        'admin.storage' => 'Storage & Media',
        'admin.system' => 'System & Maintenance',
    ];
    $pageTitle = $pageTitles[$current] ?? 'Steward Portal';

    $queueCount = \App\Models\Listing::where('claim_status', 'available')->count();
    $safetyCount = \App\Models\AbuseReport::whereIn('status', ['open', 'reviewing'])->count();
@endphp

<!-- Sidebar (fixed, width 72 = 18rem, exactly as designed) -->
<div id="adminScrim" class="fixed inset-0 bg-inverse-surface/40 backdrop-blur-sm z-[55] hidden lg:hidden" aria-hidden="true"></div>

<aside id="adminSidebar" class="fixed left-0 top-0 h-full w-72 bg-surface-container-lowest z-[60] flex flex-col shadow-[0_1px_8px_rgba(0,0,0,0.04)] overflow-y-auto -translate-x-full transition-transform duration-200 ease-out lg:translate-x-0" aria-label="Steward navigation">

    <div class="bg-primary text-on-primary px-space-md pt-space-lg pb-space-md flex flex-col gap-space-sm">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-space-sm">
                <div class="w-9 h-9 rounded-lg bg-primary-container text-on-primary flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[21px]">volunteer_activism</span>
                </div>
                <div class="min-w-0">
                    <div class="font-title-sm text-title-sm text-on-primary leading-tight truncate">Hiba Portal</div>
                    <div class="font-bilingual-hint text-bilingual-hint text-primary-fixed truncate">Super Admin</div>
                </div>
            </div>
            <div class="flex items-center gap-1">
                <span class="hidden sm:inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-white/15 text-on-primary font-label-sm text-label-sm">
                    <span class="w-1.5 h-1.5 rounded-full bg-primary-fixed animate-pulse"></span>Live
                </span>
                <button id="adminSidebarClose" type="button" aria-label="Close navigation"
                        class="lg:hidden w-9 h-9 rounded-lg text-on-primary hover:bg-white/10 flex items-center justify-center">
                    <span class="material-symbols-outlined text-[20px]">close</span>
                </button>
            </div>
        </div>
        <div class="flex items-center justify-between gap-2">
            <span class="flex items-center gap-1.5 font-label-sm text-label-sm text-primary-fixed uppercase tracking-wider font-semibold">
                <span class="w-1.5 h-1.5 rounded-full bg-primary-fixed animate-pulse"></span>Super Admin Session
            </span>
            <span class="font-bilingual-hint text-bilingual-hint px-1.5 py-0.5 rounded-full bg-white/15 text-on-primary">v2.4.1</span>
        </div>
    </div>

    <nav class="flex-1 px-space-md py-space-xs space-y-space-md">
        @foreach($nav as $group => $items)
            <div class="space-y-1">
                <div class="px-space-sm font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">{{ $group }}</div>
                @foreach($items as [$route, $icon, $label])
                    @php
                        $active = $current === $route;
                        $badge = $route === 'admin.listings' ? $queueCount : ($route === 'admin.abuse' ? $safetyCount : 0);
                    @endphp
                    <a href="{{ route($route) }}"
                       @if($active) aria-current="page" @endif
                       class="flex items-center gap-space-sm px-space-md py-2.5 rounded-xl font-label-lg text-label-lg transition-all
                              {{ $active
                                    ? 'bg-primary text-on-primary shadow-[0_2px_4px_rgba(15,23,42,0.03)]'
                                    : 'text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface' }}">
                        <span class="material-symbols-outlined text-[20px]">{{ $icon }}</span>
                        <span class="flex-1">{{ $label }}</span>
                        @if($badge > 0)
                            <span class="px-2 py-0.5 rounded-full font-label-sm text-[10px] font-bold
                                {{ $route === 'admin.abuse' ? 'bg-tertiary-container text-on-tertiary' : 'bg-secondary-container text-on-secondary-container' }}">
                                {{ $badge }}
                            </span>
                        @endif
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

<!-- Top bar (desktop composition; the phone gets its own bar below) -->
<header class="hidden lg:flex fixed top-0 left-0 lg:left-72 right-0 h-16 bg-surface/80 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)] z-40 items-center justify-between pl-3 pr-space-md lg:px-space-xl gap-space-sm">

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

        {{-- This used to be a <button> that did nothing at all: no href, no handler, no form.
             On the steward side that is the one screen where "the switch is decoration" is
             worst — A1 shipped the real switch and it was never included here. Same partial as
             the public header, so the two cannot disagree again. --}}
        @include('partials.language-switch')

        <div class="relative">
            <a href="{{ route('notifications.index') }}" class="flex items-center justify-center w-9 h-9 rounded-full hover:bg-surface-container-high text-on-surface-variant transition-colors">
                <span class="material-symbols-outlined text-[20px]">notifications</span>
            </a>
            @php $unread = auth()->user()?->unreadNotificationsCount() ?? 0; @endphp
            @if($unread > 0)
                <span class="absolute -top-0.5 -right-0.5 min-w-[16px] h-4 px-1 rounded-full bg-tertiary text-on-tertiary text-[10px] font-bold flex items-center justify-center">{{ $unread }}</span>
            @endif
        </div>

        {{-- ধাপ A7: this used to be a plain <div> — no link, no handler, no menu. Clicking the
             steward's own avatar did nothing, and the panel had no logout at all. Now it is the
             real account menu (profile, password, messages, settings, view site, log out). --}}
        @include('pages.admin.partials.account-menu', ['variant' => 'dropdown'])
    </div>
</header>

<!-- Phone top bar — design #44 (steward dashboard, mobile) -->
<header class="lg:hidden fixed top-0 inset-x-0 z-40 bg-surface/85 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.03)]">
    <div class="h-16 px-gutter-mobile flex items-center justify-between gap-1">
        <div class="flex items-center gap-1 min-w-0">
            <button id="adminSidebarOpenMobile" type="button" aria-label="Open navigation"
                    class="w-11 h-11 -ml-2 flex items-center justify-center rounded-lg text-on-surface shrink-0">
                <span class="material-symbols-outlined text-[26px]">menu</span>
            </button>
            <div class="flex flex-col min-w-0">
                <div class="flex items-center gap-1.5 min-w-0">
                    <span class="font-title-sm text-[15px] text-on-surface font-bold tracking-tight truncate">{{ $pageTitle }}</span>
                    <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded-full bg-primary-fixed/60 text-primary shrink-0">
                        <span class="relative flex h-1.5 w-1.5">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-primary opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-1.5 w-1.5 bg-primary"></span>
                        </span>
                        <span class="font-label-sm text-[9px] leading-none uppercase font-bold tracking-wider">Live</span>
                    </span>
                </div>
                <span class="font-bilingual-hint text-[11px] text-on-surface-variant leading-none truncate">Super Admin Portal</span>
            </div>
        </div>
        <div class="flex items-center gap-0.5 shrink-0">
            {{-- The phone bar had no language control at all: a steward working from a phone could
                 read the portal only in whatever language it happened to open in. --}}
            @include('partials.language-switch', ['phone' => true])
            <a href="{{ route('admin.search') }}" aria-label="Search portal"
               class="w-11 h-11 flex items-center justify-center rounded-lg text-on-surface-variant">
                <span class="material-symbols-outlined text-[22px]">search</span>
            </a>
            {{-- Same menu, sheet variant: the phone bar's avatar was decoration too. --}}
            @include('pages.admin.partials.account-menu', ['variant' => 'sheet'])
        </div>
    </div>
</header>

<!-- Phone bottom nav — design #44 -->
@php
    $phoneNav = [
        ['admin.dashboard', 'dashboard', 'Dashboard', 0],
        ['admin.listings', 'inbox', 'Queue', $queueCount],
        ['admin.abuse', 'security', 'Safety', $safetyCount],
        ['admin.verifications', 'badge', 'Verifications', 0],
        ['admin.settings', 'tune', 'Settings', 0],
    ];
@endphp
<nav class="lg:hidden fixed bottom-0 inset-x-0 z-40 bg-surface/90 backdrop-blur-xl shadow-[0_-2px_12px_rgba(0,0,0,0.04)] pb-[env(safe-area-inset-bottom,0px)]"
     aria-label="Steward navigation">
    <div class="flex justify-around items-center h-16 px-space-xs">
        @foreach($phoneNav as [$route, $icon, $label, $count])
            @php $active = $current === $route; @endphp
            <a href="{{ route($route) }}"
               @if($active) aria-current="page" @endif
               class="relative flex flex-col items-center justify-center gap-0.5 min-w-[60px] h-12 transition-colors
                      {{ $active ? 'text-primary font-bold' : 'text-on-surface-variant' }}">
                <span class="material-symbols-outlined text-[22px]">{{ $icon }}</span>
                <span class="font-label-sm text-[10px]">{{ $label }}</span>
                @if($count > 0)
                    <span class="absolute top-1 right-2.5 min-w-[16px] h-4 px-1 rounded-full text-[9px] font-bold flex items-center justify-center
                                 {{ $route === 'admin.abuse' ? 'bg-tertiary text-on-tertiary' : 'bg-secondary text-on-secondary' }}">
                        {{ $count }}
                    </span>
                @endif
            </a>
        @endforeach
    </div>
</nav>

<!-- Content canvas -->
<main class="lg:ml-72 pt-16 pb-20 lg:pb-0 min-h-screen">

    {{-- phone-only hub strip (design #44) — every steward screen carries it --}}
    <x-admin.hub-strip :wards="\App\Models\Ward::orderBy('name_en')->pluck('name_en')->take(6)" />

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

<script>
/* Phone hub strip (design #44) — filled from server values, after the view has rendered. */
(function initStewardHubStrip() {
    var ward = document.getElementById('steward-ward');
    var meta = document.getElementById('steward-strip-meta');
    if (ward && meta) ward.textContent = meta.dataset.ward || 'All Wards';
})();

/* Steward sidebar drawer (below lg only — the design itself is desktop-only). */
(function initAdminDrawer() {
    document.querySelectorAll('#adminSidebarOpenMobile').forEach(function (extra) {
        extra.addEventListener('click', function () {
            var open = document.getElementById('adminSidebarOpen');
            if (open) open.click();
        });
    });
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
@include('partials.instant-nav')
@stack('scripts')
</body>
</html>
