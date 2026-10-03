<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Historial de Ventas') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Formulario de Filtros -->
            <div class="bg-white p-4 rounded-lg shadow-sm border border-gray-200">
                <form method="GET" action="{{ route('sales.index') }}" class="grid grid-cols-1 md:grid-cols-12 gap-4">
                    
                    <!-- Búsqueda por Factura -->
                    <div class="md:col-span-3">
                        <label for="invoice" class="block text-xs font-semibold text-gray-600 uppercase mb-1">Nº Comprobante</label>
                        <input type="text" name="invoice" id="invoice" value="{{ request('invoice') }}" placeholder="Ej: V-000001" class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <!-- Método de Pago -->
                    <div class="md:col-span-2">
                        <label for="payment_method" class="block text-xs font-semibold text-gray-600 uppercase mb-1">Método de Pago</label>
                        <select name="payment_method" id="payment_method" class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">Todos</option>
                            <option value="cash" {{ request('payment_method') == 'cash' ? 'selected' : '' }}>Efectivo</option>
                            <option value="card" {{ request('payment_method') == 'card' ? 'selected' : '' }}>Tarjeta / Punto</option>
                            <option value="transfer" {{ request('payment_method') == 'transfer' ? 'selected' : '' }}>Transferencia</option>
                            <option value="other" {{ request('payment_method') == 'other' ? 'selected' : '' }}>Otro</option>
                        </select>
                    </div>

                    <!-- Cajero -->
                    <div class="md:col-span-3">
                        <label for="user_id" class="block text-xs font-semibold text-gray-600 uppercase mb-1">Cajero</label>
                        <select name="user_id" id="user_id" class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">Todos los cajeros</option>
                            @foreach($cashiers as $cashier)
                                <option value="{{ $cashier->id }}" {{ request('user_id') == $cashier->id ? 'selected' : '' }}>
                                    {{ $cashier->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Fecha Desde -->
                    <div class="md:col-span-2">
                        <label for="date_from" class="block text-xs font-semibold text-gray-600 uppercase mb-1">Desde</label>
                        <input type="date" name="date_from" id="date_from" value="{{ request('date_from') }}" class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <!-- Fecha Hasta -->
                    <div class="md:col-span-2">
                        <label for="date_to" class="block text-xs font-semibold text-gray-600 uppercase mb-1">Hasta</label>
                        <input type="date" name="date_to" id="date_to" value="{{ request('date_to') }}" class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <!-- Botones -->
                    <div class="md:col-span-12 flex justify-end space-x-2 border-t pt-3">
                        @if(request()->hasAny(['invoice', 'payment_method', 'user_id', 'date_from', 'date_to']))
                            <a href="{{ route('sales.index') }}" class="px-3 py-2 bg-gray-200 text-gray-700 text-xs font-bold rounded hover:bg-gray-300">Limpiar</a>
                        @endif
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white text-xs font-bold rounded hover:bg-indigo-700">Filtrar Ventas</button>
                    </div>

                </form>
            </div>

            <!-- Tabla de Historial -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left font-semibold text-gray-600">Comprobante</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-600">Fecha y Hora</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-600">Cajero</th>
                                <th class="px-4 py-3 text-center font-semibold text-gray-600">Método de Pago</th>
                                <th class="px-4 py-3 text-center font-semibold text-gray-600">Ítems</th>
                                <th class="px-4 py-3 text-right font-semibold text-gray-600">Total</th>
                                <th class="px-4 py-3 text-right font-semibold text-gray-600">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($sales as $sale)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3 font-mono font-bold text-indigo-600">{{ $sale->invoice_number }}</td>
                                    <td class="px-4 py-3 text-gray-600">{{ $sale->created_at->format('d/m/Y h:i A') }}</td>
                                    <td class="px-4 py-3 font-medium text-gray-800">{{ $sale->user->name ?? 'N/A' }}</td>
                                    <td class="px-4 py-3 text-center">
                                        @switch($sale->payment_method)
                                            @case('cash')
                                                <span class="px-2 py-1 text-xs font-semibold bg-green-100 text-green-800 rounded-full">Efectivo</span>
                                                @break
                                            @case('card')
                                                <span class="px-2 py-1 text-xs font-semibold bg-blue-100 text-blue-800 rounded-full">Tarjeta</span>
                                                @break
                                            @case('transfer')
                                                <span class="px-2 py-1 text-xs font-semibold bg-purple-100 text-purple-800 rounded-full">Transferencia</span>
                                                @break
                                            @default
                                                <span class="px-2 py-1 text-xs font-semibold bg-gray-100 text-gray-800 rounded-full">Otro</span>
                                        @endswitch
                                    </td>
                                    <td class="px-4 py-3 text-center font-semibold text-gray-700">{{ $sale->items->sum('quantity') }}</td>
                                    <td class="px-4 py-3 text-right font-extrabold text-gray-900">${{ number_format($sale->total, 2) }}</td>
                                    <td class="px-4 py-3 text-right space-x-2">
                                        <a href="{{ route('sales.show', $sale->id) }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-900">Detalles</a>
                                        <a href="{{ route('pos.receipt', $sale->id) }}" target="_blank" class="text-xs font-bold text-gray-600 hover:text-gray-900">Ticket PDF</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-4 py-8 text-center text-gray-400">
                                        No se encontraron registros de ventas con los criterios especificados.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($sales->hasPages())
                    <div class="p-4 border-t">
                        {{ $sales->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>