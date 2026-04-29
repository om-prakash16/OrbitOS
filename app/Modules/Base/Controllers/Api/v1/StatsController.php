<?php

namespace App\Modules\Base\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Modules\Base\Traits\ApiResponseTrait;
use App\Modules\Task\Models\Task;
use App\Modules\User\Models\User;
use Illuminate\Http\JsonResponse;

class StatsController extends Controller
{
    use ApiResponseTrait;

    /**
     * Get dashboard statistics for the current tenant.
     */
    public function index(): JsonResponse
    {
        $tenant = app()->bound('currentTenant') ? app('currentTenant') : null;
        
        if (!$tenant) {
            return $this->errorResponse('Tenant context missing', 403);
        }

        $tenantId = $tenant->id;
        $cacheKey = "tenant_{$tenantId}_stats";

        $data = \Cache::remember($cacheKey, now()->addMinutes(5), function () {
            return [
                'total_users' => User::count(),
                'tasks_completed' => Task::where('status', 'done')->count(),
                'tasks_pending' => Task::where('status', 'pending')->count(),
                'tasks_in_progress' => Task::where('status', 'in-progress')->count(),
                'recent_activity' => Task::with('user')->latest()->take(5)->get(),
            ];
        });

        return $this->successResponse($data, 'Statistics retrieved successfully');
    }
}
