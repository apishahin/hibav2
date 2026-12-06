@extends('layouts.app')

@php
    /*
     * গিফট শো পেজ — সব ডেটা listings / requests / saved_gifts / handovers / conversations
     * থেকে আসে। আগের ফাইলটায় "Nusrat Jahan", "Fahim Ahmed", ৪টি নকল ছবি, ৭৪২-৯১০ OTP
     * আর নকল চ্যাট বসানো ছিল; এখন প্রতিটি সংখ্যা সার্ভার থেকে আসে এবং যেটা করা যায় না
     * সেটা লেখা থাকে "এখনো নেই" হিসেবে।
     */
    $viewer = auth()->user();
    $isOwner = $viewer && $listing->user_id === $viewer->id;
    $giver = $listing->giver;
    $hub = $listing->safeHub;
    $photos = array_values(array_filter((array) ($listing->photo_paths ?? [])));
    $primary = $listing->primaryPhoto();

    $myRequest = $viewer
        ? \App\Models\Request::where('listing_id', $listing->id)->where('requester_id', $viewer->id)->first()
        : null;
    $isSaved = $viewer
        ? \App\Models\SavedGift::where('listing_id', $listing->id)->where('user_id', $viewer->id)->exists()
        : false;
    $openRequests = \App\Models\Request::where('listing_id', $listing->id)->whereIn('status', ['pending', 'approved'])->count();

    // Handovers of this gift. Participants (donor / recipient / mediator) see the real
    // 6-digit PIN; everyone else sees that a code exists but cannot read it.
    $handovers = \App\Models\Handover::with(['donor', 'recipient', 'mediator', 'safeHub'])
        ->where('listing_id', $listing->id)
        ->orderByDesc('id')
        ->get();
    $activeHandover = $handovers->first(fn ($h) => $h->status === 'scheduled');
    $isParticipant = $viewer && $activeHandover
        && in_array($viewer->id, [$activeHandover->donor_id, $activeHandover->recipient_id, $activeHandover->mediator_id], true);
    // The mediator holds the process, not the secret: like the journey screen, only the
    // two parties swapping the item read the digits. Everyone else is told to ask the donor.
    $canReadPin = $viewer && $activeHandover
        && in_array($viewer->id, [$activeHandover->donor_id, $activeHandover->recipient_id], true);
    $handoverDone = $handovers->first(fn ($h) => in_array($h->status, ['completed', 'verified'], true));

    // The recipient of the scheduled swap, for the "swap" strip.
    $counterpart = null;
    if ($activeHandover && $viewer) {
        $counterpart = $viewer->id === $activeHandover->donor_id ? $activeHandover->recipient : $activeHandover->donor;
    }

    // Real thread with the other side, if one exists.
    $conversation = $viewer
        ? \App\Models\Conversation::where('listing_id', $listing->id)
            ->where(fn ($q) => $q->where('giver_id', $viewer->id)->orWhere('recipient_id', $viewer->id))
            ->latest('last_message_at')
            ->first()
        : null;
    $threadOther = $conversation ? $conversation->counterpartFor($viewer) : null;
    $threadMessages = $conversation ? $conversation->messages()->with('sender')->latest()->take(8)->get()->reverse() : collect();

    $related = $related ?? collect();
    // A completed handover closes the gift: the pill used to say "Available gift" while the
    // panel next to it said nothing could be requested. One state, one label.
    $statusLabel = match (true) {
        in_array($listing->claim_status, ['completed', 'given'], true) => ['হস্তান্তর সম্পন্ন · আর আবেদন নয়', 'Completed', 'bg-surface-container-high text-on-surface-variant'],
        $activeHandover !== null                => ['হস্তান্তর নির্ধারিত · আর আবেদন নয়', 'Reserved', 'bg-secondary-fixed text-on-secondary-fixed'],
        $listing->claim_status === 'requested'  => ['উন্মুক্ত নয় · আলোচনাধীন', 'Pending claim', 'bg-secondary-fixed text-on-secondary-fixed'],
        default                                 => ['উন্মুক্ত উপহার', 'Available gift', 'bg-primary-fixed text-on-primary-fixed'],
    };
    $conditionLabel = ['new' => 'নতুন', 'gently-used' => 'সামান্য ব্যবহৃত', 'functional' => 'কাজ চলে'] [$listing->condition] ?? $listing->condition;
@endphp

@section('title', $listing->title . ' · Hiba')

@section('content')
<div class="mx-auto w-full max-w-[1280px] px-gutter-mobile lg:px-margin pb-space-2xl flex flex-col gap-space-lg">

    {{-- ── Breadcrumbs + honest status line ── --}}
    <nav class="flex items-center gap-1.5 pt-3 font-body-sm text-body-sm text-on-surface-variant overflow-x-auto whitespace-nowrap no-scrollbar">
        <a href="{{ route('home') }}" class="hover:text-primary flex items-center gap-1">
            <span class="material-symbols-outlined text-[16px]">home</span><span>Home</span>
        </a>
        <span class="text-outline text-xs">/</span>
        <a href="{{ route('listings.index') }}" class="hover:text-primary">Browse Items</a>
        <span class="text-outline text-xs">/</span>
        <span class="text-on-surface font-medium truncate">{{ $listing->title }}</span>
    </nav>

    {{-- ── Header ── --}}
    <header class="flex flex-col gap-space-sm">
        <div class="flex flex-wrap items-center gap-2">
            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm font-semibold">
                <span class="material-symbols-outlined text-[16px]">redeem</span>
                100% FREE · ৳0
            </span>
            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full {{ $statusLabel[2] }} font-label-sm text-label-sm font-semibold">
                {{ $statusLabel[0] }} · {{ $statusLabel[1] }}
            </span>
            @if($listing->is_urgent)
                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-tertiary-fixed text-on-tertiary-fixed font-label-sm text-label-sm font-semibold">
                    <span class="material-symbols-outlined text-[15px]">bolt</span> জরুরি
                </span>
            @endif
            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-surface-container-high text-on-surface-variant font-label-sm text-label-sm">
                <span class="material-symbols-outlined text-[15px] text-primary">verified_user</span>
                #{{ strtoupper(substr(md5((string) $listing->id), 0, 6)) }}
            </span>
        </div>

        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-space-md">
            <div class="flex flex-col gap-1 max-w-3xl min-w-0">
                <h1 class="font-headline-sm lg:font-headline-lg text-headline-sm lg:text-headline-lg text-on-surface tracking-tight leading-snug break-words">{{ $listing->title }}</h1>
                <div class="flex flex-wrap items-center gap-y-1 gap-x-space-md font-body-sm text-body-sm text-on-surface-variant">
                    <span class="flex items-center gap-1 text-on-surface font-medium min-w-0">
                        <span class="material-symbols-outlined text-[18px] text-primary">person_check</span>
                        <span class="truncate">{{ $giver?->name ?? 'প্রতিবেশী' }}</span>
                    </span>
                    <span class="flex items-center gap-1 min-w-0">
                        <span class="material-symbols-outlined text-[18px] text-secondary">location_on</span>
                        <span class="truncate">{{ $listing->area }}</span>
                    </span>
                    <span class="flex items-center gap-1">
                        <span class="material-symbols-outlined text-[18px] text-outline">schedule</span>
                        {{ $listing->listedAgo() }}
                    </span>
                    @if($listing->duas_count)
                        <span class="flex items-center gap-1">
                            <span class="material-symbols-outlined text-[18px] text-secondary">favorite</span>
                            {{ $listing->duas_count }} দোয়া
                        </span>
                    @endif
                    <span class="flex items-center gap-1 font-semibold text-primary">
                        <span class="material-symbols-outlined text-[18px]">volunteer_activism</span>
                        {{ $openRequests }} জন আবেদন করেছেন
                    </span>
                </div>
            </div>

            <div class="flex items-center gap-1.5 self-start lg:self-end bg-surface-container-lowest p-1.5 rounded-xl shadow-sm">
                <button type="button" id="copy-link"
                        class="p-2 rounded-lg hover:bg-surface-container-high text-on-surface-variant hover:text-primary transition-all"
                        title="লিংক কপি করুন">
                    <span class="material-symbols-outlined text-[20px]">link</span>
                </button>
                @auth
                    <form method="POST" action="{{ route($isSaved ? 'saved.destroy' : 'saved.store', $listing) }}">
                        @csrf
                        @if($isSaved) @method('DELETE') @endif
                        <button type="submit" class="p-2 rounded-lg hover:bg-surface-container-high text-on-surface-variant hover:text-tertiary transition-all"
                                title="{{ $isSaved ? 'সংরক্ষণ তালিকা থেকে সরান' : 'সংরক্ষণ করুন' }}">
                            <span class="material-symbols-outlined text-[20px]">{{ $isSaved ? 'bookmark' : 'bookmark_border' }}</span>
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="p-2 rounded-lg hover:bg-surface-container-high text-on-surface-variant hover:text-tertiary transition-all" title="সংরক্ষণ করতে লগইন করুন">
                        <span class="material-symbols-outlined text-[20px]">bookmark_border</span>
                    </a>
                @endauth
            </div>
        </div>
    </header>

    {{-- ── Two-column body: single file, stacks under lg ── --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter items-start">

        {{-- LEFT: photos, facts, description, hub, pledge ── --}}
        <section class="lg:col-span-7 flex flex-col gap-space-md">

            {{-- Photos: the real uploaded ones, and an honest placeholder when there are none --}}
            <div class="bg-surface-container-lowest p-space-md rounded-2xl shadow-sm flex flex-col gap-space-sm">
                <div class="relative w-full aspect-[4/3] rounded-xl overflow-hidden bg-surface-container">
                    <img src="{{ $primary }}" alt="{{ $listing->title }}" class="w-full h-full object-cover"/>
                    @if(count($photos) > 0)
                        <span class="absolute bottom-3 right-3 bg-inverse-surface/85 backdrop-blur-sm text-inverse-on-surface px-2.5 py-0.5 rounded-md font-label-sm text-label-sm">
                            {{ count($photos) }}টি ছবি
                        </span>
                    @endif
                </div>
                @if(count($photos) > 1)
                    <div class="grid grid-cols-4 gap-space-sm" id="photo-thumbs">
                        @foreach($photos as $i => $path)
                            <button type="button" data-src="{{ $path }}"
                                    class="photo-thumb relative aspect-[4/3] rounded-lg overflow-hidden bg-surface-container {{ $i === 0 ? 'ring-2 ring-primary' : 'opacity-80 hover:opacity-100' }} transition">
                                <img src="{{ $path }}" alt="" class="w-full h-full object-cover"/>
                            </button>
                        @endforeach
                    </div>
                @elseif(count($photos) === 0)
                    <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[16px] text-outline">image_not_supported</span>
                        দাতা কোনো ছবি আপলোড করেননি — পণ্যটি দেখতে সরাসরি হাবে দেখা করাই ভালো।
                    </p>
                @endif
            </div>

            {{-- Specs, all from columns that exist --}}
            <div class="bg-surface-container-lowest p-space-lg rounded-2xl shadow-sm flex flex-col gap-space-md">
                <div class="flex items-center justify-between border-b border-surface-container pb-space-sm gap-2">
                    <h2 class="font-title-md text-title-md text-on-surface flex items-center gap-space-xs">
                        <span class="material-symbols-outlined text-primary">fact_check</span>
                        পণ্যের বিবরণ · Item specifics
                    </h2>
                    <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant font-medium shrink-0">{{ $conditionLabel }}</span>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-sm">
                    @php
                        $facts = [
                            ['verified', 'অবস্থা · Condition', $conditionLabel, $listing->condition === 'new' ? 'Unused' : ($listing->condition === 'gently-used' ? 'Lightly used' : 'Working condition')],
                            ['category', 'শ্রেণি · Category', ucwords(str_replace('_', ' ', (string) $listing->category)), null],
                            ['local_shipping', 'হস্তান্তর · Handover', $listing->handover_mode === 'courier' ? 'কুরিয়ারও সম্ভব' : 'নিজে এসে নিতে হবে', $listing->handover_mode === 'courier' ? 'Courier or pickup' : 'Pickup at the hub'],
                            ['inventory_2', 'ওজন · Weight', $listing->item_weight_kg ? $listing->item_weight_kg.' kg' : 'উল্লেখ করা হয়নি', null],
                        ];
                    @endphp
                    @foreach($facts as [$icon, $label, $value, $raw])
                        <div class="flex items-start gap-space-sm p-space-sm rounded-xl bg-surface-container-low min-w-0">
                            <div class="w-10 h-10 rounded-lg bg-surface-container-high flex items-center justify-center shrink-0 text-primary">
                                <span class="material-symbols-outlined text-[22px]">{{ $icon }}</span>
                            </div>
                            <div class="flex flex-col min-w-0">
                                <span class="font-label-sm text-label-sm text-on-surface-variant">{{ $label }}</span>
                                <span class="font-title-sm text-title-sm text-on-surface font-semibold truncate">{{ $value }}</span>
                                @if($raw)
                                    <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant truncate">{{ $raw }}</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Description + giver note (the description IS the giver's note; we do not invent one) --}}
            <div class="bg-surface-container-lowest p-space-lg rounded-2xl shadow-sm flex flex-col gap-space-md">
                <div class="flex items-center gap-space-sm">
                    <div class="w-12 h-12 rounded-full bg-primary-fixed flex items-center justify-center text-primary font-headline-sm font-semibold shrink-0">
                        {{ $giver?->avatarGlyph() ?? 'হ' }}
                    </div>
                    <div class="flex flex-col min-w-0">
                        <h3 class="font-title-md text-title-md text-on-surface truncate">{{ $giver?->name ?? 'প্রতিবেশী' }}-এর বার্তা</h3>
                        <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">
                            {{ $giver?->trust_label ?? $giver?->area ?? 'Hiba সদস্য' }}
                        </p>
                    </div>
                </div>
                <blockquote class="bg-surface-container-low p-space-md rounded-xl font-body-md text-body-md text-on-surface leading-relaxed border-l-4 border-primary whitespace-pre-line">{{ $listing->description }}</blockquote>
                <div class="flex flex-wrap items-center justify-between gap-2 text-on-surface-variant font-label-sm text-label-sm">
                    <span class="flex items-center gap-1">
                        <span class="material-symbols-outlined text-[16px] text-primary">volunteer_activism</span>
                        কোনো টাকা বা বিনিময় ছাড়াই দেওয়া উপহার
                    </span>
                    @php $dist = \App\Support\Distance::labelFor($listing, guest: auth()->guest()); @endphp
                    <span class="text-outline">
                        {{-- ধাপ E: a gift whose area maps to no node says so instead of pretending
                             it is a verified place; a measured distance is only added when there is
                             one (a member with a saved position looking at a gift with coordinates). --}}
                        {{ $listing->area ?: 'এলাকা দেওয়া হয়নি' }}@if(! $listing->location_id) <span class="text-tertiary">· এলাকা যাচাই হয়নি</span>@endif@if($dist) · আপনার থেকে {{ $dist }}@endif
                    </span>
                </div>
            </div>

            {{-- Handover hub: the real safe_hubs row --}}
            <div class="bg-surface-container-lowest p-space-lg rounded-2xl shadow-sm flex flex-col gap-space-md">
                <div class="flex items-center justify-between gap-2">
                    <h3 class="font-title-md text-title-md text-on-surface flex items-center gap-space-xs">
                        <span class="material-symbols-outlined text-secondary">share_location</span>
                        হস্তান্তরের নিরাপদ স্থান
                    </h3>
                    <a href="{{ route('hubs.map') }}" class="shrink-0 font-label-sm text-label-sm text-primary hover:underline">হাব ম্যাপ</a>
                </div>
                @if($hub)
                    <div class="p-space-sm rounded-xl bg-surface-container-low flex items-start gap-space-sm">
                        <span class="material-symbols-outlined text-primary text-[22px] shrink-0">pin_drop</span>
                        <div class="flex flex-col min-w-0">
                            <span class="font-label-lg text-label-lg text-on-surface">{{ $hub->name_en }}</span>
                            <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">{{ $hub->name_bn }} · {{ $hub->gate_identifier }}</span>
                            <span class="font-body-sm text-body-sm text-on-surface-variant truncate">{{ $hub->address }}</span>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-space-sm">
                        <div class="p-space-sm rounded-lg bg-surface-container-low flex items-center gap-2">
                            <span class="material-symbols-outlined text-[18px] text-primary">light_mode</span>
                            <span class="font-label-sm text-label-sm">দিনের আলো {{ $hub->daylight_score }}%</span>
                        </div>
                        <div class="p-space-sm rounded-lg bg-surface-container-low flex items-center gap-2">
                            <span class="material-symbols-outlined text-[18px] {{ $hub->has_cctv ? 'text-primary' : 'text-outline' }}">videocam</span>
                            <span class="font-label-sm text-label-sm">সিসিটিভি {{ $hub->has_cctv ? 'আছে' : 'নেই' }}</span>
                        </div>
                        <div class="p-space-sm rounded-lg bg-surface-container-low flex items-center gap-2">
                            <span class="material-symbols-outlined text-[18px] {{ $hub->has_rain_canopy ? 'text-primary' : 'text-outline' }}">umbrella</span>
                            <span class="font-label-sm text-label-sm">বৃষ্টির ছাউনি {{ $hub->has_rain_canopy ? 'আছে' : 'নেই' }}</span>
                        </div>
                    </div>
                @else
                    <p class="font-body-sm text-body-sm text-on-surface-variant">এই উপহারের জন্য নির্দিষ্ট হাব এখনো ঠিক হয়নি — আবেদন অনুমোদনের পর দাতা হাব বেছে নেবেন।</p>
                @endif
            </div>

            {{-- Non-commercial pledge + the one working safety path --}}
            <div class="p-space-md rounded-2xl bg-surface-container-high/60 flex items-start gap-space-md">
                <div class="w-10 h-10 rounded-full bg-secondary text-on-secondary flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[20px]">policy</span>
                </div>
                <div class="flex flex-col gap-1 min-w-0">
                    <h4 class="font-title-sm text-title-sm text-on-surface">বাণিজ্যিকীকরণ নিষিদ্ধ · Civic non-commercial pledge</h4>
                    <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                        Hiba-র উপহার বিক্রি করা নিষিদ্ধ। কেউ টাকা চাইলে বা সন্দেহ হলে সরাসরি স্টুয়ার্ডকে জানান — অভিযোগটি মডারেশন কিউতে যায়।
                    </p>
                    <a href="{{ route('safety.report', ['target' => 'listing', 'listing' => $listing->id]) }}"
                       class="mt-1 self-start text-error font-label-sm text-label-sm font-semibold flex items-center gap-1 hover:underline">
                        <span class="material-symbols-outlined text-[14px]">flag</span> এই উপহারটি রিপোর্ট করুন
                    </a>
                </div>
            </div>
        </section>

        {{-- RIGHT: the real action panel ── request / saved / handover PIN / chat --}}
        <section class="lg:col-span-5 flex flex-col gap-space-md lg:sticky lg:top-24">

            {{-- 1. Request / own-gift panel: every branch writes to the database --}}
            <div class="bg-surface-container-lowest rounded-2xl shadow-lg p-space-lg flex flex-col gap-space-sm">
                <div class="flex items-center justify-between gap-2 flex-wrap">
                    <p class="font-label-md text-label-md text-on-surface font-semibold flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[18px] text-primary">volunteer_activism</span>
                        {{ $openRequests }} জন আবেদন করেছেন
                    </p>
                    @if($activeHandover)
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm">
                            <span class="material-symbols-outlined text-[13px]">lock</span> ৬-ডিজিট OTP
                        </span>
                    @endif
                </div>

                @if($isOwner)
                    <a href="{{ route('requests.index') }}"
                       class="w-full inline-flex items-center justify-center gap-2 px-space-md py-space-sm rounded-lg bg-primary text-on-primary font-label-lg text-label-lg">
                        <span class="material-symbols-outlined text-[18px]">inbox</span> এই উপহারের আবেদনসমূহ দেখুন
                    </a>
                @elseif($myRequest)
                    <a href="{{ route('requests.index') }}"
                       class="w-full inline-flex items-center justify-center gap-2 px-space-md py-space-sm rounded-lg bg-surface-container-high text-on-surface font-label-lg text-label-lg">
                        <span class="material-symbols-outlined text-[18px]">hourglass_top</span>
                        আপনার আবেদন: {{ ['pending' => 'অপেক্ষমাণ', 'approved' => 'অনুমোদিত', 'declined' => 'প্রত্যাখ্যাত', 'withdrawn' => 'প্রত্যাহৃত'][$myRequest->status] ?? $myRequest->status }}
                    </a>
                @elseif($listing->isAvailable() && ! $activeHandover)
                    @auth
                        {{-- ধাপ F: the button says the truth before it is pressed. A blocked
                             member sees the reason in Bangla, not a dead control. --}}
                        @if(isset($requestLimit) && $requestLimit && ! $requestLimit['allowed'])
                            <div class="w-full flex flex-col gap-2">
                                <button type="button"
                                        class="w-full inline-flex items-center justify-center gap-2 px-space-md py-space-sm rounded-lg bg-surface-container-high text-on-surface-variant font-label-lg text-label-lg cursor-not-allowed"
                                        onclick="alert(@js($requestLimit['message']))">
                                    <span class="material-symbols-outlined text-[18px]">block</span>
                                    এখন আবেদন করা যাবে না
                                </button>
                                <p class="font-bilingual-hint text-[11.5px] text-on-surface-variant rounded-lg bg-surface-container-low px-3 py-2">
                                    {{ $requestLimit['message'] }}
                                </p>
                            </div>
                        @else
                            <button type="button"
                                    onclick="openRequestModal({{ $listing->id }}, @js($listing->title), @js($giver?->name ?? 'প্রতিবেশী'), @js($listing->area))"
                                    class="w-full inline-flex items-center justify-center gap-2 px-space-md py-space-sm rounded-lg bg-primary-container text-on-primary font-label-lg text-label-lg font-semibold hover:bg-primary transition-all shadow-md">
                                <span class="material-symbols-outlined text-[18px]">handshake</span>
                                মর্যাদাপূর্ণ আবেদন করুন
                            </button>
                            @if(isset($requestLimit) && $requestLimit && $requestLimit['remaining'] !== null)
                                <p class="font-bilingual-hint text-[11px] text-on-surface-variant text-center">{{ $requestLimit['message'] }}</p>
                            @endif
                        @endif
                    @else
                        <a href="{{ route('login') }}"
                           class="w-full inline-flex items-center justify-center gap-2 px-space-md py-space-sm rounded-lg bg-primary text-on-primary font-label-lg text-label-lg">
                            <span class="material-symbols-outlined text-[18px]">login</span> আবেদন করতে সাইন ইন করুন
                        </a>
                    @endauth
                @elseif($listing->claim_status === 'requested')
                    <p class="w-full text-center px-space-md py-space-sm rounded-lg bg-surface-container-high text-on-surface-variant font-label-md text-label-md">
                        এই উপহারটি নিয়ে দাতা আরেক প্রতিবেশীর সঙ্গে আলোচনা করছেন — এখন নতুন আবেদন নেওয়া হচ্ছে না।
                    </p>
                    <a href="{{ route('listings.index') }}"
                       class="w-full inline-flex items-center justify-center gap-2 px-space-md py-space-sm rounded-lg bg-primary-container text-on-primary font-label-lg text-label-lg">
                        <span class="material-symbols-outlined text-[18px]">inventory_2</span> কাছাকাছি আরও উপহার দেখুন
                    </a>
                @elseif(! $listing->isAvailable())
                    <p class="w-full text-center px-space-md py-space-sm rounded-lg bg-surface-container-high text-on-surface-variant font-label-md text-label-md">
                        এই উপহারটি ইতিমধ্যে হস্তান্তরিত হয়েছে — তাই এটি আর কারও জন্য নির্ধারিত নয়, কেউ এটি দাবিও করতে পারে না।
                    </p>
                    <a href="{{ route('listings.index') }}"
                       class="w-full inline-flex items-center justify-center gap-2 px-space-md py-space-sm rounded-lg bg-primary-container text-on-primary font-label-lg text-label-lg">
                        <span class="material-symbols-outlined text-[18px]">inventory_2</span> কাছাকাছি আরও উপহার দেখুন
                    </a>
                @endif

                @auth
                    <form method="POST" action="{{ route($isSaved ? 'saved.destroy' : 'saved.store', $listing) }}" class="w-full">
                        @csrf
                        @if($isSaved) @method('DELETE') @endif
                        <button type="submit" class="w-full inline-flex items-center justify-center gap-1.5 px-space-sm py-2 rounded-lg bg-surface-container-low text-primary font-label-md text-label-md">
                            <span class="material-symbols-outlined text-[16px]">{{ $isSaved ? 'bookmark' : 'bookmark_border' }}</span>
                            {{ $isSaved ? 'সংরক্ষিত তালিকা থেকে সরান' : 'সংরক্ষিত উপহারে যোগ করুন' }}
                        </button>
                    </form>
                @endauth
            </div>

            {{-- 2. Handover PIN: real six digits for participants, a locked panel for everyone else --}}
            @if($activeHandover)
                <div class="bg-surface-container-lowest rounded-2xl shadow-sm p-space-md flex flex-col gap-space-sm">
                    <div class="flex items-center justify-between border-b border-surface-container pb-space-xs gap-2">
                        <span class="font-label-lg text-label-lg text-on-surface flex items-center gap-1.5 min-w-0">
                            <span class="material-symbols-outlined text-[18px] text-primary">lock</span>
                            <span class="truncate">হস্তান্তর কোড · Handover code</span>
                        </span>
                        <span class="shrink-0 font-label-sm text-label-sm {{ $isParticipant ? 'text-primary' : 'text-on-surface-variant' }}">
                            {{ $activeHandover->status === 'scheduled' ? 'নির্ধারিত' : $activeHandover->status }}
                        </span>
                    </div>

                    @if($canReadPin)
                        <div class="flex items-center justify-center gap-1.5 py-1">
                            @foreach(str_split((string) $activeHandover->verification_pin) as $digit)
                                <span class="w-10 h-[52px] rounded-xl bg-surface-container-low shadow-sm flex items-center justify-center font-headline-md text-headline-md text-primary font-mono font-bold">{{ $digit }}</span>
                            @endforeach
                        </div>
                        <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant text-center">
                            Meeting-এ পৌঁছে অন্য পক্ষকে এই কোডটি দেখান — দুই পক্ষ ছাড়া কেউ এটি দেখতে পায় না।
                        </p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                            <a href="{{ route('handovers.pin', $activeHandover) }}"
                               class="h-10 rounded-lg bg-primary text-on-primary font-label-md text-label-md font-semibold flex items-center justify-center gap-1.5">
                                <span class="material-symbols-outlined text-[18px]">pin</span> কোড দিন
                            </a>
                            <a href="{{ route('handovers.journey', $activeHandover) }}"
                               class="h-10 rounded-lg bg-surface-container hover:bg-surface-container-high text-on-surface-variant font-label-md text-label-md font-semibold flex items-center justify-center gap-1.5">
                                <span class="material-symbols-outlined text-[18px]">route</span> হস্তান্তর যাত্রা
                            </a>
                        </div>
                    @else
                        <div class="p-space-sm rounded-xl bg-surface-container-low flex items-start gap-2">
                            <span class="material-symbols-outlined text-on-surface-variant text-[20px] shrink-0">visibility_off</span>
                            <p class="font-body-sm text-body-sm text-on-surface-variant">
                                এই উপহারের হস্তান্তর নির্ধারিত হয়েছে। ৬-সংখ্যার কোডটি শুধু দাতা ও গ্রহীতা দেখতে পান — স্টুয়ার্ড প্রক্রিয়াটি সামলান, কোডটি নন।
                                @guest আপনি সাইন ইন করলে নিজের অংশ দেখতে পাবেন। @endguest
                            </p>
                        </div>
                    @endif
                </div>
            @elseif($handoverDone)
                <div class="bg-surface-container-lowest rounded-2xl shadow-sm p-space-md flex items-center gap-2">
                    <span class="material-symbols-outlined text-secondary text-[22px]">task_alt</span>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">
                        এই উপহারের হস্তান্তর সম্পন্ন হয়েছে{{ $handoverDone->verified_at ? ' · '.$handoverDone->verified_at->diffForHumans() : '' }}।
                    </p>
                </div>
            @endif

            {{-- 3. Coordinator strip: the real counterpart, if a handover exists --}}
            @if($activeHandover && $counterpart)
                <div class="bg-surface-container-lowest rounded-2xl shadow-sm p-space-md flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2 min-w-0">
                        <span class="w-10 h-10 rounded-full bg-primary text-on-primary flex items-center justify-center font-semibold shrink-0">{{ $counterpart->avatarGlyph() }}</span>
                        <div class="flex flex-col min-w-0">
                            <span class="font-label-sm text-label-sm text-on-surface-variant">{{ $listing->user_id === $counterpart->id ? 'দাতা' : 'গ্রহীতা' }}</span>
                            <span class="font-title-sm text-title-sm text-on-surface font-semibold truncate">{{ $counterpart->name }}</span>
                            <span class="font-bilingual-hint text-bilingual-hint text-primary font-medium truncate">{{ $counterpart->trust_label ?? $counterpart->area }}</span>
                        </div>
                    </div>
                    <span class="material-symbols-outlined text-outline-variant shrink-0">swap_horiz</span>
                    <div class="flex flex-col items-end min-w-0">
                        <span class="font-label-sm text-label-sm text-on-surface-variant">আপনি</span>
                        <span class="font-title-sm text-title-sm text-on-surface font-semibold truncate">{{ $viewer?->name }}</span>
                    </div>
                </div>
            @endif

            {{-- 4. Chat: the real thread and the real POST; hidden when there is no thread --}}
            @if($conversation)
                <div class="bg-surface-container-lowest rounded-2xl shadow-sm p-space-md flex flex-col gap-space-sm">
                    <div class="flex items-center justify-between border-b border-surface-container pb-space-xs gap-2">
                        <h3 class="font-title-sm text-title-sm text-on-surface font-semibold flex items-center gap-space-xs min-w-0">
                            <span class="material-symbols-outlined text-primary text-[20px] shrink-0">forum</span>
                            <span class="truncate">সমন্বয় বার্তা · {{ $threadOther?->name }}</span>
                        </h3>
                        <a href="{{ route('messages.show', $conversation) }}" class="shrink-0 font-label-sm text-label-sm text-primary hover:underline">সব দেখুন</a>
                    </div>

                    @if($threadMessages->isEmpty())
                        <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">এখনো কোনো বার্তা নেই — প্রথম বার্তাটি আপনিই পাঠান।</p>
                    @else
                        <div class="flex flex-col gap-2 max-h-56 overflow-y-auto pr-1 py-1">
                            @foreach($threadMessages as $message)
                                <div class="flex flex-col {{ $message->sender_id === $viewer?->id ? 'items-end self-end' : 'items-start' }} gap-0.5 max-w-[85%]">
                                    <div class="p-space-sm rounded-2xl font-body-sm text-body-sm leading-snug {{ $message->sender_id === $viewer?->id ? 'bg-primary text-on-primary rounded-tr-none' : 'bg-surface-container-low text-on-surface rounded-tl-none' }}">
                                        {{ $message->body }}
                                    </div>
                                    <span class="font-label-sm text-[10px] text-outline">{{ $message->sender?->name }} • {{ $message->created_at?->format('g:i A') }}</span>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <form method="POST" action="{{ route('messages.store', $conversation) }}" class="flex items-center gap-space-xs pt-space-xs border-t border-surface-container">
                        @csrf
                        <input type="text" name="body" required maxlength="1000"
                               class="flex-1 bg-surface-container-low rounded-lg px-space-sm py-2 font-body-sm text-body-sm text-on-surface placeholder:text-outline focus:outline-none min-w-0"
                               placeholder="বার্তা লিখুন {{ $threadOther?->name }}…"/>
                        <button type="submit" class="w-9 h-9 rounded-lg bg-primary-container text-on-primary flex items-center justify-center hover:bg-primary transition-colors shrink-0">
                            <span class="material-symbols-outlined text-[18px]">send</span>
                        </button>
                    </form>
                </div>
            @endif

            {{-- 5. The honest gap: courier/parcel is not implemented --}}
            @if($listing->handover_mode === 'courier')
                <div class="p-space-sm rounded-xl bg-surface-container-low flex flex-col gap-1">
                    <div class="flex items-center gap-1.5 font-label-md text-label-md text-on-surface font-semibold">
                        <span class="material-symbols-outlined text-[18px] text-secondary">local_shipping</span>
                        কুরিয়ার হস্তান্তর
                    </div>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">
                        দাতা কুরিয়ার সম্মত আছেন, কিন্তু Hiba-তে পার্টনার কুরিয়ার সংযোগ এখনো চালু হয়নি — চাইলে সরাসরি বার্তায় ঠিকানা ও সময় ঠিক করে নিন।
                    </p>
                </div>
            @endif
        </section>
    </div>

    {{-- ── Related gifts: only real rows in the same category ── --}}
    @if($related->isNotEmpty())
        <section class="flex flex-col gap-space-sm">
            <h2 class="font-title-md text-title-md text-on-surface font-bold">একই ধরনের আরও উপহার</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter">
                @foreach($related as $item)
                    <x-listing-card :listing="$item"/>
                @endforeach
            </div>
        </section>
    @endif
</div>

@push('scripts')
<script>
    // Share: copy the address, and say so in the button instead of silently doing nothing.
    (function () {
        var btn = document.getElementById('copy-link');
        if (!btn) return;
        btn.addEventListener('click', function () {
            var done = function () {
                var icon = btn.querySelector('.material-symbols-outlined');
                if (icon) icon.textContent = 'check';
                btn.classList.add('text-primary');
                setTimeout(function () {
                    if (icon) icon.textContent = 'link';
                    btn.classList.remove('text-primary');
                }, 1800);
            };
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(window.location.href).then(done).catch(done);
            } else {
                done();
            }
        });
    })();

    // Gallery: clicking a thumbnail swaps the main photo.
    (function () {
        var main = document.querySelector('section img[alt]');
        document.querySelectorAll('.photo-thumb').forEach(function (btn) {
            btn.addEventListener('click', function () {
                if (!main) return;
                main.src = btn.dataset.src;
                document.querySelectorAll('.photo-thumb').forEach(function (b) {
                    b.classList.toggle('ring-2', b === btn);
                    b.classList.toggle('ring-primary', b === btn);
                    b.classList.toggle('opacity-80', b !== btn);
                });
            });
        });
    })();
</script>
@endpush
@endsection
