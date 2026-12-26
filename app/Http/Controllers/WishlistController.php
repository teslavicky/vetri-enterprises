<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    // Display customer wishlist
    public function index()
    {
        $wishlists = Wishlist::where('user_id', Auth::id())
            ->with('product.images')
            ->latest()
            ->get();

        return view('wishlist.index', compact('wishlists'));
    }

    // Add product to wishlist
    public function store(Product $product)
    {
        Wishlist::firstOrCreate([
            'user_id' => Auth::id(),
            'product_id' => $product->id,
        ]);

        return back()->with('success', 'Product added to wishlist!');
    }

    // Remove product from wishlist
    public function destroy(Wishlist $wishlist)
    {
        if ($wishlist->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access');
        }

        $wishlist->delete();

        return back()->with('success', 'Product removed from wishlist!');
    }
}
