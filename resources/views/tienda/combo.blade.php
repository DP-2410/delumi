@extends('layouts.tienda')
@section('titulo', 'Arma tu combo - Delumi')

@php
    $items = $productos->mapWithKeys(fn ($p) => [
        $p->id => ['precio' => (float) $p->precio, 'stock' => (int) $p->stock, 'cant' => 0],
    ]);
@endphp

@section('contenido')
<div class="max-w-5xl mx-auto px-4 py-10">
    <div class="text-center mb-10">
        <p class="text-xs tracking-[.3em] uppercase font-bold" style="color: var(--violeta)">A tu gusto</p>
        <h1 class="titulo-cursivo text-5xl md:text-6xl" style="color: var(--rosa-fuerte)">Arma tu combo</h1>
        <div class="divisor"><i class="sep" style="background:var(--rosa)"></i></div>
        <p class="mt-4 text-gray-600 max-w-xl mx-auto">Elige las cantidades que quieras de cada producto, hasta el stock disponible. Mínimo 2 unidades en total.</p>
    </div>

    @if ($errors->any())
        <div class="bg-red-100 text-red-800 p-3 rounded-2xl mb-6">
            @foreach ($errors->all() as $e) <p>{{ $e }}</p> @endforeach
        </div>
    @endif

    @if ($productos->isEmpty())
        <div class="papel-card max-w-md mx-auto">
            <h3 class="font-bold text-lg">Aún no hay productos disponibles</h3>
            <a href="{{ route('tienda') }}" class="btn mt-4">Volver a la tienda</a>
        </div>
    @else
        <form method="POST" action="{{ route('combo.agregar') }}"
              x-data="{
                  items: @js($items),
                  get total() { return Object.values(this.items).reduce((s, i) => s + i.precio * i.cant, 0) },
                  get unidades() { return Object.values(this.items).reduce((s, i) => s + i.cant, 0) }
              }">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @foreach ($productos as $p)
                    <div class="fila-producto bg-white shadow-sm" style="border: 1.5px dashed var(--rosa-borde)"
                         :class="items[{{ $p->id }}].cant > 0 ? 'elegido' : ''">
                        <img src="{{ $p->imagen ? asset('storage/'.$p->imagen) : asset('img/osito.png') }}" alt="{{ $p->nombre }}">
                        <div class="flex-1">
                            <p class="font-bold leading-tight">{{ $p->nombre }}</p>
                            <p class="text-xs text-gray-500">{{ $p->categoria->nombre }} · Stock: {{ $p->stock }}</p>
                            <p class="font-semibold text-sm" style="color: var(--rosa-fuerte)">S/ {{ number_format($p->precio, 2) }}</p>
                        </div>

                        <input type="hidden" name="cantidades[{{ $p->id }}]" :value="items[{{ $p->id }}].cant">
                        <div class="stepper">
                            <button type="button" @click="items[{{ $p->id }}].cant--" :disabled="items[{{ $p->id }}].cant <= 0" aria-label="Quitar uno">-</button>
                            <span x-text="items[{{ $p->id }}].cant">0</span>
                            <button type="button" @click="items[{{ $p->id }}].cant++" :disabled="items[{{ $p->id }}].cant >= items[{{ $p->id }}].stock" aria-label="Agregar uno">+</button>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="bg-white rounded-3xl shadow-sm p-5 mt-8 flex flex-wrap justify-between items-center gap-4">
                <div>
                    <p class="text-sm text-gray-600"><span x-text="unidades">0</span> unidades elegidas</p>
                    <p class="text-2xl font-bold">Total: <span style="color: var(--rosa-fuerte)">S/ <span x-text="total.toFixed(2)">0.00</span></span></p>
                </div>
                <button class="btn" :disabled="unidades < 2" :style="unidades < 2 ? 'opacity:.5;cursor:not-allowed' : ''">
                    Agregar combo al carrito
                </button>
            </div>
        </form>
    @endif
</div>
@endsection