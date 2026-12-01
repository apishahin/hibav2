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
// Public mediator registry lookup — the QR printed on a mediator pass resolves
// here and must work without a session (civic_honors_active_mediator_card_modal).
Route::get('/verify/mediator/{license}', [\App\Http\Controllers\MediatorVerificationController::class, 'show'])
    ->name('mediators.verify');

Route::get('/listings', [ListingController::class, 'index'])->name('listings.index');

// Search & Advanced Filter catalog — search_and_advanced_filter_catalog_hiba
Route::get('/catalog', [\App\Http\Controllers\CatalogController::class, 'index'])->name('catalog.index');

// recipient_gift_claim_from_whatsapp_link — a forwarded link opens without an
// account wall; claiming itself still asks for a (phone-free) account.
Route::get('/g/{listing:slug}', [\App\Http\Controllers\ClaimController::class, 'show'])->name('claims.show');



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

    // One-tap claim from the WhatsApp link (recipient_gift_claim_from_whatsapp_link)
    Route::post('/g/{listing:slug}/claim', [\App\Http\Controllers\ClaimController::class, 'store'])->name('claims.store');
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
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [\App\Http\Controllers\Admin\DashboardController::class, 'dashboard'])->name('dashboard');
    Route::get('/search', [\App\Http\Controllers\Admin\DashboardController::class, 'search'])->name('search');
    Route::get('/analytics', [\App\Http\Controllers\Admin\DashboardController::class, 'analytics'])->name('analytics');
    Route::get('/audits', [\App\Http\Controllers\Admin\DashboardController::class, 'audits'])->name('audits');

    // Moderation & safety
    Route::get('/listings-queue', [\App\Http\Controllers\Admin\ModerationController::class, 'listings'])->name('listings');
    Route::post('/listings/{listing}/approve', [\App\Http\Controllers\Admin\ModerationController::class, 'approveListing'])->name('listings.approve');
    Route::post('/listings/{listing}/unlist', [\App\Http\Controllers\Admin\ModerationController::class, 'unlistListing'])->name('listings.unlist');

    Route::get('/abuse-reports', [\App\Http\Controllers\Admin\ModerationController::class, 'abuse'])->name('abuse');
    Route::post('/abuse-reports/{report}', [\App\Http\Controllers\Admin\ModerationController::class, 'resolveAbuse'])->name('abuse.resolve');

    Route::get('/verifications', [\App\Http\Controllers\Admin\ModerationController::class, 'verifications'])->name('verifications');
    Route::post('/verifications/{user}/approve', [\App\Http\Controllers\Admin\ModerationController::class, 'verifyUser'])->name('verifications.approve');
    Route::post('/verifications/{user}/revoke', [\App\Http\Controllers\Admin\ModerationController::class, 'unverifyUser'])->name('verifications.revoke');

    // Community & growth
    Route::get('/campaigns', [\App\Http\Controllers\Admin\ContentController::class, 'campaigns'])->name('campaigns');
    Route::post('/campaigns/{campaign}/toggle', [\App\Http\Controllers\Admin\ContentController::class, 'toggleCampaign'])->name('campaigns.toggle');
    Route::post('/campaigns/{campaign}/feature', [\App\Http\Controllers\Admin\ContentController::class, 'featureCampaign'])->name('campaigns.feature');

    Route::get('/stories-wall', [\App\Http\Controllers\Admin\ContentController::class, 'stories'])->name('stories');
    Route::post('/stories-wall/{note}/toggle', [\App\Http\Controllers\Admin\ContentController::class, 'toggleStory'])->name('stories.toggle');

    Route::get('/users', [\App\Http\Controllers\Admin\UserAdminController::class, 'index'])->name('users');
    Route::post('/users/{user}/role', [\App\Http\Controllers\Admin\UserAdminController::class, 'updateRole'])->name('users.role');
    Route::post('/users/{user}/suspend', [\App\Http\Controllers\Admin\UserAdminController::class, 'toggleActive'])->name('users.suspend');

    // Integrations
    Route::get('/sms-gateways', [\App\Http\Controllers\Admin\SettingsController::class, 'sms'])->name('sms');
    Route::post('/sms-gateways', [\App\Http\Controllers\Admin\SettingsController::class, 'saveSms'])->name('sms.save');
    Route::get('/courier-apis', [\App\Http\Controllers\Admin\SettingsController::class, 'courier'])->name('courier');
    Route::post('/courier-apis', [\App\Http\Controllers\Admin\SettingsController::class, 'saveCourier'])->name('courier.save');

    // System settings
    Route::get('/branding-and-appearance', [\App\Http\Controllers\Admin\BrandingController::class, 'edit'])->name('branding');
    Route::post('/branding-and-appearance', [\App\Http\Controllers\Admin\BrandingController::class, 'update'])->name('branding.save');
    Route::post('/branding-and-appearance/reset', [\App\Http\Controllers\Admin\BrandingController::class, 'reset'])->name('branding.reset');
    Route::post('/branding-and-appearance/preset/{preset}', [\App\Http\Controllers\Admin\BrandingController::class, 'loadPreset'])->name('branding.preset');

    Route::get('/languages', [\App\Http\Controllers\Admin\SettingsController::class, 'languages'])->name('languages');
    Route::post('/languages', [\App\Http\Controllers\Admin\SettingsController::class, 'saveLanguages'])->name('languages.save');
    Route::get('/general-settings', [\App\Http\Controllers\Admin\SettingsController::class, 'general'])->name('settings');
    Route::post('/general-settings', [\App\Http\Controllers\Admin\SettingsController::class, 'saveGeneral'])->name('settings.save');
});

/*
|--------------------------------------------------------------------------
| Member coordination: messages, notifications, handovers
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/messages', [\App\Http\Controllers\MessageController::class, 'index'])->name('messages.index');
    Route::get('/messages/{conversation}', [\App\Http\Controllers\MessageController::class, 'show'])->name('messages.show');
    Route::post('/messages/{conversation}', [\App\Http\Controllers\MessageController::class, 'store'])->name('messages.store');

    // Member profile - the "Account" tab of the mobile bottom nav.
    Route::get('/profile', [\App\Http\Controllers\ProfileController::class, 'show'])->name('profile.show');

    Route::get('/notifications', [\App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/clear', [\App\Http\Controllers\NotificationController::class, 'clear'])->name('notifications.clear');
    Route::post('/notifications/{notification}/read', [\App\Http\Controllers\NotificationController::class, 'markRead'])->name('notifications.read');

    Route::get('/handovers/{handover}/pin', [\App\Http\Controllers\HandoverController::class, 'pin'])->name('handovers.pin');
    Route::post('/handovers/{handover}/verify', [\App\Http\Controllers\HandoverController::class, 'verify'])->name('handovers.verify');
    Route::get('/handovers/{handover}/complete', [\App\Http\Controllers\HandoverController::class, 'success'])->name('handovers.success');

    // Civic Honors & Mediator Kit — civic_certificate_handover_mediator_card_modal
    Route::get('/civic-honors', [\App\Http\Controllers\CivicHonorsController::class, 'show'])->name('honors.show');
    Route::post('/civic-honors/claim', [\App\Http\Controllers\CivicHonorsController::class, 'claim'])->name('honors.claim');
    Route::get('/civic-honors/certificate', [\App\Http\Controllers\CivicHonorsController::class, 'certificate'])->name('honors.certificate');
    // gold_community_pillar_milestone_civic_recognition
    Route::get('/civic-honors/milestone', [\App\Http\Controllers\CivicHonorsController::class, 'milestone'])->name('honors.milestone');
    // mediator_pass_card_reverse_civic_charter
    Route::get('/civic-honors/card-reverse', [\App\Http\Controllers\CivicHonorsController::class, 'cardReverse'])->name('honors.card.reverse');


    // Stage Inspector drawers — stage_detail_modal_screen_previews_handover_journey,
    // stage_2_detail_modal_whatsapp_discovery_claim_hiba,
    // stage_3_detail_modal_safe_handover_hub_map_hiba
    Route::get('/handovers/{handover}/stage/{stage}', [\App\Http\Controllers\StageController::class, 'show'])->name('handovers.stage');
    Route::post('/handovers/{handover}/stage/{stage}/advance', [\App\Http\Controllers\StageController::class, 'advance'])->name('handovers.stage.advance');

    // Live coordination & handover confirmation — live_coordination_handover_confirmation_hiba
    Route::get('/handovers/{handover}/exchange', [\App\Http\Controllers\ExchangeController::class, 'show'])->name('handovers.exchange');
    Route::post('/handovers/{handover}/exchange', [\App\Http\Controllers\ExchangeController::class, 'postMessage'])->name('handovers.exchange.post');
    Route::post('/handovers/{handover}/exchange/quick', [\App\Http\Controllers\ExchangeController::class, 'quickReply'])->name('handovers.exchange.quick');

    // Handover journey map — handover_journey_map_complete_mutual_aid_flow
    Route::get('/handovers/{handover}/journey', [\App\Http\Controllers\JourneyController::class, 'show'])->name('handovers.journey');
    Route::get('/handovers/{handover}/protocol', [\App\Http\Controllers\JourneyController::class, 'protocol'])->name('handovers.protocol');

    // Safe hub map — mediator_safe_handover_hub_map_dhanmondi
    Route::get('/hubs/map', [\App\Http\Controllers\HubMapController::class, 'index'])->name('hubs.map');

    // Donor QR pass scan — screen from scan_donor_qr_code_rabindra_sarobar_table_4
    Route::get('/handovers/{handover}/scan', [\App\Http\Controllers\HandoverController::class, 'scan'])->name('handovers.scan');

    Route::get('/listings/{listing}/schedule', [\App\Http\Controllers\HandoverController::class, 'schedule'])->name('handovers.schedule');
    Route::post('/listings/{listing}/schedule', [\App\Http\Controllers\HandoverController::class, 'store'])->name('handovers.store');
});
