<x-app-layout>
    <x-slot name="header">
    <div class="flex justify-between items-center">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Gestión de Proveedores') }}
        </h2>
        <a href="{{ route('suppliers.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded shadow">
            + Nuevo Proveedor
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
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b bg-gray-50">
                                <th class="p-3">Razón Social</th>
                                <th class="p-3">RIF/NIT</th>
                                <th class="p-3">Contacto</th>
                                <th class="p-3">Teléfono / Email</th>
                                <th class="p-3 text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($suppliers as $supplier)
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="p-3 font-semibold">{{ $supplier->company_name }}</td>
                                    <td class="p-3 text-gray-700">{{ $supplier->tax_id }}</td>
                                    <td class="p-3">{{ $supplier->contact_name ?? '-' }}</td>
                                    <td class="p-3 text-sm">
                                        <div>{{ $supplier->phone ?? 'Sin teléfono' }}</div>
                                        <div class="text-gray-500">{{ $supplier->email ?? '' }}</div>
                                    </td>
                                    <td class="p-3 text-right space-x-2">
                                        <a href="{{ route('suppliers.edit', $supplier) }}" class="text-blue-600 hover:underline">Editar</a>
                                        <form action="{{ route('suppliers.destroy', $supplier) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" onclick="return confirm('¿Desea eliminar este proveedor?')" class="text-red-600 hover:underline">Eliminar</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="p-3 text-center text-gray-500">No hay proveedores registrados.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="mt-4">
                        {{ $suppliers->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>