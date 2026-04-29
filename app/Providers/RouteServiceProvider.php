<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * The path to the "home" route for your application.
     *
     * Typically, users are redirected here after authentication.
     *
     * @var string
     */
    public const HOME = '/home';

    /**
     * Define your route model bindings, pattern filters, and other route configuration.
     *
     * @return void
     */
    public function boot()
    {
        $this->configureRateLimiting();

        $this->routes(function () {
            // Load base web routes
            Route::middleware('web')
                ->group(base_path('routes/web.php'));

            // Load Module API routes
            $modulePath = app_path('Modules');
            if (is_dir($modulePath)) {
                $modules = array_diff(scandir($modulePath), ['.', '..']);
                foreach ($modules as $module) {
                    $routePath = $modulePath . '/' . $module . '/Routes/api.php';
                    if (file_exists($routePath)) {
                        Route::middleware('api')
                            ->prefix('api')
                            ->group($routePath);
                    }
                }
            }
        });
    }

    /**
     * Configure the rate limiters for the application.
     *
     * @return void
     */
    protected function configureRateLimiting()
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });
    }
}
