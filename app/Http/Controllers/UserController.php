<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;

class UserController extends Controller
{
    /** Roles que un dueño puede asignar desde esta pantalla (el superadmin se crea por consola). */
    private const ASSIGNABLE_ROLES = [User::ROLE_OWNER, User::ROLE_CASHIER];

    public function index()
    {
        // Solo el superadmin ve a otros superadmins.
        $users = User::query()
            ->when(! auth()->user()->isSuperadmin(), fn ($q) => $q->where('role', '!=', User::ROLE_SUPERADMIN))
            ->orderBy('name')
            ->paginate(10);

        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'role'     => ['required', Rule::in(self::ASSIGNABLE_ROLES)],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        if ($data['role'] === User::ROLE_CASHIER && $this->cashierLimitReached()) {
            return back()->withInput()->with('error', $this->limitMessage());
        }

        $user = new User([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => $data['password'],
        ]);

        // El rol es un campo sensible: se asigna de forma explícita.
        $user->forceFill(['role' => $data['role']])->save();

        return redirect()->route('users.index')->with('success', 'Usuario creado correctamente.');
    }

    public function edit(User $user)
    {
        $this->authorizeManage($user);

        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $this->authorizeManage($user);

        $data = $request->validate([
            'name'  => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'role'  => ['required', Rule::in(self::ASSIGNABLE_ROLES)],
        ]);

        // Nadie puede cambiar su propio rol (evita quedarse sin administradores).
        if (auth()->id() === $user->id) {
            $data['role'] = $user->role;
        }

        // Pasar a alguien a cajero también cuenta contra el límite del plan.
        if ($data['role'] === User::ROLE_CASHIER && ! $user->isCashier() && $this->cashierLimitReached()) {
            return back()->withInput()->with('error', $this->limitMessage());
        }

        $user->fill([
            'name'  => $data['name'],
            'email' => $data['email'],
        ]);

        if ($request->filled('password')) {
            $request->validate([
                'password' => ['confirmed', Rules\Password::defaults()],
            ]);
            $user->password = $request->password;
        }

        $user->forceFill(['role' => $data['role']])->save();

        return redirect()->route('users.index')->with('success', 'Usuario actualizado correctamente.');
    }

    public function destroy(User $user)
    {
        $this->authorizeManage($user);

        if (auth()->id() === $user->id) {
            return back()->with('error', 'No puedes eliminar tu propio usuario.');
        }

        $user->delete();

        return redirect()->route('users.index')->with('success', 'Usuario eliminado correctamente.');
    }

    /** Solo un superadmin puede gestionar a otro superadmin. */
    private function authorizeManage(User $target): void
    {
        abort_if(
            $target->isSuperadmin() && ! auth()->user()->isSuperadmin(),
            403,
            'No puedes gestionar a este usuario.'
        );
    }

    private function cashierLimitReached(): bool
    {
        return auth()->user()->billingOwner()->hasReachedCashierLimit();
    }

    private function limitMessage(): string
    {
        $account = auth()->user()->billingOwner();
        $plan    = config('plans.plans.' . $account->planKey() . '.name');
        $max     = $account->maxCashiers();

        return "Tu plan actual ({$plan}) permite un máximo de {$max} caja(s)/cajero(s). Actualiza tu suscripción para agregar más usuarios.";
    }
}
