@extends('layouts.admin')

@section('title', 'API access & tokens · Hiba')

@section('content')
<div class="w-full max-w-[72rem]">

    <x-admin.page-header
        :trail="['Integrations', 'API access']"
        title="API access & tokens"
        bn="API অ্যাক্সেস ও টোকেন"
        description="Read-only bearer tokens for partners and outward integrations. A token is shown once when issued, stored only as a hash, and can be revoked at any time." />

    {{-- The one and only time the plain token is visible. --}}
    @if(session('new_token'))
        <div class="mb-space-md rounded-xl bg-secondary-fixed/60 p-space-md">
            <div class="flex items-start gap-2">
                <span class="material-symbols-outlined text-on-secondary-fixed text-[22px]">warning</span>
                <div class="min-w-0 flex-1">
                    <p class="font-title-sm text-title-sm text-on-secondary-fixed font-bold">New API token created</p>
                    <p class="font-body-sm text-body-sm text-on-secondary-fixed/90">
                        This is the only time the token is shown — only its hash is stored. Copy it into the partner's secret store now.
                    </p>
                    <div class="mt-space-sm flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                        <input readonly id="new-token" value="{{ session('new_token') }}"
                               class="flex-1 min-w-0 h-11 px-3 rounded-lg bg-surface-container-lowest font-mono text-[13px] text-on-surface"/>
                        <button type="button" data-copy="#new-token"
                                class="h-11 px-space-md rounded-lg bg-primary text-on-primary font-label-lg text-label-lg inline-flex items-center justify-center gap-1.5">
                            <span class="material-symbols-outlined text-[18px]">content_copy</span>
                            <span data-copy-label>Copy</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-space-md mb-space-lg">
        @foreach([
            ['Active tokens', $counts['active'], 'vpn_key'],
            ['Revoked', $counts['revoked'], 'block'],
            ['Expired', $counts['expired'], 'schedule'],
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

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-space-xl items-start">

        {{-- Token list --}}
        <section class="xl:col-span-2 rounded-xl bg-surface-container-lowest shadow-sm overflow-hidden">
            <div class="flex items-center justify-between gap-2 px-space-md py-space-sm border-b border-outline-variant/40">
                <h2 class="font-title-sm text-title-sm text-on-surface font-bold">Issued tokens</h2>
                <form method="GET" action="{{ route('admin.api-access') }}" class="flex items-center gap-1.5">
                    <input name="q" value="{{ $q }}" placeholder="Search by name…"
                           class="h-9 px-3 rounded-lg bg-surface-container-low font-body-sm text-body-sm w-40 focus:outline-none focus:ring-2 focus:ring-primary/20"/>
                    <button class="h-9 px-3 rounded-lg bg-surface-container text-on-surface-variant font-label-sm text-label-sm">Search</button>
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[44rem] text-left">
                    <thead>
                        <tr class="bg-surface-container-low font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">
                            <th class="px-space-md py-space-sm">Name</th>
                            <th class="px-space-sm py-space-sm">Scopes</th>
                            <th class="px-space-sm py-space-sm">Created</th>
                            <th class="px-space-sm py-space-sm">Last used</th>
                            <th class="px-space-sm py-space-sm">Expires</th>
                            <th class="px-space-md py-space-sm text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tokens as $token)
                            @php
                                $revoked = $token->revoked_at !== null;
                                $expired = ! $revoked && ! $token->isActive();
                            @endphp
                            <tr class="border-t border-outline-variant/40 align-top {{ $revoked ? 'opacity-60' : '' }}">
                                <td class="px-space-md py-space-sm">
                                    <p class="font-label-lg text-label-lg text-on-surface">{{ $token->name }}</p>
                                    <p class="font-label-sm text-label-sm text-on-surface-variant font-mono">{{ $token->masked() }}</p>
                                    <p class="font-label-sm text-label-sm text-outline">
                                        created by {{ $token->creator?->name ?? 'system' }}
                                    </p>
                                    @if($revoked)
                                        <p class="mt-1 font-label-sm text-label-sm text-error">
                                            Revoked {{ $token->revoked_at->format('Y-m-d') }}
                                            @if($token->revoked_reason) — {{ $token->revoked_reason }} @endif
                                        </p>
                                    @elseif($expired)
                                        <p class="mt-1 font-label-sm text-label-sm text-error">Expired</p>
                                    @endif
                                </td>
                                <td class="px-space-sm py-space-sm">
                                    <div class="flex flex-wrap gap-1">
                                        @foreach((array) $token->abilities as $ability)
                                            <span class="px-2 py-0.5 rounded-full bg-surface-container font-label-sm text-label-sm text-on-surface-variant">{{ $ability }}</span>
                                        @endforeach
                                    </div>
                                </td>
                                <td class="px-space-sm py-space-sm font-label-sm text-label-sm text-on-surface-variant whitespace-nowrap">
                                    {{ $token->created_at?->format('Y-m-d') }}
                                </td>
                                <td class="px-space-sm py-space-sm font-label-sm text-label-sm text-on-surface-variant whitespace-nowrap">
                                    {{ $token->last_used_at?->format('Y-m-d H:i') ?? 'Never' }}
                                </td>
                                <td class="px-space-sm py-space-sm font-label-sm text-label-sm whitespace-nowrap {{ $expired ? 'text-error' : 'text-on-surface-variant' }}">
                                    {{ $token->expires_at?->format('Y-m-d') ?? 'No expiry' }}
                                </td>
                                <td class="px-space-md py-space-sm text-right">
                                    @if($revoked)
                                        <span class="font-label-sm text-label-sm text-outline">Revoked</span>
                                    @else
                                        <form method="POST" action="{{ route('admin.api-access.revoke', $token) }}" class="flex flex-col items-end gap-1">
                                            @csrf
                                            <input name="reason" required minlength="5" maxlength="200" placeholder="Why revoke?"
                                                   class="h-8 w-44 px-2 rounded-lg bg-surface-container-low font-label-sm text-label-sm focus:outline-none focus:ring-2 focus:ring-primary/20"/>
                                            <button class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-error-container text-on-error-container font-label-sm text-label-sm">
                                                <span class="material-symbols-outlined text-[15px]">block</span> Revoke
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-space-md py-space-xl text-center">
                                    <span class="material-symbols-outlined text-outline text-[32px]">key_off</span>
                                    <p class="font-body-md text-body-md text-on-surface font-semibold mt-2">No API tokens yet</p>
                                    <p class="font-body-sm text-body-sm text-on-surface-variant">
                                        Nothing can call the API until a token is issued. Use the form to the right.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{-- Issue form --}}
        <section class="rounded-xl bg-surface-container-lowest p-space-lg shadow-sm">
            <h2 class="font-title-md text-title-md text-on-surface font-bold">Create a token</h2>
            <p class="font-body-sm text-body-sm text-on-surface-variant mb-space-md">
                Scopes are read-only. A token can only do what its scopes allow.
            </p>

            <form method="POST" action="{{ route('admin.api-access.store') }}" class="flex flex-col gap-space-md">
                @csrf

                <label class="flex flex-col gap-1.5">
                    <span class="font-label-md text-label-md text-on-surface font-semibold">Token name</span>
                    <input name="name" value="{{ old('name') }}" required minlength="3" maxlength="60"
                           placeholder="e.g. BRAC Relief Sync"
                           class="h-11 px-3 rounded-lg bg-surface-container-low font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary/30"/>
                    <span class="font-label-sm text-label-sm text-on-surface-variant">A human name you will recognise in a year.</span>
                </label>

                <div class="flex flex-col gap-2">
                    <span class="font-label-md text-label-md text-on-surface font-semibold">Scopes</span>
                    @foreach($abilities as $key => [$label, $bn, $explain])
                        <label class="flex items-start gap-2 rounded-lg bg-surface-container-low p-space-sm cursor-pointer">
                            <input type="checkbox" name="abilities[]" value="{{ $key }}" @checked(in_array($key, old('abilities', []), true))
                                   class="mt-1 w-4 h-4 rounded accent-primary"/>
                            <span class="min-w-0">
                                <span class="block font-label-md text-label-md text-on-surface">{{ $label }} <span class="font-mono text-[11px] text-on-surface-variant">{{ $key }}</span></span>
                                <span class="block font-label-sm text-label-sm text-on-surface-variant">{{ $explain }}</span>
                            </span>
                        </label>
                    @endforeach
                </div>

                <label class="flex flex-col gap-1.5">
                    <span class="font-label-md text-label-md text-on-surface font-semibold">Expiry</span>
                    <select name="expiry" class="h-11 px-3 rounded-lg bg-surface-container-low font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary/30">
                        @foreach(['30' => '30 days', '90' => '90 days', '365' => '1 year', 'never' => 'No expiry'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('expiry', '90') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <span class="font-label-sm text-label-sm text-on-surface-variant">
                        “No expiry” is a long-lived risk — use it only for a trusted server-to-server integration.
                    </span>
                </label>

                <button class="h-11 rounded-lg bg-primary text-on-primary font-label-lg text-label-lg inline-flex items-center justify-center gap-1.5">
                    <span class="material-symbols-outlined text-[18px]">add</span> Create token
                </button>
            </form>

            <div class="mt-space-md rounded-lg bg-surface-container-low p-space-sm">
                <p class="font-label-sm text-label-sm text-on-surface-variant">Endpoint base</p>
                <p class="font-mono text-[12px] text-on-surface break-all">{{ url('/') }}/api/{stats|gifts|hubs|requests}</p>
                <p class="font-label-sm text-label-sm text-on-surface-variant mt-1">
                    Call with <span class="font-mono">Authorization: Bearer hiba_…</span>
                </p>
            </div>
        </section>
    </div>
</div>

@push('scripts')
<script>
    document.querySelectorAll('[data-copy]').forEach((button) => {
        button.addEventListener('click', async () => {
            const input = document.querySelector(button.dataset.copy);
            if (!input) return;
            try {
                await navigator.clipboard.writeText(input.value);
            } catch (e) {
                input.select();
                document.execCommand('copy');
            }
            const label = button.querySelector('[data-copy-label]');
            if (label) {
                label.textContent = 'Copied';
                setTimeout(() => { label.textContent = 'Copy'; }, 1600);
            }
        });
    });
</script>
@endpush
@endsection
