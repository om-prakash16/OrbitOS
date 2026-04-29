<?php

namespace App\Modules\Tenant\Repositories\Eloquent;

use App\Modules\Base\Repositories\BaseRepository;
use App\Modules\Tenant\Models\Tenant;
use App\Modules\Tenant\Repositories\Interfaces\TenantRepositoryInterface;

class EloquentTenantRepository extends BaseRepository implements TenantRepositoryInterface
{
    public function __construct(Tenant $model)
    {
        parent::__construct($model);
    }

    public function findBySlug(string $slug): ?Tenant
    {
        return $this->model->where('slug', $slug)->first();
    }

    public function findByDomain(string $domain): ?Tenant
    {
        return $this->model->where('domain', $domain)->first();
    }
}
