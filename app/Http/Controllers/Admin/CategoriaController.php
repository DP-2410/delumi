<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    public function index()
    {
        $categorias = Categoria::withCount('productos')->get();
        return view('admin.categorias.index', compact('categorias'));
    }

    public function store(Request $request)
    {
        $data = $request->validate(['nombre' => 'required|max:80']);
        Categoria::create($data);
        return back()->with('ok', 'Categoría creada');
    }

    public function destroy(Categoria $categoria)
    {
        try {
            $categoria->delete();
        } catch (QueryException $e) {
            return back()->with('error', 'La categoría tiene productos, no se puede borrar.');
        }
        return back()->with('ok', 'Categoría eliminada');
    }
}