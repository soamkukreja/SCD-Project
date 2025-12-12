@extends('partials.adminheader')

@section('title', 'Edit Product')

@section('content')
<div class="container py-5">

    <h1 class="h3 mb-4">Edit Product</h1>

    {{-- Display Validation Errors --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Whoops!</strong> There were some problems with your input.
            <ul class="mt-2 mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Edit Product Form --}}
    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- Product Name --}}
        <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input type="text" name="name" id="name" class="form-control" placeholder="Product Name"
                value="{{ old('name', $product->name) }}">
        </div>

        {{-- Product Description --}}
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea name="description" id="description" class="form-control" placeholder="Product Description">{{ old('description', $product->description) }}</textarea>
        </div>

        {{-- Price & Stock --}}
        <div class="row mb-3">
            <div class="col-md-6">
                <label for="price" class="form-label">Price</label>
                <input type="number" step="0.01" name="price" id="price" class="form-control" placeholder="0.00"
                    value="{{ old('price', $product->price) }}">
            </div>
            <div class="col-md-6">
                <label for="stock" class="form-label">Stock</label>
                <input type="number" name="stock" id="stock" class="form-control" placeholder="0"
                    value="{{ old('stock', $product->stock) }}">
            </div>
        </div>

        {{-- Category --}}
        <div class="mb-3">
            <label for="category" class="form-label">Category (Flavor)</label>
            <input type="text" name="category" id="category" class="form-control" placeholder="e.g., Vanilla, Chocolate" value="{{ old('category', $product->category) }}">
        </div>

        {{-- Image Upload with Preview --}}
        <div class="mb-3">
            <label for="image" class="form-label">Image</label>
            <input type="file" name="image" id="image" class="form-control">
            
            {{-- IMAGE PREVIEW --}}
            <img id="previewImage" 
                 src="{{ $product->image ? asset($product->image) : '' }}" 
                 alt="Preview" class="img-fluid mt-2" style="max-width:200px; display: {{ $product->image ? 'block' : 'none' }};">
        </div>

        {{-- Featured Checkbox --}}
        <div class="form-check mb-4">
            <input type="checkbox" name="featured" id="featured" class="form-check-input"
                {{ old('featured', $product->featured) ? 'checked' : '' }}>
            <label for="featured" class="form-check-label">Featured Product</label>
        </div>

        {{-- Form Buttons --}}
        <div class="d-flex justify-content-between">
            <button type="submit" class="btn btn-primary">Update Product</button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Cancel</a>
        </div>

    </form>

</div>

{{-- IMAGE PREVIEW SCRIPT --}}
<script>
document.getElementById('image').addEventListener('change', function(e) {
    const file = e.target.files[0];
    const preview = document.getElementById('previewImage');

    if(file) {
        const reader = new FileReader();
        reader.onload = function(event) {
            preview.src = event.target.result;
            preview.style.display = 'block';
        }
        reader.readAsDataURL(file);
    } else {
        preview.src = '{{ $product->image ? asset($product->image) : '' }}';
        preview.style.display = '{{ $product->image ? 'block' : 'none' }}';
    }
});
</script>

@endsection
