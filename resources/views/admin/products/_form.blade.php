@php
    $product = $product ?? null;
    $idPrefix = $idPrefix ?? 'product';
@endphp

<div class="form-group">
    <label for="{{ $idPrefix }}_name">Nombre</label>
    <input type="text" id="{{ $idPrefix }}_name" name="name" value="{{ old('name', $product->name ?? '') }}" required>
    @error('name')<div class="form-error-text">{{ $message }}</div>@enderror
</div>

<div class="form-group">
    <label for="{{ $idPrefix }}_category_id">Categoría</label>
    <select id="{{ $idPrefix }}_category_id" name="category_id">
        <option value="">Sin categoría</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id ?? '') == $category->id)>{{ $category->name }}</option>
        @endforeach
    </select>
</div>

<div class="form-group">
    <label for="{{ $idPrefix }}_description">Descripción</label>
    <textarea id="{{ $idPrefix }}_description" name="description">{{ old('description', $product->description ?? '') }}</textarea>
</div>

<div class="form-row">
    <div class="form-group">
        <label for="{{ $idPrefix }}_price">Precio</label>
        <input type="number" id="{{ $idPrefix }}_price" name="price" value="{{ old('price', $product->price ?? '0') }}" min="0" step="0.01" required>
        @error('price')<div class="form-error-text">{{ $message }}</div>@enderror
    </div>
    <div class="form-group">
        <label for="{{ $idPrefix }}_stock">Stock</label>
        <input type="number" id="{{ $idPrefix }}_stock" name="stock" value="{{ old('stock', $product->stock ?? '0') }}" min="0" required>
        @error('stock')<div class="form-error-text">{{ $message }}</div>@enderror
    </div>
</div>

<div class="form-group">
    <label class="check-line">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active ?? true))>
        <span>Producto activo (visible para clientes)</span>
    </label>
</div>

<div class="form-group">
    <label for="{{ $idPrefix }}_cover_image">Imagen de portada</label>
    <input type="file" id="{{ $idPrefix }}_cover_image" name="cover_image" accept="image/*">
    @if (!empty($product?->cover_image))
        <div class="media-thumbs">
            <div class="media-thumb"><img src="{{ asset('storage/'.$product->cover_image) }}" alt=""></div>
        </div>
    @endif
</div>

<div class="form-group">
    <label for="{{ $idPrefix }}_images">Imágenes adicionales</label>
    <input type="file" id="{{ $idPrefix }}_images" name="images[]" accept="image/*" multiple>
</div>

<div class="form-group">
    <label for="{{ $idPrefix }}_videos">Videos (mp4, webm)</label>
    <input type="file" id="{{ $idPrefix }}_videos" name="videos[]" accept="video/mp4,video/webm,video/quicktime" multiple>
</div>

@if (!empty($product) && $product->media && $product->media->isNotEmpty())
    <div class="form-group">
        <label>Medios actuales</label>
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
                        <button type="submit" class="btn-shop btn-shop-sm btn-shop-danger" style="width:100%;">Quitar</button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>
@endif
