<?php

namespace App\Policies;

use App\Models\Organization;
use App\Models\User;
use App\Models\Vcard;

class VcardPolicy
{
    public function viewAny(User $user, Organization $organization): bool
    {
        return $user->organizations->contains($organization);
    }

    public function view(User $user, Vcard $vcard): bool
    {
        return $user->organizations->contains($vcard->organization_id);
    }

    public function create(User $user, Organization $organization): bool
    {
        return $user->organizations->contains($organization);
    }

    public function update(User $user, Vcard $vcard): bool
    {
        if ($user->hasRoleIn($vcard->organization, 'admin')) {
            return true;
        }

        return $vcard->created_by === $user->id;
    }

    public function delete(User $user, Vcard $vcard): bool
    {
        if ($user->hasRoleIn($vcard->organization, 'admin')) {
            return true;
        }

        return $vcard->created_by === $user->id;
    }
}
