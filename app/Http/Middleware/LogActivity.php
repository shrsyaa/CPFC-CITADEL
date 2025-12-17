<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\ActivityLog;

class LogActivity
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            ActivityLog::create([
                'user_id'  => Auth::user()->user_id,
                'activity' => 'Buka halaman',
                'module'   => $request->route()?->getName() ?? 'unknown',
                'created_at' => now(),
            ]);
        }

        return $next($request);
    }
}
