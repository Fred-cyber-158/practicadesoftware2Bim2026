<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ControlRol
{
    public function handle(Request $request, Closure $next, $rolRequerido)
    {
        // Si el usuario no ha iniciado sesión, al login
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Si el usuario no tiene el rol necesario, bloquear con error 403
        if (Auth::user()->rol !== $rolRequerido) {
            abort(403, 'Acceso denegado: No tienes los permisos de ' . $rolRequerido);
        }

        return $next($request);
    }
}