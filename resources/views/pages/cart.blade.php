@extends('layouts.app')

@section('title', 'Your Cart')

@section('content')
<div class="container py-5">
    <h2 class="text-center mb-4">🛒 Your Shopping Cart</h2>

    @if(session('success'))
        <div class="alert alert-success text-center">{{ session('success') }}</div>
    @endif

    @if(empty($cart))
        <p class="text-center">Your cart is empty! <a href="{{ route('menu') }}">Go back to menu</a>.</p>
    @else
        <table class="table table-bordered text-center align-middle">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Flavor</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Total</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @php $total = 0; @endphp
                @foreach($cart as $id => $item)
                    @php $total += $item['price'] * $item['quantity']; @endphp
                    <tr>
                        <td><img src="{{ $item['image'] }}" width="60" alt="{{ $item['name'] }}"></td>
                        <td>{{ $item['name'] }}</td>
                        <td>PKR {{ number_format($item['price'], 2) }}</td>
                        <td>
                            <form method="POST" action="{{ route('cart.update') }}" class="d-inline">
                                @csrf
                                <input type="hidden" name="slug" value="{{ $id }}">
                                <button type="submit" name="action" value="decrease" class="btn btn-outline-secondary btn-sm">−</button>
                            </form>

                            <span class="mx-2">{{ $item['quantity'] }}</span>

                            <form method="POST" action="{{ route('cart.update') }}" class="d-inline">
                                @csrf
                                <input type="hidden" name="slug" value="{{ $id }}">
                                <button type="submit" name="action" value="increase" class="btn btn-outline-secondary btn-sm">+</button>
                            </form>
                        </td>
                        <td>PKR {{ number_format($item['price'] * $item['quantity'], 2) }}</td>
                        <td>
                            <form method="POST" action="{{ route('cart.remove') }}">
                                @csrf
                                <input type="hidden" name="slug" value="{{ $id }}">
                                <button class="btn btn-danger btn-sm">Remove</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                <tr>
                    <td colspan="4" class="text-end fw-bold">Grand Total</td>
                    <td colspan="2" class="fw-bold">PKR {{ number_format($total, 2) }}</td>
                </tr>
            </tbody>
        </table>

        <form method="POST" action="{{ route('cart.checkout') }}">
            @csrf
            <div class="text-center">
                <button type="submit" class="btn btn-success btn-lg">Proceed to Checkout</button>
            </div>
        </form>
    @endif
</div>
@endsection
