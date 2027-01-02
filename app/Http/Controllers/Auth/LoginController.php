<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    /**
     * Show the admin login form.
     */
    public function create(Request $request): View|RedirectResponse
    {
        if ($request->session()->has('yudindo.admin')) {
            return redirect()->route('admin.dashboard');
        }

        return view('auth.login');
    }

    /**
     * Verify credentials against the users table (with config fallback before seeding).
     */
    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        if ($this->canQueryUsersTable()) {
            $user = User::query()
                ->whereRaw('LOWER(email) = ?', [strtolower($credentials['email'])])
                ->first();

            if ($user !== null) {
                if (! $user->canAccessDashboard() || ! Hash::check($credentials['password'], $user->password)) {
                    throw ValidationException::withMessages([
                        'email' => 'Email atau password tidak sesuai.',
                    ]);
                }

                $user->forceFill(['last_login_at' => now()])->save();
                Auth::login($user);

                return $this->authenticate($request, $user->name, $user->email, $user->role, $user->id);
            }

            if (User::query()->whereIn('role', [User::ROLE_ADMIN, User::ROLE_STAFF])->exists() || app()->isProduction()) {
                throw ValidationException::withMessages([
                    'email' => 'Email atau password tidak sesuai.',
                ]);
            }
        } elseif (app()->isProduction()) {
            throw ValidationException::withMessages([
                'email' => 'Email atau password tidak sesuai.',
            ]);
        }

        $accounts = [
            [
                'role' => User::ROLE_ADMIN,
                'name' => (string) config('yudindo.admin.name'),
                'email' => (string) config('yudindo.admin.email'),
                'password' => (string) config('yudindo.admin.password'),
            ],
            [
                'role' => User::ROLE_STAFF,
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
        abort_unless(app()->environment(['local', 'testing']), 404);

        if ($this->canQueryUsersTable()) {
            $admin = User::query()
                ->where('role', User::ROLE_ADMIN)
                ->where('is_active', true)
                ->first();

            if ($admin !== null) {
                $admin->forceFill(['last_login_at' => now()])->save();
                Auth::login($admin);

                return $this->authenticate($request, $admin->name, $admin->email, $admin->role, $admin->id);
            }
        }

        return $this->authenticate(
            $request,
            (string) config('yudindo.admin.name'),
            (string) config('yudindo.admin.email'),
            User::ROLE_ADMIN,
        );
    }

    /**
     * Start the dashboard session for admin or staff.
     */
    private function authenticate(
        Request $request,
        string $name,
        string $email,
        string $role = User::ROLE_ADMIN,
        ?int $userId = null,
    ): RedirectResponse {
        $request->session()->regenerate();
        $request->session()->put('yudindo.admin', [
            'id' => $userId,
            'name' => $name,
            'email' => $email,
            'role' => $role,
            'logged_in_at' => now()->toIso8601String(),
        ]);

        AuditLog::record(
            $request,
            'auth.login',
            "{$name} ({$role}) masuk ke Dashboard Yudindo Elektrik.",
            'Login',
            $email,
        );

        return redirect()->intended(route('admin.dashboard'));
    }

    /**
     * End the admin session and return to the login screen.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->forget('yudindo.admin');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'Anda telah keluar dari dashboard.');
    }

    private function canQueryUsersTable(): bool
    {
        return Schema::hasTable('users') && Schema::hasColumn('users', 'role');
    }
}
