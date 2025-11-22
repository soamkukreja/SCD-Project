@extends('layouts.app')

@section('title', 'Admin Login')

@section('content')
<div class="d-flex justify-content-center align-items-center" style="min-height: 80vh;">
    <div class="login-box" style="background:white;padding:30px;width:350px;border-radius:15px;box-shadow:0 0 20px rgba(0,0,0,0.1);">
        <h3 class="text-center mb-3">Admin Login</h3>

        {{-- Display Error Message --}}
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <form action="{{ route('login.submit') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" placeholder="Enter email" required>
            </div>

            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" placeholder="Enter password" required>
            </div>

            <button class="btn btn-pink w-100">Login</button>
        </form>
    </div>
</div>
@endsection
