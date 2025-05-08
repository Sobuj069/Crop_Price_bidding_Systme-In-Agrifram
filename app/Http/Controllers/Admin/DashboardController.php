<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Product;
use App\Models\Bid;
use App\Models\Payment;
use App\Models\Message;

class DashboardController extends Controller
{
    public function index()
    {
        $users = User::all();
        $products = Product::all();
        $bids = Bid::all();
        $payments = Payment::all();

        $messages = Message::with(['sender', 'receiver'])->latest()->get();

        return view('admin.dashboard', compact('users', 'products', 'bids', 'payments', 'messages'));
    }

}
