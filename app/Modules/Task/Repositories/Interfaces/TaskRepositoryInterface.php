<?php

namespace App\Modules\Task\Repositories\Interfaces;

use App\Modules\Base\Repositories\Interfaces\EloquentRepositoryInterface;
use Illuminate\Support\Collection;

interface TaskRepositoryInterface extends EloquentRepositoryInterface
{
    public function findByStatus(string $status): Collection;
    public function findByAssignee(int $userId): Collection;
}
