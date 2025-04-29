<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Bid;
use App\Models\Product;
use App\Models\User;

class BidsController extends Controller
{
    // Display all bids
    public function index()
    {
        $bids = Bid::with(['product', 'user'])->get(); // Eager loading product and user
        return view('admin.bids.index', compact('bids'));
    }

    // Show a specific bid
    public function show(string $id)
    {
        $bid = Bid::with(['product', 'user'])->findOrFail($id);
        return view('admin.bids.show', compact('bid'));
    }

    // Show form to edit a bid
    public function edit(string $id)
    {
        $bid = Bid::findOrFail($id);
        $products = Product::all();
        $users = User::all();
        return view('admin.bids.edit', compact('bid', 'products', 'users'));
    }

    // Update a bid
    public function update(Request $request, string $id)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0',
            'product_id' => 'required|exists:products,id',
            'user_id' => 'required|exists:users,id',
        ]);

        $bid = Bid::findOrFail($id);
        $bid->update($request->only(['amount', 'product_id', 'user_id']));

        return redirect()->route('admin.bids.index')->with('success', 'Bid updated successfully.');
    }

    // Delete a bid
    public function destroy(string $id)
    {
        $bid = Bid::findOrFail($id);
        $bid->delete();

        return redirect()->route('admin.bids.index')->with('success', 'Bid deleted successfully.');
    }

    // Show form to create a new bid
    public function create()
    {
        $products = Product::all();
        $users = User::all();
        return view('admin.bids.create', compact('products', 'users'));
    }

    // Store new bid
    public function store(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0',
            'product_id' => 'required|exists:products,id',
            'user_id' => 'required|exists:users,id',
        ]);

        Bid::create($request->only(['amount', 'product_id', 'user_id']));

        return redirect()->route('admin.bids.index')->with('success', 'Bid created successfully.');
    }
}