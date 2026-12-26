<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $locale = session('locale', app()->getLocale());
        app()->setLocale(in_array($locale, ['en', 'ta'], true) ? $locale : 'en');

        $categories = Category::query()
            ->where('is_active', true)
            ->whereNull('parent_id')
            ->orderBy('sort_order')
            ->limit(8)
            ->get();

        $featuredProducts = Product::query()
            ->where('is_active', true)
            ->where('is_featured', true)
            ->with(['images', 'prices'])
            ->latest()
            ->limit(8)
            ->get();

        return view('home.index', compact('categories', 'featuredProducts', 'locale'));
    }
}
