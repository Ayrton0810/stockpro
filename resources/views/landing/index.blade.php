<!DOCTYPE html>
<html lang="es" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StockPro | Sistema POS y Control de Inventarios SaaS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-950 text-slate-100 font-sans antialiased selection:bg-indigo-500 selection:text-white min-h-screen">

    <!-- HEADER / NAVBAR -->
    <header class="w-full bg-slate-900/90 backdrop-blur-md sticky top-0 z-50 border-b border-slate-800/80 shadow-md">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <div class="flex items-center space-x-2.5">
                <div class="w-9 h-9 bg-indigo-600 rounded-xl flex items-center justify-center text-white font-black text-xl shadow-md shadow-indigo-600/30">S</div>
                <span class="text-xl font-extrabold tracking-tight text-white">Stock<span class="text-indigo-400">Pro</span></span>
            </div>

            <nav class="hidden md:flex space-x-8 text-sm font-semibold text-slate-300">
                <a href="#caracteristicas" class="hover:text-white transition">Características</a>
                <a href="#precios" class="hover:text-white transition">Planes y Precios</a>
                <a href="#faq" class="hover:text-white transition">Preguntas Frecuentes</a>
            </nav>

            <div class="flex items-center space-x-4">
                @auth
                    <a href="{{ route('dashboard') }}" class="bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-bold px-5 py-2.5 rounded-xl transition shadow-lg shadow-indigo-600/30">
                        Ir a mi Dashboard &rarr;
                    </a>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-semibold text-slate-300 hover:text-white transition">Iniciar Sesión</a>
                    <a href="{{ route('register', ['plan' => 'pro']) }}" class="bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-bold px-5 py-2.5 rounded-xl transition shadow-lg shadow-indigo-600/30">
                        Probar Gratis
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <!-- HERO SECTION -->
    <section class="relative bg-gradient-to-b from-slate-900 via-slate-900 to-slate-950 text-white py-20 md:py-28 border-b border-slate-800/60 overflow-hidden">
        <div class="absolute top-1/3 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[500px] h-[300px] bg-indigo-600/20 blur-[120px] rounded-full pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-6 relative z-10 text-center">
            <span class="bg-indigo-500/10 text-indigo-400 text-xs font-bold px-4 py-2 rounded-full border border-indigo-500/30 uppercase tracking-widest inline-block shadow-inner">
                🚀 Sistema POS & Control de Inventarios Multi-Tenant
            </span>

            <h1 class="text-4xl sm:text-6xl font-black mt-8 leading-tight tracking-tight max-w-5xl mx-auto uppercase">
                Toma el control absoluto de tu inventario y <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 via-blue-400 to-cyan-300">agiliza tus ventas</span>
            </h1>

            <p class="text-slate-400 text-lg md:text-xl mt-6 max-w-2xl mx-auto leading-relaxed">
                La solución definitiva para comercios en crecimiento. Controla existencias en tiempo real, gestiona múltiples cajas y analiza la rentabilidad de tu negocio.
            </p>

            <div class="mt-10 flex flex-col sm:flex-row justify-center items-center gap-4">
                <a href="{{ route('register', ['plan' => 'pro']) }}" class="w-full sm:w-auto bg-indigo-600 hover:bg-indigo-500 text-white text-base font-extrabold px-8 py-4 rounded-xl transition shadow-xl shadow-indigo-600/40 transform hover:-translate-y-0.5">
                    Comenzar Prueba Gratis (14 Días)
                </a>
                <a href="#caracteristicas" class="w-full sm:w-auto bg-slate-800 hover:bg-slate-700 border border-slate-700 text-slate-300 hover:text-white text-base font-bold px-8 py-4 rounded-xl transition">
                    Explorar Funciones
                </a>
            </div>

            <!-- Insignias de Confianza -->
            <div class="mt-16 pt-10 border-t border-slate-800/80 grid grid-cols-2 md:grid-cols-4 gap-6 max-w-4xl mx-auto text-slate-400 text-xs uppercase tracking-wider font-semibold">
                <div class="flex items-center justify-center space-x-2">
                    <span class="text-indigo-400 text-lg">⚡</span>
                    <span>Caja POS Ultrarrápida</span>
                </div>
                <div class="flex items-center justify-center space-x-2">
                    <span class="text-indigo-400 text-lg">🔒</span>
                    <span>Seguridad Multi-Tenant</span>
                </div>
                <div class="flex items-center justify-center space-x-2">
                    <span class="text-indigo-400 text-lg">📊</span>
                    <span>Reportes PDF / Excel</span>
                </div>
                <div class="flex items-center justify-center space-x-2">
                    <span class="text-indigo-400 text-lg">☁️</span>
                    <span>Acceso en la Nube 24/7</span>
                </div>
            </div>
        </div>
    </section>

    <!-- SECCIÓN DE CARACTERÍSTICAS -->
    <section id="caracteristicas" class="max-w-7xl mx-auto px-6 py-20">
        <div class="text-center mb-16">
            <h2 class="text-3xl font-extrabold text-white tracking-tight">Diseñado para la velocidad operativa de tu negocio</h2>
            <p class="text-slate-400 mt-2">Módulos potentes integrados en una interfaz intuitiva.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-slate-900/80 p-8 rounded-2xl border border-slate-800 shadow-lg hover:border-indigo-500/50 transition">
                <div class="w-12 h-12 bg-indigo-500/10 rounded-xl flex items-center justify-center text-indigo-400 text-2xl font-bold mb-5 border border-indigo-500/20">⚡</div>
                <h3 class="text-xl font-bold text-white">Caja POS Ultrarrápida</h3>
                <p class="text-slate-400 text-sm mt-2 leading-relaxed">Punto de venta optimizado para lectura de código de barras, cobro rápido e impresión de tickets.</p>
            </div>

            <div class="bg-slate-900/80 p-8 rounded-2xl border border-slate-800 shadow-lg hover:border-emerald-500/50 transition">
                <div class="w-12 h-12 bg-emerald-500/10 rounded-xl flex items-center justify-center text-emerald-400 text-2xl font-bold mb-5 border border-emerald-500/20">📦</div>
                <h3 class="text-xl font-bold text-white">Inventario en Tiempo Real</h3>
                <p class="text-slate-400 text-sm mt-2 leading-relaxed">Control de entradas y salidas, alertas de stock mínimo y valoración exacta de costos vs venta.</p>
            </div>

            <div class="bg-slate-900/80 p-8 rounded-2xl border border-slate-800 shadow-lg hover:border-blue-500/50 transition">
                <div class="w-12 h-12 bg-blue-500/10 rounded-xl flex items-center justify-center text-blue-400 text-2xl font-bold mb-5 border border-blue-500/20">📊</div>
                <h3 class="text-xl font-bold text-white">Métricas & Analítica</h3>
                <p class="text-slate-400 text-sm mt-2 leading-relaxed">Dashboard con indicadores clave (KPIs), tendencias de ventas en gráficos y exportación de reportes.</p>
            </div>
        </div>
    </section>

    <!-- SECCIÓN DE PLANES Y PRECIOS -->
    <section id="precios" class="max-w-7xl mx-auto px-6 py-20 border-t border-slate-800/80">
        <div class="text-center mb-16">
            <h2 class="text-3xl font-extrabold text-white tracking-tight">Planes claros sin costos ocultos</h2>
            <p class="text-slate-400 mt-2">Inicia con 14 días de prueba totalmente gratis. Sin contratos forzosos.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Plan Emprendedor -->
            <div class="bg-slate-900/80 border border-slate-800 rounded-2xl p-8 flex flex-col justify-between hover:border-slate-700 transition shadow-lg">
                <div>
                    <h3 class="text-xl font-bold text-white">Emprendedor</h3>
                    <p class="text-slate-400 text-sm mt-1">Ideal para bodegones o comercios pequeños.</p>
                    <div class="mt-6 flex items-baseline">
                        <span class="text-4xl font-black text-white">$15</span>
                        <span class="text-slate-400 text-sm font-semibold ml-2">/ mes</span>
                    </div>
                    <ul class="mt-8 space-y-3.5 text-sm text-slate-300">
                        <li class="flex items-center gap-3"><span class="text-indigo-400 font-bold">✓</span> 1 Caja POS Activa</li>
                        <li class="flex items-center gap-3"><span class="text-indigo-400 font-bold">✓</span> Catálogo ilimitado</li>
                        <li class="flex items-center gap-3"><span class="text-indigo-400 font-bold">✓</span> Control de inventario</li>
                        <li class="flex items-center gap-3"><span class="text-indigo-400 font-bold">✓</span> Reportes diarios</li>
                    </ul>
                </div>
                <a href="{{ route('register', ['plan' => 'emprendedor']) }}" class="mt-8 w-full bg-slate-800 hover:bg-slate-700 text-white font-bold py-3.5 rounded-xl text-center transition border border-slate-700 block">
                    Crear Cuenta
                </a>
            </div>

            <!-- Plan Negocio Pro (Destacado) -->
            <div class="bg-gradient-to-b from-slate-900 to-indigo-950/40 border-2 border-indigo-500 rounded-2xl p-8 flex flex-col justify-between relative shadow-2xl shadow-indigo-500/10">
                <span class="absolute -top-3.5 left-1/2 -translate-x-1/2 bg-indigo-600 text-white text-xs font-black px-4 py-1 rounded-full uppercase tracking-wider shadow-md">
                    Más Popular
                </span>
                <div>
                    <h3 class="text-xl font-bold text-white">Negocio Pro</h3>
                    <p class="text-slate-400 text-sm mt-1">Para negocios con alto flujo de ventas.</p>
                    <div class="mt-6 flex items-baseline">
                        <span class="text-4xl font-black text-white">$30</span>
                        <span class="text-slate-400 text-sm font-semibold ml-2">/ mes</span>
                    </div>
                    <ul class="mt-8 space-y-3.5 text-sm text-slate-300">
                        <li class="flex items-center gap-3"><span class="text-indigo-400 font-bold">✓</span> Multi-Caja (Hasta 3 cajas)</li>
                        <li class="flex items-center gap-3"><span class="text-indigo-400 font-bold">✓</span> Permisos de Cajeros y Admin</li>
                        <li class="flex items-center gap-3"><span class="text-indigo-400 font-bold">✓</span> Alertas de stock crítico</li>
                        <li class="flex items-center gap-3"><span class="text-indigo-400 font-bold">✓</span> Soporte prioritario</li>
                    </ul>
                </div>
                <a href="{{ route('register', ['plan' => 'pro']) }}" class="mt-8 w-full bg-indigo-600 hover:bg-indigo-500 text-white font-bold py-3.5 rounded-xl text-center transition shadow-lg shadow-indigo-600/30 block">
                    Probar Gratis 14 Días
                </a>
            </div>

            <!-- Plan Licencia Vitalicia -->
            <div class="bg-slate-900/80 border border-slate-800 rounded-2xl p-8 flex flex-col justify-between hover:border-slate-700 transition shadow-lg">
                <div>
                    <h3 class="text-xl font-bold text-white">Licencia Vitalicia</h3>
                    <p class="text-slate-400 text-sm mt-1">Pago único. Propiedad y despliegue permanente.</p>
                    <div class="mt-6 flex items-baseline">
                        <span class="text-4xl font-black text-white">$100</span>
                        <span class="text-slate-400 text-sm font-semibold ml-2">/ pago único</span>
                    </div>
                    <ul class="mt-8 space-y-3.5 text-sm text-slate-300">
                        <li class="flex items-center gap-3"><span class="text-indigo-400 font-bold">✓</span> Sin mensualidades</li>
                        <li class="flex items-center gap-3"><span class="text-indigo-400 font-bold">✓</span> Instalación local o en servidor</li>
                        <li class="flex items-center gap-3"><span class="text-indigo-400 font-bold">✓</span> Base de datos independiente</li>
                        <li class="flex items-center gap-3"><span class="text-indigo-400 font-bold">✓</span> Actualizaciones por 1 año</li>
                    </ul>
                </div>
                <a href="{{ route('register', ['plan' => 'vitalicia']) }}" class="mt-8 w-full bg-slate-800 hover:bg-slate-700 text-white font-bold py-3.5 rounded-xl text-center transition border border-slate-700 block">
                    Solicitar Licencia
                </a>
            </div>
        </div>
    </section>

    <!-- PREGUNTAS FRECUENTES -->
    <section id="faq" class="max-w-4xl mx-auto px-6 py-20 border-t border-slate-800/80">
        <h2 class="text-3xl font-extrabold text-white text-center mb-12 tracking-tight">Preguntas Frecuentes</h2>
        <div class="space-y-4">
            <div class="bg-slate-900/80 p-6 rounded-2xl border border-slate-800 shadow-md">
                <h4 class="text-base font-bold text-white">¿Qué métodos de pago se aceptan para suscribirme?</h4>
                <p class="text-slate-400 text-sm mt-2">Aceptamos Pago Móvil, transferencias bancarias locales, Zelle y divisas en efectivo a través de nuestro módulo de verificación de pagos.</p>
            </div>
            <div class="bg-slate-900/80 p-6 rounded-2xl border border-slate-800 shadow-md">
                <h4 class="text-base font-bold text-white">¿Puedo evaluar el sistema antes de realizar el pago?</h4>
                <p class="text-slate-400 text-sm mt-2">¡Correcto! Tienes 14 días de prueba gratuita sin restricciones para que configures tu tienda y pruebes el punto de venta (POS).</p>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="border-t border-slate-800 text-center py-8 text-slate-500 text-sm bg-slate-950">
        <p>© 2026 StockPro. Todos los derechos reservados.</p>
    </footer>

</body>
</html>