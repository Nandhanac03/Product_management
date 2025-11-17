@extends('layout.user')
@section('content')

<h2>Your Orders</h2>

@if($orders->count() == 0)
    <p>No orders found.</p>
@else
<table class="styled-table">
    <thead>
        <tr>
            <th>Order ID</th>
            <th>Total Price</th>
            <th>Date</th>
            <th>Details</th>
        </tr>
    </thead>

    <tbody>
        @foreach($orders as $order)
        <tr>
            <td>#{{ $order->id }}</td>
            <td>₹{{ $order->total_price }}</td>
            <td>{{ $order->created_at->format('d-m-Y') }}</td>
            <td>
                <a href="{{ url('/orders/'.$order->id) }}" class="btn-edit">
                    View
                </a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endif

@endsection
