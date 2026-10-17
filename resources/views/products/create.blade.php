<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Registrar Producto') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('products.store') }}" method="POST">
                    @csrf



                    <!-- Sección de Atributos Extra -->
<div class="mt-6 border-t pt-4">
    <div class="flex justify-between items-center mb-3">
        <label class="block font-medium text-sm text-gray-700">Atributos Extra (Opcional)</label>
        <button type="button" id="add-attribute" class="bg-gray-800 hover:bg-gray-700 text-white text-xs font-bold py-1 px-3 rounded">
            + Agregar Atributo
        </button>
    </div>

    <div id="attributes-container" class="space-y-2">
        <!-- Fila inicial por defecto -->
        <div class="flex space-x-2 attribute-row">
            <input type="text" name="attr_keys[]" placeholder="Ej: Color" class="w-1/2 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
            <input type="text" name="attr_values[]" placeholder="Ej: Azul" class="w-1/2 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
            <button type="button" class="remove-row text-red-600 hover:text-red-800 font-bold px-2">✕</button>
        </div>
    </div>
</div>

<!-- Script en JavaScript Vanilla -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const container = document.getElementById('attributes-container');
        const addButton = document.getElementById('add-attribute');

        // Agregar nueva fila
        addButton.addEventListener('click', function () {
            const newRow = document.createElement('div');
            newRow.classList.add('flex', 'space-x-2', 'attribute-row');
            newRow.innerHTML = `
                <input type="text" name="attr_keys[]" placeholder="Atributo (Ej: Talla)" class="w-1/2 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                <input type="text" name="attr_values[]" placeholder="Valor (Ej: XL)" class="w-1/2 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                <button type="button" class="remove-row text-red-600 hover:text-red-800 font-bold px-2">✕</button>
            `;
            container.appendChild(newRow);
        });

        // Eliminar fila
        container.addEventListener('click', function (e) {
            if (e.target.classList.contains('remove-row')) {
                const rows = container.querySelectorAll('.attribute-row');
                if (rows.length > 1) {
                    e.target.closest('.attribute-row').remove();
                } else {
                    // Si queda una sola fila, se limpian los inputs en lugar de eliminar la fila
                    const inputs = e.target.closest('.attribute-row').querySelectorAll('input');
                    inputs.forEach(input => input.value = '');
                }
            }
        });
    });
</script>




                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-gray-700 font-bold mb-2">Nombre del Producto</label>
                            <input type="text" name="name" class="w-full border-gray-300 rounded-md shadow-sm" required value="{{ old('name') }}">
                        </div>

                        <div>
                            <label class="block text-gray-700 font-bold mb-2">Código SKU</label>
                            <input type="text" name="sku" class="w-full border-gray-300 rounded-md shadow-sm" required value="{{ old('sku') }}">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-4">
                        <div>
                            <label class="block text-gray-700 font-bold mb-2">Categoría</label>
                            <select name="category_id" class="w-full border-gray-300 rounded-md shadow-sm" required>
                                <option value="">-- Seleccionar --</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-gray-700 font-bold mb-2">Proveedor</label>
                            <select name="supplier_id" class="w-full border-gray-300 rounded-md shadow-sm">
                                <option value="">-- Opcional --</option>
                                @foreach($suppliers as $supplier)
                                    <option value="{{ $supplier->id }}">{{ $supplier->company_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-gray-700 font-bold mb-2">Costo ($)</label>
                            <input type="number" step="0.01" min="0" name="cost_price" class="w-full border-gray-300 rounded-md shadow-sm" required value="{{ old('cost_price') }}">
                            @error('cost_price') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-gray-700 font-bold mb-2">Precio de Venta ($)</label>
                            <input type="number" step="0.01" min="0" name="price" class="w-full border-gray-300 rounded-md shadow-sm" required value="{{ old('price') }}">
                            @error('price') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-gray-700 font-bold mb-2">Stock Inicial</label>
                            <input type="number" name="stock" class="w-full border-gray-300 rounded-md shadow-sm" required value="{{ old('stock', 0) }}">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Descripción</label>
                        <textarea name="description" rows="2" class="w-full border-gray-300 rounded-md shadow-sm">{{ old('description') }}</textarea>
                    </div>

                    <div class="mb-6 border-t pt-4">
                        <div class="flex justify-between items-center mb-2">
                            <label class="block text-gray-700 font-bold">Atributos Dinámicos (JSON)</label>
                            <button type="button" id="add-attr-btn" class="bg-gray-800 text-white text-xs font-bold py-1 px-3 rounded hover:bg-gray-700">
                                + Agregar Atributo
                            </button>
                        </div>
                        <div id="attributes-container" class="space-y-2"></div>
                    </div>

                    <div class="flex justify-end space-x-2">
                        <a href="{{ route('products.index') }}" class="bg-gray-500 text-white font-bold py-2 px-4 rounded">Cancelar</a>
                        <button type="submit" class="bg-indigo-600 text-white font-bold py-2 px-4 rounded">Guardar Producto</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('add-attr-btn').addEventListener('click', function() {
            const container = document.getElementById('attributes-container');
            const row = document.createElement('div');
            row.className = 'flex space-x-2 items-center';
            row.innerHTML = `
                <input type="text" name="attr_keys[]" placeholder="Propiedad (ej: Talla)" class="w-1/2 border-gray-300 rounded-md shadow-sm text-sm" required>
                <input type="text" name="attr_values[]" placeholder="Valor (ej: L)" class="w-1/2 border-gray-300 rounded-md shadow-sm text-sm" required>
                <button type="button" onclick="this.parentElement.remove()" class="text-red-600 hover:text-red-800 font-bold px-2">X</button>
            `;
            container.appendChild(row);
        });
    </script>
</x-app-layout>