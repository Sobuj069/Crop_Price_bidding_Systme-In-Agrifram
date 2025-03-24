@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Buyer Dashboard</h1>
        <p>Welcome, {{ auth()->user()->name }}! You are logged in as a Buyer.</p>
    </div>
@endsection
