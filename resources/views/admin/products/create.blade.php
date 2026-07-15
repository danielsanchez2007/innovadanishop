@extends('layouts.shop')

@section('title', 'Nuevo producto — DaniShop')

@section('content')
    <div class="page-toolbar">
        <div>
            <h1>Nuevo producto</h1>
            <p>Completa la información, imágenes y videos.</p>
        </div>
        <a href="{{ route('admin.products.index') }}" class="btn-shop btn-shop-outline">Volver</a>
    </div>

    <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data" class="form-panel">
        @csrf
        @include('admin.products._form')
        <button type="submit" class="btn-shop">Guardar producto</button>
    </form>
@endsection
