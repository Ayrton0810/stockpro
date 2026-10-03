<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>StockPro - Iniciar Sesión</title>

    <!-- Scripts y Estilos -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-gray-900 bg-slate-900">
    <div class="min-h-screen w-full flex flex-col justify-center items-center p-4 bg-gradient-to-br from-slate-950 via-indigo-950 to-slate-900">
        
        <!-- Tarjeta del Formulario Centrada -->
        <div class="w-full sm:max-w-md px-8 py-10 bg-white shadow-2xl rounded-2xl border border-gray-100">
            
            <!-- Branding Header con Isotipo 3 Capas -->
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center p-3 rounded-2xl bg-emerald-50 border border-emerald-100 shadow-sm mb-3">
                    <svg class="w-12 h-12" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="spGradLogin" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" stop-color="#10B981" />
                                <stop offset="50%" stop-color="#059669" />
                                <stop offset="100%" stop-color="#047857" />
                            </linearGradient>
                        </defs>
                        <!-- Capa Superior -->
                        <path d="M50 12 L82 28 L50 44 L18 28 Z" fill="url(#spGradLogin)" opacity="0.95"/>
                        <!-- Capa Intermedia -->
                        <path d="M18 36 L50 52 L82 36 L82 44 L50 60 L18 44 Z" fill="url(#spGradLogin)" opacity="0.85"/>
                        <!-- Capa Inferior -->
                        <path d="M18 52 L50 68 L82 52 L82 60 L50 76 L18 60 Z" fill="url(#spGradLogin)"/>
                    </svg>
                </div>
                
                <h1 class="text-3xl font-black tracking-tight text-gray-900">
                    Stock<span class="text-emerald-600">Pro</span>
                </h1>
                <p class="text-[10px] font-bold uppercase tracking-wider text-emerald-700 mt-1">
                    Gestión de Inventario & Punto de Venta
                </p>
            </div>

            <!-- Session Status -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <!-- Correo Electrónico -->
                <div>
                    <label for="email" class="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-1">Correo Electrónico</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/>
                            </svg>
                        </div>
                        <input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" 
                            class="pl-10 w-full rounded-xl border-gray-200 focus:border-emerald-500 focus:ring focus:ring-emerald-200 focus:ring-opacity-50 text-sm py-2.5 transition duration-150"
                            placeholder="admin@admin.com">
                    </div>
                    <x-input-error :messages="$errors->get('email')" class="mt-1" />
                </div>

                <!-- Contraseña -->
                <div>
                    <label for="password" class="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-1">Contraseña</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </div>
                        <input id="password" type="password" name="password" required autocomplete="current-password"
                            class="pl-10 w-full rounded-xl border-gray-200 focus:border-emerald-500 focus:ring focus:ring-emerald-200 focus:ring-opacity-50 text-sm py-2.5 transition duration-150"
                            placeholder="••••••••">
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-1" />
                </div>

                <!-- Recordarme y Olvidó Contraseña -->
                <div class="flex items-center justify-between pt-1">
                    <label for="remember_me" class="inline-flex items-center cursor-pointer">
                        <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-emerald-600 shadow-sm focus:ring-emerald-500" name="remember">
                        <span class="ms-2 text-xs font-medium text-gray-600">Recordarme</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a class="text-xs font-semibold text-emerald-600 hover:text-emerald-800 transition" href="{{ route('password.request') }}">
                            ¿Olvidaste tu clave?
                        </a>
                    @endif
                </div>

                <!-- Botón de Ingreso -->
                <div class="pt-2">
                    <button type="submit" class="w-full flex justify-center items-center py-3 px-4 bg-emerald-600 hover:bg-emerald-700 focus:ring-emerald-500 focus:ring-offset-2 text-white font-bold text-sm rounded-xl shadow-lg shadow-emerald-600/30 transition duration-150 ease-in-out">
                        Ingresar al Sistema
                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </button>
                </div>
            </form>

            <div class="mt-8 pt-6 border-t border-gray-100 text-center">
                <p class="text-xs text-gray-400">StockPro POS v1.0 &copy; {{ date('Y') }}</p>
            </div>
        </div>
    </div>
</body>
</html>