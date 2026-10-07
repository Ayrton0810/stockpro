<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-slate-800 leading-tight">
            {{ __('Panel de Control') }}
        </h2>
    </x-slot>

    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <div class="py-8 bg-slate-50 min-h-screen text-slate-800">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Alerta de Éxito / Onboarding -->
            @if (session('success'))
                <div class="p-4 text-sm text-emerald-800 rounded-xl bg-emerald-50 border border-emerald-200 shadow-sm flex items-center justify-between" role="alert">
                    <div class="flex items-center space-x-3">
                        <div class="p-1 bg-emerald-500 text-white rounded-lg">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <span class="font-medium">{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            <!-- Grid de Tarjetas KPI (Elegante & Claro) -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
                
                <!-- Ventas de Hoy (Con Enlace de Redirección a Detalle de Ventas) -->
                <div class="bg-white overflow-hidden shadow-sm hover:shadow-md transition-shadow rounded-xl p-5 border border-slate-200/80 relative">
                    <div class="absolute top-0 left-0 w-1.5 h-full bg-indigo-500 rounded-l-xl"></div>
                    <div class="flex justify-between items-center">
                        <div class="text-xs font-bold text-indigo-600 uppercase tracking-wider">Ventas de Hoy</div>
                        <a href="{{ route('sales.index', ['date' => now()->format('Y-m-d')]) }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-800 transition-colors">
                            Ver detalle &rarr;
                        </a>
                    </div>
                    <div class="mt-3 flex justify-between items-baseline">
                        <span class="text-2xl font-black text-slate-900">${{ number_format($todaySalesTotal, 2) }}</span>
                        <span class="text-xs text-slate-500 font-semibold bg-slate-100 px-2.5 py-1 rounded-full">{{ $todaySalesCount }} venta(s)</span>
                    </div>
                </div>

                <!-- Total Productos Activos -->
                <div class="bg-white overflow-hidden shadow-sm hover:shadow-md transition-shadow rounded-xl p-5 border border-slate-200/80 relative">
                    <div class="absolute top-0 left-0 w-1.5 h-full bg-blue-500 rounded-l-xl"></div>
                    <div class="text-xs font-bold text-blue-600 uppercase tracking-wider">Productos Activos</div>
                    <div class="mt-3 flex justify-between items-baseline">
                        <span class="text-2xl font-black text-slate-900">{{ $totalProducts }}</span>
                        <a href="{{ route('products.index') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-800 transition-colors">Catálogo &rarr;</a>
                    </div>
                </div>

                <!-- Valor de Inventario (Costo) -->
                <div class="bg-white overflow-hidden shadow-sm hover:shadow-md transition-shadow rounded-xl p-5 border border-slate-200/80 relative">
                    <div class="absolute top-0 left-0 w-1.5 h-full bg-emerald-500 rounded-l-xl"></div>
                    <div class="text-xs font-bold text-emerald-600 uppercase tracking-wider">Valor Inventario (Costo)</div>
                    <div class="mt-3">
                        <span class="text-2xl font-black text-slate-900">${{ number_format($inventoryCostValue, 2) }}</span>
                    </div>
                </div>

                <!-- Valor Estimado Venta -->
                <div class="bg-white overflow-hidden shadow-sm hover:shadow-md transition-shadow rounded-xl p-5 border border-slate-200/80 relative">
                    <div class="absolute top-0 left-0 w-1.5 h-full bg-purple-500 rounded-l-xl"></div>
                    <div class="text-xs font-bold text-purple-600 uppercase tracking-wider">Valor Estimado (Venta)</div>
                    <div class="mt-3">
                        <span class="text-2xl font-black text-slate-900">${{ number_format($inventorySaleValue, 2) }}</span>
                    </div>
                </div>

            </div>

            <!-- Sección de Gráficos -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

                <!-- Gráfico de Ventas (8 Cols) -->
                <div class="lg:col-span-8 bg-white p-6 rounded-xl shadow-sm border border-slate-200/80">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-xs font-bold text-slate-500 uppercase tracking-wider">Ventas de los Últimos 7 Días ($)</h3>
                        <span class="text-xs text-slate-400">Actualizado en tiempo real</span>
                    </div>
                    <div class="relative h-64">
                        <canvas id="salesChart"></canvas>
                    </div>
                </div>

                <!-- Gráfico de Categorías (4 Cols) -->
                <div class="lg:col-span-4 bg-white p-6 rounded-xl shadow-sm border border-slate-200/80">
                    <h3 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-4">Productos por Categoría</h3>
                    <div class="relative h-64 flex justify-center">
                        <canvas id="categoriesChart"></canvas>
                    </div>
                </div>

            </div>

            <!-- Tabla de Alertas de Stock Crítico -->
            <div class="bg-white overflow-hidden shadow-sm rounded-xl p-6 border border-slate-200/80">
                <div class="flex justify-between items-center mb-5">
                    <div class="flex items-center space-x-2.5">
                        <span class="flex h-3 w-3 relative">
                          <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-rose-400 opacity-75"></span>
                          <span class="relative inline-flex rounded-full h-3 w-3 bg-rose-500"></span>
                        </span>
                        <h3 class="text-xs font-bold text-slate-700 uppercase tracking-wider">Alertas de Reposición (Stock Crítico)</h3>
                        @if($totalLowStock > 0)
                            <span class="px-2.5 py-0.5 text-xs font-bold bg-rose-100 text-rose-700 rounded-full">
                                {{ $totalLowStock }}
                            </span>
                        @endif
                    </div>
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('products.index', ['filter' => 'low_stock']) }}" class="text-xs font-semibold text-slate-500 hover:text-slate-800 transition-colors">Ver todos &rarr;</a>
                        <a href="{{ route('inventory.create') }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-800 transition-colors">+ Registrar Entrada</a>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100 text-sm">
                        <thead>
                            <tr class="bg-slate-50/80 text-slate-500 text-xs uppercase tracking-wider">
                                <th class="px-4 py-3 text-left font-semibold">SKU</th>
                                <th class="px-4 py-3 text-left font-semibold">Producto</th>
                                <th class="px-4 py-3 text-left font-semibold">Categoría</th>
                                <th class="px-4 py-3 text-center font-semibold">Stock Actual</th>
                                <th class="px-4 py-3 text-center font-semibold">Mínimo</th>
                                <th class="px-4 py-3 text-right font-semibold">Acción</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($lowStockProducts as $product)
                                <tr class="hover:bg-slate-50/80 transition-colors">
                                    <td class="px-4 py-3 font-mono text-xs text-slate-500">{{ $product->sku }}</td>
                                    <td class="px-4 py-3 font-bold text-slate-800">{{ $product->name }}</td>
                                    <td class="px-4 py-3 text-slate-600">{{ $product->category->name ?? 'Sin Categoría' }}</td>
                                    <td class="px-4 py-3 text-center font-black text-rose-600">{{ $product->current_stock }}</td>
                                    <td class="px-4 py-3 text-center text-slate-400 font-medium">{{ $product->min_stock }}</td>
                                    <td class="px-4 py-3 text-right">
                                        <a href="{{ route('inventory.create', ['product_id' => $product->id]) }}" class="inline-flex items-center px-3 py-1 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-bold rounded-lg transition-colors">Reabastecer</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-8 text-center text-slate-400">
                                        ¡Excelente! Todos los productos cuentan con existencias por encima del mínimo.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    <!-- Script de Gráficos Adaptados al Tema Claro Empresarial -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Chart.defaults.color = '#64748b';
            Chart.defaults.font.family = 'ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif';

            // 1. Gráfico de Línea de Ventas
            const salesCtx = document.getElementById('salesChart').getContext('2d');
            new Chart(salesCtx, {
                type: 'line',
                data: {
                    labels: @json($chartLabels),
                    datasets: [{
                        label: 'Ventas ($)',
                        data: @json($chartData),
                        borderColor: '#6366f1',
                        backgroundColor: 'rgba(99, 102, 241, 0.08)',
                        fill: true,
                        tension: 0.35,
                        borderWidth: 3,
                        pointBackgroundColor: '#4f46e5',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 5
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { 
                            beginAtZero: true, 
                            grid: { color: '#f1f5f9' },
                            ticks: { color: '#94a3b8', font: { size: 11 } }
                        },
                        x: { 
                            grid: { display: false },
                            ticks: { color: '#94a3b8', font: { size: 11 } }
                        }
                    }
                }
            });

            // 2. Gráfico de Dona de Categorías
            const catCtx = document.getElementById('categoriesChart').getContext('2d');
            new Chart(catCtx, {
                type: 'doughnut',
                data: {
                    labels: @json($catLabels),
                    datasets: [{
                        data: @json($catData),
                        backgroundColor: [
                            '#6366f1', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6', '#ec4899', '#06b6d4'
                        ],
                        borderWidth: 2,
                        borderColor: '#ffffff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { 
                        legend: { 
                            position: 'bottom', 
                            labels: { 
                                boxWidth: 10, 
                                usePointStyle: true,
                                font: { size: 11 },
                                color: '#475569'
                            } 
                        } 
                    }
                }
            });
        });
    </script>
</x-app-layout>