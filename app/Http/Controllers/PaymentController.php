<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;
use Stripe\Stripe;
use Stripe\Charge;
use Barryvdh\DomPDF\Facade\Pdf;

class PaymentController extends Controller
{
    public function showForm()
    {
        return view('payment.form');
    }

    public function processPayment(Request $request)
    {
        $request->validate([
            'amount'       => 'required|numeric|min:0.5',
            'stripeToken'  => 'required',
            'product_id'   => 'required|exists:products,id',
            'user_id'      => 'required|exists:users,id',
        ]);

        Stripe::setApiKey(env('STRIPE_SECRET'));

        try {
            $charge = Charge::create([
                'amount'      => $request->amount * 100,
                'currency'    => 'usd',
                'description' => 'Payment from Laravel app',
                'source'      => $request->stripeToken,
            ]);

            $payment = Payment::create([
                'user_id'        => $request->input('user_id'),
                'product_id'     => $request->input('product_id'),
                'transaction_id' => $charge->id,
                'amount'         => $request->amount,
                'status'         => $charge->status,
            ]);

            // Flash both success message and payment_id
            return back()
                ->with('success', 'Payment successful!')
                ->with('payment_id', $payment->id);

        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function downloadReceipt($id)
    {
        $payment = Payment::findOrFail($id);

        // Render the receipt view to PDF
        $pdf = Pdf::loadView('payment.receipt', compact('payment'));

        // Stream download back to user
        return $pdf->download('payment_receipt_'.$payment->id.'.pdf');
    }
}