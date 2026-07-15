<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(Request $request): View
    {
        $items = CartItem::with('product.media')
            ->where('user_id', $request->user()->id)
            ->get();

        $total = $items->sum(fn (CartItem $item) => $item->lineTotal());

        return view('cart.index', compact('items', 'total'));
    }

    public function store(Request $request): RedirectResponse
    {
        if (! $request->user()) {
            return redirect()->route('login')->with('status', 'Inicia sesión para agregar productos al carrito.');
        }

        if (! $request->user()->isCliente()) {
            return back()->with('error', 'Solo los clientes pueden usar el carrito.');
        }

        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:99'],
        ]);

        $product = Product::active()->findOrFail($data['product_id']);
        $quantity = $data['quantity'] ?? 1;

        if ($product->stock < $quantity) {
            return back()->with('error', 'No hay stock suficiente para este producto.');
        }

        $item = CartItem::firstOrNew([
            'user_id' => $request->user()->id,
            'product_id' => $product->id,
        ]);

        $newQty = ($item->exists ? $item->quantity : 0) + $quantity;

        if ($newQty > $product->stock) {
            return back()->with('error', 'No puedes agregar más unidades de las disponibles.');
        }

        $item->quantity = $newQty;
        $item->save();

        return back()->with('status', 'Producto agregado al carrito.');
    }

    public function update(Request $request, CartItem $cartItem): RedirectResponse
    {
        abort_unless($cartItem->user_id === $request->user()->id, 403);

        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        if ($data['quantity'] > $cartItem->product->stock) {
            return back()->with('error', 'Stock insuficiente.');
        }

        $cartItem->update(['quantity' => $data['quantity']]);

        return back()->with('status', 'Carrito actualizado.');
    }

    public function destroy(Request $request, CartItem $cartItem): RedirectResponse
    {
        abort_unless($cartItem->user_id === $request->user()->id, 403);
        $cartItem->delete();

        return back()->with('status', 'Producto eliminado del carrito.');
    }
}
