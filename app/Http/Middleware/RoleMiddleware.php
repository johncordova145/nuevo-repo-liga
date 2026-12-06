<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login')
                ->with('error', 'Debes iniciar sesión para acceder al panel administrativo.');
        }

        $user = Auth::user();

        if (!empty($roles) && !in_array($user->role, $roles, true)) {
            abort(403, 'Acceso denegado: no tienes permisos para ingresar a esta sección.');
        }

        return $next($request);
    }
}
