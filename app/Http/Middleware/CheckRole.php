<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    /**
     * @param  string  ...$roles  // Recibe lista de roles permitidos (admin, vendedor, etc)
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        // 1. Verificamos que haya usuario logueado (por seguridad extra)
        if (!Auth::check()) {
            return redirect('/login');
        }

        $user = Auth::user();

        // 2. Si el usuario es 'admin', lo dejamos pasar SIEMPRE (Superusuario)
        if ($user->role === 'admin') {
            return $next($request);
        }

        // 3. Verificamos si su rol está en la lista permitida para esta ruta
        // Ejemplo: Si la ruta permite 'vendedor' y 'tecnico', y el usuario es 'vendedor', pasa.
        if (in_array($user->role, $roles)) {
            return $next($request);
        }

        // 4. Si no tiene permiso, lo sacamos o mostramos error 403
        abort(403, 'No tienes autorización para entrar aquí.');
    }
}