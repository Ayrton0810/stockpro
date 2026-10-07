<x-app-layout>
    <div class="min-h-screen bg-slate-900 py-12 px-4 sm:px-6 lg:px-8 flex items-center justify-center" x-data="{ step: 1 }">
        <div class="max-w-2xl w-full bg-slate-800 rounded-2xl shadow-2xl border border-slate-700/80 p-8">
            
            <!-- Indicador de Pasos -->
            <div class="mb-8">
                <div class="flex items-center justify-between relative">
                    <div class="w-full bg-slate-700 h-1 absolute top-1/2 -z-0"></div>
                    
                    <!-- Paso 1 -->
                    <div class="relative z-10 flex flex-col items-center">
                        <div :class="step >= 1 ? 'bg-indigo-600 text-white border-indigo-400' : 'bg-slate-700 text-slate-400 border-slate-600'" 
                             class="w-10 h-10 rounded-full border-2 flex items-center justify-center font-bold text-sm transition-all duration-300">
                            1
                        </div>
                        <span class="text-xs text-slate-400 mt-2 font-medium">Negocio</span>
                    </div>

                    <!-- Paso 2 -->
                    <div class="relative z-10 flex flex-col items-center">
                        <div :class="step >= 2 ? 'bg-indigo-600 text-white border-indigo-400' : 'bg-slate-700 text-slate-400 border-slate-600'" 
                             class="w-10 h-10 rounded-full border-2 flex items-center justify-center font-bold text-sm transition-all duration-300">
                            2
                        </div>
                        <span class="text-xs text-slate-400 mt-2 font-medium">Primer Producto</span>
                    </div>

                    <!-- Paso 3 -->
                    <div class="relative z-10 flex flex-col items-center">
                        <div :class="step >= 3 ? 'bg-indigo-600 text-white border-indigo-400' : 'bg-slate-700 text-slate-400 border-slate-600'" 
                             class="w-10 h-10 rounded-full border-2 flex items-center justify-center font-bold text-sm transition-all duration-300">
                            3
                        </div>
                        <span class="text-xs text-slate-400 mt-2 font-medium">¡Listo!</span>
                    </div>
                </div>
            </div>

            <!-- Formulario Unificado -->
            <form action="{{ route('onboarding.store') }}" method="POST">
                @csrf

                <!-- PASO 1: Datos del Negocio -->
                <div x-show="step === 1" x-transition class="space-y-6">
                    <div class="text-center">
                        <h2 class="text-2xl font-black text-white">Configura tu Comercio</h2>
                        <p class="text-slate-400 text-sm mt-1">Danos unos datos básicos para personalizar tu experiencia.</p>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-300 mb-2">Nombre de tu Negocio / Tienda</label>
                        <input type="text" name="business_name" value="{{ old('business_name') }}" placeholder="Ej. Bodegón El Paraíso" 
                               class="w-full bg-slate-900 border-slate-700 rounded-xl text-white focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-300 mb-2">Moneda Principal</label>
                        <select name="currency" class="w-full bg-slate-900 border-slate-700 rounded-xl text-white focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                            <option value="USD">Dólares (USD $)</option>
                            <option value="VES">Bolívares (VES Bs)</option>
                        </select>
                    </div>

                    <button type="button" @click="step = 2" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-bold py-3 rounded-xl transition shadow-lg shadow-indigo-600/30 text-sm">
                        Siguiente: Agregar Producto ➔
                    </button>
                </div>

                <!-- PASO 2: Primer Producto -->
                <div x-show="step === 2" x-transition class="space-y-6" style="display: none;">
                    <div class="text-center">
                        <h2 class="text-2xl font-black text-white">Registra tu Primer Producto</h2>
                        <p class="text-slate-400 text-sm mt-1">Añade tu primer artículo para activar las ventas en el POS.</p>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-300 mb-2">Nombre del Producto</label>
                        <input type="text" name="product_name" placeholder="Ej. Refresco 2 Litros" required
                               class="w-full bg-slate-900 border-slate-700 rounded-xl text-white focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-slate-300 mb-2">Precio de Venta ($)</label>
                            <input type="number" step="0.01" name="product_price" placeholder="2.50" required
                                   class="w-full bg-slate-900 border-slate-700 rounded-xl text-white focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-300 mb-2">Stock Inicial</label>
                            <input type="number" name="product_stock" placeholder="24" required
                                   class="w-full bg-slate-900 border-slate-700 rounded-xl text-white focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <button type="button" @click="step = 1" class="w-1/3 bg-slate-700 hover:bg-slate-600 text-slate-200 font-bold py-3 rounded-xl transition text-sm">
                            ⬅ Atrás
                        </button>
                        <button type="button" @click="step = 3" class="w-2/3 bg-indigo-600 hover:bg-indigo-500 text-white font-bold py-3 rounded-xl transition shadow-lg shadow-indigo-600/30 text-sm">
                            Siguiente: Finalizar ➔
                        </button>
                    </div>
                </div>

                <!-- PASO 3: Confirmación -->
                <div x-show="step === 3" x-transition class="space-y-6 text-center" style="display: none;">
                    <div class="w-16 h-16 bg-emerald-500/20 text-emerald-400 border border-emerald-500/40 rounded-full flex items-center justify-center mx-auto text-3xl">
                        🚀
                    </div>

                    <div>
                        <h2 class="text-2xl font-black text-white">¡Todo Listo para Empezar!</h2>
                        <p class="text-slate-400 text-sm mt-2">Tu cuenta de StockPro está configurada. Ya puedes gestionar inventarios y procesar ventas desde el POS.</p>
                    </div>

                    <div class="flex items-center gap-3 pt-4">
                        <button type="button" @click="step = 2" class="w-1/3 bg-slate-700 hover:bg-slate-600 text-slate-200 font-bold py-3 rounded-xl transition text-sm">
                            ⬅ Revisar
                        </button>
                        <button type="submit" class="w-2/3 bg-emerald-600 hover:bg-emerald-500 text-white font-bold py-3 rounded-xl transition shadow-lg shadow-emerald-600/30 text-sm">
                            Completar y Ir al Dashboard 🎉
                        </button>
                    </div>
                </div>

            </form>
        </div>
    </div>
</x-app-layout>