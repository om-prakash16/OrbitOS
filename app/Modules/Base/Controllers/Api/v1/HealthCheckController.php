<?php

namespace App\Modules\Base\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Modules\Base\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class HealthCheckController extends Controller
{
    use ApiResponseTrait;

    /**
     * Check application and database health.
     *
     * @return JsonResponse
     */
    public function __invoke(): JsonResponse
    {
        try {
            DB::connection()->getPdo();
            
            return $this->successResponse([
                'app' => 'Healthy',
                'database' => 'Connected',
                'php_version' => PHP_VERSION,
                'laravel_version' => app()->version(),
                'timestamp' => now()->toDateTimeString()
            ], 'System is up and running');
            
        } catch (\Exception $e) {
            return $this->errorResponse('Database connection failed: ' . $e->getMessage(), 503);
        }
    }
}
