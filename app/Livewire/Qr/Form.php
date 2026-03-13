<?php

namespace App\Livewire\Qr;

use App\Models\Organization;
use App\Models\QrCode;
use Livewire\Component;
use Livewire\WithFileUploads;

class Form extends Component
{
    use WithFileUploads;

    public Organization $organization;
    public ?QrCode $qrCode = null;

    // Form fields
    public string $name = '';
    public string $target_url = '';
    public bool $is_published = true;

    // Design fields
    public string $color = '#000000';
    public string $bg = '#ffffff';
    public string $style = 'square';
    public bool $transparent = false;
    public float $logoSize = 0.3;

    // Logo upload
    public $logo = null;
    public ?string $existingLogoUrl = null;
    public bool $removeLogo = false;

    public function mount(Organization $organization, ?QrCode $qrCode = null): void
    {
        $this->organization = $organization;

        if ($qrCode && $qrCode->exists) {
            $this->qrCode = $qrCode;
            $this->name = $qrCode->name;
            $this->target_url = $qrCode->target_url;
            $this->is_published = $qrCode->is_published;

            $design = $qrCode->design ?? QrCode::defaultDesign();
            $this->color = $design['color'] ?? '#000000';
            $this->bg = $design['bg'] ?? '#ffffff';
            $this->style = $design['style'] ?? 'square';
            $this->transparent = $design['transparent'] ?? false;
            $this->logoSize = $design['logoSize'] ?? 0.3;

            if ($qrCode->logo_path) {
                $this->existingLogoUrl = \Storage::url($qrCode->logo_path);
            }
        }
    }

    public function save(): void
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'target_url' => 'required|url|max:2048',
            'logo' => 'nullable|image|mimes:png,jpg,jpeg,gif,webp,svg|max:5120',
        ]);

        $design = [
            'color' => $this->color,
            'bg' => $this->bg,
            'style' => $this->style,
            'transparent' => $this->transparent,
            'logoSize' => $this->logoSize,
        ];

        $data = [
            'name' => $this->name,
            'target_url' => $this->target_url,
            'design' => $design,
            'is_published' => $this->is_published,
        ];

        if ($this->qrCode) {
            $this->authorize('update', $this->qrCode);

            // Handle logo
            if ($this->removeLogo && $this->qrCode->logo_path) {
                \Storage::disk('public')->delete($this->qrCode->logo_path);
                $data['logo_path'] = null;
            }

            if ($this->logo) {
                // Delete old logo
                if ($this->qrCode->logo_path) {
                    \Storage::disk('public')->delete($this->qrCode->logo_path);
                }
                $data['logo_path'] = $this->logo->store(
                    $this->organization->storagePath('qr'),
                    'public'
                );
            }

            $this->qrCode->update($data);
            session()->flash('success', 'QR Code mis à jour.');
        } else {
            $this->authorize('create', [QrCode::class, $this->organization]);

            $data['organization_id'] = $this->organization->id;
            $data['short_code'] = QrCode::generateShortCode();
            $data['created_by'] = auth()->id();

            if ($this->logo) {
                $data['logo_path'] = $this->logo->store(
                    $this->organization->storagePath('qr'),
                    'public'
                );
            }

            $this->qrCode = QrCode::create($data);
            session()->flash('success', 'QR Code créé.');
        }

        $this->redirect(route('org.qr.index', $this->organization), navigate: true);
    }

    public function removeLogo(): void
    {
        $this->logo = null;
        $this->removeLogo = true;
        $this->existingLogoUrl = null;
    }

    public function render()
    {
        return view('livewire.qr.form');
    }
}
