<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Registrar Movimiento de Inventario') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border border-gray-200">
                
                @if ($errors->any())
                    <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('inventory.store') }}">
                    @csrf

                    <!-- Seleccionar Producto -->
                    <div class="mb-4">
                        <label for="product_id" class="block text-sm font-medium text-gray-700">Producto *</label>
                        <select name="product_id" id="product_id" required class="mt-1 w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">-- Seleccionar Producto --</option>
                            @foreach($products as $prod)
                                <option value="{{ $prod->id }}" {{ old('product_id') == $prod->id ? 'selected' : '' }}>
                                    {{ $prod->name }} (SKU: {{ $prod->sku }}) - Stock Actual: {{ $prod->current_stock }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Tipo de Movimiento -->
                    <div class="mb-4">
                        <label for="type" class="block text-sm font-medium text-gray-700">Tipo de Movimiento *</label>
                        <select name="type" id="type" required class="mt-1 w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="in" {{ old('type') == 'in' ? 'selected' : '' }}>Entrada (+ Sumar al Stock)</option>
                            <option value="out" {{ old('type') == 'out' ? 'selected' : '' }}>Salida (- Restar del Stock)</option>
                            <option value="adjustment" {{ old('type') == 'adjustment' ? 'selected' : '' }}>Ajuste (= Establecer Stock Exacto)</option>
                        </select>
                    </div>

                    <!-- Cantidad -->
                    <div class="mb-4">
                        <label for="quantity" class="block text-sm font-medium text-gray-700">Cantidad / Nuevo Stock *</label>
                        <input type="number" min="1" name="quantity" id="quantity" value="{{ old('quantity') }}" required class="mt-1 w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" placeholder="Ej. 10">
                    </div>

                    <!-- Referencia / Documento -->
                    <div class="mb-4">
                        <label for="reference" class="block text-sm font-medium text-gray-700">Referencia / N° Factura / Orden (Opcional)</label>
                        <input type="text" name="reference" id="reference" value="{{ old('reference') }}" class="mt-1 w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" placeholder="Ej. FAC-00123 u Orden #45">
                    </div>

                    <!-- Notas / Observaciones -->
                    <div class="mb-6">
                        <label for="notes" class="block text-sm font-medium text-gray-700">Notas / Motivo (Opcional)</label>
                        <textarea name="notes" id="notes" rows="3" class="mt-1 w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" placeholder="Ej. Producto dañado en traslado, o ajuste por inventario físico.">{{ old('notes') }}</textarea>
                    </div>

                    <!-- Botones -->
                    <div class="flex justify-end space-x-3">
                        <a href="{{ route('inventory.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold py-2 px-4 rounded transition">
                            Cancelar
                        </a>
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded transition">
                            Guardar Movimiento
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>