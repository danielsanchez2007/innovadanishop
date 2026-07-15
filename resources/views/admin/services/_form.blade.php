@php
    $service = $service ?? null;
    $idPrefix = $idPrefix ?? 'service';
@endphp

<div class="form-group">
    <label for="{{ $idPrefix }}_name">Nombre del servicio</label>
    <input type="text" id="{{ $idPrefix }}_name" name="name" value="{{ old('name', $service->name ?? '') }}" required>
    @error('name')<div class="form-error-text">{{ $message }}</div>@enderror
</div>

<div class="form-group">
    <label for="{{ $idPrefix }}_description">Descripción</label>
    <textarea id="{{ $idPrefix }}_description" name="description">{{ old('description', $service->description ?? '') }}</textarea>
</div>

<div class="form-group">
    <label class="check-line">
        <input type="checkbox" name="is_negotiable" value="1" data-negotiable-toggle
               @checked(old('is_negotiable', $service->is_negotiable ?? false))>
        <span>Precio a negociar (sin monto fijo)</span>
    </label>
</div>

<div class="form-group">
    <label for="{{ $idPrefix }}_price">Precio (opcional si se negocia)</label>
    <input type="number" id="{{ $idPrefix }}_price" name="price" data-price-field
           value="{{ old('price', $service->price ?? '') }}" min="0" step="0.01" placeholder="Ej: 150000">
    @error('price')<div class="form-error-text">{{ $message }}</div>@enderror
</div>

<div class="form-group">
    <label class="check-line">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $service->is_active ?? true))>
        <span>Servicio activo (visible públicamente)</span>
    </label>
</div>

<div class="form-group">
    <label for="{{ $idPrefix }}_cover_image">Imagen</label>
    <input type="file" id="{{ $idPrefix }}_cover_image" name="cover_image" accept="image/*">
    @if (!empty($service?->cover_image))
        <div class="media-thumbs">
            <div class="media-thumb"><img src="{{ asset('storage/'.$service->cover_image) }}" alt=""></div>
        </div>
    @endif
</div>
