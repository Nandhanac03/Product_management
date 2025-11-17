@extends('layout.user')
@section('content')

<h2>Your Cart</h2>

@if($cartItems->count() == 0)
    <p>Your cart is empty.</p>
@else
<table class="styled-table">
    <thead>
        <tr>
            <th>Product</th>
            <th>Qty</th>
            <th>Price</th>
            <th>Total</th>
            <th>Remove</th>
        </tr>
    </thead>
    <tbody>
        @foreach($cartItems as $item)
        <tr>
            <td>{{ $item->product->name }}</td>

            <td>{{ $item->quantity }}</td>

            <td>₹{{ $item->product->price }}</td>

            <td>₹{{ $item->product->price * $item->quantity }}</td>

            <td>
                <form action="{{ url('/cart/remove/'.$item->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button class="btn-delete">X</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<form action="{{ route('order.place') }}" method="POST">
    @csrf
    <button class="btn btn-success">Place Order</button>
</form>

@endif

@endsection
