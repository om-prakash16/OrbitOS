<?php

use App\Modules\Auth\Controllers\Api\v1\LoginController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Auth Module Routes
|--------------------------------------------------------------------------
*/

Route::prefix('v1/auth')->group(function () {
    // Global Registration (No tenant context needed yet)
    Route::post('/register', \App\Modules\Auth\Controllers\Api\v1\RegisterController::class)->name('api.v1.auth.register');

    // Tenant-specific Login
    Route::middleware('tenant')->post('/login', LoginController::class)->name('api.v1.auth.login');
});
