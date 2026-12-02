<footer class="w-full bg-surface-container-low mt-space-2xl">
    <div class="max-w-[1280px] mx-auto px-margin py-space-2xl">

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-gutter">

            <div class="lg:col-span-2 flex flex-col gap-space-md">
                <div class="flex items-center gap-space-sm">
                    <img alt="Hiba Community Logo" class="h-8 w-auto object-contain" src="/images/logo.png"/>
                    <span class="font-headline-sm text-headline-sm text-primary">Hiba</span>
                </div>
                <p class="font-body-md text-body-md text-on-surface-variant max-w-md">A pure peer-to-peer reciprocal gifting and mutual aid ecosystem empowering neighborhoods across Bangladesh. Built with civic dignity, transparent accountability, and unconditional goodwill.</p>
                <div class="inline-flex items-center gap-space-xs bg-surface-container-high px-space-md py-space-xs rounded-full w-fit">
                    <span class="material-symbols-outlined text-[16px] text-secondary">volunteer_activism</span>
                    <span class="font-label-sm text-label-sm text-on-surface font-semibold">Zero fees, zero profit, 100% community free giving</span>
                </div>
            </div>

            <div class="flex flex-col gap-space-sm">
                <h4 class="font-title-sm text-title-sm text-on-surface">Community</h4>
                <nav class="flex flex-col gap-space-xs">
                    <a class="font-body-sm text-body-sm text-on-surface-variant hover:text-primary transition-colors" data-path="browse-items" href="{{ route('listings.index') }}">Browse Free Items</a>
                    <a class="font-body-sm text-body-sm text-on-surface-variant hover:text-primary transition-colors" data-path="stories-and-gratitude" href="{{ route('stories.index') }}">Stories &amp; Gratitude Wall</a>
                    <a class="font-body-sm text-body-sm text-on-surface-variant hover:text-primary transition-colors" data-path="campaigns" href="{{ route('campaigns.index') }}">Active Mutual Aid Drives</a>
                    <a class="font-body-sm text-body-sm text-on-surface-variant hover:text-primary transition-colors" data-path="give-an-item" href="{{ route('listings.create') }}">List a Free Gift</a>
                </nav>
            </div>

            <div class="flex flex-col gap-space-sm">
                <h4 class="font-title-sm text-title-sm text-on-surface">Safety &amp; Trust</h4>
                <nav class="flex flex-col gap-space-xs">
                    <a class="font-body-sm text-body-sm text-on-surface-variant hover:text-primary transition-colors" data-path="safety-and-handover" href="{{ route('safety.index') }}">6-Digit Handover Protocol</a>
                    <a class="font-body-sm text-body-sm text-on-surface-variant hover:text-primary transition-colors" data-path="safety-and-handover" href="{{ route('safety.index') }}#verification">Neighbor Verification Rules</a>
                    <a class="font-body-sm text-body-sm text-on-surface-variant hover:text-primary transition-colors" data-path="impact-and-transparency" href="{{ route('impact.index') }}">Civic Transparency Ledger</a>
                    <a class="font-body-sm text-body-sm text-on-surface-variant hover:text-primary transition-colors" data-path="admin-portal" href="{{ route('admin.dashboard') }}">Community Stewards (Admin)</a>
                </nav>
            </div>

            <div class="flex flex-col gap-space-sm">
                <h4 class="font-title-sm text-title-sm text-on-surface">Active Hubs</h4>
                {{-- Counted from safe_hubs + listings. The old list printed five cities with
                     invented totals (1,420 / 580 / 310 / 240 / 190) while the database held
                     one hub; cities with no hub now say so instead of inventing a number. --}}
                <ul class="flex flex-col gap-space-xs font-body-sm text-body-sm text-on-surface-variant">
                    @forelse($footerHubs as $hub)
                        <li>
                            <a class="hover:text-primary transition-colors" href="{{ route('hubs.map') }}">{{ $hub->name_en }}{{ $hub->name_bn ? ' ('.$hub->name_bn.')' : '' }}</a>
                            · {{ $hub->open_gifts_count }} {{ $hub->open_gifts_count === 1 ? 'open gift' : 'open gifts' }}
                        </li>
                    @empty
                        <li>এখনো কোনো হাব যোগ করা হয়নি — স্টুয়ার্ড প্যানেল থেকে যোগ করুন।</li>
                    @endforelse
                </ul>
            </div>

        </div>

        <div class="mt-space-xl pt-space-lg flex flex-col sm:flex-row items-center justify-between gap-space-md">
            <p class="font-body-sm text-body-sm text-on-surface-variant">© {{ date('Y') }} Hiba (হীবা) Mutual Aid Foundation. Non-profit public interest infrastructure.</p>
            <div class="flex items-center gap-space-md font-label-md text-label-md text-on-surface-variant">
                <a class="hover:text-primary transition-colors" data-path="safety-and-handover" href="{{ route('safety.index') }}">Community Guidelines</a>
                <a class="hover:text-primary transition-colors" data-path="impact-and-transparency" href="{{ route('impact.index') }}">Open Impact Metrics</a>
                @guest
                    <a class="hover:text-primary transition-colors" data-path="login" href="{{ route('login') }}">Portal Sign In</a>
                @else
                    <form method="POST" action="{{ route('logout') }}">@csrf
                        <button type="submit" class="hover:text-primary transition-colors" data-path="logout">Sign Out</button>
                    </form>
                @endguest
            </div>
        </div>

    </div>
</footer>
