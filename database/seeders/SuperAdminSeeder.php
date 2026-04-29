<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        app()->instance('currentTenant', null);
        
        \App\Modules\User\Models\User::create([
            'tenant_id' => null, // Super Admins are not tied to a specific tenant
            'name' => 'System Admin',
            'email' => 'superadmin@saas.com',
            'password' => \Hash::make('admin123'),
            'is_super_admin' => true,
        ]);
    }
}
