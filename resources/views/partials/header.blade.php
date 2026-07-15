@php
    $cartCount = 0;
    if (auth()->check() && auth()->user()->isCliente()) {
        $cartCount = auth()->user()->cartItems()->sum('quantity');
    }
@endphp

<header class="topbar">
    <div class="topbar__left">
        <button type="button" class="topbar__menu" data-sidebar-open aria-label="Abrir menú">
            <span></span><span></span><span></span>
        </button>
        <div class="topbar__search-wrap" data-live-search>
            <form method="GET" action="{{ route('products.index') }}" class="topbar__search" autocomplete="off">
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Buscar productos, servicios…" aria-label="Buscar" data-search-input>
                <button type="submit" aria-label="Buscar">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
                </button>
            </form>
            <div class="search-suggest" data-search-suggest hidden></div>
        </div>
    </div>

    <div class="topbar__right">
        @guest
            <a href="{{ route('login') }}" class="topbar__text">Ingresar</a>
            <a href="{{ route('register') }}" class="topbar__cta">Crear cuenta</a>
            <a href="{{ route('login') }}" class="cart-btn" title="Inicia sesión para usar el carrito" aria-label="Carrito">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <circle cx="9" cy="20" r="1.4"/><circle cx="18" cy="20" r="1.4"/>
                    <path d="M3 4h2l2.2 11h11.4l1.8-7H7.2"/>
                </svg>
            </a>
        @else
            @if (auth()->user()->isCliente())
                <a href="{{ route('cart.index') }}" class="cart-btn" title="Carrito" aria-label="Carrito">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="9" cy="20" r="1.4"/><circle cx="18" cy="20" r="1.4"/>
                        <path d="M3 4h2l2.2 11h11.4l1.8-7H7.2"/>
                    </svg>
                    @if ($cartCount > 0)
                        <span class="cart-badge">{{ $cartCount > 99 ? '99+' : $cartCount }}</span>
                    @endif
                </a>
            @endif

            <div class="avatar-menu" data-avatar-menu>
                <button type="button" class="avatar-btn" data-avatar-toggle aria-haspopup="true" aria-expanded="false" title="Mi cuenta">
                    <img src="{{ auth()->user()->avatarUrl() }}" alt="{{ auth()->user()->name }}" class="avatar-img" width="40" height="40">
                </button>
                <div class="avatar-dropdown" data-avatar-dropdown hidden>
                    <div class="avatar-dropdown__head">
                        <strong>{{ auth()->user()->name }}</strong>
                        <span>{{ auth()->user()->isAdmin() ? 'Administrador' : 'Cliente' }}</span>
                    </div>
                    <a href="{{ route('profile.edit') }}">Perfil</a>
                    <a href="{{ route('help') }}">Ayuda</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit">Cerrar sesión</button>
                    </form>
                </div>
            </div>
        @endguest
    </div>
</header>
