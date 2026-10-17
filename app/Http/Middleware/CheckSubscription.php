<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckSubscription
{
    public function handle(Request $request, Closure $next): Response
    {
        /** @var User|null $user */
        $user = $request->user();

        if (! $user) {
            return $next($request);
        }

        // El superadmin de la plataforma no tiene restricciones de suscripción.
        if ($user->isSuperadmin()) {
            return $next($request);
        }

        // Los cajeros dependen de la suscripción del dueño del negocio.
        $account = $user->billingOwner();

        if (! $this->isExpired($account)) {
            return $next($request);
        }

        // Persistimos el estado vencido.
        if ($account->subscription_status !== 'expired') {
            $account->forceFill(['subscription_status' => 'expired'])->save();
        }

        // El cajero no puede pagar: se le informa que contacte al dueño.
        if ($user->isCashier()) {
            abort(403, 'La suscripción del negocio ha vencido. Contacta al administrador para reactivarla.');
        }

        // El dueño solo puede entrar a renovación y reporte de pago.
        if (! $request->routeIs('subscription.renew', 'subscription.report', 'logout')) {
            return redirect()->route('subscription.renew')
                ->with('warning', 'Tu suscripción o periodo de prueba ha expirado. Realiza tu pago para reactivar el servicio.');
        }

        return $next($request);
    }

    private function isExpired(User $account): bool
    {
        $trialExpired = $account->trial_ends_at && now()->greaterThan($account->trial_ends_at);
        $subExpired   = $account->subscription_ends_at && now()->greaterThan($account->subscription_ends_at);

        return ($account->subscription_status === 'trial' && $trialExpired)
            || $account->subscription_status === 'expired'
            || ($account->subscription_status === 'active' && $subExpired);
    }
}
