@extends('layouts.app')

@section('content')
<div class="container">
    <h2>User Details</h2>
    <div class="p-4 mt-4 card">
        <p><strong>ID:</strong> {{ $user->id }}</p>
        <p><strong>Name:</strong> {{ $user->name }}</p>
        <p><strong>Email:</strong> {{ $user->email }}</p>
        <p><strong>Role:</strong> {{ $user->role }}</p>
        <a href="{{ route('admin.users.index') }}" class="mt-3 btn btn-secondary">Back</a>
    </div>
</div>
@endsection