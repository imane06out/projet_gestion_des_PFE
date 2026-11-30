
<?php
require_once __DIR__ . '/../includes/bootstrap.php';

requireRole('encadrant');

$id = (int)($_GET['id'] ?? 0);
$userId = (int)$_SESSION['user']['id'];

// Récupérer uniquement son propre sujet disponible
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

<form method="post">
    <label>Titre :</label>
    <input type="text" name="titre"
           value="<?= e($sujet['titre']) ?>" required>

    <label>Description :</label>
    <textarea name="description" required><?= e($sujet['description']) ?></textarea>

    <label>Technologies :</label>
    <input type="text" name="technologies"
           value="<?= e($sujet['technologies']) ?>" required>

    <button type="submit">Enregistrer</button>
</form>

</main>
</body>
</html>
