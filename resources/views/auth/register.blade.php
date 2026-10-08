<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registro - StockPro</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-4xl bg-slate-900 border border-slate-800 rounded-3xl shadow-2xl overflow-hidden grid grid-cols-1 md:grid-cols-2">
        
        <!-- Panel Izquierdo: Resumen del Plan Dinámico -->
        <div class="p-8 bg-gradient-to-br from-indigo-900/50 via-slate-900 to-slate-950 flex flex-col justify-between border-b md:border-b-0 md:border-r border-slate-800">
            <div>
                <!-- LOGO DE LA MARCA -->
                <div class="flex items-center gap-3 mb-8">
                    <div class="w-10 h-10 bg-indigo-600 rounded-2xl flex items-center justify-center font-black text-white text-xl shadow-lg shadow-indigo-500/30">
                        S
                    </div>
                    <span class="text-xl font-black tracking-tight text-white">StockPro</span>
                </div>

                @php
                    $selectedPlan = strtolower(trim(request('plan', $plan ?? 'pro')));

                    $planDetails = match($selectedPlan) {
                        'emprendedor' => [
                            'name'  => 'Plan Emprendedor ($15/mes)',
                            'desc'  => '1 Caja POS Activa, catálogo ilimitado y reportes diarios.',
                            'badge' => '✨ 14 Días de Prueba Gratis',
                            'sub'   => 'Configura tu cuenta en menos de un minuto y accede a todas las funciones sin costo por 14 días.'
                        ],
                        'vitalicia' => [
                            'name'  => 'Licencia Vitalicia ($100)',
                            'desc'  => 'Pago único, sin mensualidades y acceso permanente.',
                            'badge' => '🚀 Acceso Vitalicio Permanente',
                            'sub'   => 'Crea tu cuenta administradora para activar tu software de por vida.'
                        ],
                        default => [
                            'name'  => 'Plan Negocio Pro ($30/mes)',
                            'desc'  => 'Multi-Caja (Hasta 3 cajas), permisos de cajeros y soporte prioritario.',
                            'badge' => '✨ 14 Días de Prueba Gratis',
                            'sub'   => 'Configura tu cuenta en menos de un minuto y accede a todas las funciones sin costo por 14 días.'
                        ],
                    };
                @endphp

                <!-- Badge Dinámico según el Plan -->
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-indigo-500/10 border border-indigo-500/30 text-indigo-400 text-xs font-extrabold uppercase tracking-wider mb-4">
                    {{ $planDetails['badge'] }}
                </div>

                <!-- Título y Subtítulo Dinámicos -->
                <h2 class="text-2xl font-black text-white mb-2">Comienza a potenciar tu negocio</h2>
                <p class="text-slate-400 text-xs leading-relaxed mb-6">{{ $planDetails['sub'] }}</p>

                <!-- Resumen de la Tarjeta del Plan -->
                <div class="p-4 bg-slate-800/60 rounded-2xl border border-slate-700/60 text-xs space-y-2">
                    <span class="text-slate-400 block font-semibold">Plan seleccionado:</span>
                    <p class="text-base font-extrabold text-indigo-400">{{ $planDetails['name'] }}</p>
                    <p class="text-slate-400 text-[11px] leading-snug">{{ $planDetails['desc'] }}</p>
                    
                    <ul class="text-slate-300 space-y-1 pt-2 border-t border-slate-700/50">
                        <li class="flex items-center gap-2">✔️ Sin tarjeta de crédito requerida</li>
                        <li class="flex items-center gap-2">✔️ Acceso inmediato al POS y Control de Stock</li>
                    </ul>
                </div>
            </div>

            <p class="text-[11px] text-slate-500 mt-8">¿Ya tienes una cuenta? <a href="{{ route('login') }}" class="text-indigo-400 font-bold hover:underline">Iniciar Sesión</a></p>
        </div>

        <!-- Panel Derecho: Formulario de Registro -->
        <div class="p-8 flex flex-col justify-center">
            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="plan" value="{{ strtolower(trim(request('plan', $plan ?? 'pro'))) }}">

                <div>
                    <label for="name" class="block text-xs font-bold uppercase text-slate-400 mb-1">Nombre Completo</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                           class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white placeholder-slate-600 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition"
                           placeholder="Ej. Alexander Abreu">
                    @error('name') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="email" class="block text-xs font-bold uppercase text-slate-400 mb-1">Correo Electrónico</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required
                           class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white placeholder-slate-600 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition"
                           placeholder="tu@negocio.com">
                    @error('email') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold uppercase text-slate-400 mb-1">Contraseña</label>
                    <input id="password" type="password" name="password" required
                           class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white placeholder-slate-600 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition"
                           placeholder="••••••••">
                    @error('password') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-bold uppercase text-slate-400 mb-1">Confirmar Contraseña</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required
                           class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-sm text-white placeholder-slate-600 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition"
                           placeholder="••••••••">
                </div>

                <button type="submit" class="w-full py-3.5 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 text-white font-black text-xs uppercase tracking-wider rounded-xl transition shadow-lg shadow-indigo-500/25 mt-4">
                    Crear Cuenta y Comenzar
                </button>
            </form>
        </div>

    </div>

</body>
</html>