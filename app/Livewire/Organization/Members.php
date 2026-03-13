<?php

namespace App\Livewire\Organization;

use App\Models\Organization;
use Livewire\Component;

class Members extends Component
{
    public Organization $organization;

    public function mount(Organization $organization): void
    {
        $this->organization = $organization;
    }

    public function updateRole(int $userId, string $role): void
    {
        $this->authorize('manageMembers', $this->organization);

        // Cannot change own role
        if ($userId === auth()->id()) {
            session()->flash('error', 'Vous ne pouvez pas modifier votre propre rôle.');
            return;
        }

        // Cannot assign owner role
        if ($role === 'owner') {
            session()->flash('error', 'Le rôle propriétaire ne peut pas être attribué.');
            return;
        }

        // Cannot modify the owner
        $member = $this->organization->members()->where('user_id', $userId)->first();
        if ($member && $member->pivot->role === 'owner') {
            session()->flash('error', 'Impossible de modifier le rôle du propriétaire.');
            return;
        }

        $this->organization->members()->updateExistingPivot($userId, ['role' => $role]);
        session()->flash('success', 'Rôle mis à jour.');
    }

    public function removeMember(int $userId): void
    {
        $this->authorize('manageMembers', $this->organization);

        if ($userId === auth()->id()) {
            session()->flash('error', 'Vous ne pouvez pas vous retirer vous-même.');
            return;
        }

        $member = $this->organization->members()->where('user_id', $userId)->first();
        if ($member && $member->pivot->role === 'owner') {
            session()->flash('error', 'Impossible de retirer le propriétaire.');
            return;
        }

        $this->organization->members()->detach($userId);
        session()->flash('success', 'Membre retiré.');
    }

    public function render()
    {
        return view('livewire.organization.members', [
            'members' => $this->organization->members()->orderByRaw("FIELD(organization_user.role, 'owner', 'admin', 'member')")->get(),
        ]);
    }
}
