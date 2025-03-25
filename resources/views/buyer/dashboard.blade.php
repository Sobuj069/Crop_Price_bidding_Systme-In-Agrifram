@extends('layouts.app')

@section('content')
<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container">
        <span class="navbar-brand">Welcome, {{ auth()->user()->name }}! You are logged in as a Buyer.</span>
    </div>
</nav>

<style>
    .sidebar {
        width: 250px;
        height: 100vh;
        background-color: #c8f7c5;
        padding: 20px;
        position: fixed;
        top: 56px;
        left: 0;
    }
    .sidebar a {
        display: block;
        color: black;
        padding: 10px;
        text-decoration: none;
        border-radius: 5px;
        transition: background 0.3s, color 0.3s;
    }
    .sidebar a:hover {
        background-color: #4caf50;
        color: white;
    }
    .sidebar .active {
        background-color: #4caf50;
        color: white;
    }
    .profile-img {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        margin-top: 20px;
    }
    .content {
        margin-left: 260px;
        margin-top: 56px;
        width: 100%;
        padding: 20px;
    }
 

</style>

<div class="d-flex">
    <div class="sidebar">
        <h4 class="mb-4">AgriFarm</h4>
        <a href="#" class="active"><i class="fas fa-chart-line me-2"></i> Dashboard</a>
        <a href="#"><i class="fas fa-home me-2"></i> Home</a>
        <a href="#"><i class="fas fa-gavel me-2"></i> My Bid</a>
        <a href="#"><i class="fas fa-box me-2"></i> Products</a>
        <a href="#"><i class="fas fa-history me-2"></i> Bidding History</a>
        <a href="#"><i class="fas fa-shopping-cart me-2"></i> Order</a>
        <a href="#"><i class="fas fa-credit-card me-2"></i> Payment</a>
        <a href="#"><i class="fas fa-cog me-2"></i> Setting</a>
        <a  href="{{ route('logout') }}"
        onclick="event.preventDefault();
                  document.getElementById('logout-form').submit();"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
        
    </div>
    <div class="content">
        <h2>Dashboard Content</h2>
    </div>
</div>
@endsection

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
