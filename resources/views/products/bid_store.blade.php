@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="mb-4 row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2 class="fw-bold" style="color: #3A5b22;">Ended Bids</h2>
                <div class="text-muted">
                    <i class="fas fa-gavel me-2"></i>Bid Store
                </div>
            </div>
            <hr style="border-top: 2px solid #3A5b22; opacity: 0.2;">
        </div>
    </div>

    @forelse($endedProducts as $product)
        <div class="mb-4 row">
            <div class="col-12">
                <div class="shadow-sm card" style="border-left: 4px solid #3A5b22;">
                    <div class="p-0 card-body">
                        <div class="row g-0">
                            <!-- Image Column -->
                            <div class="col-md-3">
                                <div class="p-3 h-100 d-flex align-items-center justify-content-center" style="background-color: rgba(58, 91, 34, 0.05);">
                                    @if($product->image_path)
                                  <img src="{{ asset('storage/' . $product->image_path) }}"
                                                       alt="{{ $product->name }}"
                                           class="rounded img-fluid"
                                            style="max-height: 200px; object-fit: contain;">

                                    @else
                                        <div class="p-4 text-center text-muted">
                                            <i class="mb-2 fas fa-image fa-3x" style="color: #3A5b22;"></i>
                                            <p>No image available</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            
                            <!-- Content Column -->
                            <div class="p-4 col-md-6">
                                <h4 class="mb-3 card-title fw-semibold" style="color: #3A5b22;">{{ $product->name }}</h4>
                                <p class="mb-3 card-text text-muted">{{ $product->description }}</p>
                                
                                <div class="flex-wrap gap-4 mb-3 d-flex">
                                    <div>
                                        <span class="text-muted">
                                            <i class="fas fa-user-tie me-2"></i>Farmer:
                                        </span>
                                        <span class="fw-medium">{{ $product->farmer->name }}</span>
                                    </div>
                                    <div>
                                        <span class="text-muted">
                                            <i class="far fa-clock me-2"></i>Ended:
                                        </span>
                                        <span class="fw-medium">{{ \Carbon\Carbon::parse($product->end_time)->format('M d, Y h:i A') }}</span>
                                    </div>
                                </div>

                                @if($product->highest_bid)
                                    <div class="px-3 py-2 mb-0" style="background-color: rgba(58, 91, 34, 0.1); border-left: 3px solid #3A5b22;">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-trophy me-3" style="color: #3A5b22;"></i>
                                            <div>
                                                <strong style="color: #3A5b22;">Winning Bid:</strong> 
                                                <span style="color: #3A5b22;">₹{{ number_format($product->highest_bid->bid_amount, 2) }}</span> 
                                                by {{ $product->highest_bid->user->name }}
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <div class="px-3 py-2 mb-0 alert alert-secondary">
                                        <i class="fas fa-info-circle me-2"></i>No bids placed on this product
                                    </div>
                                @endif
                            </div>
                            
                            <!-- Action Column -->
                            <div class="p-4 col-md-3 d-flex align-items-center justify-content-center" style="background-color: rgba(58, 91, 34, 0.03);">
                                <a href="{{ route('products.bidStore.singleDownload', $product->id) }}" 
                                   class="btn d-flex align-items-center w-100 justify-content-center" 
                                   style="background-color: #3A5b22; color: white; max-width: 200px;">
                                    <i class="fas fa-file-pdf me-2"></i> Download PDF
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="row">
            <div class="col-12">
                <div class="shadow-sm card">
                    <div class="p-5 text-center card-body">
                        <i class="mb-4 fas fa-box-open fa-3x" style="color: #3A5b22;"></i>
                        <h4 class="mb-3" style="color: #3A5b22;">No ended bids found</h4>
                        <p class="text-muted">There are currently no completed bids to display</p>
                    </div>
                </div>
            </div>
        </div>
    @endforelse
</div>
@endsection

@push('styles')
<style>
    .card {
        border-radius: 0.5rem;
        transition: transform 0.2s ease-in-out;
        border: 1px solid rgba(0,0,0,0.1);
        overflow: hidden;
    }
    
    .card:hover {
        transform: translateY(-3px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    
    .card-title {
        font-size: 1.25rem;
    }
    
    .btn {
        transition: all 0.2s ease;
    }
    
    .btn:hover {
        background-color: #2d491b !important;
        color: white !important;
    }
    
    .img-placeholder {
        width: 100%;
        height: 200px;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: #f8f9fa;
        color: #6c757d;
    }
</style>
@endpush