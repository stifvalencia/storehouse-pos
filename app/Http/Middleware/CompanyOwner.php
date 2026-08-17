<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CompanyOwner
{
    /**
     * Admin: acceso total.
     * Usuario con empresa: puede listar, ver y editar SOLO su propia empresa.
     * Usuario sin empresa: solo lectura (index/show).
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        if ($user->isAdmin()) {
            return $next($request);
        }

        $route = $request->route();
        if ($route) {
            $action = $route->getActionMethod();

            if (in_array($action, ['create', 'store', 'destroy'])) {
                abort(403, 'No tienes permisos para crear o eliminar empresas.');
            }

            // Verificación de propiedad por registro
            $company = $route->parameter('company');
            if ($company && !$user->esDeEmpresa($company)) {
                abort(403, 'No tienes acceso a esta empresa.');
            }
        }

        return $next($request);
    }
}
