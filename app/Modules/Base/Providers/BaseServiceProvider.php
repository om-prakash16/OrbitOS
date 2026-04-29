<?php

namespace App\Modules\Base\Providers;

use Illuminate\Support\ServiceProvider;

class BaseServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register()
    {
        // Bind currentTenant to null by default to avoid ReflectionException in tests
        $this->app->instance('currentTenant', null);
    }
}
