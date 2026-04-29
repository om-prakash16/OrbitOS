<?php

use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\RegisterController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| 1. Global Landlord Routes (Main Domain / IP)
|--------------------------------------------------------------------------
| These routes match first to ensure the Main Landing page and Super Admin
| panel are always accessible on 127.0.0.1 or localhost.
*/

Route::get('/', function () {
    return view('welcome');
});

// Registration
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// Super Admin Panel
Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
Route::middleware(['auth', 'super_admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [\App\Modules\SuperAdmin\Controllers\Web\SuperAdminController::class, 'dashboard'])->name('super-admin.dashboard');
    Route::get('/tenants', [\App\Modules\SuperAdmin\Controllers\Web\SuperAdminController::class, 'tenants'])->name('super-admin.tenants');
    Route::get('/settings', [\App\Modules\SuperAdmin\Controllers\Web\SuperAdminController::class, 'settings'])->name('super-admin.settings');
});

/*
|--------------------------------------------------------------------------
| 2. Tenant-Aware Routes (Subdomains)
|--------------------------------------------------------------------------
| These routes are only evaluated if no global route matches.
| The 'tenant' middleware handles subdomain identification.
*/
Route::middleware(['tenant'])->group(function () {
    // Tenant Auth
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Protected Tenant Dashboard
    Route::middleware(['auth'])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        
        // Tenant Resources
        Route::get('/tasks', [\App\Modules\Task\Controllers\Web\TaskController::class, 'index'])
            ->middleware('permission:view-tasks')
            ->name('tasks.index');
            
        Route::post('/tasks', [\App\Modules\Task\Controllers\Web\TaskController::class, 'store'])
            ->middleware('permission:create-tasks')
            ->name('tasks.store');
        Route::get('/users', [\App\Modules\User\Controllers\Web\UserController::class, 'index'])
            ->middleware('permission:manage-users')
            ->name('users.index');
            
        Route::post('/users', [\App\Modules\User\Controllers\Web\UserController::class, 'store'])
            ->middleware('permission:manage-users')
            ->name('users.store');
    });
});
