<?php

namespace App\Modules\Auth\Services;

use App\Modules\Base\Services\BaseService;
use App\Modules\Tenant\Repositories\Interfaces\TenantRepositoryInterface;
use App\Modules\User\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthService extends BaseService
{
    protected $tenantRepository;
    protected $roleService;

    public function __construct(
        TenantRepositoryInterface $tenantRepository,
        \App\Modules\Role\Services\RoleService $roleService
    ) {
        $this->tenantRepository = $tenantRepository;
        $this->roleService = $roleService;
    }

    /**
     * Register a new tenant and an admin user.
     *
     * @param array $data
     * @return array
     */
    public function registerTenant(array $data): array
    {
        return \DB::transaction(function () use ($data) {
            // 1. Create Tenant
            $tenant = $this->tenantRepository->create([
                'name' => $data['company_name'],
                'slug' => \Str::slug($data['company_name']),
                'domain' => $data['domain'] ?? null,
                'status' => 'active'
            ]);

            // 2. Seed Default Roles for the new tenant
            $this->roleService->seedDefaultRoles($tenant);
            $adminRole = $this->roleService->getRoleBySlug($tenant->id, 'admin');

            // 3. Create Admin User
            $user = User::create([
                'tenant_id' => $tenant->id,
                'role_id' => $adminRole->id,
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
            ]);

            $token = $user->createToken('auth_token')->plainTextToken;

            return [
                'tenant' => $tenant,
                'user' => $user,
                'token' => $token,
                'token_type' => 'Bearer'
            ];
        });
    }

    /**
     * Authenticate user and return token.
     *
     * @param array $credentials
     * @return array
     */
    public function login(array $credentials): array
    {
        $user = User::where('email', $credentials['email'])->first();

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Invalid credentials provided.'],
            ]);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return [
            'user' => $user,
            'token' => $token,
            'token_type' => 'Bearer'
        ];
    }
}
