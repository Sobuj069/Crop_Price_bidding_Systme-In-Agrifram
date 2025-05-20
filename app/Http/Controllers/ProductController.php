<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('farmer')->get();
        return view('products.index', compact('products'));
    }

    public function create()
    {
        if (Auth::user()->role !== 'farmer') {
            return redirect()->route('products.index')->with('error', 'Only farmers can add products.');
        }
        return view('products.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'starting_price' => 'required|numeric|min:1',
            'end_time' => 'required|date|after:now',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if (Auth::user()->role !== 'farmer') {
            return redirect()->route('products.index')->with('error', 'Only farmers can add products.');
        }

        $product = new Product();
        $product->farmer_id = Auth::user()->id;
        $product->name = $request->name;
        $product->description = $request->description;
        $product->starting_price = $request->starting_price;
        $product->current_price = $request->starting_price;
        $product->end_time = $request->end_time;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
            $product->image_path = $imagePath;
        }

        $product->save();

        return redirect()->route('products.index')->with('success', 'Product listed successfully.');
    }

    public function show($id)
    {
        $product = Product::with('bids.user')->findOrFail($id);
    
        $highestBid = $product->bids->sortByDesc('bid_amount')->first();
    
        $recommendedBid = $highestBid
            ? round($highestBid->bid_amount + ($highestBid->bid_amount * 0.05), 2) // 5% increase
            : round($product->starting_price, 2);
    
        return view('products.show', compact('product', 'highestBid', 'recommendedBid'));
    }
    

    public function edit($id)
    {
        $product = Product::find($id);

        if (!$product || Auth::user()->id !== $product->farmer_id) {
            return redirect()->route('products.index')->with('error', 'Unauthorized access.');
        }

        return view('products.edit', compact('product'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'starting_price' => 'required|numeric|min:1',
            'end_time' => 'required|date|after:now',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $product = Product::find($id);

        if (!$product || Auth::user()->id !== $product->farmer_id) {
            return redirect()->route('products.index')->with('error', 'Unauthorized access.');
        }

        $product->name = $request->name;
        $product->description = $request->description;
        $product->starting_price = $request->starting_price;
        $product->end_time = $request->end_time;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
            $product->image_path = $imagePath;
        }

        $product->save();

        return redirect()->route('products.index')->with('success', 'Product updated successfully!');
    }

    public function destroy($id)
    {
        $product = Product::find($id);

        if (!$product || Auth::user()->id !== $product->farmer_id) {
            return redirect()->route('products.index')->with('error', 'Unauthorized access.');
        }

        $product->delete();

        return redirect()->route('products.index')->with('success', 'Product deleted successfully!');
    }

    public function shows($id)
    {
        $product = Product::with('bids.user')->findOrFail($id);

        $highestBid = null;
        $recommendedBid = round($product->starting_price, 2);
    
        if (now()->greaterThanOrEqualTo($product->end_time)) {
            // Bidding ended – get the highest bidder
            $highestBid = $product->bids->sortByDesc('bid_amount')->first();
        } else {
            // Bidding still active – suggest a bid
            $currentHighest = $product->bids->sortByDesc('bid_amount')->first();
            if ($currentHighest) {
                $recommendedBid = round($currentHighest->bid_amount + ($currentHighest->bid_amount * 0.05), 2);
            }
        }
    
        return view('products.show', compact('product', 'highestBid', 'recommendedBid'));
    }

    public function biddingHistory()
    {
    $histories = \App\Models\BiddingHistory::with(['product', 'winner'])->get();

    return view('products.bidding_history', compact('histories'));
    }

   
public function buyerView($id)
{
    $product = Product::with('bids.user')->findOrFail($id);
    $highestBid = $product->bids->sortByDesc('bid_amount')->first();
    
    $recommendedBid = $highestBid
        ? round($highestBid->bid_amount + ($highestBid->bid_amount * 0.05), 2)
        : round($product->starting_price, 2);

    return view('products.product_info', compact('product', 'highestBid', 'recommendedBid'));
}
//bid Store 
public function bidStore()
{
    // Fetch products whose bidding has ended
    $endedProducts = Product::with(['bids.user', 'farmer'])
        ->where('end_time', '<=', now())
        ->get();

    // Get highest bid for each product
    $endedProducts = $endedProducts->map(function ($product) {
        $highestBid = $product->bids->sortByDesc('bid_amount')->first();
        $product->highest_bid = $highestBid;
        return $product;
    });

    return view('products.bid_store', compact('endedProducts'));
}

public function downloadSingleBid($id)
{
    $product = Product::with(['bids.user', 'farmer'])->findOrFail($id);

    if (now()->lessThan($product->end_time)) {
        return redirect()->back()->with('error', 'Bidding not ended yet for this product.');
    }

    $highestBid = $product->bids->sortByDesc('bid_amount')->first();
    $product->highest_bid = $highestBid;

    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('products.single_bid_pdf', compact('product'));

    return $pdf->download("BidDetails_{$product->id}.pdf");
}


}
