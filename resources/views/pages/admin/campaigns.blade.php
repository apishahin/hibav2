@extends('layouts.admin')

@section('title', 'Campaigns · Hiba')

@section('content')
<div class="w-full">

    <x-admin.page-header
        :trail="['Community & Growth', 'Campaigns']"
        title="Campaigns"
        bn="ক্যাম্পেইন"
        description="Collective giving drives shown on the Impact page. Publishing makes a campaign visible; featuring pins it to the hero slot.">
    </x-admin.page-header>

    @if(session('status'))
        <div class="mb-space-lg rounded-xl bg-primary-fixed text-on-primary-fixed px-space-md py-space-sm font-body-sm text-body-sm">{{ session('status') }}</div>
    @endif
    @if($errors->any())
        <div class="mb-space-lg rounded-xl bg-error-container text-on-error-container px-space-md py-space-sm font-body-sm text-body-sm">
            @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
        </div>
    @endif

    <div class="grid grid-cols-2 xl:grid-cols-4 gap-space-md mb-space-xl">
        @foreach([
            ['Active', $totals['active'], 'campaign'],
            ['Featured', $totals['featured'], 'star'],
            ['Pledges raised', number_format($totals['raised']), 'volunteer_activism'],
            ['Combined goal', number_format($totals['goal']), 'flag'],
        ] as [$label, $value, $icon])
            <div class="rounded-xl bg-surface-container-lowest p-space-md shadow-sm">
                <span class="material-symbols-outlined text-primary text-[22px] mb-1 block">{{ $icon }}</span>
                <div class="font-headline-sm text-headline-sm text-on-surface font-bold">{{ $value }}</div>
                <div class="font-label-sm text-label-sm text-on-surface-variant">{{ $label }}</div>
            </div>
        @endforeach
    </div>

    {{-- Open a drive. Only the fields the page actually prints: title, one line of context,
         what it hopes to collect, and what is already pledged. --}}
    <details class="rounded-xl bg-surface-container-lowest shadow-sm mb-space-xl overflow-hidden" {{ $campaigns->isEmpty() ? 'open' : '' }}>
        <summary class="px-space-lg py-space-md font-title-sm text-title-sm text-on-surface cursor-pointer flex items-center gap-space-xs">
            <span class="material-symbols-outlined text-[20px] text-primary">add_circle</span>
            নতুন ড্রাইভ খুলুন · Open a drive
        </summary>
        <form method="POST" action="{{ route('admin.campaigns.store') }}" class="px-space-lg pb-space-lg grid grid-cols-1 md:grid-cols-2 gap-space-md">
            @csrf
            <label class="flex flex-col gap-1">
                <span class="font-label-sm text-label-sm text-on-surface">শিরোনাম (শর্ত: ১৬০ অক্ষর)</span>
                <input name="title" required maxlength="160" value="{{ old('title') }}"
                       class="h-10 px-space-sm rounded-lg bg-surface-container-low font-body-sm text-body-sm">
            </label>
            <label class="flex flex-col gap-1">
                <span class="font-label-sm text-label-sm text-on-surface">এক লাইনের পরিচয় (Eyebrow)</span>
                <input name="eyebrow" maxlength="80" value="{{ old('eyebrow') }}" placeholder="Urgent Winter Aid"
                       class="h-10 px-space-sm rounded-lg bg-surface-container-low font-body-sm text-body-sm">
            </label>
            <label class="flex flex-col gap-1">
                <span class="font-label-sm text-label-sm text-on-surface">বাংলা পরিচয়</span>
                <input name="eyebrow_bn" maxlength="80" value="{{ old('eyebrow_bn') }}" placeholder="শীতবস্ত্র উপহার অভিযান"
                       class="h-10 px-space-sm rounded-lg bg-surface-container-low font-body-sm text-body-sm">
            </label>
            <label class="flex flex-col gap-1">
                <span class="font-label-sm text-label-sm text-on-surface">আইকন (Material symbol)</span>
                <input name="icon" maxlength="40" value="{{ old('icon', 'ac_unit') }}" placeholder="ac_unit"
                       class="h-10 px-space-sm rounded-lg bg-surface-container-low font-body-sm text-body-sm">
            </label>
            <label class="flex flex-col gap-1 md:col-span-2">
                <span class="font-label-sm text-label-sm text-on-surface">সংক্ষিপ্ত বর্ণনা</span>
                <textarea name="summary" rows="2" maxlength="600" class="px-space-sm py-space-xs rounded-lg bg-surface-container-low font-body-sm text-body-sm">{{ old('summary') }}</textarea>
            </label>
            <label class="flex flex-col gap-1">
                <span class="font-label-sm text-label-sm text-on-surface">লক্ষ্য (কতটি জিনিস)</span>
                <input name="goal_count" type="number" min="1" required value="{{ old('goal_count', 100) }}"
                       class="h-10 px-space-sm rounded-lg bg-surface-container-low font-body-sm text-body-sm">
            </label>
            <label class="flex flex-col gap-1">
                <span class="font-label-sm text-label-sm text-on-surface">এখন পর্যন্ত জমা</span>
                <input name="raised_count" type="number" min="0" value="{{ old('raised_count', 0) }}"
                       class="h-10 px-space-sm rounded-lg bg-surface-container-low font-body-sm text-body-sm">
            </label>
            <div class="md:col-span-2">
                <button type="submit" class="px-space-lg py-space-sm rounded-lg bg-primary text-on-primary font-label-lg text-label-lg">ড্রাইভ তৈরি করুন</button>
            </div>
        </form>
    </details>

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-space-md">
        @foreach($campaigns as $campaign)
            <div class="rounded-xl bg-surface-container-lowest p-space-lg shadow-sm flex flex-col">
                <div class="flex items-start justify-between gap-space-sm mb-2">
                    <div class="flex items-center gap-space-sm min-w-0">
                        <span class="w-10 h-10 rounded-xl bg-surface-container-low text-primary flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[20px]">{{ $campaign->icon ?: 'volunteer_activism' }}</span>
                        </span>
                        <div class="min-w-0">
                            <p class="font-title-sm text-title-sm text-on-surface truncate">{{ $campaign->title }}</p>
                            <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant truncate">{{ $campaign->eyebrow }}</p>
                        </div>
                    </div>
                    @if($campaign->is_featured)
                        <span class="px-2 py-0.5 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm shrink-0">Featured</span>
                    @endif
                </div>

                <p class="font-body-sm text-body-sm text-on-surface-variant mb-space-md line-clamp-2">{{ $campaign->summary }}</p>

                <div class="mt-auto">
                    <div class="flex items-center justify-between font-label-sm text-label-sm text-on-surface-variant mb-1">
                        <span>{{ number_format($campaign->raised_count) }} pledged</span>
                        <span>{{ $campaign->progressPercent() }}%</span>
                    </div>
                    <div class="h-2 rounded-full bg-surface-container overflow-hidden mb-space-md">
                        <div class="h-full rounded-full bg-primary" style="width: {{ $campaign->progressPercent() }}%"></div>
                    </div>

                    <div class="flex items-center gap-1.5">
                        <form method="POST" action="{{ route('admin.campaigns.toggle', $campaign) }}" class="flex-1">
                            @csrf
                            <button class="w-full py-1.5 rounded-lg font-label-sm text-label-sm transition-colors
                                {{ $campaign->is_active
                                    ? 'bg-surface-container text-on-surface-variant hover:bg-surface-container-high'
                                    : 'bg-primary text-on-primary hover:bg-primary-container' }}">
                                {{ $campaign->is_active ? 'Unpublish' : 'Publish' }}
                            </button>
                        </form>
                        <form method="POST" action="{{ route('admin.campaigns.feature', $campaign) }}">
                            @csrf
                            <button class="px-2.5 py-1.5 rounded-lg bg-surface-container text-on-surface-variant font-label-sm text-label-sm hover:bg-surface-container-high transition-colors"
                                    title="{{ $campaign->is_featured ? 'Unpin' : 'Pin to hero' }}">
                                <span class="material-symbols-outlined text-[16px] align-middle">{{ $campaign->is_featured ? 'star' : 'star_border' }}</span>
                            </button>
                        </form>
                        <a href="{{ route('campaigns.show', $campaign->slug) }}"
                           class="px-2.5 py-1.5 rounded-lg bg-surface-container text-on-surface-variant hover:bg-surface-container-high transition-colors" title="View public page">
                            <span class="material-symbols-outlined text-[16px] align-middle">open_in_new</span>
                        </a>
                    </div>

                    {{-- Edit: goal, pledged, wording. Deletion is guarded by a confirm because a
                         drive with a public page should not vanish on a stray tap. --}}
                    <details class="mt-2">
                        <summary class="font-label-sm text-label-sm text-primary cursor-pointer">সংখ্যা বা লেখা বদলান</summary>
                        <form method="POST" action="{{ route('admin.campaigns.update', $campaign) }}" class="mt-2 flex flex-col gap-1.5">
                            @csrf @method('PUT')
                            <input name="title" value="{{ $campaign->title }}" required maxlength="160"
                                   class="h-9 px-2 rounded-lg bg-surface-container-low font-body-sm text-body-sm">
                            <input name="eyebrow" value="{{ $campaign->eyebrow }}" maxlength="80" placeholder="Eyebrow"
                                   class="h-9 px-2 rounded-lg bg-surface-container-low font-body-sm text-body-sm">
                            <input name="eyebrow_bn" value="{{ $campaign->eyebrow_bn }}" maxlength="80" placeholder="বাংলা পরিচয়"
                                   class="h-9 px-2 rounded-lg bg-surface-container-low font-body-sm text-body-sm">
                            <textarea name="summary" rows="2" maxlength="600"
                                      class="px-2 py-1 rounded-lg bg-surface-container-low font-body-sm text-body-sm">{{ $campaign->summary }}</textarea>
                            <input name="icon" value="{{ $campaign->icon }}" maxlength="40" placeholder="icon"
                                   class="h-9 px-2 rounded-lg bg-surface-container-low font-body-sm text-body-sm">
                            <div class="flex gap-1.5">
                                <label class="flex-1 font-label-sm text-label-sm text-on-surface-variant">লক্ষ্য
                                    <input name="goal_count" type="number" min="1" value="{{ $campaign->goal_count }}"
                                           class="mt-0.5 w-full h-9 px-2 rounded-lg bg-surface-container-low font-body-sm text-body-sm">
                                </label>
                                <label class="flex-1 font-label-sm text-label-sm text-on-surface-variant">জমা
                                    <input name="raised_count" type="number" min="0" value="{{ $campaign->raised_count }}"
                                           class="mt-0.5 w-full h-9 px-2 rounded-lg bg-surface-container-low font-body-sm text-body-sm">
                                </label>
                            </div>
                            <button type="submit" class="h-9 rounded-lg bg-primary text-on-primary font-label-sm text-label-sm">সেভ</button>
                        </form>
                        <form method="POST" action="{{ route('admin.campaigns.destroy', $campaign) }}" class="mt-1.5"
                              onsubmit="return confirm('{{ $campaign->title }} — এই ড্রাইভটি মুছে ফেলবেন? উপহারগুলো থাকবে।');">
                            @csrf @method('DELETE')
                            <button type="submit" class="w-full h-9 rounded-lg bg-error-container text-on-error-container font-label-sm text-label-sm">ড্রাইভ মুছুন</button>
                        </form>
                    </details>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-space-lg">{{ $campaigns->links() }}</div>
</div>
@endsection
