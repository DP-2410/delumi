<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    private function reglas()
    {
        return [
            'categoria_id' => 'required|exists:categorias,id',
            'nombre' => 'required|max:120',
            'descripcion' => 'nullable',
            'precio' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'imagen' => 'nullable|image|max:2048',
        ];
    }

    public function index()
    {
        $productos = Producto::with('categoria')->latest()->get();
        return view('admin.productos.index', compact('productos'));
    }

    public function create()
    {
        return view('admin.productos.form', [
            'producto' => new Producto(),
            'categorias' => Categoria::all(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->reglas());
        $data['activo'] = $request->boolean('activo');
        if ($request->hasFile('imagen')) {
            $data['imagen'] = $request->file('imagen')->store('productos', 'public');
        }
        Producto::create($data);
        return redirect()->route('admin.productos.index')->with('ok', 'Producto creado');
    }

    public function edit(Producto $producto)
    {
        return view('admin.productos.form', [
            'producto' => $producto,
            'categorias' => Categoria::all(),
        ]);
    }

    public function update(Request $request, Producto $producto)
    {
        $data = $request->validate($this->reglas());
        $data['activo'] = $request->boolean('activo');
        if ($request->hasFile('imagen')) {
            $data['imagen'] = $request->file('imagen')->store('productos', 'public');
        } else {
            unset($data['imagen']);
        }
        $producto->update($data);
        return redirect()->route('admin.productos.index')->with('ok', 'Producto actualizado');
    }

    public function destroy(Producto $producto)
    {
        try {
            $producto->delete();
        } catch (QueryException $e) {
            return back()->with('error', 'Este producto tiene pedidos. Mejor desactívalo (editar → quitar "Activo").');
        }
        return back()->with('ok', 'Producto eliminado');
    }
}