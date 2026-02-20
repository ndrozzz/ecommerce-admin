<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::where('is_active', true)->latest()->get();
        return view('customer.products.index', compact('products'));
    }

    public function show(Product $product)
    {
        abort_if(!$product->is_active, 404);
        return view('customer.products.show', compact('product'));
    }
}
