<?php

namespace App\Modules\Task\Repositories\Eloquent;

use App\Modules\Base\Repositories\BaseRepository;
use App\Modules\Task\Models\Task;
use App\Modules\Task\Repositories\Interfaces\TaskRepositoryInterface;
use Illuminate\Support\Collection;

class EloquentTaskRepository extends BaseRepository implements TaskRepositoryInterface
{
    public function __construct(Task $model)
    {
        parent::__construct($model);
    }

    public function findByStatus(string $status): Collection
    {
        return $this->model->where('status', $status)->get();
    }

    public function findByAssignee(int $userId): Collection
    {
        return $this->model->where('user_id', $userId)->get();
    }
}
