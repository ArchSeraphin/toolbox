<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Signature extends Model
{
    protected $fillable = [
        'organization_id',
        'name',
        'template',
        'identity',
        'contact',
        'style',
        'social_links',
        'logo_path',
        'google_review_url',
        'created_by',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'identity' => 'array',
            'contact' => 'array',
            'style' => 'array',
            'social_links' => 'array',
            'is_published' => 'boolean',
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

    public static function defaultIdentity(): array
    {
        return [
            'name' => '',
            'job' => '',
            'tagline' => '',
        ];
    }

    public static function defaultContact(): array
    {
        return [
            'email' => '',
            'phone' => '',
            'address' => '',
            'company' => '',
            'website' => '',
        ];
    }

    public static function defaultStyle(): array
    {
        return [
            'primaryColor' => '#000000',
            'fontSize' => 14,
            'logoWidth' => 100,
            'showBorder' => false,
        ];
    }
}
