@extends('layouts.shop')

@section('title', 'DaniShop — Productos')

@section('content')
    <section class="store-hero">
        <h1>Encuentra lo que buscas</h1>
        <p>Explora el catálogo sin registrarte. Para agregar al carrito solo inicia sesión como cliente.</p>
    </section>

    <div class="page-toolbar">
        <div>
            <h1>Productos</h1>
            <p>{{ $products->total() }} resultados</p>
        </div>
        @auth
            @if (auth()->user()->isAdmin())
                <a href="{{ route('admin.products.index', ['open' => 'create']) }}" class="btn-shop">+ Nuevo producto</a>
            @endif
        @endauth
    </div>

    <form method="GET" action="{{ route('products.index') }}" class="filters-bar">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Buscar productos...">
        <select name="category">
            <option value="">Todas las categorías</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Precio mín." min="0" step="0.01">
        <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Precio máx." min="0" step="0.01">
        <select name="sort">
            <option value="newest" @selected(request('sort', 'newest') === 'newest')>Más recientes</option>
            <option value="price_asc" @selected(request('sort') === 'price_asc')>Precio: menor a mayor</option>
            <option value="price_desc" @selected(request('sort') === 'price_desc')>Precio: mayor a menor</option>
            <option value="name" @selected(request('sort') === 'name')>Nombre A-Z</option>
        </select>
        <button type="submit">Filtrar</button>
    </form>

    @if ($products->isEmpty())
        <div class="empty-state">No hay productos con esos filtros.</div>
    @else
        <div class="product-grid">
            @foreach ($products as $product)
                <article class="product-card">
                    <a href="{{ route('products.show', $product) }}" class="product-card__media">
                        @if ($product->coverUrl())
                            <img src="{{ $product->coverUrl() }}" alt="{{ $product->name }}">
                        @else
                            <img src="https://placehold.co/600x600/1c1c26/a78bfa?text=DaniShop" alt="{{ $product->name }}">
                        @endif
                    </a>
                    <div class="product-card__body">
                        <span class="product-card__cat">{{ $product->category->name ?? 'Sin categoría' }}</span>
                        <a href="{{ route('products.show', $product) }}" class="product-card__name">{{ $product->name }}</a>
                        <div class="product-card__price">${{ number_format($product->price, 0, ',', '.') }}</div>
                        <div class="product-card__meta">{{ $product->stock > 0 ? 'Disponible' : 'Agotado' }}</div>
                        <div class="product-card__actions">
                            <a href="{{ route('products.show', $product) }}" class="btn-shop btn-shop-sm btn-shop-outline">Ver</a>

                            @guest
                                <a href="{{ route('login') }}" class="btn-shop btn-shop-sm">Ingresar para comprar</a>
                            @else
                                @if (auth()->user()->isCliente() && $product->stock > 0)
                                    <form method="POST" action="{{ route('cart.store') }}">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        <button type="submit" class="btn-shop btn-shop-sm">Al carrito</button>
                                    </form>
                                @endif
                                @if (auth()->user()->isAdmin())
                                    <a href="{{ route('admin.products.index', ['open' => 'edit-'.$product->id]) }}" class="btn-shop btn-shop-sm">Editar</a>
                                @endif
                            @endguest
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
        <div class="pagination-wrap">{{ $products->links() }}</div>
    @endif
@endsection
