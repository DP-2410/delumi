@php
    $contactos = config('delumi.whatsapp');
    $carritoCant = array_sum(session('carrito', []));
    $mensaje = urlencode('Hola Delumi, quisiera más información.');
@endphp
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo', 'Delumi - Bocaditos & Detalles')</title>
    <link rel="icon" href="{{ asset('img/logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&family=Quicksand:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script>document.documentElement.classList.add('js')</script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col">
    <div class="aviso">
        <div class="max-w-6xl mx-auto px-4 py-1.5 flex flex-wrap justify-between items-center gap-x-4 gap-y-1">
            <span>Bocaditos y detalles hechos a mano</span>
            <span class="flex gap-4">
                @foreach ($contactos as $c)
                    <a href="https://wa.me/{{ $c['numero'] }}?text={{ $mensaje }}" target="_blank">{{ $c['nombre'] }}: +{{ $c['numero'] }}</a>
                @endforeach
            </span>
        </div>
    </div>

    <header class="cabecera sticky top-0 z-40" x-data="{ menu: false, user: false }">
        <div class="max-w-6xl mx-auto px-4 py-2 flex items-center justify-between gap-4">
            <a href="{{ route('tienda') }}" class="flex items-center gap-2">
                <img src="{{ asset('img/logo.png') }}" alt="Delumi" class="h-14 w-14 object-contain">
                <span class="titulo-cursivo text-3xl" style="color: var(--rosa-fuerte)">Delumi</span>
            </a>

            <nav class="hidden md:flex items-center gap-8 text-sm">
                <a href="{{ route('tienda') }}" class="nav-link {{ request()->routeIs('tienda') ? 'activo' : '' }}">Inicio</a>
                <a href="{{ route('tienda') }}#productos" class="nav-link">Productos</a>
                @if (Route::has('combo'))
                    <a href="{{ route('combo') }}" class="nav-link {{ request()->routeIs('combo') ? 'activo' : '' }}">Arma tu combo</a>
                @endif
                @if (Route::has('asistente'))
                    <a href="{{ route('asistente') }}" class="nav-link {{ request()->routeIs('asistente') ? 'activo' : '' }}">Asistente</a>
                @endif
                <a href="{{ route('tienda') }}#contacto" class="nav-link">Contacto</a>
            </nav>

            <div class="flex items-center gap-3">
                <a href="{{ route('carrito') }}" class="icono-btn" aria-label="Carrito">
                    <svg viewBox="0 0 24 24"><path d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z"/></svg>
                    @if ($carritoCant > 0)
                        <span class="badge">{{ $carritoCant }}</span>
                    @endif
                </a>

                @auth
                    <div class="relative">
                        <button type="button" class="icono-btn" @click="user = !user" aria-label="Mi cuenta">
                            <svg viewBox="0 0 24 24"><path d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z"/></svg>
                        </button>
                        <div class="menu-user" x-show="user" x-cloak x-transition @click.outside="user = false">
                            <p class="px-3 py-2 text-xs text-gray-500">Hola, {{ auth()->user()->name }}</p>
                            <a href="{{ route('pedidos.index') }}">Mis pedidos</a>
                            <a href="{{ route('dashboard') }}">Mi cuenta</a>
                            @if (auth()->user()->rol === 'admin')
                                <a href="{{ route('admin.inicio') }}" style="color: var(--violeta)">Panel admin</a>
                            @endif
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit">Cerrar sesión</button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="btn" style="padding:.5rem 1.4rem">Ingresar</a>
                @endauth

                <button type="button" class="icono-btn md:hidden" @click="menu = !menu" aria-label="Menú">
                    <svg viewBox="0 0 24 24" x-show="!menu"><path d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/></svg>
                    <svg viewBox="0 0 24 24" x-show="menu" x-cloak><path d="M6 18 18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>

        <div class="menu-movil md:hidden" x-show="menu" x-cloak x-transition>
            <a href="{{ route('tienda') }}">Inicio</a>
            <a href="{{ route('tienda') }}#productos">Productos</a>
            @if (Route::has('combo'))
                <a href="{{ route('combo') }}">Arma tu combo</a>
            @endif
            @if (Route::has('asistente'))
                <a href="{{ route('asistente') }}">Asistente</a>
            @endif
            <a href="{{ route('tienda') }}#contacto">Contacto</a>
        </div>
    </header>

    <main class="flex-1 w-full">
        <div class="max-w-6xl mx-auto px-4 pt-4">
            @if (session('ok'))
                <div class="bg-green-100 text-green-800 p-3 rounded-2xl mb-4">{{ session('ok') }}</div>
            @endif
            @if (session('error'))
                <div class="bg-red-100 text-red-800 p-3 rounded-2xl mb-4">{{ session('error') }}</div>
            @endif
        </div>

        @yield('contenido')
    </main>

    <footer class="pie" id="contacto">
        <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-4 gap-8">
            <div class="md:col-span-2">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('img/logo.png') }}" class="h-20" alt="Delumi">
                    <div>
                        <p class="titulo-cursivo text-4xl" style="color: var(--rosa-fuerte)">Delumi</p>
                        <p class="text-xs tracking-[.3em] uppercase text-gray-600">Bocaditos &amp; Detalles</p>
                    </div>
                </div>
                <p class="text-sm text-gray-700 mt-3 max-w-sm">Pequeños detalles hechos con amor para endulzar tus momentos más especiales.</p>
            </div>
            <div>
                <h4>Explora</h4>
                <a href="{{ route('tienda') }}">Inicio</a>
                <a href="{{ route('tienda') }}#productos">Productos</a>
                @if (Route::has('combo'))
                    <a href="{{ route('combo') }}">Arma tu combo</a>
                @endif
                @if (Route::has('asistente'))
                    <a href="{{ route('asistente') }}">Asistente de regalos</a>
                @endif
                <a href="{{ route('carrito') }}">Mi carrito</a>
            </div>
            <div>
                <h4>Contáctanos</h4>
                @foreach ($contactos as $c)
                    <a href="https://wa.me/{{ $c['numero'] }}?text={{ $mensaje }}" target="_blank">{{ $c['nombre'] }}: +{{ $c['numero'] }}</a>
                @endforeach
                <div class="mt-3">
                    <a href="{{ config('delumi.instagram') }}" class="red-pill">Instagram</a>
                    <a href="{{ config('delumi.tiktok') }}" class="red-pill">TikTok</a>
                    <a href="{{ config('delumi.facebook') }}" class="red-pill">Facebook</a>
                </div>
            </div>
        </div>
        <p class="text-center text-xs text-gray-600 mt-10">© {{ date('Y') }} Delumi. Todos los derechos reservados.</p>
    </footer>

    <div class="wa-grupo" x-data="{ abierto: false }" @click.outside="abierto = false">
        <div class="wa-menu" x-show="abierto" x-cloak x-transition>
            <p class="wa-titulo">Escríbenos por WhatsApp</p>
            @foreach ($contactos as $c)
                <a href="https://wa.me/{{ $c['numero'] }}?text={{ $mensaje }}" target="_blank">
                    {{ $c['nombre'] }}
                    <small>+{{ $c['numero'] }}</small>
                </a>
            @endforeach
        </div>
        <button type="button" class="wa-flotante" @click="abierto = !abierto" aria-label="WhatsApp">
            <svg viewBox="0 0 24 24"><path d="M8.625 12a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H8.25m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H12m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 0 1-2.555-.337A5.972 5.972 0 0 1 5.41 20.97a5.969 5.969 0 0 1-.474-.065 4.48 4.48 0 0 0 .978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25Z"/></svg>
        </button>
    </div>

    <script>
        const obs = new IntersectionObserver((items) => {
            items.forEach(i => { if (i.isIntersecting) { i.target.classList.add('visible'); obs.unobserve(i.target); } });
        }, { threshold: .12 });
        document.querySelectorAll('.aparece').forEach(el => obs.observe(el));
    </script>
</body>
</html>