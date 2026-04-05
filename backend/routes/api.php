<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Protected routes (authenticated)
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Public portfolio routes — general rate limit (60/min) applied via 'api' group
Route::get('/health', function () {
    return response()->json(['status' => 'ok']);
});

// Contact form — stricter rate limit (5/min)
Route::middleware('throttle:contact')->group(function () {
    // Route::post('/contact', [ContactController::class, 'send']);
});
