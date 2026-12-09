@extends('admin.layout')
@section('contenido')
<h2 class="text-xl font-semibold mb-4">Categorías</h2>

<form method="POST" action="{{ route('admin.categorias.store') }}" class="flex gap-3 mb-6">
    @csrf
    <input name="nombre" placeholder="Nueva categoría" class="border rounded p-2">
    <button class="bg-blue-600 text-white px-4 py-2 rounded">Agregar</button>
</form>

@foreach ($categorias as $c)
    <div class="bg-white rounded shadow p-3 mb-2 flex justify-between">
        <span>{{ $c->nombre }} ({{ $c->productos_count }} productos)</span>
        <form method="POST" action="{{ route('admin.categorias.destroy', $c) }}" onsubmit="return confirm('¿Eliminar?')">
            @csrf @method('DELETE')
            <button class="text-red-600">Eliminar</button>
        </form>
    </div>
@endforeach
@endsection