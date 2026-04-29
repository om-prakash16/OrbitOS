<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->handle(Illuminate\Http\Request::capture());

use App\Modules\User\Models\User;

$admin = User::whereHas('role', function($q) { $q->where('slug', 'admin'); })->first();

if ($admin) {
    echo "Admin User Found: {$admin->email}\n";
    echo "Has 'view-tasks' permission? " . ($admin->hasPermission('view-tasks') ? "YES" : "NO") . "\n";
    echo "Has 'manage-users' permission? " . ($admin->hasPermission('manage-users') ? "YES" : "NO") . "\n";
    echo "Has 'delete-tasks' permission? " . ($admin->hasPermission('delete-tasks') ? "YES" : "NO") . "\n";
} else {
    echo "No Admin user found in database.\n";
}

$super = User::where('is_super_admin', true)->first();
if ($super) {
    echo "Super Admin: {$super->email}\n";
    echo "Has 'anything' permission? " . ($super->hasPermission('anything') ? "YES" : "NO") . "\n";
}
