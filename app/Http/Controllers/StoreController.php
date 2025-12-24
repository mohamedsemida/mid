<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class StoreController extends Controller
{
    // Show available products to customers
    public function index()
    {
        $products = Product::where('quantity_in_stock', '>', 0)
                          ->orderBy('name')
                          ->paginate(12);

        return view('store.index', compact('products'));
    }

    // Show single product details
    public function show($id)
    {
        $product = Product::findOrFail($id);

        if ($product->quantity_in_stock <= 0) {
            return redirect()->route('store.index')->with('error', 'Product is out of stock');
        }

        return view('store.show', compact('product'));
    }
}
