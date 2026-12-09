@extends('admin.layout')
@section('contenido')
<h2 class="text-xl font-semibold mb-4">{{ $producto->exists ? 'Editar' : 'Nuevo' }} producto</h2>

<form method="POST" enctype="multipart/form-data"
      action="{{ $producto->exists ? route('admin.productos.update', $producto) : route('admin.productos.store') }}"
      class="bg-white p-6 rounded shadow space-y-4 max-w-xl">
    @csrf
    @if ($producto->exists) @method('PUT') @endif

    <div>
        <label>Categoría</label>
        <select name="categoria_id" class="border rounded w-full p-2">
            @foreach ($categorias as $c)
                <option value="{{ $c->id }}" @selected(old('categoria_id', $producto->categoria_id) == $c->id)>{{ $c->nombre }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label>Nombre</label>
        <input name="nombre" value="{{ old('nombre', $producto->nombre) }}" class="border rounded w-full p-2">
    </div>
    <div>
        <label>Descripción</label>
        <textarea name="descripcion" class="border rounded w-full p-2">{{ old('descripcion', $producto->descripcion) }}</textarea>
    </div>
    <div>
        <label>Precio (S/)</label>
        <input name="precio" type="number" step="0.01" value="{{ old('precio', $producto->precio) }}" class="border rounded w-full p-2">
    </div>
    <div>
        <label>Stock</label>
        <input name="stock" type="number" value="{{ old('stock', $producto->stock ?? 0) }}" class="border rounded w-full p-2">
    </div>
    <div>
        <label>Imagen</label>
        <input name="imagen" type="file" class="w-full">
        @if ($producto->imagen)
            <img src="{{ asset('storage/'.$producto->imagen) }}" class="h-20 mt-2">
        @endif
    </div>
    <label class="flex gap-2 items-center">
        <input type="checkbox" name="activo" value="1" @checked(old('activo', $producto->exists ? $producto->activo : true))>
        Activo (visible en la tienda)
    </label>

    <button class="bg-green-600 text-white px-6 py-2 rounded">Guardar</button>
    <a href="{{ route('admin.productos.index') }}" class="text-gray-600 ml-3">Cancelar</a>
</form>
@endsection