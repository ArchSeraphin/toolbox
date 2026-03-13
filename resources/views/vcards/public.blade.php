@php
    $identity = $vcard->identity ?? [];
    $contact = $vcard->contact ?? [];
    $design = $vcard->design ?? [];
    $media = $vcard->media_paths ?? [];
    $socialLinks = $vcard->social_links ?? [];
    $extraButtons = $vcard->extra_buttons ?? [];

    $fullName = $identity['full_name'] ?? '';
    $showName = $identity['show_name'] ?? true;
    $showPhoto = $identity['show_photo'] ?? true;

    $colorBg = $design['color_bg'] ?? '#f3f4f6';
    $colorCard = $design['color_card'] ?? '#ffffff';
    $colorText = $design['color_text'] ?? '#1f2937';
    $colorBtn = $design['color_btn'] ?? '#000000';
    $fontStyle = $design['font_style'] ?? 'modern';

    $fontPresets = \App\Livewire\Vcard\Form::FONT_PRESETS;
    $preset = $fontPresets[$fontStyle] ?? $fontPresets['modern'];

    $logoUrl = !empty($media['logo']) ? Storage::url($media['logo']) : null;
    $photoUrl = !empty($media['photo']) ? Storage::url($media['photo']) : null;
    $bgUrl = !empty($media['background']) ? Storage::url($media['background']) : null;

    $socialIcons = [
        'instagram' => 'fa-brands fa-instagram',
        'facebook' => 'fa-brands fa-facebook-f',
        'tiktok' => 'fa-brands fa-tiktok',
        'youtube' => 'fa-brands fa-youtube',
        'linkedin' => 'fa-brands fa-linkedin-in',
        'twitter' => 'fa-brands fa-x-twitter',
        'whatsapp' => 'fa-brands fa-whatsapp',
        'snapchat' => 'fa-brands fa-snapchat',
        'spotify' => 'fa-brands fa-spotify',
        'website' => 'fa-solid fa-globe',
    ];
@endphp
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $fullName ?: $vcard->name }}</title>
    <meta name="description" content="Fiche de contact de {{ $fullName }}">

    {{-- Open Graph --}}
    <meta property="og:title" content="{{ $fullName ?: $vcard->name }}">
    <meta property="og:type" content="profile">
    @if($photoUrl)
        <meta property="og:image" content="{{ url($photoUrl) }}">
    @elseif($logoUrl)
        <meta property="og:image" content="{{ url($logoUrl) }}">
    @endif
    <meta property="og:url" content="{{ $vcard->public_url }}">

    <link rel="stylesheet" href="{{ $preset['link'] }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --bg-page: {{ $colorBg }};
            --bg-card: {{ $colorCard }};
            --text-main: {{ $colorText }};
            --bg-btn: {{ $colorBtn }};
            --font-title: {{ $preset['title'] }};
            --font-body: {{ $preset['body'] }};
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: var(--font-body), sans-serif;
            display: flex; justify-content: center; align-items: center;
            min-height: 100vh; padding: 20px; position: relative; overflow-x: hidden;
            background-color: var(--bg-page); color: var(--text-main);
        }

        body::before {
            content: ""; position: fixed; top: -10px; left: -10px;
            width: calc(100% + 20px); height: calc(100% + 20px);
            @if($bgUrl)
            background-image: url('{{ $bgUrl }}');
            @endif
            background-size: cover; background-position: center; z-index: -1;
        }

        .card {
            background-color: var(--bg-card); color: var(--text-main);
            width: 100%; max-width: 420px;
            padding: 50px 30px 30px 30px; border-radius: 35px;
            box-shadow: 0 25px 60px rgba(0,0,0,0.15);
            text-align: center; border: 1px solid rgba(255,255,255,0.05);
            backdrop-filter: blur(10px);
            display: flex; flex-direction: column; align-items: center; gap: 20px;
        }

        .profile-pic {
            width: 110px; height: 110px;
            border-radius: 50%; object-fit: cover;
            border: 4px solid var(--bg-btn);
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
            margin-bottom: 5px;
        }

        .logo-img {
            max-width: 180px; width: 100%; height: auto;
            display: block; filter: drop-shadow(0 5px 15px rgba(0,0,0,0.2));
            margin-bottom: 5px;
        }

        .logo-text {
            font-family: var(--font-title);
            font-size: 2.2rem; line-height: 1.1; font-weight: bold;
            margin-bottom: 5px; color: inherit;
        }

        .divider { height: 1px; background: var(--bg-btn); width: 40%; opacity: 0.5; margin: 10px 0; }

        .info-group { width: 100%; }
        .label {
            display: block; font-size: 0.65rem; text-transform: uppercase;
            opacity: 0.7; margin-bottom: 4px; letter-spacing: 2px;
            font-weight: 700; font-family: var(--font-body);
        }

        .address-link { text-decoration: none; color: inherit; display: block; transition: color 0.3s ease; }
        .address-link:hover { color: var(--bg-btn); }
        .address-text { font-family: inherit; font-size: 1.1rem; line-height: 1.5; font-style: normal; }

        .info-link {
            font-family: var(--font-title); font-size: 1.4rem;
            color: inherit; text-decoration: none; line-height: 1.2;
            transition: color 0.3s ease;
        }
        .info-link:hover { color: var(--bg-btn); }

        .btn-map {
            display: block; width: 100%; padding: 18px;
            background-color: var(--bg-btn); color: var(--bg-card);
            text-decoration: none; text-transform: uppercase; font-weight: 800;
            border-radius: 50px; transition: transform 0.2s, box-shadow 0.2s, filter 0.2s;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1); font-size: 0.85rem; letter-spacing: 1.5px;
            font-family: var(--font-body);
        }
        .btn-map:hover { transform: translateY(-3px); filter: brightness(1.1); box-shadow: 0 15px 30px rgba(0,0,0,0.2); }

        .btn-save {
            display: block; width: 100%; padding: 14px;
            background-color: transparent;
            border: 2px solid var(--bg-btn);
            color: var(--text-main);
            text-decoration: none; text-transform: uppercase; font-weight: 700;
            border-radius: 50px;
            transition: all 0.3s ease;
            font-size: 0.75rem; letter-spacing: 1px;
            font-family: var(--font-body);
            margin-top: 20px;
        }
        .btn-save:hover { background-color: var(--bg-btn); color: var(--bg-card); transform: translateY(-2px); }

        .social-container { display: flex; justify-content: center; gap: 25px; margin-top: 10px; }
        .social-icon { font-size: 1.8rem; color: var(--text-main); transition: color 0.3s ease, transform 0.3s; opacity: 0.9; }
        .social-icon:hover { color: var(--bg-btn); transform: scale(1.1); opacity: 1; }

        .footer-vv { margin-top: 20px; font-size: 0.65rem; opacity: 0.5; letter-spacing: 1px; text-transform: uppercase; }
        .footer-vv a { color: inherit; text-decoration: none; font-weight: bold; border-bottom: 1px dotted rgba(255,255,255,0.3); transition: color 0.3s ease, border-color 0.3s ease; }
        .footer-vv a:hover { color: var(--bg-btn); border-color: var(--bg-btn); opacity: 1; }
    </style>
</head>
<body>
    <div class="card">

        {{-- Profile photo --}}
        @if($showPhoto && $photoUrl)
            <img src="{{ $photoUrl }}" alt="{{ $fullName }}" class="profile-pic">
        @endif

        {{-- Logo --}}
        @if($logoUrl)
            <img src="{{ $logoUrl }}" alt="{{ $fullName }}" class="logo-img">
        @elseif($showName && $fullName)
            <div class="logo-text">{{ $fullName }}</div>
        @endif

        {{-- Name (if logo exists and showName) --}}
        @if($logoUrl && $showName && $fullName)
            <div class="logo-text" style="font-size: 1.6rem;">{{ $fullName }}</div>
        @endif

        <div class="divider"></div>

        {{-- Phone --}}
        @if(!empty($contact['phone']))
            <div class="info-group">
                <span class="label">Téléphone</span>
                <a href="tel:{{ $contact['phone'] }}" class="info-link">{{ $contact['phone'] }}</a>
            </div>
        @endif

        {{-- Email --}}
        @if(!empty($contact['email']))
            <div class="info-group">
                <span class="label">Email</span>
                <a href="mailto:{{ $contact['email'] }}" class="info-link" style="font-size: 1.1rem;">{{ $contact['email'] }}</a>
            </div>
        @endif

        {{-- Address --}}
        @if(!empty($contact['address']))
            <div class="info-group">
                <span class="label">Adresse</span>
                @if(!empty($contact['maps_url']))
                    <a href="{{ $contact['maps_url'] }}" target="_blank" class="address-link">
                        <address class="address-text">{!! nl2br(e($contact['address'])) !!}</address>
                    </a>
                @else
                    <address class="address-text">{!! nl2br(e($contact['address'])) !!}</address>
                @endif
            </div>
        @endif

        {{-- Reservation button --}}
        @if(!empty($contact['reservation_url']))
            <a href="{{ $contact['reservation_url'] }}" target="_blank" class="btn-map">
                {{ $contact['reservation_text'] ?? 'Réserver' }}
            </a>
        @endif

        {{-- Social icons --}}
        @if(!empty($socialLinks))
            <div class="social-container">
                @foreach($socialLinks as $link)
                    @if(!empty($link['url']))
                        <a href="{{ $link['url'] }}" target="_blank" class="social-icon">
                            <i class="{{ $socialIcons[$link['type']] ?? 'fa-solid fa-link' }}"></i>
                        </a>
                    @endif
                @endforeach
            </div>
        @endif

        {{-- Extra buttons --}}
        @foreach($extraButtons as $btn)
            @if(!empty($btn['text']))
                <a href="{{ $btn['url'] ?? '#' }}" target="_blank" class="btn-map">
                    {{ $btn['text'] }}
                </a>
            @endif
        @endforeach

        {{-- VCard download button --}}
        @if($vcard->show_vcard_button && $vcard->vcard_file_path)
            <a href="{{ Storage::url($vcard->vcard_file_path) }}" download="contact.vcf" class="btn-save">
                <i class="fa-solid fa-address-card" style="margin-right: 8px;"></i>Ajouter aux contacts
            </a>
        @endif

        <div class="footer-vv">Powered by <a href="https://voilavoila.tv/" target="_blank">Voilà Voilà</a></div>
    </div>
</body>
</html>
