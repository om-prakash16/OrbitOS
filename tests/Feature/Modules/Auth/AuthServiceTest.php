<?php

namespace Tests\Feature\Modules\Auth;

use App\Modules\Auth\Services\AuthService;
use App\Modules\Tenant\Models\Tenant;
use App\Modules\User\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthServiceTest extends TestCase
{
    use RefreshDatabase;

    protected AuthService $authService;

    protected function setUp(): void
    {
        parent::setUp();
        app()->instance('currentTenant', null);
        $this->authService = app(AuthService::class);
    }

    public function test_it_can_register_a_new_tenant_and_admin()
    {
        $data = [
            'company_name' => 'Test Company',
            'name' => 'Admin User',
            'email' => 'admin@test.com',
            'password' => 'password123',
        ];

        $result = $this->authService->registerTenant($data);

        // Assert Tenant created
        $this->assertDatabaseHas('tenants', [
            'name' => 'Test Company',
            'slug' => 'test-company'
        ]);

        // Assert User created and linked
        $this->assertDatabaseHas('users', [
            'email' => 'admin@test.com',
            'tenant_id' => $result['tenant']->id
        ]);

        // Assert Role assigned (Admin is slug 'admin')
        $this->assertEquals('admin', $result['user']->role->slug);
        
        $this->assertNotEmpty($result['token']);
    }

    public function test_it_fails_login_with_wrong_credentials()
    {
        $tenant = Tenant::create(['name' => 'Test', 'slug' => 'test']);
        User::factory()->create([
            'tenant_id' => $tenant->id,
            'email' => 'user@test.com',
            'password' => \Hash::make('password')
        ]);

        $this->expectException(\Illuminate\Validation\ValidationException::class);

        $this->authService->authenticate([
            'email' => 'user@test.com',
            'password' => 'wrong-password'
        ]);
    }
}
