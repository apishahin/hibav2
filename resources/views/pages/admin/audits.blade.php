@extends('layouts.admin')

@section('title', 'Audits · Hiba')

@section('content')
<div class="w-full">

    <x-admin.page-header
        :trail="['Overview', 'Audits']"
        title="Audit Trail"
        bn="অডিট লগ"
        description="A record of every steward decision and settings change, newest first. This is what the “Audits” link in the top bar opens.">
    </x-admin.page-header>

    <div class="rounded-xl bg-surface-container-lowest shadow-sm overflow-hidden">
        <div class="hidden lg:grid grid-cols-12 gap-space-md px-space-lg py-space-sm bg-surface-container-low font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">
            <div class="col-span-3">Steward</div>
            <div class="col-span-7">Action</div>
            <div class="col-span-2 text-right">When</div>
        </div>

        @forelse($logs as $log)
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-1 lg:gap-space-md px-space-lg py-space-sm border-t border-outline-variant/40 items-center">
                <div class="lg:col-span-3 flex items-center gap-space-sm min-w-0">
                    <span class="w-7 h-7 rounded-full bg-primary-container/20 text-primary flex items-center justify-center font-label-sm text-label-sm shrink-0">
                        {{ mb_substr($log['who'] ?? 'S', 0, 1) }}
                    </span>
                    <span class="font-label-lg text-label-lg text-on-surface truncate">{{ $log['who'] }}</span>
                </div>
                <div class="lg:col-span-7 font-body-sm text-body-sm text-on-surface-variant">{{ $log['what'] }}</div>
                <div class="lg:col-span-2 font-label-sm text-label-sm text-outline lg:text-right">
                    {{ optional($log['when'])->diffForHumans() ?? '—' }}
                </div>
            </div>
        @empty
            <div class="px-space-lg py-space-xl text-center">
                <span class="material-symbols-outlined text-outline text-[32px]">history</span>
                <p class="font-body-md text-body-md text-on-surface-variant mt-2">No steward actions recorded yet.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
