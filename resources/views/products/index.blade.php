<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Gestión de Productos') }}
            </h2>
            <a href="{{ route('products.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded shadow">
                + Nuevo Producto
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <!-- Seccion de Busqueda y Filtros -->
<div class="bg-white p-4 rounded-lg shadow-sm border border-gray-200 mb-6">
    <form method="GET" action="{{ route('products.index') }}" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
        
        <!-- Input de Búsqueda por Nombre o SKU -->
        <div class="md:col-span-5">
            <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Buscar Producto</label>
            <div class="relative rounded-md shadow-sm">
                <input type="text" 
                       name="search" 
                       id="search" 
                       value="{{ request('search') }}" 
                       placeholder="Nombre o código SKU..." 
                       class="w-full border-gray-300 rounded-md text-sm focus:ring-indigo-500 focus:border-indigo-500">
            </div>
        </div>

        <!-- Filtro por Categoría -->
        <div class="md:col-span-4">
            <label for="category_id" class="block text-sm font-medium text-gray-700 mb-1">Categoría</label>
            <select name="category_id" id="category_id" class="w-full border-gray-300 rounded-md text-sm focus:ring-indigo-500 focus:border-indigo-500">
                <option value="">-- Todas las Categorías --</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Botones de Acción -->
        <div class="md:col-span-3 flex space-x-2">
            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded text-sm transition">
                Filtrar
            </button>
            
            @if(request()->hasAny(['search', 'category_id']))
                <a href="{{ route('products.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold py-2 px-3 rounded text-sm transition flex items-center justify-center">
                    Limpiar
                </a>
            @endif
        </div>

    </form>
</div>
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b bg-gray-50">
                                <th class="p-3">SKU</th>
                                <th class="p-3">Producto</th>
                                <th class="p-3">Categoría</th>
                                <th class="p-3">Precio</th>
                                <th class="p-3">Stock</th>
                                <th class="p-3">Atributos Extra</th>
                                <th class="p-3 text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($products as $product)
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="p-3 font-mono text-xs text-gray-600">{{ $product->sku }}</td>
                                    <td class="p-3 font-semibold">{{ $product->name }}</td>
                                    <td class="p-3">{{ $product->category->name ?? 'Sin Categoría' }}</td>
                                    <td class="p-3 text-emerald-600 font-bold">${{ number_format($product->sale_price, 2) }}</td>
                                    <td class="p-3">
                                        <span class="px-2 py-1 rounded text-xs font-bold {{ $product->current_stock > 5 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                            {{ $product->current_stock }} unids.
                                        </span>
                                    </td>
                                    <td class="p-3 text-xs">
                                        @if(!empty($product->attributes))
                                            @foreach($product->attributes as $key => $val)
                                                <span class="inline-block bg-gray-100 border rounded px-1.5 py-0.5 mr-1 mb-1">
                                                    <strong>{{ ucfirst($key) }}:</strong> {{ $val }}
                                                </span>
                                            @endforeach
                                        @else
                                            <span class="text-gray-400">-</span>
                                        @endif
                                    </td>
                                    <td class="p-3 text-right space-x-2">
                                        <a href="{{ route('products.edit', $product) }}" class="text-blue-600 hover:underline">Editar</a>
                                        <form action="{{ route('products.destroy', $product) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" onclick="return confirm('¿Eliminar este producto?')" class="text-red-600 hover:underline">Eliminar</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="p-3 text-center text-gray-500">No hay productos registrados.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="mt-4">
                        {{ $products->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>