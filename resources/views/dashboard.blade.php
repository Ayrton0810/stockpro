<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Panel de Control') }}
        </h2>
    </x-slot>

    <!-- Carga de Chart.js desde CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Grid de Tarjetas KPI -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                
                <!-- Ventas de Hoy -->
                <div class="bg-white overflow-hidden shadow-sm rounded-lg p-5 border-l-4 border-indigo-500">
                    <div class="text-xs font-bold text-indigo-600 uppercase tracking-wider">Ventas de Hoy</div>
                    <div class="mt-2 flex justify-between items-baseline">
                        <span class="text-2xl font-extrabold text-gray-900">${{ number_format($todaySalesTotal, 2) }}</span>
                        <span class="text-xs text-gray-500 font-semibold">{{ $todaySalesCount }} transacción(es)</span>
                    </div>
                </div>

                <!-- Total Productos Activos -->
                <div class="bg-white overflow-hidden shadow-sm rounded-lg p-5 border-l-4 border-blue-500">
                    <div class="text-xs font-bold text-blue-600 uppercase tracking-wider">Productos Activos</div>
                    <div class="mt-2 flex justify-between items-baseline">
                        <span class="text-2xl font-extrabold text-gray-900">{{ $totalProducts }}</span>
                        <a href="{{ route('products.index') }}" class="text-xs text-blue-600 hover:underline">Ver catálogo &rarr;</a>
                    </div>
                </div>

                <!-- Valor de Inventario (Costo) -->
                <div class="bg-white overflow-hidden shadow-sm rounded-lg p-5 border-l-4 border-emerald-500">
                    <div class="text-xs font-bold text-emerald-600 uppercase tracking-wider">Valor Inventario (Costo)</div>
                    <div class="mt-2">
                        <span class="text-2xl font-extrabold text-gray-900">${{ number_format($inventoryCostValue, 2) }}</span>
                    </div>
                </div>

                <!-- Valor Estimado Venta -->
                <div class="bg-white overflow-hidden shadow-sm rounded-lg p-5 border-l-4 border-purple-500">
                    <div class="text-xs font-bold text-purple-600 uppercase tracking-wider">Valor Estimado (Venta)</div>
                    <div class="mt-2">
                        <span class="text-2xl font-extrabold text-gray-900">${{ number_format($inventorySaleValue, 2) }}</span>
                    </div>
                </div>

            </div>

            <!-- Sección de Gráficos -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

                <!-- Gráfico de Ventas (8 Cols) -->
                <div class="lg:col-span-8 bg-white p-5 rounded-lg shadow-sm border border-gray-100">
                    <h3 class="text-sm font-bold text-gray-700 mb-4 uppercase tracking-wider">Ventas de los Últimos 7 Días ($)</h3>
                    <div class="relative h-64">
                        <canvas id="salesChart"></canvas>
                    </div>
                </div>

                <!-- Gráfico de Categorías (4 Cols) -->
                <div class="lg:col-span-4 bg-white p-5 rounded-lg shadow-sm border border-gray-100">
                    <h3 class="text-sm font-bold text-gray-700 mb-4 uppercase tracking-wider">Productos por Categoría</h3>
                    <div class="relative h-64 flex justify-center">
                        <canvas id="categoriesChart"></canvas>
                    </div>
                </div>

            </div>

            <!-- Tabla de Alerta: Stock Bajo o Crítico -->
            <div class="bg-white overflow-hidden shadow-sm rounded-lg p-5 border border-red-100">
                <div class="flex justify-between items-center mb-4">
                    <div class="flex items-center space-x-2">
                        <span class="flex h-3 w-3 relative">
                          <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                          <span class="relative inline-flex rounded-full h-3 w-3 bg-red-500"></span>
                        </span>
                        <h3 class="text-sm font-bold text-red-700 uppercase tracking-wider">Alertas de Reposición (Stock Crítico)</h3>
                        @if($lowStockProducts->count() > 0)
                            <span class="px-2 py-0.5 text-xs font-semibold bg-red-100 text-red-800 rounded-full">
                                {{ $lowStockProducts->count() }}
                            </span>
                        @endif
                    </div>
                    <div class="flex items-center space-x-3">
                        <a href="{{ route('products.index', ['filter' => 'low_stock']) }}" class="text-xs font-semibold text-gray-600 hover:text-gray-900 hover:underline">Ver todos los críticos &rarr;</a>
                        <a href="{{ route('inventory.create') }}" class="text-xs font-semibold text-indigo-600 hover:underline">+ Registrar Entrada</a>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left font-semibold text-gray-600">SKU</th>
                                <th class="px-4 py-2 text-left font-semibold text-gray-600">Producto</th>
                                <th class="px-4 py-2 text-left font-semibold text-gray-600">Categoría</th>
                                <th class="px-4 py-2 text-center font-semibold text-gray-600">Stock Actual</th>
                                <th class="px-4 py-2 text-center font-semibold text-gray-600">Mínimo</th>
                                <th class="px-4 py-2 text-right font-semibold text-gray-600">Acción</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($lowStockProducts as $product)
                                <tr class="hover:bg-red-50/50 transition-colors">
                                    <td class="px-4 py-2 font-mono text-xs text-gray-500">{{ $product->sku }}</td>
                                    <td class="px-4 py-2 font-bold text-gray-800">{{ $product->name }}</td>
                                    <td class="px-4 py-2 text-gray-600">{{ $product->category->name ?? 'N/A' }}</td>
                                    <td class="px-4 py-2 text-center font-extrabold text-red-600">{{ $product->current_stock }}</td>
                                    <td class="px-4 py-2 text-center text-gray-500">{{ $product->min_stock }}</td>
                                    <td class="px-4 py-2 text-right">
                                        <a href="{{ route('inventory.create', ['product_id' => $product->id]) }}" class="inline-flex items-center px-2 py-1 bg-red-600 text-white text-xs font-bold rounded hover:bg-red-700 transition-colors">Reabastecer</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-6 text-center text-gray-400">
                                        ¡Excelente! Ningún producto se encuentra actualmente por debajo de su stock mínimo.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    <!-- Script de Inicialización de Gráficos -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // 1. Gráfico de Línea de Ventas
            const salesCtx = document.getElementById('salesChart').getContext('2d');
            new Chart(salesCtx, {
                type: 'line',
                data: {
                    labels: @json($chartLabels),
                    datasets: [{
                        label: 'Ventas ($)',
                        data: @json($chartData),
                        borderColor: '#4f46e5',
                        backgroundColor: 'rgba(79, 70, 229, 0.1)',
                        fill: true,
                        tension: 0.3,
                        borderWidth: 3,
                        pointRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, grid: { color: '#f3f4f6' } },
                        x: { grid: { display: false } }
                    }
                }
            });

            // 2. Gráfico de Donut de Categorías
            const catCtx = document.getElementById('categoriesChart').getContext('2d');
            new Chart(catCtx, {
                type: 'doughnut',
                data: {
                    labels: @json($catLabels),
                    datasets: [{
                        data: @json($catData),
                        backgroundColor: [
                            '#4f46e5', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6', '#ec4899', '#06b6d4'
                        ]
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { position: 'bottom', labels: { boxWidth: 12, font: { size: 11 } } } }
                }
            });
        });
    </script>
</x-app-layout>