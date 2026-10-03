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

        if ($user && $user->role === 'admin') {
            // Verificar si el periodo de prueba terminó o si la suscripción expiró
            $trialExpired = $user->trial_ends_at && now()->greaterThan($user->trial_ends_at);
            $subExpired = $user->subscription_ends_at && now()->greaterThan($user->subscription_ends_at);

            if (($user->subscription_status === 'trial' && $trialExpired) || 
                ($user->subscription_status === 'expired') || 
                ($user->subscription_status === 'active' && $subExpired)) {
                
                // Si la suscripción expiró, actualizamos su estado
                if ($user->subscription_status !== 'expired') {
                    $user->update(['subscription_status' => 'expired']);
                }

                // Permitimos acceso únicamente a la ruta de renovación/pago para que pueda cancelar
                if (!$request->routeIs('subscription.renew', 'subscription.report')) {
                    return redirect()->route('subscription.renew')->with('warning', 'Tu suscripción ha expirado. Realiza tu pago para reactivar el servicio.');
                }
            }
        }

        return $next($request);
    }
}