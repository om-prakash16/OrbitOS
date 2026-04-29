<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Modules\Base\Controllers\Api\v1\HealthCheckController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->group(function () {
    Route::get('/health', HealthCheckController::class)->name('api.v1.health');
    
    // Dashboard Stats
    Route::middleware(['tenant', 'auth:sanctum'])->get('/stats', \App\Modules\Base\Controllers\Api\v1\StatsController::class . '@index')->name('api.v1.stats');
    
    // Protected routes
    Route::middleware('auth:sanctum')->group(function () {
        // Future tenant/saas routes
    });
});
