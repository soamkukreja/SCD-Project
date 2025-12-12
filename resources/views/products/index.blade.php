@extends('partials.adminheader')

@section('title', 'Forestry Delight Products')

@section('content')
<header class="hero-section text-center">
  <div class="container py-5">
    <h1 class="display-5 fw-bold">Forestry Delight – Our Products 🌲</h1>
    <p class="lead">Eco-friendly, refreshing, nature-inspired treats.</p>
  </div>
</header>

<section class="py-5 bg-light">
  <div class="container">
    <h2 class="text-center mb-4">Items</h2>
    <div class="row g-4">

      @foreach($products as $p)
      <div class="col-md-4">
        <div class="card flavor-card h-100 text-center">
          <img src="{{ asset('images/products/'.$p->image) }}" class="card-img-top" alt="">
          <div class="card-body">
            <h5 class="card-title">{{ $p->name }}</h5>
            <p class="card-text">{{ Str::limit($p->description, 80) }}</p>
            <p class="text-success fw-bold">Rs {{ $p->price }}</p>
            <a href="{{ route('product.show', $p->slug) }}" class="btn btn-outline-dark btn-sm">Details</a>
          </div>
        </div>
      </div>
      @endforeach

    </div>
    <div class="mt-4">
      {{ $products->links() }}
    </div>
  </div>
</section>
@endsection
