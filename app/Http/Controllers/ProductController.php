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
        return view('products.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'starting_price' => 'required|numeric|min:1',
            'end_time' => 'required|date|after:now'
        ]);

        Product::create([
            'farmer_id' => Auth::id(),
            'name' => $request->name,
            'description' => $request->description,
            'starting_price' => $request->starting_price,
            'current_price' => $request->starting_price,
            'end_time' => $request->end_time
        ]);

        return redirect()->route('products.index')->with('success', 'Product listed successfully.');
    }
}
