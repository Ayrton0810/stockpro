<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Por defecto: dueño de un negocio en prueba gratuita vigente y con onboarding completado.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
            'role' => User::ROLE_OWNER,
            'subscription_status' => 'trial',
            'subscription_plan' => 'pro',
            'trial_ends_at' => now()->addDays(14),
            'onboarding_completed' => true,
        ];
    }

    public function owner(): static
    {
        return $this->state(fn () => ['role' => User::ROLE_OWNER]);
    }

    public function cashier(): static
    {
        return $this->state(fn () => ['role' => User::ROLE_CASHIER]);
    }

    public function superadmin(): static
    {
        return $this->state(fn () => [
            'role' => User::ROLE_SUPERADMIN,
            'subscription_status' => 'active',
            'subscription_plan' => 'vitalicia',
            'trial_ends_at' => null,
        ]);
    }

    /** Dueño con la prueba gratuita ya vencida. */
    public function trialExpired(): static
    {
        return $this->state(fn () => [
            'subscription_status' => 'trial',
            'trial_ends_at' => now()->subDay(),
        ]);
    }

    /** Dueño con suscripción activa en el plan indicado. */
    public function active(string $plan = 'pro', int $days = 30): static
    {
        return $this->state(fn () => [
            'subscription_status' => 'active',
            'subscription_plan' => $plan,
            'subscription_ends_at' => now()->addDays($days),
            'trial_ends_at' => null,
        ]);
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
