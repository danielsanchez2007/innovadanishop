@extends('layouts.shop')

@section('title', 'Nuevo servicio — DaniShop')

@section('content')
    <div class="page-toolbar">
        <div>
            <h1>Nuevo servicio</h1>
            <p>Define precio fijo o marca “a negociar”.</p>
        </div>
        <a href="{{ route('admin.services.index') }}" class="btn-shop btn-shop-outline">Volver</a>
    </div>

    <form method="POST" action="{{ route('admin.services.store') }}" enctype="multipart/form-data" class="form-panel">
        @csrf
        @include('admin.services._form')
        <button type="submit" class="btn-shop">Guardar servicio</button>
    </form>
@endsection
