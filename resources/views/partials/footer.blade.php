<footer class="w-full bg-surface-container-low mt-space-2xl">
    <div class="max-w-[1280px] mx-auto px-margin py-space-2xl">

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-gutter">

            <div class="lg:col-span-2 flex flex-col gap-space-md">
                <div class="flex items-center gap-space-sm">
                    <img alt="Hiba Community Logo" class="h-8 w-auto object-contain" src="/images/logo.png"/>
                    <span class="font-headline-sm text-headline-sm text-primary">Hiba</span>
                </div>
                @php $footerTagline = \App\Support\UiStrings::pair('footer.tagline'); @endphp
                <p class="font-body-md text-body-md text-on-surface-variant max-w-md" lang="{{ $footerTagline['lang'] }}">{{ $footerTagline['primary'] }}</p>
                <div class="inline-flex items-center gap-space-xs bg-surface-container-high px-space-md py-space-xs rounded-full w-fit">
                    <span class="material-symbols-outlined text-[16px] text-secondary">volunteer_activism</span>
                    <x-ui.t key="footer.zeroFees" class="font-label-sm text-label-sm text-on-surface font-semibold" :hint="false"/>
                </div>
            </div>

            <div class="flex flex-col gap-space-sm">
                <h4 class="font-title-sm text-title-sm text-on-surface"><x-ui.t key="footer.community" :hint="false"/></h4>
                <nav class="flex flex-col gap-space-xs">
                    <a class="font-body-sm text-body-sm text-on-surface-variant hover:text-primary transition-colors" data-path="browse-items" href="{{ route('listings.index') }}"><x-ui.t key="footer.browseItems" :hint="false"/></a>
                    <a class="font-body-sm text-body-sm text-on-surface-variant hover:text-primary transition-colors" data-path="stories-and-gratitude" href="{{ route('stories.index') }}"><x-ui.t key="footer.storiesWall" :hint="false"/></a>
                    <a class="font-body-sm text-body-sm text-on-surface-variant hover:text-primary transition-colors" data-path="campaigns" href="{{ route('campaigns.index') }}"><x-ui.t key="footer.drives" :hint="false"/></a>
                    <a class="font-body-sm text-body-sm text-on-surface-variant hover:text-primary transition-colors" data-path="give-an-item" href="{{ route('listings.create') }}"><x-ui.t key="footer.listGift" :hint="false"/></a>
                </nav>
            </div>

            <div class="flex flex-col gap-space-sm">
                <h4 class="font-title-sm text-title-sm text-on-surface"><x-ui.t key="footer.safetyTrust" :hint="false"/></h4>
                <nav class="flex flex-col gap-space-xs">
                    <a class="font-body-sm text-body-sm text-on-surface-variant hover:text-primary transition-colors" data-path="safety-and-handover" href="{{ route('safety.index') }}"><x-ui.t key="footer.protocol" :hint="false"/></a>
                    <a class="font-body-sm text-body-sm text-on-surface-variant hover:text-primary transition-colors" data-path="safety-and-handover" href="{{ route('safety.index') }}#verification"><x-ui.t key="footer.verification" :hint="false"/></a>
                    <a class="font-body-sm text-body-sm text-on-surface-variant hover:text-primary transition-colors" data-path="impact-and-transparency" href="{{ route('impact.index') }}"><x-ui.t key="footer.ledger" :hint="false"/></a>
                    <a class="font-body-sm text-body-sm text-on-surface-variant hover:text-primary transition-colors" data-path="admin-portal" href="{{ route('admin.dashboard') }}"><x-ui.t key="footer.stewards" :hint="false"/></a>
                </nav>
            </div>

            <div class="flex flex-col gap-space-sm">
                <h4 class="font-title-sm text-title-sm text-on-surface"><x-ui.t key="footer.activeHubs" :hint="false"/></h4>
                {{-- Counted from safe_hubs + listings. The old list printed five cities with
                     invented totals (1,420 / 580 / 310 / 240 / 190) while the database held
                     one hub; cities with no hub now say so instead of inventing a number. --}}
                <ul class="flex flex-col gap-space-xs font-body-sm text-body-sm text-on-surface-variant">
                    @forelse($footerHubs as $hub)
                        <li>
                            <a class="hover:text-primary transition-colors" href="{{ route('hubs.map') }}">{{ $hub->name_en }}{{ $hub->name_bn ? ' ('.$hub->name_bn.')' : '' }}</a>
                            · {{ \App\Support\Lang::number($hub->open_gifts_count) }}
                            <x-ui.t :key="$hub->open_gifts_count === 1 ? 'footer.openGift' : 'footer.openGifts'" :hint="false"/>
                        </li>
                    @empty
                        <li><x-ui.t key="footer.noHubs" :hint="false"/></li>
                    @endforelse
                </ul>
            </div>

        </div>

        <div class="mt-space-xl pt-space-lg flex flex-col sm:flex-row items-center justify-between gap-space-md">
            <p class="font-body-sm text-body-sm text-on-surface-variant"><x-ui.t key="footer.copyright" :hint="false" :params="['year' => date('Y')]"/></p>
            <div class="flex items-center gap-space-md font-label-md text-label-md text-on-surface-variant">
                <a class="hover:text-primary transition-colors" data-path="safety-and-handover" href="{{ route('safety.index') }}"><x-ui.t key="footer.guidelines" :hint="false"/></a>
                <a class="hover:text-primary transition-colors" data-path="impact-and-transparency" href="{{ route('impact.index') }}"><x-ui.t key="footer.metrics" :hint="false"/></a>
                @guest
                    <a class="hover:text-primary transition-colors" data-path="login" href="{{ route('login') }}"><x-ui.t key="footer.signIn" :hint="false"/></a>
                @else
                    <form method="POST" action="{{ route('logout') }}">@csrf
                        <button type="submit" class="hover:text-primary transition-colors" data-path="logout"><x-ui.t key="footer.signOut" :hint="false"/></button>
                    </form>
                @endguest
                {{-- ধাপ P — a member who wants the app on their phone gets a one-tap way to do it.
                     Hidden by default: it appears only when the browser says an install is
                     actually available, so a desktop reader never sees a button that does nothing. --}}
                <button type="button" id="hiba-install" hidden
                        class="inline-flex items-center gap-1 hover:text-primary transition-colors">
                    <span class="material-symbols-outlined text-[16px]">install_mobile</span>
                    <span class="hiba-install-label">অ্যাপ ইনস্টল করুন</span>
                </button>
            </div>
        </div>

    </div>
</footer>
