<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class CustomizeSessionCookie
{
    public function handle($request, Closure $next)
    {
        if (Auth::guard('worker')->check()) {
            config(['session.cookie' => env('SESSION_COOKIE_WORKER', 'laravel_worker_session')]);
        } else {
            config(['session.cookie' => env('SESSION_COOKIE_USER', 'laravel_user_session')]);
        }

        return $next($request);
    }
}
