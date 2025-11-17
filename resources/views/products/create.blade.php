@extends('layout.admin')
@section('content')


<style>

body {
    font-family: Arial, sans-serif;
    background: #f4f6f9;
    margin: 0;
    padding: 0;
}

.title {
    text-align: center;
    margin-top: 30px;
    font-size: 28px;
    font-weight: bold;
    color: #333;
}

.form-container {
    width: 400px;
    margin: 30px auto;
    background: #fff;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.input-field {
    width: 100%;
    padding: 12px;
    margin: 10px 0;
    border: 1px solid #ccc;
    border-radius: 8px;
    font-size: 15px;
}

.textarea-field {
    height: 100px;
    resize: none;
}

.btn {
    width: 100%;
    padding: 12px;
    background: #4CAF50;
    border: none;
    color: #fff;
    font-size: 18px;
    border-radius: 8px;
    cursor: pointer;
    margin-top: 10px;
}

.btn:hover {
    background: #45a049;
}



</style>

<h2 class="title">Add Product</h2>

<div class="form-container">
    <form action="/products" method="POST">
        @csrf

        <input type="text" name="name" placeholder="Name" class="input-field">

        <textarea name="description" placeholder="Description" class="input-field textarea-field"></textarea>

        <input type="number" name="price" placeholder="Price" class="input-field">

        <input type="number" name="stock_quantity" placeholder="Stock" class="input-field">

        <button type="submit" class="btn">Save</button>
    </form>
</div>
@endsection