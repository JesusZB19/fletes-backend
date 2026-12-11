<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequireRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $usuario = $request->user();
        $nombreRol = $usuario?->rol?->nombre ?? 'despacho';

        abort_unless(in_array($nombreRol, $roles, true), Response::HTTP_FORBIDDEN, 'No tienes permisos para realizar esta acción.');

        return $next($request);
    }
}
