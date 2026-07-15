@extends('layouts.shop')

@section('title', 'Carrito — DaniShop')

@section('content')
    <div class="page-toolbar">
        <div>
            <h1>Carrito de compras</h1>
            <p>Revisa los productos que agregaste.</p>
        </div>
        <a href="{{ route('products.index') }}" class="btn-shop btn-shop-outline">Seguir comprando</a>
    </div>

    @if ($items->isEmpty())
        <div class="empty-state">Tu carrito está vacío.</div>
    @else
        <table class="cart-table">
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Precio</th>
                    <th>Cantidad</th>
                    <th>Subtotal</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($items as $item)
                    <tr>
                        <td>
                            <div class="cart-product">
                                <img src="{{ $item->product->coverUrl() ?? 'https://placehold.co/112x112/e8e2d8/0f1c2e?text=D' }}" alt="">
                                <div>
                                    <strong>{{ $item->product->name }}</strong>
                                    <div class="product-card__meta">Stock: {{ $item->product->stock }}</div>
                                </div>
                            </div>
                        </td>
                        <td>${{ number_format($item->product->price, 2) }}</td>
                        <td>
                            <form method="POST" action="{{ route('cart.update', $item) }}" style="display:flex;gap:0.4rem;align-items:center;">
                                @csrf
                                @method('PATCH')
                                <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ $item->product->stock }}" style="width:4rem;padding:0.4rem;border:1.5px solid #e5e0d8;border-radius:0.35rem;">
                                <button type="submit" class="btn-shop btn-shop-sm btn-shop-outline">OK</button>
                            </form>
                        </td>
                        <td>${{ number_format($item->lineTotal(), 2) }}</td>
                        <td>
                            <form method="POST" action="{{ route('cart.destroy', $item) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-shop btn-shop-sm btn-shop-danger">Quitar</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="cart-total">Total: ${{ number_format($total, 2) }}</div>
    @endif
@endsection
