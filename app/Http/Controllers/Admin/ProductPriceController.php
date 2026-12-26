<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductPrice;
use Illuminate\Http\Request;

class ProductPriceController extends Controller
{
    public function index(Product $product)
    {
        $prices = $product->prices()
            ->orderBy('price_type')
            ->orderBy('min_quantity')
            ->get();

        return view('admin.products.prices', compact('product', 'prices'));
    }

    public function store(Request $request, Product $product)
    {
        $validated = $request->validate([
            'price_type' => 'required|in:purchase,retail,wholesale',
            'min_quantity' => 'required|integer|min:1',
            'max_quantity' => 'nullable|integer|gte:min_quantity',
            'unit_price' => 'required|numeric|min:0',
        ]);

        $product->prices()->create($validated);

        return back()->with('success', 'Product price added successfully!');
    }

    public function destroy(ProductPrice $price)
    {
        $price->delete();

        return back()->with('success', 'Product price deleted successfully!');
    }
}
