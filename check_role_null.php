<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->handle(Illuminate\Http\Request::capture());

$u = App\Modules\User\Models\User::where('email', 'verify@admin.com')->first();
echo "User email: " . $u->email . "\n";
echo "Role ID: " . $u->role_id . "\n";
$role = App\Modules\Role\Models\Role::withoutGlobalScopes()->find($u->role_id);
echo "Role (without scopes): " . ($role ? $role->slug : 'NOT FOUND') . "\n";
$roleWithScopes = $u->role;
echo "Role (with scopes): " . ($roleWithScopes ? $roleWithScopes->slug : 'NULL') . "\n";
