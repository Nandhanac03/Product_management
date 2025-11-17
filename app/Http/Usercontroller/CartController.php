<?php

namespace App\Http\Controllers;
 use App\Models\Userlogin;
use Illuminate\Http\Request;

class CartController extends Controller
{
    //


public function index()
{
    $cartItems = Cart::where('user_id', auth()->id())->with('product')->get();
    return view('cart.index', compact('cartItems'));
}


}