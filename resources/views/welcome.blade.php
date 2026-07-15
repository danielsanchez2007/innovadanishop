<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="DaniShop — tu tienda en línea confiable. Compra con seguridad y rapidez.">
    <title>DaniShop — Tu tienda en línea</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=dm-sans:400,500,600,700|fraunces:600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/main.css', 'resources/css/landing.css'])
</head>
<body class="landing">
    <nav class="landing-nav" aria-label="Principal">
        <div class="landing-nav__inner">
            <a href="{{ url('/') }}" class="landing-brand">
                <span class="landing-brand__mark" aria-hidden="true">D</span>
                <span class="landing-brand__name">DaniShop</span>
            </a>
            <div class="landing-nav__actions">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-primary">Ir al panel</a>
                @else
                    <a href="{{ route('login') }}" class="landing-nav__link">Iniciar sesión</a>
                    <a href="{{ route('register') }}" class="btn btn-primary">Registrarse</a>
                @endauth
            </div>
        </div>
    </nav>

    <header class="landing-hero">
        <div class="landing-hero__overlay" aria-hidden="true"></div>
        <div class="landing-hero__content">
            <p class="landing-hero__brand">DaniShop</p>
            <h1 class="landing-hero__title">Compras claras, envíos que llegan</h1>
            <p class="landing-hero__lead">
                Productos seleccionados, pago seguro y seguimiento simple. Todo en un solo lugar.
            </p>
            <div class="landing-hero__cta">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-hero-primary">Ir al panel</a>
                @else
                    <a href="{{ route('register') }}" class="btn btn-hero-primary">Crear cuenta</a>
                    <a href="{{ route('login') }}" class="btn btn-hero-secondary">Ya tengo cuenta</a>
                @endauth
            </div>
        </div>
    </header>

    <section class="landing-section" id="beneficios">
        <div class="landing-section__inner">
            <h2 class="landing-section__title">Por qué comprar aquí</h2>
            <p class="landing-section__lead">Diseñado para que compres con tranquilidad, sin pasos confusos.</p>
            <div class="landing-features">
                <article class="landing-feature">
                    <span class="landing-feature__icon" aria-hidden="true">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M3 7h13v10H3z"/><path d="M16 10h4l1 3v4h-5V10z"/><circle cx="7.5" cy="18.5" r="1.5"/><circle cx="17.5" cy="18.5" r="1.5"/></svg>
                    </span>
                    <h3>Envío ágil</h3>
                    <p>Despacho ordenado y seguimiento claro en cada pedido.</p>
                </article>
                <article class="landing-feature">
                    <span class="landing-feature__icon" aria-hidden="true">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20"/></svg>
                    </span>
                    <h3>Pagos seguros</h3>
                    <p>Tus datos protegidos con procesos estándar de la industria.</p>
                </article>
                <article class="landing-feature">
                    <span class="landing-feature__icon" aria-hidden="true">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                    </span>
                    <h3>Privacidad real</h3>
                    <p>Solo pedimos lo necesario para atender tu compra.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="landing-cta">
        <div class="landing-cta__inner">
            <h2>Empieza en minutos</h2>
            <p>Crea tu cuenta de cliente y accede a tu panel personal.</p>
            @guest
                <a href="{{ route('register') }}" class="btn btn-hero-primary">Registrarme gratis</a>
            @else
                <a href="{{ route('dashboard') }}" class="btn btn-hero-primary">Abrir mi panel</a>
            @endguest
        </div>
    </section>

    <footer class="landing-footer">
        <p>&copy; {{ date('Y') }} DaniShop. Todos los derechos reservados.</p>
    </footer>
</body>
</html>
