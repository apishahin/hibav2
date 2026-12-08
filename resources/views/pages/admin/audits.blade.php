@extends('layouts.admin')

@section('title', 'Audits · Hiba')

@section('content')
<div class="w-full">

    <x-admin.page-header
        :trail="['Overview', 'Audits']"
        title="Audit Trail"
        bn="অডিট লগ"
        description="Every change a steward made, newest first — who did it, what they changed, and what it was before.">
    </x-admin.page-header>

    {{-- Bangla primary, English as the hint line — the same rule as every other screen. --}}
    <p class="-mt-space-lg mb-space-md font-bilingual-hint text-bilingual-hint text-on-surface-variant">
        প্রতিটি স্টুয়ার্ড কাজ নতুন থেকে পুরোনো ক্রমে — কে করল, কী বদলাল, আর আগে কী ছিল।
    </p>

    {{-- ধাপ A5 — the screen used to be assembled from two side effects and covered two of the
         forty-four things a steward can do. These two numbers exist so "nothing happened today"
         and "nothing is being recorded" cannot look like the same blank page. --}}
    @if($missingTable)
        <div class="mb-space-md flex items-start gap-space-sm p-space-md rounded-xl bg-secondary-container/50 text-on-secondary-container">
            <span class="material-symbols-outlined text-[20px]">database</span>
            <div>
                <p class="font-label-lg text-label-lg font-semibold">অডিট টেবিল এখনো তৈরি হয়নি</p>
                <p class="font-body-sm text-body-sm mt-0.5">
                    The audit table is missing — run <code class="bg-surface-container-high px-1 rounded">php artisan migrate</code>.
                </p>
                {{-- Bangla first for the same information, as everywhere else: the English line is the
                     small hint, not the message. --}}
                <p class="font-bilingual-hint text-bilingual-hint mt-0.5">
                    মাইগ্রেশন চালানো পর্যন্ত কোনো স্টুয়ার্ডের কাজ লগে উঠছে না।
                </p>
                <p class="font-bilingual-hint text-bilingual-hint text-outline mt-0.5">
                    Until then no steward action is being recorded.
                </p>
            </div>
        </div>
    @else
        <div class="grid grid-cols-2 sm:grid-cols-2 gap-space-sm mb-space-md">
            <div class="rounded-xl bg-surface-container-lowest p-space-md shadow-sm">
                <p class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">আজ / Today</p>
                <p class="font-headline-sm text-headline-sm text-on-surface">{{ \App\Support\Lang::number($today) }}</p>
            </div>
            <div class="rounded-xl bg-surface-container-lowest p-space-md shadow-sm">
                <p class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">সর্বমোট / All time</p>
                <p class="font-headline-sm text-headline-sm text-on-surface">{{ \App\Support\Lang::number($total) }}</p>
            </div>
        </div>
    @endif

    <div class="rounded-xl bg-surface-container-lowest shadow-sm overflow-hidden">
        <div class="hidden lg:grid grid-cols-12 gap-space-md px-space-lg py-space-sm bg-surface-container-low font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">
            <div class="col-span-3">Steward</div>
            <div class="col-span-6">Action</div>
            <div class="col-span-1">Changed</div>
            <div class="col-span-2 text-right">When</div>
        </div>

        @forelse($events as $event)
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-1 lg:gap-space-md px-space-lg py-space-sm border-t border-outline-variant/40 items-center">
                <div class="lg:col-span-3 flex items-center gap-space-sm min-w-0">
                    <span class="w-7 h-7 rounded-full bg-primary-container/20 text-primary flex items-center justify-center font-label-sm text-label-sm shrink-0">
                        {{ mb_substr($event->actor_name ?? 'S', 0, 1) }}
                    </span>
                    <div class="min-w-0">
                        <div class="font-label-lg text-label-lg text-on-surface truncate">{{ $event->actor_name ?? 'system' }}</div>
                        @if($event->actor_role)
                            {{-- The column stores `admin`; the word a person uses is "steward".
                                 The raw value stays in the database and in the CSV export. --}}
                            <div class="font-bilingual-hint text-[11px] text-on-surface-variant">
                                {{ $event->actor_role === 'admin' ? 'steward' : $event->actor_role }}
                            </div>
                        @endif
                    </div>
                </div>

                <div class="lg:col-span-6 font-body-sm text-body-sm text-on-surface-variant min-w-0">
                    <div class="text-on-surface">{{ $event->sentence() }}</div>
                    @if($event->route)
                        <div class="font-bilingual-hint text-[11px] text-outline mt-0.5 truncate">{{ $event->route }}</div>
                    @endif
                </div>

                <div class="lg:col-span-1">
                    {{-- What changed, in words a person reads: "role: member → mediator". --}}
                    @if($event->changes)
                        <details class="text-[11px]">
                            <summary class="cursor-pointer text-primary">{{ count($event->changes) }}</summary>
                            <div class="mt-1 p-2 rounded-lg bg-surface-container-low font-mono text-[10px] leading-relaxed max-w-xs overflow-x-auto">
                                @foreach($event->changes as $key => $value)
                                    <div><span class="text-on-surface-variant">{{ $key }}</span>
                                        @if($value === '(hidden)')
                                            <span class="text-outline">(hidden)</span>
                                        @else
                                            = <span class="text-on-surface">{{ is_scalar($value) ? $value : '—' }}</span>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </details>
                    @else
                        <span class="font-bilingual-hint text-[11px] text-outline">—</span>
                    @endif
                </div>

                <div class="lg:col-span-2 font-label-sm text-label-sm text-outline lg:text-right">
                    {{ optional($event->created_at)->diffForHumans() ?? '—' }}
                </div>
            </div>
        @empty
            <div class="px-space-lg py-space-xl text-center">
                <span class="material-symbols-outlined text-outline text-[32px]">history</span>
                <p class="font-body-md text-body-md text-on-surface-variant mt-2">No steward actions recorded yet.</p>
                <p class="font-bilingual-hint text-bilingual-hint text-outline mt-1">
                    কোনো স্টুয়ার্ড কিছু বদলালে এখানে দেখা যাবে।
                </p>
            </div>
        @endforelse
    </div>

    @if(! $missingTable && $events->hasPages())
        <div class="mt-space-md">{{ $events->links() }}</div>
    @endif

    @if(! $missingTable)
        <p class="mt-space-md font-bilingual-hint text-bilingual-hint text-on-surface-variant">
            পাসওয়ার্ড, API key বা SMTP গোপনীয়তা কখনো এখানে লেখা হয় না — সেগুলো "(hidden)" দেখায়।
            <span class="block">Secrets are never stored: a password or key field is recorded as “(hidden)”.</span>
        </p>
    @endif
</div>
@endsection
