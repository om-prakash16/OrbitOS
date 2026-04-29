<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$request = Illuminate\Http\Request::capture();
$app->instance('request', $request);

// Boot the application
$kernel->bootstrap();

// Authenticate as Super Admin
$user = App\Modules\User\Models\User::where('email', 'superadmin@saas.com')->first();
Illuminate\Support\Facades\Auth::login($user);

// Simulate request to dashboard
$dashboardRequest = Illuminate\Http\Request::create('/admin/dashboard', 'GET');
$response = $kernel->handle($dashboardRequest);

echo "Status Code: " . $response->getStatusCode() . "\n";
if ($response->getStatusCode() >= 400) {
    echo "Error Content:\n";
    echo strip_tags($response->getContent());
} else {
    echo "Success! Content Length: " . strlen($response->getContent()) . "\n";
}
