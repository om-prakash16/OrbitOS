<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';

$classes = [
    'App\Http\Controllers\Web\AuthController',
    'App\Modules\SuperAdmin\Controllers\Web\SuperAdminController',
    'App\Modules\Auth\Controllers\Api\v1\RegisterController',
    'App\Modules\Tenant\Scopes\TenantScope',
    'App\Modules\Tenant\Traits\TenantAware',
];

foreach ($classes as $class) {
    try {
        if (class_exists($class)) {
            echo "Loaded: $class\n";
        } else {
            echo "NOT FOUND: $class\n";
        }
    } catch (\Throwable $e) {
        echo "ERROR LOADING $class: " . $e->getMessage() . " in " . $e->getFile() . ":" . $e->getLine() . "\n";
    }
}
