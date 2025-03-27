<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Auth; // Ensure this is imported

class FarmerController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth'); // Ensures the user is logged in
    }

    public function index()
    {
        // Fetch products related to the logged-in farmer
        $products = Product::where('farmer_id', Auth::id())->get();  // Auth::id() will get the currently logged-in user's ID

        // Return the dashboard view with the products
        return view('farmer.dashboard', compact('products'));
    }
}
