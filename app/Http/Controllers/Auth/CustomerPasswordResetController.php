<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

class CustomerPasswordResetController extends Controller
{
    public function showForgotForm(Request $request): View
    {
        return view('auth.customer-forgot-password', [
            'email' => (string) $request->query('email', ''),
        ]);
    }

    public function sendResetLink(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'string', 'email', 'max:150'],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
        ]);

        $email = strtolower(trim((string) $validated['email']));
        $genericStatus = 'Jika alamat email terdaftar, tautan untuk mengatur ulang kata sandi telah dikirim.';

        if (! $this->canUsePasswordResetTables()) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Layanan reset kata sandi belum tersedia saat database tidak aktif.']);
        }

        $user = User::query()
            ->whereRaw('LOWER(email) = ?', [$email])
            ->first();

        if ($user === null || ! $user->is_active) {
            return back()->with('status', $genericStatus);
        }

        $token = Password::broker()->createToken($user);

        try {
            $user->sendPasswordResetNotification($token);
        } catch (Throwable $exception) {
            report($exception);
        }

        $redirect = back()->with('status', $genericStatus);

        if (app()->environment('local') && config('mail.default') === 'log') {
            $redirect->with('reset_link_preview', route('password.reset', [
                'token' => $token,
                'email' => $user->email,
            ]));
        }

        return $redirect;
    }

    public function showResetForm(Request $request, string $token): View
    {
        return view('auth.customer-reset-password', [
            'token' => $token,
            'email' => (string) $request->query('email', ''),
        ]);
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'string', 'email', 'max:150'],
            'password' => ['required', 'string', 'min:6', 'max:100', 'confirmed'],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi baru minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        if (! $this->canUsePasswordResetTables()) {
            throw ValidationException::withMessages([
                'email' => 'Layanan reset kata sandi belum tersedia saat database tidak aktif.',
            ]);
        }

        $status = Password::broker()->reset(
            [
                'token' => (string) $validated['token'],
                'email' => strtolower(trim((string) $validated['email'])),
                'password' => (string) $validated['password'],
                'password_confirmation' => (string) $request->input('password_confirmation', ''),
            ],
            function (User $user, string $password): void {
                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            },
        );

        if ($status !== Password::PASSWORD_RESET) {
            throw ValidationException::withMessages([
                'email' => 'Tautan reset kata sandi tidak valid atau sudah kedaluwarsa. Silakan minta tautan baru.',
            ]);
        }

        return redirect()
            ->route('customer.login')
            ->with('status', 'Kata sandi berhasil diperbarui. Silakan masuk dengan kata sandi baru Anda.');
    }

    private function canUsePasswordResetTables(): bool
    {
        try {
            return Schema::hasTable('users') && Schema::hasTable('password_reset_tokens');
        } catch (Throwable) {
            return false;
        }
    }
}
