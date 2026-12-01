@extends('layouts.admin')

@section('title', 'Search · Hiba')

@section('content')
<div class="w-full">

    <x-admin.page-header
        :trail="['Overview', 'Search']"
        :title="$term === '' ? 'Search' : 'Results for “'.$term.'”'"
        bn="অনুসন্ধান"
        description="Searches listings, members and abuse reports. Try a listing title, an email address, or a report reference such as RPT-4412.">
    </x-admin.page-header>

    @if($term === '')
        <div class="rounded-xl bg-surface-container-lowest p-space-xl text-center shadow-sm">
            <span class="material-symbols-outlined text-outline text-[40px]">search</span>
            <p class="font-body-md text-body-md text-on-surface-variant mt-2">Type something in the search field above to begin.</p>
        </div>
    @else
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-space-lg items-start">

            <div class="rounded-xl bg-surface-container-lowest p-space-lg shadow-sm">
                <h2 class="font-title-md text-title-md text-on-surface mb-1">Listings</h2>
                <p class="font-body-sm text-body-sm text-on-surface-variant mb-space-md">{{ $listings->count() }} match{{ $listings->count() === 1 ? '' : 'es' }}</p>
                <div class="space-y-1">
                    @foreach($listings as $listing)
                        <a href="{{ route('admin.listings') }}" class="flex items-center gap-space-sm py-2 border-b border-outline-variant/30 last:border-0 hover:text-primary">
                            <span class="material-symbols-outlined text-primary text-[18px] shrink-0">inventory_2</span>
                            <span class="font-label-lg text-label-lg truncate">{{ $listing->title }}</span>
                        </a>
                    @endforeach
                    @if($listings->isEmpty())
                        <p class="font-body-sm text-body-sm text-on-surface-variant">No listings matched.</p>
                    @endif
                </div>
            </div>

            <div class="rounded-xl bg-surface-container-lowest p-space-lg shadow-sm">
                <h2 class="font-title-md text-title-md text-on-surface mb-1">Members</h2>
                <p class="font-body-sm text-body-sm text-on-surface-variant mb-space-md">{{ $users->count() }} match{{ $users->count() === 1 ? '' : 'es' }}</p>
                <div class="space-y-1">
                    @foreach($users as $user)
                        <a href="{{ route('admin.users') }}" class="flex items-center gap-space-sm py-2 border-b border-outline-variant/30 last:border-0 hover:text-primary">
                            <span class="w-6 h-6 rounded-full bg-primary-container/20 text-primary flex items-center justify-center font-label-sm text-label-sm shrink-0">{{ $user->avatarGlyph() }}</span>
                            <span class="font-label-lg text-label-lg truncate">{{ $user->name }}</span>
                        </a>
                    @endforeach
                    @if($users->isEmpty())
                        <p class="font-body-sm text-body-sm text-on-surface-variant">No members matched.</p>
                    @endif
                </div>
            </div>

            <div class="rounded-xl bg-surface-container-lowest p-space-lg shadow-sm">
                <h2 class="font-title-md text-title-md text-on-surface mb-1">Abuse Reports</h2>
                <p class="font-body-sm text-body-sm text-on-surface-variant mb-space-md">{{ $reports->count() }} match{{ $reports->count() === 1 ? '' : 'es' }}</p>
                <div class="space-y-1">
                    @foreach($reports as $report)
                        <a href="{{ route('admin.abuse') }}" class="flex items-center gap-space-sm py-2 border-b border-outline-variant/30 last:border-0 hover:text-primary">
                            <span class="material-symbols-outlined text-primary text-[18px] shrink-0">gavel</span>
                            <span class="font-label-lg text-label-lg truncate">{{ $report->reference }}</span>
                        </a>
                    @endforeach
                    @if($reports->isEmpty())
                        <p class="font-body-sm text-body-sm text-on-surface-variant">No reports matched.</p>
                    @endif
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
