@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h1>Edit Bid</h1>
    <form action="{{ route('admin.bids.update', $bid->id) }}" method="POST">
        @csrf @method('PUT')

        <div class="mb-3">
            <label for="amount" class="form-label">Amount</label>
            <input type="number" name="amount" id="amount" class="form-control" value="{{ $bid->bid_amount}}" required>
        </div>

        <div class="mb-3">
            <label for="product_id" class="form-label">Product ID</label>
            <input type="number" name="product_id" id="product_id" class="form-control" value="{{ $bid->product_id }}" required>
        </div>

        <div class="mb-3">
            <label for="user_id" class="form-label">Buyer ID</label>
            <input type="number" name="user_id" id="user_id" class="form-control" value="{{ $bid->buyer_id }}" required>
        </div>

        <button type="submit" class="btn btn-primary">Update Bid</button>
        <a href="{{ route('admin.bids.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection