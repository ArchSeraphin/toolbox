<?php

namespace App\Livewire\Qr;

use App\Models\Organization;
use App\Models\QrCode;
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
        $qrCode = QrCode::findOrFail($id);
        $this->authorize('delete', $qrCode);

        // Delete logo if exists
        if ($qrCode->logo_path) {
            \Storage::disk('public')->delete($qrCode->logo_path);
        }

        $qrCode->delete();
        session()->flash('success', 'QR Code supprimé.');
    }

    public function render()
    {
        return view('livewire.qr.index', [
            'qrCodes' => $this->organization->qrCodes()->latest()->get(),
        ]);
    }
}
