<?php

namespace App\Modules\User\Services;

use App\Modules\Base\Services\BaseService;
use App\Modules\User\Models\User;
use App\Modules\User\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Collection;

class UserService extends BaseService
{
    protected UserRepositoryInterface $userRepository;

    public function __construct(UserRepositoryInterface $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    /**
     * Get all users for the current tenant.
     */
    public function getAllUsers(): Collection
    {
        return $this->userRepository->all();
    }

    /**
     * Create a new user in the current tenant.
     */
    public function createUser(array $data): User
    {
        return $this->userRepository->create([
            'tenant_id' => app()->bound('currentTenant') ? app('currentTenant')->id : ($data['tenant_id'] ?? null),
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role_id' => $data['role_id'],
        ]);
    }

    /**
     * Update an existing user.
     */
    public function updateUser(int $id, array $data): bool
    {
        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        return $this->userRepository->update($id, $data);
    }

    /**
     * Delete a user.
     */
    public function deleteUser(int $id): bool
    {
        return $this->userRepository->delete($id);
    }

    /**
     * Find a user by ID.
     */
    public function findUser(int $id): ?User
    {
        return $this->userRepository->find($id);
    }
}
