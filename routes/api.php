<?php

use App\Http\Controllers\Api\ReadOnlyApiController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\GiftController;
use App\Http\Controllers\Api\V1\MessageController;
use App\Http\Controllers\Api\V1\WriteController;
use App\Http\Middleware\UseSanctumGuard;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Partner read-only API (v2 screen 51)
|--------------------------------------------------------------------------
|
| Every route is a GET guarded by a bearer token AND the scope that token was
| issued with, so a token for "hubs:read" cannot read gifts. Nothing here can
| write: the platform has no write-scoped ability to hand out.
|
*/

Route::middleware('api.token:stats:read')->get('/stats', [ReadOnlyApiController::class, 'stats']);
Route::middleware('api.token:gifts:read')->get('/gifts', [ReadOnlyApiController::class, 'gifts']);
Route::middleware('api.token:hubs:read')->get('/hubs', [ReadOnlyApiController::class, 'hubs']);
Route::middleware('api.token:requests:read')->get('/requests', [ReadOnlyApiController::class, 'requests']);

/*
|--------------------------------------------------------------------------
| Hiba app API, v1 (ধাপ N)
|--------------------------------------------------------------------------
|
| This is the contract the Flutter app speaks. It lives beside the partner API
| above and shares nothing with it — the partner routes keep their own tokens and
| their own read-only scopes, unchanged, so an existing integration cannot break
| because the app was added.
|
| Shape:  {"data": …}  |  {"error": {"code", "message", "fields"?}}
| Auth:   Authorization: Bearer <token>  (Sanctum, per device, 30 days)
|
| Throttles are deliberately different for reading, writing and logging in: a
| member scrolling the feed may poll, but a password guess may not.
|
*/
Route::prefix('v1')->middleware(UseSanctumGuard::class)->group(function () {
    // -- open ---------------------------------------------------------------
    Route::middleware('throttle:api-login')->group(function () {
        Route::post('/auth/login', [AuthController::class, 'login']);
    });

    // -- public reading -----------------------------------------------------
    Route::middleware('throttle:api-read')->group(function () {
        Route::get('/gifts', [GiftController::class, 'index']);
        Route::get('/gifts/{key}', [GiftController::class, 'show']);
        Route::get('/categories', [GiftController::class, 'categories']);
        Route::get('/hubs', [GiftController::class, 'hubs']);
    });

    // -- the member's own data ---------------------------------------------
    Route::middleware(['auth:sanctum', 'throttle:api-read'])->group(function () {
        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/auth/logout', [AuthController::class, 'logout']);

        Route::get('/gifts-mine', [WriteController::class, 'myGifts']);
        Route::get('/requests', [WriteController::class, 'myRequests']);
        Route::get('/handovers', [WriteController::class, 'myHandovers']);

        Route::get('/conversations', [MessageController::class, 'index']);
        Route::get('/conversations/{id}', [MessageController::class, 'show']);
    });

    // -- writing (needs member:write) --------------------------------------
    Route::middleware(['auth:sanctum', 'throttle:api-write'])->group(function () {
        Route::post('/gifts', [WriteController::class, 'storeGift']);
        Route::patch('/gifts/{id}', [WriteController::class, 'updateGift'])->whereNumber('id');
        Route::post('/gifts/{id}/requests', [WriteController::class, 'requestGift'])->whereNumber('id');
    });
});
