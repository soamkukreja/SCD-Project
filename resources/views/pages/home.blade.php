@extends('layouts.app')

@section('title', 'Home')

@section('content')
<header class="hero-section text-center">
    <div class="container py-5">
        <h1 class="display-5 fw-bold">Cool Treats, Warm Smiles 🍦</h1>
        <p class="lead">Handcrafted ice cream made with love and fresh ingredients.</p>
        <a href="{{ route('menu') }}" class="btn btn-primary btn-lg">Explore Menu</a>
    </div>
</header>

<section class="py-5 bg-white">
    <div class="container">
        <h2 class="text-center mb-4">Frosty Faves</h2>
        <div class="row g-4">
            @forelse($featured as $f)
                <div class="col-md-4">
                    <div class="card flavor-card h-100 text-center">
                        <img src="{{ asset(\Illuminate\Support\Str::startsWith($f->image, 'images/') ? $f->image : 'images/' . $f->image) }}" 
                             class="card-img-top" 
                             alt="{{ $f->name }}">
                        <div class="card-body">
                            <h5 class="card-title">{{ $f->name }}</h5>
                            <p class="card-text">{{ $f->description }}</p>
                            <a href="{{ route('product.show', $f->slug) }}" 
                               class="btn btn-sm btn-outline-dark">More Details</a>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-center">No featured products available.</p>
            @endforelse
        </div>
    </div>
</section>
@endsection
