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

        // ধাপ O: the reader's language is settled first among our own middleware, so every
        // screen and every notice below is already in the right language.
        //
        // It must run *after* Laravel's own web stack, not before: `prepend` put it ahead of
        // StartSession, so it read an empty session and the interface fell back to English —
        // the labels looked right (views run later, when the session exists) but `<html lang>`
        // did not. A browser run caught it; the tests could not, because a test hands the same
        // session store over before the request begins.
        $middleware->web(append: [
            \App\Http\Middleware\SetLocale::class,
            \App\Http\Middleware\EnforceAuthPolicy::class,
        ]);

        // ধাপ A5: every change a steward makes is recorded, in one place rather than in forty-four
        // controllers. Appended last so it sees the finished request and the real response status.
        $middleware->web(append: [
            \App\Http\Middleware\RecordStewardAction::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // ধাপ N: /api/* always answers in the app's one error envelope — never an HTML page,
        // never a redirect to the login screen.
        $exceptions->render(fn (Throwable $e, Illuminate\Http\Request $request) =>
            \App\Exceptions\ApiExceptionRenderer::render($e, $request));
    })->create();
