@extends('layouts.app')

@section('title', 'About - Frosty Delights')

@section('content')
<div class="container my-5">
  <div class="row align-items-center">
    
    <!-- Left Side: Image -->
    <div class="col-md-6 mb-4 mb-md-0 text-center">
      <img src="{{ asset('images/about-icecream.jpg') }}" alt="Frosty Delights Ice Cream" class="img-fluid rounded-4 shadow-sm">
    </div>

    <!-- Right Side: Text -->
    <div class="col-md-6">
      <h1 class="fw-bold mb-3 text-dark">About Frosty Delights</h1>
      <p class="lead text-secondary">
        At Frosty Delights, we believe that happiness comes in scoops! Our journey began with a simple dream —
        to craft ice creams that taste just as good as they look. Each batch is made with the freshest ingredients,
        pure dairy, and a dash of creativity.
      </p>
      <p class="text-secondary">
        From creamy classics to adventurous new flavors, every scoop is a celebration of quality and joy.
        Whether you’re enjoying a cup on a sunny day or sharing a cone with friends, Frosty Delights is here
        to make every moment a little sweeter.
      </p>
      <a href="{{ route('home') }}" class="btn btn-primary mt-3 px-4 py-2 rounded-pill">Back to Home</a>
    </div>
  </div>
</div>

<!-- Optional section below -->
<section class="py-5 text-center" style="background-color: #fde4ec;">
  <div class="container">
    <h2 class="fw-bold mb-3 text-dark">Why Choose Us?</h2>
    <p class="text-secondary mb-4">Here’s what makes Frosty Delights special</p>
    <div class="row">
      <div class="col-md-4 mb-4">
        <div class="p-4 bg-white shadow-sm rounded-4 h-100">
          <h5 class="fw-semibold text-danger">Fresh Ingredients</h5>
          <p class="text-secondary">We source locally and use only the best natural ingredients in every scoop.</p>
        </div>
      </div>
      <div class="col-md-4 mb-4">
        <div class="p-4 bg-white shadow-sm rounded-4 h-100">
          <h5 class="fw-semibold text-danger">Small Batch Quality</h5>
          <p class="text-secondary">Each flavor is crafted in small batches to ensure freshness and perfect texture.</p>
        </div>
      </div>
      <div class="col-md-4 mb-4">
        <div class="p-4 bg-white shadow-sm rounded-4 h-100">
          <h5 class="fw-semibold text-danger">Made with Love</h5>
          <p class="text-secondary">Every scoop is designed to spread happiness, one delightful bite at a time.</p>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
