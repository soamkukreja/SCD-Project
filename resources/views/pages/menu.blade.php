@extends('layouts.app')

@section('title', 'Our Ice Cream Menu')

@section('content')
<div class="container py-5">

    {{-- 🔍 SEARCH BAR – TOP RIGHT --}}
    <div class="d-flex justify-content-end mb-4" style="position: relative;">
        <div style="width: 300px; position: relative;">
            <input type="text" id="search" class="form-control" placeholder="Search by Name or Category">

            <div id="searchResults"
                class="list-group position-absolute w-100 shadow"
                style="z-index: 1000; display:none;">
            </div>
        </div>
    </div>

    {{-- ⭐ ALL CATEGORY BUTTONS PINK --}}
    <div class="d-flex justify-content-center mb-4 flex-wrap">

        {{-- All Button --}}
        <a href="{{ route('menu') }}"
           class="btn m-2 flex-fill text-white"
           style="max-width:200px; background:#ff6b81; border:none;">
            All
        </a>

        {{-- Other Categories --}}
        @foreach($categories as $category)
            <a href="{{ route('menu.category', $category->slug) }}"
               class="btn m-2 flex-fill text-white"
               style="max-width:200px; background:#ff6b81; border:none;">
                {{ $category->name }}
            </a>
        @endforeach

    </div>

    {{-- Products --}}
    <h2 class="text-center mb-4">🍨 Our Delicious Flavors</h2>

    <div class="row g-4">
        @forelse($flavors as $flavor)
        <div class="col-md-4">
            <div class="card h-100 text-center shadow-sm">

                <img src="{{ asset($flavor->image) }}" class="card-img-top" alt="{{ $flavor->name }}">

                <div class="card-body">
                    <h5 class="card-title">{{ $flavor->name }}</h5>
                    <p class="card-text">{{ $flavor->description }}</p>
                    <p class="fw-bold">PKR {{ $flavor->price }}</p>

                    <form method="POST" action="{{ route('cart.add') }}">
                        @csrf
                        <input type="hidden" name="slug" value="{{ $flavor->slug }}">
                        <input type="hidden" name="name" value="{{ $flavor->name }}">
                        <input type="hidden" name="price" value="{{ $flavor->price }}">
                        <input type="hidden" name="image" value="{{ $flavor->image }}">
                        <button type="submit" class="btn btn-primary btn-sm mt-2">Add to Cart</button>
                    </form>

                    <a href="{{ route('product.show', $flavor->slug) }}" class="btn btn-outline-dark btn-sm mt-2">View Details</a>
                </div>

            </div>
        </div>
        @empty
            <h4 class="text-center text-muted">No products found in this category.</h4>
        @endforelse
    </div>

</div> <!-- end container -->

{{-- AJAX Script for Live Search --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    $('#search').on('keyup', function() {
        let query = $(this).val();

        if(query.length < 2) {
            $('#searchResults').hide();
            return;
        }

        $.ajax({
            url: "{{ route('products.search') }}",
            type: "GET",
            data: { query: query },
            success: function(data) {
                let results = '';

                if(data.length > 0) {
                    data.forEach(function(item) {
                        results += `
                            <a href="/product/${item.slug}" class="list-group-item list-group-item-action">
                                <strong>${item.name}</strong><br>
                                <small>${item.category}</small>
                            </a>
                        `;
                    });
                } else {
                    results = `<div class="list-group-item text-muted">No results found</div>`;
                }

                $('#searchResults').html(results).show();
            }
        });
    });

    $(document).click(function(e) {
        if(!$(e.target).closest('#search').length) {
            $('#searchResults').hide();
        }
    });
});
</script>

@endsection
