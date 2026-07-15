@extends('layouts.shop')

@section('title', 'Editar servicio — DaniShop')

@section('content')
    <div class="page-toolbar">
        <div>
            <h1>Editar servicio</h1>
            <p>{{ $service->name }}</p>
        </div>
        <a href="{{ route('admin.services.index') }}" class="btn-shop btn-shop-outline">Volver</a>
    </div>

    <form method="POST" action="{{ route('admin.services.update', $service) }}" enctype="multipart/form-data" class="form-panel">
        @csrf
        @method('PUT')
        @include('admin.services._form')
        <button type="submit" class="btn-shop">Guardar cambios</button>
    </form>
@endsection
