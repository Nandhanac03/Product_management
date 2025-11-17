
@extends('layout.admin')
@section('content')
<style>

.title {
    text-align: center;
    font-size: 28px;
    margin-top: 20px;
    color: #333;
}

.table-container {
    width: 90%;
    margin: 30px auto;
}

.styled-table {
    width: 100%;
    border-collapse: collapse;
    font-family: Arial;
    background: #fff;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.styled-table th {
    background: #4CAF50;
    color: #fff;
    padding: 12px;
    text-align: left;
}

.styled-table td {
    padding: 12px;
    border-bottom: 1px solid #ddd;
}

.styled-table tr:hover {
    background: #f1f1f1;
}

.actions {
    display: flex;
    gap: 10px;
}

.btn-edit {
    background: #2196F3;
    color: white;
    padding: 6px 12px;
    border-radius: 6px;
    text-decoration: none;
}

.btn-edit:hover {
    background: #0b7dda;
}

.btn-delete {
    background: #e91e63;
    color: white;
    padding: 6px 12px;
    border-radius: 6px;
    border: none;
    cursor: pointer;
}

.btn-delete:hover {
    background: #c2185b;
}

.filter-box {
    width: 90%;
    margin: 10px auto;
    padding: 15px;
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.filter-row {
    display: flex;
    gap: 10px;
    align-items: center;
}

.filter-input {
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 8px;
    font-size: 14px;
    flex: 1;
}

.btn-filter {
    padding: 10px 18px;
    background: #4CAF50;
    color: #fff;
    border: none;
    border-radius: 8px;
    cursor: pointer;
}

.btn-filter:hover {
    background: #45a049;
}

.btn-clear {
    padding: 10px 18px;
    background: #777;
    color: #fff;
    border-radius: 8px;
    text-decoration: none;
}

.btn-clear:hover {
    background: #555;
}

</style>

<h2 class="title">Product List</h2>

<form method="GET" action="{{ url('/products') }}" class="filter-box">

    <div class="filter-row">
        <input type="number" name="min_price" placeholder="Min Price"
               value="{{ request('min_price') }}" class="filter-input">

        <input type="number" name="max_price" placeholder="Max Price"
               value="{{ request('max_price') }}" class="filter-input">

        <select name="availability" class="filter-input">
            <option value="">-- Availability --</option>
            <option value="in" {{ request('availability') == 'in' ? 'selected' : '' }}>In Stock</option>
            <option value="out" {{ request('availability') == 'out' ? 'selected' : '' }}>Out of Stock</option>
        </select>

        <button type="submit" class="btn-filter">Filter</button>
        <a href="{{ url('/products') }}" class="btn-clear">Clear</a>
    </div>

</form>


<div class="table-container">
    <table class="styled-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Description</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($products as $product)
            <tr>
                <td>{{ $product->id }}</td>
                <td>{{ $product->name }}</td>
                <td>{{ $product->description }}</td>
                <td>{{ $product->price }}</td>
                <td>{{ $product->stock_quantity }}</td>

                <td class="actions">

                @if ($cartItems->count() > 0)
    <form action="{{ route('order.place') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-success">Place Order</button>
    </form>
@endif


                
                   <a href="{{ url('/products/'.$product->id.'/edit') }}" class="btn-edit">Edit</a>

<button type="button" class="btn-delete" onclick="confirmDelete({{ $product->id }})">
    Delete
</button>

<form id="delete-form-{{ $product->id }}" action="{{ url('/products/'.$product->id) }}" method="POST" style="display:none;">
    @csrf
    @method('DELETE')
</form>

                    <!-- <form action="{{ url('/products/'.$product->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button class="btn-delete" onclick="return confirm('Delete this product?')">
                            Delete
                        </button>
                    </form> -->
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection