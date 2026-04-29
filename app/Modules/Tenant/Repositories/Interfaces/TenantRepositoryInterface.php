<?php

namespace App\Modules\Tenant\Repositories\Interfaces;

use App\Modules\Base\Repositories\Interfaces\EloquentRepositoryInterface;
use App\Modules\Tenant\Models\Tenant;

interface TenantRepositoryInterface extends EloquentRepositoryInterface
{
    public function findBySlug(string $slug): ?Tenant;
    public function findByDomain(string $domain): ?Tenant;
}
