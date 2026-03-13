<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Vcard extends Model
{
    protected $fillable = [
        'organization_id',
        'name',
        'slug',
        'identity',
        'contact',
        'design',
        'social_links',
        'extra_buttons',
        'media_paths',
        'vcard_file_path',
        'show_vcard_button',
        'created_by',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'identity' => 'array',
            'contact' => 'array',
            'design' => 'array',
            'social_links' => 'array',
            'extra_buttons' => 'array',
            'media_paths' => 'array',
            'is_published' => 'boolean',
            'show_vcard_button' => 'boolean',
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

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Get the public URL for this vcard page.
     */
    public function getPublicUrlAttribute(): string
    {
        return url("/{$this->organization->slug}/{$this->slug}");
    }

    public static function defaultIdentity(): array
    {
        return [
            'first_name' => '',
            'last_name' => '',
            'full_name' => '',
            'show_name' => true,
            'show_photo' => true,
        ];
    }

    public static function defaultContact(): array
    {
        return [
            'phone' => '',
            'email' => '',
            'address' => '',
            'maps_url' => '',
            'reservation_url' => '',
            'reservation_text' => 'Réserver',
        ];
    }

    public static function defaultDesign(): array
    {
        return [
            'color_bg' => '#f3f4f6',
            'color_card' => '#ffffff',
            'color_text' => '#1f2937',
            'color_btn' => '#000000',
            'font_style' => 'Inter',
        ];
    }
}
