@extends('layouts.app')

@section('title', 'Contact')

@section('content')
<div class="container py-5">
  <h2>Contact Us</h2>
  <p>Phone: +92 322-2333323</p>
  <p>Email: hello@frostydelights.com</p>

  <h5 class="mt-4">Send us a message</h5>
  <form method="post" action="#">
    @csrf
    <div class="mb-3">
      <label class="form-label">Name</label>
      <input class="form-control" type="text" name="name" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Email</label>
      <input class="form-control" type="email" name="email" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Message</label>
      <textarea class="form-control" name="message" rows="4" required></textarea>
    </div>
    <button class="btn btn-primary">Send</button>
  </form>
</div>
@endsection
