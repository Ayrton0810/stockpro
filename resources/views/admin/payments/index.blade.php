<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Gestión y Verificación de Pagos') }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="p-4 mb-4 text-sm text-emerald-800 rounded-xl bg-emerald-50 border border-emerald-200 flex items-center gap-2">
                    <span>✅</span>
                    <div>{{ session('success') }}</div>
                </div>
            @endif

            @if(session('warning'))
                <div class="p-4 mb-4 text-sm text-amber-800 rounded-xl bg-amber-50 border border-amber-200 flex items-center gap-2">
                    <span>⚠️</span>
                    <div>{{ session('warning') }}</div>
                </div>
            @endif

            <!-- Reportes Pendientes -->
            <div class="p-6 bg-white shadow-sm sm:rounded-2xl border border-gray-200/80">
                <h3 class="text-lg font-bold text-gray-900 mb-4 pb-2 border-b border-gray-100 flex items-center gap-2">
                    <span>⏳</span> Pagos Pendientes por Verificación ({{ $pendingReports->count() }})
                </h3>

                @if($pendingReports->isEmpty())
                    <p class="text-gray-500 text-sm">No hay pagos pendientes de revisión en este momento.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-600">
                            <thead class="text-xs uppercase bg-gray-50 text-gray-700 border-b border-gray-100">
                                <tr>
                                    <th class="px-4 py-3">Usuario / Empresa</th>
                                    <th class="px-4 py-3">Banco Origen</th>
                                    <th class="px-4 py-3">Referencia</th>
                                    <th class="px-4 py-3">Monto</th>
                                    <th class="px-4 py-3">Fecha Pago</th>
                                    <th class="px-4 py-3 text-right">Acciones</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach($pendingReports as $report)
                                    <tr class="hover:bg-gray-50/60 transition-colors">
                                        <td class="px-4 py-3">
                                            <div class="font-bold text-gray-900">{{ $report->user?->name ?? 'Usuario No Encontrado' }}</div>
                                            <div class="text-xs text-gray-500">{{ $report->user?->email ?? '-' }}</div>
                                            <div class="mt-1 inline-block px-2 py-0.5 text-[10px] font-bold uppercase rounded bg-indigo-50 text-indigo-700">
                                                Plan: {{ config('plans.plans.' . $report->plan . '.name', $report->plan) }}
                                            </div>
                                        </td>
                                        <td class="px-4 py-3 font-medium text-gray-800">{{ $report->bank_origin }}</td>
                                        <td class="px-4 py-3 font-mono text-xs text-gray-800">{{ $report->reference }}</td>
                                        <td class="px-4 py-3 font-bold text-emerald-700">${{ number_format($report->amount, 2) }}</td>
                                        <td class="px-4 py-3">{{ \Carbon\Carbon::parse($report->payment_date)->format('d/m/Y') }}</td>
                                        <td class="px-4 py-3 text-right">
                                            <div class="flex items-center justify-end gap-2">
                                                <!-- Botón Aprobar -->
                                                <form action="{{ route('admin.payments.approve', $report) }}" method="POST" onsubmit="return confirm('¿Aprobar pago y extender 30 días de suscripción?')">
                                                    @csrf
                                                    <button type="submit" class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-lg shadow-sm transition">
                                                        Aprobar
                                                    </button>
                                                </form>

                                                <!-- Botón Rechazar -->
                                                <form action="{{ route('admin.payments.reject', $report) }}" method="POST" onsubmit="return confirm('¿Rechazar este reporte de pago?')">
                                                    @csrf
                                                    <button type="submit" class="px-3 py-1.5 bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold rounded-lg shadow-sm transition">
                                                        Rechazar
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            <!-- Historial Reciente de Procesados -->
            <div class="p-6 bg-white shadow-sm sm:rounded-2xl border border-gray-200/80">
                <h3 class="text-lg font-bold text-gray-900 mb-4 pb-2 border-b border-gray-100 flex items-center gap-2">
                    <span>📜</span> Últimos Pagos Procesados
                </h3>

                @if($processedReports->isEmpty())
                    <p class="text-gray-500 text-sm">No hay historial de pagos procesados.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-600">
                            <thead class="text-xs uppercase bg-gray-50 text-gray-700 border-b border-gray-100">
                                <tr>
                                    <th class="px-4 py-3">Usuario</th>
                                    <th class="px-4 py-3">Referencia</th>
                                    <th class="px-4 py-3">Monto</th>
                                    <th class="px-4 py-3">Estado</th>
                                    <th class="px-4 py-3">Fecha Procesado</th>
                                    <th class="px-4 py-3 text-right">Comprobante</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach($processedReports as $report)
                                    <tr class="hover:bg-gray-50/60 transition-colors">
                                        <td class="px-4 py-3 font-medium text-gray-800">{{ $report->user?->name ?? 'Usuario No Encontrado' }}</td>
                                        <td class="px-4 py-3 font-mono text-xs">{{ $report->reference }}</td>
                                        <td class="px-4 py-3 font-semibold text-gray-900">${{ number_format($report->amount, 2) }}</td>
                                        <td class="px-4 py-3">
                                            @if($report->status === 'approved')
                                                <span class="inline-flex items-center gap-1 bg-emerald-50 text-emerald-700 border border-emerald-200/60 text-xs px-2.5 py-1 rounded-full font-medium">
                                                    ✅ Aprobado
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1 bg-rose-50 text-rose-700 border border-rose-200/60 text-xs px-2.5 py-1 rounded-full font-medium">
                                                    ❌ Rechazado
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 text-xs text-gray-500">
                                            {{ $report->updated_at ? \Carbon\Carbon::parse($report->updated_at)->format('d/m/Y H:i') : '-' }}
                                        </td>
                                        <td class="px-4 py-3 text-right">
                                            @if($report->status === 'approved')
                                                <a href="{{ route('subscription.receipt', $report) }}" class="inline-flex items-center gap-1 text-xs font-bold text-indigo-600 hover:text-indigo-800 hover:underline transition">
                                                    📄 Recibo PDF
                                                </a>
                                            @else
                                                <span class="text-xs text-gray-400 font-normal">N/A</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>