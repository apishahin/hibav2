@extends('layouts.admin')

@section('title', 'Stories Wall · Hiba')

@section('content')
<div class="w-full">

    <x-admin.page-header
        :trail="['Community & Growth', 'Stories Wall']"
        title="Stories Wall"
        bn="কৃতজ্ঞতার দেয়াল"
        description="Gratitude notes written after a verified handover. Hiding a note removes it from the public wall without deleting the record.">
    </x-admin.page-header>

    <div class="grid grid-cols-2 xl:grid-cols-4 gap-space-md mb-space-xl">
        @foreach([
            ['All notes', $totals['all'], 'forum'],
            ['Public', $totals['public'], 'visibility'],
            ['Hidden', $totals['hidden'], 'visibility_off'],
            ['Total stars', $totals['stars'], 'star'],
        ] as [$label, $value, $icon])
            <div class="rounded-xl bg-surface-container-lowest p-space-md shadow-sm">
                <span class="material-symbols-outlined text-primary text-[22px] mb-1 block">{{ $icon }}</span>
                <div class="font-headline-sm text-headline-sm text-on-surface font-bold">{{ $value }}</div>
                <div class="font-label-sm text-label-sm text-on-surface-variant">{{ $label }}</div>
            </div>
        @endforeach
    </div>

    <div class="flex items-center gap-space-sm mb-space-lg overflow-x-auto pb-1">
        @foreach(['all' => 'All', 'public' => 'Public', 'hidden' => 'Hidden'] as $key => $label)
            <a href="{{ route('admin.stories', ['tone' => $key]) }}"
               class="shrink-0 px-space-md py-2 rounded-full font-label-lg text-label-lg transition-colors
                      {{ $tone === $key ? 'bg-primary text-on-primary' : 'bg-surface-container-lowest text-on-surface-variant hover:bg-surface-container' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-2 gap-space-md">
        @forelse($notes as $note)
            <div class="rounded-xl bg-surface-container-lowest p-space-lg shadow-sm {{ $note->is_public ? '' : 'opacity-70' }}">
                <div class="flex items-start gap-space-sm mb-2">
                    <span class="w-9 h-9 rounded-full bg-primary-container/20 text-primary flex items-center justify-center font-label-lg text-label-lg shrink-0">
                        {{ $note->author_initial ?: mb_substr($note->author?->name ?? 'হ', 0, 1) }}
                    </span>
                    <div class="min-w-0 flex-1">
                        <p class="font-label-lg text-label-lg text-on-surface truncate">
                            {{ $note->author?->name ?? 'Anonymous' }}
                            <span class="material-symbols-outlined text-[13px] text-on-surface-variant align-middle">arrow_forward</span>
                            {{ $note->recipient?->name ?? 'the hub' }}
                        </p>
                        <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">{{ $note->credit_line }}</p>
                    </div>
                    <div class="flex items-center gap-0.5 shrink-0">
                        @for($i = 0; $i < ($note->stars ?? 5); $i++)
                            <span class="material-symbols-outlined text-secondary text-[14px]" style="font-variation-settings:'FILL' 1">star</span>
                        @endfor
                    </div>
                </div>

                <p class="font-body-md text-body-md text-on-surface mb-space-sm">{{ $note->note_text }}</p>

                <div class="flex items-center justify-between gap-space-sm">
                    <div class="flex items-center gap-space-sm font-label-sm text-label-sm text-on-surface-variant min-w-0">
                        <span class="inline-flex items-center gap-1">
                            <span class="material-symbols-outlined text-[14px]">schedule</span>
                            {{ $note->created_at->diffForHumans() }}
                        </span>
                        @if($note->kindness_label)
                            <span class="px-2 py-0.5 rounded-full bg-surface-container truncate">{{ $note->kindness_label }}</span>
                        @endif
                    </div>
                    <form method="POST" action="{{ route('admin.stories.toggle', $note) }}">
                        @csrf
                        <button class="px-2.5 py-1.5 rounded-lg font-label-sm text-label-sm transition-colors
                            {{ $note->is_public
                                ? 'bg-surface-container text-on-surface-variant hover:bg-surface-container-high'
                                : 'bg-primary text-on-primary hover:bg-primary-container' }}">
                            {{ $note->is_public ? 'Hide from wall' : 'Show on wall' }}
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="xl:col-span-2 rounded-xl bg-surface-container-lowest p-space-xl text-center shadow-sm">
                <span class="material-symbols-outlined text-outline text-[32px]">forum</span>
                <p class="font-body-md text-body-md text-on-surface-variant mt-2">No notes in this state.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-space-lg">{{ $notes->links() }}</div>
</div>
@endsection
