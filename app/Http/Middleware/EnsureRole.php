<?php

namespace App\Http\Middleware;

use App\Enums\RoleSlug;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    public function handle(Request $request, Closure $next, string $rol): Response
    {
        abort_unless(
            $request->user()?->hasRole(RoleSlug::from($rol)),
            403
        );

        return $next($request);
    }
}