<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editar Proveedor') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('suppliers.update', $supplier) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-gray-700 font-bold mb-2" for="company_name">Razón Social</label>
                            <input type="text" name="company_name" id="company_name" class="w-full border-gray-300 rounded-md shadow-sm" required value="{{ old('company_name', $supplier->company_name) }}">
                            @error('company_name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-gray-700 font-bold mb-2" for="tax_id">RIF / NIT / CUIT</label>
                            <input type="text" name="tax_id" id="tax_id" class="w-full border-gray-300 rounded-md shadow-sm" required value="{{ old('tax_id', $supplier->tax_id) }}">
                            @error('tax_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                        <div>
                            <label class="block text-gray-700 font-bold mb-2" for="contact_name">Persona de Contacto</label>
                            <input type="text" name="contact_name" id="contact_name" class="w-full border-gray-300 rounded-md shadow-sm" value="{{ old('contact_name', $supplier->contact_name) }}">
                        </div>

                        <div>
                            <label class="block text-gray-700 font-bold mb-2" for="phone">Teléfono</label>
                            <input type="text" name="phone" id="phone" class="w-full border-gray-300 rounded-md shadow-sm" value="{{ old('phone', $supplier->phone) }}">
                        </div>

                        <div>
                            <label class="block text-gray-700 font-bold mb-2" for="email">Correo Electrónico</label>
                            <input type="email" name="email" id="email" class="w-full border-gray-300 rounded-md shadow-sm" value="{{ old('email', $supplier->email) }}">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2" for="address">Dirección Fiscal</label>
                        <textarea name="address" id="address" rows="3" class="w-full border-gray-300 rounded-md shadow-sm">{{ old('address', $supplier->address) }}</textarea>
                    </div>

                    <div class="flex justify-end space-x-2">
                        <a href="{{ route('suppliers.index') }}" class="bg-gray-500 text-white font-bold py-2 px-4 rounded">Cancelar</a>
                        <button type="submit" class="bg-indigo-600 text-white font-bold py-2 px-4 rounded">Actualizar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>