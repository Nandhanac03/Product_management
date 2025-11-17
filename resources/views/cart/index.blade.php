@extends('layout.user')

@section('content')

<h2>Your Cart</h2>

@if ($cartItems->count() == 0)
    <p>No items in cart.</p>
@endif

<table border="1" width="80%" cellpadding="10">
    <tr>
        <th>Product</th>
        <th>Qty</th>
        <th>Price</th>
        <th>Total</th>
        <th>Action</th>
    </tr>

    @foreach($cartItems as $item)
    <tr>
        <td>{{ $item->product->name }}</td>

        <td>
          <form action="{{ route('cart.update', $item->id) }}" method="POST">
    @csrf
    <input type="number" name="quantity" value="{{ $item->quantity }}" min="1">
    <button type="submit">Update</button>
</form>

        </td>

       <td>{{ $item->product->price }}</td>
<td>{{ $item->product->price * $item->quantity }}</td>


        <td>
            <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit">Remove</button>
            </form>
        </td>

        
    </tr>
    

    @endforeach

</table>


@if ($cartItems->count() > 0)
    <br>
    <form action="{{ route('orders.place') }}" method="POST">
        @csrf
        <button class="btn btn-success">Place Order</button>
    </form>
@endif
@endsection
