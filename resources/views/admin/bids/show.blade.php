@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h1 class="mb-4 text-2xl font-bold">Bid Details</h1>

    <p><strong>ID:</strong> {{ $bid->id }}</p>
    <p><strong>Amount:</strong> {{ $bid->bid_amount }}</p>
    <p><strong>Product ID:</strong> {{ $bid->product_id }}</p>
    <p><strong>Buyer ID:</strong> {{ $bid->buyer_id }}</p>

    <a href="{{ route('admin.dashboard') }}" class="mt-4 btn btn-primary">Back to Dashboard</a>
</div>
@endsection
