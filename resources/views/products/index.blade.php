@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4 text-dark">Available Products</h2>

    <div class="row g-4">
        @foreach ($products as $product)
            <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                <div class="overflow-hidden transition-all border-0 rounded-lg shadow-sm card h-100 hover-shadow-lg">
                    <!-- Product Image with Badge -->
                    <div class="position-relative">
                        @if($product->image_path)
                            <img src="{{ asset('storage/' . $product->image_path) }}" class="card-img-top" style="height: 180px; object-fit: cover;" alt="{{ $product->name }}">
                        @else
                            <img src="https://via.placeholder.com/300x180?text=No+Image" class="card-img-top" style="height: 180px; object-fit: cover;" alt="No Image">
                        @endif
                        
                        @if($product->discount > 0)
                            <span class="badge bg-danger position-absolute top-2 end-2">
                                -{{ $product->discount }}%
                            </span>
                        @endif
                    </div>

                    <!-- Card Body -->
                    <div class="card-body d-flex flex-column">
                        <!-- Product Name -->
                        <h5 class="mb-2 card-title text-dark">{{ Str::limit($product->name, 40) }}</h5>
                        
                      
                        
                        <!-- Price -->
                        <div class="mb-2">
                            @if($product->discount > 0)
                                <span class="text-muted text-decoration-line-through me-2">${{ number_format($product->original_price, 2) }}</span>
                            @endif
                            <span class="h5 text-green">${{ number_format($product->current_price, 2) }}</span>
                        </div>
                        
                        <!-- Time Remaining -->
                        <div class="mb-3 d-flex align-items-center">
                            <i class="far fa-clock text-warning me-2"></i>
                            <small class="text-muted">
                                Ends: {{ \Carbon\Carbon::parse($product->end_time)->diffForHumans() }}
                            </small>
                        </div>
                        
                        <!-- Description -->
                        <p class="card-text text-secondary small flex-grow-1">
                            {{ Str::limit($product->description, 90) }}
                        </p>
                        
                        <!-- View Button -->
                        <div class="mt-auto d-grid">
                            <a href="{{ route('products.buyerView', $product->id) }}" class="text-white btn btn-green rounded-pill">
                                <i class="fas fa-eye me-1"></i> View Details
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

<style>
    :root {
        --green: #3A5B22;
        --green-light: #4B7A2B;
    }
    
    .text-green {
        color: var(--green) !important;
    }
    
    .btn-green {
        background-color: var(--green);
        border-color: var(--green);
    }
    
    .btn-green:hover {
        background-color: var(--green-light);
        border-color: var(--green-light);
    }
    
    .hover-shadow-lg {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .hover-shadow-lg:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
    }
    .rounded-lg {
        border-radius: 12px !important;
    }
    .card-title {
        font-weight: 600;
    }
</style>
@endsection