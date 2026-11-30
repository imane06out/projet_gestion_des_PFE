
<?php
require_once __DIR__ . '/../includes/bootstrap.php';

// Si le formulaire est envoyé
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Rechercher l'utilisateur par son email
    $stmt = $pdo->prepare(
        'SELECT id, nom, email, password_hash, role
         FROM users
         WHERE email = :email'
    );
    $stmt->execute(['email' => $email]);
    $user = $stmt->fetch();

    // Vérifier le mot de passe
    if ($user && password_verify($password, $user['password_hash'])) {

        // Créer un nouvel identifiant de session
        session_regenerate_id(true);

        $_SESSION['user'] = [
            'id' => $user['id'],
            'nom' => $user['nom'],
            'email' => $user['email'],
            'role' => $user['role']
        ];

        $_SESSION['last_activity'] = time();

        // Activer Remember Me si la case est cochée
        if (!empty($_POST['remember'])) {
            createRememberToken($pdo, (int)$user['id']);
        }

        redirect('index.php');

    } else {
        $error = 'Email ou mot de passe incorrect.';
    }
}

// Afficher le formulaire
require_once __DIR__ . '/../includes/header.php';
?>

<h2>Connexion</h2>

<?php if (isset($error)): ?>
    <p><?= e($error) ?></p>
<?php endif; ?>

<form method="post">
    <label>Email :</label>
    <input type="email" name="email" required>

    <label>Mot de passe :</label>
    <input type="password" name="password" required>

    <label>
        <input type="checkbox" name="remember">
        Remember Me
    </label>

    <button type="submit">Se connecter</button>
</form>
</main>
</body>
</html>