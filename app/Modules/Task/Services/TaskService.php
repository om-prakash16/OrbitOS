<?php

namespace App\Modules\Task\Services;

use App\Modules\Base\Services\BaseService;
use App\Modules\Task\Models\Task;
use App\Modules\Task\Repositories\Interfaces\TaskRepositoryInterface;
use Illuminate\Support\Collection;

class TaskService extends BaseService
{
    protected TaskRepositoryInterface $taskRepository;

    public function __construct(TaskRepositoryInterface $taskRepository)
    {
        $this->taskRepository = $taskRepository;
    }

    /**
     * List all tasks with optional filtering.
     */
    public function listTasks(array $filters = []): Collection
    {
        $query = Task::query();

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['user_id'])) {
            $query->where('user_id', $filters['user_id']);
        }

        return $query->get();
    }

    /**
     * Create a new task.
     */
    public function createTask(array $data): Task
    {
        $task = $this->taskRepository->create([
            'tenant_id' => app()->bound('currentTenant') ? app('currentTenant')->id : ($data['tenant_id'] ?? null),
            'user_id' => $data['user_id'],
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'status' => $data['status'] ?? 'pending',
            'due_at' => $data['due_at'] ?? null,
        ]);

        // Dispatch domain event
        \App\Modules\Task\Events\TaskAssigned::dispatch($task);

        return $task;
    }

    /**
     * Update task status.
     */
    public function updateStatus(int $id, string $status): bool
    {
        return $this->taskRepository->update($id, ['status' => $status]);
    }

    /**
     * Delete a task.
     */
    public function deleteTask(int $id): bool
    {
        return $this->taskRepository->delete($id);
    }
}
