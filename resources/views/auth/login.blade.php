<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Iniciar sesión — DaniShop</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=manrope:400,500,600,700|sora:600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/main.css', 'resources/css/auth.css', 'resources/css/shop.css', 'resources/js/app.js'])
</head>
<body class="auth-page">
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <a href="{{ url('/') }}" class="auth-logo" aria-label="DaniShop inicio">D</a>
                <h1 class="auth-title">Iniciar sesión</h1>
                <p class="auth-subtitle">Bienvenido de nuevo a DaniShop</p>
            </div>

            @if (session('status'))
                <div class="success-message">{{ session('status') }}</div>
            @endif
            @if (session('error'))
                <div class="error-message">{{ session('error') }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="auth-form">
                @csrf

                <div class="form-group">
                    <label for="email" class="form-label">Correo electrónico</label>
                    <input type="email" id="email" name="email" class="form-input"
                           value="{{ old('email') }}" placeholder="tu@email.com" required autofocus autocomplete="username">
                    @error('email')
                        <div class="form-error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Contraseña</label>
                    <div class="password-field">
                        <input type="password" id="password" name="password" class="form-input"
                               placeholder="••••••••" required autocomplete="current-password">
                        <button type="button" class="password-toggle" data-password-toggle="password" aria-label="Mostrar contraseña">
                            <svg class="icon-eye" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/><circle cx="12" cy="12" r="3"/></svg>
                            <svg class="icon-eye-off" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M17.94 17.94A10.94 10.94 0 0 1 12 19c-7 0-11-7-11-7a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A10.94 10.94 0 0 1 12 5c7 0 11 7 11 7a18.5 18.5 0 0 1-2.16 3.19"/><path d="M14.12 14.12a3 3 0 1 1-4.24-4.24"/><path d="M1 1l22 22"/></svg>
                        </button>
                    </div>
                    @error('password')
                        <div class="form-error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group form-group--row">
                    <label class="checkbox-group">
                        <input type="checkbox" id="remember" name="remember" class="checkbox-input">
                        <span class="checkbox-label">Recuérdame</span>
                    </label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="auth-footer-link">¿Olvidaste tu contraseña?</a>
                    @endif
                </div>

                <button type="submit" class="auth-submit">Entrar</button>
            </form>

            @if (config('services.google.client_id'))
                <div class="auth-divider">
                    <span class="auth-divider-text">O continúa con</span>
                </div>
                <div class="auth-social">
                    <a href="{{ route('google.login') }}" class="social-button">Google</a>
                </div>
            @endif

            <div class="auth-footer">
                <div class="auth-footer-text">
                    ¿No tienes cuenta?
                    <a href="{{ route('register') }}" class="auth-footer-link">Regístrate</a>
                </div>
                <a href="{{ url('/') }}" class="auth-back">← Volver al inicio</a>
            </div>
        </div>
    </div>
</body>
</html>
