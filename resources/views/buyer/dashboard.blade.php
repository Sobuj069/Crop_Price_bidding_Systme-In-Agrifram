@extends('layouts.app')

@section('content')
<nav class="shadow-sm navbar navbar-expand-lg navbar-light bg-light">
    <div class="container d-flex justify-content-between">
        <span class="navbar-brand">Welcome, {{ auth()->user()->name }}! You are logged in as a Farmer.</span>

        <ul class="navbar-nav">
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                    📊 Dashboard
                </a>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="#">🏠 Home</a></li>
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

                    <li><a class="dropdown-item" href="{{ route('products.index') }}">📦 Products</a></li>
                   <li class="nav-item">
    <a class="dropdown-item" href="{{ route('products.bidStore') }}">Bid Store</a>
                   </li >
                    <li><a class="dropdown-item" href="#">🛍️ Order</a></li>
                    <li><a class="dropdown-item" href="{{ route('payment.form') }}">💵 Payment</a></li>
                    <li><a class="dropdown-item" href="#">⚙️ Settings</a></li>
                    <li>
                        <a class="dropdown-item text-danger" href="{{ route('logout') }}"
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="fas fa-sign-out-alt me-2"></i> Logout
                        </a>
                    </li>
                </ul>
            </li>
        </ul>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
            @csrf
        </form>
    </div>
</nav>

<div class="container mt-4">
    <h2>🛒 Buyer Dashboard</h2>
    <h3 class="mt-4">🔹 Available Products</h3>

    <div class="row g-4">
        @foreach($products as $product)
            @php
                $highestBid = $product->bids->sortByDesc('bid_amount')->first();
            @endphp
            <div class="col-12 col-sm-6 col-md-4">
                <div class="shadow-sm card h-100">
                    @if($product->image_path)
                        <img src="{{ asset('storage/' . $product->image_path) }}" class="card-img-top" alt="Product Image" style="height: 200px; object-fit: cover;">
                    @else
                        <img src="https://via.placeholder.com/200x200?text=No+Image" class="card-img-top" alt="No Image">
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">{{ $product->name }}</h5>
                        <p class="card-text">
                            <strong>Product ID:</strong> {{ $product->id }}<br>
                            <strong>Price:</strong> ${{ $product->current_price }}<br>
                            <strong>Ends At:</strong> {{ $product->end_time }}<br>
                            <strong>Quantity:</strong> {{ $product->description }}<br>
                            <strong>Total Bids:</strong> {{ $product->bids->count() }}<br>
                        </p>

                        <a href="{{ route('products.buyerView', $product->id) }}" class="btn btn-outline-info btn-sm">View Details</a>


                        <form action="{{ route('bids.store', $product->id) }}" method="POST">
                            @csrf
                            <input type="number" name="bid_amount" class="form-control" placeholder="Enter your bid" required>
                            <button type="submit" class="mt-2 btn btn-primary btn-sm">Place Bid</button>
                        </form>
                     
                    </div>
                    <div class="text-center card-footer">
                        <a href="{{ route('products.show', $product->id) }}" class="btn btn-info btn-sm">Bidder List</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    
</div>
@endsection

<!-- Bootstrap JS and FontAwesome -->






<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
