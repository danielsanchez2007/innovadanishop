<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'DaniShop')</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=manrope:400,500,600,700|sora:600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/main.css', 'resources/css/shop.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="shell-body">
    <div class="shell" data-shell>
        @include('partials.sidebar')

        <div class="shell-main">
            @include('partials.header')

            <main class="shell-content">
                @yield('content')
            </main>
        </div>

        <div class="shell-overlay" data-sidebar-overlay hidden></div>
    </div>

    <div class="toast" data-toast hidden>
        <div class="toast__card" data-toast-card>
            <div class="toast__icon" data-toast-icon>✓</div>
            <div>
                <strong data-toast-title>Listo</strong>
                <p data-toast-message></p>
            </div>
            <button type="button" class="toast__close" data-toast-close aria-label="Cerrar">×</button>
        </div>
    </div>

    <div class="modal" data-confirm-modal hidden>
        <div class="modal__backdrop" data-confirm-cancel></div>
        <div class="modal__dialog modal__dialog--sm" role="dialog" aria-modal="true" aria-labelledby="confirmTitle">
            <div class="modal__head">
                <div>
                    <p class="modal__eyebrow">Confirmación</p>
                    <h3 id="confirmTitle" data-confirm-title>Confirmar</h3>
                </div>
                <button type="button" class="modal__x" data-confirm-cancel aria-label="Cerrar">×</button>
            </div>
            <div class="modal__body">
                <p data-confirm-message class="modal__text">¿Deseas continuar?</p>
                <div class="modal__actions">
                    <button type="button" class="btn-shop btn-shop-outline" data-confirm-cancel>Cancelar</button>
                    <button type="button" class="btn-shop btn-shop-danger" data-confirm-ok>Eliminar</button>
                </div>
            </div>
        </div>
    </div>

    @if (session('status'))
        <script>window.__flashStatus = @json(session('status'));</script>
    @endif
    @if (session('error'))
        <script>window.__flashError = @json(session('error'));</script>
    @endif
    @if ($errors->any())
        <script>
            window.__flashError = @json($errors->first());
            window.__openModalOnLoad = @json(old('_modal'));
        </script>
    @endif

    @stack('scripts')
</body>
</html>
