<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Esadmin
{
    
    public function handle(Request $request, Closure $next): Response
    {
        // Si no hay sesión o el usuario no es administardor, accedo denegado
        if (! $request->user() || ! $request->user()->esAdmin()) {
            abort(403, 'No tienes permiso para acceder a esta sección.');
        }

        return $next($request);
    }
}
