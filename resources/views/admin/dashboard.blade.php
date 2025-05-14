@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h1 class="mb-4 text-2xl font-bold">Admin Dashboard</h1>

    <p class="mb-5">Welcome to the Admin Dashboard. Below is an overview of Users, Products, Bids, and Transactions.</p>

    <!--massage seeen section-->
    <div class="p-6 bg-white shadow-md rounded-xl">
        <h2 class="mb-4 text-2xl font-semibold text-gray-800">All Messages</h2>
    
        <div class="overflow-x-auto">
            <table class="min-w-full border border-gray-300 divide-y divide-gray-200 rounded-lg">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-3 text-sm font-medium text-left text-gray-600">Sender</th>
                        <th class="px-4 py-3 text-sm font-medium text-left text-gray-600">Receiver</th>
                        <th class="px-4 py-3 text-sm font-medium text-left text-gray-600">Message</th>
                        <th class="px-4 py-3 text-sm font-medium text-left text-gray-600">Sent At</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach ($messages as $message)
                        <tr>
                            <td class="px-4 py-2 text-sm text-gray-700">
                                {{ $message->sender->name ?? 'N/A' }} 
                                <span class="text-xs text-gray-500">(ID: {{ $message->sender_id }})</span>
                            </td>
                            <td class="px-4 py-2 text-sm text-gray-700">
                                {{ $message->receiver->name ?? 'N/A' }} 
                                <span class="text-xs text-gray-500">(ID: {{ $message->receiver_id }})</span>
                            </td>
                            <td class="px-4 py-2 text-sm text-gray-700">{{ $message->message }}</td>
                            <td class="px-4 py-2 text-sm text-gray-500">{{ $message->created_at->format('Y-m-d H:i') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    

    <!-- All Users Section -->
    <h2 class="mb-3 text-xl font-semibold">All Users</h2>
    <table class="table mb-5 table-striped table-bordered">
        <thead class="thead-dark">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr>
                <td>{{ $user->id }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ ucfirst($user->role) }}</td>
                <td>
                    <a href="{{ route('admin.users.show', $user->id) }}" class="btn btn-info btn-sm">View</a>
                    <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this user?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- All Products Section -->
    <h2 class="mb-3 text-xl font-semibold">All Products</h2>
    <table class="table mb-5 table-striped table-bordered">
        <thead class="thead-dark">
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Price (tk)</th>
                <th>Farmer ID</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
            <tr>
                <td>{{ $product->id }}</td>
                <td>{{ $product->name }}</td>
                <td>{{ $product->current_price }}</td>
                <td>{{ $product->farmer_id }}</td>
                <td>
                    <a href="{{ route('admin.products.show', $product->id) }}" class="btn btn-info btn-sm">View</a>
                    <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this product?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- All Bids Section -->
    <h2 class="mb-3 text-xl font-semibold">All Bids</h2>
    <table class="table mb-5 table-striped table-bordered">
        <thead class="thead-dark">
            <tr>
                <th>ID</th>
                <th>Amount</th>
                <th>Product ID</th>
                <th>Buyer ID</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($bids as $bid)
            <tr>
                <td>{{ $bid->id }}</td>
                <td>{{ $bid->bid_amount }}</td>
                <td>{{ $bid->product_id }}</td>
                <td>{{ $bid->buyer_id }}</td>
                <td>
                    <a href="{{ route('admin.bids.show', $bid->id) }}" class="btn btn-info btn-sm">View</a>
                    <a href="{{ route('admin.bids.edit', $bid->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('admin.bids.destroy', $bid->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this bid?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- All Transactions Section -->
    <h2 class="mb-3 text-xl font-semibold">All Transactions</h2>
    <table class="table mb-5 table-striped table-bordered">
        <thead class="thead-dark">
            <tr>
                <th>ID</th>
                <th>User ID</th>
                    <th>User</th>
                <th>Transaction ID</th>
                <th>Amount (tk)</th>
                <th>Status</th>
                <th>Created At</th>
            </tr>
        </thead>
        <tbody>
            @foreach($payments as $payment)
            <tr>
                <td>{{ $payment->id }}</td>
               <td>{{ $payment->user_id }}</td>
                <td>{{ $payment->transaction_id }}</td>
                <td>{{ number_format($payment->amount, 2) }}</td>
                <td>{{ ucfirst($payment->status) }}</td>
                <td>{{ $payment->created_at ? $payment->created_at->format('d-m-Y H:i') : 'N/A' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

</div>
@endsection
