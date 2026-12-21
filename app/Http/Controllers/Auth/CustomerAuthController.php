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
            return redirect()->intended(route('checkout.index'));
        }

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

                return $this->startCustomerSession($request, [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'phone' => $user->phone,
                    'role' => $user->role,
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
            return redirect()->intended(route('checkout.index'));
        }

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
        $request->session()->forget('yudindo.customer');

        if (! $request->session()->has('yudindo.admin')) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        return redirect()->route('shop.index')->with('status', 'Anda telah keluar dari akun pelanggan.');
    }

    /**
     * @param  array{id: ?int, name: string, email: string, phone: ?string, role: string}  $customer
     */
    private function startCustomerSession(Request $request, array $customer): RedirectResponse
    {
        $request->session()->regenerate();
        $request->session()->put('yudindo.customer', [
            'id' => $customer['id'],
            'name' => $customer['name'],
            'email' => $customer['email'],
            'phone' => $customer['phone'],
            'role' => $customer['role'],
            'logged_in_at' => now()->toIso8601String(),
        ]);

        return redirect()->intended(route('checkout.index'));
    }

    private function canQueryUsersTable(): bool
    {
        return Schema::hasTable('users') && Schema::hasColumn('users', 'role');
    }
}
