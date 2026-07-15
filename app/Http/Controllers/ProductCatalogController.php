<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductCatalogController extends Controller
{
    public function index(Request $request): View
    {
        $products = Product::with(['category', 'media'])
            ->active()
            ->search($request->get('q'))
            ->when($request->filled('category'), fn ($q) => $q->where('category_id', $request->category))
            ->when($request->filled('min_price'), fn ($q) => $q->where('price', '>=', $request->min_price))
            ->when($request->filled('max_price'), fn ($q) => $q->where('price', '<=', $request->max_price))
            ->when($request->get('sort') === 'price_asc', fn ($q) => $q->orderBy('price'))
            ->when($request->get('sort') === 'price_desc', fn ($q) => $q->orderByDesc('price'))
            ->when($request->get('sort') === 'name', fn ($q) => $q->orderBy('name'))
            ->when(! $request->filled('sort') || $request->get('sort') === 'newest', fn ($q) => $q->latest())
            ->paginate(12)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('products.index', compact('products', 'categories'));
    }

    public function show(Product $product): View
    {
        abort_unless($product->is_active || (auth()->check() && auth()->user()->isAdmin()), 404);

        $product->load(['category', 'media']);

        return view('products.show', compact('product'));
    }
}
