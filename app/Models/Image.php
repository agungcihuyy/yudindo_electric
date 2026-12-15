<?php

namespace App\Models;

use Database\Factories\ImageFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'title',
    'alt_text',
    'disk',
    'path',
    'mime_type',
    'size_bytes',
    'width',
    'height',
    'collection',
    'imageable_type',
    'imageable_id',
    'is_primary',
    'sort_order',
    'uploaded_by',
])]
class Image extends Model
{
    /** @use HasFactory<ImageFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'size_bytes' => 'integer',
            'width' => 'integer',
            'height' => 'integer',
            'is_primary' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * @return MorphTo<Model, $this>
     */
    public function imageable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    /**
     * Resolve a displayable URL for external URLs, public assets, or uploaded files.
     *
     * @return Attribute<string, never>
     */
    protected function url(): Attribute
    {
        return Attribute::get(function (): string {
            $path = (string) $this->path;

            if ($path === '') {
                return '';
            }

            if ($this->disk === 'external' || preg_match('#^https?://#i', $path) === 1) {
                return $path;
            }

            if ($this->disk === 'public_assets') {
                return asset(ltrim($path, '/'));
            }

            return Storage::disk($this->disk ?: 'public')->url($path);
        });
    }
}
