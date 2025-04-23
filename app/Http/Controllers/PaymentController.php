<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;
use Stripe\Stripe;
use Stripe\Charge;
use Stripe\Customer;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    public function showForm()
    {
        return view('payment.form');

    }


    public function processPayment(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
            'stripeToken' => 'required',
            'product_id' => 'required|exists:products,id', // validate product ID
            'user_id' => 'required|exists:users,id',        // ensure user exists
        ]);
    
        Stripe::setApiKey(env('STRIPE_SECRET'));
    
        try {
            $charge = Charge::create([
                'amount' => $request->amount * 100, // Stripe uses cents
                'currency' => 'usd',
                'description' => 'Payment from Laravel app',
                'source' => $request->stripeToken,
            ]);
    
            $payment = Payment::create([
                'user_id' => $request->input('user_id'),
                'product_id' => $request->input('product_id'),
                'transaction_id' => $charge->id,
                'amount' => $request->amount,
                'status' => $charge->status,
            ]);
    
            return back()->with('success', 'Payment successful!');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
    
}
