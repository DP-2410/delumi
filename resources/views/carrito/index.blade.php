@extends('layouts.tienda')
@section('titulo', 'Carrito - Delumi')

@section('contenido')
@php $pagos = config('delumi.pagos'); @endphp

<div class="max-w-4xl mx-auto px-4 py-8">
    <h2 class="titulo-cursivo text-5xl text-center mb-8" style="color: var(--rosa-fuerte)">Tu carrito</h2>

    @forelse ($productos as $producto)
        <div class="bg-white rounded-2xl shadow-sm p-4 mb-3 flex justify-between items-center">
            <div>
                <h3 class="font-bold">{{ $producto->nombre }}</h3>
                <p class="text-gray-600 text-sm">{{ $carrito[$producto->id] }} x S/ {{ number_format($producto->precio, 2) }}</p>
            </div>
            <div class="flex items-center gap-4">
                <span class="font-semibold">S/ {{ number_format($producto->precio * $carrito[$producto->id], 2) }}</span>
                <form method="POST" action="{{ route('carrito.quitar', $producto) }}">
                    @csrf
                    <button class="text-red-600 hover:underline text-sm">Quitar</button>
                </form>
            </div>
        </div>
    @empty
        <div class="papel-card max-w-md mx-auto">
            <h3 class="font-bold text-lg">Tu carrito está vacío</h3>
            <p class="text-sm text-gray-600 mt-1 mb-4">Agrega tus productos favoritos.</p>
            <a href="{{ route('tienda') }}" class="btn">Ir a la tienda</a>
        </div>
    @endforelse

    @if ($productos->count())
        <p class="text-2xl font-bold text-right mt-4" style="color: var(--rosa-fuerte)">Total: S/ {{ number_format($total, 2) }}</p>

        @auth
            @if ($errors->any())
                <div class="bg-red-100 text-red-800 p-3 rounded-2xl mt-4">
                    @foreach ($errors->all() as $e) <p>{{ $e }}</p> @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('pedidos.confirmar') }}" enctype="multipart/form-data"
                  x-data="{ metodo: '{{ old('metodo_pago', 'yape') }}', vista: null }"
                  class="bg-white rounded-2xl shadow-sm p-6 mt-6 space-y-6">
                @csrf

                <div>
                    <h3 class="font-bold text-lg mb-3">1. Datos de entrega</h3>
                    <div class="space-y-3">
                        <input name="telefono" value="{{ old('telefono') }}" placeholder="Celular (9 dígitos)" class="border rounded w-full p-2">
                        <input name="direccion" value="{{ old('direccion') }}" placeholder="Dirección de entrega" class="border rounded w-full p-2">
                        <textarea name="notas" placeholder="Notas o personalización (opcional)" class="border rounded w-full p-2">{{ old('notas') }}</textarea>
                    </div>
                </div>

                <div>
                    <h3 class="font-bold text-lg mb-3">2. Elige cómo pagar</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        @foreach ($pagos as $clave => $pago)
                            <label class="pago-opcion">
                                <input type="radio" name="metodo_pago" value="{{ $clave }}" x-model="metodo">
                                {{ $pago['nombre'] }}
                            </label>
                        @endforeach
                    </div>
                </div>

                @foreach (['yape', 'plin'] as $clave)
                    <div class="pago-caja text-center" x-show="metodo === '{{ $clave }}'" x-cloak x-transition>
                        <p class="font-bold">Escanea el QR de {{ $pagos[$clave]['nombre'] }}</p>
                        <img src="{{ asset($pagos[$clave]['qr']) }}" alt="QR {{ $pagos[$clave]['nombre'] }}" class="pago-qr mx-auto my-3"
                             onerror="this.style.display='none'">
                        <p class="text-sm">Titular: <strong>{{ $pagos[$clave]['titular'] }}</strong></p>
                        <p class="text-sm">Número: <strong>{{ $pagos[$clave]['numero'] }}</strong></p>
                        <p class="mt-2">Monto a pagar: <strong>S/ {{ number_format($total, 2) }}</strong></p>
                    </div>
                @endforeach

                <div class="pago-caja" x-show="metodo === 'transferencia'" x-cloak x-transition>
                    <p class="font-bold mb-2">Datos para la transferencia</p>
                    <p class="text-sm">Banco: <strong>{{ $pagos['transferencia']['banco'] }}</strong></p>
                    <p class="text-sm">Titular: <strong>{{ $pagos['transferencia']['titular'] }}</strong></p>
                    <p class="text-sm">Nro. de cuenta: <strong>{{ $pagos['transferencia']['cuenta'] }}</strong></p>
                    <p class="text-sm">CCI: <strong>{{ $pagos['transferencia']['cci'] }}</strong></p>
                    <p class="mt-2">Monto a pagar: <strong>S/ {{ number_format($total, 2) }}</strong></p>
                </div>

                <div>
                    <h3 class="font-bold text-lg mb-1">3. Sube la captura de tu pago</h3>
                    <p class="text-sm text-gray-600 mb-3">Debe verse el monto, la fecha y el número de operación.</p>
                    <input type="file" name="comprobante" accept="image/*" required class="w-full"
                           @change="vista = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : null">
                    <img x-show="vista" x-cloak :src="vista" alt="Vista previa del comprobante" class="mt-3 rounded-xl max-h-64 shadow">
                </div>

                <button class="btn w-full">Confirmar pedido</button>
            </form>
        @else
            <p class="text-right mt-4">
                <a href="{{ route('login') }}" class="underline" style="color: var(--rosa-fuerte)">Inicia sesión para confirmar tu pedido</a>
            </p>
        @endauth
    @endif
</div>
@endsection