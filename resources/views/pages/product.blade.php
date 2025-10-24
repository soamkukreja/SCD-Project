@extends('layouts.app')

@section('title', $product['name'])

@section('content')
<div class="container py-5">
  <div class="row align-items-center">
    <div class="col-md-6 text-center">
      <img src="{{ $product['image'] }}" class="img-fluid rounded shadow-sm" alt="{{ $product['name'] }}">
    </div>

    <div class="col-md-6">
      <h2 class="fw-bold">{{ $product['name'] }}</h2>
      <p class="text-muted">{{ $product['description'] }}</p>
      <p class="fw-bold h5 mb-3">PKR {{ $product['price'] }}</p>

      <h6>Ingredients:</h6>
      <ul>
        @foreach($product['ingredients'] as $ingredient)
          <li>{{ $ingredient }}</li>
        @endforeach
      </ul>

      {{-- 🍦 Add to Cart Button --}}
      <form method="POST" action="{{ route('cart.add') }}" class="mt-3">
        @csrf
        <input type="hidden" name="slug" value="{{ $product['slug'] }}">
        <input type="hidden" name="name" value="{{ $product['name'] }}">
        <input type="hidden" name="price" value="{{ $product['price'] }}">
        <input type="hidden" name="image" value="{{ $product['image'] }}">
        <button type="submit" class="btn btn-primary btn-lg">Order Now</button>
      </form>

      <a href="{{ route('menu') }}" class="btn btn-outline-secondary mt-3">← Back to Menu</a>
    </div>
  </div>
</div>
@endsection
