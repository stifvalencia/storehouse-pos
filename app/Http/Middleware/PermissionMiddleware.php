<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PermissionMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  $permission
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        if (!$request->user()) {
            return redirect()->route('login');
        }

        // Admin siempre tiene acceso
        if ($request->user()->isAdmin()) {
            return $next($request);
        }

        // Verificar permiso
        if (!$request->user()->hasPermission($permission)) {
            abort(403, 'No tienes el permiso requerido: ' . $permission);
        }

        return $next($request);
    }
}