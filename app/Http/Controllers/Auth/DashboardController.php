<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Check if a standard user is logged in
        if (Auth::guard('web')->check()) {
            $user = Auth::guard('web')->user();
            // Assuming there are no further role checks for standard users
            return view('user.dashboard', compact('user'));
        }

        // Check if a worker is logged in
        elseif (Auth::guard('worker')->check()) {
            $user = Auth::guard('worker')->user();

            // Check if the worker is a manager
            if ($user->role === 'manager') {
                return view('manager.dashboard', compact('user'));
            }
            // Check if the worker has a role of a regular worker
            elseif ($user->role === 'worker') {
                return view('worker_page.dashboard', compact('user'));
            }
        }

        // Redirect to login page if no valid user is authenticated
        return redirect()->route('login')->with('error', 'Please login to access the dashboard.');
    }

    public function manager() {
        return view('manager.dashboard');
    }

    public function worker() {
        return view('worker.dashboard');
    }
}
