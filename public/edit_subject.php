
<?php
require_once __DIR__ . '/../includes/bootstrap.php';

requireRole('encadrant');

$id = (int)($_GET['id'] ?? 0);
$userId = (int)$_SESSION['user']['id'];

// pour que l'encadrant recupere uniquement son propre sujet disponible
$stmt = $pdo->prepare(
    "SELECT * FROM sujets_pfe
     WHERE id = :id AND encadrant_id = :user
     AND statut = 'disponible'"
);
$stmt->execute(['id' => $id, 'user' => $userId]);
$sujet = $stmt->fetch();

if (!$sujet) {
    exit('Sujet introuvable ou modification interdite.');
}

// Modifier le sujet
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare(
        "UPDATE sujets_pfe
         SET titre = :titre,
             description = :description,
             technologies = :technologies
         WHERE id = :id
         AND encadrant_id = :user
         AND statut = 'disponible'"
    );

    $stmt->execute([
        'titre' => trim($_POST['titre'] ?? ''),
        'description' => trim($_POST['description'] ?? ''),
        'technologies' => trim($_POST['technologies'] ?? ''),
        'id' => $id,
        'user' => $userId
    ]);

    redirect('index.php');
}

require_once __DIR__ . '/../includes/header.php';
?>

<h2>Modifier mon sujet</h2>

<form method="post" class="form-card">
    <div class="mb-3">
        <label class="form-label" for="titre">Titre</label>
        <input class="form-control" type="text" id="titre" name="titre" value="<?= e($sujet['titre']) ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label" for="description">Description</label>
        <textarea class="form-control" id="description" name="description" required><?= e($sujet['description']) ?></textarea>
    </div>

    <div class="mb-4">
        <label class="form-label" for="technologies">Technologies</label>
        <input class="form-control" type="text" id="technologies" name="technologies" value="<?= e($sujet['technologies']) ?>"
               placeholder="PHP, MySQL, Bootstrap…" required>
    </div>

    <button type="submit" class="btn btn-brand px-4">Enregistrer</button>
    <a href="index.php" class="btn btn-outline-secondary">Annuler</a>
</form>

</main>
</body>
</html>
