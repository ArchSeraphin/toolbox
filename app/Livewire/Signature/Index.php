<?php

namespace App\Livewire\Signature;

use App\Models\Organization;
use App\Models\Signature;
use Livewire\Component;

class Index extends Component
{
    public Organization $organization;

    public function mount(Organization $organization): void
    {
        $this->organization = $organization;
    }

    public function delete(int $id): void
    {
        $signature = Signature::findOrFail($id);
        $this->authorize('delete', $signature);

        if ($signature->logo_path) {
            \Storage::disk('public')->delete($signature->logo_path);
        }

        $signature->delete();
        session()->flash('success', 'Signature supprimée.');
    }

    public function render()
    {
        return view('livewire.signature.index', [
            'signatures' => $this->organization->signatures()->latest()->get(),
        ]);
    }
}
