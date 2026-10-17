<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editar Producto') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('products.update', $product) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-gray-700 font-bold mb-2">Nombre del Producto</label>
                            <input type="text" name="name" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" required value="{{ old('name', $product->name) }}">
                            @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-gray-700 font-bold mb-2">Código SKU</label>
                            <input type="text" name="sku" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" required value="{{ old('sku', $product->sku) }}">
                            @error('sku') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-4">
                        <div>
                            <label class="block text-gray-700 font-bold mb-2">Categoría</label>
                            <select name="category_id" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" required>
                                <option value="">-- Seleccionar --</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) ==$category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-gray-700 font-bold mb-2">Proveedor</label>
                            <select name="supplier_id" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="">-- Opcional --</option>
                                @foreach($suppliers as $supplier)
                                    <option value="{{ $supplier->id }}" {{ old('supplier_id', $product->suppliers->first()?->id) ==$supplier->id ? 'selected' : '' }}>
                                        {{ $supplier->company_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-gray-700 font-bold mb-2">Costo ($)</label>
                            <input type="number" step="0.01" min="0" name="cost_price" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" required value="{{ old('cost_price', $product->cost_price) }}">
                            @error('cost_price') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-gray-700 font-bold mb-2">Precio de Venta ($)</label>
                            <input type="number" step="0.01" name="price" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" required value="{{ old('price', $product->sale_price ?? $product->price) }}">
                            @error('price') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-gray-700 font-bold mb-2">Stock Actual</label>
                            <input type="number" name="stock" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" required value="{{ old('stock', $product->current_stock ?? $product->stock) }}">
                            @error('stock') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Descripción</label>
                        <textarea name="description" rows="2" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">{{ old('description', $product->description) }}</textarea>
                    </div>

                    <!-- Atributos Dinámicos (JSON) -->
                    <div class="mb-6 border-t pt-4">
                        <div class="flex justify-between items-center mb-2">
                            <label class="block text-gray-700 font-bold">Atributos Dinámicos</label>
                            <button type="button" id="add-attr-btn" class="bg-gray-800 text-white text-xs font-bold py-1 px-3 rounded hover:bg-gray-700">
                                + Agregar Atributo
                            </button>
                        </div>
                        <p class="text-xs text-gray-500 mb-3">Modifica los valores o añade nuevas propiedades personalizadas.</p>

                        <div id="attributes-container" class="space-y-2">
                            @if(!empty($product->attributes) && count($product->attributes) > 0)
                                @foreach($product->attributes as $key =>$value)
                                    <div class="flex space-x-2 items-center attribute-row">
                                        <input type="text" name="attr_keys[]" value="{{ $key }}" placeholder="Propiedad (ej: Talla)" class="w-1/2 border-gray-300 rounded-md shadow-sm text-sm">
                                        <input type="text" name="attr_values[]" value="{{ $value }}" placeholder="Valor (ej: L)" class="w-1/2 border-gray-300 rounded-md shadow-sm text-sm">
                                        <button type="button" onclick="this.parentElement.remove()" class="text-red-600 hover:text-red-800 font-bold px-2">✕</button>
                                    </div>
                                @endforeach
                            @else
                                <div class="flex space-x-2 items-center attribute-row">
                                    <input type="text" name="attr_keys[]" placeholder="Propiedad (ej: Color)" class="w-1/2 border-gray-300 rounded-md shadow-sm text-sm">
                                    <input type="text" name="attr_values[]" placeholder="Valor (ej: Rojo)" class="w-1/2 border-gray-300 rounded-md shadow-sm text-sm">
                                    <button type="button" onclick="this.parentElement.remove()" class="text-red-600 hover:text-red-800 font-bold px-2">✕</button>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="flex justify-end space-x-2">
                        <a href="{{ route('products.index') }}" class="bg-gray-500 text-white font-bold py-2 px-4 rounded hover:bg-gray-600">Cancelar</a>
                        <button type="submit" class="bg-indigo-600 text-white font-bold py-2 px-4 rounded hover:bg-indigo-700">Actualizar Producto</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('add-attr-btn').addEventListener('click', function() {
            const container = document.getElementById('attributes-container');
            const row = document.createElement('div');
            row.className = 'flex space-x-2 items-center attribute-row';
            row.innerHTML = `
                <input type="text" name="attr_keys[]" placeholder="Propiedad (ej: Color)" class="w-1/2 border-gray-300 rounded-md shadow-sm text-sm">
                <input type="text" name="attr_values[]" placeholder="Valor (ej: Azul)" class="w-1/2 border-gray-300 rounded-md shadow-sm text-sm">
                <button type="button" onclick="this.parentElement.remove()" class="text-red-600 hover:text-red-800 font-bold px-2">✕</button>
            `;
            container.appendChild(row);
        });
    </script>
</x-app-layout>