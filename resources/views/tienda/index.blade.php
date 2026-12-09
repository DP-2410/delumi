@extends('layouts.tienda')
@section('titulo', 'Delumi - Bocaditos & Detalles')

@php
    $wa = config('delumi.whatsapp')[0]['numero'];
    $totalProductos = $categorias->sum('productos_count');
    $estrella = 'M12 0l2.5 9.5L24 12l-9.5 2.5L12 24l-2.5-9.5L0 12l9.5-2.5z';
@endphp

@section('contenido')
{{-- HERO --}}
<section class="hero">
    <div class="hero-glow" style="width:22rem;height:22rem;background:#F8B4CB;top:-6rem;left:-6rem"></div>
    <div class="hero-glow" style="width:20rem;height:20rem;background:#CDB7EE;top:2rem;right:-5rem"></div>

    <span class="confeti" style="top:18%;left:6%;width:14px;height:14px;background:var(--rosa);border-radius:50%"></span>
    <span class="confeti" style="top:60%;left:3%;width:10px;height:10px;background:var(--violeta);transform:rotate(45deg);border-radius:2px;animation-delay:1.2s"></span>
    <span class="confeti" style="top:12%;right:8%;width:12px;height:12px;background:var(--rosa-fuerte);border-radius:50%;animation-delay:2s"></span>
    <span class="confeti" style="top:55%;right:5%;width:16px;height:16px;background:#fff;border:3px solid var(--rosa-borde);border-radius:50%;animation-delay:.6s"></span>
    <span class="confeti" style="top:35%;left:46%;width:9px;height:9px;background:var(--violeta);border-radius:50%;animation-delay:3s"></span>

    <div class="contenido max-w-6xl mx-auto flex flex-col-reverse md:flex-row items-center gap-10">
        <div class="flex-1 text-center md:text-left">
            <p class="text-xs tracking-[.35em] uppercase font-bold" style="color: var(--violeta)">Bocaditos &amp; Detalles</p>
            <h1 class="titulo-cursivo text-7xl md:text-8xl leading-none mt-2" style="color: var(--rosa-fuerte); text-shadow: 0 6px 24px rgba(228,155,179,.6)">Delumi</h1>
            <p class="mt-4 text-lg max-w-md mx-auto md:mx-0">Pequeños detalles hechos con amor para endulzar tus momentos más especiales.</p>
            <div class="mt-7 flex flex-wrap gap-3 justify-center md:justify-start">
                <a href="#productos" class="btn">Ver productos</a>
                @if (Route::has('combo'))
                    <a href="{{ route('combo') }}" class="btn-borde">Arma tu combo</a>
                @endif
            </div>
            <div class="mt-6 flex flex-wrap gap-2 justify-center md:justify-start">
                <span class="mini-chip"><i class="sep" style="background:var(--rosa-fuerte)"></i>Hecho a mano</span>
                <span class="mini-chip"><i class="sep" style="background:var(--violeta)"></i>Personalizable</span>
                <span class="mini-chip"><i class="sep" style="background:var(--rosa)"></i>Atención por WhatsApp</span>
            </div>
        </div>

        <div class="relative">
            <div class="sticker-circulo">
                <img src="{{ asset('img/osito.png') }}" alt="Osito pastelero" class="osito-flota">
            </div>
            <span class="brillo" style="top:-.5rem;right:1rem;width:2rem;height:2rem"><svg viewBox="0 0 24 24"><path d="{{ $estrella }}"/></svg></span>
            <span class="brillo" style="top:3rem;left:-1.5rem;width:1.2rem;height:1.2rem;animation-delay:.8s"><svg viewBox="0 0 24 24"><path d="{{ $estrella }}"/></svg></span>
            <span class="brillo" style="bottom:1rem;right:-1.2rem;width:1.5rem;height:1.5rem;animation-delay:1.5s"><svg viewBox="0 0 24 24"><path d="{{ $estrella }}"/></svg></span>
        </div>
    </div>

    <div class="papel-capas">
        <svg class="capa-1" viewBox="0 0 1440 160" preserveAspectRatio="none"><path style="fill:#E3D4F4" d="M0,70 C200,10 420,130 700,70 C980,10 1200,120 1440,50 L1440,160 L0,160Z"/></svg>
        <svg class="capa-2" viewBox="0 0 1440 160" preserveAspectRatio="none"><path style="fill:#F6B3C8" d="M0,95 C240,150 480,40 760,95 C1040,150 1240,60 1440,100 L1440,160 L0,160Z"/></svg>
        <svg class="capa-3" viewBox="0 0 1440 160" preserveAspectRatio="none"><path style="fill:#FFF3F7" d="M0,125 C260,90 520,150 800,120 C1080,90 1260,140 1440,115 L1440,160 L0,160Z"/></svg>
    </div>
</section>

{{-- CINTA --}}
<div class="cinta">
    <div class="cinta-pista">
        @for ($i = 0; $i < 4; $i++)
            <span>Hecho a mano</span><i class="sep"></i>
            <span>Bocaditos &amp; Detalles</span><i class="sep"></i>
            <span>Personalizado con amor</span><i class="sep"></i>
            <span>Delumi</span><i class="sep"></i>
            <span>Regalos que enamoran</span><i class="sep"></i>
        @endfor
    </div>
</div>

<div class="max-w-6xl mx-auto px-4">
    {{-- PRODUCTOS --}}
    <div class="text-center mb-8 aparece">
        <p class="text-xs tracking-[.3em] uppercase font-bold" style="color: var(--violeta)">Nuestra colección</p>
        <h2 id="productos" class="titulo-cursivo text-5xl" style="color: var(--rosa-fuerte); scroll-margin-top: 6rem">Nuestros productos</h2>
        <div class="divisor"><i class="sep" style="background:var(--rosa)"></i></div>
    </div>

    <form method="GET" action="{{ route('tienda') }}#productos" class="flex flex-col md:flex-row gap-3 items-stretch md:items-center mb-6 aparece">
        @if (request('categoria'))
            <input type="hidden" name="categoria" value="{{ request('categoria') }}">
        @endif
        <div class="buscador flex-1">
            <svg viewBox="0 0 24 24"><path d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/></svg>
            <input type="text" name="buscar" value="{{ request('buscar') }}" placeholder="Buscar productos">
        </div>
        <select name="orden" class="orden" onchange="this.form.submit()">
            <option value="">Más recientes</option>
            <option value="precio_asc" @selected(request('orden') === 'precio_asc')>Precio: menor a mayor</option>
            <option value="precio_desc" @selected(request('orden') === 'precio_desc')>Precio: mayor a menor</option>
        </select>
        <button class="btn">Buscar</button>
    </form>

    <div class="flex flex-wrap gap-2 justify-center mb-10 aparece">
        <a href="{{ route('tienda', array_filter(['buscar' => request('buscar'), 'orden' => request('orden')])) }}#productos"
           class="chip {{ request('categoria') ? '' : 'activo' }}">Todos <small>({{ $totalProductos }})</small></a>
        @foreach ($categorias as $c)
            <a href="{{ route('tienda', array_filter(['categoria' => $c->id, 'buscar' => request('buscar'), 'orden' => request('orden')])) }}#productos"
               class="chip {{ request('categoria') == $c->id ? 'activo' : '' }}">{{ $c->nombre }} <small>({{ $c->productos_count }})</small></a>
        @endforeach
    </div>

        @if ($productos->isEmpty())
        <div class="papel-card max-w-md mx-auto">
            <h3 class="font-bold text-lg">No encontramos productos</h3>
            <p class="text-sm text-gray-600 mt-1 mb-4">Prueba con otra búsqueda o mira toda la colección.</p>
            <a href="{{ route('tienda') }}#productos" class="btn">Ver todos</a>
        </div>
    @else
        <div x-data="{ abierto: false, p: {}, cant: 1 }" @keydown.escape.window="abierto = false">

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-8 gap-y-12 px-2">
                @foreach ($productos as $producto)
                    @php
                        $datos = [
                            'id' => $producto->id,
                            'nombre' => $producto->nombre,
                            'categoria' => $producto->categoria->nombre,
                            'descripcion' => $producto->descripcion,
                            'ingredientes' => $producto->ingredientes,
                            'detalle' => $producto->detalle,
                            'precio' => number_format($producto->precio, 2),
                            'stock' => (int) $producto->stock,
                            'imagen' => $producto->imagen ? asset('storage/'.$producto->imagen) : asset('img/osito.png'),
                            'sinFoto' => !$producto->imagen,
                        ];
                    @endphp

                    <div class="polaroid aparece">
                        <div class="foto-wrap foto-zoom" role="button" tabindex="0"
                             aria-label="Ver detalle de {{ $producto->nombre }}"
                             @click="p = @js($datos); cant = 1; abierto = true"
                             @keydown.enter="p = @js($datos); cant = 1; abierto = true">
                            <span class="lupa">Ver detalle</span>
                            <div class="foto {{ $producto->imagen ? '' : 'foto-vacia' }}">
                                @if ($producto->imagen)
                                    <img src="{{ asset('storage/'.$producto->imagen) }}" alt="{{ $producto->nombre }}">
                                @else
                                    <img src="{{ asset('img/osito.png') }}" alt="Delumi">
                                @endif
                            </div>
                            <span class="precio-sticker">S/ {{ number_format($producto->precio, 2) }}</span>
                        </div>

                        <span class="etiqueta self-start">{{ $producto->categoria->nombre }}</span>
                        <h3 class="text-lg font-bold mt-2">{{ $producto->nombre }}</h3>
                        <p class="text-sm text-gray-600 flex-1 mb-2">{{ \Illuminate\Support\Str::limit($producto->descripcion, 90) }}</p>

                        @if ($producto->stock > 0)
                            <p class="stock {{ $producto->stock <= 3 ? 'stock-bajo' : 'stock-ok' }}">
                                {{ $producto->stock <= 3 ? 'Últimas '.$producto->stock.' unidades' : 'Stock: '.$producto->stock.' unidades' }}
                            </p>

                            <form method="POST" action="{{ route('combo.agregar') }}" x-data="{ cant: 1, max: {{ (int) $producto->stock }} }">
                                @csrf
                                <input type="hidden" name="volver" value="1">
                                <input type="hidden" name="cantidades[{{ $producto->id }}]" :value="cant">
                                <div class="flex items-center gap-3">
                                    <div class="stepper">
                                        <button type="button" @click="cant--" :disabled="cant <= 1" aria-label="Quitar uno">-</button>
                                        <span x-text="cant">1</span>
                                        <button type="button" @click="cant++" :disabled="cant >= max" aria-label="Agregar uno">+</button>
                                    </div>
                                    <button class="btn flex-1">Agregar</button>
                                </div>
                            </form>
                        @else
                            <p class="text-center text-gray-400 font-semibold">Agotado</p>
                        @endif
                    </div>
                @endforeach
            </div>

            {{-- VENTANA DE DETALLE --}}
            <div class="modal-fondo" x-show="abierto" x-cloak x-transition.opacity @click.self="abierto = false">
                <div class="modal-caja" role="dialog" aria-modal="true">
                    <button type="button" class="modal-cerrar" @click="abierto = false" aria-label="Cerrar">&times;</button>

                    <div class="modal-foto">
                        <img :src="p.imagen" :alt="p.nombre" :class="p.sinFoto ? 'sin-foto' : ''">
                    </div>

                    <div class="p-6 md:p-8 flex flex-col">
                        <span class="etiqueta self-start" x-text="p.categoria"></span>
                        <h3 class="titulo-cursivo text-4xl mt-2" style="color: var(--rosa-oscuro)" x-text="p.nombre"></h3>
                        <p class="text-2xl font-bold mt-1" style="color: var(--rosa-fuerte)">S/ <span x-text="p.precio"></span></p>

                        <div class="modal-seccion" x-show="p.descripcion">
                            <h4>Descripción</h4>
                            <p class="text-sm text-gray-700" x-text="p.descripcion"></p>
                        </div>
                        <div class="modal-seccion" x-show="p.ingredientes">
                            <h4>Ingredientes</h4>
                            <p class="text-sm text-gray-700" x-text="p.ingredientes"></p>
                        </div>
                        <div class="modal-seccion" x-show="p.detalle">
                            <h4>Calidad y conservación</h4>
                            <p class="text-sm text-gray-700" x-text="p.detalle"></p>
                        </div>

                        <p class="stock mt-4 mb-0" :class="p.stock <= 3 ? 'stock-bajo' : 'stock-ok'"
                           x-text="p.stock <= 3 ? 'Últimas ' + p.stock + ' unidades' : 'Stock: ' + p.stock + ' unidades'"></p>

                        <form method="POST" action="{{ route('combo.agregar') }}" class="mt-4" x-show="p.stock > 0">
                            @csrf
                            <input type="hidden" name="volver" value="1">
                            <input type="hidden" :name="'cantidades[' + p.id + ']'" :value="cant">
                            <div class="flex items-center gap-3">
                                <div class="stepper">
                                    <button type="button" @click="cant--" :disabled="cant <= 1" aria-label="Quitar uno">-</button>
                                    <span x-text="cant">1</span>
                                    <button type="button" @click="cant++" :disabled="cant >= p.stock" aria-label="Agregar uno">+</button>
                                </div>
                                <button class="btn flex-1">Agregar al carrito</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- CÓMO PEDIR --}}
    <div class="text-center mt-28 mb-12 aparece">
        <p class="text-xs tracking-[.3em] uppercase font-bold" style="color: var(--violeta)">Es muy fácil</p>
        <h2 class="titulo-cursivo text-5xl" style="color: var(--rosa-fuerte)">Cómo pedir</h2>
        <div class="divisor"><i class="sep" style="background:var(--rosa)"></i></div>
    </div>

    <div class="pasos">
        <div class="paso aparece"><div class="paso-num">1</div><h3 class="font-bold text-lg">Elige</h3><p class="text-sm text-gray-600 mt-1">Explora los productos o arma tu combo a tu gusto.</p></div>
        <div class="paso aparece"><div class="paso-num">2</div><h3 class="font-bold text-lg">Personaliza</h3><p class="text-sm text-gray-600 mt-1">Cuéntanos tus ideas y detalles por WhatsApp.</p></div>
        <div class="paso aparece"><div class="paso-num">3</div><h3 class="font-bold text-lg">Confirma y paga</h3><p class="text-sm text-gray-600 mt-1">Completa tus datos y elige tu método de pago.</p></div>
        <div class="paso aparece"><div class="paso-num">4</div><h3 class="font-bold text-lg">Recibe</h3><p class="text-sm text-gray-600 mt-1">Preparamos tu pedido con cariño y te lo llevamos.</p></div>
    </div>

    {{-- OCASIONES --}}
    <div class="text-center mt-28 mb-12 aparece">
        <p class="text-xs tracking-[.3em] uppercase font-bold" style="color: var(--violeta)">Para cada momento</p>
        <h2 class="titulo-cursivo text-5xl" style="color: var(--rosa-fuerte)">Ocasiones especiales</h2>
        <div class="divisor"><i class="sep" style="background:var(--rosa)"></i></div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach ([
            ['Cumpleaños', 'Sorprende en su día con un detalle dulce y personalizado.'],
            ['Aniversarios', 'Celebra el amor con un regalo hecho a mano.'],
            ['Agradecimientos', 'Un gesto sincero para decir gracias.'],
            ['Eventos', 'Bocaditos para compartir en tu celebración.'],
        ] as $o)
            <a href="https://wa.me/{{ $wa }}?text={{ urlencode('Hola Delumi, quiero un detalle para: '.$o[0]) }}" target="_blank" class="ocasion aparece">
                <h3 class="titulo-cursivo text-3xl" style="color: var(--rosa-oscuro)">{{ $o[0] }}</h3>
                <p class="text-sm text-gray-600 mt-2 mb-4">{{ $o[1] }}</p>
                <span class="enlace">Consultar &rarr;</span>
            </a>
        @endforeach
    </div>

    {{-- POR QUÉ DELUMI --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-28">
        <div class="papel-card aparece">
            <div class="papel-icono"><svg viewBox="0 0 24 24"><path d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z"/></svg></div>
            <h3 class="font-bold text-lg">Hecho a mano</h3>
            <p class="text-sm text-gray-600 mt-1">Cada bocadito se prepara con ingredientes frescos y mucho cariño.</p>
        </div>
        <div class="papel-card aparece">
            <div class="papel-icono"><svg viewBox="0 0 24 24"><path d="M21 11.25v8.25a1.5 1.5 0 0 1-1.5 1.5H5.25a1.5 1.5 0 0 1-1.5-1.5v-8.25M12 4.875A2.625 2.625 0 1 0 9.375 7.5H12m0-2.625V7.5m0-2.625A2.625 2.625 0 1 1 14.625 7.5H12m0 0V21m-8.625-9.75h18c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125h-18c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z"/></svg></div>
            <h3 class="font-bold text-lg">Personalizable</h3>
            <p class="text-sm text-gray-600 mt-1">Arma tu combo a tu gusto y crea un detalle único para esa persona especial.</p>
        </div>
        <div class="papel-card aparece">
            <div class="papel-icono"><svg viewBox="0 0 24 24"><path d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12"/></svg></div>
            <h3 class="font-bold text-lg">Entrega con amor</h3>
            <p class="text-sm text-gray-600 mt-1">Lo llevamos a la puerta, con una presentación que enamora.</p>
        </div>
    </div>
</div>

{{-- CIERRE EN PAPEL RASGADO --}}
<div class="rasgado-wrap">
    <section class="rasgado">
        <h2 class="titulo-cursivo text-5xl" style="color: var(--rosa-oscuro)">¿Un detalle especial?</h2>
        <p class="mt-2 max-w-lg mx-auto">Cuéntanos qué tienes en mente y lo hacemos realidad.</p>
        <div class="mt-6 flex flex-wrap gap-3 justify-center">
            @if (Route::has('combo'))
                <a href="{{ route('combo') }}" class="btn">Arma tu combo</a>
            @endif
            <a href="https://wa.me/{{ $wa }}?text={{ urlencode('Hola Delumi, quiero una experiencia personalizada.') }}" target="_blank" class="btn-borde">Escríbenos por WhatsApp</a>
        </div>
    </section>
</div>
@endsection