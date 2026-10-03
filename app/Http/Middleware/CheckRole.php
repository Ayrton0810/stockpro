<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles): Response
{
    if (! $request->user() || ! in_array($request->user()->role, $roles)) {
        // Si es un cajero intentando entrar a una zona administrativa, lo mandamos al POS
        if ($request->user() && in_array($request->user()->role, ['cajero', 'cashier'])) {
            return redirect()->route('pos.index')->with('error', 'No tienes permisos de administrador.');
        }

        abort(403, 'NO TIENES PERMISOS PARA ACCEDER A ESTA SECCIÓN.');
    }

    return $next($request);
}
}
