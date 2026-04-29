<?php

namespace App\Modules\Task\Models;

use App\Modules\Tenant\Models\Tenant;
use App\Modules\User\Models\User;
use App\Modules\Tenant\Traits\TenantAware;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Task extends Model
{
    use TenantAware;
    protected $fillable = [
        'tenant_id',
        'user_id',
        'title',
        'description',
        'status',
        'due_at'
    ];

    protected $casts = [
        'due_at' => 'datetime'
    ];

    /**
     * Get the tenant that owns the task.
     */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    /**
     * Get the user (assignee) for the task.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
