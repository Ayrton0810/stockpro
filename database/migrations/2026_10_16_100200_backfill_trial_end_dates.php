<?php

use Carbon\Carbon;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Los dueños registrados antes de este cambio quedaron en 'trial' sin fecha de
 * fin, es decir, con prueba gratuita infinita. Se les fija la fecha de fin a
 * partir de su fecha de registro (puede dejarlos ya vencidos, que es lo correcto).
 */
return new class extends Migration
{
    public function up(): void
    {
        $days = (int) config('plans.trial_days', 14);

        DB::table('users')
            ->where('role', 'owner')
            ->where('subscription_status', 'trial')
            ->whereNull('trial_ends_at')
            ->orderBy('id')
            ->each(function ($user) use ($days) {
                DB::table('users')->where('id', $user->id)->update([
                    'trial_ends_at' => Carbon::parse($user->created_at ?? now())->addDays($days),
                ]);
            });
    }

    public function down(): void
    {
        // Cambio de datos no reversible.
    }
};
