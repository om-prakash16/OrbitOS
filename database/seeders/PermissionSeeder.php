<?php

namespace Database\Seeders;

use App\Modules\Role\Models\Permission;
use App\Modules\Role\Models\Role;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $permissions = [
            ['name' => 'View Tasks', 'slug' => 'view-tasks'],
            ['name' => 'Create Tasks', 'slug' => 'create-tasks'],
            ['name' => 'Edit Tasks', 'slug' => 'edit-tasks'],
            ['name' => 'Delete Tasks', 'slug' => 'delete-tasks'],
            ['name' => 'Manage Users', 'slug' => 'manage-users'],
        ];

        foreach ($permissions as $p) {
            Permission::updateOrCreate(['slug' => $p['slug']], $p);
        }

        // Assign all permissions to all 'admin' roles across all tenants
        $allPermissions = Permission::all();
        $adminRoles = Role::where('slug', 'admin')->get();

        foreach ($adminRoles as $role) {
            $role->permissions()->sync($allPermissions->pluck('id'));
        }
    }
}
