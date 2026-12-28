<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // Product List
    public function index()
    {
        $products = Product::with(['category', 'images'])
            ->latest()
            ->paginate(15);

        return view('admin.products.index', compact('products'));
    }

    // Add Product Page
    public function create()
    {
        $categories = Category::where('is_active', 1)
            ->orderBy('name')
            ->get();

        return view('admin.products.create', compact('categories'));
    }

    // Save New Product
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'sku' => 'required|string|max:100|unique:products,sku',
            'slug' => 'nullable|string|max:255|unique:products,slug',
            'hsn_code' => ['nullable', 'regex:/^[0-9]{4}([0-9]{2}){0,2}$/'],
            'gst_rate' => 'required|numeric|min:0|max:100',
            'unit' => 'required|string|max:50',
            'product_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'hsn_code.regex' => 'HSN Code must contain 4, 6 or 8 digits.',
        ]);

        $validated['slug'] = $validated['slug'] ?: Str::slug($validated['name']);

        $product = Product::create(
            collect($validated)->except('product_image')->all()
        );

        if ($request->hasFile('product_image')) {

            $imagePath = $request->file('product_image')
                ->store('products', 'public');

            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => $imagePath,
                'alt_text' => $product->name,
                'sort_order' => 0,
            ]);
        }

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product added successfully!');
    }

    // Edit Product Page
    public function edit(Product $product)
    {
        $categories = Category::where('is_active', 1)
            ->orderBy('name')
            ->get();

        $product->load('images');

        return view('admin.products.edit', compact('product', 'categories'));
    }

    // Update Product
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'sku' => 'required|string|max:100|unique:products,sku,' . $product->id,
            'slug' => 'nullable|string|max:255|unique:products,slug,' . $product->id,
            'hsn_code' => ['nullable', 'regex:/^[0-9]{4}([0-9]{2}){0,2}$/'],
            'gst_rate' => 'required|numeric|min:0|max:100',
            'unit' => 'required|string|max:50',
            'product_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'hsn_code.regex' => 'HSN Code must contain 4, 6 or 8 digits.',
        ]);

        $validated['slug'] = $validated['slug'] ?: Str::slug($validated['name']);

        $product->update(
            collect($validated)->except('product_image')->all()
        );

        // Replace existing product image if a new image is uploaded
        if ($request->hasFile('product_image')) {

            $oldImage = $product->images()->first();

            $imagePath = $request->file('product_image')
                ->store('products', 'public');

            if ($oldImage) {
                Storage::disk('public')->delete($oldImage->image_path);

                $oldImage->update([
                    'image_path' => $imagePath,
                    'alt_text' => $product->name,
                ]);
            } else {
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $imagePath,
                    'alt_text' => $product->name,
                    'sort_order' => 0,
                ]);
            }
        }

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product updated successfully!');
    }

    // Delete Product
    public function destroy(Product $product)
    {
        // Delete product images from storage
        foreach ($product->images as $image) {
            Storage::disk('public')->delete($image->image_path);
            $image->delete();
        }

        // Delete product
        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product deleted successfully!');
    }
}
