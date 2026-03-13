<?php
session_start();
$mot_de_passe_secret = "voilavoila"; 

// --- 1. SÉCURITÉ ---
if (isset($_POST['login_pass'])) {
    if ($_POST['login_pass'] === $mot_de_passe_secret) { $_SESSION['est_admin'] = true; } 
    else { $erreur_login = "Mot de passe incorrect."; }
}
if (isset($_GET['logout'])) { session_destroy(); header("Location: index.php"); exit; }
if (!isset($_SESSION['est_admin']) || $_SESSION['est_admin'] !== true) {
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion VCard</title>
    <link rel="icon" type="image/webp" href="voilavoila-favicon.webp">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #f3f4f6; display: flex; align-items: center; justify-content: center; height: 100vh; margin: 0; padding: 20px; }
        .login-box { background: white; padding: 40px 30px; border-radius: 16px; box-shadow: 0 10px 30px rgba(0,0,0,0.06); width: 100%; max-width: 400px; text-align: center; }
        .logo { max-width: 160px; height: auto; margin-bottom: 25px; }
        h2 { margin: 0 0 25px 0; color: #111827; font-size: 22px; font-weight: 700; letter-spacing: -0.5px; }
        input { width: 100%; padding: 14px; margin-bottom: 20px; border: 2px solid #e5e7eb; border-radius: 8px; font-size: 16px; transition: border 0.2s; outline: none; }
        input:focus { border-color: #000; }
        button { background: #000; color: white; width: 100%; padding: 14px; border: none; border-radius: 8px; font-weight: 600; font-size: 16px; cursor: pointer; transition: transform 0.1s, opacity 0.2s; }
        button:hover { opacity: 0.9; }
        button:active { transform: scale(0.98); }
        .error { background: #fee2e2; color: #991b1b; padding: 12px; border-radius: 8px; font-size: 14px; margin-bottom: 20px; text-align: left; }
    </style>
</head>
<body>
    <div class="login-box">
        <img src="voilavoila-logo.webp" alt="Voilà Voilà" class="logo">
        <h2>VCard Manager</h2>
        <?php if(isset($erreur_login)) echo "<div class='error'>$erreur_login</div>"; ?>
        <form method="POST">
            <input type="password" name="login_pass" placeholder="Mot de passe" required autofocus>
            <button type="submit">Se connecter</button>
        </form>
    </div>
</body>
</html>
<?php exit(); }

// --- CONFIG ---
$dossier_racine = ""; 
$protocol = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? "https" : "http";
$url_base_js = $protocol . "://" . $_SERVER['HTTP_HOST'] . "/";

// --- 2. LISTING ---
$clients_existants = [];
$dirs = glob($dossier_racine . '*', GLOB_ONLYDIR);
if ($dirs) {
    foreach($dirs as $dir) {
        $nom_dossier = basename($dir);
        if(in_array($nom_dossier, ["admin", "stats", "cgi-bin"])) continue;
        if(file_exists($dir . '/data.json')) {
            $data_client = json_decode(file_get_contents($dir . '/data.json'), true);
            $nom_affiche = isset($data_client['nom_complet']) ? $data_client['nom_complet'] : ($data_client['nom'] ?? $nom_dossier);
            $clients_existants[] = ['slug' => $nom_dossier, 'nom' => $nom_affiche];
        }
    }
}

// --- 3. API LOAD & ACTION ZIP ---
if (isset($_GET['action'])) {
    
    // ACTION: CHARGER DONNÉES
    if ($_GET['action'] === 'load_data' && isset($_GET['slug'])) {
        ob_clean(); header('Content-Type: application/json');
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $_GET['slug'])));
        $json_file = $dossier_racine . $slug . "/data.json";
        echo file_exists($json_file) ? file_get_contents($json_file) : json_encode(["status" => "new"]);
        exit;
    }

    // ACTION: TÉLÉCHARGER ZIP
    if ($_GET['action'] === 'download_zip' && isset($_GET['slug'])) {
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $_GET['slug'])));
        $target_dir = $dossier_racine . $slug . "/";

        if (file_exists($target_dir) && is_dir($target_dir)) {
            $zipname = "backup-" . $slug . ".zip";
            $zip = new ZipArchive;
            $tmp_file = tempnam(sys_get_temp_dir(), 'zip');
            
            if ($zip->open($tmp_file, ZipArchive::CREATE) === TRUE) {
                if ($handle = opendir($target_dir)) {
                    while (false !== ($entry = readdir($handle))) {
                        if ($entry != "." && $entry != "..") {
                            $zip->addFile($target_dir . $entry, $entry);
                        }
                    }
                    closedir($handle);
                }
                $zip->close();

                header('Content-Type: application/zip');
                header('Content-disposition: attachment; filename='.$zipname);
                header('Content-Length: ' . filesize($tmp_file));
                readfile($tmp_file);
                unlink($tmp_file); 
                exit;
            } else {
                echo "Erreur lors de la création du ZIP."; exit;
            }
        } else {
            echo "Dossier introuvable."; exit;
        }
    }
}

// --- 4. SAUVEGARDE ---
$message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $_POST['slug'])));
    
    if(empty($slug)) {
        $message = "<div class='msg error'>❌ URL manquante.</div>";
    } else {
        $target_dir = $dossier_racine . $slug . "/";
        if (!file_exists($target_dir)) { mkdir($target_dir, 0755, true); }

        $nom_logo = $_POST['old_logo'] ?? ""; 
        $nom_fond = $_POST['old_fond'] ?? "";
        $nom_photo_contact = $_POST['old_photo_contact'] ?? "";
        
        if(isset($_FILES['logo']) && $_FILES['logo']['error'] == 0) {
            $ext = pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION);
            $nom_logo = "logo_" . time() . "." . $ext;
            move_uploaded_file($_FILES['logo']['tmp_name'], $target_dir . $nom_logo);
        }
        if(isset($_FILES['fond']) && $_FILES['fond']['error'] == 0) {
            $ext = pathinfo($_FILES['fond']['name'], PATHINFO_EXTENSION);
            $nom_fond = "bg_" . time() . "." . $ext;
            move_uploaded_file($_FILES['fond']['tmp_name'], $target_dir . $nom_fond);
        }
        if(isset($_FILES['photo_contact']) && $_FILES['photo_contact']['error'] == 0) {
            $ext = pathinfo($_FILES['photo_contact']['name'], PATHINFO_EXTENSION);
            $nom_photo_contact = "photo_" . time() . "." . $ext;
            move_uploaded_file($_FILES['photo_contact']['tmp_name'], $target_dir . $nom_photo_contact);
        }

        $prenom = trim($_POST['prenom']);
        $nom = trim($_POST['nom']);
        $nom_complet = $prenom . " " . $nom;

        $data_to_save = $_POST;
        $data_to_save['nom_complet'] = $nom_complet;
        $data_to_save['saved_logo'] = $nom_logo;
        $data_to_save['saved_fond'] = $nom_fond;
        $data_to_save['saved_photo_contact'] = $nom_photo_contact;
        
        $data_to_save['show_name'] = isset($_POST['show_name']) ? 1 : 0;
        $data_to_save['show_vcard'] = isset($_POST['show_vcard']) ? 1 : 0;
        $data_to_save['show_photo'] = isset($_POST['show_photo']) ? 1 : 0;
        
        unset($data_to_save['login_pass']);
        file_put_contents($target_dir . "data.json", json_encode($data_to_save, JSON_PRETTY_PRINT));

        $vcf  = "BEGIN:VCARD\r\n";
        $vcf .= "VERSION:3.0\r\n";
        $vcf .= "N:" . $nom . ";" . $prenom . ";;;\r\n";
        $vcf .= "FN:" . $nom_complet . "\r\n";
        $vcf .= "ORG:" . $nom_complet . "\r\n";
        
        if (!empty($nom_photo_contact) && file_exists($target_dir . $nom_photo_contact)) {
            $path_img = $target_dir . $nom_photo_contact;
            $type_img = strtoupper(pathinfo($path_img, PATHINFO_EXTENSION));
            if($type_img == 'JPG') $type_img = 'JPEG';
            $b64image = base64_encode(file_get_contents($path_img));
            $b64image = str_replace("\n", "", $b64image);
            $vcf .= "PHOTO;ENCODING=b;TYPE=" . $type_img . ":" . $b64image . "\r\n";
        } else {
            if (!empty($nom_logo) && file_exists($target_dir . $nom_logo)) {
                $path_img = $target_dir . $nom_logo;
                $type_img = strtoupper(pathinfo($path_img, PATHINFO_EXTENSION));
                if($type_img == 'JPG') $type_img = 'JPEG';
                $b64image = base64_encode(file_get_contents($path_img));
                $b64image = str_replace("\n", "", $b64image);
                $vcf .= "PHOTO;ENCODING=b;TYPE=" . $type_img . ":" . $b64image . "\r\n";
            }
        }

        if(!empty($_POST['tel'])) { $vcf .= "TEL;TYPE=WORK,VOICE:" . $_POST['tel'] . "\r\n"; }
        if(!empty($_POST['email'])) { $vcf .= "EMAIL;TYPE=WORK:" . $_POST['email'] . "\r\n"; }
        if(!empty($_POST['url_resa'])) { $vcf .= "URL:" . $_POST['url_resa'] . "\r\n"; }
        if(!empty($_POST['adresse'])) {
            $adr_clean = str_replace(["\r", "\n"], ", ", $_POST['adresse']);
            $vcf .= "ADR;TYPE=WORK:;;" . $adr_clean . ";;;;\r\n";
        }
        $vcf .= "END:VCARD\r\n";
        file_put_contents($target_dir . "contact.vcf", $vcf);

        $photo_html = "";
        if(!empty($nom_photo_contact) && isset($_POST['show_photo'])) {
            $photo_html = '<img src="'.$nom_photo_contact.'" class="profile-pic">';
        }

        $logo_area_html = "";
        if(!empty($nom_logo)) {
            $logo_area_html .= '<img src="'.$nom_logo.'" class="logo-img">';
        }
        if(isset($_POST['show_name'])) {
            $logo_area_html .= '<div class="logo-text">'.$nom_complet.'</div>';
        }

        $contenu_html = "";
        if(!empty($_POST['url_resa'])) {
            $txt_resa = !empty($_POST['txt_resa']) ? $_POST['txt_resa'] : "Réserver";
            $contenu_html .= '<a href="'.$_POST['url_resa'].'" target="_blank" class="btn-map">'.$txt_resa.'</a>';
            $contenu_html .= '<div class="divider"></div>';
        }

        if(!empty($_POST['tel'])) {
            $tel_clean = str_replace([' ', '.', '-'], '', $_POST['tel']);
            $contenu_html .= '<div class="info-group"><span class="label">Téléphone</span><a href="tel:'.$tel_clean.'" class="info-link">'.$_POST['tel'].'</a></div>';
        }
        if(!empty($_POST['email'])) {
            $contenu_html .= '<div class="info-group"><span class="label">Email</span><a href="mailto:'.$_POST['email'].'" class="info-link" style="font-size:1rem;">'.$_POST['email'].'</a></div>';
        }
        if(!empty($_POST['adresse'])) {
            $maps_link = !empty($_POST['url_maps']) ? $_POST['url_maps'] : "#";
            $contenu_html .= '<div class="info-group"><span class="label">Adresse</span><a href="'.$maps_link.'" target="_blank" class="address-link"><p class="address-text">'.nl2br($_POST['adresse']).'</p></a></div>';
        }

        $icones_sociales = "";
        if(!empty($_POST['url_insta']) || !empty($_POST['url_fb']) || !empty($_POST['url_linkedin']) || !empty($_POST['url_youtube']) || !empty($_POST['url_x'])) {
            $icones_sociales .= '<div class="social-container">';
            if(!empty($_POST['url_insta'])) { $icones_sociales .= '<a href="'.$_POST['url_insta'].'" target="_blank" class="social-icon"><i class="fa-brands fa-instagram"></i></a>'; }
            if(!empty($_POST['url_fb'])) { $icones_sociales .= '<a href="'.$_POST['url_fb'].'" target="_blank" class="social-icon"><i class="fa-brands fa-facebook-f"></i></a>'; }
            if(!empty($_POST['url_linkedin'])) { $icones_sociales .= '<a href="'.$_POST['url_linkedin'].'" target="_blank" class="social-icon"><i class="fa-brands fa-linkedin-in"></i></a>'; }
            if(!empty($_POST['url_youtube'])) { $icones_sociales .= '<a href="'.$_POST['url_youtube'].'" target="_blank" class="social-icon"><i class="fa-brands fa-youtube"></i></a>'; }
            if(!empty($_POST['url_x'])) { $icones_sociales .= '<a href="'.$_POST['url_x'].'" target="_blank" class="social-icon"><i class="fa-brands fa-x-twitter"></i></a>'; }
            $icones_sociales .= '</div>';
            if(!empty($_POST['btn1_txt'])) { $icones_sociales .= '<div class="divider"></div>'; }
        }

        $boutons_extras = "";
        for ($i=1; $i<=3; $i++) {
            if(!empty($_POST['btn'.$i.'_txt'])) {
                $boutons_extras .= '<a href="'.$_POST['btn'.$i.'_url'].'" target="_blank" class="btn-map">'.$_POST['btn'.$i.'_txt'].'</a>';
            }
        }

        $btn_vcard_html = "";
        if(isset($_POST['show_vcard'])) {
            $btn_vcard_html = '<a href="contact.vcf" class="btn-save"><i class="fa-solid fa-address-book"></i> Ajouter aux contacts</a>';
        }

        $font_selection = $_POST['font_style'] ?? "";
        $font_parts = explode('|', $font_selection);
        $font_link = isset($font_parts[0]) ? '<link href="'.$font_parts[0].'" rel="stylesheet">' : '';
        $font_family_title = isset($font_parts[1]) ? $font_parts[1] : 'sans-serif';
        $font_family_body = isset($font_parts[2]) ? $font_parts[2] : 'sans-serif';

        $html = file_get_contents('template.html');
        $vars = [
            '{{NOM_CLIENT}}' => $nom_complet,
            '{{COULEUR_FOND}}' => $_POST['color_bg'],
            '{{COULEUR_CARTE}}' => $_POST['color_card'],
            '{{COULEUR_TEXTE}}' => $_POST['color_text'],
            '{{COULEUR_BOUTON}}' => $_POST['color_btn'],
            '{{FONT_LINK}}' => $font_link,
            '{{FONT_FAMILY_TITLE}}' => $font_family_title,
            '{{FONT_FAMILY_BODY}}' => $font_family_body,
            '{{IMAGE_FOND}}' => $nom_fond,
            '{{PHOTO_CONTACT}}' => $photo_html,
            '{{LOGO_AREA}}' => $logo_area_html,
            '{{CONTENU_HTML}}' => $contenu_html,
            '{{ICONES_SOCIALES}}' => $icones_sociales,
            '{{BOUTONS_EXTRAS}}' => $boutons_extras,
            '{{BOUTON_VCARD}}' => $btn_vcard_html
        ];
        
        $html = str_replace(array_keys($vars), array_values($vars), $html);
        file_put_contents($target_dir . "index.html", $html);
        header("Location: index.php?success=" . $slug);
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VCard Manager</title>
    <link rel="icon" type="image/webp" href="voilavoila-favicon.webp">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body{font-family:'Inter',sans-serif;background:#f3f4f6;color:#1f2937;margin:0;display:flex;height:100vh;overflow:hidden}
        *{box-sizing:border-box}
        .sidebar{width:360px;background:white;border-right:1px solid #e5e7eb;display:flex;flex-direction:column;height:100%;z-index:10}
        .main-content{flex:1;display:flex;flex-direction:column;height:100%}
        .work-area{flex:1;display:flex;overflow:hidden}
        .sidebar-header{padding:25px 20px;border-bottom:1px solid #f3f4f6;display:flex;align-items:center;gap:10px}
        .sidebar-header img{height:30px}
        .client-list{flex:1;overflow-y:auto;padding:10px}
        .client-item{padding:12px 15px;margin-bottom:5px;border-radius:8px;cursor:pointer;display:flex;flex-direction:column}
        .client-item:hover{background:#f9fafb}
        .client-item.active{background:#e0f2fe;color:#0369a1}
        .new-btn{display:block;margin:20px;padding:12px;background:#000;color:white;border-radius:8px;text-align:center;text-decoration:none;font-weight:600}
        .form-scroller{flex:1;overflow-y:auto;padding:30px;max-width:800px;margin:0 auto;width:100%}
        .card{background:white;padding:30px;border-radius:12px;box-shadow:0 4px 6px -1px rgba(0,0,0,0.1);margin-bottom:30px;position:relative;}
        h2{margin-top:0;font-size:18px;border-bottom:1px solid #f3f4f6;padding-bottom:15px}
        label{display:block;margin-bottom:6px;font-weight:500;font-size:13px}
        input:not([type=checkbox]),textarea,select{width:100%;padding:10px;border:1px solid #d1d5db;border-radius:6px;margin-bottom:15px}
        .row{display:flex;gap:20px}.col{flex:1}
        input[type="color"]{height:40px;padding:2px;background:white}
        .save-btn{background:#000;color:white;border:none;padding:15px;border-radius:8px;font-weight:600;width:100%;cursor:pointer}
        .preview-pane{width:400px;background:#f9fafb;border-left:1px solid #e5e7eb;display:flex;flex-direction:column;align-items:center;justify-content:center;padding:20px}
        .phone-mockup{width:320px;height:650px;border:12px solid #1f2937;border-radius:40px;background:#fff;overflow:hidden;position:relative;box-shadow:0 20px 50px rgba(0,0,0,0.15)}
        .phone-mockup::before{content:'';position:absolute;top:0;left:50%;transform:translateX(-50%);width:120px;height:25px;background:#1f2937;border-radius:0 0 14px 14px;z-index:100}
        .p-content{width:100%;height:100%;overflow-y:auto;position:relative;display:flex;flex-direction:column;align-items:center;padding:20px;background-color:var(--p-bg);font-family:var(--p-font-body)}
        .p-bg-img{position:absolute;top:0;left:0;width:100%;height:100%;background-size:cover;background-position:center;z-index:0}
        .p-card{position:relative;z-index:1;width:100%;background-color:var(--p-card);color:var(--p-text);padding:40px 15px 30px 15px;border-radius:25px;text-align:center;box-shadow:0 10px 30px rgba(0,0,0,0.1);margin-top:40px;display:flex;flex-direction:column;gap:15px;align-items:center}
        .p-btn{width:100%;padding:12px;border-radius:50px;background-color:var(--p-btn);color:var(--p-card);font-weight:800;font-size:11px;text-transform:uppercase}
        .p-divider{height:1px;background:var(--p-btn);opacity:0.5;width:40%;margin:5px auto}
        .hide{display:none!important}
        .alert{padding:15px;border-radius:8px;margin-bottom:20px}
        .alert.success{background:#dcfce7;color:#166534}
        .alert.error{background:#fee2e2;color:#991b1b}
        .p-logo-text { font-family: var(--p-font-title); font-size: 24px; font-weight: bold; line-height: 1.1; margin-bottom: 5px; }
        .copy-url-box { margin-top: 5px; font-size: 12px; color: #6b7280; display: flex; align-items: center; gap: 5px; background: #f3f4f6; padding: 5px 10px; border-radius: 4px; display:none; }
        .checkbox-wrapper { display: flex; align-items: center; gap: 10px; margin-bottom: 15px; }
        .checkbox-wrapper input { width: auto; margin: 0; }
        .checkbox-wrapper label { margin: 0; font-weight: normal; font-size: 14px; cursor: pointer; }
        .p-btn-save {
            display: block; width: 100%; padding: 12px; border-radius: 50px;
            background-color: transparent; border: 1px solid var(--p-btn); 
            color: var(--p-text); text-decoration: none; text-transform: uppercase; font-weight: bold; font-size: 0.7rem; 
            font-family: var(--p-font-body); opacity: 0.8; margin-top: 20px;
        }
        .p-profile-pic {
            width: 100px; height: 100px; border-radius: 50%; object-fit: cover;
            border: 3px solid var(--p-btn); box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-bottom: 10px;
        }
        /* BOUTON ZIP */
        .zip-btn {
            display: inline-block; padding: 6px 12px; background: #e0f2fe; color: #0284c7; 
            text-decoration: none; border-radius: 6px; font-size: 12px; font-weight: bold;
            position: absolute; top: 25px; right: 25px; transition: background 0.2s;
        }
        .zip-btn:hover { background: #bae6fd; }
        .zip-btn.hide { display: none; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-header"><img src="voilavoila-logo.webp"><span>VCard Manager</span></div>
    <a href="index.php" class="new-btn">+ NOUVEAU PROJET</a>
    <div class="client-list">
        <?php foreach($clients_existants as $cli): ?>
            <div class="client-item" onclick="loadClient('<?php echo $cli['slug']; ?>')">
                <strong><?php echo $cli['nom']; ?></strong><span>/<?php echo $cli['slug']; ?></span>
            </div>
        <?php endforeach; ?>
    </div>
    <a href="index.php?logout=1" style="text-align:center;padding:15px;color:#ef4444;font-size:13px;text-decoration:none;display:block">Déconnexion</a>
</div>

<div class="main-content">
    <div class="work-area">
        <div class="form-scroller">
            <?php echo $message; ?>
            <form method="POST" enctype="multipart/form-data">
                <div class="card">
                    <h2>Identité</h2>
                    <a href="#" id="btn_download_zip" class="zip-btn hide" target="_blank"><i class="fa-solid fa-file-zipper"></i> TÉLÉCHARGER ZIP</a>
                    
                    <div class="row">
                        <div class="col"><label>Slug (URL)</label><input type="text" name="slug" id="in_slug" required>
                        <div class="copy-url-box" id="urlPreviewBox"><span id="urlText"></span></div></div>
                    </div>
                    
                    <div class="row">
                        <div class="col"><label>Prénom</label><input type="text" name="prenom" id="in_prenom" required placeholder="Ex: Jean"></div>
                        <div class="col"><label>Nom</label><input type="text" name="nom" id="in_nom" required placeholder="Ex: Dupont"></div>
                    </div>
                    
                    <div class="row">
                        <div class="col">
                            <label>Photo Contact (Portrait, Visage)</label>
                            <input type="file" name="photo_contact" id="in_photo_contact">
                            <div class="checkbox-wrapper">
                                <input type="checkbox" name="show_photo" id="in_show_photo" value="1">
                                <label for="in_show_photo">Afficher la photo sur le site</label>
                            </div>
                        </div>
                    </div>
                    
                    <input type="hidden" name="old_photo_contact" id="in_old_photo_contact">

                    <div class="checkbox-wrapper" style="margin-top:10px;">
                        <input type="checkbox" name="show_name" id="in_show_name" value="1" checked>
                        <label for="in_show_name">Afficher le nom complet en titre</label>
                    </div>
                </div>
                <div class="card">
                    <h2>Design</h2>
                    <select name="font_style" id="in_font">
                        <option value="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Lato:wght@300;400;700&display=swap|'Playfair Display', serif|'Lato', sans-serif">Classique (Serif)</option>
                        <option value="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;800&family=Open+Sans:wght@400;600&display=swap|'Montserrat', sans-serif|'Open Sans', sans-serif">Moderne (Sans-Serif)</option>
                        <option value="https://fonts.googleapis.com/css2?family=Oswald:wght@500&family=Roboto:wght@400;500&display=swap|'Oswald', sans-serif|'Roboto', sans-serif">Industriel (Oswald)</option>
                        <option value="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&family=Quicksand:wght@400;600&display=swap|'Dancing Script', cursive|'Quicksand', sans-serif">Créatif (Manuscrit)</option>
                    </select>
                    <div class="row">
                        <div class="col"><label>Fond Page</label><input type="color" name="color_bg" id="in_bg" value="#f3f4f6"></div>
                        <div class="col"><label>Carte</label><input type="color" name="color_card" id="in_card" value="#ffffff"></div>
                        <div class="col"><label>Texte</label><input type="color" name="color_text" id="in_text" value="#1f2937"></div>
                        <div class="col"><label>Boutons</label><input type="color" name="color_btn" id="in_btn" value="#2563eb"></div>
                    </div>
                    <div class="row">
                        <div class="col"><label>Logo (Entreprise)</label><input type="file" name="logo" id="in_logo"></div>
                        <div class="col"><label>Image de fond</label><input type="file" name="fond" id="in_fond"></div>
                    </div>
                    <input type="hidden" name="old_logo" id="in_old_logo">
                    <input type="hidden" name="old_fond" id="in_old_fond">
                </div>
                <div class="card">
                    <h2>Contenu</h2>
                    <div class="row"><div class="col"><input type="text" name="txt_resa" id="in_txt_resa" placeholder="Texte Bouton Principal"></div><div class="col"><input type="url" name="url_resa" id="in_resa" placeholder="URL Bouton Principal"></div></div>
                    
                    <div class="checkbox-wrapper">
                        <input type="checkbox" name="show_vcard" id="in_show_vcard" value="1" checked>
                        <label for="in_show_vcard">Afficher le bouton "Ajouter aux contacts" (en bas de page)</label>
                    </div>
                    
                    <div class="row"><div class="col"><input type="text" name="tel" id="in_tel" placeholder="Tél"></div><div class="col"><input type="email" name="email" id="in_email" placeholder="Email"></div></div>
                    <textarea name="adresse" id="in_adresse" rows="2" placeholder="Adresse"></textarea>
                    <input type="url" name="url_maps" id="in_maps" placeholder="Lien Maps">
                    
                    <h3 style="font-size:14px;color:#6b7280;margin-top:20px;text-transform:uppercase;">Réseaux Sociaux</h3>
                    <div class="row">
                        <div class="col"><input type="url" name="url_insta" id="in_insta" placeholder="Instagram (URL)"></div>
                        <div class="col"><input type="url" name="url_fb" id="in_fb" placeholder="Facebook (URL)"></div>
                    </div>
                    <div class="row">
                        <div class="col"><input type="url" name="url_linkedin" id="in_linkedin" placeholder="LinkedIn (URL)"></div>
                        <div class="col"><input type="url" name="url_youtube" id="in_youtube" placeholder="YouTube (URL)"></div>
                        <div class="col"><input type="url" name="url_x" id="in_x" placeholder="X / Twitter (URL)"></div>
                    </div>

                    <h3 style="font-size:14px;color:#6b7280;margin-top:10px;text-transform:uppercase;">Liens Extra</h3>
                    <input type="text" name="btn1_txt" id="in_b1t" placeholder="Lien Extra 1 - Titre"><input type="url" name="btn1_url" id="in_b1u" placeholder="URL">
                    <input type="text" name="btn2_txt" id="in_b2t" placeholder="Lien Extra 2 - Titre"><input type="url" name="btn2_url" id="in_b2u" placeholder="URL">
                    <input type="text" name="btn3_txt" id="in_b3t" placeholder="Lien Extra 3 - Titre"><input type="url" name="btn3_url" id="in_b3u" placeholder="URL">
                </div>
                <button type="submit" class="save-btn">Publier</button><br><br>
            </form>
        </div>

        <div class="preview-pane">
            <span style="font-size:12px; font-weight:bold; color:#9ca3af; margin-bottom:10px;">APERÇU</span>
            <div class="phone-mockup">
                <div class="p-content" id="previewRoot">
                    <div class="p-bg-img" id="p_bg_img"></div>
                    <div class="p-card">
                        <img src="" class="p-profile-pic hide" id="p_profile_img">
                        
                        <img src="" class="p-logo hide" id="p_logo_img" style="max-width:120px;">
                        <div class="p-logo-text hide" id="p_logo_text"></div>

                        <div id="p_resa_box" class="hide" style="width:100%"><div class="p-btn" id="p_btn_resa_txt"></div><div class="p-divider"></div></div>
                        
                        <div id="p_tel_box" class="hide"><div style="font-size:10px;opacity:0.6;font-weight:bold">TÉLÉPHONE</div><div id="p_tel" style="font-size:18px;font-family:var(--p-font-title)"></div></div>
                        <div id="p_email_box" class="hide"><div style="font-size:10px;opacity:0.6;font-weight:bold">EMAIL</div><div id="p_email" style="font-size:14px"></div></div>
                        <div id="p_ad_box" class="hide"><div style="font-size:10px;opacity:0.6;font-weight:bold">ADRESSE</div><div id="p_ad" style="font-size:14px; font-family:inherit;"></div></div>
                        
                        <div id="p_social_box" class="hide" style="gap:15px;font-size:20px;display:flex;flex-wrap:wrap;justify-content:center;">
                            <i class="fa-brands fa-instagram hide" id="p_ic_insta"></i>
                            <i class="fa-brands fa-facebook-f hide" id="p_ic_fb"></i>
                            <i class="fa-brands fa-linkedin-in hide" id="p_ic_linkedin"></i>
                            <i class="fa-brands fa-youtube hide" id="p_ic_youtube"></i>
                            <i class="fa-brands fa-x-twitter hide" id="p_ic_x"></i>
                        </div>

                        <div id="p_extras_box" class="hide" style="width:100%"><div class="p-divider"></div><div class="p-btn hide" id="p_btn1"></div><div class="p-btn hide" id="p_btn2"></div><div class="p-btn hide" id="p_btn3"></div></div>
                        
						<div id="p_vcard_box" style="width:100%">
							<div class="p-btn-save"><i class="fa-solid fa-address-book"></i> Ajouter aux contacts</div>
						</div>

                        <div style="margin-top:auto;font-size:10px;opacity:0.5;margin-top:20px;">Powered by Voilà Voilà</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const BASE_URL = "<?php echo $url_base_js; ?>";
    const root = document.getElementById('previewRoot');
    const els = { bg: document.getElementById('in_bg'), card: document.getElementById('in_card'), text: document.getElementById('in_text'), btn: document.getElementById('in_btn'), font: document.getElementById('in_font') };
    
    function updateStyle() {
        root.style.setProperty('--p-bg', els.bg.value);
        root.style.setProperty('--p-card', els.card.value);
        root.style.setProperty('--p-text', els.text.value);
        root.style.setProperty('--p-btn', els.btn.value);
        const parts = els.font.value.split('|');
        if(parts.length===3) { root.style.setProperty('--p-font-title', parts[1]); root.style.setProperty('--p-font-body', parts[2]); }
    }
    Object.values(els).forEach(el => el.addEventListener('input', updateStyle));
    updateStyle();

    const inShowPhoto = document.getElementById('in_show_photo');
    const pProfileImg = document.getElementById('p_profile_img');
    const inPhotoContact = document.getElementById('in_photo_contact');

    function refreshPhotoContact() {
        if(inShowPhoto.checked && pProfileImg.src && pProfileImg.src !== window.location.href) {
            pProfileImg.classList.remove('hide');
        } else {
            pProfileImg.classList.add('hide');
        }
    }
    inShowPhoto.addEventListener('change', refreshPhotoContact);

    inPhotoContact.addEventListener('change', e => {
        if(e.target.files[0]) {
            const reader = new FileReader();
            reader.onload = ev => { 
                pProfileImg.src = ev.target.result; 
                refreshPhotoContact();
            };
            reader.readAsDataURL(e.target.files[0]);
        }
    });

    const inShowName = document.getElementById('in_show_name');
    const pLogoText = document.getElementById('p_logo_text');
    const pLogoImg = document.getElementById('p_logo_img');
    const inPrenom = document.getElementById('in_prenom');
    const inNom = document.getElementById('in_nom');

    function refreshLogoArea() {
        if(inShowName.checked) {
            pLogoText.innerText = (inPrenom.value + " " + inNom.value).trim();
            pLogoText.classList.remove('hide');
        } else {
            pLogoText.classList.add('hide');
        }
    }
    inShowName.addEventListener('change', refreshLogoArea);
    inPrenom.addEventListener('input', refreshLogoArea);
    inNom.addEventListener('input', refreshLogoArea);

    document.getElementById('in_logo').addEventListener('change', e => {
        if(e.target.files[0]) {
            const reader = new FileReader();
            reader.onload = ev => { 
                pLogoImg.src = ev.target.result; 
                pLogoImg.classList.remove('hide'); 
            };
            reader.readAsDataURL(e.target.files[0]);
        }
    });

    document.getElementById('in_fond').addEventListener('change', e => {
        if(e.target.files[0]) {
            const reader = new FileReader();
            reader.onload = ev => document.getElementById('p_bg_img').style.backgroundImage = `url(${ev.target.result})`;
            reader.readAsDataURL(e.target.files[0]);
        }
    });

    const inShowVcard = document.getElementById('in_show_vcard');
    const pVcardBox = document.getElementById('p_vcard_box');
    function refreshVcard() {
        if(inShowVcard.checked) { pVcardBox.classList.remove('hide'); } 
        else { pVcardBox.classList.add('hide'); }
    }
    inShowVcard.addEventListener('change', refreshVcard);

    const bind = (inId, outId, boxId) => {
        const inp = document.getElementById(inId);
        const out = document.getElementById(outId);
        const box = boxId ? document.getElementById(boxId) : null;
        const refresh = () => { out.innerText = inp.value; if(box) box.classList.toggle('hide', inp.value.trim() === ""); };
        inp.addEventListener('input', refresh);
        return refresh;
    };
    const updaters = [ bind('in_tel','p_tel','p_tel_box'), bind('in_email','p_email','p_email_box'), bind('in_adresse','p_ad','p_ad_box'), bind('in_b1t','p_btn1','p_btn1'), bind('in_b2t','p_btn2','p_btn2'), bind('in_b3t','p_btn3','p_btn3') ];

    function checkExtras() {
        const hasResa = document.getElementById('in_resa').value !== "";
        document.getElementById('p_resa_box').classList.toggle('hide', !hasResa);
        document.getElementById('p_btn_resa_txt').innerText = document.getElementById('in_txt_resa').value || "RÉSERVER";
        
        const iInsta = document.getElementById('in_insta').value;
        const iFb = document.getElementById('in_fb').value;
        const iLink = document.getElementById('in_linkedin').value;
        const iYt = document.getElementById('in_youtube').value;
        const iX = document.getElementById('in_x').value;
        const hasAnySocial = iInsta || iFb || iLink || iYt || iX;
        document.getElementById('p_social_box').classList.toggle('hide', !hasAnySocial);
        document.getElementById('p_ic_insta').classList.toggle('hide', !iInsta);
        document.getElementById('p_ic_fb').classList.toggle('hide', !iFb);
        document.getElementById('p_ic_linkedin').classList.toggle('hide', !iLink);
        document.getElementById('p_ic_youtube').classList.toggle('hide', !iYt);
        document.getElementById('p_ic_x').classList.toggle('hide', !iX);

        const hasBtns = document.getElementById('in_b1t').value || document.getElementById('in_b2t').value || document.getElementById('in_b3t').value;
        document.getElementById('p_extras_box').classList.toggle('hide', !hasBtns);
    }
    
    ['in_resa','in_txt_resa','in_insta','in_fb','in_linkedin','in_youtube','in_x','in_b1t','in_b2t','in_b3t'].forEach(id => document.getElementById(id).addEventListener('input', checkExtras));

    const btnZip = document.getElementById('btn_download_zip');
    
    document.getElementById('in_slug').addEventListener('input', function() {
        const box = document.getElementById('urlPreviewBox');
        if(this.value.length>0) { 
            box.style.display = 'flex'; 
            document.getElementById('urlText').innerText = BASE_URL + this.value; 
        } else { box.style.display = 'none'; }
    });

    window.loadClient = function(slug) {
        document.getElementById('in_slug').value = slug;
        document.getElementById('in_slug').dispatchEvent(new Event('input'));
        
        btnZip.href = "index.php?action=download_zip&slug=" + slug;
        btnZip.classList.remove('hide');

        fetch('index.php?action=load_data&slug=' + slug).then(r => r.json()).then(data => {
            if(data.status !== "new") {
                const map = {
                    'in_prenom': data.prenom, 'in_nom': data.nom, 
                    'in_bg': data.color_bg, 'in_card': data.color_card, 'in_text': data.color_text, 'in_btn': data.color_btn, 
                    'in_resa': data.url_resa, 'in_txt_resa': data.txt_resa, 'in_tel': data.tel, 'in_email': data.email, 'in_adresse': data.adresse, 
                    'in_maps': data.url_maps, 'in_insta': data.url_insta, 'in_fb': data.url_fb, 
                    'in_linkedin': data.url_linkedin, 'in_youtube': data.url_youtube, 'in_x': data.url_x,
                    'in_b1t': data.btn1_txt, 'in_b1u': data.btn1_url, 'in_b2t': data.btn2_txt, 'in_b2u': data.btn2_url, 'in_b3t': data.btn3_txt, 'in_b3u': data.btn3_url, 
                    'in_font': data.font_style
                };
                for(let k in map) { if(document.getElementById(k)) document.getElementById(k).value = map[k] || ''; }

                if(data.saved_logo && data.saved_logo !== "") {
                    document.getElementById('in_old_logo').value = data.saved_logo;
                    document.getElementById('p_logo_img').src = slug + "/" + data.saved_logo;
                    document.getElementById('p_logo_img').classList.remove('hide');
                } else {
                    document.getElementById('in_old_logo').value = "";
                    document.getElementById('p_logo_img').classList.add('hide');
                }

                if(data.saved_photo_contact && data.saved_photo_contact !== "") {
                    document.getElementById('in_old_photo_contact').value = data.saved_photo_contact;
                    document.getElementById('p_profile_img').src = slug + "/" + data.saved_photo_contact;
                } else {
                    document.getElementById('in_old_photo_contact').value = "";
                    document.getElementById('p_profile_img').src = "";
                }

                document.getElementById('in_show_name').checked = (data.show_name == 1);
                document.getElementById('in_show_vcard').checked = (data.show_vcard == 1);
                document.getElementById('in_show_photo').checked = (data.show_photo == 1);

                if(data.saved_fond) {
                    document.getElementById('in_old_fond').value = data.saved_fond;
                    document.getElementById('p_bg_img').style.backgroundImage = `url("${slug}/${data.saved_fond}")`;
                } else { document.getElementById('p_bg_img').style.backgroundImage = "none"; }

                updateStyle();
                updaters.forEach(f => f());
                checkExtras();
                refreshLogoArea();
                refreshVcard();
                refreshPhotoContact();
                document.querySelectorAll('.client-item').forEach(el => el.classList.remove('active'));
            } else {
                btnZip.classList.add('hide');
            }
        });
    };
    
    document.querySelector('.new-btn').addEventListener('click', function() {
        btnZip.classList.add('hide');
    });

    refreshLogoArea(); 
    refreshVcard();
    refreshPhotoContact();
</script>
</body>
</html>