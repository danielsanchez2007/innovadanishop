@extends('layouts.shop')

@section('title', 'Categorías — DaniShop')

@section('content')
    <div class="page-toolbar">
        <div>
            <h1>Categorías</h1>
            <p>Organiza productos. Crear y editar en modales.</p>
        </div>
        <button type="button" class="btn-shop" data-open-modal="modal-category-create">+ Nueva categoría</button>
    </div>

    <div class="category-list">
        @forelse ($categories as $category)
            <div class="category-item">
                <div>
                    <strong>{{ $category->name }}</strong>
                    <div class="product-card__meta">{{ $category->products_count }} productos</div>
                    @if ($category->description)
                        <p style="margin:0.35rem 0 0;color:var(--muted);font-size:0.9rem;">{{ $category->description }}</p>
                    @endif
                </div>
                <div style="display:flex;gap:0.5rem;flex-wrap:wrap;">
                    <button type="button" class="btn-shop btn-shop-sm btn-shop-outline" data-open-modal="modal-category-edit-{{ $category->id }}">Editar</button>
                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}"
                          data-confirm="¿Eliminar la categoría «{{ $category->name }}»?"
                          data-confirm-title="Eliminar categoría"
                          data-confirm-ok="Sí, eliminar">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-shop btn-shop-sm btn-shop-danger">Eliminar</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="empty-state">
                <p>No hay categorías todavía.</p>
                <button type="button" class="btn-shop" data-open-modal="modal-category-create" style="margin-top:1rem;">Crear la primera</button>
            </div>
        @endforelse
    </div>

    <div class="modal modal--form" id="modal-category-create" data-modal hidden>
        <div class="modal__backdrop" data-close-modal></div>
        <div class="modal__dialog modal__dialog--sm" role="dialog" aria-modal="true">
            <div class="modal__head">
                <div>
                    <p class="modal__eyebrow">Categorías</p>
                    <h3>Nueva categoría</h3>
                </div>
                <button type="button" class="modal__x" data-close-modal aria-label="Cerrar">×</button>
            </div>
            <form method="POST" action="{{ route('admin.categories.store') }}" class="modal__body">
                @csrf
                <div class="form-group">
                    <label for="cat_create_name">Nombre</label>
                    <input type="text" id="cat_create_name" name="name" required>
                </div>
                <div class="form-group">
                    <label for="cat_create_description">Descripción</label>
                    <textarea id="cat_create_description" name="description"></textarea>
                </div>
                <div class="modal__actions">
                    <button type="button" class="btn-shop btn-shop-outline" data-close-modal>Cancelar</button>
                    <button type="submit" class="btn-shop">Crear</button>
                </div>
            </form>
        </div>
    </div>

    @foreach ($categories as $category)
        <div class="modal modal--form" id="modal-category-edit-{{ $category->id }}" data-modal hidden>
            <div class="modal__backdrop" data-close-modal></div>
            <div class="modal__dialog modal__dialog--sm" role="dialog" aria-modal="true">
                <div class="modal__head">
                    <div>
                        <p class="modal__eyebrow">Editar</p>
                        <h3>{{ $category->name }}</h3>
                    </div>
                    <button type="button" class="modal__x" data-close-modal aria-label="Cerrar">×</button>
                </div>
                <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="modal__body">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label for="cat_edit_name_{{ $category->id }}">Nombre</label>
                        <input type="text" id="cat_edit_name_{{ $category->id }}" name="name" value="{{ $category->name }}" required>
                    </div>
                    <div class="form-group">
                        <label for="cat_edit_desc_{{ $category->id }}">Descripción</label>
                        <textarea id="cat_edit_desc_{{ $category->id }}" name="description">{{ $category->description }}</textarea>
                    </div>
                    <div class="modal__actions">
                        <button type="button" class="btn-shop btn-shop-outline" data-close-modal>Cancelar</button>
                        <button type="submit" class="btn-shop">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach
@endsection
