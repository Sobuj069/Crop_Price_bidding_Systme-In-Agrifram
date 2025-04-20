@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Available Products</h2>
    <table class="table">
        <thead>
            <tr>
                <th>Product</th>
                <th>Farmer</th>
                <th>Current Price</th>
                <th>End Time</th>
                <th>Quantity</th>
                <th>Bid</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($products as $product)
            <tr>
                <td>{{ $product->name }}</td>
                <td>{{ $product->farmer ? $product->farmer->name : 'Unknown Farmer' }}</td>
                <td>${{ $product->current_price }}</td>
                <td>{{ $product->end_time }}</td>
                <td>{{ $product->description }}</td>
                <td>
                    @if(auth()->check() && auth()->user()->role == 'buyer')
                        <form action="{{ route('bids.store', $product->id) }}" method="POST">
                            @csrf
                            <input type="number" name="bid_amount" required>
                            <button type="submit">Bid</button>
                        </form>
                    @endif
                </td>
                
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
