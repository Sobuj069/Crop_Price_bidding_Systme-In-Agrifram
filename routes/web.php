<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\FarmerController;
use App\Http\Controllers\BuyerController;
use App\Http\Controllers\HomeController;

// Home page
Route::get('/', function () {
    return view('welcome');
});

// Authentication routes with email verification
Auth::routes(['verify' => true]);

// Custom registration routes
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// Role-based dashboards (Only apply 'role' middleware here)
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/farmer/dashboard', [FarmerController::class, 'index'])
        ->middleware(App\Http\Middleware\RoleMiddleware::class.':farmer')  // Use full class path if necessary
        ->name('farmer.dashboard');

    Route::get('/buyer/dashboard', [BuyerController::class, 'index'])
        ->middleware(\App\Http\Middleware\RoleMiddleware::class.':buyer')  // Use full class path if necessary
        ->name('buyer.dashboard');
});


// Redirect users after login based on their role
Route::get('/home', [HomeController::class, 'redirectUser'])->middleware(['auth', 'verified'])->name('home');
