<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * Supports single or multiple roles via pipe syntax:
     *   middleware('role:owner')
     *   middleware('role:owner|admin')
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $roles): Response
    {
        // Not logged in → redirect to login
        if (! $request->user()) {
            return redirect()->route('login');
        }

        // Parse pipe-separated roles: "owner|admin" → ['owner', 'admin']
        $allowedRoles = explode('|', $roles);

        if (! in_array($request->user()->role, $allowedRoles, strict: true)) {
            abort(403, 'Akses ditolak: Anda tidak memiliki izin untuk halaman ini.');
        }

        return $next($request);
    }
}
