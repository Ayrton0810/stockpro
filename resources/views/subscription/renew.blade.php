<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Suscripción y Estado de la Cuenta') }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            @if(session('success'))
                <div class="p-4 mb-4 text-sm text-emerald-800 rounded-xl bg-emerald-50 border border-emerald-200" role="alert">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('warning'))
                <div class="p-4 mb-4 text-sm text-amber-800 rounded-xl bg-amber-50 border border-amber-200" role="alert">
                    {{ session('warning') }}
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Datos Bancarios para el Pago -->
                <div class="p-6 bg-white shadow-sm sm:rounded-2xl border border-gray-200/80">
                    <h3 class="text-lg font-bold text-gray-900 mb-4 pb-2 border-b border-gray-100 flex items-center gap-2">
                        <span>💳</span> Datos para Pago Móvil / Transferencia
                    </h3>
                    
                    <div class="space-y-4 text-sm">
                        <div class="p-4 bg-indigo-50/60 rounded-xl border border-indigo-100">
                            <p class="font-bold text-indigo-900 text-base mb-2">Pago Móvil</p>
                            <ul class="space-y-1 text-gray-700">
                                <li><strong>Banco:</strong> Banesco (0134)</li>
                                <li><strong>CI/RIF:</strong> V-12345678</li>
                                <li><strong>Teléfono:</strong> 0412-1234567</li>
                            </ul>
                        </div>

                        <div class="p-4 bg-gray-50 rounded-xl border border-gray-200/60">
                            <p class="font-semibold text-gray-800 mb-1">Tasa de Cambio Referencial</p>
                            <p class="text-gray-600">Se calcula a la tasa oficial del Banco Central de Venezuela (BCV) correspondiente al día del pago.</p>
                        </div>
                    </div>
                </div>

                <!-- Formulario de Reporte de Pago -->
                <div class="p-6 bg-white shadow-sm sm:rounded-2xl border border-gray-200/80">
                    <h3 class="text-lg font-bold text-gray-900 mb-4 pb-2 border-b border-gray-100 flex items-center gap-2">
                        <span>📝</span> Reportar Pago Realizado
                    </h3>

                    <form action="{{ route('subscription.report') }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label for="bank_origin" class="block text-sm font-semibold text-gray-700 mb-1">Banco de Origen</label>
                            <input id="bank_origin" name="bank_origin" type="text" class="w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm text-gray-900" placeholder="Ej: Mercantil, Banesco, Provincial..." required />
                        </div>

                        <div>
                            <label for="reference" class="block text-sm font-semibold text-gray-700 mb-1">Número de Referencia (Últimos 4-6 dígitos)</label>
                            <input id="reference" name="reference" type="text" class="w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm text-gray-900" placeholder="Ej: 859403" required />
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="amount" class="block text-sm font-semibold text-gray-700 mb-1">Monto Pagado ($ o Bs)</label>
                                <input id="amount" name="amount" type="number" step="0.01" class="w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm text-gray-900" placeholder="15.00" required />
                            </div>

                            <div>
                                <label for="payment_date" class="block text-sm font-semibold text-gray-700 mb-1">Fecha del Pago</label>
                                <input id="payment_date" name="payment_date" type="date" class="w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm text-gray-900" value="{{ date('Y-m-d') }}" required />
                            </div>
                        </div>

                        <div class="pt-3">
                            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-4 rounded-xl shadow-md shadow-indigo-500/20 transition duration-150 ease-in-out text-sm">
                                Enviar Reporte de Pago
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>