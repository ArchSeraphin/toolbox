<?php

namespace App\Policies;

use App\Models\Organization;
use App\Models\User;

class OrganizationPolicy
{
    /**
     * Any member can view the organization.
     */
    public function view(User $user, Organization $organization): bool
    {
        return $user->organizations->contains($organization);
    }

    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Only owner and admin can update organization settings.
     */
    public function update(User $user, Organization $organization): bool
    {
        return $user->hasRoleIn($organization, 'admin');
    }

    /**
     * Only the owner can delete the organization.
     */
    public function delete(User $user, Organization $organization): bool
    {
        return $user->hasRoleIn($organization, 'owner');
    }

    /**
     * Only owner and admin can manage members.
     */
    public function manageMembers(User $user, Organization $organization): bool
    {
        return $user->hasRoleIn($organization, 'admin');
    }
}
