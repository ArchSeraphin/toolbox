<?php
$dbFile = 'db.json';
$code = isset($_GET['code']) ? $_GET['code'] : '';

if (file_exists($dbFile) && !empty($code)) {
    $data = json_decode(file_get_contents($dbFile), true);
    
    if (isset($data[$code])) {
        // Redirection vers la vraie URL
        header("Location: " . $data[$code]['url']);
        exit;
    }
}

// Si le code n'existe pas ou erreur
echo "Lien QR Code invalide ou expiré.";
?>