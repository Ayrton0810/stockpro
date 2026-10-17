<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /** Roles del sistema. */
    public const ROLE_SUPERADMIN = 'superadmin'; // Dueño de la plataforma SaaS
    public const ROLE_OWNER      = 'owner';      // Dueño / administrador de un negocio
    public const ROLE_CASHIER    = 'cashier';    // Cajero (solo POS)

    public const ROLES = [self::ROLE_SUPERADMIN, self::ROLE_OWNER, self::ROLE_CASHIER];

    /**
     * Atributos asignables en masa.
     *
     * IMPORTANTE: role, subscription_*, trial_ends_at y onboarding_completed NO
     * están aquí a propósito. Son campos sensibles que solo se asignan de forma
     * explícita en el código (forceFill) y nunca desde datos del formulario.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at'    => 'datetime',
            'trial_ends_at'        => 'datetime',
            'subscription_ends_at' => 'datetime',
            'password'             => 'hashed',
            'onboarding_completed' => 'boolean',
        ];
    }

    /* ------------------------------------------------------------------ */
    /* Roles                                                              */
    /* ------------------------------------------------------------------ */

    public function isSuperadmin(): bool
    {
        return $this->role === self::ROLE_SUPERADMIN;
    }

    public function isOwner(): bool
    {
        return $this->role === self::ROLE_OWNER;
    }

    public function isCashier(): bool
    {
        return $this->role === self::ROLE_CASHIER;
    }

    /** Puede administrar un negocio (dueño o superadmin). */
    public function isBusinessAdmin(): bool
    {
        return $this->isSuperadmin() || $this->isOwner();
    }

    public function scopeCashiers(Builder $query): Builder
    {
        return $query->where('role', self::ROLE_CASHIER);
    }

    /**
     * Ruta a la que se envía al usuario justo después de iniciar sesión o registrarse.
     */
    public function homeRoute(): string
    {
        if ($this->isCashier()) {
            return 'pos.index';
        }

        if ($this->isOwner() && ! $this->onboarding_completed) {
            return 'onboarding.index';
        }

        return 'dashboard';
    }

    /* ------------------------------------------------------------------ */
    /* Suscripción y plan                                                 */
    /* ------------------------------------------------------------------ */

    /**
     * Usuario cuya suscripción rige para este usuario.
     *
     * Un cajero hereda la suscripción del dueño del negocio.
     * TODO (Paso 1, multi-tenant): sustituir por la relación real con el negocio.
     */
    public function billingOwner(): self
    {
        if (! $this->isCashier()) {
            return $this;
        }

        return static::where('role', self::ROLE_OWNER)->orderBy('id')->first() ?? $this;
    }

    /** Clave normalizada del plan (emprendedor, pro o vitalicia). */
    public function planKey(): string
    {
        $key = strtolower(trim((string) $this->subscription_plan));
        $key = config('plans.aliases.' . $key, $key);

        return array_key_exists($key, config('plans.plans')) ? $key : 'emprendedor';
    }

    /** Máximo de cajeros permitidos por el plan. null = ilimitado. */
    public function maxCashiers(): ?int
    {
        if ($this->isSuperadmin()) {
            return null;
        }

        return config('plans.plans.' . $this->planKey() . '.max_cashiers');
    }

    /** ¿Ya se alcanzó el límite de cajeros del plan? */
    public function hasReachedCashierLimit(): bool
    {
        $max = $this->maxCashiers();

        return $max !== null && static::cashiers()->count() >= $max;
    }
}
