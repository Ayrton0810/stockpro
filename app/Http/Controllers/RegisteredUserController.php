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
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Muestra la vista de registro pasando el plan solicitado por URL.
     */
    public function create(Request $request): View
    {
        $plan = $request->query('plan', 'pro');

        return view('auth.register', compact('plan'));
    }

    /**
     * Procesa la solicitud de registro entrante y asigna la prueba de 14 días.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'plan'     => ['nullable', 'string', 'in:emprendedor,pro,vitalicia'],
        ]);

        $selectedPlan = $request->input('plan', 'pro');

        // Para planes de suscripción se asignan 14 días de prueba; para la vitalicia se configuran 100 años
        $endsAt = ($selectedPlan === 'vitalicia') 
            ? now()->addYears(100) 
            : now()->addDays(14);

        $user = User::create([
            'name'                 => $request->name,
            'email'                => $request->email,
            'password'             => Hash::make($request->password),
            'role'                 => 'admin',
            'subscription_status'  => 'active',
            'subscription_plan'    => $selectedPlan,
            'subscription_ends_at' => $endsAt,
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect()->route('dashboard');
    }
}
