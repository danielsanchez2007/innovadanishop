@extends('layouts.shop')

@section('title', 'Gestionar servicios — DaniShop')

@section('content')
    <div class="page-toolbar">
        <div>
            <h1>Servicios</h1>
            <p>Crea y edita servicios con precio fijo o negociable.</p>
        </div>
        <button type="button" class="btn-shop" data-open-modal="modal-service-create">+ Nuevo servicio</button>
    </div>

    <form method="GET" class="filters-bar" style="grid-template-columns: 1fr auto;">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Buscar servicios...">
        <button type="submit">Buscar</button>
    </form>

    @if ($services->isEmpty())
        <div class="empty-state">
            <p>Aún no hay servicios.</p>
            <button type="button" class="btn-shop" data-open-modal="modal-service-create" style="margin-top:1rem;">Crear el primero</button>
        </div>
    @else
        <div class="product-grid">
            @foreach ($services as $service)
                <article class="product-card">
                    <div class="product-card__media">
                        @if ($service->coverUrl())
                            <img src="{{ $service->coverUrl() }}" alt="{{ $service->name }}">
                        @else
                            <img src="https://placehold.co/600x600/f3eefe/5b21b6?text=Servicio" alt="">
                        @endif
                    </div>
                    <div class="product-card__body">
                        <span class="product-card__cat">{{ $service->is_active ? 'Activo' : 'Inactivo' }}</span>
                        <strong class="product-card__name">{{ $service->name }}</strong>
                        <div class="product-card__price">{{ $service->priceLabel() }}</div>
                        @if ($service->is_negotiable)
                            <span class="badge-nego">A negociar</span>
                        @endif
                        <div class="product-card__actions">
                            <button type="button" class="btn-shop btn-shop-sm" data-open-modal="modal-service-edit-{{ $service->id }}">Editar</button>
                            <form method="POST" action="{{ route('admin.services.destroy', $service) }}"
                                  data-confirm="¿Eliminar el servicio «{{ $service->name }}»?"
                                  data-confirm-title="Eliminar servicio"
                                  data-confirm-ok="Sí, eliminar">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-shop btn-shop-sm btn-shop-danger">Eliminar</button>
                            </form>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
        <div class="pagination-wrap">{{ $services->links() }}</div>
    @endif

    @if (!empty($openModal))
        <script>window.__openModalOnLoad = @json($openModal);</script>
    @endif

    <div class="modal modal--form" id="modal-service-create" data-modal hidden>
        <div class="modal__backdrop" data-close-modal></div>
        <div class="modal__dialog modal__dialog--md" role="dialog" aria-modal="true">
            <div class="modal__head">
                <div>
                    <p class="modal__eyebrow">Servicios</p>
                    <h3>Nuevo servicio</h3>
                </div>
                <button type="button" class="modal__x" data-close-modal aria-label="Cerrar">×</button>
            </div>
            <form method="POST" action="{{ route('admin.services.store') }}" enctype="multipart/form-data" class="modal__body">
                @csrf
                @include('admin.services._form', ['service' => null, 'idPrefix' => 'service_create'])
                <div class="modal__actions">
                    <button type="button" class="btn-shop btn-shop-outline" data-close-modal>Cancelar</button>
                    <button type="submit" class="btn-shop">Crear servicio</button>
                </div>
            </form>
        </div>
    </div>

    @foreach ($services as $service)
        <div class="modal modal--form" id="modal-service-edit-{{ $service->id }}" data-modal hidden>
            <div class="modal__backdrop" data-close-modal></div>
            <div class="modal__dialog modal__dialog--md" role="dialog" aria-modal="true">
                <div class="modal__head">
                    <div>
                        <p class="modal__eyebrow">Editar</p>
                        <h3>{{ $service->name }}</h3>
                    </div>
                    <button type="button" class="modal__x" data-close-modal aria-label="Cerrar">×</button>
                </div>
                <form method="POST" action="{{ route('admin.services.update', $service) }}" enctype="multipart/form-data" class="modal__body">
                    @csrf
                    @method('PUT')
                    @include('admin.services._form', ['service' => $service, 'idPrefix' => 'service_edit_'.$service->id])
                    <div class="modal__actions">
                        <button type="button" class="btn-shop btn-shop-outline" data-close-modal>Cancelar</button>
                        <button type="submit" class="btn-shop">Guardar cambios</button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach
@endsection
