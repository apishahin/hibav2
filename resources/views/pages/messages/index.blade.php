@extends('layouts.app')

@section('title', 'Messages · Hiba')

@section('content')
<div class="flex flex-col w-full">
<div class="max-w-[1280px] w-full mx-auto px-margin py-space-lg">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter items-start">
<!-- Left Pane: Active Conversations List (~300px / 3 cols on 12-col grid) -->
<aside class="lg:col-span-3 bg-surface-container-lowest rounded-xl shadow-sm overflow-hidden flex flex-col">
<div class="p-space-md bg-surface-container-low/60 flex flex-col gap-space-sm">
<div class="flex items-center justify-between">
<h2 class="font-title-md text-title-md text-on-surface">Messages <span class="font-bilingual-hint text-bilingual-hint text-on-surface-variant font-normal">/ বার্তা</span></h2>
<span class="inline-flex items-center px-space-xs py-[2px] rounded-full bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm">4 Active</span>
</div>
<!-- Search Bar -->
<div class="relative flex items-center">
<span class="material-symbols-outlined text-[18px] text-outline absolute left-space-sm pointer-events-none">search</span>
<input class="w-full h-10 pl-9 pr-space-sm rounded-lg bg-surface-container-lowest text-body-sm font-body-sm text-on-surface placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary/20 shadow-sm" id="conversation-search" placeholder="Search neighbors or items..." type="text"/>
</div>
<!-- Filter Tabs -->
<div class="flex items-center gap-space-xs pt-space-xs overflow-x-auto">
<button class="filter-tab px-space-sm py-space-xs rounded-full bg-primary-container text-on-primary font-label-sm text-label-sm whitespace-nowrap transition-colors" data-filter="all" type="button">All (4)</button>
<button class="filter-tab px-space-sm py-space-xs rounded-full bg-surface-container-lowest text-on-surface-variant hover:bg-surface-container-high font-label-sm text-label-sm whitespace-nowrap transition-colors" data-filter="live" type="button">Handover Live (2)</button>
<button class="filter-tab px-space-sm py-space-xs rounded-full bg-surface-container-lowest text-on-surface-variant hover:bg-surface-container-high font-label-sm text-label-sm whitespace-nowrap transition-colors" data-filter="completed" type="button">Completed</button>
</div>
</div>
<!-- Conversation List Items (driven by the conversations table) -->
<div class="flex flex-col divide-y-0 p-space-xs gap-space-xs" id="conversation-list">
@forelse($conversations as $conv)
    @php
        $other = $conv->counterpartFor($user);
        $isActive = $active && $active->id === $conv->id;
        $live = $conv->status === 'handover_live';
        $badgeText = $conv->status_label ?: \Illuminate\Support\Str::headline($conv->status);
    @endphp
    <a href="{{ route('messages.show', $conv) }}"
       class="conversation-item w-full text-left p-space-sm rounded-lg transition-all flex items-start gap-space-sm relative overflow-hidden {{ $isActive ? 'bg-surface-container-low shadow-sm' : 'hover:bg-surface-container-low/70' }}"
       data-status="{{ $live ? 'live' : ($conv->status === 'completed' ? 'completed' : 'pending') }}">
        @if($isActive)
            <div class="absolute left-0 top-2 bottom-2 w-1 rounded-r-full bg-primary-container"></div>
        @endif

        <div class="relative shrink-0 ml-space-xs">
            <div class="w-10 h-10 rounded-full {{ $live ? 'bg-primary-container text-on-primary' : 'bg-secondary-fixed text-on-secondary-fixed' }} font-title-sm text-title-sm flex items-center justify-center">
                {{ $other->avatarGlyph() }}
            </div>
            @if($live)
                <span class="absolute bottom-0 right-0 w-2.5 h-2.5 rounded-full bg-primary ring-2 ring-surface-container-lowest"></span>
            @endif
        </div>

        <div class="flex-1 min-w-0">
            <div class="flex items-center justify-between gap-space-xs">
                <span class="font-label-lg text-label-lg text-on-surface truncate">{{ $other->name }}</span>
                <span class="font-label-sm text-label-sm text-on-surface-variant shrink-0">
                    {{ ($conv->last_message_at ?? $conv->updated_at)?->format('g:i A') }}
                </span>
            </div>
            <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant truncate">{{ $other->trust_label ?? $other->area }}</p>
            <p class="font-body-sm text-body-sm text-primary font-medium truncate mt-[2px]">{{ $conv->listing->title }}</p>
            <div class="mt-space-xs flex items-center gap-space-xs">
                <span class="inline-flex items-center gap-1 px-space-xs py-[2px] rounded-full {{ $live ? 'bg-primary-fixed text-on-primary-fixed' : 'bg-surface-container-high text-on-surface-variant' }} font-label-sm text-[10px]">
                    @if($live)
                        <span class="w-1.5 h-1.5 rounded-full bg-primary animate-pulse"></span>
                    @endif
                    {{ $badgeText }}
                </span>
                @if($conv->unreadFor($user) > 0)
                    <span class="font-label-sm text-[10px] font-bold px-1.5 py-[1px] rounded-full bg-secondary-container text-on-secondary">{{ $conv->unreadFor($user) }}</span>
                @endif
            </div>
            <p class="font-body-sm text-body-sm text-on-surface-variant truncate mt-space-xs">{{ $conv->snippet ?: 'Say salam to start the conversation' }}</p>
        </div>
    </a>
@empty
    <div class="p-space-md text-center">
        <p class="font-body-sm text-body-sm text-on-surface-variant">No conversations yet — send a request on a gift to start one.</p>
    </div>
@endforelse
</div>
</aside>

<!-- Center Pane: Encrypted Coordination Thread (6 cols on 12-col grid) -->
<section class="lg:col-span-6 bg-surface-container-lowest rounded-xl shadow-sm flex flex-col overflow-hidden">
<!-- Thread Header -->
<div class="p-space-md bg-surface-container-lowest flex flex-wrap items-center justify-between gap-space-sm shadow-[0_1px_4px_rgba(0,0,0,0.03)] z-10">
<div class="flex items-center gap-space-sm min-w-0">
<div class="w-11 h-11 rounded-full bg-primary-container text-on-primary font-title-md text-title-md flex items-center justify-center shrink-0">{{ $other?->avatarGlyph() ?? 'H' }}</div>
<div class="min-w-0">
<div class="flex items-center gap-space-xs flex-wrap">
<h1 class="font-title-md text-title-md text-on-surface truncate">{{ $other?->name ?? 'Neighbour' }}</h1>
<span class="inline-flex items-center gap-1 px-space-xs py-[2px] rounded-full bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[14px]" style="font-variation-settings: 'FILL' 1;">verified_user</span>
                  Safety Verified Neighbor
                </span>
</div>
<div class="flex items-center gap-space-xs mt-[2px]">
<img alt="A neat stack of colorful Bangladeshi NCTB Grade 9-10 textbooks tied together with a clean twine string resting on a warm wooden desk, soft natural daylight, warm emerald and cream " class="w-5 h-5 rounded object-cover shrink-0" data-alt="A neat stack of colorful Bangladeshi NCTB Grade 9-10 textbooks tied together with a clean twine string resting on a warm wooden desk, soft natural daylight, warm emerald and cream tones, photorealistic editorial style." src="/images/0220305397a5.jpg"/>
<span class="font-body-sm text-body-sm text-on-surface-variant truncate">Full Set Grade 9-10 NCTB Textbooks</span>
</div>
</div>
</div>
<a class="inline-flex items-center gap-space-xs px-space-sm py-space-xs rounded-lg bg-surface-container-low hover:bg-surface-container-high text-primary font-label-lg text-label-lg transition-colors shrink-0" data-path="browse-items" href="{{ route('listings.index') }}">
<span>View Listing</span>
<span class="material-symbols-outlined text-[16px]">open_in_new</span>
</a>
</div>
<!-- Privacy & Safety Banner -->
<div class="px-space-md py-space-sm bg-primary-fixed/40 flex items-center gap-space-sm">
<span class="material-symbols-outlined text-[18px] text-primary shrink-0">lock</span>
<p class="font-body-sm text-body-sm text-on-primary-fixed">
            Phone numbers, home addresses, and bank details are automatically concealed for your safety. Meet only at public landmarks.
          </p>
</div>
<!-- Message Bubbles Area -->
<div class="p-space-md flex flex-col gap-space-md bg-surface/50 min-h-[420px] max-h-[500px] overflow-y-auto" id="chat-messages">
<!-- Date Divider -->
<div class="flex items-center justify-center my-space-xs">
<span class="px-space-md py-[2px] rounded-full bg-surface-container text-on-surface-variant font-label-sm text-label-sm">Today</span>
</div>
<!-- Incoming Message (Fahim, 2:15 PM) -->
@foreach($messages as $message)
    @php $mine = $message->sender_id === $user->id; @endphp

    <div class="flex items-end gap-space-xs {{ $mine ? 'justify-end' : 'justify-start' }}">
        @unless($mine)
            <div class="w-6 h-6 rounded-full bg-primary-container text-on-primary font-label-sm text-[10px] flex items-center justify-center shrink-0">
                {{ $other?->avatarGlyph() }}
            </div>
        @endunless

        <div class="flex flex-col {{ $mine ? 'items-end' : 'items-start' }} max-w-[78%]">
            <div class="{{ $mine ? 'bg-primary-container text-on-primary rounded-br-sm' : 'bg-surface-container-lowest text-on-surface rounded-bl-sm shadow-sm' }} px-space-md py-space-sm rounded-2xl">
                <p class="font-body-sm text-body-sm leading-relaxed whitespace-pre-line">{{ $message->body }}</p>
            </div>
            <span class="font-bilingual-hint text-[10px] text-on-surface-variant mt-1">
                {{ $mine ? 'You' : $message->sender->name }} • {{ $message->created_at->format('g:i A') }}
            </span>
        </div>
    </div>
@endforeach

<form method="POST" action="{{ $active ? route('messages.store', $active) : '#' }}" class="flex flex-col gap-space-xs" id="chat-form">
@csrf
<div class="flex items-center gap-space-xs overflow-x-auto pb-1">
<button class="quick-reply px-space-sm py-space-xs rounded-full bg-surface-container-low hover:bg-primary-fixed text-on-surface hover:text-on-primary-fixed font-label-md text-label-md whitespace-nowrap transition-colors" type="submit" name="body" value="I'm on my way (আমি আসছি)">I'm on my way (আমি আসছি)</button>
<button class="quick-reply px-space-sm py-space-xs rounded-full bg-surface-container-low hover:bg-primary-fixed text-on-surface hover:text-on-primary-fixed font-label-md text-label-md whitespace-nowrap transition-colors" type="submit" name="body" value="Reached the landmark">Reached the landmark</button>
<button class="quick-reply px-space-sm py-space-xs rounded-full bg-surface-container-low hover:bg-primary-fixed text-on-surface hover:text-on-primary-fixed font-label-md text-label-md whitespace-nowrap transition-colors" type="submit" name="body" value="Running 10 mins late">Running 10 mins late</button>
</div>
<div class="flex items-center gap-space-sm">
<button class="w-11 h-11 rounded-lg bg-surface-container-low hover:bg-surface-container-high text-on-surface-variant flex items-center justify-center shrink-0 transition-colors" title="Attach photo" type="button">
<span class="material-symbols-outlined text-[20px]">add_photo_alternate</span>
</button>
<input class="flex-1 h-11 px-space-md rounded-lg bg-surface-container-low text-on-surface font-body-md text-body-md placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary/20" id="chat-input" placeholder="Write a respectful message to {{ $other?->name ?? 'your neighbour' }}... (বার্তা লিখুন)" type="text" name="body" required maxlength="1000"/>
<button class="h-11 px-space-md rounded-lg bg-primary-container hover:bg-primary text-on-primary font-label-lg text-label-lg inline-flex items-center gap-space-xs shrink-0 transition-colors shadow-sm" type="submit">
<span>Send</span>
<span class="material-symbols-outlined text-[18px]">send</span>
</button>
</div>
</form>
</div>
</section>
<!-- Right Pane: Live Handover & Safety Context (~320px / 3 cols on 12-col grid) -->
<aside class="lg:col-span-3 flex flex-col gap-space-md">
<!-- 6-Digit Handover OTP Card -->
<div class="bg-surface-container-lowest rounded-xl shadow-sm p-space-md flex flex-col gap-space-md">
<div class="flex items-center justify-between gap-space-xs">
<span class="font-label-sm text-label-sm text-primary uppercase tracking-wider font-semibold">Live Safe Handover</span>
<span class="w-2 h-2 rounded-full bg-primary animate-pulse"></span>
</div>
<p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant -mt-space-sm">আসন্ন সরাসরি হস্তান্তর</p>
<!-- 6-Digit PIN Display -->
<div class="grid grid-cols-6 gap-space-xs">@foreach(str_split($handover?->verification_pin ?? '724910') as $digit)
<div class="h-12 rounded-lg bg-surface-container-low flex items-center justify-center font-headline-sm text-headline-sm text-primary font-bold shadow-sm">{{ $digit }}</div>
@endforeach
</div>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">
            Show this code to Fahim upon physical delivery to close the handover.
          </p>
@if($handover)
<form method="GET" action="{{ route('handovers.pin', $handover) }}"><button class="w-full py-space-sm px-space-md rounded-lg bg-primary-container hover:bg-primary text-on-primary font-label-lg text-label-lg transition-colors shadow-sm flex items-center justify-center gap-space-xs" id="complete-handover-btn" type="submit">
<span class="material-symbols-outlined text-[18px]">check_circle</span>
<span>Mark Handover Complete</span>
</button>
</form>
@endif
</div>
<!-- Safe Meetup Landmark Card -->
<div class="bg-surface-container-lowest rounded-xl shadow-sm p-space-md flex flex-col gap-space-sm">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-[18px] text-primary" style="font-variation-settings: 'FILL' 1;">pin_drop</span>
<h3 class="font-title-sm text-title-sm text-on-surface">Safe Meetup Landmark</h3>
</div>
<div class="w-full h-32 rounded-lg bg-cover bg-center bg-surface-container-low" data-location="Rabindra Sarobar, Dhanmondi, Dhaka" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuCyhSWjI0SEPJHOfpxpIMrdDBB04Q3j9DAF3-0bUZhDxDMvv6pwdMFz7dtm6GFkVnZENpy8La3-0sYJZ0OsEpgZyw0IWxqevweAIPuMWiOow89Rbg2AvDMbJfLdqQw1jKVJ20leJyIcwSsWeIQ4K9RbiMyI6-hSfOXZdjCCh_V3i_uIAJJTjlql9v0ArqEARjDh3gg0jECIWJKKox55Z7YIaWiukcpAfkSGdsR9sLwt')"></div>
<div>
<p class="font-label-lg text-label-lg text-on-surface">{{ $active?->meetup_label ?? 'Rabindra Sarobar Main Gate' }}</p>
<p class="font-body-sm text-body-sm text-on-surface-variant">Open, well-lit public spot • 0.6 km away</p>
</div>
<button class="w-full py-space-xs px-space-md rounded-lg bg-surface-container-low hover:bg-surface-container-high text-primary font-label-lg text-label-lg transition-colors inline-flex items-center justify-center gap-space-xs" type="button">
<span class="material-symbols-outlined text-[18px]">directions</span>
<span>Get Directions</span>
</button>
</div>
<!-- Civic Trust & Mediation -->
<div class="bg-surface-container-low rounded-xl p-space-md flex flex-col gap-space-sm">
<div class="flex items-start gap-space-xs">
<span class="material-symbols-outlined text-[18px] text-secondary shrink-0 mt-[2px]">support_agent</span>
<p class="font-body-sm text-body-sm text-on-surface-variant">
              Need a mediator or having trouble reaching Fahim?
            </p>
</div>
<div class="flex flex-col gap-space-xs pt-1">
<a class="font-label-md text-label-md text-primary hover:underline inline-flex items-center gap-1" data-path="safety-and-handover" href="{{ route('safety.index') }}">
<span>Contact Community Steward</span>
<span class="material-symbols-outlined text-[14px]">arrow_forward</span>
</a>
<button class="text-left font-label-md text-label-md text-tertiary hover:underline" type="button">
              Cancel / Reschedule
            </button>
</div>
</div>
</aside>
</div>
</div>
@endsection
