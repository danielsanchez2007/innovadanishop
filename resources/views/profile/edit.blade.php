@extends('layouts.shop')

@section('title', 'Mi perfil — DaniShop')

@section('content')
    <div class="page-toolbar">
        <div>
            <h1>Mi perfil</h1>
            <p>Actualiza tu foto, nombre y correo.</p>
        </div>
    </div>

    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="form-panel">
        @csrf
        @method('PATCH')

        <div class="form-group" style="text-align:center;">
            <img src="{{ $user->avatarUrl() }}" alt="{{ $user->name }}" style="width:96px;height:96px;border-radius:999px;object-fit:cover;border:3px solid #0d9488;">
        </div>

        <div class="form-group">
            <label for="avatar">Foto de perfil</label>
            <input type="file" id="avatar" name="avatar" accept="image/*">
            @error('avatar')<div class="form-error-text">{{ $message }}</div>@enderror
        </div>

        @if ($user->avatar)
            <div class="form-group">
                <label>
                    <input type="checkbox" name="remove_avatar" value="1">
                    Quitar foto actual
                </label>
            </div>
        @endif

        <div class="form-group">
            <label for="name">Nombre</label>
            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required>
            @error('name')<div class="form-error-text">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label for="email">Correo</label>
            <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required>
            @error('email')<div class="form-error-text">{{ $message }}</div>@enderror
        </div>

        <button type="submit" class="btn-shop">Guardar perfil</button>
    </form>

    <div class="form-panel" style="margin-top:1.25rem;">
        <h3 style="margin:0 0 1rem;">Cambiar contraseña</h3>
        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="current_password">Contraseña actual</label>
                <div class="password-field">
                    <input type="password" id="current_password" name="current_password" class="form-input" autocomplete="current-password">
                    <button type="button" class="password-toggle" data-password-toggle="current_password" aria-label="Mostrar contraseña">
                        <svg class="icon-eye" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/><circle cx="12" cy="12" r="3"/></svg>
                        <svg class="icon-eye-off" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M17.94 17.94A10.94 10.94 0 0 1 12 19c-7 0-11-7-11-7a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A10.94 10.94 0 0 1 12 5c7 0 11 7 11 7a18.5 18.5 0 0 1-2.16 3.19"/><path d="M14.12 14.12a3 3 0 1 1-4.24-4.24"/><path d="M1 1l22 22"/></svg>
                    </button>
                </div>
                @error('current_password', 'updatePassword')<div class="form-error-text">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label for="password">Nueva contraseña</label>
                <div class="password-field">
                    <input type="password" id="password" name="password" class="form-input" autocomplete="new-password">
                    <button type="button" class="password-toggle" data-password-toggle="password" aria-label="Mostrar contraseña">
                        <svg class="icon-eye" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/><circle cx="12" cy="12" r="3"/></svg>
                        <svg class="icon-eye-off" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M17.94 17.94A10.94 10.94 0 0 1 12 19c-7 0-11-7-11-7a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A10.94 10.94 0 0 1 12 5c7 0 11 7 11 7a18.5 18.5 0 0 1-2.16 3.19"/><path d="M14.12 14.12a3 3 0 1 1-4.24-4.24"/><path d="M1 1l22 22"/></svg>
                    </button>
                </div>
                @error('password', 'updatePassword')<div class="form-error-text">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation">Confirmar nueva contraseña</label>
                <div class="password-field">
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-input" autocomplete="new-password">
                    <button type="button" class="password-toggle" data-password-toggle="password_confirmation" aria-label="Mostrar contraseña">
                        <svg class="icon-eye" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/><circle cx="12" cy="12" r="3"/></svg>
                        <svg class="icon-eye-off" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M17.94 17.94A10.94 10.94 0 0 1 12 19c-7 0-11-7-11-7a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A10.94 10.94 0 0 1 12 5c7 0 11 7 11 7a18.5 18.5 0 0 1-2.16 3.19"/><path d="M14.12 14.12a3 3 0 1 1-4.24-4.24"/><path d="M1 1l22 22"/></svg>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn-shop">Actualizar contraseña</button>
        </form>
    </div>
@endsection
