<?php

namespace App\Modules\SuperAdmin\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Modules\Tenant\Models\Tenant;
use App\Modules\User\Models\User;
use Illuminate\Http\Request;

class SuperAdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_tenants' => Tenant::count(),
            'total_users' => User::count(),
            'total_tasks' => \App\Modules\Task\Models\Task::count(),
        ];

        return view('super-admin.dashboard', compact('stats'));
    }

    public function tenants()
    {
        $tenants = Tenant::latest()->paginate(10);
        return view('super-admin.tenants', compact('tenants'));
    }

    public function settings()
    {
        return view('super-admin.settings');
    }
}
