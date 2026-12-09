@extends('layouts.tienda')
@section('titulo', 'Asistente de regalos - Delumi')

@php
    $wa = config('delumi.whatsapp')[0]['numero'];
    $base = request()->only(['presupuesto', 'categorias']);
@endphp

@section('contenido')
<div class="max-w-5xl mx-auto px-4 py-10">
    <div class="text-center mb-10">
        <p class="text-xs tracking-[.3em] uppercase font-bold" style="color: var(--violeta)">Asistente Delumi</p>
        <h1 class="titulo-cursivo text-5xl md:text-6xl" style="color: var(--rosa-fuerte)">Encuentra tu detalle ideal</h1>
        <div class="divisor"><i class="sep" style="background:var(--rosa)"></i></div>
        <p class="mt-4 text-gray-600 max-w-xl mx-auto">Cuéntanos cuánto quieres invertir y te sugerimos las mejores combinaciones de nuestros productos.</p>
    </div>

    <form method="GET" action="{{ route('asistente') }}" x-data="{ monto: '{{ request('presupuesto') }}' }"
          class="bg-white rounded-3xl shadow-sm p-6 md:p-8 max-w-2xl mx-auto space-y-5">

        @if ($errors->any())
            <div class="bg-red-100 text-red-800 p-3 rounded-2xl">
                @foreach ($errors->all() as $e) <p>{{ $e }}</p> @endforeach
            </div>
        @endif

        <div>
            <label class="font-bold block mb-2">¿Cuál es tu presupuesto?</label>
            <div class="presu-wrap">
                <span>S/</span>
                <input type="number" name="presupuesto" min="1" step="0.50" required placeholder="0.00" x-model="monto">
            </div>
            <div class="flex flex-wrap gap-2 mt-3">
                @foreach ([30, 50, 80, 120] as $m)
                    <button type="button" class="chip" @click="monto = {{ $m }}">S/ {{ $m }}</button>
                @endforeach
            </div>
        </div>

        @if ($categorias->count())
            <div>
                <label class="font-bold block mb-1">¿Qué te interesa? <span class="font-normal text-gray-500 text-sm">(opcional)</span></label>
                <div class="flex flex-wrap gap-2 mt-2">
                    @foreach ($categorias as $c)
                        <label class="chip-check">
                            <input type="checkbox" name="categorias[]" value="{{ $c->id }}"
                                   @checked(in_array($c->id, (array) request('categorias', [])))>
                            {{ $c->nombre }}
                        </label>
                    @endforeach
                </div>
            </div>
        @endif

        <button class="btn w-full">Ver sugerencias</button>
    </form>

    @if ($presupuesto !== null)
        <div class="mt-14" id="resultados" style="scroll-margin-top: 7rem">

            @if ($sugerencias->isEmpty() && $semilla === 0)
                <div class="papel-card max-w-lg mx-auto">
                    <h3 class="font-bold text-lg">No encontramos una combinación para S/ {{ number_format($presupuesto, 2) }}</h3>
                    <p class="text-sm text-gray-600 mt-1 mb-4">Prueba con un monto mayor o con otras categorías. También podemos armar algo a tu medida.</p>
                    <a target="_blank" class="btn"
                       href="https://wa.me/{{ $wa }}?text={{ urlencode('Hola Delumi, mi presupuesto es S/ '.number_format($presupuesto, 2).' y quisiera una recomendación.') }}">
                        Consultar por WhatsApp
                    </a>
                </div>
            @else
                <h2 class="titulo-cursivo text-4xl text-center" style="color: var(--rosa-fuerte)">
                    Sugerencias para S/ {{ number_format($presupuesto, 2) }}
                </h2>
                @if ($semilla > 0)
                    <p class="text-center text-sm text-gray-500 mt-1 mb-8">Combinaciones nuevas (tanda {{ $semilla + 1 }})</p>
                @else
                    <div class="mb-8"></div>
                @endif

                @if ($agotado)
                    <div class="papel-card max-w-lg mx-auto">
                        <h3 class="font-bold text-lg">Ya te mostramos todas las combinaciones posibles</h3>
                        <p class="text-sm text-gray-600 mt-1 mb-4">Con este presupuesto y estas categorías no quedan más opciones distintas. Prueba otro monto o cuéntanos qué buscas.</p>
                        <div class="flex flex-wrap gap-3 justify-center">
                            <a class="btn" href="{{ route('asistente', $base) }}#resultados">Volver a las primeras opciones</a>
                            <a target="_blank" class="btn-borde"
                               href="https://wa.me/{{ $wa }}?text={{ urlencode('Hola Delumi, mi presupuesto es S/ '.number_format($presupuesto, 2).' y quisiera una recomendación a mi medida.') }}">
                                Consultar por WhatsApp
                            </a>
                        </div>
                    </div>
                @else
                    <div class="grid grid-cols-1 lg:grid-cols-{{ min($sugerencias->count(), 3) }} gap-6 items-start">
                        @foreach ($sugerencias as $s)
                            @php
                                $idsBase = $s['productos']->pluck('id');
                                $extrasDisp = $disponibles->whereNotIn('id', $idsBase);
                                $items = $disponibles->mapWithKeys(fn ($p) => [
                                    $p->id => [
                                        'precio' => (float) $p->precio,
                                        'stock' => (int) $p->stock,
                                        'cant' => $idsBase->contains($p->id) ? 1 : 0,
                                    ],
                                ]);
                                $lista = $s['productos']->pluck('nombre')->implode(', ');
                                $mensaje = 'Hola Delumi, mi presupuesto es S/ '.number_format($presupuesto, 2).' y me interesa la opción "'.$s['titulo'].'": '.$lista.'. Quisiera personalizarla.';
                            @endphp

                            <div class="sugerencia"
                                 x-data="{
                                     items: @js($items),
                                     presupuesto: {{ $presupuesto }},
                                     abierto: false,
                                     get total() { return Object.values(this.items).reduce((s, i) => s + i.precio * i.cant, 0) },
                                     get unidades() { return Object.values(this.items).reduce((s, i) => s + i.cant, 0) }
                                 }">
                                <span class="etiqueta self-start">Opción {{ $loop->iteration }}</span>
                                <h3 class="titulo-cursivo text-3xl mt-2" style="color: var(--rosa-oscuro)">{{ $s['titulo'] }}</h3>
                                <p class="text-sm text-gray-600 mb-3">{{ $s['descripcion'] }}</p>

                                <form method="POST" action="{{ route('combo.agregar') }}" class="space-y-3">
                                    @csrf

                                    @foreach ($disponibles as $p)
                                        <input type="hidden" name="cantidades[{{ $p->id }}]" :value="items[{{ $p->id }}].cant">
                                    @endforeach

                                    {{-- Productos sugeridos --}}
                                    <div>
                                        @foreach ($s['productos'] as $p)
                                            <div class="fila-producto" style="border-bottom: 1px dashed var(--rosa-borde); border-radius: 0">
                                                <img src="{{ $p->imagen ? asset('storage/'.$p->imagen) : asset('img/osito.png') }}" alt="{{ $p->nombre }}">
                                                <div class="flex-1">
                                                    <p class="font-bold text-sm leading-tight">{{ $p->nombre }}</p>
                                                    <p class="text-xs text-gray-500">S/ {{ number_format($p->precio, 2) }} · Stock: {{ $p->stock }}</p>
                                                </div>
                                                <div class="stepper">
                                                    <button type="button" @click="items[{{ $p->id }}].cant--" :disabled="items[{{ $p->id }}].cant <= 0" aria-label="Quitar uno">-</button>
                                                    <span x-text="items[{{ $p->id }}].cant">1</span>
                                                    <button type="button" @click="items[{{ $p->id }}].cant++" :disabled="items[{{ $p->id }}].cant >= items[{{ $p->id }}].stock" aria-label="Agregar uno">+</button>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>

                                    {{-- Agregar algo más --}}
                                    @if ($extrasDisp->count())
                                        <button type="button" class="btn-borde w-full text-center cursor-pointer" @click="abierto = !abierto">
                                            <span x-text="abierto ? 'Ocultar productos' : 'Agregar algo más'">Agregar algo más</span>
                                        </button>

                                        <div class="extras-lista" x-show="abierto" x-cloak x-transition>
                                            @foreach ($extrasDisp as $e)
                                                <div class="fila-producto" :class="items[{{ $e->id }}].cant > 0 ? 'elegido' : ''">
                                                    <img src="{{ $e->imagen ? asset('storage/'.$e->imagen) : asset('img/osito.png') }}" alt="{{ $e->nombre }}">
                                                    <div class="flex-1">
                                                        <p class="font-bold text-sm leading-tight">{{ $e->nombre }}</p>
                                                        <p class="text-xs text-gray-500">{{ $e->categoria->nombre }} · S/ {{ number_format($e->precio, 2) }} · Stock: {{ $e->stock }}</p>
                                                    </div>
                                                    <div class="stepper">
                                                        <button type="button" @click="items[{{ $e->id }}].cant--" :disabled="items[{{ $e->id }}].cant <= 0" aria-label="Quitar uno">-</button>
                                                        <span x-text="items[{{ $e->id }}].cant">0</span>
                                                        <button type="button" @click="items[{{ $e->id }}].cant++" :disabled="items[{{ $e->id }}].cant >= items[{{ $e->id }}].stock" aria-label="Agregar uno">+</button>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif

                                    {{-- Total y presupuesto --}}
                                    <div>
                                        <div class="flex justify-between font-bold">
                                            <span>Total (<span x-text="unidades">0</span> unid.)</span>
                                            <span style="color: var(--rosa-fuerte)">S/ <span x-text="total.toFixed(2)">{{ number_format($s['total'], 2) }}</span></span>
                                        </div>
                                        <div class="barra mt-2">
                                            <div :style="'width:' + Math.min(100, total / presupuesto * 100) + '%'" style="width: {{ $s['porcentaje'] }}%"></div>
                                        </div>
                                        <p class="text-xs text-gray-500 mt-1" x-show="total <= presupuesto + 0.001">
                                            Te sobran S/ <span x-text="Math.max(0, presupuesto - total).toFixed(2)">{{ number_format($s['sobrante'], 2) }}</span> de tu presupuesto.
                                        </p>
                                        <p class="text-xs mt-1 font-semibold" style="color: #C05621" x-show="total > presupuesto + 0.001" x-cloak>
                                            Superas tu presupuesto por S/ <span x-text="(total - presupuesto).toFixed(2)"></span>. Puedes quitar algo si prefieres.
                                        </p>
                                    </div>

                                    <button class="btn w-full" :disabled="unidades < 1" :style="unidades < 1 ? 'opacity:.5;cursor:not-allowed' : ''">Agregar al carrito</button>
                                </form>

                                <a target="_blank" class="btn-borde w-full text-center mt-2"
                                   href="https://wa.me/{{ $wa }}?text={{ urlencode($mensaje) }}">Personalizar por WhatsApp</a>
                            </div>
                        @endforeach
                    </div>

                    {{-- VER OTRAS OPCIONES --}}
                    <div class="text-center mt-10">
                        <p class="text-sm text-gray-600 mb-3">¿No te convence ninguna? Te mostramos otras combinaciones.</p>
                        <div class="flex flex-wrap gap-3 justify-center">
                            <a class="btn" href="{{ route('asistente', $base + ['semilla' => $semilla + 1]) }}#resultados">Ver otras opciones</a>
                            @if ($semilla > 0)
                                <a class="btn-borde" href="{{ route('asistente', $base) }}#resultados">Volver a las primeras</a>
                            @endif
                        </div>
                    </div>
                @endif
            @endif
        </div>
    @endif
</div>
@endsection