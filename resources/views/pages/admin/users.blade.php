@extends('layouts.admin')

@section('title', 'Users · Hiba')

@section('content')

{{-- The member table needs eight tracks (id / name / mobile / email / karma / gifts /
     role / actions). Tailwind's stock scale stops at 12 and `grid-cols-14` is not in the
     compiled bundle, so the tracks are declared here, once, without a CSS rebuild. --}}
<style>
    .hiba-users { display: grid; grid-template-columns: 1fr; gap: .75rem; align-items: center; }
    /* The sidebar takes 260px, so the table only has ~1160px at a 1440px window. Every track is
       either fixed or a fr — never `auto`. Each row is its own grid, so an `auto` track sized
       from the row's own content (Account: two buttons in one row, none in another) silently
       gave every row different column widths and knocked the headings out of line with the
       cells underneath. Fixed widths keep header and rows on exactly the same tracks. */
    @media (min-width: 1024px) {
        .hiba-users {
            grid-template-columns:
                3.25rem                 /* id    #0003 */
                minmax(9rem, 1.15fr)    /* member + area */
                7.5rem                  /* mobile 01745408401 */
                minmax(10rem, 1.5fr)    /* email */
                3.5rem                  /* karma (right) */
                3.5rem                  /* gifts (right) */
                7rem                    /* role */
                9.5rem;                 /* account (fixed: buttons, not text) */
        }
    }
    .hiba-users > * { min-width: 0; }
    .hiba-users__num { text-align: right; }
    /* Header and cell must agree: the Account heading sits on the same left edge as the buttons. */
    .hiba-users__acc { display: flex; align-items: center; gap: .375rem; min-width: 0; }
    /* Account cell: icons until there is room for the word. */
    .hiba-users__acc-text { display: none; }
    @media (min-width: 1500px) { .hiba-users__acc-text { display: inline; } }
    .hiba-users--head { display: none; }
    @media (min-width: 1024px) { .hiba-users--head { display: grid; } }
</style>

{{-- Phone layout — steward_users_roles_with_sheet_phone_layout_admin_users --}}
@include('pages.admin.partials.users-mobile')

<div class="hidden lg:block w-full">

    <x-admin.page-header
        :trail="['Community & Growth', 'Users']"
        title="Community Members"
        bn="সদস্য তালিকা"
        description="Every member, mediator and steward on the platform. Roles control what each person can do; suspension hides them from public listings and chat.">
    </x-admin.page-header>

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
            <input name="q" value="{{ $q }}" placeholder="Search by ID, name, email or mobile…"
                   class="w-full h-11 pl-10 pr-4 bg-surface-container-lowest rounded-lg font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/20"/>
        </div>
        <select name="role" class="h-11 px-3 bg-surface-container-lowest rounded-lg font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary/20">
            <option value="all" @selected($role === 'all')>All roles</option>
            <option value="suspended" @selected($role === 'suspended')>Suspended</option>
            @foreach($roles as $r)
                <option value="{{ $r }}" @selected($role === $r)>{{ ucfirst($r) }}</option>
            @endforeach
        </select>
        <button class="h-11 px-space-lg rounded-lg bg-primary text-on-primary font-label-lg text-label-lg hover:bg-primary-container transition-colors">Filter</button>

        {{-- Same filters, as a file. The CSV carries id + mobile + email as separate columns. --}}
        <a href="{{ route('admin.users.export', array_filter(['q' => $q ?: null, 'role' => $role])) }}"
           class="h-11 px-space-lg rounded-lg bg-surface-container text-on-surface font-label-lg text-label-lg inline-flex items-center justify-center gap-1.5 hover:bg-surface-container-high transition-colors">
            <span class="material-symbols-outlined text-[18px]">download</span> CSV
        </a>
        <a href="{{ route('admin.users.mobiles', array_filter(['q' => $q ?: null, 'role' => $role])) }}"
           class="h-11 px-space-lg rounded-lg bg-surface-container text-on-surface font-label-lg text-label-lg inline-flex items-center justify-center gap-1.5 hover:bg-surface-container-high transition-colors">
            <span class="material-symbols-outlined text-[18px]">sms</span> SMS list
        </a>
    </form>

    <div class="rounded-xl bg-surface-container-lowest shadow-sm overflow-hidden">
        {{-- ID and the two contact fields are separate columns, so a steward can read or copy them one by one, and the CSV below is already a bulk-SMS list. --}}
        <div class="hiba-users hiba-users--head px-space-lg py-space-sm bg-surface-container-low font-label-sm text-label-sm text-on-surface-variant">
            <div>ID</div>
            <div>Member</div>
            <div>Mobile</div>
            <div>Email</div>
            <div class="hiba-users__num">Karma</div>
            <div class="hiba-users__num">Gifts</div>
            <div>Role</div>
            <div>Account</div>
        </div>

        @forelse($users as $user)
            <div class="hiba-users px-space-lg py-space-md border-t border-outline-variant/40 {{ $user->trust_label === 'suspended' ? 'opacity-60' : '' }}">
                <div class="font-mono font-label-sm text-label-sm text-on-surface-variant">#{{ str_pad((string) $user->id, 4, '0', STR_PAD_LEFT) }}</div>

                <div class="flex items-center gap-space-sm min-w-0">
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
                        <p class="font-label-sm text-label-sm text-on-surface-variant truncate">{{ $user->area ?? '—' }}</p>
                    </div>
                </div>

                {{-- Mobile: a tel: link so a steward can call from the phone layout --}}
                <div class="min-w-0">
                    @if($user->phone)
                        <a href="tel:{{ $user->phone }}" class="font-mono font-label-sm text-label-sm text-primary hover:underline truncate block">{{ $user->phone }}</a>
                    @else
                        <span class="font-label-sm text-label-sm text-on-surface-variant">— নেই</span>
                    @endif
                </div>

                {{-- Email: a mailto: link, full value, copyable --}}
                <div class="min-w-0">
                    <a href="mailto:{{ $user->email }}" class="font-label-sm text-label-sm text-on-surface-variant hover:text-primary truncate block">{{ $user->email }}</a>
                </div>

                <div class="hiba-users__num font-label-lg text-label-lg text-on-surface">{{ number_format($user->karma_points) }}</div>
                <div class="hiba-users__num font-label-sm text-label-sm text-on-surface-variant">{{ $user->gifts_given_count }}</div>

                <div>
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

                <div class="hiba-users__acc">
                    <button type="button" onclick="openMemberDrawer({{ $user->id }})"
                            class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-surface-container text-on-surface-variant hover:bg-surface-container-high font-label-sm text-label-sm transition-colors">
                        <span class="material-symbols-outlined text-[16px]">badge</span> <span class="hiba-users__acc-text">Manage</span>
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
