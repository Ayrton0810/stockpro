<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Detalle de Venta: ') . $sale->invoice_number }}
            </h2>
            <div class="space-x-2">
                <a href="{{ route('sales.index') }}" class="px-3 py-1.5 bg-gray-200 text-gray-700 text-xs font-bold rounded hover:bg-gray-300">&larr; Volver al Historial</a>
                <a href="{{ route('pos.receipt', $sale->id) }}" target="_blank" class="px-3 py-1.5 bg-indigo-600 text-white text-xs font-bold rounded hover:bg-indigo-700">Imprimir Ticket PDF</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Cabecera de la Transacción -->
            <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200 grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <span class="text-xs text-gray-400 font-semibold uppercase">Comprobante</span>
                    <p class="text-lg font-mono font-bold text-indigo-600">{{ $sale->invoice_number }}</p>
                </div>
                <div>
                    <span class="text-xs text-gray-400 font-semibold uppercase">Fecha y Hora</span>
                    <p class="text-sm font-medium text-gray-800">{{ $sale->created_at->format('d/m/Y h:i:s A') }}</p>
                </div>
                <div>
                    <span class="text-xs text-gray-400 font-semibold uppercase">Atendido Por</span>
                    <p class="text-sm font-medium text-gray-800">{{ $sale->user->name ?? 'N/A' }}</p>
                </div>
            </div>

            <!-- Tabla de Artículos Vendidos -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                <div class="p-4 bg-gray-50 border-b">
                    <h3 class="text-sm font-bold text-gray-700 uppercase">Productos en esta Venta</h3>
                </div>
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left font-semibold text-gray-600">Producto</th>
                            <th class="px-4 py-2 text-center font-semibold text-gray-600">Precio Unitario</th>
                            <th class="px-4 py-2 text-center font-semibold text-gray-600">Cantidad</th>
                            <th class="px-4 py-2 text-right font-semibold text-gray-600">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($sale->items as $item)
                            <tr>
                                <td class="px-4 py-3 font-medium text-gray-800">{{ $item->product_name }}</td>
                                <td class="px-4 py-3 text-center text-gray-600">${{ number_format($item->unit_price, 2) }}</td>
                                <td class="px-4 py-3 text-center font-bold text-gray-700">{{ $item->quantity }}</td>
                                <td class="px-4 py-3 text-right font-bold text-gray-900">${{ number_format($item->subtotal, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <!-- Resumen Monetario -->
                <div class="p-4 bg-gray-50 border-t space-y-1 text-right">
                    <div class="text-sm text-gray-600">Subtotal: <span class="font-semibold">${{ number_format($sale->subtotal, 2) }}</span></div>
                    <div class="text-lg font-extrabold text-indigo-600">Total Venta: <span>${{ number_format($sale->total, 2) }}</span></div>
                    <div class="text-xs text-gray-500 mt-2">
                        Monto Recibido: ${{ number_format($sale->paid_amount, 2) }} | Cambio Devuelto: ${{ number_format($sale->change_amount, 2) }}
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>