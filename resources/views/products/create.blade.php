@extends('layouts.app')

@section('title', 'Admin – Products')

@section('content')
<div class="container py-4">

  <div class="d-flex justify-content-between mb-3">
    <h2>Products</h2>
    <a href="{{ route('admin.products.create') }}" class="btn btn-success">Add New</a>
  </div>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <table class="table table-striped">
    <thead class="table-light">
      <tr>
        <th>ID</th><th>Image</th><th>Name</th><th>Price</th><th>Stock</th><th>Actions</th>
      </tr>
    </thead>

    <tbody>
      @foreach($products as $p)
      <tr>
        <td>{{ $p->id }}</td>
        <td><img src="{{ asset('images/products/'.$p->image) }}" width="60"></td>
        <td>{{ $p->name }}</td>
        <td>{{ $p->price }}</td>
        <td>{{ $p->stock }}</td>
        <td>
          <a href="{{ route('admin.products.edit', $p) }}" class="btn btn-sm btn-primary">Edit</a>

          <form action="{{ route('admin.products.destroy', $p) }}" method="POST" style="display:inline;">
            @csrf @method('DELETE')
            <button class="btn btn-sm btn-danger">Delete</button>
          </form>
        </td>
      </tr>
      @endforeach
    </tbody>

  </table>

  {{ $products->links() }}

</div>
@endsection
