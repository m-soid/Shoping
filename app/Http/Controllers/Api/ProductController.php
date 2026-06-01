<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::where('stok', '>', 0)
            ->latest()
            ->paginate(10);

        return response()->json([
            'message' => 'Berhasil',
            'data'    => $products,
        ]);
    }

    public function show(Product $product)
    {
        return response()->json([
            'message' => 'Berhasil',
            'data'    => $product,
        ]);
    }
}