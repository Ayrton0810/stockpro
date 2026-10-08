<x-app-layout>
    @php
        $currentUser = auth()->user()->fresh();
        $adminUser = ($currentUser->role === 'admin') 
            ? $currentUser 
            : \App\Models\User::where('role', 'admin')->first() ?? $currentUser;

        $plan = strtolower(trim($adminUser->subscription_plan ?? 'emprendedor'));
        $cashiersCount = \App\Models\User::where('role', 'cashier')->count();

        $maxCashiers = match ($plan) {
            'emprendedor' => 1,
            'pro', 'negocio pro' => 3,
            'vitalicia', 'lifetime' => 999,
            default => 1,
        };

        $hasReachedLimit = $cashiersCount >= $maxCashiers;
    @endphp

    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Gestión de Usuarios') }}
            </h2>

            @if($hasReachedLimit)
                <a href="{{ route('subscription.renew') }}" class="px-3 py-2 bg-amber-500 text-white text-xs font-bold rounded-xl hover:bg-amber-600 transition shadow-sm flex items-center gap-1.5">
                    <span>⚡ Límite alcanzado ({{ $cashiersCount }}/{{ $maxCashiers }} Cajas)</span>
                    <span class="underline ml-1">Mejorar Plan</span>
                </a>
            @else
                <a href="{{ route('users.create') }}" class="px-4 py-2 bg-indigo-600 text-white text-xs font-bold rounded-xl hover:bg-indigo-700 transition shadow-sm">
                    + Nuevo Usuario
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">

            @if(session('success'))
                <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl text-sm font-semibold">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl text-sm font-semibold flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        <span>{{ session('error') }}</span>
                    </div>
                    <a href="{{ route('subscription.renew') }}" class="text-xs font-bold text-rose-700 underline hover:text-rose-900 ml-3">
                        Actualizar Plan
                    </a>
                </div>
            @endif

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left font-semibold text-gray-600">Nombre</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-600">Correo Electrónico</th>
                            <th class="px-4 py-3 text-center font-semibold text-gray-600">Rol</th>
                            <th class="px-4 py-3 text-center font-semibold text-gray-600">Fecha Registro</th>
                            <th class="px-4 py-3 text-right font-semibold text-gray-600">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($users as $user)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 font-medium text-gray-800">{{ $user->name }}</td>
                                <td class="px-4 py-3 text-gray-600">{{ $user->email }}</td>
                                <td class="px-4 py-3 text-center">
                                    @if($user->role === 'admin')
                                        <span class="px-2 py-1 text-xs font-bold bg-purple-100 text-purple-800 rounded-full">Administrador</span>
                                    @else
                                        <span class="px-2 py-1 text-xs font-bold bg-blue-100 text-blue-800 rounded-full">Cajero</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-center text-gray-500">{{ $user->created_at->format('d/m/Y') }}</td>
                                <td class="px-4 py-3 text-right space-x-2">
                                    <a href="{{ route('users.edit', $user->id) }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-900">Editar</a>
                                    @if(auth()->id() !== $user->id)
                                        <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="inline-block" onsubmit="return confirm('¿Seguro que deseas eliminar este usuario?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-xs font-bold text-red-600 hover:text-red-900">Eliminar</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{ $users->links() }}
        </div>
    </div>
</x-app-layout>