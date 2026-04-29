<?php

namespace App\Modules\Tenant\Providers;

use App\Modules\Tenant\Repositories\Eloquent\EloquentTenantRepository;
use App\Modules\Tenant\Repositories\Interfaces\TenantRepositoryInterface;
use App\Modules\Tenant\Services\TenantService;
use Illuminate\Support\ServiceProvider;

class TenantServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(TenantRepositoryInterface::class, EloquentTenantRepository::class);
        
        $this->app->singleton(TenantService::class, function ($app) {
            return new TenantService($app->make(TenantRepositoryInterface::class));
        });
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}
