@extends('admin.layout')
@section('contenido')
<div class="flex justify-between mb-4">
    <h2 class="text-xl font-semibold">Productos</h2>
    <a href="{{ route('admin.productos.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">Nuevo producto</a>
</div>
<table class="w-full bg-white rounded shadow text-left">
    <thead class="border-b">
        <tr><th class="p-3">Nombre</th><th>Categoría</th><th>Precio</th><th>Stock</th><th>Activo</th><th></th></tr>
    </thead>
    <tbody>
    @foreach ($productos as $p)
        <tr class="border-b">
            <td class="p-3">{{ $p->nombre }}</td>
            <td>{{ $p->categoria->nombre }}</td>
            <td>S/ {{ number_format($p->precio, 2) }}</td>
            <td>{{ $p->stock }}</td>
            <td>{{ $p->activo ? 'Sí' : 'No' }}</td>
            <td class="flex gap-3 p-3">
                <a href="{{ route('admin.productos.edit', $p) }}" class="text-blue-600">Editar</a>
                <form method="POST" action="{{ route('admin.productos.destroy', $p) }}" onsubmit="return confirm('¿Eliminar?')">
                    @csrf @method('DELETE')
                    <button class="text-red-600">Eliminar</button>
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
@endsection