<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Nunca se siembran credenciales conocidas fuera de local/testing.
        if (! app()->environment('local', 'testing')) {
            $this->command?->warn('UserSeeder omitido: en este entorno crea el superadmin con "php artisan stockpro:create-superadmin".');

            return;
        }

        $user = new User([
            'name'     => 'Administrador (demo)',
            'email'    => 'admin@admin.com',
            'password' => env('SEED_ADMIN_PASSWORD', '12345678'),
        ]);

        $user->forceFill([
            'role'                 => User::ROLE_SUPERADMIN,
            'subscription_status'  => 'active',
            'subscription_plan'    => 'vitalicia',
            'onboarding_completed' => true,
            'email_verified_at'    => now(),
        ])->save();
    }
}
