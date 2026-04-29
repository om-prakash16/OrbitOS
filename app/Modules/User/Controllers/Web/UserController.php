<?php

namespace App\Modules\User\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Modules\User\Models\User;
use App\Modules\Role\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('role')->get();
        $roles = Role::all(); // Filtered by TenantScope automatically
        return view('users.index', compact('users', 'roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'role_id' => 'required|exists:roles,id',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => $request->role_id,
            'tenant_id' => app('currentTenant')->id,
        ]);

        return back()->with('success', 'User added to your team successfully!');
    }
}
