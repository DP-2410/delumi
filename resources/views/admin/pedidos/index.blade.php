@extends('admin.layout')
@section('contenido')
<h2 class="text-xl font-semibold mb-4">Pedidos</h2>

@forelse ($pedidos as $pedido)
    <div class="bg-white rounded shadow p-4 mb-4">
        <div class="flex flex-wrap justify-between items-center gap-3">
            <div>
                <span class="font-bold">Pedido #{{ $pedido->id }}</span>
                <span class="text-gray-500">— {{ $pedido->user->name }} — {{ $pedido->created_at->format('d/m/Y H:i') }}</span>
            </div>
            <form method="POST" action="{{ route('admin.pedidos.update', $pedido) }}" class="flex gap-2">
                @csrf @method('PATCH')
                <select name="estado" class="border rounded p-1">
                    @foreach (['pendiente','preparando','enviado','entregado','cancelado'] as $e)
                        <option value="{{ $e }}" @selected($pedido->estado === $e)>{{ ucfirst($e) }}</option>
                    @endforeach
                </select>
                <button class="bg-blue-600 text-white px-3 rounded">Guardar</button>
            </form>
        </div>

        <div class="text-sm text-gray-600 mt-3">
            <p><strong>Teléfono:</strong> {{ $pedido->telefono }} &nbsp;|&nbsp; <strong>Dirección:</strong> {{ $pedido->direccion }}</p>
            @if ($pedido->notas) <p><strong>Notas:</strong> {{ $pedido->notas }}</p> @endif
            <a target="_blank" class="text-green-600 underline"
               href="https://wa.me/51{{ $pedido->telefono }}?text={{ urlencode('Hola, te escribimos de Delumi por tu pedido #'.$pedido->id.'.') }}">
                Escribir por WhatsApp
            </a>
        </div>

        <ul class="text-gray-600 mt-3 text-sm">
            @foreach ($pedido->detalles as $d)
                <li>{{ $d->cantidad }} x {{ $d->producto->nombre }}</li>
            @endforeach
        </ul>
        <p class="text-right font-semibold">Total: S/ {{ number_format($pedido->total, 2) }}</p>

        <div class="border-t mt-3 pt-3">
            <div class="flex flex-wrap items-center gap-3 mb-3">
                <strong>Pago:</strong>
                <span>{{ ucfirst(str_replace('_', ' ', $pedido->metodo_pago)) }}</span>
                <span class="estado-pago {{ $pedido->estado_pago }}">
                    {{ $pedido->estado_pago === 'pendiente' ? 'por verificar' : $pedido->estado_pago }}
                </span>
            </div>

            @if ($pedido->comprobante)
                <a href="{{ asset('storage/'.$pedido->comprobante) }}" target="_blank">
                    <img src="{{ asset('storage/'.$pedido->comprobante) }}" alt="Comprobante" class="h-48 rounded border shadow-sm">
                </a>
                <p class="text-xs text-gray-500 mt-1">Haz clic en la imagen para verla completa.</p>
            @else
                <p class="text-sm text-gray-500">Este pedido no tiene comprobante.</p>
            @endif

            @if ($pedido->estado_pago === 'rechazado')
                <p class="text-sm text-red-700 mt-2"><strong>Motivo del rechazo:</strong> {{ $pedido->motivo_rechazo }}</p>
            @endif

            @if ($pedido->comprobante && $pedido->estado_pago !== 'verificado')
                <div class="flex flex-wrap gap-3 mt-3 items-start">
                    <form method="POST" action="{{ route('admin.pedidos.pago', $pedido) }}">
                        @csrf @method('PATCH')
                        <input type="hidden" name="estado_pago" value="verificado">
                        <button class="bg-green-600 text-white px-4 py-2 rounded">Verificar pago</button>
                    </form>

                    @if ($pedido->estado_pago !== 'rechazado')
                        <form method="POST" action="{{ route('admin.pedidos.pago', $pedido) }}" class="flex gap-2">
                            @csrf @method('PATCH')
                            <input type="hidden" name="estado_pago" value="rechazado">
                            <input name="motivo_rechazo" placeholder="Motivo del rechazo" class="border rounded p-2" required>
                            <button class="bg-red-600 text-white px-4 py-2 rounded">Rechazar</button>
                        </form>
                    @endif
                </div>
            @endif
        </div>
    </div>
@empty
    <p>No hay pedidos todavía.</p>
@endforelse
@endsection