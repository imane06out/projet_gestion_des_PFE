
<?php
require_once __DIR__ . '/../includes/bootstrap.php';

// Vérifier les valeurs envoyées
$theme = $_POST['theme'] ?? '';
$lang = $_POST['lang'] ?? '';

// Accepter uniquement les valeurs autorisées
if (in_array($theme, ['light', 'dark'], true)) {
    setPreferenceCookie('theme', $theme);
}

if (in_array($lang, ['fr', 'en'], true)) {
    setPreferenceCookie('lang', $lang);
}

// Retourner au catalogue
redirect('index.php');
