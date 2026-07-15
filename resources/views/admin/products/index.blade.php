@extends('layouts.shop')

@section('title', 'Gestionar productos — DaniShop')

@section('content')
    <div class="page-toolbar">
        <div>
            <h1>Productos</h1>
            <p>Gestiona catálogo, stock y medios desde modales.</p>
        </div>
        <div style="display:flex;gap:0.5rem;flex-wrap:wrap;">
            <a href="{{ route('admin.categories.index') }}" class="btn-shop btn-shop-outline">Categorías</a>
            <button type="button" class="btn-shop" data-open-modal="modal-product-create">+ Nuevo producto</button>
        </div>
    </div>

    <form method="GET" class="filters-bar" style="grid-template-columns: 1.5fr 1fr 1fr auto;">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Buscar...">
        <select name="category">
            <option value="">Todas las categorías</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        <select name="stock">
            <option value="">Todo el stock</option>
            <option value="in" @selected(request('stock') === 'in')>Con stock</option>
            <option value="out" @selected(request('stock') === 'out')>Sin stock</option>
        </select>
        <button type="submit">Filtrar</button>
    </form>

    @if ($products->isEmpty())
        <div class="empty-state">
            <p>Aún no hay productos.</p>
            <button type="button" class="btn-shop" data-open-modal="modal-product-create" style="margin-top:1rem;">Crear el primero</button>
        </div>
    @else
        <div class="product-grid">
            @foreach ($products as $product)
                <article class="product-card">
                    <div class="product-card__media">
                        @if ($product->coverUrl())
                            <img src="{{ $product->coverUrl() }}" alt="{{ $product->name }}">
                        @else
                            <img src="https://placehold.co/600x600/f3eefe/5b21b6?text=DaniShop" alt="">
                        @endif
                    </div>
                    <div class="product-card__body">
                        <span class="product-card__cat">{{ $product->category->name ?? 'Sin categoría' }}</span>
                        <strong class="product-card__name">{{ $product->name }}</strong>
                        <div class="product-card__price">${{ number_format($product->price, 0, ',', '.') }}</div>
                        <div class="product-card__meta">
                            Stock: {{ $product->stock }} · {{ $product->is_active ? 'Activo' : 'Inactivo' }}
                        </div>
                        <div class="product-card__actions">
                            <button type="button" class="btn-shop btn-shop-sm" data-open-modal="modal-product-edit-{{ $product->id }}">Editar</button>
                            <form method="POST" action="{{ route('admin.products.destroy', $product) }}"
                                  data-confirm="¿Eliminar el producto «{{ $product->name }}»? Esta acción no se puede deshacer."
                                  data-confirm-title="Eliminar producto"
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
        <div class="pagination-wrap">{{ $products->links() }}</div>
    @endif

    @if (!empty($openModal))
        <script>window.__openModalOnLoad = @json($openModal);</script>
    @endif

    {{-- Modal crear --}}
    <div class="modal modal--form" id="modal-product-create" data-modal hidden>
        <div class="modal__backdrop" data-close-modal></div>
        <div class="modal__dialog modal__dialog--lg" role="dialog" aria-modal="true">
            <div class="modal__head">
                <div>
                    <p class="modal__eyebrow">Catálogo</p>
                    <h3>Nuevo producto</h3>
                </div>
                <button type="button" class="modal__x" data-close-modal aria-label="Cerrar">×</button>
            </div>
            <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data" class="modal__body">
                @csrf
                @include('admin.products._form', ['product' => null, 'idPrefix' => 'product_create'])
                <div class="modal__actions">
                    <button type="button" class="btn-shop btn-shop-outline" data-close-modal>Cancelar</button>
                    <button type="submit" class="btn-shop">Crear producto</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modales editar --}}
    @foreach ($products as $product)
        <div class="modal modal--form" id="modal-product-edit-{{ $product->id }}" data-modal hidden>
            <div class="modal__backdrop" data-close-modal></div>
            <div class="modal__dialog modal__dialog--lg" role="dialog" aria-modal="true">
                <div class="modal__head">
                    <div>
                        <p class="modal__eyebrow">Editar</p>
                        <h3>{{ $product->name }}</h3>
                    </div>
                    <button type="button" class="modal__x" data-close-modal aria-label="Cerrar">×</button>
                </div>
                <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data" class="modal__body">
                    @csrf
                    @method('PUT')
                    @include('admin.products._form', ['product' => $product, 'idPrefix' => 'product_edit_'.$product->id])
                    <div class="modal__actions">
                        <button type="button" class="btn-shop btn-shop-outline" data-close-modal>Cancelar</button>
                        <button type="submit" class="btn-shop">Guardar cambios</button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach
@endsection
