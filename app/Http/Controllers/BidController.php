<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bid;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class BidController extends Controller
{
    public function store(Request $request, $productId)
    {
       
        $request->validate([
            'bid_amount' => 'required|numeric|min:1',
        ]);
    
        // Find product
        $product = Product::findOrFail($productId);
    
        if ($request->bid_amount <= $product->current_price) {
            return redirect()->back()->with('error', 'Bid must be higher than the current price.');
        }
    
        DB::beginTransaction();
        try {
            // Create the new bid
            $bid = Bid::create([
                'product_id' => $product->id,
                'buyer_id' => Auth::id(),
                'bid_amount' => $request->bid_amount,
            ]);
    
            // Update the product price
            $product->update([
                'current_price' => $request->bid_amount,
            ]);
    
            // Commit the transaction
            DB::commit();
    
            return redirect()->back()->with('success', 'Bid placed successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }
    
}
