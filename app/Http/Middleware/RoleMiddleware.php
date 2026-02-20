<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // CEK LOGIN
        if (!$request->user()) {
            abort(403, 'Silakan login terlebih dahulu');
        }

        // CEK ROLE
        if ($request->user()->role !== $role) {
            abort(403, 'Anda tidak punya akses');
        }

        return $next($request);
    }
}
