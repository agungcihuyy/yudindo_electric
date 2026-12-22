<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\SocialAuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Throwable;

class SocialAuthController extends Controller
{
    public function __construct(public SocialAuthService $socialAuth) {}

    /**
     * Redirect the user to the selected OAuth provider (Google or GitHub).
     */
    public function redirect(Request $request, string $provider): RedirectResponse
    {
        if (! $this->socialAuth->isSupported($provider)) {
            abort(404);
        }

        if (! $this->socialAuth->isConfigured($provider)) {
            $envPrefix = strtoupper($provider);

            return redirect()
                ->route('customer.login')
                ->withErrors([
                    'email' => sprintf(
                        'Login dengan %s belum dikonfigurasi. Isi %s_CLIENT_ID dan %s_CLIENT_SECRET di file .env.',
                        ucfirst($provider),
                        $envPrefix,
                        $envPrefix,
                    ),
                ]);
        }

        $state = Str::random(40);
        $request->session()->put('yudindo.oauth_state', $state);
        $request->session()->put('yudindo.oauth_provider', $provider);

        return redirect()->away($this->socialAuth->authorizationUrl($provider, $state));
    }

    /**
     * Handle the OAuth 2.0 callback, sign in or register the customer, and return to the last page.
     */
    public function callback(Request $request, string $provider): RedirectResponse
    {
        if (! $this->socialAuth->isSupported($provider)) {
            abort(404);
        }

        $expectedState = (string) $request->session()->pull('yudindo.oauth_state', '');
        $expectedProvider = (string) $request->session()->pull('yudindo.oauth_provider', '');
        $receivedState = (string) $request->query('state', '');
        $code = (string) $request->query('code', '');

        if (
            $expectedState === ''
            || $receivedState === ''
            || ! hash_equals($expectedState, $receivedState)
            || $expectedProvider !== $provider
            || $code === ''
        ) {
            return redirect()
                ->route('customer.login')
                ->withErrors(['email' => 'Sesi autentikasi '.ucfirst($provider).' tidak valid atau dibatalkan. Silakan coba lagi.']);
        }

        try {
            $socialUser = $this->socialAuth->exchangeCodeForUser($provider, $code);
        } catch (Throwable $exception) {
            report($exception);

            return redirect()
                ->route('customer.login')
                ->withErrors(['email' => 'Gagal masuk dengan '.ucfirst($provider).'. Pastikan kredensial OAuth valid dan coba lagi.']);
        }

        $customerData = [
            'id' => null,
            'name' => $socialUser['name'],
            'email' => $socialUser['email'],
            'phone' => null,
            'role' => User::ROLE_CUSTOMER,
        ];

        if (Schema::hasTable('users') && Schema::hasColumn('users', 'role')) {
            $hasOauthColumns = Schema::hasColumn('users', 'oauth_provider');

            $user = User::query()
                ->whereRaw('LOWER(email) = ?', [strtolower($socialUser['email'])])
                ->first();

            if ($user === null) {
                $attributes = [
                    'name' => $socialUser['name'],
                    'email' => $socialUser['email'],
                    'role' => User::ROLE_CUSTOMER,
                    'avatar_path' => $socialUser['avatar'],
                    'is_active' => true,
                    'email_verified_at' => now(),
                    'password' => Hash::make(Str::random(32)),
                    'last_login_at' => now(),
                ];

                if ($hasOauthColumns) {
                    $attributes['oauth_provider'] = $socialUser['provider'];
                    $attributes['oauth_provider_id'] = $socialUser['provider_id'];
                }

                $user = User::query()->create($attributes);
            } else {
                if (! $user->is_active) {
                    return redirect()
                        ->route('customer.login')
                        ->withErrors(['email' => 'Akun Anda sedang dinonaktifkan. Silakan hubungi admin Yudindo Elektrik.']);
                }

                $updates = [
                    'last_login_at' => now(),
                ];

                if ($socialUser['avatar'] && empty($user->avatar_path)) {
                    $updates['avatar_path'] = $socialUser['avatar'];
                }

                if ($hasOauthColumns && empty($user->oauth_provider)) {
                    $updates['oauth_provider'] = $socialUser['provider'];
                    $updates['oauth_provider_id'] = $socialUser['provider_id'];
                }

                $user->forceFill($updates)->save();
            }

            Auth::login($user);

            $customerData = [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'role' => $user->role,
                'avatar' => $user->avatar_path ?: ($socialUser['avatar'] ?? null),
                'banner' => $user->banner_path ?? null,
            ];
        }

        $returnUrl = $request->session()->pull('yudindo.auth_return_url');
        $intendedUrl = $request->session()->pull('url.intended');

        $request->session()->regenerate();
        $request->session()->put('yudindo.customer', [
            'id' => $customerData['id'],
            'name' => $customerData['name'],
            'email' => $customerData['email'],
            'phone' => $customerData['phone'],
            'role' => $customerData['role'],
            'avatar' => $customerData['avatar'] ?? ($socialUser['avatar'] ?? null),
            'banner' => $customerData['banner'] ?? null,
            'provider' => $socialUser['provider'],
            'logged_in_at' => now()->toIso8601String(),
        ]);

        if (is_string($returnUrl) && $this->isSafeReturnUrl($request, $returnUrl)) {
            return redirect()->to($returnUrl);
        }

        if (is_string($intendedUrl) && $this->isSafeReturnUrl($request, $intendedUrl)) {
            return redirect()->to($intendedUrl);
        }

        return redirect()->route('shop.index');
    }

    private function isSafeReturnUrl(Request $request, string $url): bool
    {
        if ($url === '') {
            return false;
        }

        if (str_starts_with($url, '/') && ! str_starts_with($url, '//')) {
            $path = parse_url($url, PHP_URL_PATH) ?: '/';
        } else {
            $parsedHost = parse_url($url, PHP_URL_HOST);
            if (! is_string($parsedHost) || strcasecmp($parsedHost, $request->getHost()) !== 0) {
                return false;
            }
            $path = parse_url($url, PHP_URL_PATH) ?: '/';
        }

        foreach (['/masuk', '/daftar', '/keluar', '/login', '/logout', '/auth/'] as $prefix) {
            if ($path === rtrim($prefix, '/') || str_starts_with($path, $prefix)) {
                return false;
            }
        }

        return true;
    }
}
