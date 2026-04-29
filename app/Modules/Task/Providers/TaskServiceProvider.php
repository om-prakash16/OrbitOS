<?php

namespace App\Modules\Task\Providers;

use App\Modules\Task\Repositories\Eloquent\EloquentTaskRepository;
use App\Modules\Task\Repositories\Interfaces\TaskRepositoryInterface;
use App\Modules\Task\Services\TaskService;
use Illuminate\Support\ServiceProvider;

class TaskServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register()
    {
        $this->app->bind(TaskRepositoryInterface::class, EloquentTaskRepository::class);
        
        $this->app->singleton(TaskService::class, function ($app) {
            return new TaskService($app->make(TaskRepositoryInterface::class));
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot()
    {
        //
    }
}
