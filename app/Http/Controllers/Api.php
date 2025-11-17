<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\JsonResponse;

class ProductsController extends Controller
{
    public function index(): JsonResponse
    {
        $products = Product::where('stock_quantity', '>', 0)->get();
        return response()->json([
            'success' => true,
            'products' => $products
        ]);
    }
}
