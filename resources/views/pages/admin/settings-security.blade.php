@extends('layouts.admin')

@section('title', 'Login & authentication · Hiba')

@section('content')
<div class="w-full max-w-[72rem]">

    <x-admin.page-header
        :trail="['System Settings', 'Login & authentication']"
        title="Login & authentication"
        bn="লগইন ও প্রমাণীকরণ সেটিংস"
        description="Phone OTP, admin two-factor protection, login attempt limits and the password policy the sign-up and change-password forms actually enforce." />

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
                @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
            </div>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.security.save') }}" class="flex flex-col gap-space-lg">
        @csrf

        {{-- Phone OTP --}}
        <section class="rounded-xl bg-surface-container-lowest p-space-lg shadow-sm">
            <div class="flex items-start gap-space-sm mb-space-md">
                <span class="w-10 h-10 rounded-xl bg-surface-container-low text-primary flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined">sms</span>
                </span>
                <div class="min-w-0">
                    <h2 class="font-title-md text-title-md text-on-surface font-bold">Phone OTP</h2>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">Mobile verification and OTP login for handovers. Shared with the SMS gateway screen, so both always agree.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-space-md">
                <label class="flex flex-col gap-1.5">
                    <span class="font-label-md text-label-md text-on-surface font-semibold">Code length (digits)</span>
                    <input type="number" name="otp_length" min="4" max="8" value="{{ old('otp_length', $policy['otp_length']) }}"
                           class="h-11 px-3 rounded-lg bg-surface-container-low font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary/30"/>
                </label>
                <label class="flex flex-col gap-1.5">
                    <span class="font-label-md text-label-md text-on-surface font-semibold">Validity (minutes)</span>
                    <input type="number" name="otp_ttl" min="1" max="30" value="{{ old('otp_ttl', $policy['otp_ttl']) }}"
                           class="h-11 px-3 rounded-lg bg-surface-container-low font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary/30"/>
                </label>
                <label class="flex flex-col gap-1.5">
                    <span class="font-label-md text-label-md text-on-surface font-semibold">Max resends</span>
                    <input type="number" name="otp_max_resend" min="1" max="10" value="{{ old('otp_max_resend', $policy['otp_max_resend']) }}"
                           class="h-11 px-3 rounded-lg bg-surface-container-low font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary/30"/>
                </label>
            </div>

            <p class="mt-space-sm font-label-sm text-label-sm text-on-surface-variant">
                @if($lastChanged['otp']['at'])
                    Last changed: {{ $lastChanged['otp']['by'] ?? 'system' }} · {{ $lastChanged['otp']['at']->format('Y-m-d H:i') }}
                @else
                    Still on defaults — nothing saved yet.
                @endif
            </p>
        </section>

        {{-- Admin protection --}}
        <section class="rounded-xl bg-surface-container-lowest p-space-lg shadow-sm">
            <div class="flex items-start gap-space-sm mb-space-md">
                <span class="w-10 h-10 rounded-xl bg-surface-container-low text-primary flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined">admin_panel_settings</span>
                </span>
                <div class="min-w-0">
                    <h2 class="font-title-md text-title-md text-on-surface font-bold">Admin protection</h2>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">
                        Two-factor and session limits for the {{ number_format($privilegedCount) }} admin / steward / mediator account(s).
                    </p>
                </div>
            </div>

            <label class="flex items-start gap-space-sm rounded-xl bg-surface-container-low p-space-md {{ $twoFactorTransportReady ? 'cursor-pointer' : 'cursor-not-allowed opacity-80' }}">
                <input type="checkbox" name="require_2fa" value="1" @checked($policy['require_2fa'])
                       @disabled(! $twoFactorTransportReady)
                       class="mt-0.5 w-4 h-4 rounded accent-primary disabled:cursor-not-allowed"/>
                <span class="min-w-0">
                    <span class="flex items-center gap-2 flex-wrap">
                        <span class="font-label-lg text-label-lg text-on-surface font-semibold">Mandatory two-factor for admin, steward and mediator roles</span>
                        @unless($twoFactorTransportReady)
                            <span class="px-2 py-0.5 rounded-full bg-surface-container text-on-surface-variant font-label-sm text-label-sm">Unavailable in this build</span>
                        @endunless
                    </span>
                    <span class="block font-body-sm text-body-sm text-on-surface-variant mt-1">
                        When on, those {{ number_format($privilegedCount) }} accounts must pass a code challenge before reaching any steward page.
                        @unless($twoFactorTransportReady)
                            The gate is built and tested, but <strong>no OTP transport is wired</strong>, so no code could be
                            delivered — switching this on would lock every privileged account, including yours, out of the portal.
                            The switch unlocks automatically once an SMS or email sender is connected.
                        @endunless
                    </span>
                </span>
            </label>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md mt-space-md">
                <label class="flex flex-col gap-1.5">
                    <span class="font-label-md text-label-md text-on-surface font-semibold">Session lifetime (minutes)</span>
                    <input type="number" name="session_lifetime" min="15" max="1440" value="{{ old('session_lifetime', $policy['session_lifetime']) }}"
                           class="h-11 px-3 rounded-lg bg-surface-container-low font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary/30"/>
                    <span class="font-label-sm text-label-sm text-on-surface-variant">
                        Applied to the session cookie on the next authenticated request. Default is 480 (8 hours)
                        and the cookie is refreshed on every visit, so an active member is never signed out.
                    </span>
                </label>
                <label class="flex flex-col gap-1.5">
                    <span class="font-label-md text-label-md text-on-surface font-semibold">Idle timeout (minutes, 0 = off)</span>
                    <input type="number" name="idle_timeout" min="0" max="240" value="{{ old('idle_timeout', $policy['idle_timeout']) }}"
                           class="h-11 px-3 rounded-lg bg-surface-container-low font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary/30"/>
                    <span class="font-label-sm text-label-sm text-on-surface-variant">
                        <strong>Keep at 0 unless you must not.</strong> Every re-login can cost an SMS/OTP —
                        at 0 a signed-in member is never signed out for being idle.
                    </span>
                </label>
            </div>

            <p class="mt-space-sm font-label-sm text-label-sm text-on-surface-variant">
                @if($lastChanged['admin']['at'])
                    Last changed: {{ $lastChanged['admin']['by'] ?? 'system' }} · {{ $lastChanged['admin']['at']->format('Y-m-d H:i') }}
                @else
                    Still on defaults — nothing saved yet.
                @endif
            </p>
        </section>

        {{-- Login control --}}
        <section class="rounded-xl bg-surface-container-lowest p-space-lg shadow-sm">
            <div class="flex items-start gap-space-sm mb-space-md">
                <span class="w-10 h-10 rounded-xl bg-surface-container-low text-primary flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined">lock_clock</span>
                </span>
                <div class="min-w-0">
                    <h2 class="font-title-md text-title-md text-on-surface font-bold">Login control</h2>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">Failed-attempt limit and lockout window, enforced on the sign-in form right now.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
                <label class="flex flex-col gap-1.5">
                    <span class="font-label-md text-label-md text-on-surface font-semibold">Max failed attempts</span>
                    <input type="number" name="max_login_attempts" min="3" max="20" value="{{ old('max_login_attempts', $policy['max_login_attempts']) }}"
                           class="h-11 px-3 rounded-lg bg-surface-container-low font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary/30"/>
                </label>
                <label class="flex flex-col gap-1.5">
                    <span class="font-label-md text-label-md text-on-surface font-semibold">Lockout duration (minutes)</span>
                    <input type="number" name="lockout_minutes" min="1" max="120" value="{{ old('lockout_minutes', $policy['lockout_minutes']) }}"
                           class="h-11 px-3 rounded-lg bg-surface-container-low font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary/30"/>
                </label>
            </div>

            <div class="mt-space-md rounded-xl bg-surface-container-low p-space-md">
                <p class="font-label-md text-label-md text-on-surface font-semibold">Allowed countries</p>
                <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
                    Only <strong>Bangladesh (BD, +880)</strong> is approved for direct sign-in. Sign-ins from
                    elsewhere still succeed if the credentials are right — there is no country allow-list
                    module in this build, so nothing here claims to block them.
                </p>
            </div>

            <p class="mt-space-sm font-label-sm text-label-sm text-on-surface-variant">
                @if($lastChanged['attempts']['at'])
                    Last changed: {{ $lastChanged['attempts']['by'] ?? 'system' }} · {{ $lastChanged['attempts']['at']->format('Y-m-d H:i') }}
                @else
                    Still on defaults — nothing saved yet.
                @endif
            </p>
        </section>

        {{-- Password policy --}}
        <section class="rounded-xl bg-surface-container-lowest p-space-lg shadow-sm">
            <div class="flex items-start gap-space-sm mb-space-md">
                <span class="w-10 h-10 rounded-xl bg-surface-container-low text-primary flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined">password</span>
                </span>
                <div class="min-w-0">
                    <h2 class="font-title-md text-title-md text-on-surface font-bold">Password policy</h2>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">Minimum standard for new registrations and password changes. Both forms read this policy live.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md items-start">
                <label class="flex flex-col gap-1.5">
                    <span class="font-label-md text-label-md text-on-surface font-semibold">Minimum length (characters)</span>
                    <span class="font-label-sm text-label-sm text-on-surface-variant">4 is the floor this build allows. Shorter values are rejected on save.</span>
                    <input type="number" name="password_min" min="4" max="32" value="{{ old('password_min', $policy['password_min']) }}"
                           class="h-11 px-3 rounded-lg bg-surface-container-low font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary/30"/>
                </label>
                <div class="flex flex-col gap-2">
                    <label class="flex items-start gap-2 cursor-pointer">
                        <input type="checkbox" name="password_require_number" value="1" @checked(old('password_require_number', $policy['password_require_number']))
                               class="mt-1 w-4 h-4 rounded accent-primary"/>
                        <span class="font-body-sm text-body-sm text-on-surface">Require at least one number (0–9)</span>
                    </label>
                    <label class="flex items-start gap-2 cursor-pointer">
                        <input type="checkbox" name="password_block_common" value="1" @checked(old('password_block_common', $policy['password_block_common']))
                               class="w-4 h-4 mt-1 rounded accent-primary"/>
                        <span class="font-body-sm text-body-sm text-on-surface">Block common passwords</span>
                    </label>
                </div>
            </div>

            <p class="mt-space-md rounded-lg bg-surface-container-low px-space-md py-space-sm font-body-sm text-body-sm text-on-surface">
                <span class="font-label-sm text-label-sm text-on-surface-variant block">Members will see this rule:</span>
                {{ \App\Support\AuthPolicy::passwordHint() }}
            </p>

            <p class="mt-space-sm font-label-sm text-label-sm text-on-surface-variant">
                @if($lastChanged['password']['at'])
                    Last changed: {{ $lastChanged['password']['by'] ?? 'system' }} · {{ $lastChanged['password']['at']->format('Y-m-d H:i') }}
                @else
                    Still on defaults — nothing saved yet.
                @endif
            </p>
        </section>

        <div class="flex items-center justify-end gap-space-sm">
            <a href="{{ route('admin.settings') }}" class="h-11 px-space-lg inline-flex items-center rounded-lg bg-surface-container text-on-surface-variant font-label-lg text-label-lg">Cancel</a>
            <button class="h-11 px-space-lg rounded-lg bg-primary text-on-primary font-label-lg text-label-lg hover:bg-primary-container transition-colors">
                Save changes
            </button>
        </div>
    </form>

    {{-- Recent sessions: real rows, or an honest empty note --}}
    <section class="mt-space-lg rounded-xl bg-surface-container-lowest p-space-lg shadow-sm">
        <h2 class="font-title-md text-title-md text-on-surface font-bold">Recent sessions</h2>
        <p class="font-body-sm text-body-sm text-on-surface-variant mb-space-md">
            Live rows from the session table — the only login history this build stores. Failed attempts are counted but not logged per email.
        </p>

        @forelse($recentSessions as $row)
            @php $who = $recentSessions->count() ? \App\Models\User::find($row->user_id) : null; @endphp
            <div class="flex items-center justify-between gap-2 py-2 border-t border-outline-variant/40 first:border-t-0">
                <div class="min-w-0">
                    <p class="font-label-md text-label-md text-on-surface truncate">{{ $who?->name ?? 'Unknown member' }}</p>
                    <p class="font-label-sm text-label-sm text-on-surface-variant">{{ $who?->role ?? '—' }} · {{ $row->ip_address ?? 'no IP' }}</p>
                </div>
                <span class="font-label-sm text-label-sm text-on-surface-variant shrink-0">
                    {{ \Illuminate\Support\Carbon::createFromTimestamp((int) $row->last_activity)->diffForHumans(short: true) }}
                </span>
            </div>
        @empty
            <p class="font-body-sm text-body-sm text-on-surface-variant">No session rows yet.</p>
        @endforelse
    </section>
</div>
@endsection
