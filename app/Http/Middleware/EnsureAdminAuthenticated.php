<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminAuthenticated
{
    /**
     * Redirect guests to the admin login screen before reaching the dashboard.
     *
     * The dashboard is intentionally database-free, so authentication relies on
     * a small flag stored in the file-backed session instead of an Eloquent user.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->session()->has('yudindo.admin')) {
            return redirect()->guest(route('login'));
        }

        return $next($request);
    }
}
