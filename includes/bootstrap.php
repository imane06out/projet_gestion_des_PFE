<?php
// codes responssable de la gestion du session de l'utilisateur et verifier si l'utilisateur est encors connecter et pourr l'usage de la fonction remember me 

declare(strict_types=1); 
require_once __DIR__ . '/db.php'; // importer les fchiers de connexion de la base  de donnees 
require_once __DIR__ . '/functions.php'; // importer les fonction de ce fichiers 

// definir les options du cookie et
session_set_cookie_params([
    'lifetime' => 0,  // le cookie expire a la fermiture de navigateur
    'path' => '/',  // le cookie est valable pour tout site
    'secure' => isHttps(),// envoiyer le cookies seulement si https est disponiple 
    'httponly' => true, // empeche l'acces au cookie depuis javascript pour la securite
    'samesite' => 'Lax'// ajouter une protection contre des attaque <csrf>
]);
//demarage ou reprendre la session de l'utilisateur
session_start();
$pdo = getPDO(); // recuperer la connexion a la base de donnes

// Expiration apres 15 minutes sans activites.
if (!empty($_SESSION['user'])) {          // verifier si un utilisateur est deja connecter 
    // verifier si l'utilisateur est reste inactif durant plus de 15 min
    if (isset($_SESSION['last_activity']) && time() - (int)$_SESSION['last_activity'] > SESSION_TIMEOUT) {
        $wasLoggedIn = true; //l'utilisateur etait connecte avant expiration
        
        revokeRememberToken($pdo, (int)$_SESSION['user']['id']); //  anuler le jeton remember me pour empecher la rewconnexion automatique
        session_unset(); //supprime les variables de la session
        session_destroy(); //detruit la session expiree
        session_start();// demarer une nouvelle session 
        // pour rediriger l'utilisateur vers la page de connexion
        if ($wasLoggedIn) {
            redirect('login.php?timeout=1');
        }
    }
    //enregistrer l'heure de la derniere activite de l'utilisateur
    $_SESSION['last_activity'] = time();
}
restoreRememberedUser($pdo); // verifier si un  utilisateur peut etre reconnecter automatiquement grace a son cookie remember me 