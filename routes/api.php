<?php

use App\Http\Controllers\Api\ReadOnlyApiController;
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
