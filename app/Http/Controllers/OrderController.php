<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\CartItem;
use Illuminate\Http\Request;

class OrderController extends Controller
{
     public function placeOrder(Request $request)
    {
        $userId = auth()->id();

        $cartItems = CartItem::where('user_id', $userId)->get();

        if ($cartItems->count() == 0) {
            return back()->with('error', 'Cart is empty');
        }

        // Create new order
        $order = Order::create([
            'user_id' => $userId,
            'total_price' => $cartItems->sum(fn($item) => $item->quantity * $item->product->price),
        ]);

        // Insert items into OrderItem table
        foreach ($cartItems as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'price' => $item->product->price,
            ]);
        }

        // Clear cart
        CartItem::where('user_id', $userId)->delete();

        return redirect('/orders')->with('success', 'Order placed successfully');
    }

    // Show user's orders
    public function index()
    {
        $orders = Order::where('user_id', auth()->id())
                       ->orderBy('id', 'DESC')
                       ->get();

        return view('orders.index', compact('orders'));
    }

    // Show single order details
    public function show($id)
    {
        $order = Order::where('user_id', auth()->id())
                      ->where('id', $id)
                      ->with('items.product')
                      ->firstOrFail();

        return view('orders.show', compact('order'));
    }
}
