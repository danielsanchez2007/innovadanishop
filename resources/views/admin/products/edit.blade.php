@extends('layouts.shop')

@section('title', 'Editar producto — DaniShop')

@section('content')
    <div class="page-toolbar">
        <div>
            <h1>Editar producto</h1>
            <p>{{ $product->name }}</p>
        </div>
        <a href="{{ route('admin.products.index') }}" class="btn-shop btn-shop-outline">Volver</a>
    </div>

    <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data" class="form-panel">
        @csrf
        @method('PUT')
        @include('admin.products._form')
        <button type="submit" class="btn-shop">Guardar cambios</button>
    </form>

    @if ($product->media->isNotEmpty())
        <div class="form-panel" style="margin-top:1.25rem;">
            <h3 style="margin:0 0 0.75rem;">Medios actuales</h3>
            <div class="media-thumbs">
                @foreach ($product->media as $media)
                    <div class="media-thumb">
                        @if ($media->type === 'image')
                            <img src="{{ $media->url() }}" alt="">
                        @else
                            <video src="{{ $media->url() }}" muted></video>
                        @endif
                        <form method="POST" action="{{ route('admin.products.media.destroy', $media) }}"
                              data-confirm="¿Eliminar este archivo multimedia?"
                              data-confirm-title="Eliminar archivo"
                              data-confirm-ok="Sí, eliminar">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-shop btn-shop-sm btn-shop-danger" style="width:100%;">X</button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
@endsection
