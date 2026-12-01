<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ImpactController;
use App\Http\Controllers\ListingController;
use App\Http\Controllers\RequestController;
use App\Http\Controllers\SafetyController;
use App\Http\Controllers\StoriesController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public discovery
|--------------------------------------------------------------------------
*/
Route::get('/', HomeController::class)->name('home');
Route::get('/listings', [ListingController::class, 'index'])->name('listings.index');

/*
|--------------------------------------------------------------------------
| Authentication (guests)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
    Route::get('/register', [RegisterController::class, 'show'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->name('register.store');
});

Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| Authenticated member actions
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::post('/give-an-item', [ListingController::class, 'store'])->name('listings.store');

    Route::post('/listings/{listing}/request', [RequestController::class, 'store'])->name('listings.request');
});

/*
|--------------------------------------------------------------------------
| Listings — parameterised routes come after the static /listings route
|--------------------------------------------------------------------------
*/
Route::get('/give-an-item', [ListingController::class, 'create'])->name('listings.create');
Route::get('/listings/{listing}', [ListingController::class, 'show'])->name('listings.show');
Route::post('/listings/{listing}/thanks', [ListingController::class, 'thank'])->name('listings.thanks');

/*
|--------------------------------------------------------------------------
| Stories, campaigns, impact, safety
|--------------------------------------------------------------------------
*/
Route::get('/stories', [StoriesController::class, 'index'])->name('stories.index');
Route::get('/campaigns', [CampaignController::class, 'index'])->name('campaigns.index');
Route::get('/campaigns/{campaign}', [CampaignController::class, 'show'])->name('campaigns.show');
Route::get('/impact', [ImpactController::class, 'index'])->name('impact.index');
Route::get('/safety', [SafetyController::class, 'index'])->name('safety.index');

/*
|--------------------------------------------------------------------------
| Community stewards portal (built in the next delivery)
|--------------------------------------------------------------------------
*/
Route::get('/admin', fn () => view('pages.coming-soon', ['area' => 'Community Stewards Portal']))
    ->name('admin.dashboard');

/*
|--------------------------------------------------------------------------
| Member coordination: messages, notifications, handovers
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/messages', [\App\Http\Controllers\MessageController::class, 'index'])->name('messages.index');
    Route::get('/messages/{conversation}', [\App\Http\Controllers\MessageController::class, 'show'])->name('messages.show');
    Route::post('/messages/{conversation}', [\App\Http\Controllers\MessageController::class, 'store'])->name('messages.store');

    Route::get('/notifications', [\App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/clear', [\App\Http\Controllers\NotificationController::class, 'clear'])->name('notifications.clear');
    Route::post('/notifications/{notification}/read', [\App\Http\Controllers\NotificationController::class, 'markRead'])->name('notifications.read');

    Route::get('/handovers/{handover}/pin', [\App\Http\Controllers\HandoverController::class, 'pin'])->name('handovers.pin');
    Route::post('/handovers/{handover}/verify', [\App\Http\Controllers\HandoverController::class, 'verify'])->name('handovers.verify');
    Route::get('/handovers/{handover}/complete', [\App\Http\Controllers\HandoverController::class, 'success'])->name('handovers.success');

    Route::get('/listings/{listing}/schedule', [\App\Http\Controllers\HandoverController::class, 'schedule'])->name('handovers.schedule');
    Route::post('/listings/{listing}/schedule', [\App\Http\Controllers\HandoverController::class, 'store'])->name('handovers.store');
});
