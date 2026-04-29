<?php

namespace App\Modules\Task\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Modules\Task\Models\Task;
use App\Modules\User\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::with('user')->latest()->get();
        $users = User::where('is_super_admin', false)->get();
        return view('tasks.index', compact('tasks', 'users'));
    }

    public function store(Request $request)
    {
        \Illuminate\Support\Facades\Log::info('Task creation attempt', $request->all());
        
        $request->validate([
            'title' => 'required|string|max:255',
            'user_id' => 'required|exists:users,id',
            'status' => 'required|in:pending,in-progress,done',
            'due_at' => 'nullable|date',
        ]);

        $task = Task::create($request->all());
        
        \Illuminate\Support\Facades\Log::info('Task created with ID: ' . $task->id);

        return back()->with('success', 'Task created successfully!');
    }
}
