<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class CreateSuperadmin extends Command
{
    protected $signature = 'stockpro:create-superadmin
                            {--name= : Nombre del superadmin}
                            {--email= : Correo del superadmin}';

    protected $description = 'Crea un usuario superadmin (dueño de la plataforma) con una contraseña que tú eliges.';

    public function handle(): int
    {
        $name  = $this->option('name') ?: $this->ask('Nombre');
        $email = strtolower((string) ($this->option('email') ?: $this->ask('Correo electrónico')));

        $password = $this->secret('Contraseña (mínimo 12 caracteres)');
        $confirm  = $this->secret('Repite la contraseña');

        $validator = Validator::make(
            ['name' => $name, 'email' => $email, 'password' => $password, 'password_confirmation' => $confirm],
            [
                'name'     => ['required', 'string', 'max:255'],
                'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
                'password' => ['required', 'confirmed', Password::min(12)->letters()->mixedCase()->numbers()],
            ]
        );

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $user = new User(['name' => $name, 'email' => $email, 'password' => $password]);
        $user->forceFill([
            'role'                 => User::ROLE_SUPERADMIN,
            'subscription_status'  => 'active',
            'subscription_plan'    => 'vitalicia',
            'onboarding_completed' => true,
            'email_verified_at'    => now(),
        ])->save();

        $this->info("Superadmin creado: {$email}");

        return self::SUCCESS;
    }
}
