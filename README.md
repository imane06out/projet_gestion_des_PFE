# Plateforme sécurisée de gestion des Projets de Fin d'Études (PFE)

**Réalisé par :** OUTAZOULT Imane

Projet individuel réalisé dans le cadre du cycle ingénieur LSI 1, module Développement Web Back-End (PHP 8).

L'application est développée en **PHP 8 natif, sans framework**, avec **PDO** (MySQL / MariaDB), les **sessions** et les **cookies**. L'interface utilise HTML5, CSS3 et Bootstrap 5.3 (chargé par CDN).

## 1. Fonctionnalités

- **F1 – Authentification :** connexion par e-mail et mot de passe. L'option « Remember Me » garde la connexion 7 jours après la fermeture du navigateur. La session expire après 15 minutes d'inactivité (redirection vers `login.php?timeout=1`). La déconnexion détruit la session et révoque le jeton.
- **F2 – Préférences :** choix du thème (clair / sombre) et de la langue (fr / en) depuis la barre de navigation, conservé 30 jours dans des cookies. La navigation et le catalogue des sujets sont traduits ; les autres pages (formulaires et messages) restent en français.
- **F3 – Catalogue des sujets :** affichage du titre, de la description, des technologies, de l'encadrant et du statut. Filtre par statut et par mot-clé technologique. Seuls les encadrants peuvent publier des sujets ; chaque encadrant modifie ou supprime uniquement ses propres sujets encore disponibles.
- **F4 – Réservation :** un étudiant sans sujet peut réserver un sujet disponible, dans une transaction PDO.

## 2. Prérequis

- PHP 8.2 ou supérieur
- MySQL ou MariaDB (jeu de caractères `utf8mb4`)
- XAMPP (Apache + MySQL)
- Une connexion Internet pour charger Bootstrap

## 3. Installation

1. Copier le dossier du projet dans `C:\xampp\htdocs\projet_pfe`.
2. Démarrer Apache et MySQL depuis XAMPP.
3. Dans phpMyAdmin, importer dans cet ordre `sql/schema.sql` puis `sql/seed.sql`.
4. Vérifier les paramètres de connexion dans `config/config.php` (par défaut : `root`, sans mot de passe).
5. Ouvrir `http://localhost/projet_pfe/public/login.php`.

## 4. Comptes de test

Le mot de passe de tous les comptes est `password`.

| Rôle | Identifiant (e-mail) | Situation |
|---|---|---|
| Encadrant | encadrant1@fstt.ac.ma | propriétaire des sujets 1 et 2 |
| Encadrant | encadrant2@fstt.ac.ma | propriétaire des sujets 3 et 4 |
| Étudiant | etudiant1@fstt.ac.ma | a déjà un sujet réservé |
| Étudiant | etudiant2@fstt.ac.ma | a déjà un sujet réservé |
| Étudiant | etudiant3@fstt.ac.ma | n'a pas de sujet (permet de tester la réservation) |

## 5. Structure du projet

- `config/` : paramètres de connexion et durées (session, « Remember Me », préférences).
- `includes/` : composants partagés (connexion PDO, démarrage de session, fonctions de sécurité, en-tête commun).
- `public/` : points d'entrée (connexion, catalogue, réservation, gestion des sujets, préférences).
- `sql/` : `schema.sql` (création de la base) et `seed.sql` (données de test).

## 6. Choix d'implémentation

### 6.1 PDO

La connexion est créée une seule fois (`getPDO()`), avec `ERRMODE_EXCEPTION`, `FETCH_ASSOC` et `ATTR_EMULATE_PREPARES => false` : les requêtes préparées sont exécutées nativement par MySQL. Aucune donnée saisie n'est concaténée dans une requête SQL : toutes les valeurs passent par des paramètres nommés. Pour le filtre du catalogue, la requête de base est complétée par des conditions fixes (écrites dans le code) uniquement lorsqu'un filtre est renseigné ; les valeurs saisies (mot-clé, statut) restent toujours des paramètres.

### 6.2 Transaction de réservation (`public/reserve.php`)

1. `beginTransaction()` ouvre la transaction.
2. `SELECT ... FOR UPDATE` verrouille la ligne du sujet demandé (seulement s'il est `disponible`) : un second étudiant qui réserve en même temps attend la fin de la transaction, puis ne trouve plus le sujet disponible.
3. Je vérifie que l'étudiant n'a pas déjà de sujet.
4. `UPDATE` passe le statut à `reserve` et enregistre l'identifiant de l'étudiant.
5. `commit()` valide. En cas d'erreur (sujet indisponible, étudiant ayant déjà un sujet, erreur SQL), une exception est levée et `rollBack()` annule tout.

La contrainte `UNIQUE` sur `etudiant_id`, définie dans le schéma imposé, garantit en plus qu'un étudiant ne peut jamais avoir deux sujets.

### 6.3 Sessions

- `session_regenerate_id(true)` à la connexion et à la restauration automatique (protection contre la fixation de session).
- Cookie de session : `httponly`, `samesite=Lax`, `secure` si HTTPS, durée 0 (supprimé à la fermeture du navigateur).
- Expiration après 15 minutes d'inactivité, mesurée avec `$_SESSION['last_activity']`. À l'expiration, je révoque aussi le jeton « Remember Me » : sinon le cookie reconnecterait immédiatement l'utilisateur.
- Contrôle d'accès par rôle côté serveur : `requireRole()` est appelé avant toute opération d'écriture. Un encadrant ne modifie ou ne supprime que ses propres sujets encore `disponible` (condition vérifiée dans le `WHERE` de la requête).
- Déconnexion : jeton révoqué (colonne remise à `NULL` et cookie supprimé), variables de session vidées, puis `session_destroy()`.

### 6.4 Cookies

- `setcookie()` avec tableau d'options : `httponly => true`, `samesite => 'Lax'`, `secure` si HTTPS, `path => '/'`.
- **Cookie `remember_me`** : jeton aléatoire `bin2hex(random_bytes(32))` ; seul son hash SHA-256 est stocké dans `users.remember_token`. Le jeton est renouvelé à chaque restauration et valable 7 jours. À la restauration, il est contrôlé par une expression régulière (64 caractères hexadécimaux) avant d'être hashé et comparé à la base par une requête préparée.
- **Cookies `theme` et `lang`** : valables 30 jours. Leur valeur est vérifiée par liste blanche (`light`/`dark`, `fr`/`en`) avant d'être enregistrée, et à nouveau avant d'être utilisée dans la page (valeur par défaut `light` / `fr` sinon).

### 6.5 Protection XSS

Toutes les sorties dynamiques passent par `e()`, qui appelle `htmlspecialchars($valeur, ENT_QUOTES, 'UTF-8')`.

### 6.6 Interface

HTML5 sémantique, Bootstrap 5.3 et attribut `data-bs-theme` pour le mode clair / sombre, piloté par le cookie `theme`.