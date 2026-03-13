<?php

namespace App\Livewire\Vcard;

use App\Models\Organization;
use App\Models\Vcard;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Str;

class Form extends Component
{
    use WithFileUploads;

    public Organization $organization;
    public ?Vcard $vcard = null;

    // General
    public string $name = '';
    public string $slug = '';

    // Identity
    public string $first_name = '';
    public string $last_name = '';
    public bool $show_name = true;
    public bool $show_photo = true;

    // Contact
    public string $phone = '';
    public string $email = '';
    public string $address = '';
    public string $maps_url = '';
    public string $reservation_url = '';
    public string $reservation_text = 'Réserver';

    // Design
    public string $color_bg = '#f3f4f6';
    public string $color_card = '#ffffff';
    public string $color_text = '#1f2937';
    public string $color_btn = '#000000';
    public string $font_style = 'modern';

    // Social links
    public array $social_links = [];

    // Extra buttons
    public array $extra_buttons = [];

    // Media uploads
    public $uploadLogo = null;
    public $uploadBackground = null;
    public $uploadPhoto = null;

    // Existing media URLs
    public ?string $existingLogoUrl = null;
    public ?string $existingBgUrl = null;
    public ?string $existingPhotoUrl = null;

    public bool $removePhoto = false;
    public bool $removeLogo = false;
    public bool $removeBg = false;

    // VCard button
    public bool $show_vcard_button = true;
    public bool $is_published = true;

    public const FONT_PRESETS = [
        'classic' => [
            'label' => 'Classique (Serif)',
            'link' => 'https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Lato:wght@300;400;700&display=swap',
            'title' => "'Playfair Display', serif",
            'body' => "'Lato', sans-serif",
        ],
        'modern' => [
            'label' => 'Moderne (Sans-Serif)',
            'link' => 'https://fonts.googleapis.com/css2?family=Montserrat:wght@400;800&family=Open+Sans:wght@400;600&display=swap',
            'title' => "'Montserrat', sans-serif",
            'body' => "'Open Sans', sans-serif",
        ],
        'industrial' => [
            'label' => 'Industriel (Oswald)',
            'link' => 'https://fonts.googleapis.com/css2?family=Oswald:wght@500&family=Roboto:wght@400;500&display=swap',
            'title' => "'Oswald', sans-serif",
            'body' => "'Roboto', sans-serif",
        ],
        'creative' => [
            'label' => 'Créatif (Manuscrit)',
            'link' => 'https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&family=Quicksand:wght@400;600&display=swap',
            'title' => "'Dancing Script', cursive",
            'body' => "'Quicksand', sans-serif",
        ],
    ];

    public function mount(Organization $organization, ?Vcard $vcard = null): void
    {
        $this->organization = $organization;

        if ($vcard && $vcard->exists) {
            $this->vcard = $vcard;
            $this->name = $vcard->name;
            $this->slug = $vcard->slug;
            $this->show_vcard_button = $vcard->show_vcard_button;
            $this->is_published = $vcard->is_published;

            $identity = $vcard->identity ?? [];
            $this->first_name = $identity['first_name'] ?? '';
            $this->last_name = $identity['last_name'] ?? '';
            $this->show_name = $identity['show_name'] ?? true;
            $this->show_photo = $identity['show_photo'] ?? true;

            $contact = $vcard->contact ?? [];
            $this->phone = $contact['phone'] ?? '';
            $this->email = $contact['email'] ?? '';
            $this->address = $contact['address'] ?? '';
            $this->maps_url = $contact['maps_url'] ?? '';
            $this->reservation_url = $contact['reservation_url'] ?? '';
            $this->reservation_text = $contact['reservation_text'] ?? 'Réserver';

            $design = $vcard->design ?? [];
            $this->color_bg = $design['color_bg'] ?? '#f3f4f6';
            $this->color_card = $design['color_card'] ?? '#ffffff';
            $this->color_text = $design['color_text'] ?? '#1f2937';
            $this->color_btn = $design['color_btn'] ?? '#000000';
            $this->font_style = $design['font_style'] ?? 'modern';

            $this->social_links = $vcard->social_links ?? [];
            $this->extra_buttons = $vcard->extra_buttons ?? [];

            $media = $vcard->media_paths ?? [];
            if (!empty($media['logo'])) $this->existingLogoUrl = \Storage::url($media['logo']);
            if (!empty($media['background'])) $this->existingBgUrl = \Storage::url($media['background']);
            if (!empty($media['photo'])) $this->existingPhotoUrl = \Storage::url($media['photo']);
        }
    }

    public function addSocialLink(): void
    {
        $this->social_links[] = ['type' => 'instagram', 'url' => ''];
    }

    public function removeSocialLink(int $index): void
    {
        unset($this->social_links[$index]);
        $this->social_links = array_values($this->social_links);
    }

    public function addExtraButton(): void
    {
        if (count($this->extra_buttons) < 3) {
            $this->extra_buttons[] = ['text' => '', 'url' => ''];
        }
    }

    public function removeExtraButton(int $index): void
    {
        unset($this->extra_buttons[$index]);
        $this->extra_buttons = array_values($this->extra_buttons);
    }

    public function removeMedia(string $type): void
    {
        match ($type) {
            'logo' => [$this->removeLogo, $this->existingLogoUrl, $this->uploadLogo] = [true, null, null],
            'background' => [$this->removeBg, $this->existingBgUrl, $this->uploadBackground] = [true, null, null],
            'photo' => [$this->removePhoto, $this->existingPhotoUrl, $this->uploadPhoto] = [true, null, null],
        };
    }

    public function save(): void
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|regex:/^[a-z0-9-]+$/',
            'uploadLogo' => 'nullable|image|mimes:png,jpg,jpeg,gif,webp,svg|max:5120',
            'uploadBackground' => 'nullable|image|mimes:png,jpg,jpeg,gif,webp|max:5120',
            'uploadPhoto' => 'nullable|image|mimes:png,jpg,jpeg,gif,webp|max:5120',
        ]);

        // Check slug uniqueness within organization
        $slugQuery = Vcard::where('organization_id', $this->organization->id)
            ->where('slug', $this->slug);
        if ($this->vcard) {
            $slugQuery->where('id', '!=', $this->vcard->id);
        }
        if ($slugQuery->exists()) {
            $this->addError('slug', 'Ce slug est déjà utilisé dans cette organisation.');
            return;
        }

        $storagePath = $this->organization->storagePath('vcards');
        $mediaPaths = $this->vcard ? ($this->vcard->media_paths ?? []) : [];

        // Handle file uploads/deletions
        foreach (['logo', 'background', 'photo'] as $type) {
            $uploadProp = 'upload' . ucfirst($type);
            $removeProp = 'remove' . ucfirst($type === 'background' ? 'Bg' : ucfirst($type));

            if ($this->$removeProp && !empty($mediaPaths[$type])) {
                \Storage::disk('public')->delete($mediaPaths[$type]);
                $mediaPaths[$type] = null;
            }

            if ($this->$uploadProp) {
                if (!empty($mediaPaths[$type])) {
                    \Storage::disk('public')->delete($mediaPaths[$type]);
                }
                $mediaPaths[$type] = $this->$uploadProp->store($storagePath, 'public');
            }
        }

        $fullName = trim($this->first_name . ' ' . $this->last_name);

        $data = [
            'name' => $this->name,
            'slug' => $this->slug,
            'show_vcard_button' => $this->show_vcard_button,
            'is_published' => $this->is_published,
            'identity' => [
                'first_name' => $this->first_name,
                'last_name' => $this->last_name,
                'full_name' => $fullName,
                'show_name' => $this->show_name,
                'show_photo' => $this->show_photo,
            ],
            'contact' => [
                'phone' => $this->phone,
                'email' => $this->email,
                'address' => $this->address,
                'maps_url' => $this->maps_url,
                'reservation_url' => $this->reservation_url,
                'reservation_text' => $this->reservation_text ?: 'Réserver',
            ],
            'design' => [
                'color_bg' => $this->color_bg,
                'color_card' => $this->color_card,
                'color_text' => $this->color_text,
                'color_btn' => $this->color_btn,
                'font_style' => $this->font_style,
            ],
            'social_links' => array_values(array_filter($this->social_links, fn($l) => !empty($l['url']))),
            'extra_buttons' => array_values(array_filter($this->extra_buttons, fn($b) => !empty($b['text']))),
            'media_paths' => $mediaPaths,
        ];

        // Generate VCF file
        $data['vcard_file_path'] = $this->generateVcf($fullName, $mediaPaths, $storagePath);

        if ($this->vcard) {
            $this->authorize('update', $this->vcard);
            // Delete old vcf if path changed
            if ($this->vcard->vcard_file_path && $this->vcard->vcard_file_path !== $data['vcard_file_path']) {
                \Storage::disk('public')->delete($this->vcard->vcard_file_path);
            }
            $this->vcard->update($data);
            session()->flash('success', 'VCard mise à jour.');
        } else {
            $this->authorize('create', [Vcard::class, $this->organization]);
            $data['organization_id'] = $this->organization->id;
            $data['created_by'] = auth()->id();
            Vcard::create($data);
            session()->flash('success', 'VCard créée.');
        }

        $this->redirect(route('org.vcards.index', $this->organization), navigate: true);
    }

    /**
     * Generate the .vcf file and store it.
     */
    private function generateVcf(string $fullName, array $mediaPaths, string $storagePath): string
    {
        $vcf = "BEGIN:VCARD\r\n";
        $vcf .= "VERSION:3.0\r\n";
        $vcf .= "N:{$this->last_name};{$this->first_name};;;\r\n";
        $vcf .= "FN:{$fullName}\r\n";
        $vcf .= "ORG:{$fullName}\r\n";

        // Embed photo in vCard (prefer contact photo, fallback to logo)
        $photoPath = $mediaPaths['photo'] ?? $mediaPaths['logo'] ?? null;
        if ($photoPath && \Storage::disk('public')->exists($photoPath)) {
            $ext = strtoupper(pathinfo($photoPath, PATHINFO_EXTENSION));
            if ($ext === 'JPG') $ext = 'JPEG';
            $b64 = base64_encode(\Storage::disk('public')->get($photoPath));
            $vcf .= "PHOTO;ENCODING=b;TYPE={$ext}:{$b64}\r\n";
        }

        if ($this->phone) $vcf .= "TEL;TYPE=WORK,VOICE:{$this->phone}\r\n";
        if ($this->email) $vcf .= "EMAIL;TYPE=WORK:{$this->email}\r\n";
        if ($this->reservation_url) $vcf .= "URL:{$this->reservation_url}\r\n";
        if ($this->address) {
            $addr = str_replace(["\r", "\n"], ", ", $this->address);
            $vcf .= "ADR;TYPE=WORK:;;{$addr};;;;\r\n";
        }
        $vcf .= "END:VCARD\r\n";

        $filePath = "{$storagePath}/{$this->slug}/contact.vcf";
        \Storage::disk('public')->put($filePath, $vcf);

        return $filePath;
    }

    public function updatedSlug(): void
    {
        $this->slug = Str::slug($this->slug);
    }

    public function render()
    {
        return view('livewire.vcard.form', [
            'fontPresets' => self::FONT_PRESETS,
        ]);
    }
}
