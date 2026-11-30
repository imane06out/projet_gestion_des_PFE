<?php
declare(strict_types=1);

function e(mixed $value): string{    // cette fonction est pour securiser les textes , si l'utilisateur a ajouter a ajouter un texte qui contient du code html la fonction le permet de s'afficher tant que text et pas s'executer tant que que code 
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $url): never{ /// rediriger l'utilisateur vers une autre page 
    header('Location: ' . $url);
    exit;
}

function isHttps(): bool{// verifier si la connextion actuelle utilise https
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
}

function setPreferenceCookie(string $name, string $value): void{  /// enregistrer les preferences dans uncookie
    setcookie($name, $value, [
        'expires' => time() + PREFERENCE_DURATION,
        'path' => '/',
        'secure' => isHttps(),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

function currentTheme(): string{// recuperer le theme choisis par l'utilisateur
    return (isset($_COOKIE['theme']) && in_array($_COOKIE['theme'], ['light', 'dark'], true))
        ? $_COOKIE['theme'] : 'light';
}

function currentLanguage(): string{ //recuperer la langue choisis par le user 
    return (isset($_COOKIE['lang']) && in_array($_COOKIE['lang'], ['fr', 'en'], true))
        ? $_COOKIE['lang'] : 'fr';
}

function requireLogin(): void{  // si l'utilisateur est connecte
    if (empty($_SESSION['user'])) {
        redirect('login.php');
    }
}

function requireRole(string $role): void{ // verifier si l'utilisateur possede le role demande
    requireLogin();
    if (($_SESSION['user']['role'] ?? '') !== $role) {
        http_response_code(403);
        exit('Accès interdit : rôle non autorisé.');
    }
}
// suprimer le token de connexion de l'utilisateur
function revokeRememberToken(PDO $pdo, int $userId): void{
    $stmt = $pdo->prepare('UPDATE users SET remember_token = NULL WHERE id = :id');
    $stmt->execute([':id' => $userId]);
    setcookie('remember_me', '', [
        'expires' => time() - 3600, 'path' => '/', 'secure' => isHttps(),
        'httponly' => true, 'samesite' => 'Lax'
    ]);
}
// creer un token pour rmember l'utilisateur
function createRememberToken(PDO $pdo, int $userId): void{
    // genere un token et stocker uniquement son empreinte dans la base de donnees  
    $token = bin2hex(random_bytes(32));
    $tokenHash = hash('sha256', $token);
    $stmt = $pdo->prepare('UPDATE users SET remember_token = :token WHERE id = :id');
    $stmt->execute([':token' => $tokenHash, ':id' => $userId]);
    setcookie('remember_me', $token, [
        'expires' => time() + REMEMBER_DURATION,
        'path' => '/',
        'secure' => isHttps(),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}
// restaurer la connexion de l'utilisateur a partir du cokie
function restoreRememberedUser(PDO $pdo): void{
    if (!empty($_SESSION['user']) || empty($_COOKIE['remember_me'])) {
        return;
    }
    $token = (string)$_COOKIE['remember_me'];
    if (!preg_match('/^[a-f0-9]{64}$/', $token)) {
        return;
    }
    $stmt = $pdo->prepare('SELECT id, nom, email, role FROM users WHERE remember_token = :token');
    $stmt->execute([':token' => hash('sha256', $token)]);
    $user = $stmt->fetch();
    if ($user) {
        session_regenerate_id(true);
        $_SESSION['user'] = $user;
        $_SESSION['last_activity'] = time();
        // creer un nouveau token apres la restauration
        createRememberToken($pdo, (int)$user['id']);
    }
}
// afficher le text dans la langues choisie
function tr(string $fr, string $en): string{
    return currentLanguage() === 'en' ? $en : $fr;
}
