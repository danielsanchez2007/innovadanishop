@extends('layouts.shop')

@section('title', 'Ayuda — DaniShop')

@section('content')
    <div class="page-toolbar">
        <div>
            <h1>Ayuda</h1>
            <p>Guía rápida para usar DaniShop.</p>
        </div>
    </div>

    <div class="form-panel" style="max-width:720px;">
        @if (auth()->check() && auth()->user()->isAdmin())
            <h3>Para administradores</h3>
            <ul style="color:var(--muted);line-height:1.7;padding-left:1.2rem;">
                <li>En el menú lateral despliega <strong>Administración</strong> para productos, servicios y categorías.</li>
                <li>Los servicios pueden tener <strong>precio fijo</strong> o quedar <strong>a negociar</strong>.</li>
                <li>Eliminar o confirmar acciones se hace con modales (más seguro).</li>
            </ul>
        @else
            <h3>Para clientes y visitantes</h3>
            <ul style="color:var(--muted);line-height:1.7;padding-left:1.2rem;">
                <li>Puedes ver <strong>productos</strong> y <strong>servicios</strong> sin registrarte.</li>
                <li>Usa el buscador superior: te sugiere resultados mientras escribes.</li>
                <li>Para carrito o solicitar un servicio, inicia sesión como <strong>cliente</strong>.</li>
            </ul>
        @endif
        <p style="margin-top:1.25rem;color:var(--muted);">Contacto: <strong>danith2468@gmail.com</strong></p>
    </div>
@endsection
