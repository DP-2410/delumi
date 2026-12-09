<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="space-y-2">
    <p>¡Bienvenido a Delumi!</p>
    <a href="{{ route('tienda') }}" class="text-blue-600 underline block">Ir a la tienda</a>
    <a href="{{ route('pedidos.index') }}" class="text-blue-600 underline block">Ver mis pedidos</a>
</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
