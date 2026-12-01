@extends('layouts.app')

@section('title', ($area ?? 'Coming soon').' · Hiba')

@section('content')
<div class="max-w-[1280px] mx-auto px-margin py-space-2xl">
    <div class="bg-surface-container-lowest rounded-2xl shadow-sm p-space-2xl flex flex-col items-center text-center gap-space-md">
        <div class="w-14 h-14 rounded-2xl bg-primary-fixed flex items-center justify-center">
            <span class="material-symbols-outlined text-[28px] text-on-primary-fixed">engineering</span>
        </div>
        <h1 class="font-headline-md text-headline-md text-on-surface font-bold">{{ $area ?? 'Coming soon' }}</h1>
        <p class="font-body-md text-body-md text-on-surface-variant max-w-xl">
            This area is part of the next delivery. The public discovery flow, requests, blessings and listing management are live now.
        </p>
        <a href="{{ route('home') }}" class="inline-flex items-center gap-space-xs px-space-lg py-space-sm rounded-xl bg-primary-container text-on-primary font-label-lg text-label-lg hover:bg-primary transition-all">
            <span class="material-symbols-outlined text-[18px]">arrow_back</span>
            <span>Back to discovery</span>
        </a>
    </div>
</div>
@endsection
