<?php

use App\Modules\User\Controllers\Api\v1\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| User Module Routes
|--------------------------------------------------------------------------
*/

Route::prefix('v1/users')->middleware(['tenant', 'auth:sanctum', 'role:admin'])->group(function () {
    Route::get('/', [UserController::class, 'index'])->name('api.v1.users.index');
    Route::post('/', [UserController::class, 'store'])->name('api.v1.users.store');
    Route::get('/{id}', [UserController::class, 'show'])->name('api.v1.users.show');
    Route::put('/{id}', [UserController::class, 'update'])->name('api.v1.users.update');
    Route::delete('/{id}', [UserController::class, 'destroy'])->name('api.v1.users.destroy');
});
