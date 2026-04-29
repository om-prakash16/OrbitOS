<?php

use App\Modules\Task\Controllers\Api\v1\TaskController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Task Module Routes
|--------------------------------------------------------------------------
*/

Route::prefix('v1/tasks')->middleware(['tenant', 'auth:sanctum'])->group(function () {
    
    // Protected routes for Admin and Manager
    Route::middleware('role:admin,manager')->group(function () {
        Route::get('/', [TaskController::class, 'index'])->name('api.v1.tasks.index');
        Route::post('/', [TaskController::class, 'store'])->name('api.v1.tasks.store');
    });

    // Public task routes for all tenant users
    // Route::get('/my-tasks', [TaskController::class, 'myTasks']);
});
