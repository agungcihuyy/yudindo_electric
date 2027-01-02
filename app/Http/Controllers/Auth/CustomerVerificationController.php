<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerVerificationController extends Controller
{
    /**
     * Redirect customer to their account page where email verification status is shown.
     */
    public function notice(Request $request): RedirectResponse
    {
        return redirect()->route('customer.account.edit');
    }

    /**
     * Verify a customer's email address via signed verification link.
     */
    public function verify(Request $request, int $id, string $hash): RedirectResponse
    {
        $user = User::query()->findOrFail($id);

        if (! hash_equals(sha1($user->getEmailForVerification()), $hash)) {
            abort(403, 'Link verifikasi email tidak valid.');
        }

        if (! $user->hasVerifiedEmail()) {
            $user->markEmailAsVerified();
        }

        if (Auth::check() || $request->session()->has('yudindo.customer')) {
            return redirect()
                ->route('customer.account.edit')
                ->with('status', 'Alamat email Anda berhasil diverifikasi!');
        }

        return redirect()
            ->route('customer.login')
            ->with('status', 'Alamat email Anda berhasil diverifikasi! Silakan masuk ke akun Anda.');
    }

    /**
     * Resend the signed email verification link to the authenticated customer.
     */
    public function resend(Request $request): JsonResponse|RedirectResponse
    {
        $user = $this->resolveAuthenticatedUser($request);

        if ($user === null) {
            $message = 'Akun database tidak ditemukan untuk verifikasi email.';

            return $request->expectsJson()
                ? response()->json(['message' => $message], 404)
                : back()->with('status', $message);
        }

        if ($user->hasVerifiedEmail()) {
            $message = 'Alamat email Anda sudah terverifikasi.';

            return $request->expectsJson()
                ? response()->json(['verified' => true, 'message' => $message])
                : back()->with('status', $message);
        }

        $user->sendEmailVerificationNotification();
        $message = 'Link verifikasi email telah dikirim ke '.$user->email.'. Silakan cek kotak masuk atau folder spam Anda.';

        return $request->expectsJson()
            ? response()->json(['verified' => false, 'message' => $message])
            : back()->with('status', $message);
    }

    private function resolveAuthenticatedUser(Request $request): ?User
    {
        if ($request->user() instanceof User) {
            return $request->user();
        }

        $sessionCustomer = (array) $request->session()->get('yudindo.customer', []);
        if (isset($sessionCustomer['id']) && is_numeric($sessionCustomer['id'])) {
            return User::query()->find((int) $sessionCustomer['id']);
        }

        if (! empty($sessionCustomer['email'])) {
            return User::query()
                ->whereRaw('LOWER(email) = ?', [strtolower((string) $sessionCustomer['email'])])
                ->first();
        }

        return null;
    }
}
