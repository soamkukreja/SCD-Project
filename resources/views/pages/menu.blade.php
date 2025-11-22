@extends('layouts.app')

@section('title', 'Our Ice Cream Menu')

@section('content')
<div class="container py-5">
  <h2 class="text-center mb-4">🍨 Our Delicious Flavors</h2>
  <div class="row g-4">
    @foreach($flavors as $flavor)
      <div class="col-md-4">
        <div class="card h-100 text-center shadow-sm">
          {{-- Correct image path --}}
          <img src="{{ asset('images/' . $flavor->image) }}" class="card-img-top" alt="{{ $flavor->name }}">
          
          <div class="card-body">
            <h5 class="card-title">{{ $flavor->name }}</h5>
            <p class="card-text">{{ $flavor->description }}</p>
            <p class="fw-bold">PKR {{ $flavor->price }}</p>

            {{-- Add to Cart --}}
            <form method="POST" action="{{ route('cart.add') }}">
              @csrf
              <input type="hidden" name="slug" value="{{ $flavor->slug }}">
              <input type="hidden" name="name" value="{{ $flavor->name }}">
              <input type="hidden" name="price" value="{{ $flavor->price }}">
              <input type="hidden" name="image" value="{{ $flavor->image }}">
              <button type="submit" class="btn btn-primary btn-sm mt-2">Add to Cart</button>
            </form>

            {{-- View Details --}}
            <a href="{{ route('product.show', $flavor->slug) }}" class="btn btn-outline-dark btn-sm mt-2">View Details</a>
          </div>
        </div>
      </div>
    @endforeach
  </div>
</div>
@endsection
