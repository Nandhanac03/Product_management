<?php



namespace App\Http\Controllers\Usercontroller;



use App\Http\Controllers\Controller;   // ✅ ADD THIS
use App\Models\Product;

class ProductsController extends Controller
{
    public function index()
    {
        $products = Product::where('stock_quantity', '>', 0)->get();
        return view('frontend.home', compact('products'));
    }
}

