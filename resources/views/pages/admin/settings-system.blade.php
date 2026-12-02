@extends('layouts.admin')

@section('title', 'System health & maintenance · Hiba')

@section('content')
<div class="w-full max-w-[72rem]">

    <x-admin.page-header
        :trail="['System Settings', 'System & maintenance']"
        title="System health & maintenance"
        bn="সিস্টেম স্বাস্থ্য ও রক্ষণাবেক্ষণ"
        description="Runtime facts read from this server, the maintenance switch, and the background queue. Anything this build cannot see is labelled instead of guessed." />

    {{-- Maintenance switch --}}
    <form method="POST" action="{{ route('admin.system.save') }}" class="rounded-xl bg-surface-container-lowest p-space-lg shadow-sm mb-space-xl">
        @csrf
        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-space-sm">
            <div class="min-w-0">
                <h2 class="font-title-md text-title-md text-on-surface font-bold">Maintenance mode</h2>
                <p class="font-body-sm text-body-sm text-on-surface-variant">
                    Visitors get a 503 with your message below. Stewards, admins and mediators keep full access,
                    so whoever switches it on can switch it off.
                </p>
            </div>
            <span class="shrink-0 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full font-label-md text-label-md
                         {{ $maintenance['enabled'] ? 'bg-error-container text-on-error-container' : 'bg-primary-fixed text-on-primary-fixed' }}">
                <span class="material-symbols-outlined text-[16px]">{{ $maintenance['enabled'] ? 'engineering' : 'check_circle' }}</span>
                {{ $maintenance['enabled'] ? 'Maintenance ON' : 'Normal (off)' }}
            </span>
        </div>

        <div class="mt-space-md grid grid-cols-1 xl:grid-cols-3 gap-space-md">
            <label class="xl:col-span-3 flex items-start gap-2 rounded-xl bg-surface-container-low p-space-md cursor-pointer">
                <input type="checkbox" name="enabled" value="1" @checked(old('enabled', $maintenance['enabled']))
                       class="mt-1 w-4 h-4 rounded accent-primary"/>
                <span class="min-w-0">
                    <span class="block font-label-lg text-label-lg text-on-surface font-semibold">Turn maintenance mode on</span>
                    <span class="block font-body-sm text-body-sm text-on-surface-variant">
                        Leave the start/end boxes empty for “from now until switched off”, or set a window and it
                        applies only inside those dates.
                    </span>
                </span>
            </label>

            <label class="xl:col-span-3 flex flex-col gap-1.5">
                <span class="font-label-md text-label-md text-on-surface font-semibold">Message visitors see (Bangla welcome)</span>
                <textarea name="message" rows="2" required minlength="10" maxlength="300"
                          class="w-full px-3 py-2.5 rounded-lg bg-surface-container-low font-body-sm text-body-sm resize-none focus:outline-none focus:ring-2 focus:ring-primary/30">{{ old('message', $maintenance['message']) }}</textarea>
            </label>

            <label class="flex flex-col gap-1.5">
                <span class="font-label-md text-label-md text-on-surface font-semibold">Scheduled start (optional)</span>
                <input type="datetime-local" name="starts_at" value="{{ old('starts_at', $maintenance['starts_at'] ? \Illuminate\Support\Carbon::parse($maintenance['starts_at'])->format('Y-m-d\TH:i') : '') }}"
                       class="h-11 px-3 rounded-lg bg-surface-container-low font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary/30"/>
            </label>
            <label class="flex flex-col gap-1.5">
                <span class="font-label-md text-label-md text-on-surface font-semibold">Scheduled end (optional)</span>
                <input type="datetime-local" name="ends_at" value="{{ old('ends_at', $maintenance['ends_at'] ? \Illuminate\Support\Carbon::parse($maintenance['ends_at'])->format('Y-m-d\TH:i') : '') }}"
                       class="h-11 px-3 rounded-lg bg-surface-container-low font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary/30"/>
            </label>
            <div class="flex items-end">
                <button class="h-11 w-full rounded-lg bg-primary text-on-primary font-label-lg text-label-lg inline-flex items-center justify-center gap-1.5">
                    <span class="material-symbols-outlined text-[18px]">save</span> Save maintenance settings
                </button>
            </div>
        </div>

        <div class="mt-space-md flex items-start gap-2 rounded-xl bg-surface-container-low p-space-md">
            <span class="material-symbols-outlined text-primary text-[20px]">vpn_key</span>
            <p class="font-body-sm text-body-sm text-on-surface-variant">
                <strong>Bypass secret:</strong> there is no bypass URL shown here on purpose. Laravel's
                <span class="font-mono">php artisan down --secret=…</span> token stays server-side; printing it on a screen
                would defeat its purpose.
            </p>
        </div>
    </form>

    {{-- Runtime --}}
    <section class="rounded-xl bg-surface-container-lowest p-space-lg shadow-sm mb-space-xl">
        <h2 class="font-title-md text-title-md text-on-surface font-bold mb-space-md">Runtime</h2>
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-space-md">
            @foreach([
                ['PHP', $health['php'], 'code'],
                ['Laravel', $health['laravel'], 'layers'],
                ['Environment', $health['environment'], 'public'],
                ['Debug', $health['debug'] ? 'ON' : 'off', 'bug_report'],
                ['Database', $health['db_size_mb'].' MB', 'database'],
                ['Sessions', $health['session_driver'], 'groups'],
                ['Cache', $health['cache_driver'], 'bolt'],
                ['Queue', $health['queue_driver'], 'queue'],
                ['Mailer', $health['mailer'], 'mail'],
                ['Free disk', $health['disk_free_gb'].' GB', 'hard_drive'],
                ['Timezone', $health['timezone'], 'schedule'],
            ] as [$label, $value, $icon])
                <div class="rounded-xl bg-surface-container-low p-space-sm">
                    <span class="material-symbols-outlined text-primary text-[18px]">{{ $icon }}</span>
                    <p class="font-label-lg text-label-lg text-on-surface font-semibold truncate">{{ $value }}</p>
                    <p class="font-label-sm text-label-sm text-on-surface-variant">{{ $label }}</p>
                </div>
            @endforeach
        </div>
        @if($health['debug'])
            <p class="mt-space-md rounded-lg bg-error-container/60 px-space-md py-space-sm font-label-md text-label-md text-on-error-container">
                Debug mode is ON — error pages show stack traces and file paths. Turn <span class="font-mono">APP_DEBUG=false</span>
                before this app is public.
            </p>
        @endif
    </section>

    <div class="grid grid-cols-1 xl:grid-cols-2 gap-space-xl items-start">
        {{-- Queue --}}
        <section class="rounded-xl bg-surface-container-lowest p-space-lg shadow-sm">
            <h2 class="font-title-md text-title-md text-on-surface font-bold">Background jobs</h2>
            <p class="font-body-sm text-body-sm text-on-surface-variant mb-space-md">
                Read straight from the jobs tables. Driver: <span class="font-mono">{{ $health['queue_driver'] }}</span>.
            </p>

            <div class="grid grid-cols-2 gap-space-md">
                <div class="rounded-xl bg-surface-container-low p-space-md">
                    <p class="font-headline-sm text-headline-sm text-on-surface font-bold">{{ $jobs['pending'] ?? '—' }}</p>
                    <p class="font-label-sm text-label-sm text-on-surface-variant">Pending jobs</p>
                </div>
                <div class="rounded-xl bg-surface-container-low p-space-md">
                    <p class="font-headline-sm text-headline-sm font-bold {{ ($jobs['failed'] ?? 0) > 0 ? 'text-error' : 'text-on-surface' }}">{{ $jobs['failed'] ?? '—' }}</p>
                    <p class="font-label-sm text-label-sm text-on-surface-variant">Failed jobs</p>
                </div>
            </div>

            @forelse($jobs['recent_failed'] as $failed)
                <div class="mt-space-sm rounded-lg bg-error-container/50 p-space-sm">
                    <p class="font-label-sm text-label-sm text-on-error-container font-semibold">
                        {{ $failed->queue }} · {{ \Illuminate\Support\Carbon::parse($failed->failed_at)->format('Y-m-d H:i') }}
                    </p>
                    <p class="font-mono text-[11px] text-on-error-container/90 line-clamp-2">{{ \Illuminate\Support\Str::limit($failed->exception, 160) }}</p>
                </div>
            @empty
                <p class="mt-space-sm font-body-sm text-body-sm text-on-surface-variant">No failed jobs recorded.</p>
            @endforelse
        </section>

        {{-- Scheduler --}}
        <section class="rounded-xl bg-surface-container-lowest p-space-lg shadow-sm">
            <h2 class="font-title-md text-title-md text-on-surface font-bold">Scheduled tasks</h2>
            <p class="font-body-sm text-body-sm text-on-surface-variant mb-space-md">
                What this build <em>defines</em> — with the honest status of each.
            </p>

            @unless($schedulerWired)
                <p class="mb-space-md rounded-lg bg-secondary-fixed/60 px-space-md py-space-sm font-label-md text-label-md text-on-secondary-fixed">
                    The scheduler does not appear to be running on this machine (no recent
                    <span class="font-mono">framework/schedule.lock</span>). On Windows, add a Task Scheduler entry:
                    <span class="font-mono">php artisan schedule:run</span> every minute.
                </p>
            @endunless

            <div class="flex flex-col">
                @foreach($schedules as [$name, $cron, $state])
                    <div class="flex items-start justify-between gap-2 py-2 border-t border-outline-variant/40 first:border-t-0">
                        <div class="min-w-0">
                            <p class="font-label-md text-label-md text-on-surface">{{ $name }}</p>
                            <p class="font-label-sm text-label-sm text-on-surface-variant">{{ $state }}</p>
                        </div>
                        <span class="shrink-0 font-mono text-[11px] text-on-surface-variant">{{ $cron }}</span>
                    </div>
                @endforeach
            </div>
        </section>
    </div>
</div>
@endsection
