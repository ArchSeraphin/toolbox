<?php
session_start();

// --- CONFIGURATION ---
$ACCESS_PASSWORD = "voilavoila"; 
$dbFile = 'db.json';
// ---------------------

// 1. LOGIN
if (isset($_GET['logout'])) { session_destroy(); header("Location: index.php"); exit; }
if (isset($_POST['login_pass'])) {
    if ($_POST['login_pass'] === $ACCESS_PASSWORD) { $_SESSION['logged_in'] = true; } 
    else { $loginError = "Mot de passe incorrect."; }
}
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion QR</title>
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
        <h2>QR Manager</h2>
        <?php if(isset($loginError)) echo "<div class='error'>$loginError</div>"; ?>
        <form method="POST">
            <input type="password" name="login_pass" placeholder="Mot de passe" required autofocus>
            <button type="submit">Se connecter</button>
        </form>
    </div>
</body>
</html>
<?php exit; }

// --- APP ---
$protocol = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? "https" : "http";
$rootUrl = $protocol . "://" . $_SERVER['HTTP_HOST'];

if (!file_exists($dbFile)) { file_put_contents($dbFile, json_encode([])); }
$dbData = json_decode(file_get_contents($dbFile), true);

$editMode = false;
$editId = '';
$targetUrl = '';
$msg = '';
$generatedLink = null;
$savedDesign = [
    'color' => '#000000', 
    'bg' => '#ffffff', 
    'style' => 'square', 
    'transparent' => 'false',
    'logo' => '',
    'logoSize' => '0.4'
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'delete') {
        $idToDelete = $_POST['id'];
        if (isset($dbData[$idToDelete])) {
            unset($dbData[$idToDelete]);
            file_put_contents($dbFile, json_encode($dbData));
            $msg = '<div class="alert error">Lien supprimé.</div>';
        }
    }
    else if (isset($_POST['target_url'])) {
        $url = $_POST['target_url'];
        $id = $_POST['edit_id'] ?: substr(md5(uniqid()), 0, 4);
        
        $design = [
            'color' => $_POST['d_color'] ?? '#000000',
            'bg' => $_POST['d_bg'] ?? '#ffffff',
            'style' => $_POST['d_style'] ?? 'square',
            'transparent' => $_POST['d_transparent'] ?? 'false',
            'logo' => $_POST['d_logo'] ?? '',
            'logoSize' => $_POST['d_logoSize'] ?? '0.4'
        ];

        $dbData[$id] = [ 'url' => $url, 'date' => date('Y-m-d H:i:s'), 'design' => $design ];
        file_put_contents($dbFile, json_encode($dbData));
        $msg = '<div class="alert success">QR Code sauvegardé !</div>';
        
        $generatedLink = $rootUrl . "/" . $id;
        $targetUrl = $url;
        $savedDesign = $design; 
        $editMode = true; 
        $editId = $id;
    }
}

if (isset($_GET['edit']) && isset($dbData[$_GET['edit']])) {
    $editMode = true;
    $editId = $_GET['edit'];
    $targetUrl = $dbData[$editId]['url'];
    $generatedLink = $rootUrl . "/" . $editId;
    if(isset($dbData[$editId]['design'])) { 
        $savedDesign = array_merge($savedDesign, $dbData[$editId]['design']); 
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voilà Voilà - QR Manager</title>
    <link rel="icon" type="image/webp" href="voilavoila-favicon.webp">
    <script type="text/javascript" src="https://unpkg.com/qr-code-styling@1.5.0/lib/qr-code-styling.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #f3f4f6; color: #333; margin: 0; padding: 20px; display: flex; flex-direction: column; align-items: center; }
        .header-bar { width: 100%; max-width: 1100px; display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; padding: 0 5px; }
        .branding { display: flex; align-items: center; gap: 12px; }
        .branding img { height: 35px; width: auto; }
        .branding span { font-size: 16px; font-weight: 600; color: #6b7280; padding-left: 10px; border-left: 1px solid #d1d5db; height: 20px; line-height: 20px; display: inline-block;}
        .logout { color: #ef4444; text-decoration: none; font-size: 14px; font-weight: 600; }
        .wrapper { display: flex; gap: 20px; max-width: 1100px; width: 100%; align-items: flex-start; }
        .main-col { flex: 2; display: flex; flex-direction: column; gap: 20px; width: 100%; }
        .preview-col { flex: 1; position: sticky; top: 20px; background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); text-align: center; }
        .card { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        h2 { margin-top: 0; font-size: 18px; }
        input[type="url"] { width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 6px; margin-bottom: 10px; font-size: 16px; }
        .btn { padding: 12px 20px; border-radius: 6px; border: none; cursor: pointer; font-weight: 600; font-size: 14px; }
        .btn-primary { background: #0000FF; color: white; width: 100%; }
        .btn-danger { background: #fee2e2; color: #991b1b; padding: 8px 12px; border-radius: 6px; cursor:pointer; border:none;}
        .btn-edit { background: #e0f2fe; color: #0369a1; padding: 8px 12px; text-decoration: none; display: inline-block; border-radius: 6px; margin-right: 5px;}
        table { width: 100%; border-collapse: collapse; margin-top: 10px; font-size: 14px; table-layout: fixed; }
        th { text-align: left; color: #6b7280; font-weight: 600; padding-bottom: 10px; border-bottom: 2px solid #f3f4f6; }
        td { padding: 12px 5px; border-bottom: 1px solid #f3f4f6; word-wrap: break-word; }
        .url-cell { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; display: block; color: #6b7280; }
        .alert { padding: 10px; border-radius: 6px; margin-bottom: 15px; font-size: 14px; }
        .success { background: #dcfce7; color: #166534; }
        .error { background: #fee2e2; color: #991b1b; }
        #canvas { margin: 0 auto; width: 250px; height: 250px; background-image: 
            linear-gradient(45deg, #f0f0f0 25%, transparent 25%), 
            linear-gradient(-45deg, #f0f0f0 25%, transparent 25%), 
            linear-gradient(45deg, transparent 75%, #f0f0f0 75%), 
            linear-gradient(-45deg, transparent 75%, #f0f0f0 75%);
            background-size: 20px 20px;
            background-position: 0 0, 0 10px, 10px -10px, -10px 0px;
            border-radius: 8px; border: 1px solid #eee; }
        .design-controls { text-align: left; margin-top: 20px; border-top: 1px solid #eee; padding-top: 15px; }
        input[type="color"] { width: 100%; height: 40px; border: none; cursor: pointer; padding: 0; }
        .control-group { margin-bottom: 15px; }
        label { font-size: 12px; font-weight: 600; display: block; margin-bottom: 5px; }
        @media (max-width: 800px) {
            body { padding: 10px; }
            .wrapper { flex-direction: column; }
            .preview-col { width: 100%; position: static; order: -1; box-sizing: border-box; display: <?php echo isset($generatedLink) ? 'block' : 'none'; ?>; }
            .main-col { width: 100%; }
            th:nth-child(2), td:nth-child(2) { display: none; } 
        }
    </style>
</head>
<body>

<div class="header-bar">
    <div class="branding"><img src="voilavoila-logo.webp" alt="Voilà Voilà"><span>QR Manager</span></div>
    <a href="?logout=true" class="logout">Se déconnecter</a>
</div>

<div class="wrapper">
    
    <div class="main-col">
        <div class="card">
            <h2><?php echo $editMode ? 'Modifier le QR Code' : 'Nouveau QR Code'; ?></h2>
            <?php echo $msg; ?>
            <form method="POST" action="index.php" id="mainForm">
                <label style="display:block; margin-bottom:5px; font-size:14px; font-weight:600;">URL de destination</label>
                <input type="url" name="target_url" required placeholder="https://..." value="<?php echo htmlspecialchars($targetUrl); ?>">
                
                <input type="hidden" name="d_color" id="h_color" value="<?php echo $savedDesign['color']; ?>">
                <input type="hidden" name="d_bg" id="h_bg" value="<?php echo $savedDesign['bg']; ?>">
                <input type="hidden" name="d_style" id="h_style" value="<?php echo $savedDesign['style']; ?>">
                <input type="hidden" name="d_transparent" id="h_transparent" value="<?php echo $savedDesign['transparent']; ?>">
                <input type="hidden" name="d_logo" id="h_logo" value="<?php echo $savedDesign['logo']; ?>">
                <input type="hidden" name="d_logoSize" id="h_logoSize" value="<?php echo $savedDesign['logoSize']; ?>">

                <?php if($editMode): ?>
                    <input type="hidden" name="edit_id" value="<?php echo $editId; ?>">
                    <div style="display:flex; gap:10px;">
                        <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
                        <a href="index.php" class="btn" style="background:#e5e7eb; text-align:center; text-decoration:none; color:#374151; flex:1;">Annuler</a>
                    </div>
                <?php else: ?>
                    <button type="submit" class="btn btn-primary">Générer</button>
                <?php endif; ?>
            </form>
        </div>

        <div class="card">
            <h2>Mes QR Codes (<?php echo count($dbData); ?>)</h2>
            <?php if(empty($dbData)): ?>
                <p style="color:#9ca3af; font-size:14px;">La liste est vide.</p>
            <?php else: ?>
                <table>
                    <thead><tr><th>Code</th><th>Destination</th><th style="text-align:right;">Actions</th></tr></thead>
                    <tbody>
                        <?php 
                        $reversedData = array_reverse($dbData, true);
                        foreach($reversedData as $id => $data): 
                        ?>
                        <tr>
                            <td><strong style="font-family:monospace;">/<?php echo $id; ?></strong></td>
                            <td><a href="<?php echo $data['url']; ?>" target="_blank" class="url-cell"><?php echo $data['url']; ?></a></td>
                            <td style="text-align:right;">
                                <a href="?edit=<?php echo $id; ?>" class="btn-edit">✏️</a>
                                <form method="POST" style="display:inline;" onsubmit="return confirm('Supprimer ce QR ?');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?php echo $id; ?>">
                                    <button type="submit" class="btn-danger">🗑️</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>

    <div class="preview-col">
        <?php if (isset($generatedLink)): ?>
            <div style="margin-bottom: 15px;">
                <span style="font-size:12px; color:#6b7280; font-weight:bold; text-transform:uppercase;">Design & Aperçu</span>
            </div>
            <div id="canvas"></div>
            <input type="hidden" id="qr-content" value="<?php echo $generatedLink; ?>">
            
            <div class="design-controls">
                <div style="display:flex; gap:10px; margin-bottom:10px;">
                    <div style="flex:1">
                        <label>Couleur</label>
                        <input type="color" id="colorMain" value="<?php echo $savedDesign['color']; ?>" oninput="syncDesign()">
                    </div>
                    <div style="flex:1">
                        <label>Fond</label>
                        <input type="color" id="colorBg" value="<?php echo $savedDesign['bg']; ?>" oninput="syncDesign()" <?php echo ($savedDesign['transparent'] === 'true') ? 'disabled' : ''; ?>>
                    </div>
                </div>

                <div class="control-group">
                    <label style="display:flex; align-items:center; cursor:pointer;">
                        <input type="checkbox" id="checkTransp" onchange="syncDesign()" <?php echo ($savedDesign['transparent'] === 'true') ? 'checked' : ''; ?> style="margin-right:8px;"> Fond transparent
                    </label>
                </div>

                <div class="control-group">
                     <label>Style des points</label>
                     <select id="dotsType" onchange="syncDesign()" style="width:100%; padding:8px; border-radius:6px; border:1px solid #ddd;">
                        <option value="square" <?php echo ($savedDesign['style'] == 'square') ? 'selected' : ''; ?>>Carré (Print)</option>
                        <option value="dots" <?php echo ($savedDesign['style'] == 'dots') ? 'selected' : ''; ?>>Points</option>
                        <option value="rounded" <?php echo ($savedDesign['style'] == 'rounded') ? 'selected' : ''; ?>>Arrondi</option>
                        <option value="extra-rounded" <?php echo ($savedDesign['style'] == 'extra-rounded') ? 'selected' : ''; ?>>Super Arrondi</option>
                    </select>
                </div>

                <div class="control-group" style="background: #f9fafb; padding: 10px; border-radius: 8px; border: 1px solid #eee;">
                    <label>Logo au centre</label>
                    <input type="file" id="logoFile" accept="image/*" onchange="handleLogoUpload()" style="font-size:11px; width:100%; margin-bottom:10px;">
                    
                    <label>Taille du logo</label>
                    <input type="range" id="logoSize" min="0.1" max="0.5" step="0.05" value="<?php echo $savedDesign['logoSize']; ?>" oninput="syncDesign()" style="width:100%;">
                    
                    <?php if(!empty($savedDesign['logo'])): ?>
                        <button onclick="removeLogo()" style="font-size:10px; color:#ef4444; background:none; border:none; cursor:pointer; padding:0; margin-top:5px;">✖ Supprimer le logo</button>
                    <?php endif; ?>
                </div>
                
                <p style="font-size:11px; color:#6b7280; margin-bottom:10px;">⚠️ Cliquez sur "Enregistrer" à gauche pour figer le design.</p>
                <button onclick="downloadQR()" class="btn btn-primary" style="background:#16a34a;">Télécharger PNG HD</button>
            </div>
        <?php else: ?>
            <div style="padding: 40px 0; color: #9ca3af;">
                <p>Sélectionnez un QR pour l'afficher.</p>
            </div>
        <?php endif; ?>
    </div>

</div>

<script>
    let qrCode;
    const qrInput = document.getElementById('qr-content');

    function syncDesign() {
        const cMain = document.getElementById('colorMain').value;
        const cBg = document.getElementById('colorBg').value;
        const isTransp = document.getElementById('checkTransp').checked;
        const cStyle = document.getElementById('dotsType').value;
        const lSize = document.getElementById('logoSize').value;
        const logoData = document.getElementById('h_logo').value;

        // Update hidden inputs for PHP saving
        document.getElementById('h_color').value = cMain;
        document.getElementById('h_bg').value = cBg;
        document.getElementById('h_style').value = cStyle;
        document.getElementById('h_transparent').value = isTransp;
        document.getElementById('h_logoSize').value = lSize;

        document.getElementById('colorBg').disabled = isTransp;

        if(qrCode) {
            qrCode.update({
                dotsOptions: { color: cMain, type: cStyle },
                backgroundOptions: { color: isTransp ? "transparent" : cBg },
                image: logoData || "",
                imageOptions: {
                    hideBackgroundDots: true,
                    imageSize: parseFloat(lSize),
                    margin: 5
                }
            });
        }
    }

    function handleLogoUpload() {
        const file = document.getElementById('logoFile').files[0];
        if (!file) return;

        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('h_logo').value = e.target.result;
            syncDesign();
        };
        reader.readAsDataURL(file);
    }

    function removeLogo() {
        document.getElementById('h_logo').value = "";
        document.getElementById('logoFile').value = "";
        syncDesign();
    }

    if(qrInput) {
        qrCode = new QRCodeStyling({
            width: 250, height: 250, type: "svg", data: qrInput.value,
            dotsOptions: { 
                color: "<?php echo $savedDesign['color']; ?>", 
                type: "<?php echo $savedDesign['style']; ?>" 
            },
            backgroundOptions: { 
                color: "<?php echo ($savedDesign['transparent'] === 'true') ? 'transparent' : $savedDesign['bg']; ?>" 
            },
            image: "<?php echo $savedDesign['logo']; ?>",
            imageOptions: { 
                crossOrigin: "anonymous", 
                margin: 5, 
                imageSize: <?php echo $savedDesign['logoSize']; ?>,
                hideBackgroundDots: true 
            },
            qrOptions: { typeNumber: 0, mode: "Byte", errorCorrectionLevel: "H" } // Correction H pour supporter le logo
        });
        qrCode.append(document.getElementById("canvas"));
    }

    function downloadQR() {
        if(!qrCode) return;
        qrCode.update({ width: 1000, height: 1000 });
        qrCode.download({ name: "QR-HD", extension: "png" }).then(() => {
            qrCode.update({ width: 250, height: 250 });
        });
    }
</script>
</body>
</html>