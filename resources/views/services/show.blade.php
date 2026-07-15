@extends('layouts.shop')

@section('title', $service->name.' — DaniShop')

@section('content')
    <div class="product-detail">
        <div class="product-gallery">
            <div class="product-gallery__main">
                @if ($service->coverUrl())
                    <img src="{{ $service->coverUrl() }}" alt="{{ $service->name }}">
                @else
                    <img src="https://placehold.co/800x800/f3eefe/5b21b6?text=Servicio" alt="{{ $service->name }}">
                @endif
            </div>
        </div>

        <div>
            <p class="product-card__cat">Servicio</p>
            <h1 style="font-family:var(--display);font-size:2rem;margin:0.35rem 0 0.75rem;">{{ $service->name }}</h1>
            <div class="product-card__price" style="font-size:1.85rem;margin-bottom:0.5rem;">{{ $service->priceLabel() }}</div>
            @if ($service->is_negotiable)
                <span class="badge-nego" style="margin-bottom:1rem;">El precio se acuerda contigo</span>
            @endif
            <p style="color:var(--muted);line-height:1.65;margin-top:1rem;">{{ $service->description ?: 'Sin descripción.' }}</p>

            <div style="display:flex;gap:0.65rem;flex-wrap:wrap;margin-top:1.25rem;">
                @guest
                    <a href="{{ route('login') }}" class="btn-shop">Inicia sesión para solicitar</a>
                    <a href="{{ route('register') }}" class="btn-shop btn-shop-outline">Crear cuenta</a>
                @else
                    @if (auth()->user()->isCliente())
                        <a href="{{ route('help') }}" class="btn-shop">Hablar / solicitar</a>
                    @endif
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.services.index', ['open' => 'edit-'.$service->id]) }}" class="btn-shop">Editar servicio</a>
                    @endif
                @endguest
                <a href="{{ route('services.index') }}" class="btn-shop btn-shop-outline">Volver</a>
            </div>
        </div>
    </div>
@endsection
