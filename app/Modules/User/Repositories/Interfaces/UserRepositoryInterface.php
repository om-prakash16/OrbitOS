<?php

namespace App\Modules\User\Repositories\Interfaces;

use App\Modules\Base\Repositories\Interfaces\EloquentRepositoryInterface;
use App\Modules\User\Models\User;

interface UserRepositoryInterface extends EloquentRepositoryInterface
{
    public function findByEmail(string $email): ?User;
}
