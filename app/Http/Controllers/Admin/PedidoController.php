<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pedido;
use Illuminate\Http\Request;

class PedidoController extends Controller
{
    public function index()
    {
        $pedidos = Pedido::with(['detalles.producto', 'user'])->latest()->get();
        return view('admin.pedidos.index', compact('pedidos'));
    }

    public function update(Request $request, Pedido $pedido)
    {
        $data = $request->validate([
            'estado' => 'required|in:pendiente,preparando,enviado,entregado,cancelado',
        ]);
        $pedido->update($data);
        return back()->with('ok', "Pedido #{$pedido->id} actualizado");
    }

    public function pago(Request $request, Pedido $pedido)
    {
        $data = $request->validate([
            'estado_pago' => 'required|in:verificado,rechazado',
            'motivo_rechazo' => 'required_if:estado_pago,rechazado|nullable|max:255',
        ], [
            'motivo_rechazo.required_if' => 'Escribe el motivo del rechazo.',
        ]);

        $cambios = [
            'estado_pago' => $data['estado_pago'],
            'motivo_rechazo' => $data['estado_pago'] === 'rechazado' ? $data['motivo_rechazo'] : null,
        ];

        // Si el pago se verifica y el pedido seguía pendiente, pasa a "preparando"
        if ($data['estado_pago'] === 'verificado' && $pedido->estado === 'pendiente') {
            $cambios['estado'] = 'preparando';
        }

        $pedido->update($cambios);

        $mensaje = $data['estado_pago'] === 'verificado'
            ? "Pago del pedido #{$pedido->id} verificado"
            : "Pago del pedido #{$pedido->id} rechazado";

        return back()->with('ok', $mensaje);
    }
}