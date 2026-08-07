<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureGimnasioActivo
{
    public function handle(Request $request, Closure $next): Response
    {
        $gimnasio = $request->user()?->gimnasio;

        abort_unless(
            $gimnasio && $gimnasio->puedeOperar(),
            403,
            'Tu gimnasio no tiene una suscripción activa en este momento.'
        );

        return $next($request);
    }
}