<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withSchedule(function (\Illuminate\Console\Scheduling\Schedule $schedule) {
        // ধাপ C — gifts expire and handovers are reminded once a day.
        $schedule->command('hiba:expire-stale')->dailyAt('03:15');
        $schedule->command('hiba:handover-reminders')->dailyAt('09:00');
    })
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'admin' => \App\Http\Middleware\EnsureUserIsAdmin::class,
            // v2 screen 51: bearer-token guard for the read-only partner API.
            'api.token' => \App\Http\Middleware\AuthenticateApiToken::class,
        ]);

        // v2 screen 50: maintenance switch saved on the system screen, applied to
        // every web request (stewards keep access so they can turn it off).
        $middleware->web(append: [
            \App\Http\Middleware\MaintenanceMode::class,
        ]);

        // v2 screen 47: idle timeout + mandatory-2FA gate for privileged roles.
        // Appended globally so every authenticated request honours the policy
        // saved on the security screen — no route has to opt in.
        $middleware->web(append: [
            \App\Http\Middleware\EnforceAuthPolicy::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
