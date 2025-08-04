<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon; // Include Carbon for date manipulation

class RegisteredUserController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|confirmed|min:6',
            'contact' => 'required|string|min:10|max:11|unique:users,contact',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'contact' => $request->contact,
            'profile_picture' => 'images/profile_picture.jpg',
            'subscription_end_date' => Carbon::yesterday(), // Set subscription end date to yesterday
        ]);

        if ($user) {
            // Redirect to a payment page where they can pay for a subscription
            return redirect()->route('payment');
        } else {
            return redirect()->route('register')->with('fail', 'Something went wrong, please try again.');
        }
    }
}
