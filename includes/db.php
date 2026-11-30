<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/config.php';  // pour importer les information de connexion de la base de donnees

function getPDO(): PDO           // fonction responsable de la connexion a la base se donnees
{
    static $pdo = null;  //garder la meme connexion pour eviter de la recreer a chaque appel de la fonction
    if ($pdo === null) {  // verifier si une connexion existe deja 
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4'; // les information necessaires pour connecter a mysql
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [ // creer les connexion avec les parametres de securite
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,  // afficher une exception en cas d'erreurr sql
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,// recuperer les resultats sous forme des tables associatifs
            PDO::ATTR_EMULATE_PREPARES => false, //usage des requestes preparer natives de mysql
        ]);
    }
    return $pdo; /// retourner la connexion a la base de donnees 
}
