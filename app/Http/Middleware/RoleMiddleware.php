<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, $role)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // relasi: user -> role -> role_name
        if (!$user->role || $user->role->role_name !== $role) {
            abort(403, 'Unauthorized');
        }

        return $next($request);
    }
}
