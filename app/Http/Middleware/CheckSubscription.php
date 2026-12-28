<?php

namespace App\Http\Middleware;

use App\Models\PaymentReport;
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
            view()->share('subscriptionExpired', false);
            view()->share('inGracePeriod', false);
            return $next($request);
        }

        // Persistimos el estado vencido (sin borrar el plan anterior).
        if ($account->subscription_status !== 'expired') {
            $account->forceFill(['subscription_status' => 'expired'])->save();
        }

        // Periodo de gracia: si hay un pago pendiente reportado en las últimas 48 h,
        // permitimos operar normalmente (dueño y cajeros) mientras se verifica.
        if ($this->hasActiveGracePeriod($account)) {
            view()->share('subscriptionExpired', false);
            view()->share('inGracePeriod', true);
            return $next($request);
        }

        // En modo Starter (degradado) solo opera el dueño: los cajeros ven un aviso claro.
        if ($user->isCashier()) {
            abort(403, 'El plan del negocio ha vencido y pasó a modo Starter (solo administrador). Contacta al dueño para reactivar el plan.');
        }

        // Degradación grácil: el dueño mantiene acceso con aviso para renovar.
        view()->share('subscriptionExpired', true);
        view()->share('inGracePeriod', false);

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

    private function hasActiveGracePeriod(User $account): bool
    {
        return PaymentReport::where('user_id', $account->id)
            ->where('status', 'pending')
            ->where('created_at', '>=', now()->subHours(48))
            ->exists();
    }
}
