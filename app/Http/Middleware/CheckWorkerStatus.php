<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckWorkerStatus
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        if ($user && $user instanceof \App\Models\Worker && $user->status === 0) {
            Auth::logout();
            return redirect()->route('worker.login')->with('fail', 'Your account has been deactivated.');
        }

        return $next($request);
    }
}
