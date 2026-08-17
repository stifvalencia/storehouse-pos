<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminOrReadOnly
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        // Admin can do everything; empresa is controlled by company.createonly
        if ($user->isAdmin() || $user->role === 'empresa') {
            return $next($request);
        }

        // Non-admin users are restricted to read-only (index and show)
        $route = $request->route();
        if ($route) {
            $action = $route->getActionMethod();
            if (in_array($action, ['create', 'store', 'edit', 'update', 'destroy'])) {
                abort(403, 'No tienes permisos para realizar esta acción. Solo el Administrador puede crear, editar o eliminar.');
            }
        }

        return $next($request);
    }
}
