<?php

namespace App\Modules\Role\Services;

use App\Modules\Base\Services\BaseService;
use App\Modules\Role\Models\Role;
use App\Modules\Tenant\Models\Tenant;

class RoleService extends BaseService
{
    /**
     * Seed default roles for a tenant.
     *
     * @param Tenant $tenant
     * @return void
     */
    public function seedDefaultRoles(Tenant $tenant): void
    {
        $roles = [
            ['name' => 'Administrator', 'slug' => 'admin', 'permissions' => ['view-tasks', 'create-tasks', 'edit-tasks', 'delete-tasks', 'manage-users']],
            ['name' => 'Manager', 'slug' => 'manager', 'permissions' => ['view-tasks', 'create-tasks', 'edit-tasks']],
            ['name' => 'User', 'slug' => 'user', 'permissions' => ['view-tasks']],
        ];

        // Fetch all permissions from the database
        $allPermissions = \App\Modules\Role\Models\Permission::all();

        foreach ($roles as $roleData) {
            $role = Role::create([
                'tenant_id' => $tenant->id,
                'name' => $roleData['name'],
                'slug' => $roleData['slug']
            ]);

            // Assign permissions to this role
            $rolePermissions = $allPermissions->whereIn('slug', $roleData['permissions']);
            $role->permissions()->attach($rolePermissions->pluck('id'));
        }
    }

    /**
     * Get a role by slug for a specific tenant.
     */
    public function getRoleBySlug(int $tenantId, string $slug): ?Role
    {
        return Role::where('tenant_id', $tenantId)->where('slug', $slug)->first();
    }
}
