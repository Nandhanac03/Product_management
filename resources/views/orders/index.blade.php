@extends('layout.user')

@section('content')

<h2>Your Orders</h2>

<table border="1" width="80%" cellpadding="10">
    <tr>
        <th>Order ID</th>
        <th>Total Price</th>
        <th>Date</th>
        <th>View</th>
    </tr>

    @foreach ($orders as $order)
    <tr>
        <td>{{ $order->id }}</td>
        <td>{{ $order->total_price }}</td>
        <td>{{ $order->created_at->format('d-m-Y') }}</td>
        <td>
            <a href="{{ route('orders.show', $order->id) }}">View Details</a>
        </td>
    </tr>
    @endforeach
</table>

@endsection
