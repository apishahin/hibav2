@extends('layouts.admin')

@section('title', 'No access · Steward Portal')

@section('content')
<div class="w-full px-gutter-mobile lg:px-space-xl py-space-lg">
    <div class="rounded-2xl bg-surface-container-lowest shadow-sm p-space-xl flex flex-col gap-space-md max-w-2xl">
        <div class="flex items-center gap-2">
            <span class="material-symbols-outlined text-primary text-[28px]">lock</span>
            <h1 class="font-headline-sm text-headline-sm text-on-surface font-bold">এই অংশটি আপনার রোলে নেই</h1>
        </div>
        <p class="font-body-md text-body-md text-on-surface-variant">
            আপনার রোল <strong>{{ $role?->label_bn ?? $user->role }}</strong>। বাকি অংশগুলো খুলতে সুপার অ্যাডমিনকে বলুন — তিনি
            Admin → Roles &amp; Permissions পর্দায় এক টিকে দিতে পারেন, কোড বদলাতে হবে না।
        </p>

        @if($wanted)
            <p class="font-body-sm text-body-sm text-on-surface-variant">
                চাওয়া অংশ: <strong>{{ \App\Support\Permissions::AREAS[$wanted][0] ?? $wanted }}</strong>
            </p>
        @endif

        <div class="rounded-xl bg-surface-container-low p-space-md">
            <p class="font-label-md text-label-md text-on-surface font-semibold mb-1">যেগুলো এখন খোলা আছে ({{ count($areas) }})</p>
            <p class="font-body-sm text-body-sm text-on-surface-variant">
                {{ collect($areas)->map(fn ($a) => \App\Support\Permissions::AREAS[$a][0] ?? $a)->implode(' · ') ?: 'কিছুই না' }}
            </p>
        </div>

        <a href="{{ route('admin.dashboard') }}" class="self-start inline-flex items-center gap-1.5 h-11 px-space-md rounded-lg bg-primary text-on-primary font-label-md text-label-md">
            <span class="material-symbols-outlined text-[18px]">arrow_back</span>ড্যাশবোর্ডে ফিরুন
        </a>
    </div>
</div>
@endsection
