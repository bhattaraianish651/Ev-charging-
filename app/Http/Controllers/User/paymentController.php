<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\ChargingSession;
use App\Models\Payment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Http;


use RemoteMerge\Esewa\Client as EsewaClient;
use RemoteMerge\Esewa\Config as EsewaConfig;

use Illuminate\Http\Request;
use Session;
use Stripe\Stripe;
use Stripe\Charge;

use Stripe\Stripe as StripeStripe;

class paymentController extends Controller
{
    //
  
    
    
    
     /**
     * Show Stripe payment page
     */
    public function stripe($id)
    {
        $session = ChargingSession::with(['user', 'reservation.station'])->findOrFail($id);
        return view('payment.stripe', compact('session'));
    }

    /**
     * Handle Stripe payment POST
     */
    public function stripePost(Request $request, $id)
    {
        $session = ChargingSession::with(['user'])->findOrFail($id);
        Stripe::setApiKey(env('STRIPE_SECRET'));

        $token = $request->stripeToken;

        if (!$token) {
            return back()->withErrors('Payment token is missing!');
        }

        try {
            // Charge via Stripe
            $charge = Charge::create([
                "amount" => $session->cost * 100, // Stripe uses cents
                "currency" => "usd",
                "source" => $token,
                "description" => "Payment for Charging Session ID: " . $session->id,
            ]);

            // Save payment in database
            Payment::create([
                'user_id' => $session->user_id,
                'charging_session_id' => $session->id,
                'method' => 'stripe',
                'amount' => $session->cost,
                'status' => 'completed',
                'transaction_id' => $charge->id
            ]);

            // Update session payment status
            $session->payment_status = 'paid';
            $session->save();

            return redirect()->route('charging.show', $session->id)
                             ->with('success', 'Stripe Payment Successful!');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Show Cash on Delivery (COD) payment page
     */
    public function payWithCod($id)
    {
        $session = ChargingSession::with(['user', 'reservation.station'])->findOrFail($id);
        return view('payment.cod', compact('session'));
    }

    /**
     * Handle COD payment POST
     */
    public function codPost(Request $request, $id)
    {
        $session = ChargingSession::findOrFail($id);

        Payment::create([
            'user_id' => $session->user_id,
            'charging_session_id' => $session->id,
            'method' => 'cod',
            'amount' => $session->cost,
            'status' => 'pending', // COD pending until collected
            'transaction_id' => null,
        ]);

        $session->payment_status = 'pending';
        $session->save();

        return redirect()->route('charging.show', $session->id)
                         ->with('success', 'Cash on Delivery selected. Please pay when you arrive.');
    }
   
    
      /**
     * Show eSewa payment page
     */
    public function showEsewaPayment($sessionId)
    {
        // 1. Fetch charging session
        $session = ChargingSession::findOrFail($sessionId);

        $amount = $session->amount; // charging_sessions table मा amount हुनु पर्छ

        if (!$amount) {
            return redirect()->back()->with('error', 'Payment amount not found.');
        }

        // 2. Generate unique transaction id
        $transaction_id = 'TXN'.time().rand(1000,9999);

        // 3. Save initial payment record (pending)
        $payment = Payment::create([
            'user_id' => Auth::id(),
            'charging_session_id' => $session->id,
            'method' => 'esewa',
            'amount' => $amount,
            'status' => 'pending',
            'transaction_id' => $transaction_id
        ]);

        // 4. Send data to Blade view
        return view('user.esewa', [
            'amount' => $amount,
            'transaction_id' => $transaction_id
        ]);
    }

    /**
     * Verify eSewa payment (after form submission)
     */
    public function verifyEsewaPayment(Request $request)
    {
        $amt = $request->input('amt');
        $pid = $request->input('pid');
        $scd = $request->input('scd');
        $su  = $request->input('su');
        $fu  = $request->input('fu');

        // Normally, here you can verify payment via eSewa API
        // For testing, we assume payment success
        $payment = Payment::where('transaction_id', $pid)->firstOrFail();
        $payment->status = 'completed';
        $payment->save();

        return redirect($su);
    }

    /**
     * Payment success callback
     */
    public function paymentSuccess(Request $request)
    {
        return redirect()->route('charging.show')->with('success', 'Payment successful!');
    }

    /**
     * Payment failed callback
     */
    public function paymentFailure(Request $request)
    {
        return redirect()->route('charging.show')->with('error', 'Payment failed or cancelled.');
    }
}