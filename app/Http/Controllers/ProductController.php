<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\CartItem;

class ProductController extends Controller
{
    //
     public function index(Request $request)
{
    $query = Product::query();

    if ($request->min_price) {
        $query->where('price', '>=', $request->min_price);
    }

    if ($request->max_price) {
        $query->where('price', '<=', $request->max_price);
    }

    if ($request->availability == 'in') {
        $query->where('stock_quantity', '>', 0);
    } elseif ($request->availability == 'out') {
        $query->where('stock_quantity', '=', 0);
    }

    $products = $query->get();

    // 👉 Fetch cart items for the logged-in user
    $cartItems = CartItem::where('user_id', auth()->id())->get();

    return view('products.index', compact('products', 'cartItems'));
}


public function editPanel($id)
{
    $products = Product::all();
    $product = Product::find($id);

    return view('products.product-edit-panel', compact('products', 'product'));
}


    // Admin – Add form
    public function create()
    {
        return view('products.create');
    }

    // Admin – Store product
    public function store(Request $request)
    {
        Product::create($request->all());
        return redirect('/products')->with('success', 'Product created!');
    }

    // Admin – Edit form
    public function edit($id)
    {

       
    $product = Product::find($id);

 
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, $id)
{
    $product = Product::findOrFail($id);

    // Validate fields
    $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'required',
        'price' => 'required|numeric|min:0',
        'stock_quantity' => 'required|integer|min:0',
    ]);

    // Update all fields
    $product->update([
        'name' => $request->name,
        'description' => $request->description,
        'price' => $request->price,
        'stock_quantity' => $request->stock_quantity,
    ]);

    return redirect()->back()->with('success', 'Product updated successfully.');
}


    // Admin – Delete
   public function destroy($id)
{
    $product = Product::find($id);

    if (!$product) {
        return redirect('/products')->with('error', 'Product not found');
    }

    $product->delete();

    return redirect('/products')->with('success', 'Deleted successfully');
}

}
