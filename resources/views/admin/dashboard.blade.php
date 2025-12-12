{{-- resources/views/admin/dashboard.blade.php --}}
@extends('partials.adminheader')

@section('title', 'Admin Dashboard')

@section('content')
<div class="container py-5">
    {{-- Admin Header --}}
    <div class="mb-5 text-center">
        <h1>Admin Dashboard</h1>
    </div>

    {{-- Buttons Section --}}
    <div class="d-flex justify-content-center gap-4 flex-wrap">

        {{-- Products Button --}}
        <a href="{{ route('admin.products.index') }}" 
           class="btn btn-primary btn-lg"
           style="width: 200px; height: 150px; font-size: 1.5rem;">
            Products
        </a>

        {{-- Orders Button --}}
        <a href="{{ route('admin.order.index') }}" 
           class="btn btn-success btn-lg"
           style="width: 200px; height: 150px; font-size: 1.5rem;">
            Orders
        </a>

        {{-- ⭐ NEW CATEGORY BUTTON --}}
        <a href="{{ route('admin.categories.index') }}" 
           class="btn btn-warning btn-lg"
           style="width: 200px; height: 150px; font-size: 1.5rem; color: #000; font-weight: bold;">
            Categories
        </a>

    </div>
</div>
@endsection
