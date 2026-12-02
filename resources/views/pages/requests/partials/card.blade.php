@props(['request'])

@php
    use Illuminate\Support\Str;

    $listing = $request->listing;
    $requester = $request->requester;
    $donor = $listing?->giver;
    $hub = $listing?->safeHub;
    $code = '#HB-'.str_pad((string) $request->id, 4, '0', STR_PAD_LEFT);
    $maskedPhone = $donor?->phone
        ? substr($donor->phone, 0, 5).'***'.substr($donor->phone, -3)
        : '০১৮***৭৭৬১';

    $state = match ($request->status) {
        'approved' => ['event_available', 'হ্যান্ডওভার নির্ধারিত (Scheduled)', 'bg-primary-fixed text-on-primary-fixed'],
        'completed' => ['task_alt', 'সম্পন্ন (Completed)', 'bg-primary text-on-primary'],
        'declined' => ['do_not_disturb_on', 'বিনম্রভাবে ফিরিয়ে দেওয়া হয়েছে', 'bg-surface-container-high text-on-surface-variant'],
        'withdrawn' => ['undo', 'প্রত্যাহৃত (Withdrawn)', 'bg-surface-container-high text-on-surface-variant'],
        default => ['hourglass_top', 'অপেক্ষমান (Pending Donor Review)', 'bg-secondary-fixed text-on-secondary-fixed'],
    };

    $category = $listing?->categoryLabel() ?? 'উপহার';
@endphp

<article class="flex flex-col rounded-2xl bg-surface-container-lowest shadow-sm overflow-hidden">
    <div class="flex flex-wrap items-center gap-2 px-space-md py-space-sm border-b border-outline-variant/40">
        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full {{ $state[2] }} font-label-sm text-label-sm font-semibold">
            <span class="material-symbols-outlined text-[14px]">{{ $state[0] }}</span> {{ $state[1] }}
        </span>
        <span class="font-label-sm text-label-sm text-on-surface-variant">আবেদন আইডি <span class="font-mono text-on-surface">{{ $code }}</span></span>
        <span class="ml-auto px-2 py-0.5 rounded-full bg-surface-container font-label-sm text-label-sm text-on-surface-variant truncate max-w-[45%]">{{ $category }}</span>
    </div>

    <div class="flex flex-col gap-space-sm p-space-md">
        <div class="flex items-start gap-space-sm">
            <div class="w-12 h-12 rounded-xl bg-surface-container overflow-hidden shrink-0">
                @if($listing)
                    <img alt="" src="{{ $listing->primaryPhoto() }}" alt="{{ $listing->title }}" class="w-full h-full object-cover"/>
                @else
                    <span class="w-full h-full flex items-center justify-center text-primary"><span class="material-symbols-outlined">inventory_2</span></span>
                @endif
            </div>
            <div class="min-w-0 flex-1">
                <h3 class="font-title-sm text-title-sm text-on-surface font-bold leading-snug">
                    @if($listing)
                        <a href="{{ route('listings.show', $listing) }}" class="hover:text-primary transition-colors">{{ $listing->title }}</a>
                    @else
                        উইশলিস্ট চাহিদা
                    @endif
                </h3>
                <p class="flex items-center gap-1 font-label-sm text-label-sm text-on-surface-variant truncate">
                    <span class="material-symbols-outlined text-[14px] text-primary shrink-0">volunteer_activism</span>
                    <span class="truncate">দাতা: {{ $donor?->name ?? 'পরিচয় সুরক্ষিত' }}{{ $donor?->trust_label ? ' • '.$donor->trust_label : ' • ভেরিফাইড প্রতিবেশী' }}</span>
                </p>
            </div>
        </div>

        <div class="flex flex-col gap-1.5 rounded-xl bg-surface-container-low p-space-sm">
            <p class="flex items-center gap-1.5 font-label-sm text-label-sm text-on-surface-variant min-w-0">
                <span class="material-symbols-outlined text-[15px] text-primary shrink-0">place</span>
                <span class="truncate">{{ $hub?->name_en ?? 'সেফ হাব নির্ধারিত হয়নি' }}{{ $hub?->address ? ' • '.$hub->address : '' }}</span>
            </p>
            <p class="flex items-center gap-1.5 font-label-sm text-label-sm text-on-surface-variant min-w-0">
                <span class="material-symbols-outlined text-[15px] text-primary shrink-0">schedule</span>
                <span class="truncate">
                    @if($request->status === 'approved')
                        হ্যান্ডওভার সময়সূচি সেফ হাব ডেস্কে নিশ্চিত হবে
                    @else
                        আবেদনকৃত: {{ $request->created_at->diffForHumans(short: true) }}
                    @endif
                </span>
            </p>
        </div>

        @if($request->message)
            <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant line-clamp-3">“{{ $request->message }}”</p>
        @endif

        <div class="flex flex-wrap items-center gap-2 pt-space-xs">
            @if($request->status === 'approved' && $listing?->handover)
                <a href="{{ route('handovers.pin', $listing->handover) }}"
                   class="inline-flex items-center gap-1.5 px-space-sm py-2 rounded-lg bg-primary text-on-primary font-label-md text-label-md">
                    <span class="material-symbols-outlined text-[16px]">qr_code_2</span> ওটিপি পাস দেখুন
                </a>
            @endif
            @if($listing?->giver && $listing->giver->id !== auth()->id())
                <a href="{{ route('messages.index') }}"
                   class="inline-flex items-center gap-1.5 px-space-sm py-2 rounded-lg bg-surface-container text-on-surface font-label-md text-label-md">
                    <span class="material-symbols-outlined text-[16px]">chat</span> সরাসরি চ্যাট
                </a>
            @endif
            @if(in_array($request->status, ['pending'], true))
                <form method="POST" action="{{ route('requests.withdraw', $request) }}">
                    @csrf
                    <button type="submit" class="inline-flex items-center gap-1.5 px-space-sm py-2 rounded-lg text-on-surface-variant font-label-md text-label-md hover:bg-error-container hover:text-on-error-container transition-colors">
                        <span class="material-symbols-outlined text-[16px]">undo</span> বাতিল করুন
                    </button>
                </form>
            @endif
            @if($request->status === 'approved')
                <span class="ml-auto inline-flex items-center gap-1 font-label-sm text-label-sm text-on-surface-variant">
                    <span class="material-symbols-outlined text-[14px]">shield_person</span> {{ $maskedPhone }}
                </span>
            @endif
        </div>
    </div>
</article>
