<nav x-data="{ open: false }" class="bg-white border-b border-gray-100 shadow-sm">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo con Isotipo StockPro -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ auth()->user()->isBusinessAdmin() ? route('dashboard') : route('pos.index') }}" class="flex items-center space-x-3 group">
                        <div class="p-1.5 bg-emerald-50 rounded-xl border border-emerald-100 group-hover:scale-105 transition-transform duration-200">
                            <svg class="w-8 h-8" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <defs>
                                    <linearGradient id="spGradNav" x1="0%" y1="0%" x2="100%" y2="100%">
                                        <stop offset="0%" stop-color="#10B981" />
                                        <stop offset="50%" stop-color="#059669" />
                                        <stop offset="100%" stop-color="#047857" />
                                    </linearGradient>
                                </defs>
                                <path d="M50 12 L82 28 L50 44 L18 28 Z" fill="url(#spGradNav)" opacity="0.95"/>
                                <path d="M18 36 L50 52 L82 36 L82 44 L50 60 L18 44 Z" fill="url(#spGradNav)" opacity="0.85"/>
                                <path d="M18 52 L50 68 L82 52 L82 60 L50 76 L18 60 Z" fill="url(#spGradNav)"/>
                            </svg>
                        </div>
                        <div class="flex flex-col">
                            <span class="font-black text-xl text-gray-900 tracking-tight leading-none">Stock<span class="text-emerald-600">Pro</span></span>
                            <span class="text-[9px] font-bold text-gray-400 tracking-wider uppercase leading-tight mt-0.5">Gestión & POS</span>
                        </div>
                    </a>
                </div>

                <!-- Navigation Links (Menús Organizados para Admin) -->
                @if(auth()->user()->isBusinessAdmin())
                    <div class="hidden space-x-4 sm:-my-px sm:ms-10 sm:flex sm:items-center">
                        
                        <!-- Dashboard -->
                        <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                            {{ __('Dashboard') }}
                        </x-nav-link>

                        @if(auth()->user()->isSuperadmin())
                            <x-nav-link :href="route('admin.payments.index')" :active="request()->routeIs('admin.payments.*')">
                             {{ __('Verificar Pagos') }}
                            </x-nav-link>
                        @endif

                        <!-- Menú Desplegable: Catálogo -->
                        <x-dropdown align="left" width="48">
                            <x-slot name="trigger">
                                <button class="inline-flex items-center px-3 py-2 text-sm font-semibold text-gray-600 hover:text-emerald-600 focus:outline-none transition duration-150">
                                    <span>Catálogo</span>
                                    <svg class="ms-1 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </button>
                            </x-slot>
                            <x-slot name="content">
                                <x-dropdown-link :href="route('products.index')">📦 Productos</x-dropdown-link>
                                <x-dropdown-link :href="route('categories.index')">🏷️ Categorías</x-dropdown-link>
                                <x-dropdown-link :href="route('suppliers.index')">🚚 Proveedores</x-dropdown-link>
                            </x-slot>
                        </x-dropdown>

                        <!-- Menú Desplegable: Operaciones -->
                        <x-dropdown align="left" width="48">
                            <x-slot name="trigger">
                                <button class="inline-flex items-center px-3 py-2 text-sm font-semibold text-gray-600 hover:text-emerald-600 focus:outline-none transition duration-150">
                                    <span>Operaciones</span>
                                    <svg class="ms-1 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </button>
                            </x-slot>
                            <x-slot name="content">
                                <x-dropdown-link :href="route('pos.index')">💻 Punto de Venta (POS)</x-dropdown-link>
                                <x-dropdown-link :href="route('inventory.index')">📥 Movimientos de Inventario</x-dropdown-link>
                                <x-dropdown-link :href="route('sales.index')">🧾 Historial de Ventas</x-dropdown-link>
                            </x-slot>
                        </x-dropdown>

                        <!-- Menú Desplegable: Gestión -->
                        <x-dropdown align="left" width="48">
                            <x-slot name="trigger">
                                <button class="inline-flex items-center px-3 py-2 text-sm font-semibold text-gray-600 hover:text-emerald-600 focus:outline-none transition duration-150">
                                    <span>Gestión</span>
                                    <svg class="ms-1 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </button>
                            </x-slot>
                            <x-slot name="content">
                                <x-dropdown-link :href="route('reports.index')">📊 Reportes de Ventas</x-dropdown-link>
                                <x-dropdown-link :href="route('users.index')">👥 Personal y Cajeros</x-dropdown-link>
                                <x-dropdown-link :href="route('settings.index')">⚙️ Configuración del Ticket</x-dropdown-link>
                            </x-slot>
                        </x-dropdown>

                    </div>
                @else
                    <!-- Enlace exclusivo POS para Cajeros/Clientes -->
                    <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                        <x-nav-link :href="route('pos.index')" :active="request()->routeIs('pos.*')">
                            {{ __('Punto de Venta (POS)') }}
                        </x-nav-link>
                    </div>
                @endif
            </div>

            <!-- Menú del Usuario -->
            <div class="hidden sm:flex sm:items-center sm:ms-6 gap-2">

                <!-- Tasa BCV (visible para todos; botón de sincronizar solo para admin) -->
                @php
                    $navSetting = \App\Models\Setting::first();
                    $navRate = $navSetting?->exchange_rate ?? 0;
                @endphp
                <div class="inline-flex items-center gap-1.5 px-2.5 py-1.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-700 shadow-sm">
                    <span>💵 BCV:</span>
                    <span class="text-emerald-700">Bs. {{ number_format((float) $navRate, 2, ',', '.') }}</span>
                    @if(auth()->user()->isBusinessAdmin())
                        <form method="POST" action="{{ route('settings.sync-rate') }}" class="inline">
                            @csrf
                            <button type="submit" title="Sincronizar tasa BCV" class="ml-0.5 text-slate-500 hover:text-emerald-600 transition cursor-pointer">
                                🔄
                            </button>
                        </form>
                    @endif
                </div>

                <!-- Insignia del Contador de Suscripción (solo dueños de negocio) -->
                @auth
                    @if(auth()->user()->isOwner())
                        @php
                            $user = auth()->user();
                            $daysLeft = 0;
                            $badgeColor = 'bg-emerald-50 text-emerald-700 border-emerald-200';

                            if ($user->subscription_status === 'trial' && $user->trial_ends_at) {
                                $endDate = \Carbon\Carbon::parse($user->trial_ends_at)->endOfDay();
                                $daysLeft = max(0, (int) now()->diffInDays($endDate, false));
                                $badgeColor = $daysLeft <= 3 ? 'bg-amber-50 text-amber-700 border-amber-200' : 'bg-indigo-50 text-indigo-700 border-indigo-200';
                            } elseif ($user->subscription_status === 'active' && $user->subscription_ends_at) {
                                $endDate = \Carbon\Carbon::parse($user->subscription_ends_at)->endOfDay();
                                $daysLeft = max(0, (int) now()->diffInDays($endDate, false));
                                $badgeColor = $daysLeft <= 5 ? 'bg-amber-50 text-amber-700 border-amber-200' : 'bg-emerald-50 text-emerald-700 border-emerald-200';
                            } elseif ($user->subscription_status === 'expired') {
                                $badgeColor = 'bg-rose-50 text-rose-700 border-rose-200';
                            }
                        @endphp

                        <a href="{{ route('subscription.renew') }}" class="inline-flex items-center gap-2 px-3 py-1.5 text-xs font-bold rounded-xl border {{ $badgeColor }} transition hover:opacity-80 shadow-sm">
                            <span class="w-2 h-2 rounded-full {{ $daysLeft <= 3 || $user->subscription_status === 'expired' ? 'bg-rose-500 animate-pulse' : 'bg-emerald-500' }}"></span>
                            <span>
                                @if($user->subscription_status === 'trial')
                                    Prueba: {{ $daysLeft }} {{ $daysLeft == 1 ? 'día' : 'días' }}
                                @elseif($user->subscription_status === 'active')
                                    Suscripción: {{ $daysLeft }} {{ $daysLeft == 1 ? 'día' : 'días' }}
                                @else
                                    Cuenta Expirada
                                @endif
                            </span>
                        </a>
                    @endif
                @endauth

                <!-- Directo al POS para rápido acceso -->
                <a href="{{ route('pos.index') }}" class="inline-flex items-center px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold shadow-sm transition duration-150">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/></svg>
                    Abrir POS
                </a>

                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-gray-200 text-sm leading-4 font-semibold rounded-xl text-gray-700 bg-gray-50 hover:bg-gray-100 focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()->name }}</div>
                            <span class="ml-2 px-1.5 py-0.5 text-[10px] uppercase font-bold rounded bg-emerald-100 text-emerald-800">
                                {{ ['superadmin' => 'Superadmin', 'owner' => 'Admin', 'cashier' => 'Cajero'][Auth::user()->role] ?? Auth::user()->role }}
                            </span>
                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4 text-gray-400" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            👤 Mi Perfil
                        </x-dropdown-link>

                        <!-- Suscripción (el cajero no gestiona pagos) -->
                        @unless(auth()->user()->isCashier())
                            <x-dropdown-link :href="route('subscription.renew')">
                                💳 Suscripción y Estado
                            </x-dropdown-link>
                        @endunless

                        <!-- Manual de Usuario -->
                        <x-dropdown-link :href="route('manual.pdf')" target="_blank">
                            📖 Manual de Usuario (PDF)
                        </x-dropdown-link>

                        <div class="border-t border-gray-100"></div>

                        <!-- Cierre de Sesión -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();"
                                    class="text-red-600 hover:text-red-700">
                                🚪 Cerrar Sesión
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>
        </div>
    </div>
</nav>