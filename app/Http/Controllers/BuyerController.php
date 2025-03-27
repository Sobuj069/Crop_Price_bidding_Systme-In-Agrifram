<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class BuyerController extends Controller
{
    public function index()
    {
        // Fetch products that are still available for bidding
        $products = Product::where('end_time', '>', now())->get();

        // Return the buyer dashboard view with the products
        return view('buyer.dashboard', compact('products'));
    }
}
