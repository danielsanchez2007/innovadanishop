@extends('layouts.shop')

@section('title', 'Mi panel — DaniShop')

@section('content')
    <div class="page-toolbar">
        <div>
            <h1>Hola, {{ Auth::user()->name }}</h1>
            <p>Explora productos, usa el carrito y gestiona tu perfil.</p>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-label">En tu carrito</div>
            <div class="stat-value">{{ Auth::user()->cartItems()->sum('quantity') }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Productos disponibles</div>
            <div class="stat-value">{{ \App\Models\Product::active()->count() }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Estado</div>
            <div class="stat-value" style="font-size:1.35rem;">Activo</div>
        </div>
    </div>

    <h2 class="section-heading">Acciones rápidas</h2>
    <div class="action-grid">
        <div class="action-card">
            <h3 class="action-title">Productos</h3>
            <p class="action-description">Busca y filtra el catálogo.</p>
            <a href="{{ route('products.index') }}" class="action-btn">Ver productos</a>
        </div>
        <div class="action-card">
            <h3 class="action-title">Servicios</h3>
            <p class="action-description">Consulta servicios y precios negociables.</p>
            <a href="{{ route('services.index') }}" class="action-btn">Ver servicios</a>
        </div>
        <div class="action-card">
            <h3 class="action-title">Carrito</h3>
            <p class="action-description">Revisa lo que agregaste.</p>
            <a href="{{ route('cart.index') }}" class="action-btn">Ir al carrito</a>
        </div>
        <div class="action-card">
            <h3 class="action-title">Perfil</h3>
            <p class="action-description">Cambia tu foto y datos.</p>
            <a href="{{ route('profile.edit') }}" class="action-btn">Mi perfil</a>
        </div>
        <div class="action-card">
            <h3 class="action-title">Ayuda</h3>
            <p class="action-description">Tips rápidos para usar DaniShop.</p>
            <a href="{{ route('help') }}" class="action-btn">Ver ayuda</a>
        </div>
    </div>
@endsection
