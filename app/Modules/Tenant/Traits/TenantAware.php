<?php

namespace App\Modules\Tenant\Traits;

use App\Modules\Tenant\Scopes\TenantScope;

trait TenantAware
{
    /**
     * The "booted" method of the model.
     *
     * @return void
     */
    protected static function booted()
    {
        static::addGlobalScope(new TenantScope);

        // Automatically set tenant_id when creating models
        static::creating(function ($model) {
            if (app()->bound('currentTenant')) {
                $tenant = app('currentTenant');
                if ($tenant instanceof \App\Modules\Tenant\Models\Tenant) {
                    $model->tenant_id = $tenant->id;
                }
            }
        });
    }

    /**
     * Define relationship to tenant.
     */
    public function tenant()
    {
        return $this->belongsTo(\App\Modules\Tenant\Models\Tenant::class);
    }
}
