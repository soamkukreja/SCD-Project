@extends('partials.adminheader') 

@section('title', 'All Orders')

@section('content')
<div class="container py-5">

    <h2 class="mb-4">All Customer Orders</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Customer Name</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Total Price</th>
                <th>Status</th>
                <th>Order Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($orders as $order)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $order->customer_name }}</td>
                    <td>{{ $order->customer_phone }}</td>
                    <td>{{ $order->customer_address }}</td>
                    <td>Rs {{ $order->total_price }}</td>
                    <td>
                        @if($order->status === 'pending')
                            <span class="badge bg-warning text-dark">Pending</span>
                        @else
                            <span class="badge bg-success">Delivered</span>
                        @endif
                    </td>
                    <td>{{ \Carbon\Carbon::parse($order->created_at)->format('d M Y') }}</td>
                    <td>
                        @if($order->status === 'pending')
                            <form action="{{ route('admin.order.updateStatus', $order->id) }}" method="POST" class="d-inline">
                                @csrf
                                <input type="hidden" name="status" value="delivered">
                                <button type="submit" class="btn btn-sm btn-success">Mark Delivered</button>
                            </form>
                        @else
                            <form action="{{ route('admin.order.updateStatus', $order->id) }}" method="POST" class="d-inline">
                                @csrf
                                <input type="hidden" name="status" value="pending">
                                <button type="submit" class="btn btn-sm btn-warning">Mark Pending</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">No Orders Found</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>
@endsection
