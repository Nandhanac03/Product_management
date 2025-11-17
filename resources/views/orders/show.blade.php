@extends('layout.user')

@section('content')

<h2>Order Details (Order #{{ $order->id }})</h2>

<p><strong>Total Price:</strong> {{ $order->total_price }}</p>
<p><strong>Date:</strong> {{ $order->created_at->format('d-m-Y') }}</p>

<table border="1" width="80%" cellpadding="10">
    <tr>
        <th>Product</th>
        <th>Qty</th>
        <th>Price</th>
        <th>Total</th>
    </tr>

    @foreach ($order->items as $item)
    <tr>
        <td>{{ $item->product->name }}</td>
        <td>{{ $item->quantity }}</td>
        <td>{{ $item->price }}</td>
        <td>{{ $item->quantity * $item->price }}</td>
    </tr>
    @endforeach
</table>

@endsection
