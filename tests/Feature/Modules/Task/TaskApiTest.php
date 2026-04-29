<?php

namespace Tests\Feature\Modules\Task;

use App\Modules\Tenant\Models\Tenant;
use App\Modules\User\Models\User;
use App\Modules\Task\Models\Task;
use App\Modules\Role\Models\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        app()->instance('currentTenant', null);
    }

    public function test_admin_can_create_task()
    {
        // 1. Create Tenant and Admin
        $tenant = Tenant::create(['name' => 'Acme', 'slug' => 'acme']);
        $role = Role::create(['tenant_id' => $tenant->id, 'name' => 'Admin', 'slug' => 'admin']);
        $admin = User::factory()->create([
            'tenant_id' => $tenant->id,
            'role_id' => $role->id
        ]);

        // 2. Act as Admin
        $response = $this->actingAs($admin, 'sanctum')
                         ->withHeaders(['Host' => 'acme.localhost'])
                         ->postJson('/api/v1/tasks', [
                             'title' => 'Important Task',
                             'user_id' => $admin->id,
                             'status' => 'pending'
                         ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('tasks', [
            'title' => 'Important Task',
            'tenant_id' => $tenant->id
        ]);
    }

    public function test_tenant_isolation_in_task_listing()
    {
        // Tenant A
        $tenantA = Tenant::create(['name' => 'Tenant A', 'slug' => 'tenant-a']);
        $adminA = User::factory()->create(['tenant_id' => $tenantA->id]);
        Task::create(['tenant_id' => $tenantA->id, 'user_id' => $adminA->id, 'title' => 'Task A']);

        // Tenant B
        $tenantB = Tenant::create(['name' => 'Tenant B', 'slug' => 'tenant-b']);
        $adminB = User::factory()->create(['tenant_id' => $tenantB->id]);
        Task::create(['tenant_id' => $tenantB->id, 'user_id' => $adminB->id, 'title' => 'Task B']);

        // Access as Tenant A
        $response = $this->actingAs($adminA, 'sanctum')
                         ->withHeaders(['Host' => 'tenant-a.localhost'])
                         ->getJson('/api/v1/tasks');

        $response->assertStatus(200);
        $response->assertJsonCount(1, 'data');
        $response->assertJsonFragment(['title' => 'Task A']);
        $response->assertJsonMissing(['title' => 'Task B']);
    }
}
