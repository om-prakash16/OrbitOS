<?php

namespace App\Modules\Notification\Listeners;

use App\Modules\Task\Events\TaskAssigned;
use App\Modules\Notification\Jobs\SendTaskAssignmentEmailJob;

class HandleTaskAssignment
{
    /**
     * Handle the event.
     */
    public function handle(TaskAssigned $event)
    {
        // Dispatch the queued job
        SendTaskAssignmentEmailJob::dispatch($event->task);
    }
}
