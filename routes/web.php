<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\FarmerController;
use App\Http\Controllers\BuyerController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;

use App\Http\Controllers\Admin\BidController as AdminBidController;
use App\Http\Controllers\BidController;
use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\Auth\RegistersController ;
use App\Http\Controllers\Admin\BidsController;
use App\Http\Controllers\Admin\DashboardController;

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



Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');



//Payment Section
use App\Http\Controllers\PaymentController;

Route::middleware(['auth'])->group(function () {
    Route::get('/pay', [PaymentController::class, 'showForm'])->name('payment.form');
    Route::post('/pay', [PaymentController::class, 'processPayment'])->name('payment.process');
});
//payment pdf downloader

Route::post('/payment', [PaymentController::class, 'processPayment'])->name('payment.process');
Route::get('/payment/{id}/download', [PaymentController::class, 'downloadReceipt'])->name('payment.download');

//admin pannel // 
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Admin\UserController;

// Admin routes group with authentication middleware
Route::prefix('admin')->name('admin.')->middleware('auth:admin')->group(function () {

    // Admin Dashboard route (after login)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Resource routes for Users, Products, Bids, and Payments
    Route::resource('users', UserController::class);


        Route::resource('products', \App\Http\Controllers\Admin\ProductController::class);

    

    
 
    Route::resource('bids', BidsController::class);
    Route::resource('payments', PaymentController::class); // Assuming you have a PaymentController for handling transactions
});

// Admin routes for login and register
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.submit');

    Route::get('/register', [RegistersController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [RegistersController::class, 'register'])->name('register.submit');
});


//message option

use App\Http\Controllers\CommunicationController;

Route::middleware(['auth'])->group(function () {
    Route::get('/communication', [CommunicationController::class, 'index'])->name('communication.index');
    Route::post('/communication', [CommunicationController::class, 'store'])->name('communication.store');
    Route::get('/communication/{user}', [CommunicationController::class, 'showConversation'])->name('communication.with');

});

//bidding history Show 
Route::get('/bidding-history', [ProductController::class, 'biddingHistory'])->name('products.biddingHistory');

//product view file 
Route::get('/buyer/product/{id}', [ProductController::class, 'buyerView'])->name('products.buyerView');
//bid store 
Route::get('/bid-store', [ProductController::class, 'bidStore'])->name('products.bidStore');

//bid store Download 
Route::get('/bid-store/{id}/download', [ProductController::class, 'downloadSingleBid'])->name('products.bidStore.singleDownload');
