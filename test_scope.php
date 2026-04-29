<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

echo "Checking TenantScope:\n";
if (class_exists('App\Modules\Tenant\Traits\TenantScope')) {
    echo "Exists!\n";
} else {
    echo "Does not exist!\n";
}

// Now let's try User
echo "Loading User...\n";
class_exists('App\Modules\User\Models\User');

if (class_exists('App\Modules\Tenant\Traits\TenantScope')) {
    echo "Exists after User!\n";
} else {
    echo "Does not exist after User!\n";
}
