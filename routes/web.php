<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\FarmerController;
use App\Http\Controllers\BuyerController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\BidController;


// Home page
Route::get('/', function () {
    return view('welcome');
});

Route::get('/admin', function () {
    return view('welcome');
});
// Authentication routes with email verification
Auth::routes(['verify' => true]);

// Custom registration routes
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// Redirect users after login based on their role
Route::get('/home', [HomeController::class, 'redirectUser'])->middleware(['auth', 'verified'])->name('home');

// Role-based dashboards (Only apply 'role' middleware here)
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/farmer/dashboard', [FarmerController::class, 'index'])
        ->middleware(App\Http\Middleware\RoleMiddleware::class.':farmer')  // Use full class path if necessary
        ->name('farmer.dashboard');

    Route::get('/buyer/dashboard', [BuyerController::class, 'index'])
        ->middleware(\App\Http\Middleware\RoleMiddleware::class.':buyer')  // Use full class path if necessary
        ->name('buyer.dashboard');
});



// Product and bidding system routes

// Product and bidding system routes
Route::middleware(['auth'])->group(function () {
    // Display all available products
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');

    // Routes for Farmers to create and manage products
    Route::middleware(['auth'])->group(function () {
        Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
        Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    });

    // Routes for Buyers to place bids
    Route::middleware('auth')->group(function () {
        Route::post('/products/{product}/bid', [BidController::class, 'store'])->name('bids.store');
    });
});

Route::post('/products/{product}/close-auction', [ProductController::class, 'closeAuction'])->middleware('auth')->name('products.closeAuction');


Route::get('/products/{id}', [ProductController::class, 'shows'])->name('products.show');




//Payment Section
use App\Http\Controllers\PaymentController;

Route::middleware(['auth'])->group(function () {
    Route::get('/pay', [PaymentController::class, 'showForm'])->name('payment.form');
    Route::post('/pay', [PaymentController::class, 'processPayment'])->name('payment.process');
});
Route::get('/payment/{productId}', [PaymentController::class, 'showForm'])->name('payment.form');
