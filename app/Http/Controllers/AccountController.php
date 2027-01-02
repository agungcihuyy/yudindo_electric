<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAccountRequest;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AccountController extends Controller
{
    /**
     * List registered accounts (admin, pegawai, customer).
     */
    public function index(): JsonResponse
    {
        $accounts = User::query()
            ->orderBy('id')
            ->get(['id', 'name', 'email', 'role', 'phone', 'is_active', 'last_login_at', 'created_at'])
            ->map(fn (User $user): array => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'phone' => $user->phone,
                'is_active' => $user->is_active,
                'last_login_at' => $user->last_login_at?->toIso8601String(),
                'created_at' => $user->created_at?->toIso8601String(),
            ])
            ->values();

        return response()->json([
            'accounts' => $accounts,
        ]);
    }

    /**
     * Create a new user account in the database.
     */
    public function store(StoreAccountRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $user = User::query()->create([
            'name' => $validated['name'],
            'email' => strtolower($validated['email']),
            'role' => $validated['role'],
            'phone' => $validated['phone'] ?? null,
            'is_active' => (bool) ($validated['is_active'] ?? true),
            'email_verified_at' => now(),
            'password' => Hash::make($validated['password']),
        ]);

        AuditLog::record(
            $request,
            'account.created',
            "Membuat akun {$user->role} baru: {$user->name} ({$user->email}).",
            'Akun',
            "{$user->name} ({$user->role})",
            ['target_user_id' => $user->id, 'role' => $user->role],
        );

        return response()->json([
            'account' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'phone' => $user->phone,
                'is_active' => $user->is_active,
            ],
            'message' => 'Akun berhasil dibuat dan disimpan ke database.',
        ], 201);
    }

    /**
     * Update an existing staff/admin account's profile or active status.
     */
    public function update(Request $request, User $user): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:120'],
            'role' => ['sometimes', 'required', 'string', Rule::in([User::ROLE_ADMIN, User::ROLE_STAFF, User::ROLE_CUSTOMER])],
            'phone' => ['sometimes', 'nullable', 'string', 'max:32'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        if (isset($validated['is_active']) && ! $validated['is_active'] && $user->role === User::ROLE_ADMIN) {
            $remainingAdmins = User::query()
                ->where('role', User::ROLE_ADMIN)
                ->where('is_active', true)
                ->whereKeyNot($user->id)
                ->count();

            if ($remainingAdmins === 0) {
                return response()->json([
                    'message' => 'Tidak dapat menonaktifkan satu-satunya akun admin aktif.',
                ], 422);
            }
        }

        $user->update($validated);
        $user->refresh();

        AuditLog::record(
            $request,
            'account.updated',
            "Memperbarui akun {$user->name} ({$user->email}) — peran: {$user->role}, status: ".($user->is_active ? 'Aktif' : 'Nonaktif').'.',
            'Akun',
            "{$user->name} ({$user->role})",
            ['target_user_id' => $user->id, 'role' => $user->role, 'is_active' => $user->is_active],
        );

        return response()->json([
            'account' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'phone' => $user->phone,
                'is_active' => $user->is_active,
            ],
            'message' => 'Data akun pegawai berhasil diperbarui.',
        ]);
    }

    /**
     * Remove an account from the database with safety guards against self-deletion or removing the last admin.
     */
    public function destroy(Request $request, User $user): JsonResponse
    {
        $sessionUser = (array) $request->session()->get('yudindo.admin', []);
        $currentUserId = Auth::id() ?? (isset($sessionUser['id']) ? (int) $sessionUser['id'] : null);
        $currentEmail = (string) ($sessionUser['email'] ?? '');

        if (($currentUserId !== null && $user->id === $currentUserId) || ($currentEmail !== '' && strcasecmp($user->email, $currentEmail) === 0)) {
            return response()->json([
                'message' => 'Tidak dapat menghapus akun yang sedang digunakan untuk login.',
            ], 422);
        }

        if ($user->role === User::ROLE_ADMIN) {
            $remainingAdmins = User::query()
                ->where('role', User::ROLE_ADMIN)
                ->where('is_active', true)
                ->whereKeyNot($user->id)
                ->count();

            if ($remainingAdmins === 0) {
                return response()->json([
                    'message' => 'Tidak dapat menghapus satu-satunya akun admin aktif.',
                ], 422);
            }
        }

        $deletedName = $user->name;
        $deletedEmail = $user->email;
        $deletedRole = $user->role;
        $user->delete();

        AuditLog::record(
            $request,
            'account.deleted',
            "Menghapus akun {$deletedRole} {$deletedName} ({$deletedEmail}).",
            'Akun',
            "{$deletedName} ({$deletedRole})",
        );

        return response()->json([
            'message' => 'Akun berhasil dihapus.',
        ]);
    }
}
