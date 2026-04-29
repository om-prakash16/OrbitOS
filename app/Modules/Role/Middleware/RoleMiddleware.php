<?php

namespace App\Modules\Role\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  ...$roles
     * @return mixed
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $user = $request->user();

        if (!$user || !$user->role) {
            return response()->json([
                'status' => 'Error',
                'message' => 'Unauthorized. No role assigned.'
            ], 403);
        }

        if (!in_array($user->role->slug, $roles)) {
            return response()->json([
                'status' => 'Error',
                'message' => 'Access denied. You do not have the required role.'
            ], 403);
        }

        return $next($request);
    }
}
