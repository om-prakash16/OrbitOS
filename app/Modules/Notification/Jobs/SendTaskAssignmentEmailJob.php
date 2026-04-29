<?php

namespace App\Modules\Notification\Jobs;

use App\Modules\Notification\Mail\TaskAssignedMail;
use App\Modules\Task\Models\Task;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendTaskAssignmentEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected Task $task;

    /**
     * Create a new job instance.
     */
    public function __construct(Task $task)
    {
        $this->task = $task;
    }

    /**
     * Execute the job.
     */
    public function handle()
    {
        $user = $this->task->user;
        
        if ($user && $user->email) {
            Mail::to($user->email)->send(new TaskAssignedMail($this->task));
        }
    }
}
