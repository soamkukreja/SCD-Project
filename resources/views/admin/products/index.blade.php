@extends('layouts.app')

@section('title', 'Admin Products')

@section('content')
<div class="container py-5">

    {{-- Header, Add Button & Logout --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3">Product List</h1>
        <div>
            <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
                Add New Product
            </a>
            <a href="{{ route('logout') }}" class="btn btn-danger">
                Logout
            </a>
        </div>
    </div>

    {{-- Success Message --}}
    @if ($message = session('success'))
        <div class="alert alert-success">
            {{ $message }}
        </div>
    @endif

    {{-- Products Table --}}
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Price (Rs)</th>
                    <th>Stock</th>
                    <th>Featured</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                    <tr>
                        <td>
                            @if($product->image)
                                <img 
                                    src="{{ asset( Str::startsWith($product->image, 'images/') ? $product->image : 'images/' . $product->image ) }}" 
                                    alt="{{ $product->name }}" 
                                    class="img-thumbnail" 
                                    width="60"
                                >
                            @endif
                        </td>
                        <td>{{ $product->name }}</td>
                        <td>{{ number_format($product->price, 2) }}</td>
                        <td>{{ $product->stock }}</td>
                        <td>
                            @if($product->featured)
                                <span class="badge bg-success">Yes</span>
                            @else
                                <span class="badge bg-secondary">No</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">No products found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection
