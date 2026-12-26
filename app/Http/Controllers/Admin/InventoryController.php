<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    // Display all product stock
    public function index()
    {
        $products = Product::with('inventory')
            ->orderBy('name')
            ->paginate(15);

        return view('admin.inventory.index', compact('products'));
    }

    // Update product stock
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'stock_quantity' => 'required|integer|min:0',
            'low_stock_threshold' => 'required|integer|min:0',
        ]);

        $product->inventory()->updateOrCreate(
            ['product_id' => $product->id],
            [
                'stock_quantity' => $validated['stock_quantity'],
                'low_stock_threshold' => $validated['low_stock_threshold'],
            ]
        );

        return redirect()
            ->route('admin.inventory.index')
            ->with('success', 'Product stock updated successfully!');
    }
}
