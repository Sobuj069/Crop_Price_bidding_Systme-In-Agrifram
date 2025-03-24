@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Farmer Dashboard</h1>
        <p>Welcome, {{ auth()->user()->name }}! You are logged in as a Farmer.</p>
    </div>
@endsection
