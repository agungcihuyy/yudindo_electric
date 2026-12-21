<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureCustomerAuthenticated
{
    /**
     * Require customers to sign in before accessing checkout and payment endpoints.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->session()->has('yudindo.customer') && ! Auth::check()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Silakan login terlebih dahulu sebelum melanjutkan pembayaran.',
                    'redirect' => route('customer.login'),
                ], 401);
            }

            return redirect()->guest(route('customer.login'));
        }

        return $next($request);
    }
}
