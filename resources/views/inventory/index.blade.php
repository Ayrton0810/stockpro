<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Movimientos de Inventario') }}
            </h2>
            <a href="{{ route('inventory.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded text-sm transition">
                + Registrar Movimiento
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Filtros de Movimientos -->
            <div class="bg-white p-4 rounded-lg shadow-sm border border-gray-200 mb-6">
                <form method="GET" action="{{ route('inventory.index') }}" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                    
                    <div class="md:col-span-5">
                        <label for="product_id" class="block text-sm font-medium text-gray-700 mb-1">Producto</label>
                        <select name="product_id" id="product_id" class="w-full border-gray-300 rounded-md text-sm focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">-- Todos los Productos --</option>
                            @foreach($products as $prod)
                                <option value="{{ $prod->id }}" {{ request('product_id') == $prod->id ? 'selected' : '' }}>
                                    {{ $prod->name }} ({{ $prod->sku }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="md:col-span-4">
                        <label for="type" class="block text-sm font-medium text-gray-700 mb-1">Tipo de Movimiento</label>
                        <select name="type" id="type" class="w-full border-gray-300 rounded-md text-sm focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">-- Todos los Tipos --</option>
                            <option value="in" {{ request('type') == 'in' ? 'selected' : '' }}>Entrada (+)</option>
                            <option value="out" {{ request('type') == 'out' ? 'selected' : '' }}>Salida (-)</option>
                            <option value="adjustment" {{ request('type') == 'adjustment' ? 'selected' : '' }}>Ajuste (=)</option>
                        </select>
                    </div>

                    <div class="md:col-span-3 flex space-x-2">
                        <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded text-sm transition">
                            Filtrar
                        </button>
                        
                        @if(request()->hasAny(['product_id', 'type']))
                            <a href="{{ route('inventory.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold py-2 px-3 rounded text-sm transition flex items-center justify-center">
                                Limpiar
                            </a>
                        @endif
                    </div>

                </form>
            </div>

            <!-- Tabla de Historial -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                <div class="p-6 text-gray-900">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b bg-gray-50 text-xs font-semibold text-gray-600 uppercase">
                                <th class="p-3">Fecha</th>
                                <th class="p-3">Producto</th>
                                <th class="p-3">Tipo</th>
                                <th class="p-3">Cant.</th>
                                <th class="p-3">Stock Prev. -> Nuevo</th>
                                <th class="p-3">Referencia</th>
                                <th class="p-3">Usuario</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 text-sm">
                            @forelse($movements as $m)
                                <tr class="hover:bg-gray-50">
                                    <td class="p-3 whitespace-nowrap text-gray-500">{{ $m->created_at->format('d/m/Y H:i') }}</td>
                                    <td class="p-3 font-semibold">{{ $m->product->name ?? 'N/A' }} <span class="text-xs text-gray-400 block">{{ $m->product->sku ?? '' }}</span></td>
                                    <td class="p-3">
                                        @if($m->type === 'in')
                                            <span class="px-2 py-1 text-xs font-bold bg-green-100 text-green-800 rounded">Entrada</span>
                                        @elseif($m->type === 'out')
                                            <span class="px-2 py-1 text-xs font-bold bg-red-100 text-red-800 rounded">Salida</span>
                                        @else
                                            <span class="px-2 py-1 text-xs font-bold bg-yellow-100 text-yellow-800 rounded">Ajuste</span>
                                        @endif
                                    </td>
                                    <td class="p-3 font-bold">
                                        {{ $m->type === 'in' ? '+' : ($m->type === 'out' ? '-' : '') }}{{ $m->quantity }}
                                    </td>
                                    <td class="p-3 text-gray-600">
                                        {{ $m->previous_stock }} &rarr; <span class="font-bold text-gray-900">{{ $m->new_stock }}</span>
                                    </td>
                                    <td class="p-3 text-gray-500">
                                        {{ $m->reference ?? '-' }}
                                        @if($m->notes)
                                            <span class="block text-xs text-gray-400 truncate max-w-xs">{{ $m->notes }}</span>
                                        @endif
                                    </td>
                                    <td class="p-3 text-gray-500">{{ $m->user->name ?? 'Sistema' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="p-4 text-center text-gray-500">No hay movimientos registrados.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="mt-4">
                        {{ $movements->links() }}
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>