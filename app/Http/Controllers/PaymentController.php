<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Checkout\Session as StripeCheckoutSession;
use Illuminate\Support\Facades\Crypt;
use Carbon\Carbon;

class PaymentController extends Controller
{
    public function showPaymentForm()
    {
        return view('payments.form');
    }

    public function showPaymentFormWithEmail($email)
    {
        return view('payments.form', compact('email'));
    }

    public function processPayment(Request $request)
    {
        
        // Validate the incoming request data.
        $request->validate([
            'email' => 'required|email|exists:users,email' // Ensure the email exists in the 'users' table
        ]);

        // Retrieve and verify the user using their email.
        $user = User::where('email', $request->input('email'))->firstOrFail();

        $today = Carbon::today();

        // Check if user exists and all conditions are met
        if ($user->subscription_end_date < $today) {
            // Proceed with payment processing
            Stripe::setApiKey(env('STRIPE_SECRET'));

            // Encrypt the user ID for security in URL redirection.
            $encryptedUserId = Crypt::encryptString($user->id);

            // Create a Stripe checkout session
            $checkout_session = \Stripe\Checkout\Session::create([
                'payment_method_types' => ['card'],
                'line_items' => [[
                    'price' => 'price_1P6zsKRqM0JaxhITHgBsYB3c',  // Use actual price IDs
                    'quantity' => 1,
                ]],
                'mode' => 'payment',
                'success_url' => route('payment.success') . '?session_id={CHECKOUT_SESSION_ID}&user_id=' . $encryptedUserId,
                'cancel_url' => route('payment.fail'),
            ]);

            // Redirect to Stripe Checkout
            return redirect()->away($checkout_session->url);
        }

        return back()->withErrors('No eligible account found or account already active.');
    }


    public function paymentSuccess(Request $request)
    {
        \Log::info('Session ID from query:', ['session_id' => $request->query('session_id')]);
        \Log::info('User ID from query:', ['user_id' => $request->query('user_id')]);

        Stripe::setApiKey(env('STRIPE_SECRET'));

        $sessionId = $request->query('session_id');
        if (!$sessionId) {
            return redirect()->route('payment.fail')->withErrors('Session ID is missing.');
        }

        try {
            $session = \Stripe\Checkout\Session::retrieve($sessionId);
        } catch (\Exception $e) {
            \Log::error('Stripe session retrieval failed:', ['error' => $e->getMessage()]);
            return redirect()->route('payment.fail')->withErrors('Failed to retrieve payment session.');
        }

        if ($session->payment_status === 'paid') {
            $encryptedUserId = $request->query('user_id');
            $userId = Crypt::decryptString($encryptedUserId);

            $user = User::findOrFail($userId);
            $user->subscription_end_date = now()->addDays(30);
            $user->save();

            return redirect()->route('login')->with('success', 'Payment successful. Your account is now active.');
        }

        return redirect()->route('payment.fail')->withErrors('Payment was not successful.');
    }


    public function paymentFail()
    {
        // Redirect to the login page with an error message
        return redirect()->route('login')->withErrors('Payment failed or was canceled. Please try again.');
    }
}
