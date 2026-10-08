<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckSubscription
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // El Superadministrador del SaaS no tiene restricciones de suscripción
        if ($user && $user->role === 'admin') {
            return $next($request);
        }

        // Validación para Clientes / Comercio (Tenants)
        if ($user) {
            $trialExpired = $user->trial_ends_at && now()->greaterThan($user->trial_ends_at);
            $subExpired = $user->subscription_ends_at && now()->greaterThan($user->subscription_ends_at);

            if (($user->subscription_status === 'trial' && $trialExpired) ||
                ($user->subscription_status === 'expired') ||
                ($user->subscription_status === 'active' && $subExpired)) {

                // Si la suscripción expiró, actualizamos su estado en DB
                if ($user->subscription_status !== 'expired') {
                    $user->update(['subscription_status' => 'expired']);
                }

                // Permitimos acceso únicamente a las rutas de renovación y reporte de pago
                if (!$request->routeIs('subscription.renew', 'subscription.report', 'logout')) {
                    return redirect()->route('subscription.renew')->with('warning', 'Tu suscripción o periodo de prueba ha expirado. Realiza tu pago para reactivar el servicio.');
                }
            }
        }

        return $next($request);
    }
}