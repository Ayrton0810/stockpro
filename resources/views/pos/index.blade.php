<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Punto de Venta (POS)') }}
        </h2>
    </x-slot>

    <div class="py-6" x-data="posSystem()">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                
                <!-- Columna Izquierda: Buscador y Catálogo de Productos (7 Cols) -->
                <div class="lg:col-span-7 space-y-4">
                    <div class="bg-white p-4 rounded-lg shadow-sm border border-gray-200">
                        <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Buscar Producto / SKU</label>
                        <input 
                            type="text" 
                            x-model="search" 
                            placeholder="Escribe el nombre o escanea el SKU..." 
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                            @keydown.enter.prevent="autoAddFirstMatch()"
                        >
                    </div>

                    <!-- Lista de Productos Grid -->
                    <div class="bg-white p-4 rounded-lg shadow-sm border border-gray-200 max-h-[calc(100vh-280px)] overflow-y-auto">
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                            <template x-for="product in filteredProducts" :key="product.id">
                                <div 
                                    @click="addToCart(product)"
                                    class="border border-gray-200 rounded-lg p-3 cursor-pointer hover:border-indigo-500 hover:shadow-md transition bg-gray-50 flex flex-col justify-between"
                                >
                                    <div>
                                        <div class="text-xs text-gray-400 font-mono" x-text="product.sku"></div>
                                        <div class="font-bold text-gray-800 text-sm line-clamp-2" x-text="product.name"></div>
                                    </div>
                                    <div class="mt-3 flex justify-between items-center">
                                        <span class="text-indigo-600 font-extrabold text-sm" x-text="'$' + parseFloat(product.sale_price).toFixed(2)"></span>
                                        <span class="text-xs px-2 py-0.5 rounded" :class="product.current_stock <= product.min_stock ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700'" x-text="'Stock: ' + product.current_stock"></span>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- Columna Derecha: Carrito y Procesamiento de Pago (5 Cols) -->
                <div class="lg:col-span-5">
                    <div class="bg-white p-4 rounded-lg shadow-sm border border-gray-200 flex flex-col justify-between h-full min-h-[500px]">
                        <div>
                            <h3 class="text-lg font-bold text-gray-800 border-b pb-2 mb-3 flex justify-between items-center">
                                <span>Orden de Venta</span>
                                <button @click="clearCart()" class="text-xs text-red-600 hover:underline">Vaciar</button>
                            </h3>

                            <!-- Tabla de Ítems del Carrito -->
                            <div class="max-h-[280px] overflow-y-auto">
                                <template x-if="cart.length === 0">
                                    <div class="text-center py-10 text-gray-400 text-sm">
                                        El carrito está vacío.<br>Haz clic en un producto para agregarlo.
                                    </div>
                                </template>

                                <template x-for="(item, index) in cart" :key="item.id">
                                    <div class="flex items-center justify-between border-b py-2 text-sm">
                                        <div class="flex-1 pr-2">
                                            <div class="font-semibold text-gray-800" x-text="item.name"></div>
                                            <div class="text-xs text-gray-500" x-text="'$' + item.price.toFixed(2) + ' c/u'"></div>
                                        </div>
                                        <div class="flex items-center space-x-2">
                                            <input 
                                                type="number" 
                                                x-model.number="item.quantity" 
                                                @input="validateQuantity(item)"
                                                min="1" 
                                                :max="item.stock"
                                                class="w-16 h-8 text-center text-xs rounded border-gray-300 p-1"
                                            >
                                            <span class="w-16 text-right font-bold text-gray-700" x-text="'$' + (item.price * item.quantity).toFixed(2)"></span>
                                            <button @click="removeFromCart(index)" class="text-red-500 hover:text-red-700 font-bold px-1">&times;</button>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>

                        <!-- Resumen de Totales y Botón de Cobro -->
                        <div class="border-t pt-4 mt-4 space-y-3">
                            <div class="flex justify-between items-start text-base font-bold text-gray-900">
                                <span>Total a Pagar:</span>
                                <div class="text-right">
                                    <div class="text-2xl text-indigo-600" x-text="'$' + total.toFixed(2)"></div>
                                    <template x-if="exchangeRate > 0">
                                        <div class="text-xs font-semibold text-amber-700" x-text="'Bs. ' + formatBs(total * exchangeRate)"></div>
                                    </template>
                                </div>
                            </div>

                            <button 
                                @click="openPaymentModal()" 
                                :disabled="cart.length === 0"
                                class="w-full py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-lg shadow transition disabled:opacity-50 disabled:cursor-not-allowed uppercase tracking-wider text-sm"
                            >
                                Procesar Cobro
                            </button>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- Modal de Cobro -->
        <div x-show="showModal" class="fixed inset-0 bg-gray-900 bg-opacity-50 flex items-center justify-center z-50" x-cloak>
            <div class="bg-white rounded-lg p-6 max-w-md w-full shadow-xl">
                <h3 class="text-lg font-bold text-gray-900 mb-4 border-b pb-2">Finalizar Venta</h3>
                
                <div class="space-y-4">
                    <div>
                        <span class="text-sm text-gray-600">Total a Cobrar:</span>
                        <div class="text-3xl font-extrabold text-indigo-600" x-text="'$' + total.toFixed(2)"></div>
                        <template x-if="exchangeRate > 0">
                            <div class="text-sm font-bold text-amber-700 mt-0.5" x-text="'Ref. BCV: Bs. ' + formatBs(total * exchangeRate)"></div>
                        </template>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Método de Pago</label>
                            <select x-model="paymentMethod" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                <option value="cash">Efectivo</option>
                                <option value="card">Tarjeta / Punto</option>
                                <option value="transfer">Transferencia / Pago Móvil</option>
                                <option value="other">Otro</option>
                            </select>
                        </div>

                        <div x-show="exchangeRate > 0">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Moneda Recibida</label>
                            <select x-model="paymentCurrency" @change="onCurrencyChange()" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm font-semibold">
                                <option value="VES">Bolívares (Bs.)</option>
                                <option value="USD">Dólares ($)</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            <span x-text="paymentCurrency === 'VES' && exchangeRate > 0 ? 'Monto Entregado por Cliente (Bs.)' : 'Monto Entregado por Cliente ($)'"></span>
                        </label>
                        <input type="number" step="0.01" x-model.number="paidAmountInput" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-lg font-bold">
                        <template x-if="paymentCurrency === 'VES' && exchangeRate > 0">
                            <div class="text-xs text-gray-500 mt-1" x-text="'Equivale a: $' + paidAmountUsd.toFixed(2)"></div>
                        </template>
                    </div>

                    <div class="bg-gray-50 p-3 rounded-lg border">
                        <div class="flex justify-between text-sm font-semibold">
                            <span>Cambio / Devuelta:</span>
                            <div class="text-right">
                                <template x-if="paymentCurrency === 'VES' && exchangeRate > 0">
                                    <div>
                                        <span :class="changeAmountBs < -0.05 ? 'text-red-600' : 'text-green-600'" class="text-lg font-bold" x-text="'Bs. ' + formatBs(Math.max(0, changeAmountBs))"></span>
                                        <div class="text-xs text-gray-500" x-text="'($' + Math.max(0, changeAmountUsd).toFixed(2) + ')'"></div>
                                    </div>
                                </template>
                                <template x-if="paymentCurrency !== 'VES' || exchangeRate <= 0">
                                    <span :class="changeAmountUsd < -0.01 ? 'text-red-600' : 'text-green-600'" class="text-lg" x-text="'$' + changeAmountUsd.toFixed(2)"></span>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-6 flex space-x-3">
                    <button @click="showModal = false" class="flex-1 py-2 bg-gray-200 text-gray-800 rounded-md font-semibold hover:bg-gray-300 text-sm">Cancelar</button>
                    <button @click="submitSale()" :disabled="!isPaymentEnough || processing" class="flex-1 py-2 bg-green-600 text-white rounded-md font-semibold hover:bg-green-700 text-sm disabled:opacity-50">
                        <span x-show="!processing">Completar Venta</span>
                        <span x-show="processing">Procesando...</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Script Lógica POS con Alpine.js -->
    <script>
        function posSystem() {
            const initialRate = {{ (float) (\App\Models\Setting::first()?->exchange_rate ?? 0) }};

            return {
                products: @json($products),
                exchangeRate: initialRate,
                search: '',
                cart: [],
                showModal: false,
                paymentMethod: 'card',
                paymentCurrency: initialRate > 0 ? 'VES' : 'USD',
                paidAmountInput: 0,
                processing: false,

                formatBs(amount) {
                    return Number(amount || 0).toLocaleString('es-VE', {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    });
                },

                get filteredProducts() {
                    if (this.search.trim() === '') return this.products;
                    const q = this.search.toLowerCase();
                    return this.products.filter(p => p.name.toLowerCase().includes(q) || p.sku.toLowerCase().includes(q));
                },

                get total() {
                    return Number(this.cart.reduce((sum, item) => sum + (item.price * item.quantity), 0).toFixed(2));
                },

                get totalBs() {
                    return Number((this.total * this.exchangeRate).toFixed(2));
                },

                get paidAmountUsd() {
                    const val = Number(this.paidAmountInput || 0);
                    if (this.paymentCurrency === 'VES' && this.exchangeRate > 0) {
                        if (Math.abs(val - this.totalBs) <= 0.05) {
                            return this.total;
                        }
                        return Number((val / this.exchangeRate).toFixed(2));
                    }
                    return Number(val.toFixed(2));
                },

                get changeAmountUsd() {
                    return Number((this.paidAmountUsd - this.total).toFixed(2));
                },

                get changeAmountBs() {
                    return Number(((Number(this.paidAmountInput || 0)) - this.totalBs).toFixed(2));
                },

                get isPaymentEnough() {
                    if (this.paymentCurrency === 'VES' && this.exchangeRate > 0) {
                        return Number(this.paidAmountInput || 0) >= (this.totalBs - 0.05);
                    }
                    return Number(this.paidAmountInput || 0) >= (this.total - 0.01);
                },

                addToCart(product) {
                    const existing = this.cart.find(i => i.id === product.id);
                    if (existing) {
                        if (existing.quantity < product.current_stock) {
                            existing.quantity++;
                        } else {
                            alert('No hay más stock disponible para este producto.');
                        }
                    } else {
                        this.cart.push({
                            id: product.id,
                            name: product.name,
                            price: parseFloat(product.sale_price),
                            quantity: 1,
                            stock: product.current_stock
                        });
                    }
                },

                removeFromCart(index) {
                    this.cart.splice(index, 1);
                },

                clearCart() {
                    this.cart = [];
                },

                validateQuantity(item) {
                    if (item.quantity > item.stock) {
                        item.quantity = item.stock;
                        alert('Cantidad supera el stock disponible.');
                    }
                    if (item.quantity < 1 || isNaN(item.quantity)) {
                        item.quantity = 1;
                    }
                },

                autoAddFirstMatch() {
                    if (this.filteredProducts.length > 0) {
                        this.addToCart(this.filteredProducts[0]);
                        this.search = '';
                    }
                },

                onCurrencyChange() {
                    if (this.paymentCurrency === 'VES' && this.exchangeRate > 0) {
                        this.paidAmountInput = this.totalBs;
                    } else {
                        this.paidAmountInput = this.total;
                    }
                },

                openPaymentModal() {
                    this.onCurrencyChange();
                    this.showModal = true;
                },

                async submitSale() {
                    this.processing = true;
                    try {
                        const response = await fetch('{{ route('pos.store') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({
                                items: this.cart.map(i => ({ product_id: i.id, quantity: i.quantity })),
                                payment_method: this.paymentMethod,
                                paid_amount: Math.max(this.total, this.paidAmountUsd)
                            })
                        });

                        const data = await response.json();

                        if (data.success) {
                            window.open(`/pos/receipt/${data.sale_id}`, '_blank');
                            window.location.reload();
                        } else {
                            alert('Error: ' + data.message);
                        }
                    } catch (e) {
                        alert('Error de conexión o servidor.');
                    } finally {
                        this.processing = false;
                    }
                }
            }
        }
    </script>
</x-app-layout>