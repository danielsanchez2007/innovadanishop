@extends('layouts.shop')

@section('title', 'Servicios — DaniShop')

@section('content')
    <section class="store-hero">
        <h1>Servicios profesionales</h1>
        <p>Consulta lo que ofrecemos. Algunos tienen precio fijo y otros se negocian. Para solicitar, inicia sesión.</p>
    </section>

    <div class="page-toolbar">
        <div>
            <h1>Catálogo de servicios</h1>
            <p>{{ $services->total() }} resultados</p>
        </div>
        @auth
            @if (auth()->user()->isAdmin())
                <a href="{{ route('admin.services.index', ['open' => 'create']) }}" class="btn-shop">+ Nuevo servicio</a>
            @endif
        @endauth
    </div>

    <form method="GET" action="{{ route('services.index') }}" class="filters-bar" style="grid-template-columns: 1.5fr 1fr 1fr auto;">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Buscar servicios...">
        <select name="price_type">
            <option value="">Todos los precios</option>
            <option value="fixed" @selected(request('price_type') === 'fixed')>Con precio</option>
            <option value="negotiable" @selected(request('price_type') === 'negotiable')>A negociar</option>
        </select>
        <select name="sort">
            <option value="newest" @selected(request('sort', 'newest') === 'newest')>Más recientes</option>
            <option value="price_asc" @selected(request('sort') === 'price_asc')>Precio: menor a mayor</option>
            <option value="price_desc" @selected(request('sort') === 'price_desc')>Precio: mayor a menor</option>
            <option value="name" @selected(request('sort') === 'name')>Nombre A-Z</option>
        </select>
        <button type="submit">Filtrar</button>
    </form>

    @if ($services->isEmpty())
        <div class="empty-state">No hay servicios con esos filtros.</div>
    @else
        <div class="product-grid">
            @foreach ($services as $service)
                <article class="product-card">
                    <a href="{{ route('services.show', $service) }}" class="product-card__media">
                        @if ($service->coverUrl())
                            <img src="{{ $service->coverUrl() }}" alt="{{ $service->name }}">
                        @else
                            <img src="https://placehold.co/600x600/f3eefe/5b21b6?text=Servicio" alt="{{ $service->name }}">
                        @endif
                    </a>
                    <div class="product-card__body">
                        <span class="product-card__cat">Servicio</span>
                        <a href="{{ route('services.show', $service) }}" class="product-card__name">{{ $service->name }}</a>
                        <div class="product-card__price">{{ $service->priceLabel() }}</div>
                        @if ($service->is_negotiable)
                            <span class="badge-nego">Precio a negociar</span>
                        @endif
                        <div class="product-card__actions">
                            <a href="{{ route('services.show', $service) }}" class="btn-shop btn-shop-sm btn-shop-outline">Ver</a>
                            @guest
                                <a href="{{ route('login') }}" class="btn-shop btn-shop-sm">Ingresar para solicitar</a>
                            @else
                                @if (auth()->user()->isCliente())
                                    <a href="{{ route('help') }}" class="btn-shop btn-shop-sm">Consultar</a>
                                @endif
                                @if (auth()->user()->isAdmin())
                                    <a href="{{ route('admin.services.index', ['open' => 'edit-'.$service->id]) }}" class="btn-shop btn-shop-sm">Editar</a>
                                @endif
                            @endguest
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
        <div class="pagination-wrap">{{ $services->links() }}</div>
    @endif
@endsection
