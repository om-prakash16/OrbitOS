<?php

namespace App\Modules\Notification\Mail;

use App\Modules\Task\Models\Task;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class TaskAssignedMail extends Mailable
{
    use Queueable, SerializesModels;

    public Task $task;

    /**
     * Create a new message instance.
     */
    public function __construct(Task $task)
    {
        $this->task = $task;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('New Task Assigned: ' . $this->task->title)
                    ->html("<h1>Hello!</h1><p>A new task has been assigned to you: <strong>{$this->task->title}</strong></p>");
    }
}
