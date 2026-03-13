<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class QrCode extends Model
{
    protected $fillable = [
        'organization_id',
        'name',
        'short_code',
        'target_url',
        'design',
        'logo_path',
        'click_count',
        'created_by',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'design' => 'array',
            'is_published' => 'boolean',
            'click_count' => 'integer',
        ];
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Generate a unique short code for the QR redirect URL.
     */
    public static function generateShortCode(): string
    {
        do {
            $code = strtolower(Str::random(4));
        } while (static::where('short_code', $code)->exists());

        return $code;
    }

    /**
     * Get the public redirect URL.
     */
    public function getRedirectUrlAttribute(): string
    {
        return url("/go/{$this->short_code}");
    }

    /**
     * Get default design values.
     */
    public static function defaultDesign(): array
    {
        return [
            'color' => '#000000',
            'bg' => '#ffffff',
            'style' => 'square',
            'transparent' => false,
            'logoSize' => 0.3,
        ];
    }
}
