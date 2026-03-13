<?php

namespace App\Policies;

use App\Models\Organization;
use App\Models\QrCode;
use App\Models\User;

class QrCodePolicy
{
    public function viewAny(User $user, Organization $organization): bool
    {
        return $user->organizations->contains($organization);
    }

    public function view(User $user, QrCode $qrCode): bool
    {
        return $user->organizations->contains($qrCode->organization_id);
    }

    public function create(User $user, Organization $organization): bool
    {
        return $user->organizations->contains($organization);
    }

    public function update(User $user, QrCode $qrCode): bool
    {
        if ($user->hasRoleIn($qrCode->organization, 'admin')) {
            return true;
        }

        return $qrCode->created_by === $user->id;
    }

    public function delete(User $user, QrCode $qrCode): bool
    {
        if ($user->hasRoleIn($qrCode->organization, 'admin')) {
            return true;
        }

        return $qrCode->created_by === $user->id;
    }
}
