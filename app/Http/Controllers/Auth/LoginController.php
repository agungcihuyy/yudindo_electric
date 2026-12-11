<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    /**
     * Show the database-free admin login form.
     */
    public function create(Request $request): View|RedirectResponse
    {
        if ($request->session()->has('yudindo.admin')) {
            return redirect()->route('admin.dashboard');
        }

        return view('auth.login');
    }

    /**
     * Verify the configured demo admin credentials and start a session.
     */
    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        $accounts = [
            [
                'role' => 'admin',
                'name' => (string) config('yudindo.admin.name'),
                'email' => (string) config('yudindo.admin.email'),
                'password' => (string) config('yudindo.admin.password'),
            ],
            [
                'role' => 'pegawai',
                'name' => (string) config('yudindo.staff.name'),
                'email' => (string) config('yudindo.staff.email'),
                'password' => (string) config('yudindo.staff.password'),
            ],
        ];

        foreach ($accounts as $account) {
            $emailMatches = strcasecmp($credentials['email'], $account['email']) === 0;
            $passwordMatches = hash_equals($account['password'], $credentials['password']);

            if ($emailMatches && $passwordMatches) {
                return $this->authenticate($request, $account['name'], $account['email'], $account['role']);
            }
        }

        throw ValidationException::withMessages([
            'email' => 'Email atau password tidak sesuai.',
        ]);
    }

    /**
     * Sign in the configured demo admin in one click for local previews.
     */
    public function storeDemo(Request $request): RedirectResponse
    {
        abort_if(app()->isProduction(), 404);

        return $this->authenticate(
            $request,
            (string) config('yudindo.admin.name'),
            (string) config('yudindo.admin.email'),
            'admin',
        );
    }

    /**
     * Start the database-free dashboard session for admin or staff.
     */
    private function authenticate(Request $request, string $name, string $email, string $role = 'admin'): RedirectResponse
    {
        $request->session()->regenerate();
        $request->session()->put('yudindo.admin', [
            'name' => $name,
            'email' => $email,
            'role' => $role,
            'logged_in_at' => now()->toIso8601String(),
        ]);

        return redirect()->intended(route('admin.dashboard'));
    }

    /**
     * End the admin session and return to the login screen.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->session()->forget('yudindo.admin');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'Anda telah keluar dari dashboard.');
    }
}
