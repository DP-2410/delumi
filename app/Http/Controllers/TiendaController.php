<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Http\Request;

class TiendaController extends Controller
{
    public function index(Request $request)
    {
        $categorias = Categoria::withCount(['productos' => fn ($q) => $q->where('activo', true)])->get();

        $query = Producto::where('activo', true)->with('categoria');

        if ($request->filled('categoria')) {
            $query->where('categoria_id', $request->categoria);
        }
        if ($request->filled('buscar')) {
            $query->where('nombre', 'like', '%' . $request->buscar . '%');
        }

        if ($request->orden === 'precio_asc') {
            $query->orderBy('precio');
        } elseif ($request->orden === 'precio_desc') {
            $query->orderByDesc('precio');
        } else {
            $query->latest();
        }

        $productos = $query->get();

        return view('tienda.index', compact('productos', 'categorias'));
    }

    public function combo()
    {
        $productos = Producto::where('activo', true)->where('stock', '>', 0)->get();
        return view('tienda.combo', compact('productos'));
    }
}