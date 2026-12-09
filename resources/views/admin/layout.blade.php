<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Admin - Delumi</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">
    <header class="bg-gray-900 text-white p-4 flex gap-6 items-center">
        <span class="font-bold text-xl">Delumi Admin</span>
        <a href="{{ route('admin.productos.index') }}">Productos</a>
        <a href="{{ route('admin.categorias.index') }}">Categorías</a>
        <a href="{{ route('admin.pedidos.index') }}">
    Pedidos
    @php $pendientes = \App\Models\Pedido::where('estado_pago', 'pendiente')->whereNotNull('comprobante')->count(); @endphp
    @if ($pendientes > 0)
        <span class="bg-red-600 text-white text-xs rounded-full px-2 py-0.5 ml-1">{{ $pendientes }}</span>
    @endif
</a>
        <a href="{{ route('tienda') }}" class="ml-auto">Ver tienda</a>
    </header>
    <main class="max-w-6xl mx-auto p-6">
        @if (session('ok'))
            <div class="bg-green-100 text-green-800 p-3 rounded mb-4">{{ session('ok') }}</div>
        @endif
        @if (session('error'))
            <div class="bg-red-100 text-red-800 p-3 rounded mb-4">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="bg-red-100 text-red-800 p-3 rounded mb-4">
                @foreach ($errors->all() as $e) <p>{{ $e }}</p> @endforeach
            </div>
        @endif
        @yield('contenido')
    </main>
</body>
</html>