@php
    $categoriesNav = \App\Models\Category::orderBy('name')->take(20)->get();
    $isAdmin = auth()->check() && auth()->user()->isAdmin();
    $isCliente = auth()->check() && auth()->user()->isCliente();
    $openCats = request()->filled('category') || request()->routeIs('admin.categories.*');
    $openAdmin = $isAdmin && (request()->routeIs('admin.*') || request()->routeIs('dashboard'));
@endphp

<aside class="sidebar" data-sidebar>
    <div class="sidebar__brand">
        <a href="{{ route('home') }}" class="sidebar__logo">
            <span class="sidebar__mark">D</span>
            <span>
                <strong>DaniShop</strong>
                <small>{{ $isAdmin ? 'Admin' : 'Marketplace' }}</small>
            </span>
        </a>
        <button type="button" class="sidebar__close" data-sidebar-close aria-label="Cerrar menú">×</button>
    </div>

    <nav class="sidebar__nav" aria-label="Menú principal">
        <div class="sidebar__group" data-nav-group>
            <button type="button" class="sidebar__group-btn" data-nav-toggle aria-expanded="true">
                <span>Explorar</span>
                <span class="sidebar__chevron">▾</span>
            </button>
            <div class="sidebar__group-body" data-nav-body>
                <a href="{{ route('home') }}" class="sidebar__link {{ request()->routeIs('home') ? 'is-active' : '' }}">Inicio</a>
                <a href="{{ route('products.index') }}" class="sidebar__link {{ request()->routeIs('products.*') && !request()->routeIs('admin.*') ? 'is-active' : '' }}">Productos</a>
                <a href="{{ route('services.index') }}" class="sidebar__link {{ request()->routeIs('services.*') && !request()->routeIs('admin.*') ? 'is-active' : '' }}">Servicios</a>
            </div>
        </div>

        @if ($categoriesNav->isNotEmpty())
            <div class="sidebar__group {{ $openCats ? 'is-open' : '' }}" data-nav-group>
                <button type="button" class="sidebar__group-btn" data-nav-toggle aria-expanded="{{ $openCats ? 'true' : 'false' }}">
                    <span>Categorías</span>
                    <span class="sidebar__chevron">▾</span>
                </button>
                <div class="sidebar__group-body" data-nav-body @if(!$openCats) hidden @endif>
                    @foreach ($categoriesNav as $cat)
                        <a href="{{ route('products.index', ['category' => $cat->id]) }}"
                           class="sidebar__link {{ request('category') == $cat->id ? 'is-active' : '' }}">
                            {{ $cat->name }}
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        @auth
            @if ($isCliente)
                <div class="sidebar__group is-open" data-nav-group>
                    <button type="button" class="sidebar__group-btn" data-nav-toggle aria-expanded="true">
                        <span>Mi cuenta</span>
                        <span class="sidebar__chevron">▾</span>
                    </button>
                    <div class="sidebar__group-body" data-nav-body>
                        <a href="{{ route('cart.index') }}" class="sidebar__link {{ request()->routeIs('cart.*') ? 'is-active' : '' }}">Carrito</a>
                        <a href="{{ route('dashboard') }}" class="sidebar__link {{ request()->routeIs('dashboard') ? 'is-active' : '' }}">Mi panel</a>
                        <a href="{{ route('profile.edit') }}" class="sidebar__link {{ request()->routeIs('profile.*') ? 'is-active' : '' }}">Perfil</a>
                        <a href="{{ route('help') }}" class="sidebar__link {{ request()->routeIs('help') ? 'is-active' : '' }}">Ayuda</a>
                    </div>
                </div>
            @endif

            @if ($isAdmin)
                <div class="sidebar__group {{ $openAdmin ? 'is-open' : 'is-open' }}" data-nav-group>
                    <button type="button" class="sidebar__group-btn" data-nav-toggle aria-expanded="true">
                        <span>Administración</span>
                        <span class="sidebar__chevron">▾</span>
                    </button>
                    <div class="sidebar__group-body" data-nav-body>
                        <a href="{{ route('dashboard') }}" class="sidebar__link {{ request()->routeIs('dashboard') ? 'is-active' : '' }}">Panel</a>
                        <a href="{{ route('admin.products.index') }}" class="sidebar__link {{ request()->routeIs('admin.products.*') ? 'is-active' : '' }}">Productos</a>
                        <a href="{{ route('admin.services.index') }}" class="sidebar__link {{ request()->routeIs('admin.services.*') ? 'is-active' : '' }}">Servicios</a>
                        <a href="{{ route('admin.categories.index') }}" class="sidebar__link {{ request()->routeIs('admin.categories.*') ? 'is-active' : '' }}">Categorías</a>
                        <a href="{{ route('admin.products.index', ['open' => 'create']) }}" class="sidebar__link">+ Producto</a>
                        <a href="{{ route('admin.services.index', ['open' => 'create']) }}" class="sidebar__link">+ Servicio</a>
                        <a href="{{ route('profile.edit') }}" class="sidebar__link {{ request()->routeIs('profile.*') ? 'is-active' : '' }}">Perfil</a>
                        <a href="{{ route('help') }}" class="sidebar__link {{ request()->routeIs('help') ? 'is-active' : '' }}">Ayuda</a>
                    </div>
                </div>
            @endif
        @else
            <div class="sidebar__group is-open" data-nav-group>
                <button type="button" class="sidebar__group-btn" data-nav-toggle aria-expanded="true">
                    <span>Cuenta</span>
                    <span class="sidebar__chevron">▾</span>
                </button>
                <div class="sidebar__group-body" data-nav-body>
                    <a href="{{ route('login') }}" class="sidebar__link">Iniciar sesión</a>
                    <a href="{{ route('register') }}" class="sidebar__link">Registrarse</a>
                </div>
            </div>
        @endauth
    </nav>
</aside>
