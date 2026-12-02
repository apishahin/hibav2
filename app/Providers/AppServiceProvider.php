<?php

namespace App\Providers;

use App\Models\SafeHub;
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
        // The footer used to print five invented city totals. It now prints the hubs that
        // exist, with a live count of the gifts waiting at each one.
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
