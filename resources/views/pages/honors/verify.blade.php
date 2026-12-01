@extends('layouts.app')

@section('title', 'Mediator Verification · Hiba')

@section('content')
@php
    $verified = $mediator && $isActive;
    $ward = $mediator?->ward;
    $hubs = $ward?->safeHubs ?? collect();
@endphp

<div class="flex flex-col w-full max-w-[480px] mx-auto px-gutter-mobile py-6 space-y-space-md">

    {{-- Verdict --}}
    <div class="bg-surface-container-lowest rounded-2xl p-space-md shadow-sm flex flex-col items-center text-center">
        <div class="w-16 h-16 rounded-full {{ $verified ? 'bg-primary-fixed text-primary' : 'bg-error-container text-error' }} flex items-center justify-center mb-2 shadow-inner">
            <span class="material-symbols-outlined text-[32px]" style="font-variation-settings:'FILL' 1">
                {{ $verified ? 'verified_user' : 'gpp_bad' }}
            </span>
        </div>

        <h1 class="font-title-md text-title-md text-on-surface font-bold">
            {{ $verified ? 'Verified Hiba Mediator' : 'Not on the Mediator Registry' }}
        </h1>
        <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant mt-0.5">
            {{ $verified ? 'যাচাইকৃত হীবা মধ্যস্থতাকারী' : 'এই সনদ নিবন্ধিত নয়' }}
        </p>

        <span class="mt-2 px-2.5 py-1 rounded-full font-label-sm text-label-sm font-mono font-medium bg-surface-container text-on-surface-variant">
            {{ $license }}
        </span>

        @if($verified)
            <p class="font-body-sm text-body-sm text-on-surface-variant mt-3">
                This person is authorised to witness safe handovers at the hubs listed below.
                No login is required to read this page.
            </p>
        @else
            <p class="font-body-sm text-body-sm text-on-surface-variant mt-3">
                This licence could not be matched to an active mediator. Do not hand over an item on the
                strength of this pass — schedule the handover inside the app instead.
            </p>
        @endif
    </div>

    @if($verified)
        {{-- Identity, kept to what is already public on the certificate --}}
        <div class="bg-surface-container-lowest rounded-2xl p-space-md shadow-sm flex items-center gap-3">
            <div class="w-14 h-14 rounded-xl bg-primary-container text-on-primary flex items-center justify-center font-title-md text-title-md font-bold shrink-0">
                {{ $mediator->avatarGlyph() }}
            </div>
            <div class="flex flex-col min-w-0">
                <h2 class="font-title-sm text-title-sm text-on-surface font-semibold truncate">{{ $mediator->name }}</h2>
                @if($mediator->name_bn)
                    <span class="font-bilingual-hint text-bilingual-hint text-primary font-medium">{{ $mediator->name_bn }}</span>
                @endif
                <span class="font-label-sm text-label-sm text-on-surface-variant mt-0.5 truncate">
                    {{ $ward?->name_en ?? 'Dhaka' }}{{ $mediator->area ? ' • '.$mediator->area : '' }}
                </span>
            </div>
        </div>

        {{-- Authorised hubs --}}
        <div class="bg-surface-container-lowest rounded-2xl p-space-md shadow-sm">
            <h3 class="font-label-lg text-label-lg text-on-surface font-semibold mb-2 flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[18px] text-primary">pin_drop</span>
                Authorized Safe Handover Hubs
            </h3>
            @forelse($hubs as $hub)
                <div class="flex items-center gap-2 py-1.5 border-b border-outline-variant/30 last:border-0">
                    <span class="material-symbols-outlined text-[16px] text-primary shrink-0">park</span>
                    <span class="font-body-sm text-body-sm text-on-surface truncate">{{ $hub->name_bn }}</span>
                </div>
            @empty
                <p class="font-body-sm text-body-sm text-on-surface-variant">No hub assigned yet.</p>
            @endforelse
        </div>

        <div class="flex items-center justify-between px-1 font-label-sm text-label-sm text-on-surface-variant">
            <span class="flex items-center gap-1">
                <span class="material-symbols-outlined text-[14px] text-tertiary">support_agent</span>
                Civic Dispatch: <strong class="text-on-surface font-semibold">16263</strong>
            </span>
            <span>{{ $ward?->name_en ?? 'Dhaka' }} Help Desk</span>
        </div>
    @endif

    <a href="{{ route('home') }}" class="py-2.5 rounded-xl bg-surface-container text-primary font-label-lg text-label-lg font-semibold flex items-center justify-center gap-2">
        <span class="material-symbols-outlined text-[18px]">home</span>
        Back to Hiba
    </a>
</div>
@endsection
