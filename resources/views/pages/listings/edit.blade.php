{{--
    উপহার পরিচালনা ও সম্পাদনা — edit_manage_gift_listing_listings_id_edit_hiba.

    Header (listing id + live claim count + pause / mark-given actions) →
    Section 01 core item overview → Section 02 pickup coordinates + visibility →
    the neighbour claims panel. All fields post to the same controller action;
    the claim actions reuse the handover desk endpoints (approve / decline).
--}}
@extends('layouts.app')

@section('title', 'উপহার পরিচালনা ও সম্পাদনা · ' . $listing->title . ' · Hiba')

@section('content')
@php
    $block = 'rounded-2xl bg-surface-container-lowest shadow-sm p-space-md lg:p-space-lg flex flex-col gap-space-sm';
    $label = 'font-label-md text-label-md text-on-surface font-semibold';
    $field = 'w-full h-11 px-3.5 rounded-lg bg-surface-container-low text-on-surface text-body-md focus:outline-none focus:ring-2 focus:ring-primary/25 placeholder:text-outline';
    $hint = 'font-bilingual-hint text-[11px] text-on-surface-variant';
    $pending = $claims->where('status', 'pending')->count();
    $paused = $listing->claim_status === 'paused';
@endphp

<div class="flex flex-col w-full">
    <div class="max-w-[1080px] w-full mx-auto px-gutter-mobile lg:px-margin py-space-xl flex flex-col gap-space-md">

        {{-- Breadcrumb --}}
        <nav class="flex items-center gap-space-xs text-on-surface-variant font-label-md text-label-md flex-wrap min-w-0">
            <a href="{{ route('dashboard') }}" class="hover:text-primary flex items-center gap-1 shrink-0">
                <span class="material-symbols-outlined text-[16px]">grid_view</span> ড্যাশবোর্ড
            </a>
            <span class="material-symbols-outlined text-[14px] shrink-0">chevron_right</span>
            <a href="{{ route('dashboard') }}" class="hover:text-primary truncate">আমার উপহারসমূহ</a>
            <span class="material-symbols-outlined text-[14px] shrink-0">chevron_right</span>
            <span class="text-primary font-semibold font-mono shrink-0">#HB-{{ str_pad((string) $listing->id, 4, '0', STR_PAD_LEFT) }}</span>
        </nav>

        {{-- Header --}}
        <section class="relative overflow-hidden rounded-2xl bg-surface-container-lowest shadow-sm p-space-md lg:p-space-lg">
            <div class="absolute -right-16 -top-16 w-56 h-56 rounded-full bg-primary-fixed/30 blur-3xl pointer-events-none"></div>
            <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-space-md">
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                        @php
                            $stateLabel = match ($listing->claim_status) {
                                'available' => 'সক্রিয়',
                                'requested' => 'অনুরোধ এসেছে',
                                'scheduled' => 'হস্তান্তর নির্ধারিত',
                                'paused' => 'সাময়িক স্থগিত',
                                'expired' => 'সময় শেষ (লুকানো)',
                                'hidden' => 'তালিকা থেকে সরানো',
                                'completed' => 'সম্পন্ন',
                                default => ucfirst($listing->claim_status),
                            };
                            $live = in_array($listing->claim_status, ['available', 'requested'], true);
                        @endphp
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full font-label-sm text-label-sm font-semibold {{ $live ? 'bg-primary-fixed text-on-primary-fixed' : 'bg-secondary-fixed text-on-secondary-fixed' }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ $live ? 'bg-primary' : 'bg-secondary' }}"></span>
                            {{ $stateLabel }}
                        </span>
                        <span class="font-label-sm text-label-sm text-on-surface-variant">{{ $pending }}টি অনুরোধ অপেক্ষমাণ ({{ $pending }} Claims Pending)</span>
                    </div>
                    <h1 class="font-headline-md text-headline-md text-on-surface font-bold tracking-tight mt-1">উপহার পরিচালনা ও সম্পাদনা</h1>
                    <p class="{{ $hint }} mt-0.5">Edit listing details, refine pickup coordinates, and review neighbor requests respectfully.</p>
                </div>
                <div class="flex flex-wrap gap-2 shrink-0">
                    <form method="POST" action="{{ route('listings.toggle', $listing) }}">
                        @csrf
                        <input type="hidden" name="pause" value="{{ $paused ? 0 : 1 }}"/>
                        <button type="submit" class="inline-flex items-center gap-1.5 px-space-sm py-2 rounded-lg bg-surface-container text-on-surface font-label-md text-label-md">
                            <span class="material-symbols-outlined text-[16px]">{{ $paused ? 'play_circle' : 'pause_circle' }}</span>
                            {{ $paused ? 'পুনরায় প্রকাশ' : 'সাময়িক স্থগিত (Pause)' }}
                        </button>
                    </form>
                    <form method="POST" action="{{ route('listings.mark-given', $listing) }}">
                        @csrf
                        <button type="submit" class="inline-flex items-center gap-1.5 px-space-sm py-2 rounded-lg bg-primary text-on-primary font-label-md text-label-md">
                            <span class="material-symbols-outlined text-[16px]">task_alt</span> অফলাইনে হস্তান্তরিত (Mark Given)
                        </button>
                    </form>
                    <a href="{{ route('listings.show', $listing) }}" class="inline-flex items-center gap-1.5 px-space-sm py-2 rounded-lg text-on-surface-variant font-label-md text-label-md hover:bg-surface-container">
                        <span class="material-symbols-outlined text-[16px]">open_in_new</span> পাবলিক পেজ
                    </a>
                </div>

                {{-- ধাপ C: the giver owns the public window of their own gift. --}}
                <div class="mt-space-sm rounded-xl bg-surface-container-low p-space-sm flex flex-wrap items-center gap-space-sm">
                    <span class="material-symbols-outlined text-[18px] {{ $live ? 'text-primary' : 'text-secondary' }}">visibility</span>
                    <div class="min-w-0 flex-1">
                        <p class="font-label-md text-label-md text-on-surface">{{ \App\Support\Handovers::windowSentence($listing) }}</p>
                        <p class="font-bilingual-hint text-[11px] text-on-surface-variant">
                            না নিলে তালিকা থেকে নিজে থেকেই সরে যাবে — তারিখ বাড়ালে আবার লাইভ হবে।
                        </p>
                    </div>

                    <form method="POST" action="{{ route('listings.extend', $listing) }}" class="flex items-center gap-1.5">
                        @csrf
                        <select name="days" class="h-9 px-2 rounded-lg bg-surface-container-lowest font-label-sm text-label-sm focus:outline-none focus:ring-2 focus:ring-primary/20">
                            @foreach([3, 7, 14, 30] as $d)
                                <option value="{{ $d }}" @selected($d === 7)>{{ $d }} দিন</option>
                            @endforeach
                        </select>
                        <button type="submit" class="inline-flex items-center gap-1 h-9 px-space-sm rounded-lg bg-primary text-on-primary font-label-sm text-label-sm">
                            <span class="material-symbols-outlined text-[16px]">event_repeat</span>
                            {{ in_array($listing->claim_status, ['expired', 'hidden'], true) ? 'আবার লাইভ করুন' : 'সময় বাড়ান' }}
                        </button>
                    </form>

                    @if($live)
                        <form method="POST" action="{{ route('listings.hide', $listing) }}">
                            @csrf
                            <button type="submit" class="inline-flex items-center gap-1 h-9 px-space-sm rounded-lg bg-surface-container font-label-sm text-label-sm text-on-surface-variant hover:bg-surface-container-high">
                                <span class="material-symbols-outlined text-[16px]">visibility_off</span> সরিয়ে নিন
                            </button>
                        </form>
                    @elseif(in_array($listing->claim_status, ['expired', 'hidden'], true))
                        <form method="POST" action="{{ route('listings.relist', $listing) }}">
                            @csrf
                            <button type="submit" class="inline-flex items-center gap-1 h-9 px-space-sm rounded-lg bg-surface-container font-label-sm text-label-sm text-on-surface-variant hover:bg-surface-container-high">
                                <span class="material-symbols-outlined text-[16px]">refresh</span> নতুন করে প্রকাশ
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </section>

        {{-- Section 01 --}}
        <form method="POST" action="{{ route('listings.update', $listing) }}" enctype="multipart/form-data" class="flex flex-col gap-space-md">
            @csrf

            {{-- v2 screens 20 + 49: real uploads, compressed before storage. --}}
            <section class="{{ $block }}">
                <div class="flex items-center gap-2">
                    <span class="px-2 py-0.5 rounded-full bg-primary/10 text-primary font-label-sm text-label-sm font-semibold">Photos</span>
                    <h2 class="font-title-sm text-title-sm text-on-surface font-bold flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[18px] text-primary">add_a_photo</span> ছবি যোগ করুন
                    </h2>
                </div>
                <p class="{{ $hint }}">
                    Photos are resized, stripped of metadata and re-encoded as WebP before they are stored —
                    a phone photo becomes a few hundred KB, not several MB.
                </p>
                @php $currentPhotos = array_values(array_filter((array) $listing->photo_paths)); @endphp
                @if($currentPhotos !== [])
                    <div class="flex flex-wrap gap-2">
                        @foreach($currentPhotos as $i => $photo)
                            <figure class="relative w-20 h-20 rounded-lg overflow-hidden bg-surface-container">
                                @php
                                    // Stored shapes: "/images/x.jpg", "/storage/listings/…webp" (local disk)
                                    // or a full https URL (R2). Only the /storage/ prefix has to stay.
                                    $src = \Illuminate\Support\Str::startsWith($photo, ['http://', 'https://'])
                                        ? $photo
                                        : '/'.ltrim((string) $photo, '/');
                                @endphp
                                <img src="{{ $src }}"
                                     alt="Photo {{ $i + 1 }} of {{ $listing->title }}"
                                     class="w-full h-full object-cover" loading="lazy"/>
                                <figcaption class="absolute inset-x-0 bottom-0 bg-inverse-surface/70 text-inverse-on-surface font-label-sm text-label-sm text-center py-0.5">
                                    {{ $i + 1 }}
                                </figcaption>
                            </figure>
                        @endforeach
                    </div>
                    <p class="{{ $hint }}">{{ count($currentPhotos) }} of 6 photos on this listing. Uploading adds new ones after these.</p>
                @endif
                <input type="file" name="photos[]" accept="image/jpeg,image/png,image/webp" multiple
                       class="block w-full text-body-sm text-on-surface file:mr-3 file:h-10 file:px-4 file:rounded-lg file:border-0 file:bg-primary file:text-on-primary file:font-label-md"/>
                @error('photos.*')<p class="font-label-sm text-label-sm text-error">{{ $message }}</p>@enderror
                <p class="{{ $hint }}">Up to 6 photos in total. New ones are added after the existing ones.</p>
            </section>

            <section class="{{ $block }}">
                <div class="flex items-center gap-2">
                    <span class="px-2 py-0.5 rounded-full bg-primary/10 text-primary font-label-sm text-label-sm font-semibold">Section 01</span>
                    <h2 class="font-title-sm text-title-sm text-on-surface font-bold flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[18px] text-primary">inventory_2</span> মূল উপহারের তথ্য
                    </h2>
                </div>
                <p class="{{ $hint }}">Core Item Overview &amp; Specifications</p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-sm">
                    <div class="sm:col-span-2 flex flex-col gap-1">
                        <label for="title" class="{{ $label }}">উপহারের শিরোনাম (Gift Title) *</label>
                        <input id="title" name="title" required maxlength="120" value="{{ old('title', $listing->title) }}" class="{{ $field }}"/>
                        <p class="{{ $hint }}">সর্বোচ্চ ১২০ অক্ষর — স্পষ্ট নাম দিন যাতে গ্রহীতা সহজেই চিকিৎসা বা প্রাত্যহিক প্রয়োজন বুঝতে পারেন।</p>
                    </div>

                    <div class="flex flex-col gap-1">
                        <label for="category" class="{{ $label }}">ক্যাটাগরি (Category) *</label>
                        <div class="relative">
                            <select id="category" name="category" required class="w-full h-11 pl-3.5 pr-9 rounded-lg bg-surface-container-low text-on-surface text-body-md appearance-none focus:outline-none focus:ring-2 focus:ring-primary/25">
                                @foreach($categories as $category)
                                    <option value="{{ $category->slug }}" @selected(old('category', $listing->category) === $category->slug)>
                                        {{ $category->glyph }} {{ $category->label }}
                                    </option>
                                @endforeach
                            </select>
                            <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-on-surface-variant pointer-events-none text-[18px]">expand_more</span>
                        </div>
                    </div>

                    <div class="flex flex-col gap-1">
                        <label for="condition" class="{{ $label }}">অবস্থা (Condition) *</label>
                        <div class="relative">
                            <select id="condition" name="condition" required class="w-full h-11 pl-3.5 pr-9 rounded-lg bg-surface-container-low text-on-surface text-body-md appearance-none focus:outline-none focus:ring-2 focus:ring-primary/25">
                                @foreach(['new' => 'নতুন (New)', 'gently-used' => 'সামান্য ব্যবহৃত (Gently used)', 'functional' => 'কার্যকর (Functional)'] as $value => $text)
                                    <option value="{{ $value }}" @selected(old('condition', str_replace('_', '-', $listing->condition)) === $value)>{{ $text }}</option>
                                @endforeach
                            </select>
                            <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-on-surface-variant pointer-events-none text-[18px]">expand_more</span>
                        </div>
                    </div>

                    <div class="sm:col-span-2 flex flex-col gap-1">
                        <label for="description" class="{{ $label }}">উপহারের বিবরণ (Description) *</label>
                        <textarea id="description" name="description" rows="5" required maxlength="1000"
                                  class="w-full rounded-lg bg-surface-container-low text-on-surface text-body-md p-3 focus:outline-none focus:ring-2 focus:ring-primary/25"
                                  placeholder="আকার, ব্যবহারের অবস্থা, কী কী সাথে থাকছে...">{{ old('description', $listing->description) }}</textarea>
                        <p class="{{ $hint }}">মর্যাদাপূর্ণ ভাষায় লিখুন — প্রয়োজনের গল্প নয়, উপহারের তথ্য।</p>
                    </div>
                </div>
            </section>

            {{-- Section 02 --}}
            <section class="{{ $block }}">
                <div class="flex items-center gap-2">
                    <span class="px-2 py-0.5 rounded-full bg-primary/10 text-primary font-label-sm text-label-sm font-semibold">Section 02</span>
                    <h2 class="font-title-sm text-title-sm text-on-surface font-bold flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[18px] text-primary">location_on</span> হস্তান্তরের স্থান ও পদ্ধতি
                    </h2>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-sm">
                    <div class="flex flex-col gap-1">
                        <label for="safe_hub_id" class="{{ $label }}">সেফ হাব (Safe Hub) *</label>
                        {{-- ধাপ B2: the same hub block as the publish form. The saved hub is
                             kept, and any area change re-offers the nearest hub for it. --}}
                        <x-hub-picker :payload="$hubPayload" :selected="old('safe_hub_id', $listing->safe_hub_id)" />
                        <p class="{{ $hint }}">সব হস্তান্তর দিনের আলোয় পাবলিক সেফ হাবে হবে।</p>
                    </div>

                    <div class="flex flex-col gap-1">
                        <span class="{{ $label }}">এলাকা (Area)</span>
                        {{-- ধাপ B: the same cascade as the publish form. The old typed text
                             is what `area` still falls back to when no node is picked. --}}
                        <x-location-picker :chain="$chain" />
                    </div>

                    <div class="sm:col-span-2 flex flex-col gap-1.5">
                        <span class="{{ $label }}">হস্তান্তরের মাধ্যম (Handover Mode) *</span>
                        <div class="flex flex-wrap gap-2">
                            @foreach(['pickup' => 'নিজে এসে নেবেন (Safe pickup)', 'courier' => 'কুরিয়ার (Civic courier)'] as $value => $text)
                                <label class="cursor-pointer">
                                    <input type="radio" name="handover_mode" value="{{ $value }}" class="peer sr-only" @checked(old('handover_mode', $listing->handover_mode) === $value)/>
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-surface-container text-on-surface-variant font-label-md text-label-md peer-checked:bg-primary peer-checked:text-on-primary transition-colors">
                                        <span class="material-symbols-outlined text-[15px]">{{ $value === 'courier' ? 'local_shipping' : 'storefront' }}</span> {{ $text }}
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-2 pt-space-xs">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-surface-container font-label-sm text-label-sm text-on-surface-variant">
                        <span class="material-symbols-outlined text-[14px]">visibility</span> পাবলিক তালিকায় দৃশ্যমান • {{ $listing->listedAgo() }} থেকে
                    </span>
                    <button type="submit" class="inline-flex items-center gap-2 px-space-md py-space-sm rounded-lg bg-primary text-on-primary font-label-lg text-label-lg">
                        <span class="material-symbols-outlined text-[18px]">save</span> পরিবর্তন সংরক্ষণ করুন
                    </button>
                </div>
            </section>
        </form>

        {{-- Claims --}}
        <section class="{{ $block }}">
            <div class="flex items-center justify-between gap-2 flex-wrap">
                <h2 class="font-title-sm text-title-sm text-on-surface font-bold flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[18px] text-primary">manage_accounts</span> এই উপহারের অনুরোধসমূহ
                </h2>
                <a href="{{ route('requests.index') }}" class="inline-flex items-center gap-1 font-label-md text-label-md text-primary font-semibold">
                    পুরো ডেস্ক <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                </a>
            </div>

            @forelse($claims as $claim)
                @php $requester = $claim->requester; @endphp
                <article class="flex flex-col gap-2 p-space-sm rounded-xl bg-surface-container-low">
                    <div class="flex items-center gap-2.5">
                        <span class="w-9 h-9 rounded-full bg-primary-fixed text-on-primary-fixed flex items-center justify-center font-bold text-xs shrink-0">{{ $requester?->avatarGlyph() ?? 'স' }}</span>
                        <div class="min-w-0 flex-1">
                            <p class="font-label-lg text-label-lg text-on-surface font-semibold truncate">সুহৃদ প্রতিবেশী (পরিচয় সুরক্ষিত)</p>
                            <p class="{{ $hint }} truncate">ডিগনিটি স্কোর {{ $requester?->dignity_score ?? 90 }}% • {{ $requester?->area ?? 'ঢাকা' }} • {{ $claim->created_at->diffForHumans(short: true) }}</p>
                        </div>
                        <span class="shrink-0 px-2 py-0.5 rounded-full font-label-sm text-label-sm {{ $claim->status === 'pending' ? 'bg-secondary-fixed text-on-secondary-fixed' : 'bg-primary-fixed text-on-primary-fixed' }}">{{ ucfirst($claim->status) }}</span>
                    </div>
                    @if($claim->message)
                        <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">“{{ \Illuminate\Support\Str::limit($claim->message, 200) }}”</p>
                    @endif
                    @if($claim->status === 'pending')
                        <div class="flex flex-wrap gap-2">
                            <form method="POST" action="{{ route('requests.approve', $claim) }}">
                                @csrf
                                <button type="submit" class="inline-flex items-center gap-1.5 px-space-sm py-1.5 rounded-lg bg-primary text-on-primary font-label-md text-label-md">
                                    <span class="material-symbols-outlined text-[15px]">done_all</span> অনুমোদন ও শিডিউল
                                </button>
                            </form>
                            <form method="POST" action="{{ route('requests.decline', $claim) }}">
                                @csrf
                                <button type="submit" class="inline-flex items-center gap-1.5 px-space-sm py-1.5 rounded-lg text-on-surface-variant font-label-md text-label-md hover:bg-error-container hover:text-on-error-container">
                                    <span class="material-symbols-outlined text-[15px]">volunteer_activism</span> বিনম্র ক্ষমা
                                </button>
                            </form>
                        </div>
                    @endif
                </article>
            @empty
                <p class="{{ $hint }}">এখনও কোনো প্রতিবেশী আবেদন করেননি।</p>
            @endforelse
        </section>
    </div>
</div>
@endsection
