<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ImpactController;
use App\Http\Controllers\ListingController;
use App\Http\Controllers\PwaController;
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

/*
| ধাপ P — the installable web app.
|
| Three public routes: the manifest the browser reads when it offers "Add to home screen", the
| offline screen the service worker falls back to, and (registered by the layout) the worker
| itself at /sw.js. None of them carry member data, so they are safe to keep in a cache.
*/
Route::get('/manifest.webmanifest', [PwaController::class, 'manifest'])->name('pwa.manifest');
Route::get('/offline', [PwaController::class, 'offline'])->name('pwa.offline');
Route::get('/sw.js', [PwaController::class, 'worker'])->name('pwa.worker');

// Language switch — the header's EN | বাংলা control used to be a dead <button>
// with no handler, while admin/general-settings has shipped a locale.default
// setting since the first batch. This makes the control honest: it stores the
// reader's choice and returns them to the page they were on.
Route::get('/locale/{locale}', function (string $locale) {
    abort_unless(in_array($locale, App\Support\Lang::SUPPORTED, true), 404);

    // ধাপ O: the session copy makes the switch take effect on this very redirect; the column
    // keeps it for the member's next device and next visit. Guests only get the session one,
    // and it becomes theirs the moment they sign in (see LoginController).
    session(['locale' => $locale]);

    if ($user = auth()->user()) {
        $user->forceFill(['locale' => $locale])->saveQuietly();
    }

    return back(fallback: route('home'));
})->name('locale.switch');
// ধাপ A5 — announcement popups: what happened to one, told by the page that showed it.
// Public and throttle-free of auth: a guest must be able to say "do not show me again".
Route::post('/announcements/{announcement}/seen', [\App\Http\Controllers\AnnouncementController::class, 'seen'])
    ->name('announcements.seen');
Route::post('/announcements/{announcement}/click', [\App\Http\Controllers\AnnouncementController::class, 'click'])
    ->name('announcements.click');
Route::post('/announcements/{announcement}/dismiss', [\App\Http\Controllers\AnnouncementController::class, 'dismiss'])
    ->name('announcements.dismiss');

// ধাপ A8 — a super admin's "assign a role by link" lands here. It gives the role to whoever is
// signed in when they open it, once; a guest is sent to sign in and brought straight back.
Route::get('/role/{token}', [\App\Http\Controllers\RoleClaimController::class, 'claim'])
    ->middleware('throttle:20,1')
    ->name('roles.claim');

// Public mediator registry lookup — the QR printed on a mediator pass resolves
// here and must work without a session (civic_honors_active_mediator_card_modal).
Route::get('/verify/mediator/{license}', [\App\Http\Controllers\MediatorVerificationController::class, 'show'])
    ->name('mediators.verify');

// ধাপ B — the two seams behind the location picker. Public on purpose: the sign-up form
// uses them before an account exists, and neither returns anything the listing cards
// do not already print.
Route::get('/locations/detect', [\App\Http\Controllers\LocationController::class, 'detect'])->name('locations.detect');
Route::get('/locations/suggest', [\App\Http\Controllers\LocationController::class, 'suggest'])->name('locations.suggest');
Route::get('/locations/children', [\App\Http\Controllers\LocationController::class, 'children'])->name('locations.children');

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

// v2 screen 47: privileged accounts meet this before any steward page.
Route::middleware('auth')->group(function () {
    Route::get('/two-factor', [\App\Http\Controllers\Auth\TwoFactorController::class, 'challenge'])->name('2fa.challenge');
    Route::post('/two-factor', [\App\Http\Controllers\Auth\TwoFactorController::class, 'verify'])->name('2fa.verify');
});

/*
|--------------------------------------------------------------------------
| Authenticated member actions
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::post('/give-an-item', [ListingController::class, 'store'])->name('listings.store');

    // ধাপ A6: a draft is saved and thrown away without publishing anything.
    Route::post('/give-an-item/draft', [ListingController::class, 'saveDraft'])->name('listings.draft.save');
    Route::post('/give-an-item/draft/discard', [ListingController::class, 'discardDraft'])->name('listings.draft.discard');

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
// ধাপ I: a gift opens by id *or* by its slug. The id is what the route model binding uses;
// the slug is what older links (and anything shared by hand) carry — /listings/hb-842-914 used
// to 404 even though the gift existed. The regex keeps ids numeric-only, so no ambiguity.
Route::get('/listings/{listing}', [ListingController::class, 'show'])
    ->where('listing', '[0-9]+')->name('listings.show');
Route::get('/listings/{slug}', [ListingController::class, 'showBySlug'])
    ->where('slug', '[A-Za-z0-9\-]+')->name('listings.show.slug');

// ধাপ G: a giver's public page — what they have given so far. Deliberately outside the auth
// group: a neighbour's giving history is public, like a noticeboard, with no login and no
// private detail. (It sat inside the group at first and silently asked for a login.)
Route::get('/neighbours/{user}', [\App\Http\Controllers\ProfileController::class, 'publicProfile'])->name('neighbours.show');
Route::get('/listings/{listing}/edit', [ListingController::class, 'edit'])->middleware('auth')->name('listings.edit');
Route::post('/listings/{listing}/edit', [ListingController::class, 'update'])->middleware('auth')->name('listings.update');
Route::post('/listings/{listing}/toggle', [ListingController::class, 'toggle'])->middleware('auth')->name('listings.toggle');
Route::post('/listings/{listing}/mark-given', [ListingController::class, 'markGiven'])->middleware('auth')->name('listings.mark-given');
Route::post('/listings/{listing}/thanks', [ListingController::class, 'thank'])->name('listings.thanks');

/*
|--------------------------------------------------------------------------
| Account recovery — forgot_reset_password_request_hiba,
| reset_password_verify_otp_set_password_hiba
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/forgot-password', [\App\Http\Controllers\Auth\PasswordResetController::class, 'request'])->name('password.request');
    Route::post('/forgot-password/otp', [\App\Http\Controllers\Auth\PasswordResetController::class, 'sendOtp'])->name('password.otp');
    Route::post('/forgot-password/link', [\App\Http\Controllers\Auth\PasswordResetController::class, 'sendLink'])->name('password.email');
    Route::get('/reset-password/{token}', [\App\Http\Controllers\Auth\PasswordResetController::class, 'showReset'])->name('password.reset');
    Route::post('/reset-password', [\App\Http\Controllers\Auth\PasswordResetController::class, 'reset'])->name('password.update');
});

/*
|--------------------------------------------------------------------------
| Stories, campaigns, impact, safety
|--------------------------------------------------------------------------
*/
Route::get('/stories', [StoriesController::class, 'index'])->name('stories.index');
Route::get('/campaigns', [CampaignController::class, 'index'])->name('campaigns.index');
// ধাপ A2 — same split as listings, for the same reason: the admin's "open the public page"
// link hands over a slug, and a slug does not resolve through route-model binding. An id still
// works for anything that already has one; the regex keeps the two cases from colliding.
Route::get('/campaigns/{campaign}', [CampaignController::class, 'show'])
    ->where('campaign', '[0-9]+')->name('campaigns.show');
Route::get('/campaigns/{slug}', [CampaignController::class, 'showBySlug'])
    ->where('slug', '[A-Za-z0-9\-]+')->name('campaigns.show.slug');
Route::get('/impact', [ImpactController::class, 'index'])->name('impact.index');
Route::get('/impact/ledger.csv', [ImpactController::class, 'ledger'])->name('impact.ledger');
Route::get('/safety', [SafetyController::class, 'index'])->name('safety.index');

// Civic Safety & Dignity Hub — safety_centre_safety_hiba
Route::get('/safety/centre', [SafetyController::class, 'centre'])->name('safety.centre');
Route::get('/safety/handover', [SafetyController::class, 'handover'])->name('safety.handover');

// Confidential incident reporting — member_safety_incident_report_flow_hiba.
// Left open to guests too: a neighbour who is not signed in must still be able
// to flag a violation without first handing over their identity.
Route::get('/safety/report', [\App\Http\Controllers\SafetyReportController::class, 'create'])->name('safety.report');
Route::post('/safety/report', [\App\Http\Controllers\SafetyReportController::class, 'store'])->name('safety.report.store');
Route::get('/safety/report/{report}/received', [\App\Http\Controllers\SafetyReportController::class, 'received'])->name('safety.report.received');

// Dignity orientation — onboarding_dignity_orientation_flow_welcome_hiba
Route::get('/welcome', [\App\Http\Controllers\OrientationController::class, 'index'])->name('onboarding.index');

// Community wishlist / dignified demand — community_wishlist_requests_hiba
Route::get('/community-wishlist', [\App\Http\Controllers\WishlistController::class, 'index'])->name('wishlist.index');

/*
|--------------------------------------------------------------------------
| Community stewards portal (built in the next delivery)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [\App\Http\Controllers\Admin\DashboardController::class, 'dashboard'])->name('dashboard');
    Route::get('/search', [\App\Http\Controllers\Admin\DashboardController::class, 'search'])->name('search');
    Route::get('/analytics', [\App\Http\Controllers\Admin\DashboardController::class, 'analytics'])->name('analytics');
    // v2 screen 34: the range the analytics window is showing, as CSV.
    Route::get('/analytics/export', [\App\Http\Controllers\Admin\DashboardController::class, 'exportAnalytics'])->name('analytics.export');

    // v2 screen 35: one queue for listings + abuse reports.
    Route::get('/moderation', [\App\Http\Controllers\Admin\ModerationController::class, 'catalog'])->name('moderation');
    Route::post('/moderation/bulk', [\App\Http\Controllers\Admin\ModerationController::class, 'bulk'])->name('moderation.bulk');
    Route::get('/audits', [\App\Http\Controllers\Admin\DashboardController::class, 'audits'])->name('audits');
    Route::get('/audits/export', [\App\Http\Controllers\Admin\DashboardController::class, 'exportAudits'])->name('audits.export');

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
    Route::post('/campaigns', [\App\Http\Controllers\Admin\ContentController::class, 'storeCampaign'])->name('campaigns.store');
    Route::put('/campaigns/{campaign}', [\App\Http\Controllers\Admin\ContentController::class, 'updateCampaign'])->name('campaigns.update');
    Route::delete('/campaigns/{campaign}', [\App\Http\Controllers\Admin\ContentController::class, 'destroyCampaign'])->name('campaigns.destroy');
    Route::post('/campaigns/{campaign}/toggle', [\App\Http\Controllers\Admin\ContentController::class, 'toggleCampaign'])->name('campaigns.toggle');
    Route::post('/campaigns/{campaign}/feature', [\App\Http\Controllers\Admin\ContentController::class, 'featureCampaign'])->name('campaigns.feature');

    Route::get('/stories-wall', [\App\Http\Controllers\Admin\ContentController::class, 'stories'])->name('stories');
    Route::post('/stories-wall/{note}/toggle', [\App\Http\Controllers\Admin\ContentController::class, 'toggleStory'])->name('stories.toggle');

    Route::get('/users', [\App\Http\Controllers\Admin\UserAdminController::class, 'index'])->name('users');
    // Step B0: the member list is a spreadsheet — CSV for the whole filtered list, and a
    // plain-text mobile sheet for a bulk SMS run.
    Route::get('/users/export.csv', [\App\Http\Controllers\Admin\UserAdminController::class, 'export'])->name('users.export');
    Route::get('/users/mobiles', [\App\Http\Controllers\Admin\UserAdminController::class, 'mobiles'])->name('users.mobiles');
    Route::post('/users/{user}/role', [\App\Http\Controllers\Admin\UserAdminController::class, 'updateRole'])->name('users.role');
    Route::post('/users/{user}/suspend', [\App\Http\Controllers\Admin\UserAdminController::class, 'toggleActive'])->name('users.suspend');
    // v2 screen 38: suspend / reinstate from the member drawer, reason mandatory.
    Route::post('/users/{user}/trust', [\App\Http\Controllers\Admin\UserAdminController::class, 'updateTrust'])->name('users.trust');

    // Integrations
    Route::get('/sms-gateways', [\App\Http\Controllers\Admin\SettingsController::class, 'sms'])->name('sms');
    Route::post('/sms-gateways', [\App\Http\Controllers\Admin\SettingsController::class, 'saveSms'])->name('sms.save');
    // v2 screen 51: partner API tokens (read-only scopes).
    // v2 screens 48–50: mail/SMTP, storage & media, system health.
    Route::get('/settings/mail', [\App\Http\Controllers\Admin\SystemSettingsController::class, 'mail'])->name('mail');
    Route::post('/settings/mail', [\App\Http\Controllers\Admin\SystemSettingsController::class, 'saveMail'])->name('mail.save');
    Route::post('/settings/mail/test', [\App\Http\Controllers\Admin\SystemSettingsController::class, 'testMail'])->name('mail.test');
    Route::get('/settings/storage', [\App\Http\Controllers\Admin\SystemSettingsController::class, 'storage'])->name('storage');
    Route::post('/settings/storage', [\App\Http\Controllers\Admin\SystemSettingsController::class, 'saveStorage'])->name('storage.save');
    Route::post('/settings/storage/sweep', [\App\Http\Controllers\Admin\SystemSettingsController::class, 'sweepMedia'])->name('storage.sweep');
    Route::post('/settings/storage/r2-test', [\App\Http\Controllers\Admin\SystemSettingsController::class, 'testR2'])->name('storage.r2-test');
    Route::get('/settings/system', [\App\Http\Controllers\Admin\SystemSettingsController::class, 'system'])->name('system');
    Route::post('/settings/system', [\App\Http\Controllers\Admin\SystemSettingsController::class, 'saveSystem'])->name('system.save');

    Route::get('/api-access', [\App\Http\Controllers\Admin\ApiAccessController::class, 'index'])->name('api-access');
    Route::post('/api-access', [\App\Http\Controllers\Admin\ApiAccessController::class, 'store'])->name('api-access.store');
    Route::post('/api-access/{token}/revoke', [\App\Http\Controllers\Admin\ApiAccessController::class, 'revoke'])->name('api-access.revoke');

    Route::get('/courier-apis', [\App\Http\Controllers\Admin\SettingsController::class, 'courier'])->name('courier');
    Route::post('/courier-apis', [\App\Http\Controllers\Admin\SettingsController::class, 'saveCourier'])->name('courier.save');

    // System settings
    // ধাপ A6: what the give-an-item form asks, and whether it keeps drafts.
    Route::get('/donation-form', [\App\Http\Controllers\Admin\DonationFormController::class, 'edit'])->name('donation');
    Route::post('/donation-form', [\App\Http\Controllers\Admin\DonationFormController::class, 'save'])->name('donation.save');
    Route::post('/donation-form/reset', [\App\Http\Controllers\Admin\DonationFormController::class, 'reset'])->name('donation.reset');

    // ধাপ A5 — announcements and popups: everything decided here, nothing in code.
    Route::get('/announcements', [\App\Http\Controllers\Admin\AnnouncementController::class, 'index'])->name('announcements');
    Route::post('/announcements', [\App\Http\Controllers\Admin\AnnouncementController::class, 'save'])->name('announcements.save');
    Route::post('/announcements/settings', [\App\Http\Controllers\Admin\AnnouncementController::class, 'saveSettings'])->name('announcements.settings');
    Route::post('/announcements/{announcement}/toggle', [\App\Http\Controllers\Admin\AnnouncementController::class, 'toggle'])->name('announcements.toggle');
    Route::post('/announcements/{announcement}/rearm', [\App\Http\Controllers\Admin\AnnouncementController::class, 'rearm'])->name('announcements.rearm');
    Route::delete('/announcements/{announcement}', [\App\Http\Controllers\Admin\AnnouncementController::class, 'destroy'])->name('announcements.destroy');

    // ধাপ A8 — roles a super admin invents, and what each may open. `roles` itself is not
    // delegable, so the gate below can only ever be passed by the owner of the panel.
    Route::get('/roles', [\App\Http\Controllers\Admin\RoleController::class, 'index'])->name('roles');
    Route::post('/roles', [\App\Http\Controllers\Admin\RoleController::class, 'save'])->name('roles.save');
    Route::delete('/roles/{role}', [\App\Http\Controllers\Admin\RoleController::class, 'destroy'])->name('roles.destroy');
    Route::post('/roles/{role}/assign', [\App\Http\Controllers\Admin\RoleController::class, 'assign'])->name('roles.assign');
    Route::post('/roles/{role}/link', [\App\Http\Controllers\Admin\RoleController::class, 'link'])->name('roles.link');
    Route::post('/users/{user}/revoke-role', [\App\Http\Controllers\Admin\RoleController::class, 'revoke'])->name('roles.revoke');
    Route::get('/no-access', [\App\Http\Controllers\Admin\RoleController::class, 'denied'])->name('roles.denied');
    // ধাপ A4: the home page — hero, counters and section order, all read back by the public page.
    Route::get('/homepage', [\App\Http\Controllers\Admin\HomePageController::class, 'edit'])->name('homepage');
    Route::post('/homepage/hero', [\App\Http\Controllers\Admin\HomePageController::class, 'saveHero'])->name('homepage.hero');
    Route::post('/homepage/counters', [\App\Http\Controllers\Admin\HomePageController::class, 'saveCounters'])->name('homepage.counters');
    Route::post('/homepage/sections', [\App\Http\Controllers\Admin\HomePageController::class, 'saveSections'])->name('homepage.sections');
    Route::get('/branding-and-appearance', [\App\Http\Controllers\Admin\BrandingController::class, 'edit'])->name('branding');
    Route::post('/branding-and-appearance', [\App\Http\Controllers\Admin\BrandingController::class, 'update'])->name('branding.save');
    Route::post('/branding-and-appearance/reset', [\App\Http\Controllers\Admin\BrandingController::class, 'reset'])->name('branding.reset');
    // ধাপ P: the installable app's icon, name and colours live on the same screen.
    Route::post('/branding-and-appearance/icon', [\App\Http\Controllers\Admin\BrandingController::class, 'saveIcon'])->name('branding.icon');
    Route::post('/branding-and-appearance/pwa', [\App\Http\Controllers\Admin\BrandingController::class, 'savePwa'])->name('branding.pwa');
    Route::post('/branding-and-appearance/preset/{preset}', [\App\Http\Controllers\Admin\BrandingController::class, 'loadPreset'])->name('branding.preset');

    // ধাপ B: the location tree — division → district → upazila → union/pourashava → ward.
    // Safe hubs: a steward creates them against an area of the tree, and that link is
    // what lets the publish form pre-select the nearest one.
    Route::get('/hubs', [\App\Http\Controllers\Admin\HubController::class, 'index'])->name('hubs');
    Route::post('/hubs', [\App\Http\Controllers\Admin\HubController::class, 'store'])->name('hubs.store');
    Route::put('/hubs/{hub}', [\App\Http\Controllers\Admin\HubController::class, 'update'])->name('hubs.update');
    Route::post('/hubs/{hub}/toggle', [\App\Http\Controllers\Admin\HubController::class, 'toggle'])->name('hubs.toggle');
    Route::post('/hubs/{hub}/address', [\App\Http\Controllers\Admin\HubController::class, 'note'])->name('hubs.address');

    Route::get('/locations', [\App\Http\Controllers\Admin\LocationController::class, 'index'])->name('locations');
    Route::post('/locations', [\App\Http\Controllers\Admin\LocationController::class, 'store'])->name('locations.store');
    Route::put('/locations/{location}', [\App\Http\Controllers\Admin\LocationController::class, 'update'])->name('locations.update');
    Route::post('/locations/{location}/toggle', [\App\Http\Controllers\Admin\LocationController::class, 'toggle'])->name('locations.toggle');
    Route::post('/locations/{location}/move', [\App\Http\Controllers\Admin\LocationController::class, 'move'])->name('locations.move');
    Route::post('/locations/assign-area', [\App\Http\Controllers\Admin\LocationController::class, 'assignArea'])->name('locations.assign-area');
    Route::get('/locations/export.csv', [\App\Http\Controllers\Admin\LocationController::class, 'export'])->name('locations.export');

    Route::get('/languages', [\App\Http\Controllers\Admin\SettingsController::class, 'languages'])->name('languages');
    Route::post('/languages', [\App\Http\Controllers\Admin\SettingsController::class, 'saveLanguages'])->name('languages.save');
    // ধাপ O — reword any interface string, or put it back, without a deploy.
    Route::post('/languages/strings', [\App\Http\Controllers\Admin\SettingsController::class, 'saveStrings'])->name('languages.strings.save');
    Route::post('/languages/strings/reset', [\App\Http\Controllers\Admin\SettingsController::class, 'resetStrings'])->name('languages.strings.reset');
    Route::get('/general-settings', [\App\Http\Controllers\Admin\SettingsController::class, 'general'])->name('settings');
    Route::post('/general-settings', [\App\Http\Controllers\Admin\SettingsController::class, 'saveGeneral'])->name('settings.save');

    // v2 screen 47: login & authentication policy (OTP, 2FA, lockout, passwords).
    Route::get('/settings/login', [\App\Http\Controllers\Admin\SecuritySettingsController::class, 'edit'])->name('security');
    Route::post('/settings/login', [\App\Http\Controllers\Admin\SecuritySettingsController::class, 'update'])->name('security.save');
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
    Route::delete('/messages/{conversation}/{message}', [\App\Http\Controllers\MessageController::class, 'destroy'])->name('messages.destroy');

    // Member profile - the "Account" tab of the mobile bottom nav.
    Route::get('/profile', [\App\Http\Controllers\ProfileController::class, 'show'])->name('profile.show');

    // Civic persona & privacy — user_profile_account_settings_responsive_hiba
    Route::get('/profile/account', [\App\Http\Controllers\ProfileController::class, 'account'])->name('profile.account');
    Route::post('/profile/account', [\App\Http\Controllers\ProfileController::class, 'updateAccount'])->name('profile.account.save');
    Route::post('/profile/account/password', [\App\Http\Controllers\ProfileController::class, 'updatePassword'])->name('profile.account.password');

    // Handover desk: my requests, claims and handovers —
    // manage_requests_claims_handovers_hiba
    Route::get('/requests', [\App\Http\Controllers\RequestController::class, 'index'])->name('requests.index');
    Route::post('/requests/{giftRequest}/withdraw', [\App\Http\Controllers\RequestController::class, 'withdraw'])->name('requests.withdraw');
    Route::post('/requests/{giftRequest}/approve', [\App\Http\Controllers\RequestController::class, 'approve'])->name('requests.approve');
    // ধাপ C: approving a request opens the plan screen — method, date, place.
    Route::get('/requests/{giftRequest}/plan', [\App\Http\Controllers\RequestController::class, 'plan'])->name('requests.plan');
    Route::post('/requests/{giftRequest}/plan', [\App\Http\Controllers\RequestController::class, 'planStore'])->name('requests.plan.store');
    Route::post('/requests/{giftRequest}/decline', [\App\Http\Controllers\RequestController::class, 'decline'])->name('requests.decline');

    // Saved gifts — saved_gifts_bookmarks_saved_hiba
    Route::get('/saved', [\App\Http\Controllers\SavedGiftController::class, 'index'])->name('saved.index');
    Route::post('/saved/{listing}', [\App\Http\Controllers\SavedGiftController::class, 'store'])->name('saved.store');
    Route::delete('/saved/{listing}', [\App\Http\Controllers\SavedGiftController::class, 'destroy'])->name('saved.destroy');
    Route::post('/saved-alerts', [\App\Http\Controllers\SavedGiftController::class, 'toggleAlerts'])->name('saved.alerts');

    // Orientation ward step (signed-in members only)
    Route::post('/welcome/ward', [\App\Http\Controllers\OrientationController::class, 'saveWard'])->name('onboarding.ward');

    Route::get('/notifications', [\App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/clear', [\App\Http\Controllers\NotificationController::class, 'clear'])->name('notifications.clear');
    // GET as well as POST: a notification row can be a plain link, and a link
    // that answers 405 is a dead end for anyone on a phone.
    Route::match(['get', 'post'], '/notifications/{notification}/read', [\App\Http\Controllers\NotificationController::class, 'markRead'])->name('notifications.read');

    // ধাপ A3: the donor offers several ways, the recipient picks one — before the pass exists.
    // GET is a real screen (not a modal) because the choice sets the meeting place.
    Route::get('/handovers/{handover}/method', [\App\Http\Controllers\HandoverMethodController::class, 'choose'])->name('handovers.method');
    Route::post('/handovers/{handover}/method', [\App\Http\Controllers\HandoverMethodController::class, 'store'])->name('handovers.method.store');
    Route::get('/handovers/{handover}/pin', [\App\Http\Controllers\HandoverController::class, 'pin'])->name('handovers.pin');
    // ধাপ C: either side can move a planned handover, inside the steward's window.
    Route::get('/handovers/{handover}/reschedule', [\App\Http\Controllers\HandoverController::class, 'reschedule'])->name('handovers.reschedule');
    Route::post('/handovers/{handover}/reschedule', [\App\Http\Controllers\HandoverController::class, 'rescheduleStore'])->name('handovers.reschedule.store');
    Route::post('/handovers/{handover}/verify', [\App\Http\Controllers\HandoverController::class, 'verify'])->name('handovers.verify');
    Route::get('/handovers/{handover}/complete', [\App\Http\Controllers\HandoverController::class, 'success'])->name('handovers.success');
    Route::post('/handovers/{handover}/gratitude', [\App\Http\Controllers\GratitudeController::class, 'store'])->name('handovers.gratitude');

    // মিডিয়েটর ডেস্ক — mediator_desk_handover_control_hiba
    Route::get('/mediator-desk', [\App\Http\Controllers\MediatorDeskController::class, 'index'])->name('mediator.desk');
    Route::post('/mediator-desk/verify', [\App\Http\Controllers\MediatorDeskController::class, 'verify'])->name('mediator.desk.verify');
    // v2 screen 32: case files a mediator can open and close.
    Route::post('/mediator-desk/cases', [\App\Http\Controllers\MediatorDeskController::class, 'openCase'])->name('mediator.desk.case.open');
    Route::post('/mediator-desk/cases/{case}', [\App\Http\Controllers\MediatorDeskController::class, 'updateCase'])->name('mediator.desk.case.update');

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
    // Old links to /safe-hubs keep working: one directory, one page.
    Route::get('/safe-hubs', fn () => redirect()->route('hubs.map', [], 301))->name('hubs.legacy');

    // Donor QR pass scan — screen from scan_donor_qr_code_rabindra_sarobar_table_4
    Route::get('/handovers/{handover}/scan', [\App\Http\Controllers\HandoverController::class, 'scan'])->name('handovers.scan');

    // ধাপ C: the giver owns the public window of their own gift.
    Route::post('/listings/{listing}/extend', [\App\Http\Controllers\ListingController::class, 'extend'])->name('listings.extend');
    Route::post('/listings/{listing}/hide', [\App\Http\Controllers\ListingController::class, 'hide'])->name('listings.hide');
    Route::post('/listings/{listing}/relist', [\App\Http\Controllers\ListingController::class, 'relist'])->name('listings.relist');

    Route::get('/listings/{listing}/schedule', [\App\Http\Controllers\HandoverController::class, 'schedule'])->name('handovers.schedule');
    Route::post('/listings/{listing}/schedule', [\App\Http\Controllers\HandoverController::class, 'store'])->name('handovers.store');
});


