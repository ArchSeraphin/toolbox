<?php

namespace App\Policies;

use App\Models\Organization;
use App\Models\Signature;
use App\Models\User;

class SignaturePolicy
{
    public function viewAny(User $user, Organization $organization): bool
    {
        return $user->organizations->contains($organization);
    }

    public function view(User $user, Signature $signature): bool
    {
        return $user->organizations->contains($signature->organization_id);
    }

    public function create(User $user, Organization $organization): bool
    {
        return $user->organizations->contains($organization);
    }

    public function update(User $user, Signature $signature): bool
    {
        if ($user->hasRoleIn($signature->organization, 'admin')) {
            return true;
        }

        return $signature->created_by === $user->id;
    }

    public function delete(User $user, Signature $signature): bool
    {
        if ($user->hasRoleIn($signature->organization, 'admin')) {
            return true;
        }

        return $signature->created_by === $user->id;
    }
}
