<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductMedia;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $products = Product::with(['category', 'media'])
            ->search($request->get('q'))
            ->when($request->filled('category'), fn ($q) => $q->where('category_id', $request->category))
            ->when($request->filled('stock'), function ($q) use ($request) {
                if ($request->stock === 'in') {
                    $q->where('stock', '>', 0);
                } elseif ($request->stock === 'out') {
                    $q->where('stock', '=', 0);
                }
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();
        $openModal = null;
        if ($request->get('open') === 'create') {
            $openModal = 'modal-product-create';
        } elseif (str_starts_with((string) $request->get('open'), 'edit-')) {
            $id = str_replace('edit-', '', $request->get('open'));
            $openModal = 'modal-product-edit-'.$id;
        }

        return view('admin.products.index', compact('products', 'categories', 'openModal'));
    }

    public function create(): RedirectResponse
    {
        return redirect()->route('admin.products.index', ['open' => 'create']);
    }

    public function edit(Product $product): RedirectResponse
    {
        return redirect()->route('admin.products.index', ['open' => 'edit-'.$product->id]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        if ($path = $this->safeStore($request->file('cover_image'), 'products/covers')) {
            $data['cover_image'] = $path;
        }

        $product = Product::create($data);
        $this->storeMedia($request, $product);

        return redirect()->route('admin.products.index')->with('status', 'Producto creado.');
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $this->validated($request);

        if ($path = $this->safeStore($request->file('cover_image'), 'products/covers')) {
            if ($product->cover_image) {
                Storage::disk('public')->delete($product->cover_image);
            }
            $data['cover_image'] = $path;
        }

        $product->update($data);
        $this->storeMedia($request, $product);

        return redirect()->route('admin.products.index')->with('status', 'Producto actualizado.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        if ($product->cover_image) {
            Storage::disk('public')->delete($product->cover_image);
        }

        foreach ($product->media as $media) {
            Storage::disk('public')->delete($media->path);
        }

        $product->delete();

        return redirect()->route('admin.products.index')->with('status', 'Producto eliminado.');
    }

    public function destroyMedia(ProductMedia $media): RedirectResponse
    {
        Storage::disk('public')->delete($media->path);
        $media->delete();

        return back()->with('status', 'Archivo eliminado.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:180'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
            'cover_image' => ['nullable', 'image', 'max:4096'],
            'images' => ['nullable', 'array'],
            'images.*' => ['nullable', 'image', 'max:4096'],
            'videos' => ['nullable', 'array'],
            'videos.*' => ['nullable', 'mimetypes:video/mp4,video/webm,video/quicktime', 'max:51200'],
        ]);

        $data['is_active'] = $request->boolean('is_active');

        return collect($data)->except(['cover_image', 'images', 'videos'])->all();
    }

    private function storeMedia(Request $request, Product $product): void
    {
        $order = (int) $product->media()->max('sort_order');

        foreach ($request->file('images', []) ?: [] as $file) {
            if ($path = $this->safeStore($file, 'products/images')) {
                $product->media()->create([
                    'path' => $path,
                    'type' => 'image',
                    'sort_order' => ++$order,
                ]);
            }
        }

        foreach ($request->file('videos', []) ?: [] as $file) {
            if ($path = $this->safeStore($file, 'products/videos')) {
                $product->media()->create([
                    'path' => $path,
                    'type' => 'video',
                    'sort_order' => ++$order,
                ]);
            }
        }
    }

    /**
     * Guarda un archivo solo si es válido (evita Path must not be empty en PHP 8.5).
     */
    private function safeStore(?UploadedFile $file, string $directory): ?string
    {
        if (! $file instanceof UploadedFile) {
            return null;
        }

        if (! $file->isValid()) {
            return null;
        }

        $realPath = $file->getRealPath();
        if (! is_string($realPath) || $realPath === '' || ! is_file($realPath)) {
            return null;
        }

        Storage::disk('public')->makeDirectory($directory);

        try {
            $stored = Storage::disk('public')->putFile($directory, $file);
        } catch (\Throwable $e) {
            report($e);

            return null;
        }

        return $stored ?: null;
    }
}
