<?php

namespace App\Modules\Tenant\Services;

use App\Modules\Base\Services\BaseService;
use App\Modules\Tenant\Models\Tenant;
use App\Modules\Tenant\Repositories\Interfaces\TenantRepositoryInterface;
use Illuminate\Support\Facades\Log;

class TenantService extends BaseService
{
    protected TenantRepositoryInterface $tenantRepository;

    public function __construct(TenantRepositoryInterface $tenantRepository)
    {
        $this->tenantRepository = $tenantRepository;
    }

    /**
     * Identify tenant by subdomain or domain.
     *
     * @param string $host
     * @return Tenant|null
     */
    public function identifyByHost(string $host): ?Tenant
    {
        // Check for full domain first
        $tenant = $this->tenantRepository->findByDomain($host);

        if (!$tenant) {
            // Extract subdomain (e.g., tenant1.example.com -> tenant1)
            // Or handle local testing like tenant1.localhost
            $parts = explode('.', $host);
            if (count($parts) >= 2) {
                $subdomain = $parts[0];
                $tenant = $this->tenantRepository->findBySlug($subdomain);
            }
        }

        return $tenant;
    }

    /**
     * Identify tenant by slug directly.
     */
    public function identifyBySlug(string $slug): ?Tenant
    {
        return $this->tenantRepository->findBySlug($slug);
    }

    /**
     * Set the current tenant in the application lifecycle.
     */
    public function setCurrentTenant(Tenant $tenant): void
    {
        app()->instance('currentTenant', $tenant);
        
        // Log for debugging
        Log::info("Tenant identified: " . $tenant->name);
    }
}
