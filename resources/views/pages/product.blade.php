@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="container py-5">
  <div class="row align-items-center">
    <div class="col-md-6 text-center">
    <img 
  src="{{ asset( Str::startsWith($product->image, 'images/') ? $product->image : 'images/' . $product->image ) }}" 
  class="img-fluid rounded shadow-sm" 
  alt="{{ $product->name }}">

    </div>

    <div class="col-md-6">
      <h2 class="fw-bold">{{ $product->name }}</h2>
      <p class="text-muted">{{ $product->description }}</p>
      <p class="fw-bold h5 mb-3">PKR {{ $product->price }}</p>

      {{-- Ingredients (optional) --}}
      @if(isset($product->ingredients) && is_array($product->ingredients))
        <h6>Ingredients:</h6>
        <ul>
          @foreach($product->ingredients as $ingredient)
            <li>{{ $ingredient }}</li>
          @endforeach
        </ul>
      @endif

      {{-- Add or Update Cart Form --}}
      <form method="POST" 
            action="{{ isset($cart[$product->slug]) ? route('cart.update') : route('cart.add') }}" 
            class="mt-3">
        @csrf
        <input type="hidden" name="slug" value="{{ $product->slug }}">
        <input type="hidden" name="name" value="{{ $product->name }}">
        <input type="hidden" name="price" value="{{ $product->price }}">
        <input type="hidden" name="image" value="{{ $product->image }}">

        {{-- Quantity --}}
        <div class="mb-3">
          <label for="quantity" class="form-label fw-semibold">Quantity:</label>
          <input 
            type="number" 
            name="quantity" 
            id="quantity" 
            class="form-control w-25" 
            value="{{ isset($cart[$product->slug]) ? $cart[$product->slug]['quantity'] : 1 }}" 
            min="1">
        </div>

        @if(isset($cart[$product->slug]))
          <button type="submit" class="btn btn-success btn-lg">Update Cart</button>
        @else
          <button type="submit" class="btn btn-primary btn-lg">Add to Cart</button>
        @endif
      </form>

      <a href="{{ route('menu') }}" class="btn btn-outline-secondary mt-3">← Back to Menu</a>
    </div>
  </div>
</div>
@endsection
