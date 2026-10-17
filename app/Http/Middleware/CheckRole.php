<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Restringe una ruta a uno o varios roles.
 *
 * Uso: ->middleware('role:owner,superadmin')
 */
class CheckRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if ($user && in_array($user->role, $roles, true)) {
            return $next($request);
        }

        // Un cajero que entra a una zona administrativa vuelve al POS.
        if ($user && $user->isCashier()) {
            return redirect()->route('pos.index')->with('error', 'No tienes permisos para acceder a esa sección.');
        }

        abort(403, 'NO TIENES PERMISOS PARA ACCEDER A ESTA SECCIÓN.');
    }
}
