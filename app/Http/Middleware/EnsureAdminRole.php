<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminRole
{
    /**
     * Restrict sensitive dashboard endpoints to users with the admin role.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $sessionUser = (array) $request->session()->get('yudindo.admin', []);
        $role = (string) ($sessionUser['role'] ?? 'admin');

        if ($role !== 'admin') {
            abort(403, 'Akses khusus admin.');
        }

        return $next($request);
    }
}
