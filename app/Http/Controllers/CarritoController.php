<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;

class CarritoController extends Controller
{
    public function index()
    {
        $carrito = session('carrito', []);
        $productos = Producto::whereIn('id', array_keys($carrito))->get();
        $total = $productos->sum(fn ($p) => $p->precio * $carrito[$p->id]);

        return view('carrito.index', compact('productos', 'carrito', 'total'));
    }

    public function agregar(Producto $producto)
    {
        $carrito = session('carrito', []);
        $actual = $carrito[$producto->id] ?? 0;

        if ($producto->stock <= 0 || $actual >= $producto->stock) {
            return back()->with('error', "No hay más stock disponible de {$producto->nombre}");
        }

        $carrito[$producto->id] = $actual + 1;
        session(['carrito' => $carrito]);

        return back()->with('ok', 'Producto agregado al carrito');
    }

    public function quitar(Producto $producto)
    {
        $carrito = session('carrito', []);
        unset($carrito[$producto->id]);
        session(['carrito' => $carrito]);

        return back();
    }

    public function agregarCombo(Request $request)
    {
        $request->validate([
            'cantidades' => 'required|array',
            'cantidades.*' => 'integer|min:0|max:99',
        ]);

        $cantidades = collect($request->cantidades)
            ->map(fn ($c) => (int) $c)
            ->filter(fn ($c) => $c > 0);

        if ($cantidades->isEmpty()) {
            return back()->with('error', 'Elige al menos un producto.');
        }

        $carrito = session('carrito', []);
        $productos = Producto::whereIn('id', $cantidades->keys())
            ->where('activo', true)
            ->get()
            ->keyBy('id');

        $ajustados = [];

        foreach ($cantidades as $id => $cant) {
            $p = $productos[$id] ?? null;
            if (!$p) {
                continue;
            }

            $actual = $carrito[$id] ?? 0;
            $disponible = max(0, $p->stock - $actual);
            $agregar = min($cant, $disponible);

            if ($agregar < $cant) {
                $ajustados[] = $p->nombre;
            }
            if ($agregar > 0) {
                $carrito[$id] = $actual + $agregar;
            }
        }

        session(['carrito' => $carrito]);

        // Desde la tienda ("volver") se queda en Productos; desde combo o asistente va al carrito
        if ($request->boolean('volver')) {
            $respuesta = redirect(url()->previous() . '#productos');
        } else {
            $respuesta = redirect()->route('carrito');
        }

        $respuesta->with('ok', 'Productos agregados al carrito');
        if ($ajustados) {
            $respuesta->with('error', 'Se ajustó la cantidad por falta de stock en: ' . implode(', ', $ajustados));
        }

        return $respuesta;
    }
}