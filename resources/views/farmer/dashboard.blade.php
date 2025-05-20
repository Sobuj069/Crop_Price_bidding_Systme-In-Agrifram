@extends('layouts.app')

@section('content')
<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container">
        <span class="navbar-brand">Welcome, {{ auth()->user()->name }}! You are logged in as a Farmer.</span>
    </div>
</nav>

<style>
    .sidebar {
        width: 250px;
        height: 100vh;
        background-color: #c8f7c5;
        padding: 20px;
        position: fixed;
        top: 56px;
        left: 0;
    }
    .sidebar a {
        display: block;
        color: black;
        padding: 10px;
        text-decoration: none;
        border-radius: 5px;
        transition: background 0.3s, color 0.3s;
    }
    .sidebar a:hover {
        background-color: #4caf50;
        color: white;
    }
    .sidebar .active {
        background-color: #4caf50;
        color: white;
    }
    .profile-img {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        margin-top: 20px;
    }
    .content {
        margin-left: 260px;
        margin-top: 56px;
        width: 100%;
        padding: 20px;
    }
</style>

<div class="d-flex">
    <div class="sidebar">
        <h4 class="mb-4">AgriFarm</h4>
        <a href="{{ route('farmer.dashboard') }}" class="active">📊 Farmer Dashboard</a>
        <a href="#">🏠 Home</a>
      
            <a class="dropdown-item" href="{{ route('communication.index') }}">
    💬 Messages
    @php
        use App\Models\Message;

        $unreadCount = 0;
        if (auth()->check()) {
            $unreadCount = Message::where('receiver_id', auth()->id())
                            ->where('is_read', false)
                            ->count();
        }
    @endphp

    @if($unreadCount > 0)
        <span class="badge bg-danger">{{ $unreadCount }}</span>
    @endif
</a>



        <a href="{{ route('products.index') }}">📦 Products</a>
    <a class="nav-link" href="{{ route('products.bidStore') }}">Bid Store</a>

        <a href="#">🛍️ Order</a>
        <a href="{{ route('payment.form') }}">💵 Payment</a>
        <a href="#">⚙️ Settings</a>
        <a href="{{ route('logout') }}"
           onclick="event.preventDefault();
                     document.getElementById('logout-form').submit();">
            <i class="fas fa-sign-out-alt me-2"></i> Logout
        </a>
    </div>

    <div class="content">
        <h2>👨‍🌾 Farmer Dashboard</h2>
        <a href="{{ route('products.create') }}" class="btn btn-success">➕ Add New Product</a>

        <h3 class="mt-4">📦 My Products</h3>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Image</th>
                    <th>Starting Price</th>
                    <th>Current Price</th>
                    <th>End Time</th>
                    <th>Quantity</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                    @php
                        $highestBid = $product->bids->sortByDesc('amount')->first();
                    @endphp
                    <tr>
                        <td>{{ $product->name }}</td>
                        <td>
                            @if($product->image_path)
                                <img src="{{ asset('storage/' . $product->image_path) }}" alt="Product Image" width="80" height="80">
                            @else
                                <span>No image</span>
                            @endif
                        </td>
                        <td>${{ $product->starting_price }}</td>
                        <td>${{ $product->current_price }}</td>
                        <td>{{ $product->end_time }}</td>
                        <td>{{ $product->description }}</td>
                        <td>
                            <a href="{{ route('products.show', $product->id) }}" class="btn btn-info">Bider List Show</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
