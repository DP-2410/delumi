@extends('layouts.tienda')
@section('titulo', 'Mis pedidos - Delumi')

@section('contenido')
<div class="max-w-4xl mx-auto px-4 py-8">
    <h2 class="titulo-cursivo text-5xl text-center mb-8" style="color: var(--rosa-fuerte)">Mis pedidos</h2>

    @forelse ($pedidos as $pedido)
        <div class="bg-white rounded-2xl shadow-sm p-5 mb-4">
            <div class="flex flex-wrap justify-between items-center gap-2">
                <span class="font-bold">Pedido #{{ $pedido->id }}</span>
                <div class="flex gap-2">
                    <span class="etiqueta">Pedido: {{ ucfirst($pedido->estado) }}</span>
                    <span class="estado-pago {{ $pedido->estado_pago }}">
                        Pago: {{ $pedido->estado_pago === 'pendiente' ? 'en revisión' : $pedido->estado_pago }}
                    </span>
                </div>
            </div>

            <ul class="text-gray-600 mt-3 text-sm">
                @foreach ($pedido->detalles as $d)
                    <li>{{ $d->cantidad }} x {{ $d->producto->nombre }}</li>
                @endforeach
            </ul>
            <p class="font-semibold text-right">Total: S/ {{ number_format($pedido->total, 2) }}</p>

            @if ($pedido->estado_pago === 'rechazado')
                <div class="bg-red-50 border border-red-200 rounded-xl p-4 mt-3">
                    <p class="font-semibold text-red-800">Tu pago fue rechazado</p>
                    <p class="text-sm text-red-700">Motivo: {{ $pedido->motivo_rechazo }}</p>

                    <form method="POST" action="{{ route('pedidos.comprobante', $pedido) }}" enctype="multipart/form-data" class="mt-3 space-y-2">
                        @csrf
                        <input type="file" name="comprobante" accept="image/*" required class="w-full">
                        <button class="btn">Enviar nuevo comprobante</button>
                    </form>
                </div>
            @endif
        </div>
    @empty
        <div class="papel-card max-w-md mx-auto">
            <h3 class="font-bold text-lg">Aún no tienes pedidos</h3>
            <a href="{{ route('tienda') }}" class="btn mt-4">Ir a la tienda</a>
        </div>
    @endforelse
</div>
@endsection