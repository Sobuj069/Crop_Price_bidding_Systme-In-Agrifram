@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">🔹 Available Products</h2>

    <div class="row g-4">
        @foreach ($products as $product)
            <div class="col-12 col-sm-6 col-md-4">
                <div class="shadow-sm card h-100">
                    @if($product->image_path)
                        <img src="{{ asset('storage/' . $product->image_path) }}" class="card-img-top" style="height: 200px; object-fit: cover;" alt="Product Image">
                    @else
                        <img src="https://via.placeholder.com/200x200?text=No+Image" class="card-img-top" alt="No Image">
                    @endif

                    <div class="card-body">
                        <h5 class="card-title">{{ $product->name }}</h5>
                        <p class="card-text">
                            <strong>Farmer:</strong> {{ $product->farmer->name ?? 'Unknown' }}<br>
                            <strong>Price:</strong> ${{ $product->current_price }}<br>
                            <strong>Ends At:</strong> {{ $product->end_time }}<br>
                            <strong>Quantity:</strong> {{ $product->description }}
                        </p>
                    </div>

                    <div class="text-center card-footer">
                        <a href="{{ route('products.show', $product->id) }}" class="btn btn-info btn-sm">View Bidders</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
