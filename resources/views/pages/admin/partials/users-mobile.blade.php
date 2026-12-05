{{--
    PHONE — Users & roles, with the change-role sheet —
    steward_users_roles_with_sheet_phone_layout_admin_users.

    Title row with the member/steward counts, search + filter chips, one card per
    member (tier, ward, id, trust note, last activity) and two actions: Change
    role (opens the bottom sheet with the four authorised roles) and Suspend.
    Desktop keeps the table further down the file.
--}}
@php
    $roleOptions = [
        ['member', 'Community Member', 'Default', 'Standard gifting and requesting privileges in neighborhood wards.', 'person'],
        ['mediator', 'Certified Ward Mediator', 'Recommended', 'Authorized to verify Safe Handover PINs, supervise hub tables and arbitrate local disputes.', 'verified'],
        ['steward', 'Steward / Lead Admin', 'High access', 'Full moderation, queue audit, safety logs and global system parameter controls.', 'admin_panel_settings'],
        ['super_admin', 'Platform Owner', 'Restricted', 'Reserved for the platform owner — full system control, never granted in the field.', 'shield_person'],
    ];
    $tierFor = fn ($user) => $user->gifts_given_count >= 12
        ? ['award_star', 'Gold Pillar', 'bg-secondary-fixed text-on-secondary-fixed']
        : ($user->gifts_given_count >= 4
            ? ['star', 'Silver Pioneer', 'bg-surface-container-high text-on-surface']
            : ['award_star', 'Bronze Member', 'bg-surface-container text-on-surface-variant']);
@endphp

<div class="lg:hidden flex flex-col gap-space-md">

    {{-- Title --}}
    <div class="flex items-start justify-between gap-2">
        <div class="min-w-0">
            <h1 class="font-headline-sm text-headline-sm text-on-surface font-bold truncate">Users &amp; roles</h1>
            <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant truncate">সদস্য ও দায়িত্ব ব্যবস্থাপনা</p>
        </div>
        <span class="shrink-0 px-2.5 py-1 rounded-full bg-surface-container-lowest shadow-sm font-label-sm text-label-sm text-on-surface-variant">
            {{ number_format($totals['all']) }} members · {{ $totals['mediators'] }} stewards
        </span>
    </div>

    {{-- Search + filter --}}
    {{-- same file exports on the phone: full CSV and the SMS mobile sheet --}}
    <div class="flex items-center gap-2">
        <a href="{{ route('admin.users.export', array_filter(['q' => $q ?? null, 'role' => ($role ?? 'all')])) }}"
           class="flex-1 h-9 rounded-lg bg-surface-container-lowest text-on-surface font-label-sm text-label-sm inline-flex items-center justify-center gap-1 shadow-sm">
            <span class="material-symbols-outlined text-[16px]">download</span> CSV
        </a>
        <a href="{{ route('admin.users.mobiles', array_filter(['q' => $q ?? null, 'role' => ($role ?? 'all')])) }}"
           class="flex-1 h-9 rounded-lg bg-surface-container-lowest text-on-surface font-label-sm text-label-sm inline-flex items-center justify-center gap-1 shadow-sm">
            <span class="material-symbols-outlined text-[16px]">sms</span> SMS list
        </a>
    </div>

    <form method="GET" action="{{ route('admin.users') }}" class="flex items-center gap-2">
        <div class="relative flex-1 min-w-0">
            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[18px]">search</span>
            <input name="q" value="{{ $q }}" placeholder="Search members…"
                   class="w-full h-11 pl-10 pr-3 rounded-xl bg-surface-container-lowest font-body-sm text-body-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-primary/20"/>
        </div>
        <select name="role" onchange="this.form.submit()"
                class="h-11 px-3 rounded-xl bg-surface-container-lowest shadow-sm font-label-md text-label-md text-on-surface-variant focus:outline-none">
            <option value="all" @selected($role === 'all')>All</option>
            @foreach($roles as $r)
                <option value="{{ $r }}" @selected($role === $r)>{{ ucfirst(str_replace('_', ' ', $r)) }}</option>
            @endforeach
        </select>
    </form>

    <div class="flex items-center gap-space-xs overflow-x-auto no-scrollbar pb-1">
        @foreach(['all' => ['All', $totals['all']], 'member' => ['Members', $totals['all'] - $totals['mediators']], 'mediator' => ['Mediators', $totals['mediators']], 'suspended' => ['Suspended', $totals['suspended']]] as $key => [$label, $count])
            <a href="{{ route('admin.users', array_filter(['role' => $key === 'suspended' ? 'all' : $key, 'q' => $key === 'suspended' ? 'suspended' : null])) }}"
               class="shrink-0 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full font-label-md text-label-md
                      {{ $role === $key ? 'bg-primary text-on-primary' : 'bg-surface-container-lowest text-on-surface-variant' }}">
                {{ $label }} <span class="px-1.5 rounded-full text-[11px] {{ $role === $key ? 'bg-on-primary/20' : 'bg-surface-container' }}">{{ $count }}</span>
            </a>
        @endforeach
    </div>

    {{-- Member cards --}}
    @forelse($users as $user)
        @php [$tierIcon, $tierLabel, $tierTone] = $tierFor($user); @endphp
        <article class="flex flex-col gap-2 p-space-md rounded-2xl bg-surface-container-lowest shadow-sm">
            <div class="flex items-start gap-2.5">
                <span class="w-10 h-10 rounded-full bg-primary-fixed text-on-primary-fixed flex items-center justify-center font-bold text-sm shrink-0">
                    {{ $user->avatarGlyph() }}
                </span>
                <div class="min-w-0 flex-1">
                    <div class="flex items-center gap-1 min-w-0">
                        <p class="font-title-sm text-title-sm text-on-surface font-bold truncate">{{ $user->name }}</p>
                        @if($user->mediator_verified_at)
                            <span class="material-symbols-outlined text-primary text-[15px] shrink-0">verified</span>
                        @endif
                    </div>
                    <p class="font-bilingual-hint text-[11px] text-on-surface-variant truncate">
                        {{ $user->area ?? 'ঢাকা' }} · {{ $user->trust_label === 'suspended' ? 'স্থগিত অ্যাকাউন্ট' : 'নির্ভরযোগ্য প্রতিবেশী' }}
                    </p>
                </div>
                <span class="shrink-0 px-2 py-0.5 rounded-full font-label-sm text-label-sm {{ $tierTone }} inline-flex items-center gap-1">
                    <span class="material-symbols-outlined text-[13px]">{{ $tierIcon }}</span> {{ $tierLabel }}
                </span>
            </div>

            <div class="flex flex-wrap items-center gap-x-2 gap-y-1 font-label-sm text-label-sm text-on-surface-variant">
                <span class="inline-flex items-center gap-1">
                    <span class="material-symbols-outlined text-[14px]">location_on</span> {{ $user->area ?? 'Dhaka' }}
                </span>
                <span class="font-mono text-[11px]">#USR-{{ str_pad((string) $user->id, 4, '0', STR_PAD_LEFT) }}</span>
                {{-- contact, one tap each, with the id right here for a support call --}}
                @if($user->phone)
                    <a href="tel:{{ $user->phone }}" class="inline-flex items-center gap-1 font-mono text-[11px] text-primary">
                        <span class="material-symbols-outlined text-[14px]">call</span> {{ $user->phone }}
                    </a>
                @else
                    <span class="inline-flex items-center gap-1 text-[11px]">মোবাইল নেই</span>
                @endif
                <a href="mailto:{{ $user->email }}" class="inline-flex items-center gap-1 text-[11px] truncate max-w-[10rem]">
                    <span class="material-symbols-outlined text-[14px]">mail</span> {{ $user->email }}
                </a>
                <span class="inline-flex items-center gap-1">
                    <span class="material-symbols-outlined text-[14px]">volunteer_activism</span> {{ $user->gifts_given_count }} gifts
                </span>
                @if($user->trust_label === 'suspended')
                    <span class="px-2 py-0.5 rounded-full bg-error-container text-on-error-container">Suspended</span>
                @endif
            </div>

            <div class="flex items-center justify-between gap-2 pt-1">
                <span class="inline-flex items-center gap-1 font-label-sm text-label-sm text-on-surface-variant min-w-0">
                    <span class="material-symbols-outlined text-[14px] shrink-0">schedule</span>
                    <span class="truncate">Active {{ $user->updated_at?->diffForHumans(short: true) ?? 'recently' }}</span>
                </span>
                @if($user->id === auth()->id())
                    <span class="px-2 py-0.5 rounded-full bg-surface-container font-label-sm text-label-sm text-on-surface-variant">You · {{ ucfirst($user->role) }}</span>
                @else
                    <div class="flex items-center gap-1.5 shrink-0">
                        <button type="button"
                                onclick="openRoleSheet({{ $user->id }}, @js($user->name), @js($user->role), @js($user->area ?? 'Dhaka'))"
                                class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-surface-container text-on-surface-variant font-label-sm text-label-sm">
                            <span class="material-symbols-outlined text-[15px]">edit_note</span> Role
                        </button>
                        {{-- v2 screen 38: suspension needs a written reason, so the phone
                             card opens the same drawer instead of a bare toggle. --}}
                        <button type="button" onclick="openMemberDrawer({{ $user->id }})"
                                class="px-2.5 py-1.5 rounded-lg font-label-sm text-label-sm {{ $user->trust_label === 'suspended' ? 'bg-primary text-on-primary' : 'bg-surface-container text-on-surface-variant' }}">
                            {{ $user->trust_label === 'suspended' ? 'Reinstate' : 'Suspend' }}
                        </button>
                    </div>
                @endif
            </div>
        </article>
    @empty
        <div class="flex flex-col items-center gap-2 py-space-xl text-center rounded-2xl bg-surface-container-lowest shadow-sm px-gutter-mobile">
            <span class="w-12 h-12 rounded-full bg-surface-container flex items-center justify-center text-primary">
                <span class="material-symbols-outlined text-[24px]">person_search</span>
            </span>
            <p class="font-title-sm text-title-sm text-on-surface font-bold">No members match that search</p>
            <p class="font-bilingual-hint text-bilingual-hint text-on-surface-variant">কোনো সদস্য পাওয়া যায়নি — অন্য নাম বা ভূমিকা দিয়ে চেষ্টা করুন।</p>
        </div>
    @endforelse

    @if($users->hasPages())
        <div>{{ $users->links() }}</div>
    @endif
</div>

{{-- Change-role sheet (phone only) --}}
<div id="role-sheet" class="lg:hidden fixed inset-0 z-[70] hidden">
    <div class="absolute inset-0 bg-on-background/50 backdrop-blur-sm" onclick="closeRoleSheet()"></div>
    <div class="absolute inset-x-0 bottom-0 max-h-[88vh] rounded-t-3xl bg-surface-container-lowest shadow-2xl flex flex-col translate-y-full transition-transform duration-300" id="role-sheet-panel">
        <div class="flex items-start justify-between gap-2 px-space-md pt-space-md pb-space-sm">
            <div class="min-w-0">
                <p class="font-label-sm text-label-sm text-on-surface-variant">Change member role</p>
                <h2 class="font-title-md text-title-md text-on-surface font-bold truncate" id="role-sheet-name">Member</h2>
                <p class="font-bilingual-hint text-[11px] text-on-surface-variant truncate" id="role-sheet-meta"></p>
            </div>
            <button type="button" onclick="closeRoleSheet()" class="w-8 h-8 rounded-full bg-surface-container flex items-center justify-center text-on-surface-variant shrink-0" aria-label="Close">
                <span class="material-symbols-outlined text-[18px]">close</span>
            </button>
        </div>

        <form method="POST" action="" id="role-form" class="flex flex-col gap-space-sm overflow-y-auto overscroll-contain px-space-md pb-space-md">
            @csrf
            <p class="font-label-md text-label-md text-on-surface font-semibold">Select authorized role · ভূমিকা নির্বাচন</p>
            <div class="flex flex-col gap-2">
                @foreach($roleOptions as $i => [$value, $title, $badge, $body, $icon])
                    <label class="cursor-pointer">
                        <input type="radio" name="role" value="{{ $value }}" class="peer sr-only" data-role-option @checked($i === 0)/>
                        <span class="flex items-start gap-2 p-space-sm rounded-xl border-2 border-outline-variant/50 peer-checked:border-primary peer-checked:bg-primary-fixed/25 transition-colors">
                            <span class="w-8 h-8 rounded-lg bg-surface-container flex items-center justify-center text-primary shrink-0">
                                <span class="material-symbols-outlined text-[17px]">{{ $icon }}</span>
                            </span>
                            <span class="min-w-0">
                                <span class="flex items-center gap-1.5">
                                    <span class="font-label-lg text-label-lg text-on-surface font-semibold">{{ $title }}</span>
                                    <span class="px-1.5 py-0.5 rounded-full bg-surface-container font-label-sm text-[10px] text-on-surface-variant">{{ $badge }}</span>
                                </span>
                                <span class="block font-bilingual-hint text-[11px] text-on-surface-variant">{{ $body }}</span>
                            </span>
                        </span>
                    </label>
                @endforeach
            </div>

            <div class="flex items-center gap-2">
                <button type="submit" class="flex-1 inline-flex items-center justify-center gap-1.5 px-space-md py-2.5 rounded-lg bg-primary text-on-primary font-label-lg text-label-lg">
                    <span class="material-symbols-outlined text-[18px]">how_to_reg</span> Save role
                </button>
                <button type="button" onclick="closeRoleSheet()" class="px-space-md py-2.5 rounded-lg bg-surface-container text-on-surface-variant font-label-lg text-label-lg">Cancel</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    window.openRoleSheet = function (id, name, role, area) {
        const sheet = document.getElementById('role-sheet');
        const panel = document.getElementById('role-sheet-panel');
        const form = document.getElementById('role-form');
        if (!sheet || !form) return;

        form.action = '/admin/users/' + id + '/role';
        document.getElementById('role-sheet-name').textContent = name || 'Member';
        document.getElementById('role-sheet-meta').textContent = (area || '') + ' · current role: ' + role;

        sheet.querySelectorAll('[data-role-option]').forEach((input) => {
            input.checked = input.value === role;
        });

        sheet.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        window.requestAnimationFrame(() => panel.classList.remove('translate-y-full'));
    };

    window.closeRoleSheet = function () {
        const sheet = document.getElementById('role-sheet');
        const panel = document.getElementById('role-sheet-panel');
        if (!sheet) return;
        panel.classList.add('translate-y-full');
        document.body.style.overflow = '';
        window.setTimeout(() => sheet.classList.add('hidden'), 250);
    };

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') window.closeRoleSheet();
    });
</script>
@endpush
