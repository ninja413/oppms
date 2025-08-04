<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class EnsureIsWorker
{
    public function handle($request, Closure $next)
    {
        if (!Auth::check() || Auth::user()->role !== 'worker') {
            abort(403, 'Access denied. You must be a worker to access this page.');
        }

        return $next($request);
    }
}
