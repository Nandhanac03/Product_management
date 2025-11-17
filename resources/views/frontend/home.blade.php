@extends('layout.user')

@section('content')

<style>
/* Page Title */
.title {
    text-align: center;
    font-size: 32px;
    margin: 20px 0;
    font-weight: bold;
    color: #333;
}

/* Grid layout */
.product-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 20px;
    padding: 20px;
}

/* Product Card */
.product-card {
    background: #fff;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    transition: 0.3s ease;
}

.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 6px 18px rgba(0,0,0,0.15);
}

/* Product name */
.product-card h3 {
    margin: 0 0 10px;
    font-size: 22px;
    color: #333;
}

/* Price */
.product-card strong {
    font-size: 20px;
    color: #4CAF50;
}

/* Add to Cart Button */
.btn-primary {
    width: 100%;
    padding: 10px;
    background: #2196F3;
    color: #fff;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    cursor: pointer;
    margin-top: 12px;
    transition: 0.3s;
}

.btn-primary:hover {
    background: #0b7dda;
}

/* Out of stock badge */
.out-of-stock {
    display: inline-block;
    background: #e74c3c;
    color: #fff;
    padding: 8px 12px;
    border-radius: 8px;
    margin-top: 10px;
}
</style>


<h2 class="title">Available Products</h2>

<div class="product-grid">
    @foreach($products as $product)
        <div class="product-card">
            <h3>{{ $product->name }}</h3>
            <p>{{ $product->description }}</p>
            <p><strong>₹{{ $product->price }}</strong></p>

            @if ($product->stock_quantity > 0)
                <form action="{{ url('/cart/add/'.$product->id) }}" method="POST">
                    @csrf
                    <button class="btn-primary">Add to Cart</button>
                </form>
            @else
                <span class="out-of-stock">Out of Stock</span>
            @endif
        </div>
    @endforeach
</div>

@endsection
