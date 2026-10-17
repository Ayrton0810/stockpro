<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Registra a un nuevo dueño de negocio con su periodo de prueba.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'plan' => ['nullable', 'string', 'max:50'],
        ]);

        // Un plan desconocido o manipulado en la URL no rompe el registro: se usa el plan por defecto.
        $requested = strtolower(trim((string) $request->input('plan')));
        $plan = array_key_exists($requested, config('plans.plans')) ? $requested : config('plans.default');

        $user = new User([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
        ]);

        // Campos sensibles: se asignan aquí de forma explícita, nunca desde el formulario.
        $user->forceFill([
            'role' => User::ROLE_OWNER,
            'subscription_status' => 'trial',
            'subscription_plan' => $plan,
            'trial_ends_at' => now()->addDays((int) config('plans.trial_days')),
            'onboarding_completed' => false,
        ])->save();

        event(new Registered($user));

        Auth::login($user);

        return redirect()->route($user->homeRoute());
    }
}
