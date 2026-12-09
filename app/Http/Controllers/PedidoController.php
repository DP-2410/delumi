<?php

namespace App\Http\Controllers;

use App\Models\DetallePedido;
use App\Models\Pedido;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PedidoController extends Controller
{
    public function confirmar(Request $request)
    {
        $datos = $request->validate([
            'telefono' => 'required|digits:9',
            'direccion' => 'required|max:255',
            'metodo_pago' => 'required|in:yape,plin,transferencia',
            'comprobante' => 'required|image|max:4096',
            'notas' => 'nullable|max:500',
        ], [
            'telefono.digits' => 'El celular debe tener 9 dígitos.',
            'comprobante.required' => 'Sube la captura de tu pago para confirmar el pedido.',
            'comprobante.image' => 'El comprobante debe ser una imagen (JPG o PNG).',
            'comprobante.max' => 'La imagen no debe pesar más de 4 MB.',
        ]);

        $carrito = session('carrito', []);
        if (empty($carrito)) {
            return redirect()->route('carrito');
        }

        $productos = Producto::whereIn('id', array_keys($carrito))->get();

        foreach ($productos as $p) {
            if ($p->stock < $carrito[$p->id]) {
                return back()->withInput()->with('error', "No hay stock suficiente de {$p->nombre}");
            }
        }

        $datos['comprobante'] = $request->file('comprobante')->store('comprobantes', 'public');

        DB::transaction(function () use ($productos, $carrito, $datos) {
            $total = $productos->sum(fn ($p) => $p->precio * $carrito[$p->id]);

            $pedido = Pedido::create(array_merge($datos, [
                'user_id' => auth()->id(),
                'total' => $total,
            ]));

            foreach ($productos as $p) {
                DetallePedido::create([
                    'pedido_id' => $pedido->id,
                    'producto_id' => $p->id,
                    'cantidad' => $carrito[$p->id],
                    'precio_unitario' => $p->precio,
                ]);
                $p->decrement('stock', $carrito[$p->id]);
            }
        });

        session()->forget('carrito');

        return redirect()->route('pedidos.index')
            ->with('ok', 'Pedido recibido. Estamos verificando tu pago y te avisaremos pronto.');
    }

    public function index()
    {
        $pedidos = Pedido::with('detalles.producto')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('pedidos.index', compact('pedidos'));
    }

    public function reenviarComprobante(Request $request, Pedido $pedido)
    {
        abort_unless($pedido->user_id === auth()->id() && $pedido->estado_pago === 'rechazado', 403);

        $request->validate([
            'comprobante' => 'required|image|max:4096',
        ], [
            'comprobante.required' => 'Sube la nueva captura de tu pago.',
            'comprobante.image' => 'El comprobante debe ser una imagen (JPG o PNG).',
        ]);

        $pedido->update([
            'comprobante' => $request->file('comprobante')->store('comprobantes', 'public'),
            'estado_pago' => 'pendiente',
            'motivo_rechazo' => null,
        ]);

        return back()->with('ok', 'Comprobante enviado. Lo revisaremos nuevamente.');
    }
}