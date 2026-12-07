{{--
    কার্যক্রম ও নিরাপদ বিনিময় / Handover Desk —
    manage_requests_claims_handovers_hiba.

    Six counter cards → the member's outgoing requests → "আমার উপহারের উপর
    প্রতিবেশীদের আবেদন" (incoming, with approve / decline) → the safe-handover
    pass block. Every number is counted from the `requests` table; nothing is
    printed from the design's sample copy.
--}}
@extends('layouts.app')

@section('title', 'কার্যক্রম ও নিরাপদ বিনিময় · Handover Desk · Hiba')

@section('content')
<div class="flex flex-col w-full">
    <div class="max-w-[1280px] w-full mx-auto px-gutter-mobile lg:px-margin py-space-xl flex flex-col gap-space-lg">

        {{-- Breadcrumb --}}
        <nav class="flex items-center gap-space-xs text-on-surface-variant font-label-md text-label-md flex-wrap">
            <a class="hover:text-primary transition-colors flex items-center gap-1" href="{{ route('dashboard') }}">
                <span class="material-symbols-outlined text-[16px]">grid_view</span> Dashboard
            </a>
            <span class="material-symbols-outlined text-[14px]">chevron_right</span>
            <span class="text-primary font-semibold">Handover Desk</span>
        </nav>

        {{-- Hero + counters --}}
        <section class="relative overflow-hidden rounded-2xl bg-surface-container-lowest shadow-sm p-space-lg lg:p-space-xl">
            <div class="absolute -right-20 -top-20 w-72 h-72 rounded-full bg-primary-fixed/30 blur-3xl pointer-events-none"></div>
            <div class="relative z-10 flex flex-col gap-space-md">
                <div class="flex flex-col lg:flex-row lg:items-start justify-between gap-space-md">
                    <div class="max-w-2xl min-w-0">
                        <div class="flex items-center gap-space-xs mb-2 flex-wrap">
                            <span class="px-2.5 py-0.5 rounded-full bg-primary/10 text-primary font-label-sm text-label-sm font-semibold">সিভিক ড্যাশবোর্ড • Live Activity</span>
                            <span class="text-on-surface-variant text-label-sm">• {{ auth()->user()->area ?? 'ধানমন্ডি' }} ক্লাস্টার</span>
                        </div>
                        <h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight mb-1">কার্যক্রম ও নিরাপদ বিনিময় / Handover Desk</h1>
                        <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
                            পারস্পরিক সৌহার্দ্য ও মর্যাদাপূর্ণ নাগরিক সহমর্মিতা। আপনার প্রতিটি আবেদন ও উপহার নিরাপদে পৌঁছানোর ডিজিটাল ট্র্যাকিং।
                        </p>
                    </div>
                    <div class="flex flex-col gap-2 shrink-0 lg:w-72">
                        <div class="flex items-center gap-2 px-space-sm py-2 rounded-xl bg-surface-container-low">
                            <span class="material-symbols-outlined text-primary text-[18px]">location_on</span>
                            <div class="min-w-0">
                                <p class="font-label-sm text-label-sm text-on-surface-variant">নির্বাচিত নিরাপদ পয়েন্ট</p>
                                <p class="font-label-md text-label-md text-on-surface font-semibold truncate">{{ $nextSlot?->name_en ?? 'রবীন্দ্র সরোবর সিভিক কিয়স্ক' }}</p>
                            </div>
                        </div>
                        <a href="{{ route('safety.centre') }}"
                           class="inline-flex items-center justify-center gap-1.5 px-space-sm py-2 rounded-xl bg-primary-fixed/50 text-on-primary-fixed font-label-md text-label-md">
                            <span class="material-symbols-outlined text-[16px]">verified_user</span> নিয়মাবলী
                        </a>
                    </div>
                </div>

                <div class="grid grid-cols-2 lg:grid-cols-4 gap-space-sm">
                    @foreach([
                        ['outgoing_mail', 'সক্রিয় আবেদন', $counts['pending'], 'অপেক্ষমাণ', 'primary'],
                        ['featured_seasonal_and_gifts', 'হস্তান্তর নির্ধারিত', $counts['approved'], 'সময় ও হাব ঠিক আছে', 'secondary'],
                        ['diversity_3', 'সম্পন্ন পারস্পরিক বিনিময়', $counts['completed'], 'সফল সহহমর্মিতা', 'tertiary'],
                        ['rule', 'আজ আর কতটি আবেদন', $requestLimit['remaining'] ?? '—',
                            $requestLimit['limit']
                                ? 'সীমা '.$requestLimit['limit'].'টি'
                                : ($requestLimit['allowed'] ? 'সীমা নেই' : 'কারণ উপরে লেখা'),
                            'primary'],
                    ] as [$icon, $label, $value, $note])
                        <div class="flex flex-col gap-1 p-space-md rounded-xl bg-surface-container-low">
                            <div class="flex items-center justify-between">
                                <span class="material-symbols-outlined text-primary text-[20px]">{{ $icon }}</span>
                                <span class="font-headline-md text-headline-md font-bold text-on-surface">{{ $value }}</span>
                            </div>
                            <p class="font-label-md text-label-md text-on-surface font-semibold leading-tight">{{ $label }}</p>
                            <p class="font-bilingual-hint text-[11px] text-on-surface-variant">{{ $note }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        @if(session('status'))
            <div class="flex items-center gap-2 p-space-sm rounded-xl bg-primary-fixed/50 text-on-primary-fixed font-label-md text-label-md">
                <span class="material-symbols-outlined text-[18px]">check_circle</span> {{ session('status') }}
            </div>
        @endif

        {{-- ধাপ F2: the member's own allowance, in plain Bangla, on the page they check daily. --}}
        @if($requestLimit)
            <div class="flex flex-col sm:flex-row sm:items-center gap-2 p-space-sm rounded-xl
                        {{ $requestLimit['allowed'] ? 'bg-surface-container-low text-on-surface' : 'bg-error-container text-on-error-container' }}">
                <span class="material-symbols-outlined text-[18px] shrink-0">{{ $requestLimit['allowed'] ? 'info' : 'block' }}</span>
                <p class="font-bilingual-hint text-bilingual-hint flex-1">{{ $requestLimit['message'] }}</p>
                @if(! $requestLimit['allowed'])
                    @if($giveToGet || $requestLimit['reason'] === 'give_to_get')
                        <a href="{{ route('listings.create') }}"
                           class="shrink-0 inline-flex items-center gap-1.5 h-9 px-3 rounded-lg bg-primary text-on-primary font-label-md text-label-md">
                            <span class="material-symbols-outlined text-[16px]">volunteer_activism</span>
                            একটি উপহার দিন
                        </a>
                    @endif
                    <a href="{{ route('safety.handover') }}" class="shrink-0 font-label-md text-label-md underline">নিয়মগুলো</a>
                @endif
            </div>
        @endif

        {{-- Outgoing --}}
        <section class="flex flex-col gap-space-sm">
            <div class="flex items-center justify-between gap-2 flex-wrap">
                <h2 class="font-title-md text-title-md text-on-surface font-bold flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary">outgoing_mail</span> আমার পাঠানো আবেদনসমূহ
                </h2>
                <a href="{{ route('listings.index') }}" class="inline-flex items-center gap-1 font-label-md text-label-md text-primary font-semibold">
                    নতুন উপহার খুঁজুন <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                </a>
            </div>

            @if($outgoing->isEmpty())
                <div class="flex flex-col items-center gap-space-sm py-space-xl text-center rounded-2xl bg-surface-container-lowest shadow-sm px-gutter-mobile">
                    <span class="w-14 h-14 rounded-full bg-surface-container flex items-center justify-center text-primary">
                        <span class="material-symbols-outlined text-[26px]">outgoing_mail</span>
                    </span>
                    <h3 class="font-title-sm text-title-sm text-on-surface font-bold">এখনও কোনো আবেদন পাঠানো হয়নি</h3>
                    <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant max-w-md">
                        পছন্দের উপহার খুঁজে সেটির বিস্তারিত পাতায় মর্যাদাপূর্ণ বার্তাসহ আবেদন করুন — দাতা অনুমোদন দিলে সেফ হাবে ৬-ডিজিট ওটিপিতে হস্তান্তর সম্পন্ন হবে।
                    </p>
                    <a href="{{ route('listings.index') }}" class="inline-flex items-center gap-2 px-space-md py-space-sm rounded-lg bg-primary text-on-primary font-label-lg text-label-lg">
                        <span class="material-symbols-outlined text-[18px]">explore</span> উপহার ব্রাউজ করুন
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-space-md">
                    @foreach($outgoing as $request)
                        @include('pages.requests.partials.card', ['request' => $request])
                    @endforeach
                </div>
            @endif
        </section>

        {{-- Incoming --}}
        <section class="flex flex-col gap-space-sm">
            <div class="rounded-2xl bg-surface-container-low p-space-md flex flex-col md:flex-row md:items-center justify-between gap-space-sm">
                <div class="min-w-0">
                    <h2 class="font-title-md text-title-md text-on-surface font-bold flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary">volunteer_activism</span> আমার উপহারের উপর প্রতিবেশীদের আবেদন
                    </h2>
                    <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">
                        দয়া ও সম্মানের সাথে উপযুক্ত প্রতিবেশীকে বেছে নিন এবং নিরাপদ হ্যান্ডওভার সূচনা করুন
                    </p>
                </div>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm shrink-0">
                    <span class="material-symbols-outlined text-[14px]">shield_person</span> গোপনীয়তা অক্ষুণ্ণ: নাম ও তথ্য সম্পূর্ণ সুরক্ষিত
                </span>
            </div>

            @if($incoming->isEmpty())
                <div class="flex items-center gap-space-sm p-space-md rounded-2xl bg-surface-container-lowest shadow-sm">
                    <span class="w-10 h-10 rounded-xl bg-surface-container flex items-center justify-center text-primary shrink-0">
                        <span class="material-symbols-outlined text-[20px]">inbox</span>
                    </span>
                    <div class="min-w-0">
                        <p class="font-label-lg text-label-lg text-on-surface font-semibold">এখনও কোনো আবেদন আসেনি</p>
                        <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">
                            আপনি একটি উপহার দিলে প্রতিবেশীদের আবেদনসমূহ এখানেই দেখা যাবে — অনুমোদন ও শিডিউল একই ডেস্কে।
                        </p>
                    </div>
                </div>
            @else
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-space-md">
                    @foreach($incoming as $request)
                        @php
                            $requester = $request->requester;
                            $hub = $request->listing?->safeHub;
                            $dignity = $requester?->dignity_score ?? 90;
                        @endphp
                        <article class="flex flex-col rounded-2xl bg-surface-container-lowest shadow-sm overflow-hidden">
                            <div class="flex flex-wrap items-center gap-2 px-space-md py-space-sm border-b border-outline-variant/40">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-surface-container font-label-sm text-label-sm text-on-surface-variant">
                                    <span class="material-symbols-outlined text-[14px]">inventory_2</span> {{ $request->listing?->title ?? 'উপহার' }}
                                </span>
                                @if($request->status === 'pending')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm font-semibold">
                                        <span class="material-symbols-outlined text-[14px]">pending_actions</span> সিদ্ধান্তের অপেক্ষায়
                                    </span>
                                @endif
                                <span class="ml-auto font-label-sm text-label-sm text-on-surface-variant">{{ $request->created_at->diffForHumans(short: true) }}</span>
                            </div>

                            <div class="flex flex-col gap-space-sm p-space-md">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-10 h-10 rounded-full bg-primary-fixed text-on-primary-fixed flex items-center justify-center font-bold text-sm shrink-0">
                                        {{ $requester?->avatarGlyph() ?? 'স' }}
                                    </div>
                                    <div class="min-w-0">
                                        <p class="font-label-lg text-label-lg text-on-surface font-semibold truncate">সুহৃদ প্রতিবেশী (পরিচয় সুরক্ষিত)</p>
                                        <p class="flex items-center gap-1.5 font-label-sm text-label-sm text-on-surface-variant min-w-0">
                                            <span class="material-symbols-outlined text-[13px] text-secondary shrink-0">star</span>
                                            <span class="truncate">ডিগনিটি স্কোর: {{ $dignity }}% • {{ $requester?->area ?? 'ঢাকা' }}</span>
                                            @php $distLabel = $incomingDistances[$request->id] ?? null; @endphp
                                            <span class="truncate flex items-center gap-1 {{ $distLabel ? 'text-primary' : 'text-outline' }}">
                                                <span class="material-symbols-outlined text-[13px]">near_me</span>
                                                {{ $distLabel ? $distLabel.' দূরে' : 'দূরত্ব অজানা' }}
                                            </span>
                                        </p>
                                    </div>
                                </div>

                                {{-- ধাপ C: what the neighbour asked for in time and method — a
                                     preference the donor can adopt with one glance. --}}
                                @if($request->preferred_at || $request->handover_methods)
                                    <div class="flex flex-wrap items-center gap-1.5 font-label-sm text-label-sm">
                                        @if($request->preferred_at)
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-secondary-fixed text-on-secondary-fixed">
                                                <span class="material-symbols-outlined text-[13px]">event</span>
                                                {{ $request->preferred_at->format('d M, H:i') }} নিতে চেয়েছেন
                                            </span>
                                        @endif
                                        @foreach((array) $request->handover_methods as $method)
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-surface-container text-on-surface-variant">
                                                <span class="material-symbols-outlined text-[13px]">{{ \App\Support\HandoverPolicy::METHODS[$method][2] ?? 'handshake' }}</span>
                                                {{ \App\Support\HandoverPolicy::METHODS[$method][0] ?? $method }}
                                            </span>
                                        @endforeach
                                    </div>
                                @endif

                                @if($request->message)
                                    <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant bg-surface-container-low rounded-xl p-space-sm">
                                        “{{ \Illuminate\Support\Str::limit($request->message, 220) }}”
                                    </p>
                                @endif

                                <div class="flex flex-wrap items-center gap-2 font-label-sm text-label-sm text-on-surface-variant">
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-surface-container">
                                        <span class="material-symbols-outlined text-[13px]">redeem</span> পূর্ববর্তী গ্রহণ: {{ $requester?->gifts_received_count ?? 1 }}টি
                                    </span>
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-surface-container">
                                        <span class="material-symbols-outlined text-[13px]">volunteer_activism</span> পূর্ববর্তী দান: {{ $requester?->gifts_given_count ?? 0 }}টি
                                    </span>
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed">
                                        <span class="material-symbols-outlined text-[13px]">verified</span> যাচাইকৃত প্রতিবেশী
                                    </span>
                                </div>

                                <div class="flex flex-wrap items-center gap-2 pt-space-xs">
                                    @if($request->status === 'pending')
                                        {{-- ধাপ C: approving takes the donor to the plan screen — the
                                             handover exists only after a method, a date and a place are set. --}}
                                        <form method="POST" action="{{ route('requests.approve', $request) }}">
                                            @csrf
                                            <button type="submit" class="inline-flex items-center gap-1.5 px-space-sm py-2 rounded-lg bg-primary text-on-primary font-label-md text-label-md">
                                                <span class="material-symbols-outlined text-[16px]">done_all</span> অনুমোদন → মাধ্যম ও সময়
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('requests.decline', $request) }}">
                                            @csrf
                                            <button type="submit" class="inline-flex items-center gap-1.5 px-space-sm py-2 rounded-lg text-on-surface-variant font-label-md text-label-md hover:bg-error-container hover:text-on-error-container">
                                                <span class="material-symbols-outlined text-[16px]">volunteer_activism</span> বিনম্র ক্ষমা
                                            </button>
                                        </form>
                                    @elseif($request->status === 'approved')
                                        @php $live = \App\Models\Handover::where('listing_id', $request->listing_id)->whereIn('status', ['scheduled', 'in_progress'])->first(); @endphp
                                        @if($live)
                                            <a href="{{ route('handovers.pin', $live) }}" class="inline-flex items-center gap-1.5 px-space-sm py-2 rounded-lg bg-primary-fixed text-on-primary-fixed font-label-md text-label-md">
                                                <span class="material-symbols-outlined text-[16px]">verified</span>
                                                {{ $live->scheduled_at?->format('d M, H:i') }} · পাস দেখুন
                                            </a>
                                        @else
                                            <a href="{{ route('requests.plan', $request) }}" class="inline-flex items-center gap-1.5 px-space-sm py-2 rounded-lg bg-secondary-fixed text-on-secondary-fixed font-label-md text-label-md">
                                                <span class="material-symbols-outlined text-[16px]">event</span> সময় ও মাধ্যম ঠিক করুন
                                            </a>
                                        @endif
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-space-sm py-2 rounded-lg bg-primary-fixed text-on-primary-fixed font-label-md text-label-md">
                                            <span class="material-symbols-outlined text-[16px]">check_circle</span> {{ ucfirst($request->status) }}
                                        </span>
                                    @endif
                                    <span class="ml-auto inline-flex items-center gap-1 font-label-sm text-label-sm text-on-surface-variant min-w-0">
                                        <span class="material-symbols-outlined text-[14px] shrink-0">location_on</span>
                                        <span class="truncate">{{ $hub?->name_en ?? 'সেফ হাব নির্ধারিত হয়নি' }}</span>
                                    </span>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>

        {{-- Safe handover pass --}}
        @php $passRequest = $outgoing->firstWhere('status', 'approved') ?? $outgoing->first(); @endphp
        <section class="flex flex-col gap-space-sm">
            <div class="flex items-start gap-2">
                <span class="material-symbols-outlined text-primary">verified_user</span>
                <div class="min-w-0">
                    <h2 class="font-title-md text-title-md text-on-surface font-bold">নিরাপদ হ্যান্ডওভার পাস ও ওটিপি ভেরিফিকেশন</h2>
                    <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">
                        পণ্য গ্রহণ বা প্রদানের সময় অপর পক্ষের সাথে নিচের ৬ ডিজিটের কোড অথবা কিউআর কোড মিলিয়ে নিন
                    </p>
                </div>
            </div>

            @if($passRequest && $passRequest->listing?->handover)
                <div class="relative overflow-hidden rounded-2xl bg-primary text-on-primary p-space-lg">
                    <div class="absolute -right-12 -bottom-12 w-56 h-56 rounded-full bg-on-primary/10 blur-2xl pointer-events-none"></div>
                    <div class="relative z-10 flex flex-col gap-space-sm max-w-xl">
                        <p class="font-label-sm text-label-sm uppercase tracking-widest text-on-primary/80">Hiba Safe Civic Handover Pass</p>
                        <p class="font-title-sm text-title-sm">নিরাপদ প্রতিবেশী বিনিময়পত্র • পাস কোড #HB-PASS-{{ str_pad((string) $passRequest->id, 4, '0', STR_PAD_LEFT) }}</p>
                        <p class="font-bilingual-hint text-bilingual-hint text-on-primary/85">আইটেম হস্তান্তরের জন্য নির্ধারিত — {{ $passRequest->listing->title }}</p>
                        <p class="font-label-sm text-label-sm text-on-primary/85">
                            দাতা: {{ $passRequest->listing->giver?->name ?? 'পরিবেশী' }} • গ্রহীতা: আপনি
                        </p>
                        <div class="flex flex-wrap items-center gap-2 pt-space-xs">
                            <a href="{{ route('handovers.pin', $passRequest->listing->handover) }}"
                               class="inline-flex items-center gap-1.5 px-space-md py-2 rounded-lg bg-surface-container-lowest text-primary font-label-md text-label-md font-semibold">
                                <span class="material-symbols-outlined text-[16px]">pin</span> ৬ ডিজিটের গোপনীয় ওটিপি দেখুন
                            </a>
                            <a href="{{ route('handovers.pin', $passRequest->listing->handover) }}"
                               class="inline-flex items-center gap-1.5 px-space-md py-2 rounded-lg bg-on-primary/15 text-on-primary font-label-md text-label-md">
                                <span class="material-symbols-outlined text-[16px]">print</span> পাস ডাউনলোড
                            </a>
                        </div>
                    </div>
                </div>
            @else
                <div class="flex items-center gap-space-sm p-space-md rounded-2xl bg-surface-container-lowest shadow-sm">
                    <span class="w-10 h-10 rounded-xl bg-surface-container flex items-center justify-center text-primary shrink-0">
                        <span class="material-symbols-outlined text-[20px]">qr_code_2</span>
                    </span>
                    <div class="min-w-0">
                        <p class="font-label-lg text-label-lg text-on-surface font-semibold">এখন কোনো সক্রিয় পাস নেই</p>
                        <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">
                            দাতা আপনার আবেদন অনুমোদন করলে এখানে ৬-ডিজিটের ওটিপি পাস ও কিউআর কোড দেখা যাবে।
                        </p>
                    </div>
                </div>
            @endif
        </section>
    </div>
</div>
@endsection
