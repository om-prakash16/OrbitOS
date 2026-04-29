<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Modules\Task\Models\Task;
use App\Modules\User\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Show the application dashboard.
     */
    public function index()
    {
        $stats = [
            'users_count' => User::count(),
            'tasks_completed' => Task::where('status', 'done')->count(),
            'tasks_pending' => Task::where('status', 'pending')->count(),
            'tasks_in_progress' => Task::where('status', 'in-progress')->count(),
        ];

        $recent_tasks = Task::with('user')->latest()->take(5)->get();

        return view('dashboard', compact('stats', 'recent_tasks'));
    }
}
