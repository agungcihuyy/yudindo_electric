<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

#[Fillable([
    'user_id',
    'actor_name',
    'actor_email',
    'actor_role',
    'action',
    'target_type',
    'target_label',
    'description',
    'metadata',
    'ip_address',
    'created_at',
])]
class AuditLog extends Model
{
    public $timestamps = false;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'metadata' => 'array',
            'created_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Safely record an admin or staff action to the audit_logs table.
     *
     * @param  array<string, mixed>  $metadata
     */
    public static function record(
        ?Request $request,
        string $action,
        string $description,
        ?string $targetType = null,
        ?string $targetLabel = null,
        array $metadata = [],
    ): ?self {
        if (! Schema::hasTable('audit_logs')) {
            return null;
        }

        $req = $request ?? request();
        $sessionAdmin = $req?->hasSession() ? (array) $req->session()->get('yudindo.admin', []) : [];
        $authUser = Auth::user();

        $userId = is_numeric($sessionAdmin['id'] ?? null)
            ? (int) $sessionAdmin['id']
            : ($authUser?->id);

        if ($userId !== null && ! User::query()->whereKey($userId)->exists()) {
            $userId = null;
        }

        $actorName = (string) ($sessionAdmin['name'] ?? $authUser?->name ?? 'Sistem');
        $actorEmail = isset($sessionAdmin['email']) ? (string) $sessionAdmin['email'] : ($authUser?->email);
        $actorRole = (string) ($sessionAdmin['role'] ?? $authUser?->role ?? 'system');

        try {
            return static::query()->create([
                'user_id' => $userId,
                'actor_name' => mb_substr($actorName, 0, 120),
                'actor_email' => $actorEmail ? mb_substr($actorEmail, 0, 160) : null,
                'actor_role' => mb_substr($actorRole, 0, 32),
                'action' => mb_substr($action, 0, 80),
                'target_type' => $targetType ? mb_substr($targetType, 0, 60) : null,
                'target_label' => $targetLabel ? mb_substr($targetLabel, 0, 180) : null,
                'description' => mb_substr($description, 0, 500),
                'metadata' => $metadata !== [] ? $metadata : null,
                'ip_address' => $req?->ip(),
                'created_at' => now(),
            ]);
        } catch (\Throwable) {
            return null;
        }
    }

    /**
     * Format the audit log entry for the admin dashboard UI.
     *
     * @return array<string, mixed>
     */
    public function toDashboardArray(): array
    {
        $created = ($this->created_at ?? now())->copy()->timezone('Asia/Makassar');

        return [
            'id' => $this->id,
            'actor_name' => $this->actor_name,
            'actor_email' => $this->actor_email,
            'actor_role' => $this->actor_role,
            'action' => $this->action,
            'target_type' => $this->target_type ?? 'Sistem',
            'target_label' => $this->target_label ?? '-',
            'description' => $this->description,
            'metadata' => $this->metadata ?? [],
            'ip_address' => $this->ip_address ?? '-',
            'created_at' => $created->toIso8601String(),
            'created_label' => $created->format('d M Y, H:i'),
        ];
    }
}
