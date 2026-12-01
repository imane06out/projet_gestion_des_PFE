
<?php
require_once __DIR__ . '/../includes/bootstrap.php';

// Si le formulaire est envoyee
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

    // Verifier le mot de passe
    if ($user && password_verify($password, $user['password_hash'])) {

        // Creer un nouvel identifiant de session
        session_regenerate_id(true);

        $_SESSION['user'] = [
            'id' => $user['id'],
            'nom' => $user['nom'],
            'email' => $user['email'],
            'role' => $user['role']
        ];

        $_SESSION['last_activity'] = time();

        // Activer Remember Me si la case est cochee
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

<div class="auth-wrap">
    <div class="auth-card">
        <div class="auth-icon">🔐</div>
        <h2>Connexion</h2>

        <?php if (!empty($_GET['timeout'])): ?>
            <p class="alert-custom alert-info-custom">Session expirée après 15 minutes d'inactivité. Veuillez vous reconnecter.</p>
        <?php endif; ?>

        <?php if (isset($error)): ?>
            <p class="alert-custom"><?= e($error) ?></p>
        <?php endif; ?>

        <form method="post">
            <div class="mb-3">
                <label class="form-label" for="email">Email</label>
                <input class="form-control" type="email" id="email" name="email"
                       placeholder="prenom@fstt.ac.ma" required>
            </div>

            <div class="mb-3">
                <label class="form-label" for="password">Mot de passe</label>
                <input class="form-control" type="password" id="password" name="password"
                       placeholder="••••••••" required>
            </div>

            <div class="form-check mb-4">
                <input class="form-check-input" type="checkbox" id="remember" name="remember">
                <label class="form-check-label" for="remember">Remember Me</label>
            </div>

            <button type="submit" class="btn btn-brand w-100 py-2">Se connecter</button>
        </form>
    </div>
</div>
</main>
</body>
</html>