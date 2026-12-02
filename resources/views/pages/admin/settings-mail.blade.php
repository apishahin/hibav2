@extends('layouts.admin')

@section('title', 'Mail & SMTP · Hiba')

@section('content')
<div class="w-full max-w-[72rem]">

    <x-admin.page-header
        :trail="['System Settings', 'Mail & SMTP']"
        title="Mail & SMTP"
        bn="মেইল ও SMTP সেটিংস"
        description="Outgoing mail provider, credentials and which automatic emails are switched on. Stored credentials are never shown back to you." />

    <div class="mb-space-lg rounded-xl bg-surface-container-low p-space-md">
        <p class="font-label-md text-label-md text-on-surface font-semibold">What the app is using right now</p>
        <p class="font-body-sm text-body-sm text-on-surface-variant">
            Effective mailer: <span class="font-mono">{{ $effective['mailer'] }}</span> ·
            host <span class="font-mono">{{ $effective['host'] }}:{{ $effective['port'] }}</span> ·
            from <span class="font-mono">{{ $effective['from'] }}</span>.
            These come from <span class="font-mono">.env</span>; the form below stores your intent for when
            the app is pointed at it.
        </p>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-space-xl items-start">

        <form method="POST" action="{{ route('admin.mail.save') }}" class="xl:col-span-2 rounded-xl bg-surface-container-lowest p-space-lg shadow-sm flex flex-col gap-space-md">
            @csrf
            <h2 class="font-title-md text-title-md text-on-surface font-bold">Provider &amp; server</h2>

            <label class="flex flex-col gap-1.5">
                <span class="font-label-md text-label-md text-on-surface font-semibold">Provider</span>
                <select name="provider" class="h-11 px-3 rounded-lg bg-surface-container-low font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary/30">
                    @foreach(['smtp' => 'SMTP (generic)', 'postmark' => 'Postmark', 'ses' => 'Amazon SES'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('provider', $mail['provider']) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </label>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-space-md">
                <label class="flex flex-col gap-1.5 sm:col-span-2">
                    <span class="font-label-md text-label-md text-on-surface font-semibold">Host</span>
                    <input name="host" value="{{ old('host', $mail['host']) }}" required
                           class="h-11 px-3 rounded-lg bg-surface-container-low font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary/30"/>
                </label>
                <label class="flex flex-col gap-1.5">
                    <span class="font-label-md text-label-md text-on-surface font-semibold">Port</span>
                    <input name="port" type="number" min="1" max="65535" value="{{ old('port', $mail['port']) }}" required
                           class="h-11 px-3 rounded-lg bg-surface-container-low font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary/30"/>
                </label>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
                <label class="flex flex-col gap-1.5">
                    <span class="font-label-md text-label-md text-on-surface font-semibold">Encryption</span>
                    <select name="encryption" class="h-11 px-3 rounded-lg bg-surface-container-low font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary/30">
                        @foreach(['tls' => 'TLS', 'ssl' => 'SSL', 'none' => 'None'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('encryption', $mail['encryption']) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="flex flex-col gap-1.5">
                    <span class="font-label-md text-label-md text-on-surface font-semibold">Username</span>
                    <input name="username" value="{{ old('username', $mail['username']) }}"
                           class="h-11 px-3 rounded-lg bg-surface-container-low font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary/30"/>
                </label>
            </div>

            <label class="flex flex-col gap-1.5">
                <span class="font-label-md text-label-md text-on-surface font-semibold">Password / API key</span>
                <input name="password" type="password"  autocomplete="new-password"
                       placeholder="{{ $mail['has_password'] ? '•••••••• stored — leave blank to keep it' : 'Not set yet' }}"
                       class="h-11 px-3 rounded-lg bg-surface-container-low font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary/30"/>
                <span class="font-label-sm text-label-sm text-on-surface-variant">
                    Stored value is never echoed back. Leave blank to keep the current one.
                </span>
            </label>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
                <label class="flex flex-col gap-1.5">
                    <span class="font-label-md text-label-md text-on-surface font-semibold">From name</span>
                    <input name="from_name" value="{{ old('from_name', $mail['from_name']) }}" required
                           class="h-11 px-3 rounded-lg bg-surface-container-low font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary/30"/>
                </label>
                <label class="flex flex-col gap-1.5">
                    <span class="font-label-md text-label-md text-on-surface font-semibold">From address</span>
                    <input name="from_address" type="email" value="{{ old('from_address', $mail['from_address']) }}" required
                           class="h-11 px-3 rounded-lg bg-surface-container-low font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary/30"/>
                </label>
            </div>

            <div class="flex flex-col gap-2">
                <span class="font-label-md text-label-md text-on-surface font-semibold">System emails</span>
                @foreach([
                    'welcome_member' => ['Welcome & registration', 'Sent once when an account is created.'],
                    'gift_match_alert' => ['Gift request & matching', 'When a member claims or matches on a listing.'],
                    'handover_pin_notice' => ['Handover PIN & safe hub', 'The 6-digit PIN and hub details.'],
                    'security_otp_reset' => ['Password reset & security alerts', 'Reset links and security notices.'],
                    'donation_receipt' => ['Monthly donation receipt', 'Not used in this build — no donation module yet.'],
                ] as $key => [$label, $hint])
                    <label class="flex items-start gap-2 rounded-lg bg-surface-container-low p-space-sm cursor-pointer">
                        <input type="checkbox" name="templates[{{ $key }}]" value="1" @checked(old('templates.'.$key, $templates[$key] ?? true))
                               class="mt-1 w-4 h-4 rounded accent-primary"/>
                        <span class="min-w-0">
                            <span class="block font-label-md text-label-md text-on-surface">{{ $label }} <span class="font-mono text-[11px] text-on-surface-variant">{{ $key }}</span></span>
                            <span class="block font-label-sm text-label-sm text-on-surface-variant">{{ $hint }}</span>
                        </span>
                    </label>
                @endforeach
                <p class="font-label-sm text-label-sm text-on-surface-variant">
                    These switches are recorded. <strong>No email is actually sent by this build yet</strong> —
                    the mailer is <span class="font-mono">{{ $effective['mailer'] }}</span> and the app has no
                    template for them, so they are an intent log, not a promise.
                </p>
            </div>

            @if($lastChange)
                <p class="font-label-sm text-label-sm text-on-surface-variant">
                    Last changed: {{ $lastChange['by'] ?? 'system' }} · {{ $lastChange['at']->format('Y-m-d H:i') }}
                </p>
            @endif

            <button class="h-11 rounded-lg bg-primary text-on-primary font-label-lg text-label-lg">Save settings</button>
        </form>

        <section class="rounded-xl bg-surface-container-lowest p-space-lg shadow-sm">
            <h2 class="font-title-md text-title-md text-on-surface font-bold">Send a test message</h2>
            <p class="font-body-sm text-body-sm text-on-surface-variant mb-space-md">
                Uses the live mailer. With <span class="font-mono">log</span> nothing leaves the machine —
                the message is written to storage/logs/laravel.log.
            </p>

            <form method="POST" action="{{ route('admin.mail.test') }}" class="flex flex-col gap-space-sm">
                @csrf
                <label class="flex flex-col gap-1.5">
                    <span class="font-label-md text-label-md text-on-surface font-semibold">Send to</span>
                    <input name="to" type="email" value="{{ old('to', auth()->user()->email) }}" required
                           class="h-11 px-3 rounded-lg bg-surface-container-low font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary/30"/>
                </label>
                <button class="h-11 rounded-lg bg-surface-container text-tertiary font-label-lg text-label-lg inline-flex items-center justify-center gap-1.5">
                    <span class="material-symbols-outlined text-[18px]">send</span> Send test
                </button>
            </form>

            <div class="mt-space-md rounded-lg bg-surface-container-low p-space-sm">
                <p class="font-label-sm text-label-sm text-on-surface-variant">Honesty note</p>
                <p class="font-body-sm text-body-sm text-on-surface">
                    Saving this form does not change the running mailer. Point
                    <span class="font-mono">MAIL_MAILER</span>/<span class="font-mono">MAIL_HOST</span> in .env at
                    the same values to make them take effect.
                </p>
            </div>
        </section>
    </div>
</div>
@endsection
