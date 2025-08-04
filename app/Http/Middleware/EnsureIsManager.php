<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class EnsureIsManager
{
    public function handle($request, Closure $next)
    {
        if (!Auth::check() || Auth::user()->role !== 'manager') {
            abort(403, 'Access denied. You must be a manager to access this page.');
        }

        return $next($request);
    }
}