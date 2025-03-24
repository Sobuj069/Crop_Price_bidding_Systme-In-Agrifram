<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Ensure this is imported

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
    }

    /**
     * Redirect users based on their role.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function redirectUser()
    {
        if (!Auth::check()) {
            return redirect('/');
        }

        $user = Auth::user(); // Corrected

        if ($user->role === 'farmer') {
            return redirect()->route('farmer.dashboard');
        } elseif ($user->role === 'buyer') {
            return redirect()->route('buyer.dashboard');
        }

        return redirect('/');
    }

    public function index()
    {
        return view('home');
    }
}
