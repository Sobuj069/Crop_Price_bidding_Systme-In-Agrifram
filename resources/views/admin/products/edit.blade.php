@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h1>Edit Product</h1>
    <form action="{{ route('admin.products.update', $product->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3 form-group">
            <label for="name">Product Name</label>
            <input type="text" name="name" class="form-control" value="{{ $product->name }}">
        </div>
        <div class="mb-3 form-group">
            <label for="current_price">Price</label>
            <input type="number" name="current_price" class="form-control" value="{{ $product->current_price }}">
        </div>
        <div class="mb-3 form-group">
            <label for="farmer_id">Farmer ID</label>
            <input type="number" name="farmer_id" class="form-control" value="{{ $product->farmer_id }}">
        </div>
        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection