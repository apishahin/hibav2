<?php

namespace App\Providers;

use App\Models\SafeHub;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // ধাপ N: the app's three speeds. Reading is generous (a member may scroll and refresh),
        // writing is modest, and signing in is strict — the web form's own limit is the model.
        // The names are prefixed so the partner API's limits are untouched.
        RateLimiter::for('api-read', fn (Request $r) => Limit::perMinute(120)
            ->by($r->user()?->id ?: $r->ip()));

        RateLimiter::for('api-write', fn (Request $r) => Limit::perMinute(30)
            ->by($r->user()?->id ?: $r->ip()));

        RateLimiter::for('api-login', fn (Request $r) => [
            Limit::perMinute(10)->by($r->ip()),
            Limit::perMinute(5)->by(mb_strtolower((string) $r->input('email')).'|'.$r->ip()),
        ]);

        // The footer used to print five invented city totals. It now prints the hubs that
        // exist, with a live count of the gifts waiting at each one.
        // ধাপ F: the request limit is one rule, read by every screen that can start a request
        // (gift page, catalogue card, modal). Resolved once per request, only for a signed-in
        // member, and never on the admin panel.
        View::composer(['partials.request-modal', 'partials.limit-modal', 'pages.listings.show', 'components.listing-card'], function ($view) {
            $user = auth()->user();
            $view->with('requestLimit', $user && ! str_starts_with(request()->path(), 'admin')
                ? \App\Support\RequestLimit::check($user)
                : null);
        });

        // ধাপ M: the request-limit verdict is memoised per member per request (the card grid
        // used to recompute it thirteen times). Any row that can change the answer clears the
        // memo through model events, so a test that creates a handover mid-request, or a member
        // who is approved a handover in another tab, never sees a stale verdict.
        $flush = fn () => \App\Support\RequestLimit::forgetVerdicts();
        \App\Models\Handover::saved($flush);
        \App\Models\Handover::deleted($flush);
        \App\Models\Request::saved($flush);
        \App\Models\Request::deleted($flush);
        \App\Models\User::saved($flush);
        \App\Models\Listing::saved($flush);
        \App\Models\Listing::deleted($flush);

        View::composer('partials.footer', function ($view) {
            $view->with('footerHubs', SafeHub::query()
                ->withCount(['listings as open_gifts_count' => fn ($q) => $q->where('claim_status', 'available')])
                ->orderByDesc('open_gifts_count')
                ->orderBy('name_en')
                ->take(5)
                ->get());
        });
    }
}
