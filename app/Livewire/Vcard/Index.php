<?php

namespace App\Livewire\Vcard;

use App\Models\Organization;
use App\Models\Vcard;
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
        $vcard = Vcard::findOrFail($id);
        $this->authorize('delete', $vcard);

        // Delete media files
        $mediaPaths = $vcard->media_paths ?? [];
        foreach ($mediaPaths as $path) {
            if ($path) {
                \Storage::disk('public')->delete($path);
            }
        }
        if ($vcard->vcard_file_path) {
            \Storage::disk('public')->delete($vcard->vcard_file_path);
        }

        $vcard->delete();
        session()->flash('success', 'VCard supprimée.');
    }

    public function render()
    {
        return view('livewire.vcard.index', [
            'vcards' => $this->organization->vcards()->latest()->get(),
        ]);
    }
}
