<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StockPro | Sistema POS y Control de Inventarios SaaS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-900 text-white font-sans antialiased selection:bg-indigo-500 selection:text-white">

    <!-- Header / Navbar -->
    <header class="max-w-7xl mx-auto px-6 py-6 flex justify-between items-center sticky top-0 bg-slate-900/80 backdrop-blur-md z-50 border-b border-slate-800/60">
        <div class="text-2xl font-bold tracking-wider text-indigo-400">
            Stock<span class="text-white">Pro</span>
        </div>
        <nav class="hidden md:flex space-x-8 text-sm font-medium text-slate-300">
            <a href="#caracteristicas" class="hover:text-white transition">Características</a>
            <a href="#precios" class="hover:text-white transition">Planes</a>
            <a href="#faq" class="hover:text-white transition">Preguntas Frecuentes</a>
        </nav>
        <div class="flex items-center space-x-4">
            <a href="{{ route('login') }}" class="text-sm font-semibold hover:text-indigo-400 transition">Iniciar Sesión</a>
            <a href="#precios" class="bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-semibold px-4 py-2 rounded-lg transition shadow-lg shadow-indigo-500/30">Probar Gratis</a>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="max-w-7xl mx-auto px-6 py-20 text-center">
        <span class="bg-indigo-500/10 text-indigo-400 text-xs font-semibold px-3 py-1.5 rounded-full border border-indigo-500/20 uppercase tracking-widest">
            SaaS POS & Inventario para Comercios
        </span>
        <h1 class="text-4xl md:text-6xl font-extrabold mt-6 leading-tight max-w-4xl mx-auto">
            Toma el control absoluto de tu inventario y <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 to-cyan-400">agiliza tus ventas</span>
        </h1>
        <p class="text-slate-400 text-lg mt-6 max-w-2xl mx-auto">
            La plataforma integral para pequeñas y medianas empresas. Controla stock en tiempo real, gestiona cajas, ventas, reportes y facturación sin complicaciones.
        </p>
        <div class="mt-8 flex flex-col sm:flex-row justify-center gap-4">
            <a href="#precios" class="bg-indigo-600 hover:bg-indigo-500 text-white text-base font-bold px-8 py-4 rounded-xl transition shadow-xl shadow-indigo-600/30">
                Comenzar Prueba Gratis de 14 Días
            </a>
            <a href="https://wa.me/?text=Hola,%20deseo%20mas%20informacion%20de%20StockPro" target="_blank" class="bg-slate-800 hover:bg-slate-700 border border-slate-700 text-white text-base font-bold px-8 py-4 rounded-xl transition flex items-center justify-center gap-2">
                <span>Hablar por WhatsApp</span>
            </a>
        </div>
    </section>

    <!-- Seccion de Características -->
    <section id="caracteristicas" class="max-w-7xl mx-auto px-6 py-16 border-t border-slate-800/80">
        <div class="text-center mb-16">
            <h2 class="text-3xl font-extrabold text-white">Diseñado para la velocidad y precisión de tu negocio</h2>
            <p class="text-slate-400 mt-3">Herramientas pensadas para simplificar la administración diaria.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-slate-800/40 p-6 rounded-2xl border border-slate-800">
                <div class="w-12 h-12 bg-indigo-600/20 rounded-xl flex items-center justify-center text-indigo-400 text-2xl font-bold mb-4">⚡</div>
                <h3 class="text-xl font-bold text-white">Caja POS Ultrarrápida</h3>
                <p class="text-slate-400 text-sm mt-2">Punto de venta optimizado para procesar compras por código de barras o búsqueda rápida en segundos.</p>
            </div>
            <div class="bg-slate-800/40 p-6 rounded-2xl border border-slate-800">
                <div class="w-12 h-12 bg-cyan-600/20 rounded-xl flex items-center justify-center text-cyan-400 text-2xl font-bold mb-4">📦</div>
                <h3 class="text-xl font-bold text-white">Inventario en Tiempo Real</h3>
                <p class="text-slate-400 text-sm mt-2">Alertas automáticas de stock mínimo, control de entradas/salidas y valoración exacta de tu mercancía.</p>
            </div>
            <div class="bg-slate-800/40 p-6 rounded-2xl border border-slate-800">
                <div class="w-12 h-12 bg-emerald-600/20 rounded-xl flex items-center justify-center text-emerald-400 text-2xl font-bold mb-4">📊</div>
                <h3 class="text-xl font-bold text-white">Reportes y Métricas</h3>
                <p class="text-slate-400 text-sm mt-2">Exportación a PDF y Excel de reportes diarios, ganancias netas y métricas de productos más vendidos.</p>
            </div>
        </div>
    </section>

    <!-- Sección de Planes y Precios -->
    <section id="precios" class="max-w-7xl mx-auto px-6 py-20 border-t border-slate-800/80">
        <div class="text-center mb-16">
            <h2 class="text-3xl font-extrabold text-white">Planes transparentes para cada etapa</h2>
            <p class="text-slate-400 mt-4">Sin contratos forzosos. Cancela o cambia de plan en cualquier momento.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Plan Emprendedor -->
            <div class="bg-slate-800/50 border border-slate-700/60 rounded-2xl p-8 flex flex-col justify-between hover:border-indigo-500/50 transition">
                <div>
                    <h3 class="text-xl font-bold text-white">Emprendedor</h3>
                    <p class="text-slate-400 text-sm mt-2">Ideal para pequeños negocios o bodegones iniciando.</p>
                    <div class="mt-6 flex items-baseline">
                        <span class="text-4xl font-extrabold text-white">$15</span>
                        <span class="text-slate-400 text-sm ml-2">/ mes</span>
                    </div>
                    <ul class="mt-8 space-y-4 text-sm text-slate-300">
                        <li class="flex items-center gap-3"><span class="text-indigo-400">✓</span> 1 Caja POS Activa</li>
                        <li class="flex items-center gap-3"><span class="text-indigo-400">✓</span> Catálogo ilimitado</li>
                        <li class="flex items-center gap-3"><span class="text-indigo-400">✓</span> Control de inventario</li>
                        <li class="flex items-center gap-3"><span class="text-indigo-400">✓</span> Reportes diarios</li>
                    </ul>
                </div>
                <a href="https://wa.me/?text=Hola,%20deseo%20adquirir%20el%20Plan%20Emprendedor" target="_blank" class="mt-8 w-full bg-slate-700 hover:bg-slate-600 text-white font-bold py-3 rounded-xl text-center transition">
                    Seleccionar Plan
                </a>
            </div>

            <!-- Plan Negocio -->
            <div class="bg-gradient-to-b from-indigo-900/40 to-slate-800/80 border-2 border-indigo-500 rounded-2xl p-8 flex flex-col justify-between relative shadow-2xl shadow-indigo-500/10">
                <span class="absolute -top-3 left-1/2 -translate-x-1/2 bg-indigo-500 text-white text-xs font-extrabold px-3 py-1 rounded-full uppercase tracking-wider">
                    Más Popular
                </span>
                <div>
                    <h3 class="text-xl font-bold text-white">Negocio Pro</h3>
                    <p class="text-slate-400 text-sm mt-2">Para comercios con alto flujo de ventas y personal.</p>
                    <div class="mt-6 flex items-baseline">
                        <span class="text-4xl font-extrabold text-white">$30</span>
                        <span class="text-slate-400 text-sm ml-2">/ mes</span>
                    </div>
                    <ul class="mt-8 space-y-4 text-sm text-slate-300">
                        <li class="flex items-center gap-3"><span class="text-indigo-400">✓</span> Multi-Caja (Hasta 3 cajas)</li>
                        <li class="flex items-center gap-3"><span class="text-indigo-400">✓</span> Roles de cajeros y admin</li>
                        <li class="flex items-center gap-3"><span class="text-indigo-400">✓</span> Alertas de stock crítico</li>
                        <li class="flex items-center gap-3"><span class="text-indigo-400">✓</span> Soporte prioritario</li>
                    </ul>
                </div>
                <a href="https://wa.me/?text=Hola,%20deseo%20adquirir%20el%20Plan%20Negocio%20Pro" target="_blank" class="mt-8 w-full bg-indigo-600 hover:bg-indigo-500 text-white font-bold py-3 rounded-xl text-center transition shadow-lg shadow-indigo-600/30">
                    Probar Gratis 14 Días
                </a>
            </div>

            <!-- Plan Vitalicia -->
            <div class="bg-slate-800/50 border border-slate-700/60 rounded-2xl p-8 flex flex-col justify-between hover:border-indigo-500/50 transition">
                <div>
                    <h3 class="text-xl font-bold text-white">Licencia Vitalicia</h3>
                    <p class="text-slate-400 text-sm mt-2">Pago único. Instalación y propiedad permanente.</p>
                    <div class="mt-6 flex items-baseline">
                        <span class="text-4xl font-extrabold text-white">$350</span>
                        <span class="text-slate-400 text-sm ml-2">/ pago único</span>
                    </div>
                    <ul class="mt-8 space-y-4 text-sm text-slate-300">
                        <li class="flex items-center gap-3"><span class="text-indigo-400">✓</span> Sin mensualidades</li>
                        <li class="flex items-center gap-3"><span class="text-indigo-400">✓</span> Instalación en servidor/local</li>
                        <li class="flex items-center gap-3"><span class="text-indigo-400">✓</span> Base de datos propia</li>
                        <li class="flex items-center gap-3"><span class="text-indigo-400">✓</span> Actualizaciones por 1 año</li>
                    </ul>
                </div>
                <a href="https://wa.me/?text=Hola,%20deseo%20informacion%20sobre%20la%20Licencia%20Vitalicia" target="_blank" class="mt-8 w-full bg-slate-700 hover:bg-slate-600 text-white font-bold py-3 rounded-xl text-center transition">
                    Consultar Licencia
                </a>
            </div>
        </div>
    </section>

    <!-- FAQ -->
    <section id="faq" class="max-w-4xl mx-auto px-6 py-20 border-t border-slate-800/80">
        <h2 class="text-3xl font-extrabold text-white text-center mb-12">Preguntas Frecuentes</h2>
        <div class="space-y-6">
            <div class="bg-slate-800/30 p-6 rounded-xl border border-slate-800">
                <h4 class="text-lg font-bold text-white">¿Qué métodos de pago aceptan?</h4>
                <p class="text-slate-400 text-sm mt-2">Aceptamos Pago Móvil, transferencias bancarias nacionales, Zelle y divisas en efectivo según la conveniencia de tu comercio.</p>
            </div>
            <div class="bg-slate-800/30 p-6 rounded-xl border border-slate-800">
                <h4 class="text-lg font-bold text-white">¿Puedo probar el sistema antes de pagar?</h4>
                <p class="text-slate-400 text-sm mt-2">¡Sí! Ofrecemos 14 días de prueba gratuita con acceso completo a todas las funciones para que evalúes la plataforma sin compromiso.</p>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="border-t border-slate-800 text-center py-8 text-slate-500 text-sm">
        <p>© 2026 StockPro. Todos los derechos reservados.</p>
    </footer>

</body>
</html>