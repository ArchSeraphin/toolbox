<?php

namespace App\Livewire\Signature;

use App\Models\Organization;
use App\Models\Signature;
use Livewire\Component;
use Livewire\WithFileUploads;

class Form extends Component
{
    use WithFileUploads;

    public Organization $organization;
    public ?Signature $signature = null;

    // General
    public string $name = '';
    public string $template = 'classic';

    // Identity
    public string $identity_name = '';
    public string $identity_job = '';
    public string $identity_tagline = '';

    // Contact
    public string $contact_email = '';
    public string $contact_phone = '';
    public string $contact_address = '';
    public string $contact_company = '';
    public string $contact_website = '';

    // Style
    public string $primaryColor = '#000000';
    public int $fontSize = 14;
    public int $logoWidth = 100;
    public bool $showBorder = false;

    // Google Review
    public string $google_review_url = '';

    // Social links — managed as array
    public array $social_links = [];

    // Logo
    public $logo = null;
    public ?string $existingLogoUrl = null;
    public bool $removeLogo = false;

    public function mount(Organization $organization, ?Signature $signature = null): void
    {
        $this->organization = $organization;

        if ($signature && $signature->exists) {
            $this->signature = $signature;
            $this->name = $signature->name;
            $this->template = $signature->template;
            $this->google_review_url = $signature->google_review_url ?? '';

            $identity = $signature->identity ?? [];
            $this->identity_name = $identity['name'] ?? '';
            $this->identity_job = $identity['job'] ?? '';
            $this->identity_tagline = $identity['tagline'] ?? '';

            $contact = $signature->contact ?? [];
            $this->contact_email = $contact['email'] ?? '';
            $this->contact_phone = $contact['phone'] ?? '';
            $this->contact_address = $contact['address'] ?? '';
            $this->contact_company = $contact['company'] ?? '';
            $this->contact_website = $contact['website'] ?? '';

            $style = $signature->style ?? [];
            $this->primaryColor = $style['primaryColor'] ?? '#000000';
            $this->fontSize = $style['fontSize'] ?? 14;
            $this->logoWidth = $style['logoWidth'] ?? 100;
            $this->showBorder = $style['showBorder'] ?? false;

            $this->social_links = $signature->social_links ?? [];

            if ($signature->logo_path) {
                $this->existingLogoUrl = \Storage::url($signature->logo_path);
            }
        }
    }

    public function addSocialLink(): void
    {
        $this->social_links[] = ['type' => 'web', 'url' => ''];
    }

    public function removeSocialLink(int $index): void
    {
        unset($this->social_links[$index]);
        $this->social_links = array_values($this->social_links);
    }

    public function removeLogo(): void
    {
        $this->logo = null;
        $this->removeLogo = true;
        $this->existingLogoUrl = null;
    }

    public function save(): void
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'template' => 'required|in:classic,horizontal,header',
            'identity_name' => 'nullable|string|max:255',
            'contact_email' => 'nullable|email|max:255',
            'logo' => 'nullable|image|mimes:png,jpg,jpeg,gif,webp,svg|max:5120',
            'social_links.*.url' => 'nullable|string|max:500',
        ]);

        $data = [
            'name' => $this->name,
            'template' => $this->template,
            'identity' => [
                'name' => $this->identity_name,
                'job' => $this->identity_job,
                'tagline' => $this->identity_tagline,
            ],
            'contact' => [
                'email' => $this->contact_email,
                'phone' => $this->contact_phone,
                'address' => $this->contact_address,
                'company' => $this->contact_company,
                'website' => $this->contact_website,
            ],
            'style' => [
                'primaryColor' => $this->primaryColor,
                'fontSize' => $this->fontSize,
                'logoWidth' => $this->logoWidth,
                'showBorder' => $this->showBorder,
            ],
            'social_links' => array_values(array_filter($this->social_links, fn($l) => !empty($l['url']))),
            'google_review_url' => $this->google_review_url ?: null,
        ];

        if ($this->signature) {
            $this->authorize('update', $this->signature);

            if ($this->removeLogo && $this->signature->logo_path) {
                \Storage::disk('public')->delete($this->signature->logo_path);
                $data['logo_path'] = null;
            }
            if ($this->logo) {
                if ($this->signature->logo_path) {
                    \Storage::disk('public')->delete($this->signature->logo_path);
                }
                $data['logo_path'] = $this->logo->store(
                    $this->organization->storagePath('signatures'),
                    'public'
                );
            }

            $this->signature->update($data);
            session()->flash('success', 'Signature mise à jour.');
        } else {
            $this->authorize('create', [Signature::class, $this->organization]);

            $data['organization_id'] = $this->organization->id;
            $data['created_by'] = auth()->id();

            if ($this->logo) {
                $data['logo_path'] = $this->logo->store(
                    $this->organization->storagePath('signatures'),
                    'public'
                );
            }

            Signature::create($data);
            session()->flash('success', 'Signature créée.');
        }

        $this->redirect(route('org.signatures.index', $this->organization), navigate: true);
    }

    public function render()
    {
        return view('livewire.signature.form');
    }
}
