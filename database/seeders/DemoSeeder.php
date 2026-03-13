<?php

namespace Database\Seeders;

use App\Models\Organization;
use App\Models\QrCode;
use App\Models\Signature;
use App\Models\User;
use App\Models\Vcard;
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        $admin = User::create([
            'name' => 'Admin Voilà Voilà',
            'email' => 'admin@voilavoila.tv',
            'password' => bcrypt('voilavoila'),
            'email_verified_at' => now(),
        ]);

        // Organization
        $org = Organization::create([
            'name' => 'Voilà Voilà',
            'slug' => 'voila-voila',
            'owner_id' => $admin->id,
        ]);

        // Attach admin as owner
        $org->members()->attach($admin->id, [
            'role' => 'owner',
            'accepted_at' => now(),
        ]);

        // Demo QR Code
        QrCode::create([
            'organization_id' => $org->id,
            'name' => 'Site Voilà Voilà',
            'short_code' => 'vv01',
            'target_url' => 'https://voilavoila.tv',
            'design' => [
                'color' => '#000000',
                'bg' => '#ffffff',
                'style' => 'rounded',
                'transparent' => false,
                'logoSize' => 0.3,
            ],
            'created_by' => $admin->id,
        ]);

        QrCode::create([
            'organization_id' => $org->id,
            'name' => 'Instagram',
            'short_code' => 'vv02',
            'target_url' => 'https://instagram.com/voilavoila',
            'design' => [
                'color' => '#E1306C',
                'bg' => '#ffffff',
                'style' => 'dots',
                'transparent' => false,
                'logoSize' => 0.3,
            ],
            'created_by' => $admin->id,
        ]);

        // Demo Signature
        Signature::create([
            'organization_id' => $org->id,
            'name' => 'Signature principale',
            'template' => 'classic',
            'identity' => [
                'name' => 'Jean Dupont',
                'job' => 'Directeur créatif',
                'tagline' => "Agence de communication\nMarseille",
            ],
            'contact' => [
                'email' => 'jean@voilavoila.tv',
                'phone' => '06 12 34 56 78',
                'address' => '12 rue de la République, 13001 Marseille',
                'company' => 'Voilà Voilà',
                'website' => 'https://voilavoila.tv',
            ],
            'style' => [
                'primaryColor' => '#000000',
                'fontSize' => 14,
                'logoWidth' => 100,
                'showBorder' => true,
            ],
            'social_links' => [
                ['type' => 'linkedin', 'url' => 'https://linkedin.com/company/voilavoila'],
                ['type' => 'instagram', 'url' => 'https://instagram.com/voilavoila'],
            ],
            'created_by' => $admin->id,
        ]);

        // Demo VCard
        Vcard::create([
            'organization_id' => $org->id,
            'name' => 'Fiche Jean Dupont',
            'slug' => 'jean-dupont',
            'identity' => [
                'first_name' => 'Jean',
                'last_name' => 'Dupont',
                'full_name' => 'Jean Dupont',
                'show_name' => true,
                'show_photo' => true,
            ],
            'contact' => [
                'phone' => '06 12 34 56 78',
                'email' => 'jean@voilavoila.tv',
                'address' => '12 rue de la République, 13001 Marseille',
                'maps_url' => 'https://maps.google.com/?q=12+rue+de+la+Republique+Marseille',
                'reservation_url' => 'https://calendly.com/voilavoila',
                'reservation_text' => 'Prendre rendez-vous',
            ],
            'design' => [
                'color_bg' => '#f3f4f6',
                'color_card' => '#ffffff',
                'color_text' => '#1f2937',
                'color_btn' => '#000000',
                'font_style' => 'Inter',
            ],
            'social_links' => [
                ['type' => 'linkedin', 'url' => 'https://linkedin.com/in/jeandupont'],
                ['type' => 'instagram', 'url' => 'https://instagram.com/voilavoila'],
            ],
            'extra_buttons' => [
                ['text' => 'Notre site', 'url' => 'https://voilavoila.tv'],
            ],
            'created_by' => $admin->id,
        ]);
    }
}
