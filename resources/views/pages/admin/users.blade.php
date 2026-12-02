@extends('layouts.admin')

@section('title', 'Users · Hiba')

@section('content')

{{-- Phone layout — steward_users_roles_with_sheet_phone_layout_admin_users --}}
@include('pages.admin.partials.users-mobile')

<div class="hidden lg:block w-full">

    <x-admin.page-header
        :trail="['Community & Growth', 'Users']"
        title="Community Members"
        bn="সদস্য তালিকা"
        description="Every member, mediator and steward on the platform. Roles control what each person can do; suspension hides them from public listings and chat.">
    </x-admin.page-header>

    @if(session('status'))
        <div class="mb-space-md flex items-start gap-2 rounded-xl bg-primary-fixed/60 px-space-md py-space-sm">
            <span class="material-symbols-outlined text-primary text-[20px]">check_circle</span>
            <p class="font-body-sm text-body-sm text-on-primary-fixed">{{ session('status') }}</p>
        </div>
    @endif
    @if($errors->any())
        <div class="mb-space-md flex items-start gap-2 rounded-xl bg-error-container px-space-md py-space-sm">
            <span class="material-symbols-outlined text-on-error-container text-[20px]">error</span>
            <div class="font-body-sm text-body-sm text-on-error-container">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-space-md mb-space-xl">
        @foreach([
            ['Total accounts', number_format($totals['all']), 'group'],
            ['Active mediators', $totals['mediators'], 'handshake'],
            ['Suspended', $totals['suspended'], 'block'],
        ] as [$label, $value, $icon])
            <div class="rounded-xl bg-surface-container-lowest p-space-md shadow-sm flex items-center gap-space-md">
                <span class="w-11 h-11 rounded-xl bg-surface-container-low text-primary flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined">{{ $icon }}</span>
                </span>
                <div>
                    <div class="font-headline-sm text-headline-sm text-on-surface font-bold">{{ $value }}</div>
                    <div class="font-label-sm text-label-sm text-on-surface-variant">{{ $label }}</div>
                </div>
            </div>
        @endforeach
    </div>

    <form method="GET" action="{{ route('admin.users') }}" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-space-sm mb-space-lg">
        <div class="relative flex-1 min-w-0">
            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[18px]">search</span>
            <input name="q" value="{{ $q }}" placeholder="Search by name or email…"
                   class="w-full h-11 pl-10 pr-4 bg-surface-container-lowest rounded-lg font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/20"/>
        </div>
        <select name="role" class="h-11 px-3 bg-surface-container-lowest rounded-lg font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/20">
            <option value="all" @selected($role === 'all')>All roles</option>
            @foreach($roles as $r)
                <option value="{{ $r }}" @selected($role === $r)>{{ ucfirst($r) }}</option>
            @endforeach
        </select>
        <button class="h-11 px-space-lg rounded-lg bg-primary text-on-primary font-label-lg text-label-lg hover:bg-primary-container transition-colors">Filter</button>
    </form>

    <div class="rounded-xl bg-surface-container-lowest shadow-sm overflow-hidden">
        <div class="hidden lg:grid grid-cols-12 gap-space-md px-space-lg py-space-sm bg-surface-container-low font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">
            <div class="col-span-4">Member</div>
            <div class="col-span-2">Karma</div>
            <div class="col-span-2">Gifts given</div>
            <div class="col-span-2">Role</div>
            <div class="col-span-2 text-right">Account</div>
        </div>

        @forelse($users as $user)
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-md px-space-lg py-space-md border-t border-outline-variant/40 items-center {{ $user->trust_label === 'suspended' ? 'opacity-60' : '' }}">
                <div class="lg:col-span-4 flex items-center gap-space-sm min-w-0">
                    <span class="w-9 h-9 rounded-full bg-primary-container/20 text-primary flex items-center justify-center font-label-lg text-label-lg shrink-0">
                        {{ $user->avatarGlyph() }}
                    </span>
                    <div class="min-w-0">
                        <p class="font-label-lg text-label-lg text-on-surface truncate">
                            {{ $user->name }}
                            @if($user->mediator_verified_at)
                                <span class="material-symbols-outlined text-primary text-[14px] align-middle" title="Verified mediator">verified</span>
                            @endif
                        </p>
                        <p class="font-label-sm text-label-sm text-on-surface-variant truncate">{{ $user->email }}</p>
                    </div>
                </div>

                <div class="lg:col-span-2 font-label-lg text-label-lg text-on-surface">{{ number_format($user->karma_points) }}</div>
                <div class="lg:col-span-2 font-label-sm text-label-sm text-on-surface-variant">{{ $user->gifts_given_count }} shared</div>

                <div class="lg:col-span-2">
                    @if($user->id === auth()->id())
                        <span class="px-2 py-0.5 rounded-full bg-surface-container font-label-sm text-label-sm text-on-surface-variant">You · {{ ucfirst($user->role) }}</span>
                    @else
                        <form method="POST" action="{{ route('admin.users.role', $user) }}" class="flex items-center gap-1.5">
                            @csrf
                            <select name="role" onchange="this.form.requestSubmit()"
                                    class="h-8 px-2 bg-surface-container-low rounded-lg font-label-sm text-label-sm focus:outline-none focus:ring-2 focus:ring-primary/20">
                                @foreach(['member', 'mediator', 'steward', 'admin', 'super_admin'] as $r)
                                    <option value="{{ $r }}" @selected($user->role === $r)>{{ ucfirst(str_replace('_', ' ', $r)) }}</option>
                                @endforeach
                            </select>
                        </form>
                    @endif
                </div>

                <div class="lg:col-span-2 flex items-center lg:justify-end gap-1.5">
                    <button type="button" onclick="openMemberDrawer({{ $user->id }})"
                            class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-surface-container text-on-surface-variant hover:bg-surface-container-high font-label-sm text-label-sm transition-colors">
                        <span class="material-symbols-outlined text-[16px]">badge</span> Manage
                    </button>
                    @if($summary[$user->id]['open_cases'] ?? 0)
                        <a href="{{ route('mediator.desk') }}" title="{{ $summary[$user->id]['open_cases'] }} open case(s)"
                           class="w-8 h-8 rounded-lg bg-error-container text-on-error-container flex items-center justify-center">
                            <span class="material-symbols-outlined text-[17px]">gavel</span>
                        </a>
                    @endif
                    <a href="{{ route('messages.index') }}" class="w-8 h-8 rounded-lg hover:bg-surface-container flex items-center justify-center text-on-surface-variant" title="Messages">
                        <span class="material-symbols-outlined text-[18px]">chat_bubble</span>
                    </a>
                </div>
            </div>
        @empty
            <div class="px-space-lg py-space-xl text-center">
                <span class="material-symbols-outlined text-outline text-[32px]">person_search</span>
                <p class="font-body-md text-body-md text-on-surface-variant mt-2">No members match that search.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-space-lg">{{ $users->links() }}</div>
</div>

{{-- v2 screen 38 — the drawer lives outside the desktop wrapper so the phone
     breakpoint cannot inherit its scroll lock. --}}
@include('pages.admin.partials.member-drawer')

@endsection
