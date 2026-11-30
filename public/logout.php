
<?php
require_once __DIR__ . '/../includes/bootstrap.php';

// Supprimer le token Remember Me
if (!empty($_SESSION['user'])) {
    revokeRememberToken($pdo, (int)$_SESSION['user']['id']);
}

// Détruire la session
$_SESSION = [];
session_destroy();

// Rediriger vers la page de connexion
redirect('login.php');
