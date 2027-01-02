<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CustomerAuthController extends Controller
{
    public function showLogin(Request $request): View|RedirectResponse
    {
        if ($request->session()->has('yudindo.customer') || Auth::check()) {
            return redirect()->to($this->resolveReturnUrl($request));
        }

        $this->rememberReturnUrl($request);

        return view('auth.customer-login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if ($this->canQueryUsersTable()) {
            $user = User::query()
                ->whereRaw('LOWER(email) = ?', [strtolower($credentials['email'])])
                ->first();

            if ($user !== null) {
                if (! $user->is_active || ! Hash::check($credentials['password'], $user->password)) {
                    throw ValidationException::withMessages([
                        'email' => 'Email atau password tidak sesuai.',
                    ]);
                }

                $user->forceFill(['last_login_at' => now()])->save();
                Auth::login($user);

                if ($user->canAccessDashboard()) {
                    $request->session()->put('yudindo.admin', [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                        'role' => $user->role,
                        'logged_in_at' => now()->toIso8601String(),
                    ]);
                }

                $avatarUrl = null;
                if (is_string($user->avatar_path) && trim($user->avatar_path) !== '') {
                    $rawAvatar = trim($user->avatar_path);
                    $avatarUrl = preg_match('#^https?://#i', $rawAvatar) === 1 || str_starts_with($rawAvatar, '/')
                        ? $rawAvatar
                        : asset(ltrim($rawAvatar, '/'));
                }

                $bannerUrl = null;
                if (is_string($user->banner_path ?? null) && trim((string) $user->banner_path) !== '') {
                    $rawBanner = trim((string) $user->banner_path);
                    $bannerUrl = preg_match('#^https?://#i', $rawBanner) === 1 || str_starts_with($rawBanner, '/')
                        ? $rawBanner
                        : asset(ltrim($rawBanner, '/'));
                }

                return $this->startCustomerSession($request, [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'phone' => $user->phone,
                    'role' => $user->role,
                    'avatar' => $avatarUrl,
                    'banner' => $bannerUrl,
                    'shipping_address' => is_array($user->shipping_address ?? null) ? $user->shipping_address : null,
                ]);
            }
        }

        // Fallback demo customer account when database is not yet seeded.
        if (
            strcasecmp($credentials['email'], 'pelanggan@yudindo.id') === 0
            && hash_equals('pelanggan2026', $credentials['password'])
        ) {
            return $this->startCustomerSession($request, [
                'id' => null,
                'name' => 'Pelanggan Yudindo',
                'email' => 'pelanggan@yudindo.id',
                'phone' => '081234567890',
                'role' => User::ROLE_CUSTOMER,
            ]);
        }

        throw ValidationException::withMessages([
            'email' => 'Email atau password tidak sesuai.',
        ]);
    }

    public function showRegister(Request $request): View|RedirectResponse
    {
        if ($request->session()->has('yudindo.customer') || Auth::check()) {
            return redirect()->to($this->resolveReturnUrl($request));
        }

        $this->rememberReturnUrl($request);

        return view('auth.customer-register');
    }

    public function register(Request $request): RedirectResponse
    {
        $emailRules = ['required', 'string', 'email', 'max:150'];
        if ($this->canQueryUsersTable()) {
            $emailRules[] = Rule::unique('users', 'email');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => $emailRules,
            'phone' => ['required', 'string', 'min:8', 'max:32'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.unique' => 'Email ini sudah terdaftar. Silakan masuk dengan akun Anda.',
            'phone.required' => 'Nomor WhatsApp / HP wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        if ($this->canQueryUsersTable()) {
            $user = User::query()->create([
                'name' => trim($validated['name']),
                'email' => strtolower(trim($validated['email'])),
                'phone' => trim($validated['phone']),
                'role' => User::ROLE_CUSTOMER,
                'is_active' => true,
                'password' => Hash::make($validated['password']),
                'last_login_at' => now(),
            ]);

            Auth::login($user);

            try {
                $user->sendEmailVerificationNotification();
            } catch (\Throwable) {
                // Keep customer registration smooth even if mail transport is not configured yet.
            }

            return $this->startCustomerSession($request, [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'role' => $user->role,
            ]);
        }

        return $this->startCustomerSession($request, [
            'id' => null,
            'name' => trim($validated['name']),
            'email' => strtolower(trim($validated['email'])),
            'phone' => trim($validated['phone']),
            'role' => User::ROLE_CUSTOMER,
        ]);
    }

    public function logout(Request $request): RedirectResponse
    {
        $redirectTarget = trim((string) $request->input('redirect', ''));
        if ($redirectTarget === '') {
            $redirectTarget = url()->previous();
        }

        $safeRedirect = $this->isSafeLogoutReturnUrl($request, $redirectTarget)
            ? $redirectTarget
            : route('home');

        $request->session()->forget('yudindo.customer');
        $request->session()->forget('yudindo.admin');
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->to($safeRedirect)->with('status', 'Anda telah keluar dari akun.');
    }

    /**
     * @param  array{id: ?int, name: string, email: string, phone: ?string, role: string}  $customer
     */
    private function startCustomerSession(Request $request, array $customer): RedirectResponse
    {
        $returnUrl = $request->session()->pull('yudindo.auth_return_url');
        $intendedUrl = $request->session()->pull('url.intended');

        $request->session()->regenerate();
        $request->session()->put('yudindo.customer', [
            'id' => $customer['id'],
            'name' => $customer['name'],
            'email' => $customer['email'],
            'phone' => $customer['phone'],
            'role' => $customer['role'],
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

    private function rememberReturnUrl(Request $request): void
    {
        $explicit = trim((string) $request->query('redirect', ''));

        if ($explicit !== '' && $this->isSafeReturnUrl($request, $explicit)) {
            $request->session()->forget('url.intended');
            $request->session()->put('yudindo.auth_return_url', $explicit);

            return;
        }

        if ($request->session()->has('url.intended') || $request->session()->has('yudindo.auth_return_url')) {
            return;
        }

        $previous = url()->previous();
        if ($this->isSafeReturnUrl($request, $previous)) {
            $request->session()->put('yudindo.auth_return_url', $previous);
        }
    }

    private function resolveReturnUrl(Request $request): string
    {
        $returnUrl = $request->session()->pull('yudindo.auth_return_url');
        if (is_string($returnUrl) && $this->isSafeReturnUrl($request, $returnUrl)) {
            return $returnUrl;
        }

        return route('shop.index');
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

        $blockedPrefixes = ['/masuk', '/daftar', '/keluar', '/login', '/logout', '/auth/'];
        foreach ($blockedPrefixes as $prefix) {
            if ($path === rtrim($prefix, '/') || str_starts_with($path, $prefix)) {
                return false;
            }
        }

        return true;
    }

    private function isSafeLogoutReturnUrl(Request $request, string $url): bool
    {
        if (! $this->isSafeReturnUrl($request, $url)) {
            return false;
        }

        $path = parse_url($url, PHP_URL_PATH) ?: '/';
        foreach (['/checkout', '/pesanan-saya', '/dashboard'] as $protected) {
            if ($path === $protected || str_starts_with($path, $protected.'/')) {
                return false;
            }
        }

        return true;
    }

    private function canQueryUsersTable(): bool
    {
        return Schema::hasTable('users') && Schema::hasColumn('users', 'role');
    }
}
