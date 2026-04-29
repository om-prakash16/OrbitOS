<?php

namespace Tests\Feature;

use App\Modules\Tenant\Models\Tenant;
use App\Modules\User\Models\User;
use App\Modules\Task\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TenantIsolationTest extends TestCase
{
    use RefreshDatabase;

    public function test_tenant_isolation_via_subdomain()
    {
        // 1. Create two tenants
        $tenantA = Tenant::create(['name' => 'Tenant A', 'slug' => 'tenant-a']);
        $tenantB = Tenant::create(['name' => 'Tenant B', 'slug' => 'tenant-b']);

        // 2. Create a user and task for Tenant A
        $userA = User::factory()->create(['tenant_id' => $tenantA->id]);
        $taskA = Task::create([
            'tenant_id' => $tenantA->id,
            'user_id' => $userA->id,
            'title' => 'Task for Tenant A'
        ]);

        // 3. Request health check via Tenant B's subdomain
        // Note: In real testing, you'd mock the host
        $response = $this->getJson('http://tenant-b.localhost/api/v1/health');

        $response->assertStatus(200);
        $this->assertEquals($tenantB->id, app('currentTenant')->id);

        // 4. Verify Task A is NOT visible when Tenant B is active
        // (This would be tested via an index endpoint using the TenantAware trait)
        $visibleTasks = Task::all();
        foreach ($visibleTasks as $task) {
            $this->assertEquals($tenantB->id, $task->tenant_id);
            $this->assertNotEquals($taskA->id, $task->id);
        }
    }
}
