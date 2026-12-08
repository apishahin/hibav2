@extends('layouts.app')

@section('title', 'বার্তা · Messages · Hiba')

@section('content')
@php
    $tabs = [['all', 'সব', $counts['all']], ['live', 'চলমান হস্তান্তর', $counts['live']], ['completed', 'সম্পন্ন', $counts['completed']]];
    $activeTab = $active?->status === 'handover_live' ? 'live' : ($active?->status === 'completed' ? 'completed' : 'all');
@endphp

<div class="w-full max-w-[1280px] mx-auto px-margin py-space-lg pb-[calc(5.5rem+env(safe-area-inset-bottom))] lg:pb-space-lg">
    @if(session('status'))
        <div class="mb-space-md rounded-lg bg-primary-fixed text-on-primary-fixed px-space-md py-space-sm font-body-sm text-body-sm">{{ session('status') }}</div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter items-start">

        {{-- ───────────────────────────── conversation list ───────────────────────────── --}}
        <aside id="conversation-pane" class="lg:col-span-4 bg-surface-container-lowest rounded-xl shadow-sm overflow-hidden flex flex-col {{ $active ? 'hidden lg:flex' : 'flex' }}">
            <div class="p-space-md flex flex-col gap-space-sm border-b border-outline-variant/40">
                <div class="flex items-center justify-between gap-space-sm">
                    <h1 class="font-title-md text-title-md text-on-surface">বার্তা <span class="font-body-sm text-body-sm text-on-surface-variant font-normal">/ Messages</span></h1>
                    <span class="inline-flex items-center px-space-xs py-[2px] rounded-full bg-surface-container-high text-on-surface-variant font-label-sm text-label-sm">{{ $counts['all'] }}</span>
                </div>

                <div class="relative flex items-center">
                    <span class="material-symbols-outlined text-[18px] text-outline absolute left-space-sm pointer-events-none">search</span>
                    <input id="conversation-search" type="search" autocomplete="off"
                           class="w-full h-10 pl-9 pr-space-sm rounded-lg bg-surface-container-low text-body-sm font-body-sm text-on-surface placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary/20"
                           placeholder="কোন প্রতিবেশী বা উপহার…">
                </div>

                {{-- Tabs filter the list in place; no reload, no page that pretends to filter. --}}
                <div class="flex items-center gap-space-xs overflow-x-auto" role="tablist">
                    @foreach($tabs as [$key, $label, $count])
                        <button type="button" role="tab" data-filter="{{ $key }}"
                                aria-selected="{{ $activeTab === $key ? 'true' : 'false' }}"
                                class="filter-tab px-space-sm py-space-xs rounded-full font-label-sm text-label-sm whitespace-nowrap transition-colors {{ $activeTab === $key ? 'bg-primary text-on-primary' : 'bg-surface-container-low text-on-surface-variant hover:bg-surface-container-high' }}">{{ $label }} ({{ $count }})</button>
                    @endforeach
                </div>
            </div>

            <div id="conversation-list" class="flex flex-col divide-y divide-outline-variant/30 max-h-[70vh] overflow-y-auto">
                @forelse($conversations as $conv)
                    @php
                        $peer = $conv->counterpartFor($user);   // $other is the open thread's peer; don't reuse the name
                        $isActive = $active && $active->id === $conv->id;
                        $live = $conv->status === 'handover_live';
                        $unread = $conv->unreadFor($user);
                    @endphp
                    <a href="{{ route('messages.show', $conv) }}"
                       class="conversation-item p-space-sm flex items-start gap-space-sm transition-colors {{ $isActive ? 'bg-primary-fixed/40' : 'hover:bg-surface-container-low/70' }}"
                       data-status="{{ $live ? 'live' : ($conv->status === 'completed' ? 'completed' : 'pending') }}"
                       data-search="{{ mb_strtolower($peer->name.' '.$conv->listing?->title.' '.$conv->snippet) }}">
                        <span class="w-10 h-10 shrink-0 rounded-full bg-secondary-fixed text-on-secondary-fixed font-title-sm text-title-sm flex items-center justify-center relative">
                            {{ $peer->avatarGlyph() }}
                            @if($live)
                                <span class="absolute -bottom-0.5 -right-0.5 w-2.5 h-2.5 rounded-full bg-primary ring-2 ring-surface-container-lowest"></span>
                            @endif
                        </span>
                        <span class="flex-1 min-w-0">
                            <span class="flex items-center justify-between gap-space-xs">
                                <span class="font-label-lg text-label-lg text-on-surface truncate">{{ $peer->name }}</span>
                                <span class="font-label-sm text-label-sm text-on-surface-variant shrink-0">{{ ($conv->last_message_at ?? $conv->updated_at)?->diffForHumans(short: true) }}</span>
                            </span>
                            <span class="block font-body-sm text-body-sm text-primary truncate">{{ $conv->listing?->title }}</span>
                            <span class="block font-body-sm text-body-sm text-on-surface-variant truncate mt-[2px]">{{ $conv->snippet ?: 'সালাম দিয়ে কথাটা শুরু করুন' }}</span>
                            @if($unread > 0)
                                <span class="inline-flex mt-space-xs items-center px-1.5 py-[1px] rounded-full bg-secondary-container text-on-secondary font-label-sm text-[10px] font-bold">{{ $unread }} নতুন</span>
                            @endif
                        </span>
                    </a>
                @empty
                    <p class="p-space-md font-body-sm text-body-sm text-on-surface-variant text-center">
                        এখনো কোনো কথাবার্তা নেই — কোনো উপহারে অনুরোধ পাঠালে এখানে শুরু হবে।
                    </p>
                @endforelse
                <p id="conversation-empty" class="hidden p-space-md font-body-sm text-body-sm text-on-surface-variant text-center">এই ছাঁকনিতে কিছু নেই।</p>
            </div>
        </aside>

        {{-- ───────────────────────────── the thread ───────────────────────────── --}}
        @if($active)
            <section id="thread-pane" class="lg:col-span-5 bg-surface-container-lowest rounded-xl shadow-sm flex flex-col overflow-hidden">
                <div class="p-space-md flex items-center gap-space-sm border-b border-outline-variant/40">
                    <a href="{{ route('messages.index', ['lean' => 1]) }}" class="lg:hidden w-9 h-9 rounded-lg bg-surface-container-low flex items-center justify-center shrink-0" aria-label="তালিকায় ফিরুন">
                        <span class="material-symbols-outlined text-[20px]">arrow_back</span>
                    </a>
                    <span class="w-11 h-11 rounded-full bg-primary-container text-on-primary font-title-md text-title-md flex items-center justify-center shrink-0">{{ $other?->avatarGlyph() }}</span>
                    <div class="min-w-0 flex-1">
                        <h2 class="font-title-sm text-title-sm text-on-surface truncate">{{ $other?->name }}</h2>
                        <p class="font-body-sm text-body-sm text-on-surface-variant truncate">
                            {!! $other?->trustLine() ?? $other?->area !!}
                            @if($awaiting) · <span class="text-primary">{{ $awaiting }}</span> @endif
                        </p>
                    </div>
                </div>

                <div class="px-space-md py-space-sm bg-surface-container-low flex items-center gap-space-sm">
                    <img src="{{ $active->listing?->primaryPhoto() }}" alt="" class="w-8 h-8 rounded object-cover shrink-0">
                    <a href="{{ $active->listing ? route('listings.show', $active->listing) : '#' }}" class="font-label-md text-label-md text-on-surface truncate hover:underline flex-1">{{ $active->listing?->title }}</a>
                    <span class="material-symbols-outlined text-[16px] text-outline shrink-0">open_in_new</span>
                </div>

                <div class="px-space-md py-space-sm bg-primary-fixed/30 flex items-start gap-space-sm">
                    <span class="material-symbols-outlined text-[16px] text-primary shrink-0 mt-[2px]">lock</span>
                    <p class="font-body-sm text-body-sm text-on-primary-fixed">ফোন নম্বর, ঠিকানা, ব্যাংকের তথ্য স্বয়ংক্রিয়ভাবে আড়ালে থাকে। দেখা করুন কেবল প্রকাশ্য জায়গায়।</p>
                </div>

                <div id="chat-messages" class="p-space-md flex flex-col gap-space-md bg-surface/50 min-h-[320px] max-h-[52vh] overflow-y-auto">
                    @forelse($messages as $message)
                        @php $mine = $message->sender_id === $user->id; @endphp
                        <div class="flex items-end gap-space-xs {{ $mine ? 'justify-end' : 'justify-start' }}" data-msg="{{ $message->id }}">
                            @unless($mine)
                                <span class="w-6 h-6 rounded-full bg-primary-container text-on-primary font-label-sm text-[10px] flex items-center justify-center shrink-0">{{ $message->sender->avatarGlyph() }}</span>
                            @endunless
                            <div class="flex flex-col {{ $mine ? 'items-end' : 'items-start' }} max-w-[80%]">
                                <div class="group relative {{ $mine ? 'bg-primary-container text-on-primary rounded-br-sm' : 'bg-surface-container-lowest text-on-surface rounded-bl-sm shadow-sm' }} px-space-md py-space-sm rounded-2xl">
                                    <p class="font-body-sm text-body-sm leading-relaxed whitespace-pre-line">{{ $message->body }}</p>
                                    @if(\App\Support\Threads::canDelete($message, $user))
                                        <form method="POST" action="{{ route('messages.destroy', [$active, $message]) }}" class="mt-1">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-[11px] underline opacity-60 hover:opacity-100">মুছুন</button>
                                        </form>
                                    @endif
                                </div>
                                <span class="font-body-sm text-[10px] text-on-surface-variant mt-1">
                                    {{ $mine ? 'আপনি' : $message->sender->name }} · {{ $message->created_at->format('g:i A') }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <p class="font-body-sm text-body-sm text-on-surface-variant text-center py-space-lg">এই কথাবার্তায় এখনো কোনো বার্তা নেই — সালাম দিয়ে শুরু করুন।</p>
                    @endforelse
                </div>

                <form method="POST" action="{{ route('messages.store', $active) }}" class="p-space-md flex flex-col gap-space-sm border-t border-outline-variant/40">
                    @csrf
                    <div class="flex items-center gap-space-xs overflow-x-auto">
                        <button type="submit" name="body" value="আমি আসছি — I'm on my way" class="quick-reply px-space-sm py-space-xs rounded-full bg-surface-container-low hover:bg-primary-fixed font-label-sm text-label-sm whitespace-nowrap transition-colors">আমি আসছি</button>
                        <button type="submit" name="body" value="নিরাপদ হাব-এ পৌঁছেছি — Reached the safe hub" class="quick-reply px-space-sm py-space-xs rounded-full bg-surface-container-low hover:bg-primary-fixed font-label-sm text-label-sm whitespace-nowrap transition-colors">হাবে পৌঁছেছি</button>
                        <button type="submit" name="body" value="১০ মিনিট দেরি হচ্ছে — Running 10 minutes late" class="quick-reply px-space-sm py-space-xs rounded-full bg-surface-container-low hover:bg-primary-fixed font-label-sm text-label-sm whitespace-nowrap transition-colors">১০ মিনিট দেরি</button>
                    </div>
                    <div class="flex items-end gap-space-sm">
                        <textarea name="body" rows="1" required maxlength="1000" id="chat-input"
                                  class="flex-1 px-space-md py-space-sm rounded-lg bg-surface-container-low text-on-surface font-body-md text-body-md placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary/20 resize-none"
                                  placeholder="{{ $other?->name }} কে সম্মানের সাথে লিখুন…"></textarea>
                        <button type="submit" class="h-11 px-space-md rounded-lg bg-primary hover:bg-primary-container text-on-primary font-label-lg text-label-lg inline-flex items-center gap-space-xs shrink-0 transition-colors">
                            পাঠান <span class="material-symbols-outlined text-[18px]">send</span>
                        </button>
                    </div>
                    @error('body') <p class="font-body-sm text-body-sm text-error">{{ $message }}</p> @enderror
                </form>
            </section>
        @else
            <section class="hidden lg:flex lg:col-span-5 items-center justify-center bg-surface-container-lowest rounded-xl shadow-sm p-space-lg min-h-[320px]">
                <p class="font-body-md text-body-md text-on-surface-variant text-center">বাঁ দিকের তালিকা থেকে একজন প্রতিবেশী বেছে নিন।</p>
            </section>
        @endif

        {{-- ───────────────────────────── what is really arranged ───────────────────────────── --}}
        <aside class="lg:col-span-3 flex flex-col gap-space-md {{ $active ? '' : 'hidden lg:flex' }}">
            <div class="bg-surface-container-lowest rounded-xl shadow-sm p-space-md flex flex-col gap-space-sm">
                @if($handover)
                    <div class="flex items-center justify-between gap-space-xs">
                        <span class="font-label-sm text-label-sm text-primary uppercase tracking-wider font-semibold">চলমান হস্তান্তর</span>
                        <span class="w-2 h-2 rounded-full bg-primary"></span>
                    </div>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">
                        {{ $handover->hasChosenMethod() ? $handover->methodLabel() : \App\Support\Handovers::offerLabel($handover) }}
                        · {{ $handover->scheduled_at?->format('d M, H:i') }}
                    </p>
                    <div class="grid grid-cols-6 gap-1">
                        @foreach(str_split((string) $handover->verification_pin) as $digit)
                            <span class="h-11 rounded-lg bg-surface-container-low flex items-center justify-center font-headline-sm text-headline-sm text-primary font-bold" aria-hidden="true">{{ $digit }}</span>
                        @endforeach
                    </div>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">মিলিত হওয়ার সময় এই কোডটি দেখান — দুজনের যাচাই ছাড়া হস্তান্তর বন্ধ হয় না।</p>
                    <a href="{{ route('handovers.pin', $handover) }}" class="w-full py-space-sm rounded-lg bg-primary hover:bg-primary-container text-on-primary font-label-lg text-label-lg flex items-center justify-center gap-space-xs">
                        <span class="material-symbols-outlined text-[18px]">verified</span> কোড ও নির্দেশনা
                    </a>
                    <a href="{{ route('handovers.reschedule', $handover) }}" class="w-full py-space-xs rounded-lg bg-surface-container-low hover:bg-surface-container-high text-primary font-label-lg text-label-lg text-center">সময় বদলান / বাতিল</a>
                @else
                    <p class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider font-semibold">হস্তান্তর</p>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">এই উপহারের কোনো হস্তান্তর এখনো নির্ধারিত হয়নি। দাতা অনুমোদন করে মাধ্যম ও সময় ঠিক করলে এখানে কোড ও ঠিকানা আসবে।</p>
                    <a href="{{ route('messages.index') }}" class="font-label-md text-label-md text-primary hover:underline">সব কথাবার্তা দেখুন</a>
                @endif
            </div>

            @if($meetup)
                <div class="bg-surface-container-lowest rounded-xl shadow-sm p-space-md flex flex-col gap-space-sm">
                    <div class="flex items-center gap-space-xs">
                        <span class="material-symbols-outlined text-[18px] text-primary">pin_drop</span>
                        <h3 class="font-title-sm text-title-sm text-on-surface">মিলিত হওয়ার জায়গা</h3>
                    </div>
                    <p class="font-label-lg text-label-lg text-on-surface">{{ $meetup['label'] }}</p>
                    @if($meetup['detail'])
                        <p class="font-body-sm text-body-sm text-on-surface-variant">{{ $meetup['detail'] }}</p>
                    @endif
                    @if($meetup['at'])
                        <p class="font-body-sm text-body-sm text-on-surface-variant">{{ $meetup['at']->format('d M Y, g:i A') }}</p>
                    @endif
                    @if($meetup['map'])
                        <a href="{{ $meetup['map'] }}" class="w-full py-space-xs rounded-lg bg-surface-container-low hover:bg-surface-container-high text-primary font-label-lg text-label-lg text-center">হাবের বিবরণ</a>
                    @endif
                </div>
            @endif

            <div class="bg-surface-container-low rounded-xl p-space-md flex flex-col gap-space-xs">
                <p class="font-body-sm text-body-sm text-on-surface-variant">কথাবার্তায় সমস্যা হচ্ছে, বা কেউ চাপ দিচ্ছে?</p>
                <a href="{{ route('safety.index') }}" class="font-label-md text-label-md text-primary hover:underline inline-flex items-center gap-1">
                    কমিউনিটি স্টুয়ার্ডের সাথে কথা বলুন <span class="material-symbols-outlined text-[14px]">arrow_forward</span>
                </a>
            </div>
        </aside>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Two things this page does, both local: filter the list, and search it. Nothing is claimed
// that a reload would take back.
(function () {
  const list = document.getElementById('conversation-list');
  const items = () => Array.from(document.querySelectorAll('.conversation-item'));
  const search = document.getElementById('conversation-search');
  const empty = document.getElementById('conversation-empty');
  let filter = new URLSearchParams(location.search).get('filter') || null;

  // Start on the tab that matches the open thread.
  const wanted = @json($activeTab);
  document.querySelectorAll('.filter-tab').forEach(t => {
    const on = t.dataset.filter === (filter || wanted);
    t.setAttribute('aria-selected', on ? 'true' : 'false');
    t.classList.toggle('bg-primary', on);
    t.classList.toggle('text-on-primary', on);
    t.classList.toggle('bg-surface-container-low', !on);
    t.classList.toggle('text-on-surface-variant', !on);
  });

  function apply() {
    const q = (search?.value || '').trim().toLowerCase();
    let shown = 0;
    items().forEach(el => {
      const statusOk = !filter || filter === 'all' || el.dataset.status === filter;
      const textOk = !q || (el.dataset.search || '').includes(q);
      const show = statusOk && textOk;
      el.style.display = show ? '' : 'none';
      if (show) shown++;
    });
    if (empty) empty.classList.toggle('hidden', shown !== 0);
  }

  document.querySelectorAll('.filter-tab').forEach(tab => {
    tab.addEventListener('click', () => {
      filter = tab.dataset.filter;
      document.querySelectorAll('.filter-tab').forEach(t => {
        const on = t === tab;
        t.setAttribute('aria-selected', on ? 'true' : 'false');
        t.classList.toggle('bg-primary', on);
        t.classList.toggle('text-on-primary', on);
        t.classList.toggle('bg-surface-container-low', !on);
        t.classList.toggle('text-on-surface-variant', !on);
      });
      apply();
    });
  });

  search?.addEventListener('input', apply);

  // Keep the thread scrolled to the newest message.
  const chat = document.getElementById('chat-messages');
  if (chat) chat.scrollTop = chat.scrollHeight;

  // Grow the composer with its text instead of hiding the line the member is writing.
  const input = document.getElementById('chat-input');
  input?.addEventListener('input', () => {
    input.style.height = 'auto';
    input.style.height = Math.min(input.scrollHeight, 140) + 'px';
  });
})();
</script>
@endpush
