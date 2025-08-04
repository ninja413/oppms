<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class CheckSubscriptionStatus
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
        if (Auth::check()) {
            $user = Auth::user();
            // Check if the subscription has expired by comparing to today's date
            if ($user->subscription_end_date <= Carbon::today()) {
                // Redirect to the payment form with a message about the expired subscription
                return redirect()->route('payment')->with('fail', 'Your subscription has expired. Please renew to gain access.');
            }
        }

        return $next($request);
    }
}
