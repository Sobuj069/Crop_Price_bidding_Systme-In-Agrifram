@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-md-6">
            @if($product->image_path)
                <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}" class="rounded shadow img-fluid">
            @else
                <img src="https://via.placeholder.com/400x300?text=No+Image" class="rounded shadow img-fluid" alt="No Image">
            @endif
        </div>
        <div class="col-md-6">
            <h2 class="mb-3">{{ $product->name }}</h2>
            <p><strong>Product ID:</strong> {{ $product->id }}</p>
            <p><strong>Description:</strong> {{ $product->description }}</p>
            <p><strong>Starting Price:</strong> ${{ $product->starting_price }}</p>
            <p><strong>Current Price:</strong> ${{ $product->current_price }}</p>
            <p><strong>Ends At:</strong> {{ \Carbon\Carbon::parse($product->end_time)->format('d M Y, h:i A') }}</p>
            <p><strong>Total Bids:</strong> {{ $product->bids->count() }}</p>
            <p><strong>Recommended Bid:</strong> ${{ $recommendedBid }}</p>

            @if(now()->lessThan($product->end_time))
                @if(auth()->check() && auth()->user()->role === 'buyer')
                    <form action="{{ route('bids.store', $product->id) }}" method="POST" class="mt-3">
                        @csrf
                        <div class="mb-3">
                            <label for="bid_amount" class="form-label">Your Bid Amount ($):</label>
                            <input type="number" step="0.01" name="bid_amount" class="form-control" required placeholder="Enter your bid">
                        </div>
                        <button type="submit" class="btn btn-success">Place Bid</button>
                    </form>
                @else
                    <div class="mt-3 alert alert-info">
                        Only buyers can place bids.
                    </div>
                @endif
            @else
                <div class="mt-3 alert alert-warning">
                    Bidding has ended.
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
