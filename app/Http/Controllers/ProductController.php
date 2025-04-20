<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    /**
     * Display a listing of the products.
     */
    public function index()
    {
        $products = Product::with('farmer')->get();
        return view('products.index', compact('products'));
    }

    /**
     * Show the form for creating a new product.
     */
    public function create()
    {
        if (Auth::user()->role !== 'farmer') {
            return redirect()->route('products.index')->with('error', 'Only farmers can add products.');
        }
        return view('products.create');
    }

    /**
     * Store a newly created product.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'starting_price' => 'required|numeric|min:1',
            'end_time' => 'required|date|after:now'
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
        $product->save();

        return redirect()->route('products.index')->with('success', 'Product listed successfully.');
    }

    /**
     * Display the specified product.
     */
    public function show($id)
    {
        $product = Product::with('farmer')->find($id);

        if (!$product) {
            return redirect()->route('products.index')->with('error', 'Product not found.');
        }

        return view('products.show', compact('product'));
    }

    /**
     * Show the form for editing a product.
     */
    public function edit($id)
    {
        $product = Product::find($id);

        if (!$product || Auth::user()->id !== $product->farmer_id) {
            return redirect()->route('products.index')->with('error', 'Unauthorized access.');
        }

        return view('products.edit', compact('product'));
    }

    /**
     * Update the product in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'starting_price' => 'required|numeric|min:1',
            'end_time' => 'required|date|after:now'
        ]);

        $product = Product::find($id);

        if (!$product || Auth::user()->id !== $product->farmer_id) {
            return redirect()->route('products.index')->with('error', 'Unauthorized access.');
        }

        $product->update([
            'name' => $request->name,
            'description' => $request->description,
            'starting_price' => $request->starting_price,
            'end_time' => $request->end_time
        ]);

        return redirect()->route('products.index')->with('success', 'Product updated successfully!');
    }

    /**
     * Remove the product from storage.
     */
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
        // Eager load bids with user info, sorted by bid_amount in descending order
        $product = Product::with(['bids' => function ($query) {
            $query->with('user')->orderBy('bid_amount', 'desc');
        }])->findOrFail($id);
        
        // The first bid in the sorted list is the highest bid
        $highestBid = $product->bids->first(); // Because it's already sorted
        
        // Pass the product and the highest bid to the view
        return view('products.show', compact('product', 'highestBid'));
    }
    
    

}
