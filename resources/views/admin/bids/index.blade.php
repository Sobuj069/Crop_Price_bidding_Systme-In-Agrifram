@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h1>All Bids</h1>
    <table class="table table-bordered">
        <thead><tr><th>ID</th><th>Amount</th><th>Product ID</th><th>Buyer ID</th><th>Actions</th></tr></thead>
        <tbody>
            @foreach ($bids as $bid)
            <tr>
                <td>{{ $bid->id }}</td>
                <td>{{ $bid->bid_amount}}</td>
                <td>{{ $bid->product_id }}</td>
                <td>{{ $bid->buyer_id}}</td>
                <td>
                    <a href="{{ route('admin.bids.show', $bid->id) }}" class="btn btn-info btn-sm">View</a>
                    <a href="{{ route('admin.bids.edit', $bid->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('admin.bids.destroy', $bid->id) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Delete this bid?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>