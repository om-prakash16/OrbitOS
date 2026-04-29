<?php

namespace App\Modules\Task\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Modules\Base\Traits\ApiResponseTrait;
use App\Modules\Task\Models\Task;
use App\Modules\Task\Services\TaskService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class TaskController extends Controller
{
    use ApiResponseTrait;

    protected TaskService $taskService;

    public function __construct(TaskService $taskService)
    {
        $this->taskService = $taskService;
    }

    /**
     * List tasks with filters.
     */
    public function index(Request $request): JsonResponse
    {
        $tasks = $this->taskService->listTasks($request->only(['status', 'user_id']));
        return $this->successResponse($tasks, 'Tasks retrieved successfully');
    }

    /**
     * Create a new task.
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'user_id' => 'required|exists:users,id',
            'status' => 'sometimes|in:pending,in-progress,done',
        ]);

        $task = $this->taskService->createTask($request->all());
        
        return $this->successResponse($task, 'Task created successfully', 201);
    }

    /**
     * Update task status.
     */
    public function updateStatus(Request $request, int $id): JsonResponse
    {
        $request->validate([
            'status' => 'required|in:pending,in-progress,done',
        ]);

        $updated = $this->taskService->updateStatus($id, $request->status);

        if (!$updated) {
            return $this->errorResponse('Failed to update task status', 400);
        }

        return $this->successResponse(null, 'Task status updated');
    }

    /**
     * Delete a task.
     */
    public function destroy(int $id): JsonResponse
    {
        $this->taskService->deleteTask($id);
        return $this->successResponse(null, 'Task deleted successfully');
    }
}
