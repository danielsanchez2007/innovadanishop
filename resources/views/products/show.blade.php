@extends('layouts.shop')

@section('title', $product->name.' — DaniShop')

@section('content')
    <div class="product-detail">
        <div class="product-gallery">
            <div class="product-gallery__main">
                @if ($product->coverUrl())
                    <img src="{{ $product->coverUrl() }}" alt="{{ $product->name }}">
                @else
                    <img src="https://placehold.co/800x800/1c1c26/a78bfa?text=DaniShop" alt="{{ $product->name }}">
                @endif
            </div>
            @if ($product->media->isNotEmpty())
                <div class="product-gallery__thumbs">
                    @foreach ($product->media as $media)
                        @if ($media->type === 'image')
                            <img src="{{ $media->url() }}" alt="">
                        @else
                            <video src="{{ $media->url() }}" muted></video>
                        @endif
                    @endforeach
                </div>
            @endif
        </div>

        <div>
            <p class="product-card__cat">{{ $product->category->name ?? 'Sin categoría' }}</p>
            <h1 style="font-family:var(--display);font-size:2rem;margin:0.35rem 0 0.75rem;">{{ $product->name }}</h1>
            <div class="product-card__price" style="font-size:1.85rem;margin-bottom:0.75rem;">${{ number_format($product->price, 0, ',', '.') }}</div>
            <p style="color:var(--muted);line-height:1.65;">{{ $product->description ?: 'Sin descripción.' }}</p>
            <p class="product-card__meta" style="margin:1rem 0 1.25rem;">Disponibles: <strong style="color:white;">{{ $product->stock }}</strong></p>

            <div style="display:flex;gap:0.65rem;flex-wrap:wrap;">
                @guest
                    <a href="{{ route('login') }}" class="btn-shop">Inicia sesión para comprar</a>
                @else
                    @if (auth()->user()->isCliente() && $product->stock > 0)
                        <form method="POST" action="{{ route('cart.store') }}" style="display:flex;gap:0.5rem;align-items:center;flex-wrap:wrap;">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" style="width:4.5rem;padding:0.55rem;border:1px solid var(--line);border-radius:0.4rem;background:var(--panel);color:white;">
                            <button type="submit" class="btn-shop">Agregar al carrito</button>
                        </form>
                    @endif
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.products.index', ['open' => 'edit-'.$product->id]) }}" class="btn-shop">Editar producto</a>
                    @endif
                @endguest
                <a href="{{ route('products.index') }}" class="btn-shop btn-shop-outline">Volver</a>
            </div>

            @if ($product->media->where('type', 'video')->isNotEmpty())
                <h3 style="margin:2rem 0 0.75rem;">Videos</h3>
                <div class="product-gallery">
                    @foreach ($product->media->where('type', 'video') as $video)
                        <video src="{{ $video->url() }}" controls style="width:100%;border-radius:0.75rem;background:#000;"></video>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection
