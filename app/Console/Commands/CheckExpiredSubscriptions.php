<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class CheckExpiredSubscriptions extends Command
{
    /**
     * El nombre y firma del comando de consola.
     *
     * @var string
     */
    protected $signature = 'subscription:check-expired';

    /**
     * La descripción del comando.
     *
     * @var string
     */
    protected $description = 'Verifica y actualiza las cuentas de usuarios cuya prueba o suscripción haya vencido.';

    /**
     * Ejecuta el comando.
     */
    public function handle()
    {
        $now = now();

        // 1. Marcar como vencidos a los usuarios en periodo de prueba expirado
        $expiredTrials = User::where('subscription_status', 'trial')
            ->whereNotNull('trial_ends_at')
            ->where('trial_ends_at', '<', $now)
            ->update(['subscription_status' => 'expired']);

        // 2. Marcar como vencidos a los usuarios con suscripción activa pero con fecha vencida
        $expiredSubscriptions = User::where('subscription_status', 'active')
            ->whereNotNull('subscription_ends_at')
            ->where('subscription_ends_at', '<', $now)
            ->update(['subscription_status' => 'expired']);

        $total = $expiredTrials + $expiredSubscriptions;

        $this->info("Proceso completado. Cuentas expiradas actualizadas: {$total}");

        return Command::SUCCESS;
    }
}