<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <meta content="web_standard" name="shell-type"/>
    <meta name="csrf-token" content="{{ csrf_token() }}"/>

    <title>@yield('title', 'Hiba (হীবা) · মুক্ত উপহার ও পারস্পরিক সহায়তা')</title>
    <meta name="description" content="@yield('meta_description', 'Hiba is a 100% free, neighbor-to-neighbor gifting network across Bangladesh. Zero platform fees, zero buying or selling, and no patronizing charity.')"/>

    {{-- Self-hosted type system: Inter + Hind Siliguri + Material Symbols --}}
    <link rel="stylesheet" href="/fonts/inter.css"/>
    <link rel="stylesheet" href="/fonts/hind.css"/>
    <link rel="stylesheet" href="/fonts/symbols.css"/>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    @include('partials.theme-overrides')
</head>
<body class="bg-surface font-body-md text-body-md text-on-surface">

    {{-- Screens with their own immersive chrome (camera scanner) opt out of the
         shared header/footer/bottom-nav via @section('immersive', true). --}}
    @hasSection('immersive')
    <main class="w-full bg-surface min-h-screen overflow-x-hidden">
        @yield('content')
    </main>
    @livewireScripts
    @stack('scripts')
</body>
</html>
@else
    @include('partials.header')

    {{-- A phone-only messenger screen opts out of the page chrome: no site
         footer under a fixed composer, and no second bottom bar fighting it. --}}
    @hasSection('app-shell')
    <main class="w-full pt-20 pb-20 lg:pb-0 bg-surface min-h-[calc(100vh-80px)] overflow-x-hidden">
        <div class="lg:max-w-[1400px] lg:mx-auto">
            @yield('content')
        </div>
    </main>
    @include('partials.request-modal')
    @else
    <main class="w-full pt-20 pb-20 lg:pb-0 bg-surface min-h-[calc(100vh-80px)] overflow-x-hidden">
        @yield('content')
    </main>

    @include('partials.footer')

    @include('partials.request-modal')

    {{-- Mobile bottom navigation (hidden from lg upwards) --}}
    @auth
        @include('partials.mobile-nav')
    @endauth
    @endif

    @livewireScripts
    @stack('scripts')
</body>
</html>
@endif
