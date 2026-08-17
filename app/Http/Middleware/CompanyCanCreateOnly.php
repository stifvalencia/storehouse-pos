<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CompanyCanCreateOnly
{
    /**
     * Restringe al rol 'empresa' únicamente a crear productos (create / store).
     * Admin puede todo. Usuario puede solo ver (manejado por AdminOrReadOnly).
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // Si no hay usuario, redirigir al login
        if (!$user) {
            return redirect()->route('login');
        }

        // Admin pasa sin restricciones
        if ($user->role === 'admin') {
            return $next($request);
        }

        // Empresa solo puede usar create, store y ver/etiquetas en products
        if ($user->role === 'empresa') {
            $action = $request->route()?->getActionMethod();
            $allowed = ['index', 'show', 'create', 'store', 'labels'];

            if (!in_array($action, $allowed)) {
                abort(403, 'Las empresas solo pueden crear productos. No tienes permiso para editar o eliminar.');
            }

            return $next($request);
        }

        // Usuario (cualquier otro rol) solo puede ver: lo maneja AdminOrReadOnly
        return $next($request);
    }
}
