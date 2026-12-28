<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            @include('layouts.navigation')

            @if(!empty($subscriptionExpired))
                <div class="bg-amber-50 border-b border-amber-200 text-amber-900">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 text-sm">
                        <div class="flex items-center gap-2">
                            <span class="font-semibold">Plan en modo Starter:</span>
                            <span>Tu suscripción o periodo de prueba venció. Tus cajeros no podrán acceder hasta que renueves.</span>
                        </div>
                        <a href="{{ route('subscription.renew') }}"
                           class="inline-flex items-center justify-center px-3 py-1.5 rounded-md bg-amber-600 text-white font-medium hover:bg-amber-700 transition whitespace-nowrap">
                            Renovar ahora
                        </a>
                    </div>
                </div>
            @elseif(!empty($inGracePeriod))
                <div class="bg-blue-50 border-b border-blue-200 text-blue-900">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2.5 text-sm flex items-center gap-2">
                        <span class="font-semibold">Pago en revisión:</span>
                        <span>Tu cuenta y cajeros están operando con un periodo de gracia de 48 horas mientras verificamos tu comprobante.</span>
                    </div>
                </div>
            @endif

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
