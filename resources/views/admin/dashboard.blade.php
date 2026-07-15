@extends('layouts.shop')

@section('title', 'Panel administrador — DaniShop')

@section('content')
    <div class="page-toolbar">
        <div>
            <h1>Panel de administración</h1>
            <p>Gestiona productos, servicios y categorías.</p>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-label">Clientes</div>
            <div class="stat-value">{{ $clientCount }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Productos</div>
            <div class="stat-value">{{ \App\Models\Product::count() }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Servicios</div>
            <div class="stat-value">{{ \App\Models\Service::count() }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Categorías</div>
            <div class="stat-value">{{ \App\Models\Category::count() }}</div>
        </div>
    </div>

    <h2 class="section-heading">Accesos rápidos</h2>
    <div class="action-grid">
        <div class="action-card">
            <h3 class="action-title">Productos</h3>
            <p class="action-description">Stock, precios, imágenes y videos.</p>
            <a href="{{ route('admin.products.index') }}" class="action-btn">Gestionar</a>
        </div>
        <div class="action-card">
            <h3 class="action-title">Servicios</h3>
            <p class="action-description">Precio fijo o negociable.</p>
            <a href="{{ route('admin.services.index') }}" class="action-btn">Servicios</a>
        </div>
        <div class="action-card">
            <h3 class="action-title">Categorías</h3>
            <p class="action-description">Organiza el catálogo.</p>
            <a href="{{ route('admin.categories.index') }}" class="action-btn">Categorías</a>
        </div>
        <div class="action-card">
            <h3 class="action-title">Tienda pública</h3>
            <p class="action-description">Vista como cliente o visitante.</p>
            <a href="{{ route('home') }}" class="action-btn">Ver tienda</a>
        </div>
    </div>
@endsection
