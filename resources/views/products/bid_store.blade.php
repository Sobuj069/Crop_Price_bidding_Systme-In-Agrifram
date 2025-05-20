@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Bid Store - Ended Bids</h2>

    @forelse($endedProducts as $product)
        <div class="mb-3 card">
            <div class="card-body">
                <h4>{{ $product->name }}</h4>
                <p><strong>Description:</strong> {{ $product->description }}</p>
                <p><strong>Farmer:</strong> {{ $product->farmer->name }}</p>
                <p><strong>Ended At:</strong> {{ $product->end_time }}</p>
                @if($product->highest_bid)
                    <p><strong>Winning Bid:</strong> ₹{{ $product->highest_bid->bid_amount }} by {{ $product->highest_bid->user->name }}</p>
                @else
                    <p><em>No bids placed on this product.</em></p>
                @endif
                <a href="{{ route('products.bidStore.singleDownload', $product->id) }}" class="mt-2 btn btn-sm btn-outline-success">Download PDF</a>

            </div>
        </div>
    @empty
        <p>No ended bids found.</p>
    @endforelse
</div>
@endsection
