<?php

namespace App\Livewire\Organization;

use App\Models\Organization;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Str;

class Settings extends Component
{
    use WithFileUploads;

    public Organization $organization;

    public string $name = '';
    public string $slug = '';
    public $uploadLogo = null;
    public ?string $existingLogoUrl = null;
    public bool $removeLogo = false;

    public function mount(Organization $organization): void
    {
        $this->organization = $organization;
        $this->name = $organization->name;
        $this->slug = $organization->slug;
        if ($organization->logo) {
            $this->existingLogoUrl = \Storage::url($organization->logo);
        }
    }

    public function updatedSlug(): void
    {
        $this->slug = Str::slug($this->slug);
    }

    public function removeLogo(): void
    {
        $this->removeLogo = true;
        $this->existingLogoUrl = null;
        $this->uploadLogo = null;
    }

    public function save(): void
    {
        $this->authorize('update', $this->organization);

        $this->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|regex:/^[a-z0-9-]+$/',
            'uploadLogo' => 'nullable|image|mimes:png,jpg,jpeg,gif,webp,svg|max:5120',
        ]);

        // Check slug uniqueness
        $slugExists = Organization::where('slug', $this->slug)
            ->where('id', '!=', $this->organization->id)
            ->exists();
        if ($slugExists) {
            $this->addError('slug', 'Ce slug est déjà utilisé.');
            return;
        }

        $logo = $this->organization->logo;

        if ($this->removeLogo && $logo) {
            \Storage::disk('public')->delete($logo);
            $logo = null;
        }

        if ($this->uploadLogo) {
            if ($logo) {
                \Storage::disk('public')->delete($logo);
            }
            $logo = $this->uploadLogo->store("organizations/{$this->organization->id}", 'public');
        }

        $this->organization->update([
            'name' => $this->name,
            'slug' => $this->slug,
            'logo' => $logo,
        ]);

        session()->flash('success', 'Organisation mise à jour.');
        $this->redirect(route('org.settings', $this->organization), navigate: true);
    }

    public function render()
    {
        return view('livewire.organization.settings');
    }
}
