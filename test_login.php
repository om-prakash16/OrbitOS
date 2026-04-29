<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$request = Illuminate\Http\Request::create('/admin/login', 'POST', [
    'email' => 'superadmin@saas.com',
    'password' => 'admin123',
    '_token' => 'dummy', // Validation might fail if CSRF is active, let's bypass or ignore it? No, CSRF is active for web routes.
]);

// Actually, testing via artisan tinker is easier.
