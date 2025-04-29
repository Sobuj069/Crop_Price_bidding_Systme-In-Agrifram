@extends('layouts.app')

@section('content')
<h4 class="mt-4 fw-semibold text-dark">📝 Bid List for: <span class="text-primary">{{ $product->name }}</span></h4>

@if(isset($recommendedBid))
    <div class="alert alert-info">
        💡 Recommended Bid: <strong>৳{{ number_format($recommendedBid, 2) }}</strong>
    </div>
@endif

@if($product->bids->count())
    @php
        $highestBidAmount = $product->bids->max('bid_amount');
    @endphp
    <div class="mt-3 table-responsive">
        <table class="table align-middle table-bordered table-hover">
            <thead class="text-center table-success">
                <tr>
                    <th scope="col">SL No</th>
                    <th scope="col">Bidder Info</th>
                    <th scope="col">Email</th>
                    <th scope="col">Bid Amount (৳)</th>
                    <th scope="col">Bid Time</th>
                </tr>
            </thead>
            <tbody>
                @foreach($product->bids as $index => $bid)
                    <tr @if($bid->bid_amount == $highestBidAmount) class="table-warning" @endif>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td>
                            <strong>ID:</strong> {{ $bid->user->id ?? 'N/A' }}<br>
                            <strong>Name:</strong> {{ $bid->user->name ?? 'N/A' }}
                        </td>
                        <td class="text-center">{{ $bid->user->email ?? 'N/A' }}</td>
                        <td class="text-center fw-bold text-success">
                            {{ number_format($bid->bid_amount, 2) }} ৳
                        </td>
                        <td class="text-center text-muted">
                            {{ $bid->created_at->format('d M Y, h:i A') }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@else
    <p class="mt-3 text-muted">No bids have been placed on this product yet.</p>
@endif
@endsection
