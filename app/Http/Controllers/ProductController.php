<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        return response()->json(Product::all(), 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max|255',
            'price' => 'required|numeric'
        ]);

        $product = Product::create($validated);

        return response()->json($product, 21);
    }
}