<?php

namespace App\Modules\Tenant\Middleware;

use App\Modules\Tenant\Services\TenantService;
use Closure;
use Illuminate\Http\Request;

class TenantMiddleware
{
    protected TenantService $tenantService;

    public function __construct(TenantService $tenantService)
    {
        $this->tenantService = $tenantService;
    }

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // 1. Identification by query parameter or session (highest priority for local dev)
        $tenantSlug = $request->query('tenant') ?? session('current_tenant_slug');
        $tenant = null;

        if ($tenantSlug) {
            $tenant = $this->tenantService->identifyBySlug($tenantSlug);
            if ($tenant) {
                session(['current_tenant_slug' => $tenant->slug]);
            }
        }

        // 2. Identification by host (subdomains)
        if (!$tenant) {
            $host = $request->getHost();
            
            // Skip identification if on main domain and no slug/session provided
            if (in_array($host, ['127.0.0.1', 'localhost', config('app.domain', 'saas.com')])) {
                return $next($request);
            }

            $tenant = $this->tenantService->identifyByHost($host);
        }

        if (!$tenant) {
            if ($request->expectsJson()) {
                return response()->json([
                    'status' => 'Error',
                    'message' => 'Tenant not found or invalid subdomain.'
                ], 404);
            }
            abort(404, 'The tenant space you are looking for does not exist.');
        }

        // Bind tenant to lifecycle
        $this->tenantService->setCurrentTenant($tenant);

        return $next($request);
    }
}
