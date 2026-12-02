@extends('layouts.app')

@section('title', 'Maintenance · Hiba')

@section('content')
<div class="w-full max-w-xl mx-auto px-gutter-mobile lg:px-0 py-space-xl">
    <div class="rounded-2xl bg-surface-container-lowest shadow-sm p-space-lg text-center">
        <span class="material-symbols-outlined text-primary text-[40px]">engineering</span>
        <h1 class="font-headline-sm text-headline-sm text-on-surface font-bold mt-2">Scheduled maintenance</h1>
        <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">রক্ষণাবেক্ষণ চলছে</p>

        <p class="mt-space-md font-body-md text-body-md text-on-surface">{{ $message }}</p>

        @if($endsAt)
            <p class="mt-space-sm font-label-md text-label-md text-on-surface-variant">
                Expected back by {{ \Illuminate\Support\Carbon::parse($endsAt)->format('j M Y, H:i') }}.
            </p>
        @else
            <p class="mt-space-sm font-label-sm text-label-sm text-on-surface-variant">
                No end time was set for this window.
            </p>
        @endif

        @if($signedIn)
            <p class="mt-space-md rounded-lg bg-surface-container-low px-space-md py-space-sm font-body-sm text-body-sm text-on-surface-variant">
                You are signed in, but this account is not a steward. Steward and mediator accounts keep
                working during maintenance.
            </p>
        @endif

        <a href="{{ url('/') }}" class="mt-space-md inline-flex items-center gap-1.5 h-11 px-space-lg rounded-lg bg-primary text-on-primary font-label-lg text-label-lg">
            <span class="material-symbols-outlined text-[18px]">refresh</span> Try again
        </a>
    </div>
</div>
@endsection
