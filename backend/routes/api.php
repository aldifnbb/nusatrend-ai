<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BusinessProfileController;
use App\Http\Controllers\Api\CampaignController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\OpportunityController;
use App\Http\Controllers\Api\TrendController;
use Illuminate\Support\Facades\Route;

// Keep the original authentication and profile routes available to existing clients.
$accountRoutes = function (string $profile, string $business) {
    Route::post('login', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::post('register', [AuthController::class, 'register'])->middleware('throttle:6,1');
    Route::middleware('auth:sanctum')->group(function () use ($profile, $business) {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::get($profile, [AuthController::class, 'me']);
        Route::put($profile, [AuthController::class, 'update']);
        Route::get($business, [BusinessProfileController::class, 'index']);
        Route::post($business, [BusinessProfileController::class, 'store']);
        Route::put($business, [BusinessProfileController::class, 'update']);
    });
};
$accountRoutes('me', 'business-profile');

Route::prefix('v1')->group(function () use ($accountRoutes) {
    $accountRoutes('profile', 'business');
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('dashboard', [DashboardController::class, 'index']);
        Route::get('history', [DashboardController::class, 'history']);
        Route::get('trends', [TrendController::class, 'index']);
        Route::get('trends/{id}', [TrendController::class, 'show'])->whereNumber('id');
        Route::match(['put', 'delete'], 'trends/{id}/follow', [TrendController::class, 'follow'])->whereNumber('id');
        Route::get('opportunities', [OpportunityController::class, 'index']);
        Route::get('opportunities/{id}', [OpportunityController::class, 'show'])->whereNumber('id');
        Route::get('campaigns', [CampaignController::class, 'index']);
        Route::middleware('throttle:8,1')->group(function () {
            Route::post('opportunities/generate', [OpportunityController::class, 'generate']);
            Route::post('campaigns/generate', [CampaignController::class, 'generate']);
        });
    });
});
