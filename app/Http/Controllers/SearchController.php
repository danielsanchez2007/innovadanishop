<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Service;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function suggest(Request $request): JsonResponse
    {
        $q = trim((string) $request->get('q', ''));

        if (mb_strlen($q) < 2) {
            return response()->json(['products' => [], 'services' => [], 'categories' => []]);
        }

        $products = Product::active()
            ->search($q)
            ->limit(6)
            ->get(['id', 'name', 'slug', 'price', 'cover_image'])
            ->map(fn (Product $p) => [
                'name' => $p->name,
                'price' => '$'.number_format((float) $p->price, 0, ',', '.'),
                'url' => route('products.show', $p),
                'image' => $p->coverUrl(),
                'type' => 'Producto',
            ]);

        $services = Service::active()
            ->search($q)
            ->limit(6)
            ->get()
            ->map(fn (Service $s) => [
                'name' => $s->name,
                'price' => $s->priceLabel(),
                'url' => route('services.show', $s),
                'image' => $s->coverUrl(),
                'type' => 'Servicio',
            ]);

        $categories = Category::query()
            ->where('name', 'like', "%{$q}%")
            ->limit(5)
            ->get(['id', 'name'])
            ->map(fn (Category $c) => [
                'name' => $c->name,
                'price' => 'Categoría',
                'url' => route('products.index', ['category' => $c->id]),
                'image' => null,
                'type' => 'Categoría',
            ]);

        return response()->json([
            'products' => $products,
            'services' => $services,
            'categories' => $categories,
        ]);
    }
}
