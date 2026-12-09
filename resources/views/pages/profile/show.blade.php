@extends('layouts.app')

@section('title', 'আমার প্রোফাইল · My profile · Hiba')

{{--
    ধাপ L — the member's own profile, rebuilt.

    Before: one narrow 480px column with a badge wall, a hard-coded 25/25 progress bar, a
    dignity score nothing updated, and a tab strip whose third tab was called "Alerts" but
    actually held handovers. The user asked for a clean redesign, tabs on one page, and
    permission to drop what is not needed.

    Now: identity + four numbers that come straight from the ledger, then five panes —
    আমার উপহার · হস্তান্তর · দোয়া · ব্যাজ · সেটিংস. Every tab is a real link (?tab=), so a
    bookmark, a back button and a shared URL all work; a tiny script switches panes without
    a reload and keeps the URL honest.
--}}

@section('content')
@php
    use App\Support\Bengali;

    $tab = in_array($tab ?? 'gifts', ['gifts', 'handovers', 'duas', 'badges', 'settings'], true) ? $tab : 'gifts';

    $hint = 'font-bilingual-hint text-[11px] text-on-surface-variant';
    $card = 'rounded-2xl bg-surface-container-lowest shadow-sm';
    $kg = fn ($v) => Bengali::digits(rtrim(rtrim(number_format((float) $v, 1, '.', ''), '0'), '.'));
    $bn = fn ($v) => Bengali::digits($v);

    $tabs = [
        ['gifts', 'inventory_2', 'আমার উপহার', $counts['gifts']],
        ['handovers', 'handshake', 'হস্তান্তর', $stats['live'] ?: null],
        ['duas', 'volunteer_activism', 'দোয়া', $duas->count() ?: null],
        ['badges', 'workspace_premium', 'ব্যাজ', collect($honors)->where('unlocked', true)->count() ?: null],
        ['settings', 'settings', 'সেটিংস', null],
    ];

    // status labels in Bangla, one place, so the panes cannot drift apart
    $statusBn = [
        'available' => 'প্রকাশিত', 'claimed' => 'দাবি হয়েছে', 'completed' => 'সম্পন্ন',
        'cancelled' => 'বাতিল', 'draft' => 'খসড়া',
        'scheduled' => 'নির্ধারিত', 'in_progress' => 'চলছে', 'verified' => 'যাচাই সম্পন্ন',
        'expired' => 'মেয়াদ শেষ',
    ];
@endphp

<div class="mx-auto w-full max-w-[1180px] px-gutter-mobile lg:px-margin py-space-lg flex flex-col gap-space-md">

    {{-- ═══════════════════════════ identity ═══════════════════════════ --}}
    <section class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-primary-fixed/60 via-surface-container-lowest to-secondary-fixed/40 shadow-sm p-space-md lg:p-space-lg">
        <div class="absolute -top-16 -right-10 w-52 h-52 rounded-full bg-primary-fixed/40 blur-3xl pointer-events-none"></div>

        <div class="relative flex flex-col lg:flex-row lg:items-center gap-space-md">
            <div class="flex items-start gap-space-md min-w-0 flex-1">
                <div class="relative shrink-0">
                    <div class="w-16 h-16 lg:w-20 lg:h-20 rounded-full bg-primary text-on-primary flex items-center justify-center font-headline-sm text-headline-sm font-bold">
                        {{ $member->avatarGlyph() }}
                    </div>
                    @if($member->email_verified_at)
                        <span class="absolute -bottom-1 -right-1 w-6 h-6 rounded-full bg-primary text-on-primary flex items-center justify-center ring-2 ring-surface-container-lowest">
                            <span class="material-symbols-outlined text-[15px]">verified</span>
                        </span>
                    @endif
                </div>

                <div class="min-w-0">
                    <h1 class="font-headline-sm text-headline-sm lg:text-headline-md text-on-surface font-bold truncate">
                        {{ $member->name }}
                    </h1>
                    <p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5 flex items-center gap-x-2 gap-y-0.5 flex-wrap">
                        <span class="inline-flex items-center gap-1">
                            <span class="material-symbols-outlined text-[14px] text-primary">location_on</span>
                            {{ $member->area ?? 'ঢাকা' }}{{ $ward ? ' · '.$ward->name_en : '' }}
                        </span>
                        <span class="w-1 h-1 rounded-full bg-outline-variant"></span>
                        <span>{{ $member->created_at->translatedFormat('M Y') }} থেকে সদস্য</span>
                        <span class="w-1 h-1 rounded-full bg-outline-variant"></span>
                        <span class="inline-flex items-center gap-1">
                            <span class="material-symbols-outlined text-[14px] text-primary">workspace_premium</span>
                            {{ $member->civic_tier ?? 'Silver' }}
                        </span>
                    </p>
                    <p class="{{ $hint }} mt-1">{!! $member->trustLine() !!}</p>

                    {{-- Your own address, on your own profile — it was nowhere on the site.
                         Shown only to the owner (this page is `auth` + self), never on the public
                         neighbour page, and it is a plain read-only line: changing it belongs with
                         the password, not here, and is not something this screen pretends to do. --}}
                    <p class="font-body-sm text-body-sm text-on-surface-variant mt-1.5 flex items-center gap-1.5 flex-wrap" data-profile-email>
                        <span class="material-symbols-outlined text-[15px] text-primary">alternate_email</span>
                        <span class="sr-only">আপনার ইমেইল:</span>
                        <span class="font-mono text-[12.5px] text-on-surface break-all">{{ $member->email }}</span>
                        @if($member->email_verified_at)
                            <span class="inline-flex items-center gap-0.5 px-1.5 py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed font-label-sm text-[10px]">
                                <span class="material-symbols-outlined text-[12px]">verified</span> যাচাইকৃত
                            </span>
                        @else
                            <span class="inline-flex items-center gap-0.5 px-1.5 py-0.5 rounded-full bg-surface-container-high text-on-surface-variant font-label-sm text-[10px]">
                                <span class="material-symbols-outlined text-[12px]">pending</span> যাচাই হয়নি
                            </span>
                        @endif
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('neighbours.show', $member) }}"
                   class="inline-flex items-center gap-1.5 h-10 px-3 rounded-lg bg-surface-container text-on-surface font-label-md text-label-md">
                    <span class="material-symbols-outlined text-[18px]">visibility</span>
                    পাবলিক পেজ
                </a>
                <a href="{{ route('listings.create') }}"
                   class="inline-flex items-center gap-1.5 h-10 px-3 rounded-lg bg-primary text-on-primary font-label-md text-label-md">
                    <span class="material-symbols-outlined text-[18px]">add_circle</span>
                    উপহার দিন
                </a>
            </div>
        </div>

        {{-- four numbers, all from the ledger --}}
        <div class="relative grid grid-cols-2 lg:grid-cols-4 gap-2 mt-space-md">
            @foreach([
                ['inventory_2', $bn($stats['gifts']).'টি', 'প্রকাশিত উপহার', null],
                ['handshake', $bn($stats['handedOver']).'টি', 'সম্পন্ন হস্তান্তর', $stats['live'] ? $bn($stats['live']).'টি চলছে' : null],
                ['volunteer_activism', $bn($stats['duas']).'টি', 'পাওয়া কৃতজ্ঞতা', null],
                ['eco', $kg($stats['waste']).' kg', 'বাঁচানো জিনিস', $handedOverKg > 0 ? $kg($handedOverKg).' kg হাতবদল' : null],
            ] as [$icon, $value, $name, $note])
                <div class="rounded-xl bg-surface-container-lowest/80 backdrop-blur px-3 py-2.5 flex flex-col gap-0.5">
                    <div class="flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-primary text-[18px] shrink-0">{{ $icon }}</span>
                        <span class="font-title-sm text-title-sm font-bold text-on-surface whitespace-nowrap">{{ $value }}</span>
                    </div>
                    <p class="font-label-sm text-label-sm text-on-surface leading-tight">{{ $name }}</p>
                    @if($note)<p class="{{ $hint }}">{{ $note }}</p>@endif
                </div>
            @endforeach
        </div>
    </section>

    {{-- ═══════════════════════════ tabs ═══════════════════════════ --}}
    <nav class="flex items-center gap-1 p-1 rounded-xl bg-surface-container overflow-x-auto no-scrollbar" role="tablist" aria-label="প্রোফাইল">
        @foreach($tabs as [$key, $icon, $label, $badge])
            <a href="{{ route('profile.show', ['tab' => $key]) }}" data-tab-target="{{ $key }}" role="tab"
               aria-controls="pane-{{ $key }}" aria-selected="{{ $tab === $key ? 'true' : 'false' }}"
               class="flex-1 min-w-[92px] inline-flex items-center justify-center gap-1.5 px-2.5 py-2 rounded-lg font-label-md text-label-md whitespace-nowrap transition-colors
                      {{ $tab === $key ? 'bg-surface-container-lowest text-primary font-semibold shadow-sm' : 'text-on-surface-variant hover:text-on-surface' }}">
                <span class="material-symbols-outlined text-[18px]">{{ $icon }}</span>
                {{ $label }}
                @if($badge)
                    <span class="min-w-[18px] h-[18px] px-1 rounded-full bg-primary-fixed text-on-primary-fixed font-label-sm text-[10px] flex items-center justify-center">{{ $badge }}</span>
                @endif
            </a>
        @endforeach
    </nav>

    {{-- ═══════════════════════════ পane: আমার উপহার ═══════════════════════════ --}}
    <section id="pane-gifts" role="tabpanel" aria-labelledby="tab-gifts" class="{{ $tab === 'gifts' ? '' : 'hidden' }} grid grid-cols-1 lg:grid-cols-3 gap-space-md items-start">
        <div class="lg:col-span-2 flex flex-col gap-space-sm">
            <div class="flex items-center justify-between gap-2">
                <h2 class="font-title-sm text-title-sm text-on-surface font-bold">আমার উপহার</h2>
                <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1 font-label-md text-label-md text-primary">
                    সব দেখুন<span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                </a>
            </div>

            @forelse($listings as $gift)
                <article class="{{ $card }} p-3 flex gap-3">
                    <a href="{{ route('listings.show', $gift) }}" class="w-20 h-20 rounded-xl overflow-hidden bg-surface-container shrink-0">
                        <img class="w-full h-full object-cover" alt="{{ $gift->title }}" src="{{ $gift->primaryPhoto() }}"/>
                    </a>
                    <div class="flex-1 min-w-0 flex flex-col gap-1">
                        <div class="flex items-center gap-1.5 flex-wrap">
                            <span class="px-2 py-0.5 rounded-full font-label-sm text-[10px] font-semibold
                                {{ $gift->claim_status === 'available' ? 'bg-primary-fixed text-on-primary-fixed' : 'bg-secondary-fixed text-on-secondary-fixed-variant' }}">
                                {{ $statusBn[$gift->claim_status] ?? $gift->claim_status }}
                            </span>
                            <span class="{{ $hint }}">{{ $gift->published_at ? $gift->published_at->diffForHumans() : 'প্রকাশিত হয়নি' }}</span>
                        </div>
                        <a href="{{ route('listings.show', $gift) }}" class="font-label-lg text-label-lg text-on-surface font-semibold truncate hover:text-primary">{{ $gift->title }}</a>
                        <p class="{{ $hint }}">{{ $gift->categoryLabel() }} · {{ $gift->area }}{{ $gift->item_weight_kg ? ' · '.$kg($gift->item_weight_kg).' kg' : '' }}</p>
                        <div class="flex items-center gap-2 mt-1">
                            <a href="{{ route('listings.show', $gift) }}" class="inline-flex items-center gap-1 h-8 px-2.5 rounded-lg bg-surface-container font-label-sm text-label-sm text-on-surface">
                                <span class="material-symbols-outlined text-[15px]">visibility</span> দেখুন
                            </a>
                            <a href="{{ route('listings.edit', $gift) }}" class="inline-flex items-center gap-1 h-8 px-2.5 rounded-lg bg-surface-container font-label-sm text-label-sm text-on-surface">
                                <span class="material-symbols-outlined text-[15px]">edit</span> সম্পাদনা
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="{{ $card }} p-space-lg text-center flex flex-col items-center gap-2">
                    <span class="material-symbols-outlined text-outline text-[32px]">inventory_2</span>
                    <p class="font-body-md text-body-md text-on-surface">এখনো কোনো উপহার দেননি।</p>
                    <p class="{{ $hint }} max-w-[42ch]">একটি ছবি, একটা বাক্য — ব্যস। প্রথম উপহারটি দিতে এক মিনিটও লাগে না।</p>
                    <a href="{{ route('listings.create') }}" class="mt-1 inline-flex items-center gap-1.5 h-10 px-3 rounded-lg bg-primary text-on-primary font-label-md text-label-md">
                        <span class="material-symbols-outlined text-[18px]">add_circle</span> প্রথম উপহার দিন
                    </a>
                </div>
            @endforelse
        </div>

        <aside class="flex flex-col gap-space-sm">
            <div class="{{ $card }} p-space-md flex flex-col gap-2">
                <p class="font-label-lg text-label-lg text-on-surface font-semibold">দ্রুত কাজ</p>
                @foreach([
                    ['add_circle', 'নতুন উপহার', route('listings.create')],
                    ['handshake', 'হস্তান্তর ডেস্ক', route('requests.index')],
                    ['bookmark', 'সংরক্ষিত উপহার', route('saved.index')],
                    ['chat_bubble', 'বার্তা', route('messages.index')],
                ] as [$icon, $label, $href])
                    <a href="{{ $href }}" class="flex items-center gap-2 py-1.5 border-b border-outline-variant/40 last:border-0 text-on-surface-variant hover:text-primary">
                        <span class="material-symbols-outlined text-[18px]">{{ $icon }}</span>
                        <span class="font-label-md text-label-md">{{ $label }}</span>
                        <span class="material-symbols-outlined text-[16px] ml-auto">arrow_forward</span>
                    </a>
                @endforeach
            </div>

            @if($saved->isNotEmpty())
                <div class="{{ $card }} p-space-md flex flex-col gap-2">
                    <p class="font-label-lg text-label-lg text-on-surface font-semibold">সংরক্ষিত</p>
                    @foreach($saved as $save)
                        <a href="{{ route('listings.show', $save->listing) }}" class="flex items-center gap-2.5 group">
                            <img class="w-9 h-9 rounded-lg object-cover bg-surface-container" alt="" src="{{ $save->listing->primaryPhoto() }}"/>
                            <span class="font-label-sm text-label-sm text-on-surface truncate group-hover:text-primary">{{ $save->listing->title }}</span>
                        </a>
                    @endforeach
                </div>
            @endif
        </aside>
    </section>

    {{-- ═══════════════════════════ pane: হস্তান্তর ═══════════════════════════ --}}
    <section id="pane-handovers" role="tabpanel" class="{{ $tab === 'handovers' ? '' : 'hidden' }} flex flex-col gap-space-sm">
        <div class="flex items-center justify-between gap-2">
            <h2 class="font-title-sm text-title-sm text-on-surface font-bold">আমার হস্তান্তর</h2>
            <a href="{{ route('requests.index') }}" class="inline-flex items-center gap-1 font-label-md text-label-md text-primary">
                পুরো ডেস্ক<span class="material-symbols-outlined text-[16px]">arrow_forward</span>
            </a>
        </div>

        @forelse($handovers as $handover)
            @php $item = $handover->listing; @endphp
            <a href="{{ $handover->status === 'verified' ? route('handovers.success', $handover) : route('handovers.journey', $handover) }}"
               class="{{ $card }} p-3 flex items-center gap-3 hover:shadow-md transition-shadow">
                <img class="w-14 h-14 rounded-xl object-cover bg-surface-container shrink-0" alt="" src="{{ $item?->primaryPhoto() }}"/>
                <div class="min-w-0 flex-1">
                    <p class="font-label-lg text-label-lg text-on-surface font-semibold truncate">{{ $item?->title ?? 'উপহারটি আর নেই' }}</p>
                    <p class="{{ $hint }} truncate">
                        {{ $handover->scheduled_at?->format('d M, H:i') ?? 'সময় নির্ধারিত হয়নি' }}
                        @if($handover->scheduled_at && $handover->verified_at)
                            · {{ max(1, (int) $handover->scheduled_at->diffInMinutes($handover->verified_at)) }} মিনিট
                        @endif
                    </p>
                </div>
                <span class="shrink-0 px-2 py-0.5 rounded-full font-label-sm text-[10px] font-semibold
                    {{ $handover->status === 'verified' ? 'bg-primary-fixed text-on-primary-fixed' : 'bg-secondary-fixed text-on-secondary-fixed-variant' }}">
                    {{ $statusBn[$handover->status] ?? $handover->status }}
                </span>
            </a>
        @empty
            <div class="{{ $card }} p-space-lg text-center flex flex-col items-center gap-2">
                <span class="material-symbols-outlined text-outline text-[32px]">handshake</span>
                <p class="font-body-md text-body-md text-on-surface">এখনো কোনো হস্তান্তর নেই।</p>
                <a href="{{ route('listings.index') }}" class="mt-1 inline-flex items-center gap-1.5 h-10 px-3 rounded-lg bg-surface-container font-label-md text-label-md text-on-surface">
                    উপহার ব্রাউজ করুন
                </a>
            </div>
        @endforelse
    </section>

    {{-- ═══════════════════════════ pane: দোয়া ═══════════════════════════ --}}
    <section id="pane-duas" role="tabpanel" class="{{ $tab === 'duas' ? '' : 'hidden' }} grid grid-cols-1 lg:grid-cols-2 gap-space-sm">
        @forelse($duas as $dua)
            <article class="{{ $card }} p-space-md flex flex-col gap-2">
                <div class="flex items-center gap-2">
                    <span class="w-8 h-8 rounded-full bg-primary-container/25 text-primary flex items-center justify-center font-label-sm text-label-sm shrink-0">
                        {{ $dua->author?->avatarGlyph() ?? 'হ' }}
                    </span>
                    <div class="min-w-0 flex-1">
                        <p class="font-label-lg text-label-lg text-on-surface truncate">
                            @if($dua->author)
                                <a href="{{ route('neighbours.show', $dua->author) }}" class="hover:text-primary">{{ $dua->author->name }}</a>
                            @else
                                নাম প্রকাশ করেননি
                            @endif
                        </p>
                        <p class="{{ $hint }}">{{ $dua->created_at->diffForHumans() }}{{ $dua->is_public ? '' : ' · ব্যক্তিগত' }}</p>
                    </div>
                    <span class="material-symbols-outlined text-secondary text-[18px] shrink-0">favorite</span>
                </div>
                <p class="font-body-sm text-body-sm text-on-surface">{{ $dua->note_text }}</p>
                @if($dua->handover?->listing)
                    <a href="{{ route('listings.show', $dua->handover->listing) }}" class="{{ $hint }} inline-flex items-center gap-1 hover:text-primary">
                        <span class="material-symbols-outlined text-[13px]">inventory_2</span>
                        {{ $dua->handover->listing->title }}
                    </a>
                @endif
            </article>
        @empty
            <div class="{{ $card }} p-space-lg text-center flex flex-col items-center gap-2 lg:col-span-2">
                <span class="material-symbols-outlined text-outline text-[32px]">volunteer_activism</span>
                <p class="font-body-md text-body-md text-on-surface">এখনো কোনো কৃতজ্ঞতা আসেনি।</p>
                <p class="{{ $hint }} max-w-[42ch]">উপহার হাতবদল হলে গ্রহীতা এখানে ধন্যবাদ লিখতে পারেন।</p>
            </div>
        @endforelse
    </section>

    {{-- ═══════════════════════════ pane: ব্যাজ ═══════════════════════════ --}}
    <section id="pane-badges" role="tabpanel" class="{{ $tab === 'badges' ? '' : 'hidden' }} flex flex-col gap-space-sm">
        <div class="flex items-center justify-between gap-2">
            <h2 class="font-title-sm text-title-sm text-on-surface font-bold">সম্মাননা ও ব্যাজ</h2>
            <a href="{{ route('honors.show') }}" class="inline-flex items-center gap-1 font-label-md text-label-md text-primary">
                সনদ দেখুন<span class="material-symbols-outlined text-[16px]">arrow_forward</span>
            </a>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-space-sm">
            @foreach($honors as $honor)
                <div class="{{ $card }} p-3 flex flex-col gap-1.5 {{ $honor['unlocked'] ? '' : 'opacity-70' }}">
                    <span class="w-9 h-9 rounded-full flex items-center justify-center {{ $honor['tone'] }}">
                        <span class="material-symbols-outlined text-[19px]">{{ $honor['icon'] }}</span>
                    </span>
                    <p class="font-label-lg text-label-lg text-on-surface font-semibold leading-tight">{{ $honor['bn'] }}</p>
                    <p class="{{ $hint }}">{{ $honor['name'] }} · {{ $honor['requirement'] }}</p>
                    <div class="w-full h-1.5 rounded-full bg-surface-container overflow-hidden mt-0.5">
                        <div class="h-full rounded-full {{ $honor['unlocked'] ? 'bg-primary' : 'bg-primary-container' }}" style="width: {{ $honor['progress'] }}%"></div>
                    </div>
                    <p class="{{ $hint }}">{{ $honor['unlocked'] ? 'অর্জিত হয়েছে' : $honor['progress'].'% সম্পন্ন' }}</p>
                </div>
            @endforeach
        </div>

        @if($nextHonor)
            <div class="{{ $card }} p-space-md">
                <p class="font-label-lg text-label-lg text-on-surface font-semibold">পরবর্তী মাইলফলক</p>
                <p class="{{ $hint }} mt-0.5">
                    {{ $nextHonor['name'] }}-এর জন্য আর {{ $bn($nextHonor['remaining']) }}টি উপহার —
                    এখন {{ $bn($nextHonor['current']) }} / {{ $bn($nextHonor['target']) }}
                </p>
                <div class="w-full h-2 rounded-full bg-surface-container overflow-hidden mt-2">
                    <div class="h-full bg-primary rounded-full" style="width: {{ $nextHonor['percent'] }}%"></div>
                </div>
            </div>
        @endif
    </section>

    {{-- ═══════════════════════════ pane: সেটিংস ═══════════════════════════ --}}
    <section id="pane-settings" role="tabpanel" class="{{ $tab === 'settings' ? '' : 'hidden' }} grid grid-cols-1 lg:grid-cols-2 gap-space-sm">
        @foreach([
            ['manage_accounts', 'প্রোফাইল ও গোপনীয়তা', 'নাম, এলাকা, ছদ্মনাম আর ফোন কে দেখবে তা ঠিক করুন।', route('profile.account'), 'খুলুন'],
            ['translate', 'ভাষা', 'ইন্টারফেসের ভাষা বদলান — বর্তমানে '.((session('locale', \App\Models\AdminSetting::get('locale.default', 'en')) === 'bn') ? 'বাংলা' : 'English').'।', route('locale.switch', session('locale', \App\Models\AdminSetting::get('locale.default', 'en')) === 'bn' ? 'en' : 'bn'), 'বদলান'],
            ['notifications', 'বিজ্ঞপ্তি', 'নতুন বার্তা, দাবি ও হস্তান্তরের খবর।', route('notifications.index'), 'দেখুন'],
            ['lock', 'পাসওয়ার্ড', 'নিজের পাসওয়ার্ড বদলান।', route('profile.account').'#security', 'বদলান'],
        ] as [$icon, $title, $note, $href, $cta])
            <a href="{{ $href }}" class="{{ $card }} p-space-md flex items-start gap-3 hover:shadow-md transition-shadow">
                <span class="w-9 h-9 rounded-full bg-primary-fixed/60 text-primary flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[19px]">{{ $icon }}</span>
                </span>
                <span class="min-w-0 flex-1">
                    <span class="font-label-lg text-label-lg text-on-surface font-semibold block">{{ $title }}</span>
                    <span class="{{ $hint }} block mt-0.5">{{ $note }}</span>
                </span>
                <span class="shrink-0 font-label-sm text-label-sm text-primary">{{ $cta }} →</span>
            </a>
        @endforeach

        <div class="{{ $card }} p-space-md lg:col-span-2 flex items-center justify-between gap-2">
            <div>
                <p class="font-label-lg text-label-lg text-on-surface font-semibold">নিজের জানালা</p>
                <p class="{{ $hint }}">প্রতিবেশীরা আপনাকে যেভাবে দেখেন — ঠিক সেভাবেই।</p>
            </div>
            <a href="{{ route('neighbours.show', $member) }}" class="inline-flex items-center gap-1.5 h-10 px-3 rounded-lg bg-surface-container font-label-md text-label-md text-on-surface">
                <span class="material-symbols-outlined text-[18px]">visibility</span> পাবলিক পেজ
            </a>
        </div>
    </section>
</div>

@push('scripts')
<script>
(function () {
    // Tabs switch without a reload; the URL is kept honest so back/forward and sharing work.
    const tabs = document.querySelectorAll('[data-tab-target]');
    const panes = document.querySelectorAll('[role="tabpanel"]');

    function activate(key, { push = true } = {}) {
        tabs.forEach((tab) => {
            const on = tab.dataset.tabTarget === key;
            tab.setAttribute('aria-selected', on ? 'true' : 'false');
            tab.classList.toggle('bg-surface-container-lowest', on);
            tab.classList.toggle('text-primary', on);
            tab.classList.toggle('font-semibold', on);
            tab.classList.toggle('shadow-sm', on);
            tab.classList.toggle('text-on-surface-variant', !on);
        });
        panes.forEach((pane) => pane.classList.toggle('hidden', pane.id !== 'pane-' + key));
        if (push) history.replaceState({}, '', '{{ route('profile.show') }}?tab=' + key);
    }

    tabs.forEach((tab) => {
        tab.addEventListener('click', (event) => {
            if (event.metaKey || event.ctrlKey || event.shiftKey) return;   // let new-tab work
            event.preventDefault();
            activate(tab.dataset.tabTarget);
        });
    });

    // Arrow keys move between tabs, as a tablist should.
    document.querySelector('[role="tablist"]')?.addEventListener('keydown', (event) => {
        if (!['ArrowRight', 'ArrowLeft'].includes(event.key)) return;
        const list = Array.from(tabs);
        const at = list.indexOf(document.activeElement);
        if (at < 0) return;
        event.preventDefault();
        const next = list[(at + (event.key === 'ArrowRight' ? 1 : list.length - 1)) % list.length];
        next.focus();
        activate(next.dataset.tabTarget);
    });

    // On a phone the strip is wider than the screen; bring the active tab into view without
    // scrolling the page itself (scrollIntoView would move the whole document).
    const strip = document.querySelector('[role="tablist"]');
    const activeTab = strip?.querySelector('[aria-selected="true"]');
    if (strip && activeTab) {
        strip.scrollLeft = Math.max(0, activeTab.offsetLeft - (strip.clientWidth - activeTab.clientWidth) / 2);
    }

    // An old deep link (#duas, #alerts) still lands in the right pane.
    const fromHash = { gifts: 'gifts', duas: 'duas', alerts: 'handovers', handovers: 'handovers', badges: 'badges', settings: 'settings' }[location.hash.replace('#', '')];
    if (fromHash) activate(fromHash);
}());
</script>
@endpush
@endsection
