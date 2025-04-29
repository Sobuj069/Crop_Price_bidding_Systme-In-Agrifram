{{-- resources/views/admin/login.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="d-flex vh-100 align-items-center justify-content-center bg-light">
  <div class="p-4 shadow-sm card" style="width: 100%; max-width: 400px;">
    <h2 class="mb-4 text-center card-title">Admin Login</h2>

    <form method="POST" action="{{ route('admin.login.submit') }}">
      @csrf

      <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input id="email" name="email" type="email" required
               class="form-control" placeholder="you@example.com">
      </div>

      <div class="mb-4">
        <label for="password" class="form-label">Password</label>
        <input id="password" name="password" type="password" required
               class="form-control" placeholder="••••••••">
      </div>

      <button type="submit" class="btn btn-primary w-100">
        Login as Admin
      </button>
    </form>
  </div>
</div>
@endsection