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
    {{-- ধাপ E: this app has no Livewire components, so the livewire style/script directives
         never had anything to load. Leaving them in made Laravel ask the livewire package to
         publish a file this install never contains (vendor/livewire/livewire/dist/livewire.js),
         so every page carried a dead `/livewire/livewire.js` 500. They are not emitted now. --}}
    @include('partials.theme-overrides')

    {{-- ধাপ P: manifest, theme colour, Apple tags and the service worker. --}}
    @include('partials.pwa-head')
</head>
<body class="bg-surface font-body-md text-body-md text-on-surface">

    {{-- Screens with their own immersive chrome (camera scanner) opt out of the
         shared header/footer/bottom-nav via @section('immersive', true). --}}
    @hasSection('immersive')
    <main class="w-full bg-surface min-h-screen overflow-x-hidden">
        @yield('content')
    </main>
    @include('partials.language-switch', ['floating' => true])
    @include('partials.instant-nav')
    @stack('scripts')
</body>
</html>
@else
    @include('partials.header')

    {{-- One shared flash layer, so every screen ("saved", "request sent",
         "report filed", validation errors) speaks back to the member without
         each page re-implementing its own banner. --}}
    @if(session('status') || (isset($errors) && $errors->any()))
        <div class="fixed inset-x-0 top-[88px] z-[60] px-gutter-mobile pointer-events-none">
            <div class="max-w-lg mx-auto flex flex-col gap-2">
                @if(session('status'))
                    <div id="flash-status" class="pointer-events-auto flex items-start gap-2 px-space-sm py-2.5 rounded-xl bg-primary text-on-primary shadow-lg font-label-md text-label-md">
                        <span class="material-symbols-outlined text-[18px] shrink-0">check_circle</span>
                        <p class="min-w-0 flex-1">{{ session('status') }}</p>
                        <button type="button" onclick="document.getElementById('flash-status').remove()" class="shrink-0 opacity-80 hover:opacity-100" aria-label="{{ \App\Support\UiStrings::get('common.close') }}">
                            <span class="material-symbols-outlined text-[18px]">close</span>
                        </button>
                    </div>
                @endif
                @if(isset($errors) && $errors->any())
                    <div id="flash-error" class="pointer-events-auto flex items-start gap-2 px-space-sm py-2.5 rounded-xl bg-error-container text-on-error-container shadow-lg font-label-md text-label-md">
                        <span class="material-symbols-outlined text-[18px] shrink-0">error</span>
                        <ul class="min-w-0 flex-1 list-disc pl-4">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" onclick="document.getElementById('flash-error').remove()" class="shrink-0 opacity-80 hover:opacity-100" aria-label="{{ \App\Support\UiStrings::get('common.close') }}">
                            <span class="material-symbols-outlined text-[18px]">close</span>
                        </button>
                    </div>
                @endif
            </div>
        </div>
        <script>
            document.querySelectorAll('#flash-status, #flash-error').forEach((el) => {
                window.setTimeout(() => el && el.remove(), 7000);
            });
        </script>
    @endif

    {{-- A phone-only messenger screen opts out of the page chrome: no site
         footer under a fixed composer, and no second bottom bar fighting it. --}}
    @hasSection('app-shell')
    <main class="w-full pt-16 pb-20 lg:pt-20 lg:pb-0 bg-surface min-h-[calc(100vh-80px)] overflow-x-hidden">
        <div class="lg:max-w-[1400px] lg:mx-auto">
            @yield('content')
        </div>
    </main>
    {{-- ধাপ A5 — the one announcement this page may show, if any. Popups decided that already;
         the banner/toast branches sit above the bottom nav, a dialog goes above everything. --}}
    @if(! empty($announcement ?? null))
        @include('partials.announcement', ['announcement' => $announcement, 'kind' => $announcement->kind])
    @endif

    @include('partials.request-modal')
    @include('partials.limit-modal')
    @else
    <main class="w-full pt-16 pb-20 lg:pt-20 lg:pb-0 bg-surface min-h-[calc(100vh-80px)] overflow-x-hidden">
        @yield('content')
    </main>

    @include('partials.footer')

    {{-- ধাপ A5 — the one announcement this page may show, if any. Popups decided that already;
         the banner/toast branches sit above the bottom nav, a dialog goes above everything. --}}
    @if(! empty($announcement ?? null))
        @include('partials.announcement', ['announcement' => $announcement, 'kind' => $announcement->kind])
    @endif

    @include('partials.request-modal')
    @include('partials.limit-modal')

    {{-- Mobile bottom navigation (hidden from lg upwards).
         ধাপ J: shown to guests as well — on a phone this bar *is* the navigation. --}}
    @include('partials.mobile-nav')
    @endif

    {{-- ধাপ M: prefetch + progress bar + view transitions (see the partial's own note) --}}
    @include('partials.instant-nav')
    @stack('scripts')
</body>
</html>
@endif
