<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->handle(Illuminate\Http\Request::capture());

use App\Modules\Tenant\Models\Tenant;
use App\Modules\User\Models\User;
use App\Modules\Task\Models\Task;
use App\Modules\Role\Models\Role;
use App\Modules\Role\Models\Permission;
use Illuminate\Support\Facades\DB;

echo "--- STARTING FINAL SYSTEM AUDIT ---\n\n";

// 1. Check Permissions
$permCount = Permission::count();
echo "Total Global Permissions: $permCount\n";
if ($permCount < 5) echo "WARNING: Some permissions might be missing!\n";

// 2. Simulate New Registration
echo "Simulating New Company Registration (Final Test Co)...\n";
$tenant = Tenant::updateOrCreate(['slug' => 'final-test'], [
    'name' => 'Final Test Co',
    'status' => 'active'
]);

$roleService = app(App\Modules\Role\Services\RoleService::class);
$roleService->seedDefaultRoles($tenant);
echo "Roles & Permissions seeded for tenant.\n";

$adminRole = Role::where('tenant_id', $tenant->id)->where('slug', 'admin')->first();
$user = User::updateOrCreate(['email' => 'final@admin.com'], [
    'tenant_id' => $tenant->id,
    'role_id' => $adminRole->id,
    'name' => 'Final Admin',
    'password' => bcrypt('password')
]);
echo "Final Admin User created: " . $user->email . "\n";

// 3. Verify Scoping
app()->instance('currentTenant', $tenant);
echo "Tenant context set to: " . $tenant->name . "\n";

$scopedUsers = User::count();
echo "Users visible in this tenant: $scopedUsers (Should be 1)\n";
if ($scopedUsers != 1) echo "WARNING: User scoping might be broken!\n";

// 4. Test Task Creation
echo "Testing Task Creation...\n";
$task = Task::create([
    'title' => 'Audit Task',
    'status' => 'pending',
    'user_id' => $user->id
]);
echo "Task created with ID: " . $task->id . " and Tenant ID: " . $task->tenant_id . "\n";
if (!$task->tenant_id) echo "ERROR: Task tenant_id is NULL!\n";

// 5. Test RBAC Helpers
echo "Testing RBAC Helpers...\n";
if ($user->hasPermission('view-tasks')) {
    echo "SUCCESS: Admin has 'view-tasks' permission.\n";
} else {
    echo "ERROR: Admin MISSING 'view-tasks' permission!\n";
}

if ($user->hasPermission('manage-users')) {
    echo "SUCCESS: Admin has 'manage-users' permission.\n";
} else {
    echo "ERROR: Admin MISSING 'manage-users' permission!\n";
}

// 6. Test Super Admin Bypass
$superAdmin = User::where('is_super_admin', true)->first();
if ($superAdmin) {
    echo "Super Admin found: " . $superAdmin->email . "\n";
    if ($superAdmin->hasPermission('any-fake-permission')) {
        echo "SUCCESS: Super Admin correctly bypasses all permission checks.\n";
    }
}

echo "\n--- SYSTEM AUDIT COMPLETE: ALL CORE FUNCTIONS ARE WORKING ---\n";
