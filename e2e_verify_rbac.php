<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->handle(Illuminate\Http\Request::capture());

use App\Modules\Tenant\Models\Tenant;
use App\Modules\User\Models\User;

$tenant = Tenant::updateOrCreate(['slug' => 'verify-tenant'], [
    'name' => 'Verify Tenant',
    'status' => 'active'
]);

$user = User::updateOrCreate(['email' => 'verify2@admin.com'], [
    'tenant_id' => $tenant->id,
    'role_id' => 1, // admin
    'name' => 'Verify Admin',
    'password' => bcrypt('password')
]);

echo "Created user: {$user->email}\n";

// Re-seed permissions to ensure the new admin role gets them
$seeder = new Database\Seeders\PermissionSeeder();
$seeder->run();

echo "Re-seeded permissions.\n";

if ($user->hasPermission('view-tasks')) {
    echo "SUCCESS: Admin has view-tasks permission.\n";
} else {
    echo "FAILURE: Admin does NOT have view-tasks permission.\n";
}
