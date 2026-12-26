<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Configuración del Negocio') }}
            </h2>

            <form method="POST" action="{{ route('settings.sync-rate') }}">
                @csrf
                <button type="submit" class="px-3 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-lg shadow-sm transition">
                    🔄 Sincronizar Tasa BCV
                </button>
            </form>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 border border-green-200 text-green-800 rounded-lg text-sm font-semibold">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 p-4 bg-red-100 border border-red-200 text-red-800 rounded-lg text-sm font-semibold">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
                <form method="POST" action="{{ route('settings.update') }}" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="company_name" class="block text-xs font-bold text-gray-700 uppercase mb-1">Nombre del Negocio / Empresa *</label>
                            <input type="text" name="company_name" id="company_name" value="{{ old('company_name', $setting->company_name ?? '') }}" required class="w-full rounded-md border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                            @error('company_name') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label for="tax_id" class="block text-xs font-bold text-gray-700 uppercase mb-1">Identificación Fiscal / RIF</label>
                            <input type="text" name="tax_id" id="tax_id" value="{{ old('tax_id', $setting->tax_id ?? '') }}" class="w-full rounded-md border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                            @error('tax_id') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label for="phone" class="block text-xs font-bold text-gray-700 uppercase mb-1">Teléfono de Contacto</label>
                            <input type="text" name="phone" id="phone" value="{{ old('phone', $setting->phone ?? '') }}" class="w-full rounded-md border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                            @error('phone') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label for="email" class="block text-xs font-bold text-gray-700 uppercase mb-1">Correo Electrónico</label>
                            <input type="email" name="email" id="email" value="{{ old('email', $setting->email ?? '') }}" class="w-full rounded-md border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                            @error('email') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label for="currency_symbol" class="block text-xs font-bold text-gray-700 uppercase mb-1">Símbolo de Moneda *</label>
                            <input type="text" name="currency_symbol" id="currency_symbol" value="{{ old('currency_symbol', $setting->currency_symbol ?? '$') }}" required class="w-full rounded-md border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                            @error('currency_symbol') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label for="tax_percentage" class="block text-xs font-bold text-gray-700 uppercase mb-1">Impuesto por Defecto (%) *</label>
                            <input type="number" step="0.01" name="tax_percentage" id="tax_percentage" value="{{ old('tax_percentage', $setting->tax_percentage ?? '16.00') }}" required class="w-full rounded-md border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                            @error('tax_percentage') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label for="exchange_rate" class="block text-xs font-bold text-gray-700 uppercase mb-1">
                                Tasa de Cambio BCV (Bs. por 1 USD)
                                @if($setting?->exchange_rate_updated_at)
                                    <span class="text-gray-400 font-normal normal-case ml-2">
                                        (Última actualización: {{ $setting->exchange_rate_updated_at->format('d/m/Y H:i') }})
                                    </span>
                                @endif
                            </label>
                            <input type="number" step="0.0001" min="0" name="exchange_rate" id="exchange_rate" value="{{ old('exchange_rate', $setting->exchange_rate ?? '0') }}" class="w-full rounded-md border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                            @error('exchange_rate') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div>
                        <label for="address" class="block text-xs font-bold text-gray-700 uppercase mb-1">Dirección Física</label>
                        <textarea name="address" id="address" rows="2" class="w-full rounded-md border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('address', $setting->address ?? '') }}</textarea>
                        @error('address') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="receipt_footer" class="block text-xs font-bold text-gray-700 uppercase mb-1">Pie de Página en Comprobantes / Tickets</label>
                        <textarea name="receipt_footer" id="receipt_footer" rows="2" class="w-full rounded-md border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('receipt_footer', $setting->receipt_footer ?? '') }}</textarea>
                        @error('receipt_footer') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                    </div>

                    <div class="flex justify-end pt-4 border-t">
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white text-xs font-bold rounded hover:bg-indigo-700">
                            Guardar Cambios
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>