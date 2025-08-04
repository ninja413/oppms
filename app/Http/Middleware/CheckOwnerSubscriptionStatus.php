<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class CheckOwnerSubscriptionStatus
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        $worker = Auth::guard('worker')->user(); // Assuming there's a 'worker' guard

        if ($worker && $worker->owner) {
            $owner = $worker->owner;
            // Check if the owner's subscription is still valid (not expired)
            if ($owner->subscription_end_date < Carbon::today()) {
                // Redirect worker to the worker login page with an error message
                return redirect()->route('worker.login')->withErrors('Your owner\'s subscription has expired. Please contact your owner.');
            }
        }

        return $next($request);
    }
}
