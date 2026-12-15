<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RolAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        // Antes, en admin.php: requireAdmin();
        if (! auth()->check() || auth()->user()->rol !== 'admin') {
            abort(403, 'Acceso denegado: se requiere rol administrador.');
        }

        return $next($request);
    }
}
