<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class UserController extends Controller
{
    public function index()
    {
        $users = User::orderBy('name')->paginate(10);
        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'role'     => ['required', 'in:admin,cashier'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // --- VALIDACIÓN DE LÍMITES POR PLAN DE SUSCRIPCIÓN ---
        // Forzamos la recarga fresca del usuario desde BD para evitar valores viejos en la sesión
        $currentUser = auth()->user()->fresh();

        // Buscamos el plan del Administrador principal
        $adminUser = ($currentUser->role === 'admin') 
            ? $currentUser 
            : User::where('role', 'admin')->first() ?? $currentUser;

        $plan = strtolower(trim($adminUser->subscription_plan ?? 'emprendedor'));

        // Contamos los cajeros registrados
        $cashiersCount = User::where('role', 'cashier')->count();

        $maxCashiers = match ($plan) {
            'emprendedor' => 1,
            'pro', 'negocio pro' => 3,
            'vitalicia', 'lifetime' => 999,
            default => 1,
        };

        if ($request->role === 'cashier' && $cashiersCount >= $maxCashiers) {
            return back()->with('error', "Tu plan actual ({$plan}) permite un máximo de {$maxCashiers} caja(s)/cajero(s). Actualiza tu suscripción para agregar más usuarios.");
        }
        // ------------------------------------------------------

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'role'     => $request->role,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('users.index')->with('success', 'Usuario creado correctamente.');
    }

    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'  => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'role'  => ['required', 'in:admin,cashier'],
        ]);

        $data = [
            'name'  => $request->name,
            'email' => $request->email,
            'role'  => $request->role,
        ];

        if ($request->filled('password')) {
            $request->validate([
                'password' => ['confirmed', Rules\Password::defaults()],
            ]);
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('users.index')->with('success', 'Usuario actualizado correctamente.');
    }

    public function destroy(User $user)
    {
        if (auth()->id() === $user->id) {
            return back()->with('error', 'No puedes eliminar tu propio usuario.');
        }

        $user->delete();
        return redirect()->route('users.index')->with('success', 'Usuario eliminado correctamente.');
    }
}