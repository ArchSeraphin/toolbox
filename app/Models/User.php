<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'avatar',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function organizations(): BelongsToMany
    {
        return $this->belongsToMany(Organization::class)
            ->withPivot('role', 'invited_at', 'accepted_at')
            ->withTimestamps();
    }

    public function ownedOrganizations(): HasMany
    {
        return $this->hasMany(Organization::class, 'owner_id');
    }

    /**
     * Get the user's role in a given organization.
     */
    public function roleIn(Organization $organization): ?string
    {
        return $this->organizations()
            ->where('organization_id', $organization->id)
            ->first()?->pivot?->role;
    }

    /**
     * Check if user has at least the given role in an organization.
     */
    public function hasRoleIn(Organization $organization, string $role): bool
    {
        $hierarchy = ['owner' => 3, 'admin' => 2, 'member' => 1];
        $userRole = $this->roleIn($organization);

        if (!$userRole) {
            return false;
        }

        return ($hierarchy[$userRole] ?? 0) >= ($hierarchy[$role] ?? 0);
    }
}
