@extends('layouts.app')

@section('content')
<style>
    :root {
        --primary-color: #4CAF50;
        --primary-light: #C8E6C9;
        --primary-dark: #388E3C;
        --secondary-color: #FF9800;
        --dark-color: #263238;
        --light-color: #f5f5f5;
        --danger-color: #f44336;
        --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }
    
    .dashboard-container {
        display: grid;
        grid-template-columns: 280px 1fr;
        min-height: 100vh;
    }
    
    /* Sidebar Styles */
    .sidebar {
        background: white;
        box-shadow: var(--shadow);
        padding: 20px 0;
        position: sticky;
        top: 0;
        height: 100vh;
        z-index: 1000;
    }
    
    .sidebar-header {
        padding: 0 20px 20px;
        border-bottom: 1px solid #eee;
        margin-bottom: 20px;
    }
    
    .sidebar-header h3 {
        color: var(--primary-dark);
        font-weight: 700;
    }
    
    .sidebar-menu {
        padding: 0 15px;
    }
    
    .sidebar-menu a {
        display: flex;
        align-items: center;
        padding: 12px 15px;
        margin-bottom: 5px;
        color: var(--dark-color);
        text-decoration: none;
        border-radius: 8px;
        transition: all 0.3s ease;
    }
    
    .sidebar-menu a:hover, .sidebar-menu a.active {
        background-color: var(--primary-light);
        color: var(--primary-dark);
    }
    
    .sidebar-menu a i {
        margin-right: 10px;
        width: 24px;
        text-align: center;
    }
    
    .badge-notification {
        margin-left: auto;
        background-color: var(--danger-color);
    }
    
    .user-profile {
        display: flex;
        align-items: center;
        padding: 20px;
        margin-top: auto;
        border-top: 1px solid #eee;
    }
    
    .user-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background-color: var(--primary-light);
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 10px;
        color: var(--primary-dark);
        font-weight: bold;
    }
    
    /* Main Content Styles */
    .main-content {
        background-color: #f9f9f9;
        padding: 30px;
    }
    
    .dashboard-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
    }
    
    .dashboard-title h1 {
        color: var(--dark-color);
        font-weight: 700;
        margin-bottom: 5px;
    }
    
    .dashboard-title p {
        color: #666;
    }
    
    .btn-primary-custom {
        background-color: var(--primary-color);
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.3s;
    }
    
    .btn-primary-custom:hover {
        background-color: var(--primary-dark);
        transform: translateY(-2px);
        box-shadow: var(--shadow);
    }
    
    /* Products Table */
    .products-table {
        background: white;
        border-radius: 10px;
        box-shadow: var(--shadow);
        overflow: hidden;
    }
    
    .table-header {
        padding: 20px;
        border-bottom: 1px solid #eee;
    }
    
    .table-responsive {
        overflow-x: auto;
    }
    
    table {
        width: 100%;
        border-collapse: collapse;
    }
    
    th, td {
        padding: 15px 20px;
        text-align: left;
        border-bottom: 1px solid #eee;
    }
    
    th {
        background-color: var(--primary-light);
        color: var(--primary-dark);
        font-weight: 600;
    }
    
    tr:hover {
        background-color: #f5f5f5;
    }
    
    .product-image {
        width: 60px;
        height: 60px;
        border-radius: 8px;
        object-fit: cover;
    }
    
    .status-badge {
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }
    
    .status-active {
        background-color: #E8F5E9;
        color: var(--primary-dark);
    }
    
    .status-pending {
        background-color: #FFF8E1;
        color: var(--secondary-color);
    }
    
    .action-btn {
        padding: 8px 12px;
        border-radius: 6px;
        font-size: 14px;
        margin-right: 5px;
        transition: all 0.3s;
    }
    
    .action-btn:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow);
    }
    
    .btn-view {
        background-color: var(--primary-light);
        color: var(--primary-dark);
    }
    
    .btn-edit {
        background-color: #E3F2FD;
        color: #1976D2;
    }
    
    /* Stats Cards */
    .stats-container {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }
    
    .stat-card {
        background: white;
        border-radius: 10px;
        padding: 20px;
        box-shadow: var(--shadow);
        display: flex;
        align-items: center;
    }
    
    .stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 15px;
        font-size: 20px;
    }
    
    .icon-green {
        background-color: #E8F5E9;
        color: var(--primary-dark);
    }
    
    .icon-orange {
        background-color: #FFF3E0;
        color: var(--secondary-color);
    }
    
    .icon-blue {
        background-color: #E3F2FD;
        color: #1976D2;
    }
    
    .stat-info h3 {
        margin: 0;
        font-size: 24px;
        color: var(--dark-color);
    }
    
    .stat-info p {
        margin: 5px 0 0;
        color: #666;
        font-size: 14px;
    }
</style>

<div class="dashboard-container">
    <!-- Sidebar -->
    <div class="sidebar d-flex flex-column">
        <div class="sidebar-header">
            <h3>AgriFarm</h3>
        </div>
        
        <div class="sidebar-menu flex-grow-1">
            <a href="{{ route('farmer.dashboard') }}" class="active">
                <i class="fas fa-chart-line"></i> Dashboard
            </a>
            <a href="#">
                <i class="fas fa-home"></i> Home
            </a>
            <a href="{{ route('communication.index') }}">
                <i class="fas fa-comments"></i> Messages
                @php
                    use App\Models\Message;
                    $unreadCount = auth()->check() ? Message::where('receiver_id', auth()->id())->where('is_read', false)->count() : 0;
                @endphp
                @if($unreadCount > 0)
                    <span class="badge badge-notification">{{ $unreadCount }}</span>
                @endif
            </a>
            <a href="{{ route('products.index') }}">
                <i class="fas fa-box-open"></i> Products
            </a>
            <a href="{{ route('products.bidStore') }}">
                <i class="fas fa-gavel"></i> Bid Store
            </a>
            <a href="#">
                <i class="fas fa-shopping-cart"></i> Orders
            </a>
            <a href="{{ route('payment.form') }}">
                <i class="fas fa-money-bill-wave"></i> Payments
            </a>
            <a href="#">
                <i class="fas fa-cog"></i> Settings
            </a>
              <a class="dropdown-item text-danger" href="{{ route('logout') }}"
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="fas fa-sign-out-alt me-2"></i> Logout
                        </a>
        </div>
        
        <div class="user-profile">
            <div class="user-avatar">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div>
                <div class="fw-bold">{{ auth()->user()->name }}</div>
                <small class="text-muted">Farmer</small>
            </div>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="main-content">
        <div class="dashboard-header">
            <div class="dashboard-title">
                <h1>Welcome back, {{ auth()->user()->name }}!</h1>
                <p>Here's what's happening with your farm today</p>
            </div>
            <a href="{{ route('products.create') }}" class="btn btn-primary-custom">
                <i class="fas fa-plus me-2"></i> Add New Product
            </a>
        </div>
        
        <!-- Stats Cards -->
        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-icon icon-green">
                    <i class="fas fa-box"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $products->count() }}</h3>
                    <p>Active Products</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon icon-orange">
                    <i class="fas fa-hand-holding-usd"></i>
                </div>
                <div class="stat-info">
                    <h3>${{ number_format($products->sum('current_price'), 2) }}</h3>
                    <p>Total Value</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon icon-blue">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ $totalBids ?? 0 }}</h3>
                    <p>Total Bids</p>
                </div>
            </div>
        </div>
        
        <!-- Products Table -->
        <div class="products-table">
            <div class="table-header">
                <h3>My Products</h3>
            </div>
            
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Starting Price</th>
                            <th>Current Price</th>
                            <th>Bids</th>
                            <th>End Time</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                            @php
                                $highestBid = $product->bids->sortByDesc('amount')->first();
                                $bidCount = $product->bids->count();
                                $isActive = strtotime($product->end_time) > time();
                            @endphp
                            <tr>
                                <td>
                                    <div style="display: flex; align-items: center;">
                                        @if($product->image_path)
                                            <img src="{{ asset('storage/' . $product->image_path) }}" class="product-image" alt="{{ $product->name }}">
                                        @else
                                            <div style="width: 60px; height: 60px; background: #eee; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                                <i class="fas fa-box-open" style="color: #999;"></i>
                                            </div>
                                        @endif
                                        <div style="margin-left: 15px;">
                                            <strong>{{ $product->name }}</strong><br>
                                            <small>{{ $product->description }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>${{ number_format($product->starting_price, 2) }}</td>
                                <td>${{ number_format($product->current_price, 2) }}</td>
                                <td>{{ $bidCount }}</td>
                                <td>{{ date('M d, Y H:i', strtotime($product->end_time)) }}</td>
                                <td>
                                    <span class="status-badge {{ $isActive ? 'status-active' : 'status-pending' }}">
                                        {{ $isActive ? 'Active' : 'Ended' }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('products.show', $product->id) }}" class="action-btn btn-view">
                                        <i class="fas fa-users me-1"></i> Bidders
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
@endsection