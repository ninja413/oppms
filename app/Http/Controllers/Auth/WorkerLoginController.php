<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WorkerLoginController extends Controller
{
    
    public function showLoginForm()
    {
        return view('auth.worker_login'); // Make sure this view exists
    }

    public function login(Request $request)
    {
        $this->validate($request, [
            'worker_id' => 'required|string',
            'password' => 'required|string'
        ]);

        // Attempt to log the user in
        if (Auth::guard('worker')->attempt(['worker_id' => $request->worker_id, 'password' => $request->password], $request->filled('remember'))) {
            // Redirect based on user role
            return redirect()->intended($this->redirectPath());
        }

        // If unsuccessful, redirect back with input (except for password)
        return redirect()->back()->withInput($request->only('worker_id', 'remember'))->withErrors([
            'worker_id' => 'These credentials do not match our records.',
        ]);
    }

    protected function redirectPath()
    {
        if (Auth::guard('worker')->user()->role === 'manager') {
            return '/manager_dashboard';
        }
        return '/worker_dashboard';
    }

    public function workerLogout(Request $request)
    {
        Auth::guard('worker')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
