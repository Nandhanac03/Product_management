<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CartItem;
use App\Models\Product;

class CartController extends Controller
{
    // View Cart
    public function index()
    {
        
        $cartItems = CartItem::where('user_id', auth()->id())
                              ->with('product')
                              ->get();

        return view('cart.index', compact('cartItems'));
    }

    // Add Product to Cart
    public function addToCart($id)
    {
    
        $cartItem = CartItem::where('user_id', auth()->id())
                            ->where('product_id', $id)
                            ->first();

        if ($cartItem) {
            $cartItem->quantity++;
        } else {
            $cartItem = CartItem::create([
                'user_id' => auth()->id(),
                'product_id' => $id,
                'quantity' => 1
            ]);
        }

        return back()->with('success', 'Product added to cart');
    }

 // Update Cart Quantity
public function update(Request $request, $id)
{
    $request->validate([
        'quantity' => 'required|integer|min:1'
    ]);

    $cartItem = CartItem::where('user_id', auth()->id())
                        ->where('id', $id)
                        ->firstOrFail();

    // Update quantity
    $cartItem->quantity = $request->quantity;
    $cartItem->save();

    return redirect()->back()->with('success', 'Cart updated successfully!');
}


    // Remove item from cart
    public function remove($id)
    {
        CartItem::where('user_id', auth()->id())
                ->where('id', $id)
                ->delete();

        return back()->with('success', 'Item removed from cart');
    }
}
