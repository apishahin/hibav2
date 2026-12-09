<section class="w-full bg-surface py-space-lg">
    <div class="max-w-[1280px] mx-auto px-margin">

        <!-- Grid Header -->
        <div class="flex items-center justify-between mb-space-md">
            <div class="flex items-baseline gap-space-xs">
                <h2 class="font-headline-md text-headline-md text-on-surface font-bold tracking-tight">Available Free Gifts in Dhaka</h2>
                <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant hidden sm:inline">• ঢাকা ও আশেপাশের এলাকার সচল উপহার</span>
            </div>
            <span class="font-label-sm text-label-sm text-primary font-semibold">Showing {{ $listings->count() }} of {{ number_format($totalCount) }}</span>
        </div>

        @if($listings->isEmpty())
            <div class="bg-surface-container-lowest rounded-2xl shadow-sm p-space-2xl flex flex-col items-center text-center gap-space-sm">
                <span class="material-symbols-outlined text-[40px] text-outline">search_off</span>
                <h3 class="font-title-md text-title-md text-on-surface font-bold">No free gifts match those filters yet</h3>
                <p class="font-body-sm text-body-sm text-on-surface-variant">এই ফিল্টারে এখন কোনো উপহার নেই। ফিল্টার পরিবর্তন করে দেখুন।</p>
                <a href="{{ route('listings.index') }}" class="mt-space-xs inline-flex items-center gap-space-xs px-space-lg py-space-sm rounded-xl bg-primary-container text-on-primary font-label-lg text-label-lg hover:bg-primary transition-all">
                    <span class="material-symbols-outlined text-[18px]">refresh</span>
                    <span>Reset filters</span>
                </a>
            </div>
        @else
            <!-- Listing Grid — 1 / 2 / 4 columns exactly as the original -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter">
                @foreach($listings as $listing)
                    <x-listing-card :listing="$listing"/>
                @endforeach
            </div>
        @endif

        @if($showLoadMore)
            <div class="mt-space-xl flex justify-center">
                <a href="{{ route('listings.index') }}"
                   class="inline-flex items-center gap-space-xs px-space-lg py-space-sm rounded-full bg-surface-container-lowest text-primary font-label-lg text-label-lg font-semibold shadow-sm hover:bg-surface-container-high transition-all">
                    {{-- The count is the database's, in the reader's digits. It used to be a
                         hardcoded "1,987 FREE GIFTS" on a page showing eight. --}}
                    <span>{{ \App\Support\Lang::t('Load more neighbourhood gifts ('.$counts['all'].' free)', 'আরও উপহার দেখুন (মোট '.\App\Support\Lang::number($counts['all']).'টি)') }}</span>
                    <span class="material-symbols-outlined text-[18px]">expand_more</span>
                </a>
            </div>
        @endif

    </div>
</section>
