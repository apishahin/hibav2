@extends('layouts.admin')

@section('title', 'Verifications · Hiba')

@section('content')
<div class="w-full">

    <x-admin.page-header
        :trail="['Moderation & Safety', 'Verifications']"
        title="Verifications"
        bn="যাচাইকরণ"
        description="Mediator licences and identity checks. Verifying a member lets them stand as a neutral party at Safe Hub handovers.">
    </x-admin.page-header>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-space-md mb-space-xl">
        @foreach([
            ['Awaiting documents', $pending, 'pending_actions', 'no licence on file'],
            ['Licence submitted', $licensed, 'id_card', 'needs a decision'],
            ['Verified mediators', $verified, 'verified_user', 'active now'],
        ] as [$label, $value, $icon, $hint])
            <div class="rounded-xl bg-surface-container-lowest p-space-md shadow-sm flex items-center gap-space-md">
                <span class="w-11 h-11 rounded-xl bg-primary-fixed text-primary flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined">{{ $icon }}</span>
                </span>
                <div>
                    <div class="font-headline-sm text-headline-sm text-on-surface font-bold">{{ $value }}</div>
                    <div class="font-label-sm text-label-sm text-on-surface-variant">{{ $label }}</div>
                    <div class="font-bilingual-hint text-bilingual-hint text-outline">{{ $hint }}</div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="rounded-xl bg-surface-container-lowest shadow-sm overflow-hidden">
        <div class="hidden lg:grid grid-cols-12 gap-space-md px-space-lg py-space-sm bg-surface-container-low font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">
            <div class="col-span-4">Member</div>
            <div class="col-span-2">Role</div>
            <div class="col-span-2">Licence</div>
            <div class="col-span-2">Status</div>
            <div class="col-span-2 text-right">Decision</div>
        </div>

        @forelse($queue as $user)
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-md px-space-lg py-space-md border-t border-outline-variant/40 items-center">
                <div class="lg:col-span-4 flex items-center gap-space-sm min-w-0">
                    <span class="w-9 h-9 rounded-full bg-primary-container/20 text-primary flex items-center justify-center font-label-lg text-label-lg shrink-0">
                        {{ $user->avatarGlyph() }}
                    </span>
                    <div class="min-w-0">
                        <p class="font-label-lg text-label-lg text-on-surface truncate">{{ $user->name }}</p>
                        <p class="font-label-sm text-label-sm text-on-surface-variant truncate">{{ $user->email }}</p>
                    </div>
                </div>

                <div class="lg:col-span-2 font-label-lg text-label-lg text-on-surface-variant">{{ ucfirst($user->role) }}</div>

                <div class="lg:col-span-2 font-label-sm text-label-sm text-on-surface-variant">
                    {{ $user->mediator_license_id ?: '— none —' }}
                </div>

                <div class="lg:col-span-2">
                    @if($user->mediator_verified_at)
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm">
                            <span class="material-symbols-outlined text-[12px]">verified</span> Verified
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm">
                            Pending
                        </span>
                    @endif
                </div>

                <div class="lg:col-span-2 flex items-center lg:justify-end gap-1.5">
                    @if($user->mediator_verified_at)
                        <form method="POST" action="{{ route('admin.verifications.revoke', $user) }}">
                            @csrf
                            <button class="px-2.5 py-1.5 rounded-lg bg-surface-container text-on-surface-variant font-label-sm text-label-sm hover:bg-surface-container-high transition-colors">Revoke</button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('admin.verifications.approve', $user) }}">
                            @csrf
                            <button class="px-2.5 py-1.5 rounded-lg bg-primary text-on-primary font-label-sm text-label-sm hover:bg-primary-container transition-colors">Verify</button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <div class="px-space-lg py-space-xl text-center">
                <span class="material-symbols-outlined text-primary text-[32px]">verified_user</span>
                <p class="font-body-md text-body-md text-on-surface-variant mt-2">No verifications waiting.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-space-lg">{{ $queue->links() }}</div>
</div>
@endsection
