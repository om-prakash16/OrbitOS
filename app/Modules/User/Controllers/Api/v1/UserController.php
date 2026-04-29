<?php

namespace App\Modules\User\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Modules\Base\Traits\ApiResponseTrait;
use App\Modules\User\Services\UserService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class UserController extends Controller
{
    use ApiResponseTrait;

    protected UserService $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    /**
     * List all users in the tenant.
     */
    public function index(): JsonResponse
    {
        $users = $this->userService->getAllUsers();
        return $this->successResponse($users, 'Users retrieved successfully');
    }

    /**
     * Create/Invite a new user.
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'role_id' => 'required|exists:roles,id',
        ]);

        $user = $this->userService->createUser($request->all());
        return $this->successResponse($user, 'User created successfully', 201);
    }

    /**
     * Get specific user details.
     */
    public function show(int $id): JsonResponse
    {
        $user = $this->userService->findUser($id);
        
        if (!$user) {
            return $this->errorResponse('User not found', 404);
        }

        return $this->successResponse($user, 'User details retrieved');
    }

    /**
     * Update user.
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $request->validate([
            'name' => 'sometimes|string|max:255',
            'role_id' => 'sometimes|exists:roles,id',
        ]);

        $updated = $this->userService->updateUser($id, $request->all());

        if (!$updated) {
            return $this->errorResponse('Failed to update user', 400);
        }

        return $this->successResponse(null, 'User updated successfully');
    }

    /**
     * Remove user.
     */
    public function destroy(int $id): JsonResponse
    {
        $deleted = $this->userService->deleteUser($id);

        if (!$deleted) {
            return $this->errorResponse('Failed to delete user', 400);
        }

        return $this->successResponse(null, 'User deleted successfully');
    }
}
